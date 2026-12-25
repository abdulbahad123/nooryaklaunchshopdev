<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RemoveArabicLanguages extends Command
{
    protected $signature = 'app:remove-arabic-languages';
    protected $description = 'Remove Arabic (ar / rtl=1) languages and their Arabic-only content across main and all accessible tenant databases.';

    public function handle(): int
    {
        $totalLangs = 0;
        $totalRows = 0;

        // 1. Clean default connection first
        [$langs, $rows] = $this->cleanConnection('mysql');
        $totalLangs += $langs;
        $totalRows += $rows;

        // 2. Discover and clean all accessible tenant / white-label agency databases
        $defaultDb = config('database.connections.mysql.database');
        try {
            $databases = DB::connection('mysql')->select('SHOW DATABASES');
            foreach ($databases as $dbObj) {
                $dbName = $dbObj->Database ?? $dbObj->database ?? null;
                if (
                    empty($dbName)
                    || $dbName === $defaultDb
                    || in_array($dbName, ['information_schema', 'mysql', 'performance_schema', 'sys'], true)
                ) {
                    continue;
                }
                try {
                    $connName = 'tenant_arabic_cleanup';
                    $baseConfig = config('database.connections.mysql');
                    $baseConfig['database'] = $dbName;
                    Config::set("database.connections.{$connName}", $baseConfig);
                    DB::purge($connName);

                    $schema = Schema::connection($connName);
                    if (!$schema->hasTable('user_languages') && !$schema->hasTable('user_item_contents')) {
                        continue;
                    }

                    [$tLangs, $tRows] = $this->cleanConnection($connName);
                    $totalLangs += $tLangs;
                    $totalRows += $tRows;
                    if ($tLangs > 0 || $tRows > 0) {
                        $this->info("Cleaned tenant DB [{$dbName}]: {$tLangs} user_languages, {$tRows} content rows.");
                    }
                } catch (\Throwable $e) {
                    // Skip databases the current MySQL user cannot access
                }
            }
        } catch (\Throwable $e) {
            // Ignore if SHOW DATABASES is restricted
        }

        $this->info("Total Arabic cleanup: {$totalLangs} user_languages, {$totalRows} content rows cleaned.");
        return Command::SUCCESS;
    }

    private function cleanConnection(string $conn): array
    {
        $db = DB::connection($conn);
        $schema = Schema::connection($conn);

        $deletedLangs = 0;
        $deletedRows = 0;

        if ($schema->hasTable('user_languages')) {
            $arabicUserLangIds = $db->table('user_languages')
                ->where('code', 'ar')
                ->orWhere('rtl', 1)
                ->pluck('id')
                ->all();

            if (!empty($arabicUserLangIds)) {
                $tablesWithLangId = [
                    'user_menus',
                    'user_hero_sliders',
                    'user_item_categories',
                    'user_item_sub_categories',
                    'user_item_contents',
                    'user_headers',
                    'user_footers',
                    'user_ulinks',
                    'user_page_contents',
                    'user_contacts',
                    'user_basic_extendes',
                    'user_howit_work_sections',
                    'user_variant_contents',
                    'user_about_us',
                    'user_about_us_features',
                    'user_sections',
                    'user_home_page_texts',
                    'user_blog_contents',
                    'user_blog_categories',
                    'user_faqs',
                    'user_counter_sections',
                    'user_counter_information',
                    'user_testimonials',
                    'user_about_testimonials',
                    'user_headings',
                    'labels',
                    'variant_contents',
                    'variant_option_contents',
                    'user_seos',
                    'user_page_headings',
                    'user_call_to_actions',
                ];

                foreach ($tablesWithLangId as $tbl) {
                    if ($schema->hasTable($tbl) && $schema->hasColumn($tbl, 'language_id')) {
                        $deletedRows += $db->table($tbl)->whereIn('language_id', $arabicUserLangIds)->delete();
                    }
                }

                $deletedLangs += $db->table('user_languages')->whereIn('id', $arabicUserLangIds)->delete();
            }

            $db->table('user_languages')->where('code', 'en')->update(['is_default' => 1, 'rtl' => 0]);
        }

        $arabicTextTables = [
            'user_item_categories',
            'user_item_sub_categories',
            'user_item_contents',
            'user_menus',
            'user_howit_work_sections',
            'user_hero_sliders',
            'user_banners',
            'user_tabs',
            'user_headers',
            'user_footers',
            'user_about_us',
            'user_about_us_features',
            'user_sections',
            'user_home_page_texts',
            'user_blog_contents',
            'user_blog_categories',
            'user_faqs',
            'user_counter_sections',
            'user_counter_information',
            'user_testimonials',
            'user_about_testimonials',
            'user_headings',
            'labels',
            'variant_contents',
            'variant_option_contents',
            'user_page_contents',
            'user_ulinks',
            'user_page_headings',
            'user_call_to_actions',
        ];
        foreach ($arabicTextTables as $tbl) {
            if (!$schema->hasTable($tbl)) {
                continue;
            }
            $rows = $db->table($tbl)->get();
            $arIds = $rows->filter(function ($row) {
                foreach ((array) $row as $val) {
                    if (is_string($val) && preg_match('/\p{Arabic}/u', $val)) {
                        return true;
                    }
                }
                return false;
            })->pluck('id')->all();
            if (!empty($arIds)) {
                $deletedRows += $db->table($tbl)->whereIn('id', $arIds)->delete();
            }
        }

        if ($schema->hasTable('user_items') && $schema->hasTable('user_item_contents')) {
            $orphanItemIds = $db->table('user_items')
                ->leftJoin('user_item_contents', 'user_items.id', '=', 'user_item_contents.item_id')
                ->whereNull('user_item_contents.id')
                ->pluck('user_items.id')
                ->all();
            if (!empty($orphanItemIds)) {
                foreach (['user_item_images', 'product_variations', 'product_variation_contents', 'product_variant_options', 'user_item_reviews', 'user_wishlists'] as $relTbl) {
                    if ($schema->hasTable($relTbl) && $schema->hasColumn($relTbl, 'item_id')) {
                        $db->table($relTbl)->whereIn('item_id', $orphanItemIds)->delete();
                    }
                }
                $deletedRows += $db->table('user_items')->whereIn('id', $orphanItemIds)->delete();
            }
        }

        if ($schema->hasTable('languages')) {
            $db->table('languages')->where('code', 'ar')->orWhere('rtl', 1)->delete();
            $db->table('languages')->where('code', 'en')->update(['is_default' => 1, 'rtl' => 0]);
        }

        return [$deletedLangs, $deletedRows];
    }
}
