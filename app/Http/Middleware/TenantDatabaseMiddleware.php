<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TenantDatabaseMiddleware
{
    /**
     * Handle incoming request and dynamically resolve dynamic database for White Label agencies.
     *
     * KEY FIX: On cPanel, the launchshop MySQL user (bazaarwa_launchshop) has NO access
     * to the Sass Admin DB (bazaarwa_Sass_admindb). We must connect to the Sass Admin DB
     * using its OWN credentials (SASS_ADMIN_DB_USER / SASS_ADMIN_DB_PASSWORD) stored in .env.
     *
     * IMPORTANT: This middleware must run AFTER StartSession in Kernel.php
     */
    public function handle($request, Closure $next)
    {
        // Skip if custom domain middleware already resolved the database
        if ($request->attributes->get('custom_domain_db_resolved')) {
            Log::info("TenantMiddleware: Skipping - custom domain already resolved");
            return $next($request);
        }

        if ($request->attributes->get('wb_custom_domain_resolved') || (app()->bound('wb_custom_domain_resolved') && app('wb_custom_domain_resolved'))) {
            return $next($request);
        }

        $host = $request->getHost();
        $normalizedHost = strtolower(preg_replace('/^www\./', '', $host));
        $normalizedHost = preg_replace('/:\d+$/', '', $normalizedHost);

        // Permanently redirect launchshop subdomain to ecombuilder.* across whitelabels and SaaS admin (e.g. launchshop.saasreselling.in -> ecombuilder.saasreselling.in)
        // Main domain launchshop.in remains completely untouched
        if (str_starts_with($normalizedHost, 'launchshop.') && !in_array($normalizedHost, ['launchshop.in', 'launchshop.com', 'launchshop.top', 'launchshop.test', 'launchshop.local'])) {
            $targetHost = preg_replace('/^launchshop\./i', 'ecombuilder.', $host);
            $scheme = ($request->secure() || str_contains($request->fullUrl(), 'https://') || $request->header('x-forwarded-proto') === 'https') ? 'https' : 'http';
            $targetUrl = $scheme . '://' . $targetHost . $request->getRequestUri();
            return redirect()->to($targetUrl, 301);
        }

        $productPrefix = null;
        if (str_starts_with($normalizedHost, 'websitebuilder.') || str_starts_with($normalizedHost, 'website-builder.')) {
            $productPrefix = 'website-builder';
        } elseif (str_starts_with($normalizedHost, 'launchshop.') || str_starts_with($normalizedHost, 'checkout.') || str_starts_with($normalizedHost, 'ecombuilder.') || str_starts_with($normalizedHost, 'ecom-builder.')) {
            $productPrefix = 'launchshop';
        } elseif (str_starts_with($normalizedHost, 'whatsappbulk.') || str_starts_with($normalizedHost, 'whatsapp-bulk.') || str_starts_with($normalizedHost, 'whatsapp.') || str_starts_with($normalizedHost, 'wa.')) {
            $productPrefix = 'whatsappbulk';
        }

        $cleanHost = preg_replace('/^(launchshop|checkout|app|www|websitebuilder|website-builder|whatsappbulk|whatsapp-bulk|whatsapp|wa|ecombuilder|ecom-builder)\./i', '', $normalizedHost);
        $isWbSubdomain = ($productPrefix === 'website-builder');
        $envHost = strtolower((string) env('WEBSITE_HOST', ''));
        $appHost = strtolower((string) parse_url(env('APP_URL', ''), PHP_URL_HOST));

        $isPlatformSubdomain = function_exists('isPlatformSubdomainHost') && isPlatformSubdomainHost($cleanHost);
        if ($isPlatformSubdomain && !$isWbSubdomain) {
            $mainDb   = env('DB_DATABASE');
            $origUser = config('database.connections.mysql.username');
            $origPass = config('database.connections.mysql.password');
            $currDb   = config('database.connections.mysql.database');
            if (!empty($mainDb) && $currDb !== $mainDb) {
                $this->tryConnectDb($mainDb);
            }
            session()->forget(['tenant_db', 'tenant_agency_slug']);
            Log::info("TenantMiddleware: Platform subdomain '{$cleanHost}' stays on main DB.");
            return $next($request);
        }

        $agencyCheck = $this->findAgencyByDomain($cleanHost) ?? $this->findAgencyByDomain($normalizedHost);
        if (!$agencyCheck && str_contains($cleanHost, '.') && !$isPlatformSubdomain) {
            $subSlug = explode('.', $cleanHost)[0];
            $agencyCheck = $this->findAgencyBySlug($subSlug);
        }

        // Hard Rule: saasreselling.com is the platform main domain.
        // saasreselling.in is a White Label Agency domain that MUST switch to its agency database.
        $isSaasResellingMainDomain = in_array($cleanHost, ['saasreselling.com', 'www.saasreselling.com'], true)
            || in_array($normalizedHost, ['saasreselling.com', 'www.saasreselling.com'], true)
            || str_ends_with($normalizedHost, '.saasreselling.com');

        if ($isSaasResellingMainDomain) {
            $mainDb = env('DB_DATABASE');
            $currDb = config('database.connections.mysql.database');
            if (!empty($mainDb) && $currDb !== $mainDb) {
                $this->tryConnectDb($mainDb);
            }
            session()->forget(['tenant_db', 'tenant_agency_slug']);
            Log::info("TenantMiddleware: saasreselling.com main domain '{$normalizedHost}' strictly using main DB.");
            return $next($request);
        }

        $masterBaseHosts = array_values(array_unique(array_filter([
            'saasreselling.com',
            'www.saasreselling.com',
            '127.0.0.1',
            'localhost',
            $envHost,
            $appHost,
        ])));

        $isMasterHost = in_array($cleanHost, $masterBaseHosts, true) && !$agencyCheck;
        if (!$isMasterHost && !$agencyCheck) {
            foreach ($masterBaseHosts as $mHost) {
                $mHost = strtolower(trim($mHost));
                if (empty($mHost)) continue;
                if ($cleanHost === $mHost || $normalizedHost === $mHost) {
                    $isMasterHost = true;
                    break;
                }
            }
        }

        // Always protect SuperAdmin / Admin portal routes on Master Platform hosts from database switching
        if ($isMasterHost) {
            if ($request->is('X9_AdMiN-Portal_V7*') || ($request->is('admin*') && !$productPrefix)) {
                $mainDb = env('DB_DATABASE');
                $currDb = config('database.connections.mysql.database');
                if (!empty($mainDb) && $currDb !== $mainDb) {
                    $this->tryConnectDb($mainDb);
                }
                session()->forget(['tenant_db', 'tenant_agency_slug']);
                return $next($request);
            }
        }

        $isMainHostRequest = $isMasterHost;

        $isWbRequest = $isWbSubdomain
            || $request->is('website-builder*')
            || $request->is('wb-*')
            || $request->is('admin/customers*')
            || $request->is('admin/wb-*')
            || $request->is('admin/templates*')
            || $request->is('admin/packages*')
            || ($request->input('product_type') === 'website_builder')
            || ($request->input('is_website_builder') == 1)
            || (!$productPrefix && session()->has('wb_checkout_req'))
            || ($isWbSubdomain && $request->is('admin*'));

        if ($productPrefix === 'launchshop' && !$request->is('website-builder*') && !$request->is('wb-*')) {
            $isWbRequest = false;
        }

        if ($isWbRequest) {
            $targetProductSlug = 'website-builder';
        } elseif ($productPrefix === 'whatsappbulk') {
            $targetProductSlug = 'whatsappbulk';
        } else {
            $targetProductSlug = 'launchshop';
        }

        // 1. Check if explicit agency or tenant DB is passed in query param or session (scoped to current agency host)
        $agencySlug = $request->query('agency') ?? $request->query('tenant') ?? ($agencyCheck ? $agencyCheck->slug : session('tenant_agency_slug'));
        $hostSessionKey = "tenant_db_{$targetProductSlug}_" . md5($cleanHost);
        if ($productPrefix) {
            $tenantDb = $request->query('tenant_db') ?? session($hostSessionKey);
        } else {
            $tenantDb = $request->query('tenant_db') ?? session($hostSessionKey) ?? session('tenant_db');
        }

        // Main host should never continue with stale tenant DB from old session (unless explicit override or logged in WB customer)
        $hasExplicitTenantOverride = $request->query('agency') || $request->query('tenant') || $request->query('tenant_db');
        $isMainLandingPage = $isMainHostRequest && (!$request->segment(1) || in_array(strtolower($request->segment(1)), ['pricing', 'templates', 'login', 'register']));

        if (($isMainHostRequest && !$hasExplicitTenantOverride && !$isWbRequest && !session('wb_customer_email')) || ($isMainLandingPage && !$hasExplicitTenantOverride && !session('wb_customer_email'))) {
            if (session()->has('tenant_db') || session()->has('tenant_agency_slug')) {
                Log::info("TenantMiddleware: Clearing stale tenant session on main host '{$normalizedHost}'.");
            }
            session()->forget(['tenant_db', 'tenant_agency_slug', 'tenant_db_launchshop', 'tenant_db_website-builder']);
            $agencySlug = null;
            $tenantDb   = null;
        }

        // Guard: if session has a tenant_db, verify it still actually exists in MySQL
        if ($tenantDb && !$request->query('tenant_db')) {
            $exists = false;
            try {
                $rows   = DB::select("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?", [$tenantDb]);
                $exists = !empty($rows);
            } catch (\Throwable $e) {
                // ignore
            }
            if (!$exists) {
                Log::warning("TenantMiddleware: Stale session tenant_db '{$tenantDb}' — clearing.");
                session()->forget(['tenant_db', 'tenant_agency_slug', "tenant_db_{$targetProductSlug}"]);
                $tenantDb   = null;
                $agencySlug = null;
            }
        }

        // 2. Extract subdomain (e.g. wibro.launchshop.nooryak.in -> wibro)
        if (!$agencySlug && !$tenantDb && !$isPlatformSubdomain && !$agencyCheck) {
            $parts = explode('.', $host);
            if (count($parts) >= 3 && !in_array(strtolower($parts[0]), ['www', 'app', 'launchshop', 'checkout', 'admin', 'websitebuilder', 'website-builder', 'whatsappbulk', 'whatsapp', 'localhost', 'ecombuilder', 'ecom-builder'])) {
                $subCandidate = strtolower($parts[0]);
                $themeAliasMap = [
                    'ecomgrocery' => 'grocery2',
                    'grocery'     => 'vegetables',
                    'multipurpose'=> 'manti',
                ];
                if (isset($themeAliasMap[$subCandidate])) {
                    $subCandidate = $themeAliasMap[$subCandidate];
                }

                $isPlatformUser = false;
                try {
                    $isPlatformUser = \App\Models\User::where('username', $subCandidate)->exists();
                } catch (\Throwable $e) {
                    // fallback
                }

                if (!$isPlatformUser) {
                    $agencySlug = $parts[0];
                }
            }
        }

        // 3. Resolve target tenant database candidates
        $candidates = [];

        if ($tenantDb) {
            $candidates[] = $tenantDb;
        } elseif ($agencySlug) {
            $agency = $this->findAgencyBySlug($agencySlug);
            if ($agency) {
                $dbFromPivot = $this->findAgencyProductDb($agency->id, $targetProductSlug);
                if ($dbFromPivot) {
                    $candidates[] = $dbFromPivot;
                }
                $candidates[] = $this->findExistingDbBySlug($agency->slug ?? '', $targetProductSlug);
                $candidates[] = $this->findExistingDbBySlug($agencySlug, $targetProductSlug);
            } else {
                $candidates[] = $this->findExistingDbBySlug($agencySlug, $targetProductSlug);
            }
        } else {
            $isMain = $isMainHostRequest;

            if ($isWbRequest) {
                // 1. Extract subdomain or custom domain slug from URL path (e.g. /website-builder/{subdomain})
                $pathSubdomain = $this->extractWbSubdomainFromPath($request);
                if ($pathSubdomain) {
                    $wbSubDb = $this->findDbByWbSubdomain($pathSubdomain);
                    if ($wbSubDb) {
                        $candidates[] = $wbSubDb;
                    }
                }

                // 2. Check if request inputs contain a customer email or login string (e.g. during login / checkout / OTP)
                $reqEmail = $request->input('customer_email') ?? $request->input('email') ?? $request->input('login');
                if ($reqEmail && filter_var($reqEmail, FILTER_VALIDATE_EMAIL)) {
                    $emailDb = $this->findDbByWbCustomerEmail($reqEmail);
                    if ($emailDb) {
                        $candidates[] = $emailDb;
                    }
                }

                // 3. Check if active session or logged-in WB customer email has an associated tenant DB
                $sessionEmail = session('wb_customer_email') ?? (function_exists('Auth') && \Illuminate\Support\Facades\Auth::guard('wb_customer')->check() ? \Illuminate\Support\Facades\Auth::guard('wb_customer')->user()->email : null);
                if ($sessionEmail) {
                    $sessionDb = $this->findDbByWbCustomerEmail($sessionEmail);
                    if ($sessionDb) {
                        $candidates[] = $sessionDb;
                    }
                }

                // 4. Check if session('tenant_db') is already set
                if (session('tenant_db')) {
                    $candidates[] = session('tenant_db');
                }
            }

            if (!$isMain) {
                // 1. Check if domain is a LaunchShop custom domain across all databases dynamically
                try {
                    $lsDb = $this->findDbByLaunchShopCustomDomain($cleanHost, $host);
                    if ($lsDb) {
                        $candidates[] = $lsDb;
                        $request->attributes->set('is_launchshop_custom_domain', true);
                        app()->instance('is_launchshop_custom_domain', true);
                        try {
                            $cdAgencies = $this->sassQuery(
                                "SELECT a.id, a.name, a.slug, a.custom_domain FROM agency_products ap INNER JOIN agencies a ON a.id = ap.agency_id WHERE ap.db_name = ? LIMIT 1",
                                [$lsDb]
                            );
                            if (!empty($cdAgencies[0])) {
                                app()->instance('resolved_agency', $cdAgencies[0]);
                            }
                        } catch (\Throwable $agEx) {}
                        Log::info("TenantMiddleware: LaunchShop custom domain '{$cleanHost}' -> DB '{$lsDb}'");
                    }
                } catch (\Throwable $e) {
                    Log::warning("TenantMiddleware LaunchShop custom domain check error: " . $e->getMessage());
                }

                // 2. Check if domain belongs to an Agency (SaaS admin agencies table)
                $agency = $agencyCheck ?? $this->findAgencyByDomain($cleanHost) ?? $this->findAgencyByDomain($normalizedHost);
                if (!$agency && str_contains($cleanHost, '.')) {
                    $subSlug = explode('.', $cleanHost)[0];
                    $agency = $this->findAgencyBySlug($subSlug);
                }

                if ($agency) {
                    if (!app()->bound('resolved_agency')) {
                        app()->instance('resolved_agency', $agency);
                    }
                    $dbFromPivot = $this->findAgencyProductDb($agency->id, $targetProductSlug);
                    if ($dbFromPivot) {
                        $candidates[] = $dbFromPivot;
                    }
                    if (!empty($agency->slug)) {
                        $candidates[] = $this->findExistingDbBySlug($agency->slug, $targetProductSlug);
                    }
                    if (!empty($agency->name)) {
                        $candidates[] = $this->findExistingDbBySlug(\Illuminate\Support\Str::slug($agency->name), $targetProductSlug);
                    }
                    $candidates[] = $this->findExistingDbBySlug($cleanHost, $targetProductSlug);
                    $candidates[] = $this->findExistingDbBySlug(explode('.', $cleanHost)[0], $targetProductSlug);
                    Log::info("TenantMiddleware: domain '{$cleanHost}' -> agency '{$agency->name}'");
                } else {
                    $candidates[] = $this->findExistingDbBySlug($cleanHost, $targetProductSlug);
                    $candidates[] = $this->findExistingDbBySlug(explode('.', $cleanHost)[0], $targetProductSlug);
                }

                // 3. Check if domain is registered in wb_agency_settings across databases
                if (empty($candidates)) {
                    try {
                        $wbDb = $this->findDbByWbAgencyCustomDomain($cleanHost);
                        if ($wbDb) {
                            $candidates[] = $wbDb;
                            $request->attributes->set('is_wb_agency_custom_domain', true);
                        }
                    } catch (\Throwable $e) {
                        Log::warning("TenantMiddleware wb_agency_settings custom domain check error: " . $e->getMessage());
                    }
                }

                Log::info("TenantMiddleware: Domain '{$cleanHost}'. Candidate count: " . count($candidates));
            }
        }

        $candidates = array_values(array_unique(array_filter($candidates, function ($dbName) use ($targetProductSlug) {
            if ($targetProductSlug === 'launchshop') {
                if (preg_match('/_(webbuild|websitebuilder|website_buil|website_b)$/i', (string) $dbName)) {
                    return false;
                }
            }
            return true;
        })));

        // 4. Try connecting to candidates in order of priority
        $currentDb = config('database.connections.mysql.database');
        $origUser  = config('database.connections.mysql.username');
        $origUser  = config('database.connections.mysql.username');
        $origPass  = config('database.connections.mysql.password');

        $tenantUser = env('SASS_ADMIN_DB_USER', env('DB_USERNAME_admin', $origUser));
        $tenantPass = env('SASS_ADMIN_DB_PASS', env('DB_PASSWORD_admin', $origPass));

        $userPairs = array_values(array_filter([
            ['user' => $tenantUser, 'pass' => $tenantPass],
            ['user' => $origUser,   'pass' => $origPass],
        ], function ($item) {
            return !empty($item['user']);
        }));

        $switched = false;

        foreach ($candidates as $targetDb) {
            foreach ($userPairs as $pair) {
                $u = $pair['user'];
                $p = $pair['pass'];
                try {
                    DB::purge('mysql');
                    config([
                        'database.connections.mysql.database' => $targetDb,
                        'database.connections.mysql.username' => $u,
                        'database.connections.mysql.password' => $p,
                    ]);
                    DB::reconnect('mysql');
                    DB::connection('mysql')->getPdo(); // throws if DB inaccessible

                    session([
                        'tenant_db' => $targetDb,
                        "tenant_db_{$targetProductSlug}" => $targetDb,
                        "tenant_db_{$targetProductSlug}_" . md5($cleanHost) => $targetDb,
                        'tenant_agency_slug' => $agencySlug,
                    ]);
                    $request->attributes->set('tenant_db', $targetDb);
                    app()->instance('tenant_db', $targetDb);

                    // Auto-heal empty or un-provisioned tenant databases
                    try {
                        $checkTable  = $isWbRequest ? 'wb_customers' : 'packages';
                        $hasTable    = DB::select("SHOW TABLES LIKE '{$checkTable}'");
                        $hasLangs    = DB::select("SHOW TABLES LIKE 'languages'");
                        $hasAdmins   = DB::select("SHOW TABLES LIKE 'admins'");
                        $hasSettings = DB::select("SHOW TABLES LIKE 'basic_settings'");
                        $hasRoles    = DB::select("SHOW TABLES LIKE 'roles'");
                        $hasGateways = DB::select("SHOW TABLES LIKE 'payment_gateways'");

                        $adminCount = 0;
                        if (!empty($hasAdmins)) {
                            try {
                                $adminCount = DB::table('admins')->count();
                            } catch (\Throwable $e) {}
                        }

                        if (empty($hasTable) || empty($hasLangs) || empty($hasAdmins) || empty($hasSettings) || empty($hasRoles) || empty($hasGateways) || $adminCount === 0) {
                            Log::info("TenantMiddleware: Tenant DB '{$targetDb}' is missing core tables (roles/payment_gateways/admins) or default admin. Auto-importing clean schema template...");
                            $this->autoImportCleanSchemaTemplate($targetProductSlug);
                        }
                    } catch (\Throwable $checkEx) {
                        Log::warning("TenantMiddleware: Table check/import failed for '{$targetDb}': " . $checkEx->getMessage());
                    }

                    Log::info("TenantMiddleware: Switched to tenant DB '{$targetDb}' as user '{$u}'");
                    $switched = true;
                    break 2;
                } catch (\Throwable $e) {
                    Log::warning("TenantMiddleware: Candidate DB '{$targetDb}' connection failed as user '{$u}': " . $e->getMessage());
                    // Restore main DB connection before trying next candidate
                    try {
                        DB::purge('mysql');
                        config([
                            'database.connections.mysql.database' => $currentDb,
                            'database.connections.mysql.username' => $origUser,
                            'database.connections.mysql.password' => $origPass,
                        ]);
                        DB::reconnect('mysql');
                    } catch (\Throwable $restoreEx) {
                        Log::error("TenantMiddleware: Failed to restore main DB: " . $restoreEx->getMessage());
                    }
                }
            }
        }

        return $next($request);
    }

    /**
     * Get a PDO connection to the Sass Admin DB using its own credentials.
     *
     * On cPanel, the launchshop MySQL user (bazaarwa_launchshop) has NO cross-DB access.
     * We connect using the Sass Admin DB's own credentials.
     *
     * Reads from launchshop .env (supports two naming conventions):
     *   SASS_ADMIN_DB=bazaarwa_Sass_admindb       ← DB name
     *   DB_USERNAME_admin=bazaarwa_sass_admindb   ← DB user  (existing key)
     *   DB_PASSWORD_admin=<password>              ← DB pass  (existing key)
     *
     *   OR alternatively:
     *   SASS_ADMIN_DB_USER=bazaarwa_sass_admindb
     *   SASS_ADMIN_DB_PASS=<password>
     */
    protected function getSassAdminPdo(): ?\PDO
    {
        static $pdo = null;
        if ($pdo !== null) {
            return $pdo;
        }

        $dbName = env('SASS_ADMIN_DB') ?: env('DB_DATABASE_admin', 'sass_admin');
        $dbUser = env('SASS_ADMIN_DB_USER') ?: env('DB_USERNAME_admin');
        $dbPass = env('SASS_ADMIN_DB_PASS') ?: env('DB_PASSWORD_admin', '');

        $dbHost = env('SASS_ADMIN_DB_HOST', env('DB_HOST', '127.0.0.1'));
        $dbPort = env('SASS_ADMIN_DB_PORT', env('DB_PORT', '3306'));

        $cpanelUser = env('CPANEL_USER', 'nooryak');
        $dbNameCandidates = array_values(array_unique(array_filter([
            $dbName,
            strtolower($dbName),
            "{$cpanelUser}_sass_admindb",
            "{$cpanelUser}_Sass_admindb",
            'nooryak_sass_admindb',
            'nooryak_Sass_admindb',
            'bazaarwa_sass_admindb',
            'bazaarwa_Sass_admindb',
            'sass_admin',
            'sass_admindb',
        ])));

        $userPairs = array_values(array_filter([
            ['user' => (string)config('database.connections.mysql.username'), 'pass' => (string)config('database.connections.mysql.password')],
            ['user' => $dbUser, 'pass' => $dbPass],
            ['user' => env('DB_USERNAME'), 'pass' => env('DB_PASSWORD', '')],
            ['user' => 'root', 'pass' => ''],
        ], function ($item) {
            return !empty($item['user']) || $item['user'] === '';
        }));

        $hostsToTry = array_values(array_unique(array_filter([$dbHost, '127.0.0.1'])));

        foreach ($dbNameCandidates as $candDb) {
            foreach ($hostsToTry as $h) {
                foreach ($userPairs as $pair) {
                    try {
                        $dsn = "mysql:host={$h};port={$dbPort};dbname={$candDb};charset=utf8mb4";
                        $pdoInstance = new \PDO($dsn, $pair['user'], $pair['pass'], [
                            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
                            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_OBJ,
                            \PDO::ATTR_TIMEOUT            => 1,
                        ]);
                        $pdo = $pdoInstance;
                        return $pdo;
                    } catch (\Throwable $e) {
                        Log::debug("TenantMiddleware: Cannot connect to Sass Admin DB candidate '{$candDb}' on host '{$h}': " . $e->getMessage());
                    }
                }
            }
        }

        return null;
    }

    /**
     * Run a SELECT query against the Sass Admin DB.
     * Uses dedicated PDO if credentials are set, otherwise falls back to cross-DB via main connection.
     */
    protected function sassQuery(string $sql, array $bindings = []): array
    {
        // Try fast cross-db query first
        $sassDb = trim((string)(env('SASS_ADMIN_DB') ?: env('DB_DATABASE_admin', 'sass_admin')));
        $crossSql = preg_replace('/\bFROM\s+agencies\b/i',         "FROM {$sassDb}.agencies",         $sql);
        $crossSql = preg_replace('/\bFROM\s+agency_products\b/i',  "FROM {$sassDb}.agency_products",  $crossSql);
        $crossSql = preg_replace('/\bFROM\s+products\b/i',         "FROM {$sassDb}.products",          $crossSql);
        $crossSql = preg_replace('/\bJOIN\s+agencies\b/i',         "JOIN {$sassDb}.agencies",          $crossSql);
        $crossSql = preg_replace('/\bJOIN\s+agency_products\b/i',  "JOIN {$sassDb}.agency_products",   $crossSql);
        $crossSql = preg_replace('/\bJOIN\s+products\b/i',         "JOIN {$sassDb}.products",           $crossSql);
        $crossSql = preg_replace('/\bSHOW COLUMNS FROM\s+/i',      "SHOW COLUMNS FROM {$sassDb}.",      $crossSql);

        try {
            return DB::select($crossSql, $bindings);
        } catch (\Throwable $e) {}

        // Try dedicated Sass Admin connection (required on cPanel)
        $pdo = $this->getSassAdminPdo();
        if ($pdo) {
            try {
                $stmt = $pdo->prepare($sql);
                $stmt->execute($bindings);
                return $stmt->fetchAll(\PDO::FETCH_OBJ);
            } catch (\Throwable $e) {
                Log::debug("TenantMiddleware: sassQuery PDO error: " . $e->getMessage());
                return [];
            }
        }

        // Fallback: use main DB connection with cross-DB table prefix (works locally)
        $sassDb = env('SASS_ADMIN_DB', 'sass_admin');
        // Replace table names with prefixed versions in the SQL
        $sql = preg_replace('/\bFROM\s+agencies\b/i',         "FROM {$sassDb}.agencies",         $sql);
        $sql = preg_replace('/\bFROM\s+agency_products\b/i',  "FROM {$sassDb}.agency_products",  $sql);
        $sql = preg_replace('/\bFROM\s+products\b/i',         "FROM {$sassDb}.products",          $sql);
        $sql = preg_replace('/\bJOIN\s+agencies\b/i',         "JOIN {$sassDb}.agencies",          $sql);
        $sql = preg_replace('/\bJOIN\s+agency_products\b/i',  "JOIN {$sassDb}.agency_products",   $sql);
        $sql = preg_replace('/\bJOIN\s+products\b/i',         "JOIN {$sassDb}.products",           $sql);
        $sql = preg_replace('/\bSHOW COLUMNS FROM\s+/i',      "SHOW COLUMNS FROM {$sassDb}.",      $sql);

        try {
            return DB::select($sql, $bindings);
        } catch (\Throwable $e) {
            Log::debug("TenantMiddleware: sassQuery fallback error: " . $e->getMessage());
            return [];
        }
    }

    protected function findAgencyByDomain(string $cleanHost): ?object
    {
        $rootHost = preg_replace('/^(launchshop|checkout|app|www|websitebuilder|website-builder)\./i', '', $cleanHost);

        $domainParts = explode('.', $cleanHost);
        $apexDomain = count($domainParts) >= 2 ? implode('.', array_slice($domainParts, -2)) : $cleanHost;

        $sql = "SELECT id, name, slug, custom_domain FROM agencies
                WHERE custom_domain = ?
                   OR custom_domain = ?
                   OR custom_domain = ?
                   OR custom_domain = ?
                   OR custom_domain = ?
                   OR custom_domain = ?
                   OR custom_domain = ?
                   OR custom_domain = ?
                   OR custom_domain LIKE ?
                LIMIT 1";

        $rows = $this->sassQuery($sql, [
            $cleanHost,
            $rootHost,
            $apexDomain,
            "https://{$cleanHost}",
            "http://{$cleanHost}",
            "https://{$rootHost}",
            "http://{$rootHost}",
            "https://{$apexDomain}",
            "%{$apexDomain}%",
        ]);

        return $rows[0] ?? null;
    }

    protected function findAgencyBySlug(string $slug): ?object
    {
        $rows = $this->sassQuery(
            "SELECT id, name, slug, custom_domain FROM agencies WHERE slug = ? OR name LIKE ? LIMIT 1",
            [$slug, "%{$slug}%"]
        );

        return $rows[0] ?? null;
    }

    protected function findAgencyProductDb(int $agencyId, string $productSlug = 'launchshop'): ?string
    {
        // Check db_name column exists
        $cols = $this->sassQuery("SHOW COLUMNS FROM agency_products LIKE 'db_name'");
        if (empty($cols)) {
            Log::debug("TenantMiddleware: db_name column missing in agency_products.");
            return null;
        }

        $slugs = [$productSlug];
        if (in_array($productSlug, ['website-builder', 'websitebuilder'])) {
            $slugs = ['website-builder', 'websitebuilder'];
        } elseif (in_array($productSlug, ['launchshop', 'ecombuilder', 'ecom-builder'])) {
            $slugs = ['launchshop', 'ecombuilder', 'ecom-builder'];
        } elseif (in_array($productSlug, ['whatsappbulk', 'whatsapp-bulk', 'whatsapp'])) {
            $slugs = ['whatsappbulk', 'whatsapp-bulk', 'whatsapp'];
        }

        $placeholders = implode(',', array_fill(0, count($slugs), '?'));
        $params = array_merge([$agencyId], $slugs);

        $rows = $this->sassQuery(
            "SELECT ap.db_name
             FROM agency_products ap
             JOIN products p ON p.id = ap.product_id
             WHERE ap.agency_id = ?
               AND p.slug IN ({$placeholders})
               AND ap.db_name IS NOT NULL
               AND ap.db_name != ''
             LIMIT 1",
            $params
        );

        return $rows[0]->db_name ?? null;
    }

    protected function findExistingDbBySlug(string $slug, string $productSlug = 'launchshop'): ?string
    {
        if (empty($slug)) {
            return null;
        }

        $cpanelUser = env('CPANEL_USER', 'nooryak');
        $fullSlug   = str_replace('-', '_', strtolower($slug));
        $shortSlug  = substr($fullSlug, 0, 16);
        $isWb       = in_array($productSlug, ['website-builder', 'websitebuilder']);

        if ($isWb) {
            $candidates = [
                "{$cpanelUser}_ps_{$fullSlug}_webbuild",
                "{$cpanelUser}_ps_{$shortSlug}_webbuild",
                "{$cpanelUser}_ps_{$fullSlug}_websitebuilder",
                "{$cpanelUser}_ps_{$shortSlug}_websitebuilder",
                "nooryak_ps_{$fullSlug}_websitebuilder",
                "nooryak_ps_{$shortSlug}_websitebuilder",
                "bazaarwa_ps_{$fullSlug}_websitebuilder",
                "bazaarwa_ps_{$shortSlug}_websitebuilder",
                "nooryak_ps_{$fullSlug}_webbuild",
                "nooryak_ps_{$shortSlug}_webbuild",
                "{$cpanelUser}_ps_{$fullSlug}_website_buil",
                "{$cpanelUser}_ps_{$shortSlug}_website_buil",
                "{$cpanelUser}_ps_{$fullSlug}_website_b",
                "{$cpanelUser}_ps_{$shortSlug}_website_b",
                "{$cpanelUser}_{$fullSlug}_websitebuilder",
                "{$cpanelUser}_{$shortSlug}_websitebuilder",
                "nooryak_ps_{$fullSlug}_website_buil",
                "nooryak_ps_{$shortSlug}_website_buil",
                "nooryak_ps_{$fullSlug}_website_b",
                "nooryak_ps_{$shortSlug}_website_b",
                "nooryak_{$fullSlug}_websitebuilder",
                "nooryak_{$shortSlug}_websitebuilder",
                "bazaarwa_ps_{$fullSlug}_webbuild",
                "bazaarwa_ps_{$fullSlug}_website_buil",
                "bazaarwa_ps_{$shortSlug}_website_buil",
                "{$cpanelUser}_ps_{$fullSlug}_launchshop",
                "{$cpanelUser}_ps_{$shortSlug}_launchshop",
                "nooryak_ps_{$fullSlug}_launchshop",
                "nooryak_ps_{$shortSlug}_launchshop",
            ];
        } else {
            $candidates = [
                "{$cpanelUser}_ps_{$fullSlug}_launchsh",
                "{$cpanelUser}_ps_{$shortSlug}_launchsh",
                "{$cpanelUser}_ps_{$fullSlug}_launchshop",
                "{$cpanelUser}_ps_{$shortSlug}_launchshop",
                "{$cpanelUser}_{$fullSlug}_launchshop",
                "{$cpanelUser}_{$shortSlug}_launchshop",
                "nooryak_ps_{$fullSlug}_launchsh",
                "nooryak_ps_{$shortSlug}_launchsh",
                "nooryak_ps_{$fullSlug}_launchshop",
                "nooryak_ps_{$shortSlug}_launchshop",
                "nooryak_{$fullSlug}_launchshop",
                "nooryak_{$shortSlug}_launchshop",
                "bazaarwa_ps_{$fullSlug}_launchsh",
                "bazaarwa_ps_{$shortSlug}_launchsh",
                "bazaarwa_ps_{$fullSlug}_launchshop",
                "bazaarwa_ps_{$shortSlug}_launchshop",
            ];
        }

        $allCandidates = [];
        foreach ($candidates as $cand) {
            $allCandidates[] = $cand;
            $allCandidates[] = substr($cand, 0, 32);
        }
        $candidates = array_unique(array_filter($allCandidates));

        $origUser  = config('database.connections.mysql.username');
        $origPass  = config('database.connections.mysql.password');
        $currentDb = config('database.connections.mysql.database');

        $userPairs = array_values(array_filter([
            ['user' => $origUser, 'pass' => $origPass],
            ['user' => (string)env('DB_USERNAME'), 'pass' => (string)env('DB_PASSWORD', '')],
            ['user' => (string)env('SASS_ADMIN_DB_USER') ?: (string)env('DB_USERNAME_admin'), 'pass' => (string)env('SASS_ADMIN_DB_PASS') ?: (string)env('DB_PASSWORD_admin', '')],
            ['user' => 'root', 'pass' => ''],
        ], function ($item) {
            return !empty($item['user']) || $item['user'] === '';
        }));

        foreach ($candidates as $cand) {
            foreach ($userPairs as $pair) {
                try {
                    DB::purge('mysql');
                    config([
                        'database.connections.mysql.database' => $cand,
                        'database.connections.mysql.username' => $pair['user'],
                        'database.connections.mysql.password' => $pair['pass'],
                    ]);
                    DB::reconnect('mysql');
                    DB::connection('mysql')->getPdo();

                    // Found valid DB! Restore caller state before returning found DB name
                    DB::purge('mysql');
                    config([
                        'database.connections.mysql.database' => $currentDb,
                        'database.connections.mysql.username' => $origUser,
                        'database.connections.mysql.password' => $origPass,
                    ]);
                    DB::reconnect('mysql');
                    return $cand;
                } catch (\Throwable $e) {
                    // try next pair/candidate
                }
            }
        }

        // Restore original connection state
        try {
            DB::purge('mysql');
            config([
                'database.connections.mysql.database' => $currentDb,
                'database.connections.mysql.username' => $origUser,
                'database.connections.mysql.password' => $origPass,
            ]);
            DB::reconnect('mysql');
        } catch (\Throwable $e) {}

        return null;
    }

    protected function tryConnectDb(string $targetDb): bool
    {
        $origUser  = config('database.connections.mysql.username');
        $origPass  = config('database.connections.mysql.password');
        $currentDb = config('database.connections.mysql.database');

        $userPairs = array_values(array_filter([
            ['user' => $origUser, 'pass' => $origPass],
            ['user' => (string)env('DB_USERNAME'), 'pass' => (string)env('DB_PASSWORD', '')],
            ['user' => (string)env('SASS_ADMIN_DB_USER') ?: (string)env('DB_USERNAME_admin'), 'pass' => (string)env('SASS_ADMIN_DB_PASS') ?: (string)env('DB_PASSWORD_admin', '')],
            ['user' => 'root', 'pass' => ''],
        ], function ($item) {
            return !empty($item['user']) || $item['user'] === '';
        }));

        foreach ($userPairs as $pair) {
            try {
                DB::purge('mysql');
                config([
                    'database.connections.mysql.database' => $targetDb,
                    'database.connections.mysql.username' => $pair['user'],
                    'database.connections.mysql.password' => $pair['pass'],
                ]);
                DB::reconnect('mysql');
                DB::connection('mysql')->getPdo();
                return true;
            } catch (\Throwable $e) {
                // try next pair
            }
        }

        // Restore original connection state on failure
        try {
            DB::purge('mysql');
            config([
                'database.connections.mysql.database' => $currentDb,
                'database.connections.mysql.username' => $origUser,
                'database.connections.mysql.password' => $origPass,
            ]);
            DB::reconnect('mysql');
        } catch (\Throwable $e) {}

        return false;
    }

    protected function findDbByLaunchShopCustomDomain(string $cleanHost, string $host): ?string
    {
        $currentDb = config('database.connections.mysql.database');
        $allDbs = $this->getAllCandidateDatabases();

        $dedicatedDbs = array_values(array_diff($allDbs, [$currentDb]));
        $allDbs = array_merge($dedicatedDbs, [$currentDb]);

        $connectedDb = null;
        $anyMatchDb  = null;

        foreach ($allDbs as $dbName) {
            if (!$this->tryConnectDb($dbName)) {
                continue;
            }

            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('user_custom_domains')) {
                    $rows = DB::table('user_custom_domains')
                        ->where(function ($q) use ($host, $cleanHost) {
                            $q->where('requested_domain', $host)
                              ->orWhere('requested_domain', $cleanHost)
                              ->orWhere('requested_domain', 'www.' . $cleanHost)
                              ->orWhere('requested_domain', 'http://' . $cleanHost)
                              ->orWhere('requested_domain', 'https://' . $cleanHost)
                              ->orWhere('requested_domain', 'http://www.' . $cleanHost)
                              ->orWhere('requested_domain', 'https://www.' . $cleanHost)
                              ->orWhere('requested_domain', 'LIKE', '%' . $cleanHost . '%');
                        })
                        ->get();

                    foreach ($rows as $row) {
                        if ((int)($row->status ?? 0) === 1) {
                            $connectedDb = $dbName;
                            break 2;
                        }
                        if ($anyMatchDb === null) {
                            $anyMatchDb = $dbName;
                        }
                    }
                }
            } catch (\Throwable $e) {
                // continue searching next DB
            }
        }

        $this->restoreDbConnection($currentDb);

        return $connectedDb ?? $anyMatchDb ?? null;
    }

    protected function findDbByWbAgencyCustomDomain(string $cleanHost): ?string
    {
        $currentDb = config('database.connections.mysql.database');
        $allDbs = $this->getAllCandidateDatabases();
        $dedicatedDbs = array_values(array_diff($allDbs, [$currentDb]));
        $allDbs = array_merge($dedicatedDbs, [$currentDb]);

        $connectedDb = null;
        $anyMatchDb  = null;

        foreach ($allDbs as $dbName) {
            if (!$this->tryConnectDb($dbName)) {
                continue;
            }

            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('wb_agency_settings')) {
                    $rows = DB::table('wb_agency_settings')
                        ->whereNotNull('custom_domain')
                        ->where('custom_domain', '!=', '')
                        ->get();

                    foreach ($rows as $row) {
                        $stored = strtolower(trim(preg_replace('#^https?://#', '', $row->custom_domain ?? '')));
                        $stored = preg_replace('#^www\.#', '', $stored);
                        $stored = explode('/', $stored)[0];
                        $stored = preg_replace('/:\d+$/', '', $stored);

                        if ($stored === $cleanHost || (function_exists('wbHostsMatch') && wbHostsMatch($row->custom_domain ?? '', $cleanHost))) {
                            if ((int)($row->custom_domain_status ?? 0) === 1) {
                                $connectedDb = $dbName;
                                break 2;
                            }
                            if ($anyMatchDb === null) {
                                $anyMatchDb = $dbName;
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {
                // continue searching next DB
            }
        }

        $this->restoreDbConnection($currentDb);

        return $connectedDb ?? $anyMatchDb ?? null;
    }

    protected function extractWbSubdomainFromPath($request): ?string
    {
        $path = ltrim($request->getPathInfo(), '/');
        if (empty($path)) {
            return null;
        }

        $segments = explode('/', $path);
        if (str_starts_with($path, 'website-builder')) {
            $sub = strtolower(trim($segments[1] ?? ''));
        } else {
            $sub = strtolower(trim($segments[0] ?? ''));
        }

        if ($sub === '') {
            return null;
        }

        $reserved = [
            'website-builder', 'websitebuilder', 'agency-admin', 'agencyadmin', 'admin', 'login', 'logout', 'checkout', 'templates', 'pricing',
            'register', 'user', 'secret-login', 'midtrans', 'check-payment', 'process-checkout',
            'process-login', 'send-otp', 'verify-otp', 'process-template-purchase', 'assets', 'css', 'js', 'images', 'vendor',
        ];

        if (in_array($sub, $reserved, true)) {
            return null;
        }

        return $sub;
    }

    protected function findDbByWbSubdomain(string $subdomain): ?string
    {
        $cleanSub = strtolower(trim(preg_replace('#^https?://#', '', $subdomain)));
        $cleanSub = preg_replace('#^www\.#', '', $cleanSub);
        $cleanSub = explode('/', $cleanSub)[0];
        $cleanSub = preg_replace('/:\d+$/', '', $cleanSub);

        if (empty($cleanSub)) {
            return null;
        }

        $allDbs = $this->getAllCandidateDatabases();
        $currentDb = config('database.connections.mysql.database');

        $connectedDb      = null;
        $tenantCustomerDb = null;
        $anyCustomerDb    = null;
        $anyDomainDb      = null;

        foreach ($allDbs as $dbName) {
            if (!$this->tryConnectDb($dbName)) {
                continue;
            }

            try {
                $hasWbSettings  = \Illuminate\Support\Facades\Schema::hasTable('wb_agency_settings');
                $hasWbCustomers = \Illuminate\Support\Facades\Schema::hasTable('wb_customers');

                if ($hasWbSettings) {
                    $rows = DB::table('wb_agency_settings')
                        ->whereNotNull('custom_domain')
                        ->where('custom_domain', '!=', '')
                        ->get();

                    foreach ($rows as $row) {
                        $stored = strtolower(trim(preg_replace('#^https?://#', '', $row->custom_domain ?? '')));
                        $stored = preg_replace('#^www\.#', '', $stored);
                        $stored = explode('/', $stored)[0];
                        $stored = preg_replace('/:\d+$/', '', $stored);

                        if ($stored === $cleanSub || (function_exists('wbHostsMatch') && wbHostsMatch($row->custom_domain ?? '', $cleanSub))) {
                            if ((int)($row->custom_domain_status ?? 0) === 1) {
                                $connectedDb = $dbName;
                                break 2;
                            }
                            if ($anyDomainDb === null) {
                                $anyDomainDb = $dbName;
                            }
                        }
                    }
                }

                if ($hasWbCustomers) {
                    $c = DB::table('wb_customers')
                        ->where('subdomain', $cleanSub)
                        ->orWhere('email', $cleanSub)
                        ->first();
                    if ($c) {
                        $connectedDb = $dbName;
                        break;
                    }
                }
            } catch (\Throwable $e) {
                // continue searching next DB
            }
        }

        $this->restoreDbConnection($currentDb);

        return $connectedDb ?? $tenantCustomerDb ?? $anyCustomerDb ?? $anyDomainDb ?? null;
    }

    protected function findDbByWbCustomerEmail(string $email): ?string
    {
        $cleanEmail = strtolower(trim($email));
        if (empty($cleanEmail)) {
            return null;
        }

        $allDbs = $this->getAllCandidateDatabases();
        $currentDb = config('database.connections.mysql.database');

        foreach ($allDbs as $dbName) {
            if (!$this->tryConnectDb($dbName)) {
                continue;
            }

            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('wb_customers')) {
                    $c = DB::table('wb_customers')->where('email', $cleanEmail)->first();
                    if ($c) {
                        $this->restoreDbConnection($currentDb);
                        return $dbName;
                    }
                }
            } catch (\Throwable $e) {
                // continue
            }
        }

        $this->restoreDbConnection($currentDb);
        return null;
    }

    protected function getAllCandidateDatabases(): array
    {
        $allDbs = [];
        try {
            $rows = DB::select("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME NOT IN ('information_schema', 'mysql', 'performance_schema', 'sys')");
            foreach ($rows as $r) {
                if (!empty($r->SCHEMA_NAME)) {
                    $allDbs[] = $r->SCHEMA_NAME;
                }
            }
        } catch (\Throwable $e) {}

        try {
            $pdo = $this->getSassAdminPdo();
            if ($pdo) {
                $cols = $pdo->query("SHOW COLUMNS FROM agency_products LIKE 'db_name'");
                if ($cols && $cols->fetch()) {
                    $sql = "SELECT DISTINCT db_name FROM agency_products WHERE db_name IS NOT NULL AND db_name != ''";
                    foreach ($pdo->query($sql)->fetchAll(\PDO::FETCH_OBJ) as $row) {
                        if (!empty($row->db_name)) {
                            $allDbs[] = $row->db_name;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {}

        $currentDb = config('database.connections.mysql.database');
        if ($currentDb) {
            $allDbs[] = $currentDb;
        }

        return array_values(array_unique(array_filter($allDbs)));
    }

    protected function restoreDbConnection(string $targetDb): void
    {
        $this->tryConnectDb($targetDb);
    }

    /**
     * Auto-import the clean schema template into an empty tenant database.
     */
    private function autoImportCleanSchemaTemplate(string $productSlug = 'launchshop'): void
    {
        @set_time_limit(0);
        @ini_set('memory_limit', '512M');

        $isWb = in_array($productSlug, ['website-builder', 'websitebuilder']);
        $templateFile = $isWb ? 'website_builder_clean_template.sql' : 'launchshop_clean_template.sql';

        $cpanelUser = env('CPANEL_USER', 'nooryak');

        $paths = [
            database_path("schema/{$templateFile}"),
            base_path("../Sass_admin/database/schema/{$templateFile}"),
            "/home/{$cpanelUser}/public_html/database/schema/{$templateFile}",
            "/home/{$cpanelUser}/saasreselling.com/database/schema/{$templateFile}",
            "/home/{$cpanelUser}/launchshop.in/database/schema/{$templateFile}",
            "/home/nooryak/public_html/database/schema/{$templateFile}",
            "/home/nooryak/launchshop.in/database/schema/{$templateFile}",
            "/home/bazaarwa/public_html/database/schema/{$templateFile}",
            "/home/bazaarwa/launchshop.in/database/schema/{$templateFile}",
        ];

        $schemaFile = null;
        foreach ($paths as $path) {
            if (file_exists($path)) {
                $schemaFile = $path;
                break;
            }
        }

        if (!$schemaFile) {
            Log::warning("TenantMiddleware: {$templateFile} not found for auto-import.");
            return;
        }

        try {
            $pdo = DB::connection('mysql')->getPdo();
            $pdo->exec('SET FOREIGN_KEY_CHECKS=0;');

            $sql = file_get_contents($schemaFile);
            $statements = preg_split('/;\s*[\r\n]+/', $sql);

            foreach ($statements as $stmt) {
                $stmt = trim($stmt);
                if (!empty($stmt)) {
                    try {
                        $pdo->exec($stmt);
                    } catch (\Throwable $ex) {
                        // Ignore existing table or duplicate key errors during auto-import
                    }
                }
            }

            $pdo->exec('SET FOREIGN_KEY_CHECKS=1;');

            // Ensure default admin account exists
            try {
                $adminCount = DB::table('admins')->count();
                if ($adminCount === 0) {
                    DB::table('admins')->insert([
                        'username'   => 'admin',
                        'email'      => 'admin@websitebuilder.com',
                        'first_name' => 'Admin',
                        'last_name'  => 'User',
                        'password'   => \Illuminate\Support\Facades\Hash::make('password'),
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    Log::info("TenantMiddleware: Created default admin account in tenant DB.");
                }
            } catch (\Throwable $adminEx) {
                Log::warning("TenantMiddleware: Failed to create default admin in tenant DB: " . $adminEx->getMessage());
            }

            // Ensure default Razorpay test gateway credentials exist for onboarded agency
            try {
                $razorpayInfo = json_encode([
                    'key'      => 'rzp_test_T9UaATIMf1qeO8',
                    'secret'   => 'BQ9Z865NgRQrrIMCusfzmskZ',
                    'currency' => 'INR',
                    'status'   => 1
                ]);
                if (\Illuminate\Support\Facades\Schema::hasTable('payment_gateways')) {
                    $rzpRows = DB::table('payment_gateways')
                        ->whereRaw("LOWER(keyword) = 'razorpay' OR LOWER(name) = 'razorpay'")
                        ->orderBy('id', 'asc')
                        ->get();
                    if ($rzpRows->count() > 1) {
                        $keepId = $rzpRows->first()->id;
                        DB::table('payment_gateways')
                            ->whereRaw("LOWER(keyword) = 'razorpay' OR LOWER(name) = 'razorpay'")
                            ->where('id', '!=', $keepId)
                            ->delete();
                    }
                    DB::table('payment_gateways')->updateOrInsert(
                        ['keyword' => 'razorpay'],
                        ['title' => 'Razorpay', 'name' => 'Razorpay', 'type' => 'automatic', 'information' => $razorpayInfo, 'status' => 1]
                    );
                }
                if (\Illuminate\Support\Facades\Schema::hasTable('user_payment_gateways')) {
                    $userRzpRows = DB::table('user_payment_gateways')
                        ->whereRaw("LOWER(keyword) = 'razorpay' OR LOWER(name) = 'razorpay'")
                        ->orderBy('id', 'asc')
                        ->get();
                    $grouped = $userRzpRows->groupBy('user_id');
                    foreach ($grouped as $uId => $rows) {
                        if ($rows->count() > 1) {
                            $keepId = $rows->first()->id;
                            DB::table('user_payment_gateways')
                                ->where('user_id', $uId)
                                ->whereRaw("LOWER(keyword) = 'razorpay' OR LOWER(name) = 'razorpay'")
                                ->where('id', '!=', $keepId)
                                ->delete();
                        }
                    }
                    DB::table('user_payment_gateways')->whereRaw("LOWER(keyword) = 'razorpay' OR LOWER(name) = 'razorpay'")->update([
                        'information' => $razorpayInfo,
                        'status'      => 1
                    ]);
                }
            } catch (\Throwable $gwEx) {
                Log::warning("TenantMiddleware: Failed to seed Razorpay in tenant DB: " . $gwEx->getMessage());
            }

            Log::info("TenantMiddleware: Successfully auto-imported {$templateFile} into tenant DB.");
        } catch (\Throwable $e) {
            Log::error("TenantMiddleware: Auto-import failed: " . $e->getMessage());
        }
    }
}
