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
            ];

            foreach ($tablesWithLangId as $tbl) {
                if (Schema::hasTable($tbl) && Schema::hasColumn($tbl, 'language_id')) {
                    $deletedRows += DB::table($tbl)->whereIn('language_id', $arabicUserLangIds)->delete();
                }
            }

            DB::table('user_languages')->whereIn('id', $arabicUserLangIds)->delete();
        }

        // Also delete Arabic-only records in case they were linked to an English language_id
        if (Schema::hasTable('user_item_categories')) {
            $cats = DB::table('user_item_categories')->select('id', 'name')->get();
            $arCatIds = $cats->filter(fn($c) => preg_match('/\p{Arabic}/u', (string) ($c->name ?? '')))->pluck('id')->all();
            if (!empty($arCatIds)) {
                $deletedRows += DB::table('user_item_categories')->whereIn('id', $arCatIds)->delete();
            }
        }
        if (Schema::hasTable('user_item_contents')) {
            $items = DB::table('user_item_contents')->select('id', 'title')->get();
            $arItemIds = $items->filter(fn($i) => preg_match('/\p{Arabic}/u', (string) ($i->title ?? '')))->pluck('id')->all();
            if (!empty($arItemIds)) {
                $deletedRows += DB::table('user_item_contents')->whereIn('id', $arItemIds)->delete();
            }
        }
        if (Schema::hasTable('user_menus')) {
            $menus = DB::table('user_menus')->select('id', 'menus')->get();
            $arMenuIds = $menus->filter(fn($m) => preg_match('/\p{Arabic}/u', (string) ($m->menus ?? '')))->pluck('id')->all();
            if (!empty($arMenuIds)) {
                $deletedRows += DB::table('user_menus')->whereIn('id', $arMenuIds)->delete();
            }
        }
        if (Schema::hasTable('user_howit_work_sections')) {
            $steps = DB::table('user_howit_work_sections')->select('id', 'title', 'text')->get();
            $arStepIds = $steps->filter(fn($s) => preg_match('/\p{Arabic}/u', (string) ($s->title ?? '') . (string) ($s->text ?? '')))->pluck('id')->all();
            if (!empty($arStepIds)) {
                $deletedRows += DB::table('user_howit_work_sections')->whereIn('id', $arStepIds)->delete();
            }
        }
        if (Schema::hasTable('user_hero_sliders')) {
            $sliders = DB::table('user_hero_sliders')->select('id', 'title', 'subtitle', 'btn_name')->get();
            $arSliderIds = $sliders->filter(fn($s) => preg_match('/\p{Arabic}/u', (string) ($s->title ?? '') . (string) ($s->subtitle ?? '') . (string) ($s->btn_name ?? '')))->pluck('id')->all();
            if (!empty($arSliderIds)) {
                $deletedRows += DB::table('user_hero_sliders')->whereIn('id', $arSliderIds)->delete();
            }
        }
        if (Schema::hasTable('user_banners')) {
            $banners = DB::table('user_banners')->select('id', 'title', 'subtitle', 'btn_text')->get();
            $arBannerIds = $banners->filter(fn($b) => preg_match('/\p{Arabic}/u', (string) ($b->title ?? '') . (string) ($b->subtitle ?? '') . (string) ($b->btn_text ?? '')))->pluck('id')->all();
            if (!empty($arBannerIds)) {
                $deletedRows += DB::table('user_banners')->whereIn('id', $arBannerIds)->delete();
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
