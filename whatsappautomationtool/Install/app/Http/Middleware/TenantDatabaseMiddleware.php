<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class TenantDatabaseMiddleware
{
    /**
     * Cache working DB credentials discovered per database.
     *
     * @var array<string, array{user: string, pass: string}>
     */
    protected array $workingDbCredentials = [];

    /**
     * Dynamically resolve the active cPanel user / DB prefix from .env / config.
     */
    protected function resolveCpanelUser(): string
    {
        $configured = trim((string) env('CPANEL_USER', ''));
        if ($configured !== '') {
            return $configured;
        }

        foreach ([
            env('DB_DATABASE_MAIN'),
            env('WHATSAPP_DB'),
            config('database.connections.mysql.database'),
            config('database.connections.mysql.username'),
            env('DB_USERNAME'),
            env('SASS_ADMIN_DB'),
            env('DB_DATABASE_admin'),
        ] as $candidate) {
            $candidate = trim((string) $candidate);
            if ($candidate === '' || in_array(strtolower($candidate), ['root', 'laravel', 'sass_admin', 'whatautomation'], true)) {
                continue;
            }
            if (str_contains($candidate, '_')) {
                $prefix = substr($candidate, 0, strpos($candidate, '_'));
                if ($prefix !== '' && !in_array(strtolower($prefix), ['sass', 'replix'], true)) {
                    return $prefix;
                }
            }
        }

        return '';
    }

    /**
     * Dynamically resolve the main platform WhatsApp database name (for saasreselling.com / whatsappbulk.<main>).
     */
    protected function resolveMainDatabase(): string
    {
        foreach ([
            env('DB_DATABASE_MAIN'),
            env('WHATSAPP_DB'),
            config('database.connections.mysql.database'),
        ] as $candidate) {
            $val = trim((string) $candidate);
            if ($val !== '' && !in_array(strtolower($val), ['laravel', 'homestead'], true)) {
                return $val;
            }
        }

        $cpanelUser = $this->resolveCpanelUser();
        return $cpanelUser !== '' ? "{$cpanelUser}_whatautomation" : 'whatautomation';
    }

    /**
     * Build ordered list of MySQL credential pairs to try from .env/config.
     *
     * @return list<array{user: string, pass: string}>
     */
    protected function candidateDbCredentials(): array
    {
        $rawPairs = [
            ['user' => (string) config('database.connections.mysql.username'), 'pass' => (string) config('database.connections.mysql.password')],
            ['user' => (string) (env('SASS_ADMIN_DB_USER') ?: env('DB_USERNAME_admin', '')), 'pass' => (string) (env('SASS_ADMIN_DB_PASS') ?: env('DB_PASSWORD_admin', ''))],
            ['user' => (string) env('DB_USERNAME', ''), 'pass' => (string) env('DB_PASSWORD', '')],
        ];

        $unique = [];
        foreach ($rawPairs as $pair) {
            $u = trim($pair['user']);
            if ($u === '') {
                continue;
            }
            $key = $u . ':' . $pair['pass'];
            if (!isset($unique[$key])) {
                $unique[$key] = ['user' => $u, 'pass' => $pair['pass']];
            }
        }

        return array_values($unique);
    }

    /**
     * Handle multi-tenant database switching for WhatsApp Bulk.
     * Main domain (e.g. whatsappbulk.saasreselling.com) -> <CPANEL_USER>_whatautomation (DB_DATABASE_MAIN)
     * Agency domain (e.g. whatsappbulk.saasreselling.in, custom agency domains) -> <CPANEL_USER>_ps_<agency>_whatsapp
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $normalizedHost = strtolower(preg_replace('/^www\./', '', $host));
        $normalizedHost = preg_replace('/:\d+$/', '', $normalizedHost);

        $cleanHost = preg_replace('/^(whatsappbulk|whatsapp-bulk|whatsapp|wa|app)\./i', '', $normalizedHost);

        // Explicit tenant override via query params (useful for testing, cron workers, or admin impersonation)
        $explicitTenant = $request->query('agency') ?? $request->query('tenant') ?? $request->query('agency_slug');
        $explicitDb = $request->query('tenant_db') ?? $request->query('db');

        // Main platform domain detection (never include white-label agency domains such as saasreselling.in)
        $mainAdminHost = strtolower(preg_replace('/^www\./', '', trim((string) env('MAIN_ADMIN_HOST', 'saasreselling.com'))));
        $mainAdminHost = preg_replace('/^(whatsappbulk|whatsapp-bulk|whatsapp|wa|app)\./i', '', $mainAdminHost);
        $mainHosts = array_values(array_unique(array_filter([
            'saasreselling.com',
            'whatsappbulk.saasreselling.com',
            $mainAdminHost ?: null,
            $mainAdminHost ? "whatsappbulk.{$mainAdminHost}" : null,
        ])));

        $isMainPlatform = in_array($cleanHost, $mainHosts, true) || in_array($normalizedHost, $mainHosts, true);
        $isLocalHost = in_array($normalizedHost, ['localhost', '127.0.0.1'], true);
        $mainDb = $this->resolveMainDatabase();

        if (($isMainPlatform || ($isLocalHost && empty($explicitTenant) && empty($explicitDb))) && empty($explicitTenant) && empty($explicitDb)) {
            $this->switchDatabase($mainDb);
            return $next($request);
        }

        // Agency domain or explicit tenant request: MUST resolve and connect to an isolated database
        $targetDb = null;

        if (!empty($explicitDb)) {
            if ($this->databaseExists($explicitDb)) {
                $targetDb = $explicitDb;
            }
        } else {
            $cpanelUser = $this->resolveCpanelUser();
            $agency = $this->resolveAgency($cleanHost, $normalizedHost, $explicitTenant);

            $candidates = [];
            $legacyMainDbs = array_filter([
                'nooryak_whatautomation',
                'nooryak_whatsapp',
                'replix_automation',
                'whatautomation',
                $mainDb,
            ]);

            if ($agency) {
                if (!empty($agency->whatsapp_database) && !in_array($agency->whatsapp_database, $legacyMainDbs, true)) {
                    $candidates[] = $agency->whatsapp_database;
                }

                $productDb = $this->findAgencyProductDb((int) $agency->id, 'whatsappbulk');
                if ($productDb && !in_array($productDb, $legacyMainDbs, true)) {
                    $candidates[] = $productDb;
                }

                $agencySlug = str_replace(['-', ' '], '_', strtolower($agency->slug ?? $agency->name ?? ''));
                $shortSlug = substr($agencySlug, 0, 16);
                if ($cpanelUser !== '') {
                    $candidates[] = "{$cpanelUser}_ps_{$agencySlug}_whatsapp";
                    $candidates[] = "{$cpanelUser}_ps_{$shortSlug}_whatsapp";
                    $candidates[] = "{$cpanelUser}_{$agencySlug}_whatsapp";
                }
                $candidates[] = "{$agencySlug}_whatsapp";
            }

            $subSlug = explode('.', $cleanHost)[0];
            $subSlug = str_replace(['-', ' '], '_', strtolower($subSlug));
            $shortSubSlug = substr($subSlug, 0, 16);

            if ($cpanelUser !== '') {
                $candidates[] = "{$cpanelUser}_ps_{$subSlug}_whatsapp";
                $candidates[] = "{$cpanelUser}_ps_{$shortSubSlug}_whatsapp";
            }
            $candidates[] = "{$subSlug}_whatsapp";

            $candidates = array_values(array_unique(array_filter($candidates, function ($cand) use ($mainDb) {
                return !empty($cand) && $cand !== $mainDb;
            })));

            foreach ($candidates as $cand) {
                if ($this->databaseExists($cand)) {
                    $targetDb = $cand;
                    break;
                }
            }
        }

        if ($targetDb && $this->switchDatabase($targetDb)) {
            $this->ensureSchemaProvisioned($targetDb);
            return $next($request);
        }

        // Strict isolation: NEVER fall back to the main platform DB for an agency domain!
        Log::error("TenantDatabaseMiddleware: Isolated WhatsApp DB not found or inaccessible for host '{$normalizedHost}' (explicitDb='" . ($explicitDb ?? '') . "').");

        return response(
            'Isolated WhatsApp database for this agency is not provisioned or accessible yet. Please run "Import DB" for WhatsApp Bulk in Super Admin.',
            503
        );
    }

    /**
     * Switch active database connection dynamically.
     */
    protected function switchDatabase(string $dbName): bool
    {
        $currentDb = config('database.connections.mysql.database');
        $currentUser = config('database.connections.mysql.username');
        $currentPass = config('database.connections.mysql.password');

        if ($currentDb === $dbName) {
            try {
                DB::connection('mysql')->getPdo();
                return true;
            } catch (\Throwable $e) {
                // Fall through to retry with candidate credentials
            }
        }

        $credsToTry = [];
        if (isset($this->workingDbCredentials[$dbName])) {
            $credsToTry[] = $this->workingDbCredentials[$dbName];
        }
        $credsToTry = array_merge($credsToTry, $this->candidateDbCredentials());

        foreach ($credsToTry as $cred) {
            try {
                DB::purge('mysql');
                config([
                    'database.connections.mysql.database' => $dbName,
                    'database.connections.mysql.username' => $cred['user'],
                    'database.connections.mysql.password' => $cred['pass'],
                ]);
                DB::reconnect('mysql');
                DB::connection('mysql')->getPdo();
                $this->workingDbCredentials[$dbName] = $cred;
                return true;
            } catch (\Throwable $e) {
                // Try next credential pair
            }
        }

        try {
            DB::purge('mysql');
            config([
                'database.connections.mysql.database' => $currentDb,
                'database.connections.mysql.username' => $currentUser,
                'database.connections.mysql.password' => $currentPass,
            ]);
            DB::reconnect('mysql');
        } catch (\Throwable $restoreEx) {}

        return false;
    }

    /**
     * Check if a database exists and is accessible.
     */
    protected function databaseExists(string $dbName): bool
    {
        if (empty($dbName)) {
            return false;
        }

        $hosts = array_values(array_unique(array_filter([env('DB_HOST', '127.0.0.1'), '127.0.0.1'])));
        $port = env('DB_PORT', '3306');
        $userPairs = $this->candidateDbCredentials();

        foreach ($hosts as $h) {
            foreach ($userPairs as $pair) {
                try {
                    $dsn = "mysql:host={$h};port={$port};dbname={$dbName};charset=utf8mb4";
                    new \PDO($dsn, $pair['user'], $pair['pass'], [
                        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                        \PDO::ATTR_TIMEOUT => 2,
                    ]);
                    $this->workingDbCredentials[$dbName] = $pair;
                    return true;
                } catch (\Throwable $e) {}
            }
        }

        return false;
    }

    /**
     * Resolve agency record from SaaS Admin database.
     */
    protected function resolveAgency(string $cleanHost, string $normalizedHost, ?string $explicitTenant = null): ?object
    {
        $pdo = $this->getSassAdminPdo();
        if (!$pdo) {
            return null;
        }

        $apexDomain = $cleanHost;
        $parts = explode('.', $cleanHost);
        if (count($parts) >= 2) {
            $apexDomain = implode('.', array_slice($parts, -2));
        }

        $slugCandidate = $explicitTenant ?: $parts[0];

        try {
            $stmt = $pdo->prepare("SELECT id, name, slug, custom_domain, whatsapp_database FROM agencies 
                WHERE custom_domain = ? 
                   OR custom_domain = ? 
                   OR custom_domain LIKE ? 
                   OR slug = ? 
                   OR slug = ? 
                ORDER BY (custom_domain = ? OR slug = ?) DESC, id DESC LIMIT 1");
            $stmt->execute([
                $cleanHost,
                $normalizedHost,
                "%{$apexDomain}%",
                $slugCandidate,
                $cleanHost,
                $cleanHost,
                $slugCandidate
            ]);
            $agency = $stmt->fetch(\PDO::FETCH_OBJ);
            return $agency ?: null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Look up agency_products db_name for product 'whatsappbulk'.
     */
    protected function findAgencyProductDb(int $agencyId, string $productSlug = 'whatsappbulk'): ?string
    {
        $pdo = $this->getSassAdminPdo();
        if (!$pdo) {
            return null;
        }

        try {
            $stmt = $pdo->prepare("SELECT ap.db_name
                 FROM agency_products ap
                 JOIN products p ON p.id = ap.product_id
                 WHERE ap.agency_id = ?
                   AND (p.slug = ? OR p.slug = 'whatsapp' OR p.slug LIKE '%whatsapp%')
                   AND ap.db_name IS NOT NULL
                   AND ap.db_name != ''
                 LIMIT 1");
            $stmt->execute([$agencyId, $productSlug]);
            $row = $stmt->fetch(\PDO::FETCH_OBJ);
            return $row->db_name ?? null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Get PDO connection to Sass Admin database.
     */
    protected function getSassAdminPdo(): ?\PDO
    {
        static $sassPdo = null;
        if ($sassPdo !== null) {
            return $sassPdo;
        }

        $cpanelUser = $this->resolveCpanelUser();
        $dbNameCandidates = array_values(array_unique(array_filter([
            env('SASS_ADMIN_DB'),
            env('DB_DATABASE_admin'),
            $cpanelUser !== '' ? "{$cpanelUser}_saasadmin" : null,
            $cpanelUser !== '' ? "{$cpanelUser}_saas_admindb" : null,
            $cpanelUser !== '' ? "{$cpanelUser}_Sass_admindb" : null,
            'sass_admin',
            'saasadmin',
            'sass_admindb',
        ])));

        $userPairs = array_values(array_filter([
            ['user' => (string) (env('SASS_ADMIN_DB_USER') ?: env('DB_USERNAME_admin', '')), 'pass' => (string) (env('SASS_ADMIN_DB_PASS') ?: env('DB_PASSWORD_admin', ''))],
            ['user' => (string) config('database.connections.mysql.username'), 'pass' => (string) config('database.connections.mysql.password')],
            ['user' => (string) env('DB_USERNAME', ''), 'pass' => (string) env('DB_PASSWORD', '')],
        ], function ($item) {
            return trim($item['user']) !== '';
        }));

        $hosts = array_values(array_unique(array_filter([env('DB_HOST', '127.0.0.1'), '127.0.0.1'])));
        $port = env('DB_PORT', '3306');

        foreach ($dbNameCandidates as $db) {
            foreach ($hosts as $h) {
                foreach ($userPairs as $pair) {
                    try {
                        $dsn = "mysql:host={$h};port={$port};dbname={$db};charset=utf8mb4";
                        $pdo = new \PDO($dsn, $pair['user'], $pair['pass'], [
                            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                            \PDO::ATTR_TIMEOUT => 2,
                        ]);
                        $sassPdo = $pdo;
                        return $sassPdo;
                    } catch (\Throwable $e) {}
                }
            }
        }

        return null;
    }

    /**
     * Ensure database schema is provisioned if the database is newly created or empty.
     */
    protected function ensureSchemaProvisioned(string $dbName): void
    {
        try {
            $hasAccounts = DB::select("SHOW TABLES LIKE 'accounts'");
            if (!empty($hasAccounts)) {
                return;
            }

            $templatePaths = [
                base_path('database/schema/whatsappbulk_clean_template.sql'),
                base_path('../database/schema/whatsappbulk_clean_template.sql'),
                base_path('database/replix_automation.sql'),
                base_path('../replix_automation.sql'),
                base_path('../../replix_automation.sql'),
            ];

            $sqlPath = null;
            foreach ($templatePaths as $p) {
                if (file_exists($p)) {
                    $sqlPath = $p;
                    break;
                }
            }

            if ($sqlPath && file_exists($sqlPath)) {
                $sqlContent = file_get_contents($sqlPath);
                if (!empty($sqlContent)) {
                    DB::unprepared($sqlContent);
                }
            }
        } catch (\Throwable $e) {
            Log::warning("TenantDatabaseMiddleware: Auto-import schema error for '{$dbName}': " . $e->getMessage());
        }
    }
}
