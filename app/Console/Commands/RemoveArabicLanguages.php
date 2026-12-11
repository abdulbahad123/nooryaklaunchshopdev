<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RemoveArabicLanguages extends Command
{
    protected $signature = 'app:remove-arabic-languages';
    protected $description = 'Remove Arabic (ar / rtl=1) languages and their Arabic-only content from the database, leaving English only.';

    public function handle(): int
    {
        $arabicUserLangIds = DB::table('user_languages')
            ->where('code', 'ar')
            ->orWhere('rtl', 1)
            ->pluck('id')
            ->all();

        $deletedRows = 0;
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
                'user_counter_informations',
                'user_testimonials',
                'user_seos',
                'user_page_headings',
                'user_call_to_actions',
            ];

            foreach ($tablesWithLangId as $tbl) {
                if (Schema::hasTable($tbl) && Schema::hasColumn($tbl, 'language_id')) {
                    $deletedRows += DB::table($tbl)->whereIn('language_id', $arabicUserLangIds)->delete();
                }
            }

            DB::table('user_languages')->whereIn('id', $arabicUserLangIds)->delete();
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
            'user_counter_informations',
            'user_testimonials',
            'user_page_contents',
            'user_ulinks',
            'user_page_headings',
            'user_call_to_actions',
        ];
        foreach ($arabicTextTables as $tbl) {
            if (!Schema::hasTable($tbl)) {
                continue;
            }
            $rows = DB::table($tbl)->get();
            $arIds = $rows->filter(function ($row) {
                foreach ((array) $row as $val) {
                    if (is_string($val) && preg_match('/\p{Arabic}/u', $val)) {
                        return true;
                    }
                }
                return false;
            })->pluck('id')->all();
            if (!empty($arIds)) {
                $deletedRows += DB::table($tbl)->whereIn('id', $arIds)->delete();
            }
        }

        // Remove Arabic from global admin languages table and ensure English is default
        if (Schema::hasTable('languages')) {
            DB::table('languages')->where('code', 'ar')->orWhere('rtl', 1)->delete();
            DB::table('languages')->where('code', 'en')->update(['is_default' => 1, 'rtl' => 0]);
        }

        // Ensure remaining user_languages have a default English language
        DB::table('user_languages')->where('code', 'en')->update(['is_default' => 1, 'rtl' => 0]);

        $this->info('Arabic languages removed: ' . count($arabicUserLangIds) . ' user_languages, ' . $deletedRows . ' content rows cleaned.');
        return Command::SUCCESS;
    }
}
