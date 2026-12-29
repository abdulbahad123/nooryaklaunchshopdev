<?php

namespace App\Http\Controllers\UserFront;

use App\Http\Controllers\Controller;
use App\Models\User\BasicSetting;
use App\Models\User\Language as UserLanguage;
use App\Models\User\ProductVariantOptionContent;
use App\Models\User\ProductVariation;
use App\Models\User\ProductVariationContent;
use App\Models\User\SEO;
use App\Models\User\UserCurrency;
use App\Models\User\UserItem;
use App\Models\User\UserItemCategory;
use App\Models\User\UserItemContent;
use App\Models\User\UserItemReview;
use App\Models\User\UserItemSubCategory;
use App\Models\VariantContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ShopController extends Controller
{
    public function Shop(Request $request, $slug = null, $slug1 = null,)
    {
        $user = app()->bound('user') ? app('user') : getUser();
        if (empty($user) || !is_object($user) || empty($user->id)) {
            $user = getUser();
        }
        $userCurrentLang = app()->bound('userCurrentLang') ? app('userCurrentLang') : null;
        if (empty($userCurrentLang) && !empty($user) && isset($user->id)) {
            $userCurrentLang = \App\Models\User\Language::where('user_id', $user->id)->first();
        }
        $uLang = $userCurrentLang ? $userCurrentLang->id : 0;
        $data['uLang'] = $uLang;

        $data['pageHeading'] = $this->getUserPageHeading($userCurrentLang);

        $nonArabicLangIds = UserLanguage::where('user_id', $user->id)
            ->where('code', '!=', 'ar')
            ->where('rtl', '!=', 1)
            ->pluck('id')
            ->all();

        $data['categories'] = $userCurrentLang ? UserItemCategory::with('subcategories')->where('language_id', $userCurrentLang->id)
            ->where([['user_id', $user->id], ['status', 1]])
            ->get() : collect();
        if ($data['categories']->isEmpty() && !empty($nonArabicLangIds)) {
            $data['categories'] = UserItemCategory::with('subcategories')
                ->where([['user_id', $user->id], ['status', 1]])
                ->whereIn('language_id', $nonArabicLangIds)
                ->get();
        }
        $data['categories'] = $data['categories']->filter(function ($cat) {
            return !preg_match('/\p{Arabic}/u', (string) ($cat->name ?? ''));
        })->values();

        $selected_category = $userCurrentLang ? UserItemCategory::with('variations')->where('slug', $request->category)->where('language_id', $userCurrentLang->id)
            ->where([['user_id', $user->id], ['status', 1]])
            ->select('id')
            ->first() : null;
        if (!$selected_category && $request->filled('category')) {
            $selected_category = UserItemCategory::with('variations')->where('slug', $request->category)
                ->where([['user_id', $user->id], ['status', 1]])
                ->select('id')
                ->first();
        }
        $data['selected_category'] = $selected_category;

        $selected_subcategory = UserItemSubCategory::with('variations')->where('slug', $request->subcategory)->where('language_id', $userCurrentLang->id)
            ->where([['user_id', $user->id], ['status', 1]])
            ->select('id')
            ->first();
        if (!$selected_subcategory && $request->filled('subcategory')) {
            $selected_subcategory = UserItemSubCategory::with('variations')->where('slug', $request->subcategory)
                ->where([['user_id', $user->id], ['status', 1]])
                ->select('id')
                ->first();
        }

        $data['selected_subcategory'] = $selected_subcategory;

        $selected_category_id = $selected_category ? $selected_category->id : null;
        $selected_subcategory_id = $selected_subcategory ? $selected_subcategory->id : null;

        if (!is_null($selected_category_id)) {
            $variants = VariantContent::where([['user_id', $user->id], ['language_id', $uLang]])
                ->where(function ($q) use ($selected_category_id) {
                    $q->where('category_id', $selected_category_id)->orWhereNull('category_id');
                })
                ->when($selected_subcategory_id, function ($query) use ($selected_subcategory_id) {
                    return $query->where('sub_category_id', $selected_subcategory_id);
                })
                ->get();
        } else {
            $variants = VariantContent::where([['user_id', $user->id], ['language_id', $uLang]])
                ->whereNull('category_id')
                ->get();
        }
        $data['variants'] = $variants->unique('variant_id');

        $category = $subcategory = $min = $max = $keyword = $sort = null;

        if ($request->filled('category')) {
            $category = UserItemCategory::where([['slug', $request['category']], ['user_id', $user->id]])->select('id')->first();
            if ($category) {
                $category = $category->id;
            } else {
                $category = null;
            }
        }
        if ($request->filled('subcategory')) {
            $subcategory = UserItemSubCategory::where([['slug', $request['subcategory']], ['user_id', $user->id]])->select('id')->first();
            if ($subcategory) {
                $subcategory = $subcategory->id;
            } else {
                $subcategory = null;
            }
        }
        $userCurrentCurr = app()->bound('userCurrentCurr') ? app('userCurrentCurr') : null;
        $currId = $userCurrentCurr ? $userCurrentCurr->id : null;
        $userSelectedCurrency = ($currId && !empty($user)) ? UserCurrency::where('id', $currId)->where('user_id', $user->id)->select('id', 'value', 'symbol')->first() : null;
        $userDefaultCurrency = !empty($user) ? UserCurrency::where([['is_default', 1], ['user_id', $user->id]])->select('id', 'value', 'symbol')->first() : null;

        if ($request->filled('min') && $request->filled('max')) {
            $min = (float) $request['min'];
            $max = (float) $request['max'];

            $currVal = $userSelectedCurrency->value ?? ($userCurrentCurr->value ?? 1);
            if ($userDefaultCurrency && $userCurrentCurr && $userDefaultCurrency->id != $userCurrentCurr->id && $currVal > 0) {
                $min = $min / $currVal;
                $max = $max / $currVal;
            }
        }
        $data['symbol'] = $userSelectedCurrency->symbol ?? ($userCurrentCurr->symbol ?? ($userDefaultCurrency->symbol ?? '₹'));
        if ($request->filled('keyword')) {
            $keyword = $request['keyword'];
        }
        if ($request->filled('sort')) {
            $sort = $request['sort'];
        }
        $on_sale = null;
        if ($request->filled('on_sale')) {
            $on_sale = $request->on_sale;
        }

        $arabicItemContentIds = \Illuminate\Support\Facades\DB::table('user_item_contents')
            ->join('user_items', 'user_items.id', '=', 'user_item_contents.item_id')
            ->where('user_items.user_id', $user->id)
            ->select('user_item_contents.id', 'user_item_contents.title')
            ->get()
            ->filter(fn($c) => preg_match('/\p{Arabic}/u', (string) ($c->title ?? '')))
            ->pluck('id')
            ->all();

        $data['items'] = UserItem::join('user_item_contents', 'user_items.id', '=', 'user_item_contents.item_id')
            ->leftJoin('user_item_categories', 'user_item_categories.id', '=', 'user_item_contents.category_id')
            ->leftJoin('user_item_sub_categories', 'user_item_sub_categories.id', '=', 'user_item_contents.subcategory_id')
            ->where('user_items.status', '=', 1)
            ->where(function ($q) {
                $q->where('user_item_categories.status', '=', 1)->orWhereNull('user_item_categories.status');
            })
            ->where('user_item_contents.language_id', '=', $uLang)
            ->when(!empty($arabicItemContentIds), function ($q) use ($arabicItemContentIds) {
                return $q->whereNotIn('user_item_contents.id', $arabicItemContentIds);
            })
            ->when($category, function ($query, $category) {
                return $query->where('user_item_categories.id', $category);
            })
            ->when($on_sale, function ($query) use ($on_sale) {
                return $on_sale === 'flash_sale'
                    ? $query->where('user_items.flash', 1)
                    : $query->where(function ($q) {
                        $q->where('user_items.flash', 1)
                            ->orWhere('user_items.previous_price', '>', 0);
                    });
            })
            ->when($subcategory, function ($query, $subcategory) {
                return $query->where('user_item_sub_categories.id', $subcategory)->where('user_item_sub_categories.status', '=', 1);
            })
            ->when(($min && $max), function ($query) use ($min, $max) {
                return $query->where('user_items.current_price', '>=', $min)->where('user_items.current_price', '<=', $max);
            })
            ->when($keyword, function ($query, $keyword) {
                return $query->where('user_item_contents.title', 'like', '%' . $keyword . '%');
            })
            ->select(
                'user_items.*',
                'user_items.id as item_id',
                // Alias all content columns to prevent user_item_contents.id from overwriting user_items.id
                'user_item_contents.id as content_id',
                'user_item_contents.item_id as content_item_id',
                'user_item_contents.language_id as content_language_id',
                'user_item_contents.title',
                'user_item_contents.slug as product_slug',
                'user_item_contents.summary',
                'user_item_contents.description',
                'user_item_contents.category_id',
                'user_item_contents.subcategory_id',
                'user_item_contents.label_id',
                // Category columns
                'user_item_categories.name as category_name',
                'user_item_categories.slug as category_slug'
            )
            ->when($sort, function ($query, $sort) {
                if ($sort == 'new') {
                    return $query->orderBy('user_items.created_at', 'desc');
                } else if ($sort == 'old') {
                    return $query->orderBy('user_items.created_at', 'asc');
                } elseif ($sort == 'ascending') {
                    return $query->orderBy('user_items.current_price', 'asc');
                } elseif ($sort == 'descending') {
                    return $query->orderBy('user_items.current_price', 'desc');
                }
            }, function ($query) {
                return $query->orderByDesc('user_items.id');
            })
            ->where('user_items.user_id', $user->id)
            ->paginate(12);

        if ($data['items']->isEmpty() && !empty($nonArabicLangIds)) {
            $data['items'] = UserItem::join('user_item_contents', 'user_items.id', '=', 'user_item_contents.item_id')
                ->leftJoin('user_item_categories', 'user_item_categories.id', '=', 'user_item_contents.category_id')
                ->leftJoin('user_item_sub_categories', 'user_item_sub_categories.id', '=', 'user_item_contents.subcategory_id')
                ->where('user_items.status', '=', 1)
                ->where('user_items.user_id', $user->id)
                ->whereIn('user_item_contents.language_id', $nonArabicLangIds)
                ->when(!empty($arabicItemContentIds), function ($q) use ($arabicItemContentIds) {
                    return $q->whereNotIn('user_item_contents.id', $arabicItemContentIds);
                })
                ->when($category, function ($query, $category) {
                    return $query->where('user_item_categories.id', $category);
                })
                ->when($on_sale, function ($query) use ($on_sale) {
                    return $on_sale === 'flash_sale'
                        ? $query->where('user_items.flash', 1)
                        : $query->where(function ($q) {
                            $q->where('user_items.flash', 1)
                                ->orWhere('user_items.previous_price', '>', 0);
                        });
                })
                ->when($subcategory, function ($query, $subcategory) {
                    return $query->where('user_item_sub_categories.id', $subcategory);
                })
                ->when(($min && $max), function ($query) use ($min, $max) {
                    return $query->where('user_items.current_price', '>=', $min)->where('user_items.current_price', '<=', $max);
                })
                ->when($keyword, function ($query, $keyword) {
                    return $query->where('user_item_contents.title', 'like', '%' . $keyword . '%');
                })
                ->select(
                    'user_items.*',
                    'user_items.id as item_id',
                    // Alias all content columns to prevent user_item_contents.id from overwriting user_items.id
                    'user_item_contents.id as content_id',
                    'user_item_contents.item_id as content_item_id',
                    'user_item_contents.language_id as content_language_id',
                    'user_item_contents.title',
                    'user_item_contents.slug as product_slug',
                    'user_item_contents.summary',
                    'user_item_contents.description',
                    'user_item_contents.category_id',
                    'user_item_contents.subcategory_id',
                    'user_item_contents.label_id',
                    // Category columns
                    'user_item_categories.name as category_name',
                    'user_item_categories.slug as category_slug'
                )
                ->when($sort, function ($query, $sort) {
                    if ($sort == 'new') {
                        return $query->orderBy('user_items.created_at', 'desc');
                    } else if ($sort == 'old') {
                        return $query->orderBy('user_items.created_at', 'asc');
                    } elseif ($sort == 'ascending') {
                        return $query->orderBy('user_items.current_price', 'asc');
                    } elseif ($sort == 'descending') {
                        return $query->orderBy('user_items.current_price', 'desc');
                    }
                }, function ($query) {
                    return $query->orderByDesc('user_items.id');
                })
                ->distinct()
                ->paginate(12);
        }

        $data['minPrice'] = UserItem::where([['status', 1], ['user_id', $user->id]])->min('current_price');
        $data['maxPrice'] = UserItem::where([['status', 1], ['user_id', $user->id]])->max('current_price');

        $data['all_category_product_count'] = UserItem::join('user_item_contents', 'user_items.id', '=', 'user_item_contents.item_id')
            ->leftJoin('user_item_categories', 'user_item_categories.id', '=', 'user_item_contents.category_id')
            ->leftJoin('user_item_sub_categories', 'user_item_sub_categories.id', '=', 'user_item_contents.subcategory_id')
            ->where([
                ['user_items.status', '=', 1],
                ['user_items.user_id', $user->id],
            ])
            ->when($uLang, function ($q) use ($uLang) {
                return $q->where('user_item_contents.language_id', $uLang);
            })
            ->where(function ($q) {
                $q->where('user_item_categories.status', '=', 1)->orWhereNull('user_item_categories.status');
            })
            ->where(function ($query) {
                $query->where('user_item_sub_categories.status', '=', 1)
                    ->orWhereNull('user_item_sub_categories.status'); // Allow NULL values
            })
            ->count();
        if ($data['all_category_product_count'] == 0) {
            $data['all_category_product_count'] = UserItem::where('user_id', $user->id)->where('status', 1)->count();
        }

        $data['seo'] = SEO::where('language_id', $uLang)->where('user_id', $user->id)
            ->select('shop_meta_keywords', 'shop_meta_description')
            ->first();
        $data['view_type'] = Session::has('view_type') ? Session::get('view_type') : null;
        $data['user'] = $user;
        $data['userBs'] = app()->bound('userBs') ? app('userBs') : ($user->basic_setting ?? null);
        $data['userCurrentLang'] = $userCurrentLang;
        $data['userCurrentCurr'] = $userCurrentCurr;
        $data['keywords'] = \App\Http\Helpers\Common::get_keywords();
        return themeView('shop', $data);
    }

    public function ShopSearch(Request $request)
    {
        $user = app()->bound('user') ? app('user') : getUser();
        if (empty($user) || !is_object($user) || empty($user->id)) {
            $user = getUser();
        }
        $userCurrentLang = app()->bound('userCurrentLang') ? app('userCurrentLang') : null;
        if (empty($userCurrentLang) && !empty($user) && isset($user->id)) {
            $userCurrentLang = \App\Models\User\Language::where('user_id', $user->id)->first();
        }
        $uLang = $userCurrentLang ? $userCurrentLang->id : 0;
        $data['uLang'] = $uLang;

        $nonArabicLangIds = UserLanguage::where('user_id', $user->id)
            ->where('code', '!=', 'ar')
            ->where('rtl', '!=', 1)
            ->pluck('id')
            ->all();

        $data['categories'] = $userCurrentLang ? UserItemCategory::with('subcategories')->where('language_id', $userCurrentLang->id)
            ->where([['user_id', $user->id], ['status', 1]])
            ->get() : collect();
        if ($data['categories']->isEmpty() && !empty($nonArabicLangIds)) {
            $data['categories'] = UserItemCategory::with('subcategories')
                ->where([['user_id', $user->id], ['status', 1]])
                ->whereIn('language_id', $nonArabicLangIds)
                ->get();
        }
        $data['categories'] = $data['categories']->filter(function ($cat) {
            return !preg_match('/\p{Arabic}/u', (string) ($cat->name ?? ''));
        })->values();

        $data['selected_category'] = $userCurrentLang ? UserItemCategory::with('variations')
            ->where([['slug', $request->category], ['language_id', $userCurrentLang->id], ['user_id', $user->id], ['status', 1]])
            ->select('id')
            ->first() : null;

        $data['selected_subcategory'] = $userCurrentLang ? UserItemSubCategory::with('variations')->where('slug', $request->subcategory)->where('language_id', $userCurrentLang->id)
            ->where([['user_id', $user->id], ['status', 1]])
            ->select('id')
            ->first() : null;
        $data['variants'] = VariantContent::where([['language_id', $uLang], ['user_id', $user->id]])->get()->unique('variant_id');

        $category = $subcategory = $min = $max = $keyword = $sort = $rating = $variants = $on_sale = null;

        if ($request->filled('category')) {
            $category = $userCurrentLang ? UserItemCategory::where([['slug', $request['category']], ['language_id', $userCurrentLang->id], ['user_id', $user->id], ['status', 1]])
                ->select('id')
                ->first() : null;
            if ($category) {
                $category = $category->id;
            } else {
                $category = null;
            }
        }
        if ($request->filled('subcategory')) {
            $subcategory = $userCurrentLang ? UserItemSubCategory::where([['slug', $request['subcategory']], ['language_id', $userCurrentLang->id], ['user_id', $user->id], ['status', 1]])
                ->select('id')
                ->first() : null;
            if ($subcategory) {
                $subcategory = $subcategory->id;
            } else {
                $subcategory = null;
            }
        }
        if ($request->filled('min') && $request->filled('max')) {
            $min = (float) $request['min'];
            $max = (float) $request['max'];

            $userCurrentCurr = app()->bound('userCurrentCurr') ? app('userCurrentCurr') : null;
            $currVal = $userCurrentCurr->value ?? 1;
            if ($currVal > 0) {
                $min = $min / $currVal;
                $max = $max / $currVal;
            }
        }
        if ($request->filled('keyword')) {
            $keyword = $request['keyword'];
        }
        if ($request->filled('sort')) {
            $sort = $request['sort'];
        }
        if ($request->filled('ratings')) {
            $rating = $request->ratings;
        }
        if ($request->filled('on_sale')) {
            $on_sale = $request->on_sale;
        }

        $productIds = [];
        $datas = [];

        if ($request->filled('variants')) {
            $variants = json_decode($request->variants, true);

            if (!empty($variants)) {
                foreach ($variants as $variant) {
                    $values = explode(':', $variant);
                    $variant_option = $values[0];
                    $variant_id = $values[1];

                    // get all item IDs that match the variant option and language
                    $variant_option_contents = ProductVariantOptionContent::where([
                        ['option_name', $variant_option],
                        ['language_id', $uLang]
                    ])->pluck('item_id')->toArray();

                    foreach ($variant_option_contents as $item_id) {
                        $datas[] = [
                            'variant_id' => $variant_id,
                            'item_id' => $item_id,
                            'option_name' => $variant_option
                        ];
                    }
                }
            }

            $productIds = array_unique(array_column($datas, 'item_id'));

            // now filter products that contain all selected variants
            foreach ($productIds as $key => $productId) {
                foreach ($variants as $variant) {
                    $values = explode(':', $variant);
                    $variant_option = $values[0];

                    $variant_exists = ProductVariantOptionContent::where([
                        ['option_name', $variant_option],
                        ['language_id', $uLang],
                        ['item_id', $productId]
                    ])->exists();

                    if (!$variant_exists) {
                        unset($productIds[$key]);
                        break;
                    }
                }
            }
        }

        // reset array keys
        $productIds = array_values($productIds);



        $data['uLang'] = $uLang;
        $items = UserItem::join('user_item_contents', 'user_items.id', '=', 'user_item_contents.item_id')
            ->leftJoin('user_item_categories', 'user_item_categories.id', '=', 'user_item_contents.category_id')
            ->leftJoin('user_item_sub_categories', 'user_item_sub_categories.id', '=', 'user_item_contents.subcategory_id')
            ->where('user_items.status', '=', 1)
            ->where(function ($q) {
                $q->where('user_item_categories.status', '=', 1)->orWhereNull('user_item_categories.status');
            })
            ->where('user_item_contents.language_id', '=', $uLang)
            ->when($category, function ($query, $category) {
                return $query->where('user_item_categories.id', $category);
            })
            ->when($on_sale, function ($query) use ($on_sale) {
                return $on_sale === 'flash_sale'
                    ? $query->where('user_items.flash', 1)
                    : $query->where(function ($q) {
                        $q->where('user_items.flash', 1)
                            ->orWhere('user_items.previous_price', '>', 0);
                    });
            })
            ->when($subcategory, function ($query, $subcategory) {
                return $query->where('user_item_sub_categories.id', $subcategory)->where('user_item_sub_categories.status', '=', 1);
            })
            ->when($min !== null && $max !== null, function ($query) use ($min, $max) {
                return $query->whereBetween('user_items.current_price', [$min, $max]);
            })
            ->when($keyword, function ($query, $keyword) {
                return $query->where('user_item_contents.title', 'like', '%' . $keyword . '%');
            })->when($rating, function ($query) use ($rating) {
                return $query->where('user_items.rating', '>=', $rating);
            })
            ->when($variants, function ($query) use ($productIds) {
                return $query->whereIn('user_items.id', $productIds);
            })
            ->select(
                'user_items.*',
                'user_items.id as item_id',
                // Alias all content columns to prevent user_item_contents.id from overwriting user_items.id
                'user_item_contents.id as content_id',
                'user_item_contents.item_id as content_item_id',
                'user_item_contents.language_id as content_language_id',
                'user_item_contents.title',
                'user_item_contents.slug as product_slug',
                'user_item_contents.summary',
                'user_item_contents.description',
                'user_item_contents.category_id',
                'user_item_contents.subcategory_id',
                'user_item_contents.label_id',
                // Category columns
                'user_item_categories.name as category_name',
                'user_item_categories.slug as category_slug'
            )
            ->when($sort, function ($query, $sort) {
                if ($sort == 'new') {
                    return $query->orderBy('user_items.created_at', 'desc');
                } else if ($sort == 'old') {
                    return $query->orderBy('user_items.created_at', 'asc');
                } elseif ($sort == 'ascending') {
                    return $query->orderByRaw('
                CASE
                    WHEN user_items.flash = true THEN user_items.current_price - (user_items.current_price * user_items.flash_amount / 100)
                    ELSE user_items.current_price
                END ASC
            ');
                } elseif ($sort == 'descending') {
                    return $query->orderByRaw('
                CASE
                    WHEN user_items.flash = true THEN user_items.current_price - (user_items.current_price * user_items.flash_amount / 100)
                    ELSE user_items.current_price
                END DESC
            ');
                }
            }, function ($query) {
                return $query->orderByDesc('user_items.id');
            })
            ->where('user_items.user_id', $user->id)
            ->paginate(12);

        if ($items->isEmpty() && !$category && !$subcategory && !$keyword && !$rating && !$variants && !$on_sale && $min === null && $max === null) {
            $items = UserItem::join('user_item_contents', 'user_items.id', '=', 'user_item_contents.item_id')
                ->leftJoin('user_item_categories', 'user_item_categories.id', '=', 'user_item_contents.category_id')
                ->leftJoin('user_item_sub_categories', 'user_item_sub_categories.id', '=', 'user_item_contents.subcategory_id')
                ->where('user_items.status', '=', 1)
                ->where('user_items.user_id', $user->id)
                ->select(
                    'user_items.*',
                    'user_items.id as item_id',
                    // Alias all content columns to prevent user_item_contents.id from overwriting user_items.id
                    'user_item_contents.id as content_id',
                    'user_item_contents.item_id as content_item_id',
                    'user_item_contents.language_id as content_language_id',
                    'user_item_contents.title',
                    'user_item_contents.slug as product_slug',
                    'user_item_contents.summary',
                    'user_item_contents.description',
                    'user_item_contents.category_id',
                    'user_item_contents.subcategory_id',
                    'user_item_contents.label_id',
                    // Category columns
                    'user_item_categories.name as category_name',
                    'user_item_categories.slug as category_slug'
                )
                ->orderByDesc('user_items.id')
                ->paginate(12);
        }

        $data['items'] = $items;
        $data['user'] = $user;
        $data['userBs'] = app()->bound('userBs') ? app('userBs') : ($user->basic_setting ?? null);
        $data['userCurrentLang'] = $userCurrentLang;
        $data['userCurrentCurr'] = app()->bound('userCurrentCurr') ? app('userCurrentCurr') : null;
        $data['keywords'] = \App\Http\Helpers\Common::get_keywords();


        if ($request->filled('view_type')) {
            Session::put('view_type', $request->view_type);
        }

        if (Session::get('view_type') == 'list') {
            return themeView('shop-list', $data)->render();
        } else {
            return themeView('shop-grid', $data)->render();
        }
    }

    public function shop_type(Request $request)
    {
        Session::put('view_type', $request->type);
        return redirect()->route('front.user.shop', getParam());
    }

    public function get_variation(Request $request)
    {
        $user = app('user');
        $userCurrentLang = app('userCurrentLang');

        $data['uLang'] = $userCurrentLang->id;

        $category_id = $subcategory_id = null;

        $category = UserItemCategory::where([['user_id', $user->id], ['slug', $request->category], ['status', 1]])->select('id')->first();

        if ($category) {
            $category_id = $category->id;
        }
        if ($request->filled('subcategory')) {
            $subcategory = UserItemSubCategory::where([['user_id', $user->id], ['slug', $request->subcategory]])->select('id')->first();
            if ($subcategory) {
                $subcategory_id = $subcategory->id;
            }
        }

        $variants = VariantContent::where([['user_id', $user->id], ['language_id', $userCurrentLang->id]])
            ->where(function ($q) use ($category_id) {
                if (!is_null($category_id)) {
                    $q->where('category_id', $category_id)->orWhereNull('category_id');
                } else {
                    $q->whereNull('category_id');
                }
            })
            ->when($subcategory_id, function ($query) use ($subcategory_id) {
                return $query->where('sub_category_id', $subcategory_id);
            })
            ->get();

        if ($request->filled('subcategory') && $variants == '[]') {
            $items = UserItemContent::where([
                ['category_id', $category_id],
                ['language_id', $userCurrentLang->id],
                ['subcategory_id', $subcategory_id]
            ])->get();
            $variantIds = [];
            if ($items) {
                foreach ($items as $item) {
                    if (check_variation($item->item_id)) {
                        $variantIds = array_merge(
                            $variantIds,
                            ProductVariationContent::where([
                                ['item_id', $item->item_id],
                                ['language_id', $userCurrentLang->id]
                            ])->pluck('variation_name')->toArray()
                        );
                    }
                }
            }
            $variants = VariantContent::whereIn('id', $variantIds)->where('language_id', $userCurrentLang->id)->get();
        }

        $data['variants'] = $variants->unique('variant_id');
        return themeView('variants', $data)->render();
    }

    public function get_productVariation($domain = null, ?Request $request = null)
    {
        if ($domain instanceof Request) {
            $request = $domain;
            $domain = null;
        } elseif (!$request) {
            $request = request();
        }

        $user = app()->bound('user') ? app('user') : getUser();
        if (empty($user) || !is_object($user) || empty($user->id)) {
            $user = getUser();
        }

        $userCurrentLang = app()->bound('userCurrentLang') ? app('userCurrentLang') : null;
        if (empty($userCurrentLang) && !empty($user) && isset($user->id)) {
            $userCurrentLang = \App\Models\User\Language::where('user_id', $user->id)->first();
        }
        $data['language_id'] = $userCurrentLang ? $userCurrentLang->id : 0;

        $userCurrentCurr = app()->bound('userCurrentCurr') ? app('userCurrentCurr') : null;
        if (empty($userCurrentCurr) && !empty($user)) {
            $userCurrentCurr = UserCurrency::where('user_id', $user->id)->where('is_default', 1)->first();
        }
        if (empty($userCurrentCurr)) {
            $fallbackCurr = new \stdClass();
            $fallbackCurr->symbol = '₹';
            $fallbackCurr->symbol_position = 'left';
            $fallbackCurr->value = 1;
            $fallbackCurr->text = 'INR';
            $userCurrentCurr = $fallbackCurr;
        }
        $data['userCurrentCurr'] = $userCurrentCurr;
        $data['user'] = $user;
        $data['userCurrentLang'] = $userCurrentLang;
        $data['keywords'] = \App\Http\Helpers\Common::get_keywords();

        $itemId = $request ? $request->input('item_id') : request()->input('item_id');
        $data['product_variations'] = ProductVariation::where('item_id', $itemId)->get();
        $data['item_id'] = $itemId;

        return themeView('variant-content', $data)->render();
    }

    public function productDetails($domain = null, $slug = null)
    {
        if (empty($slug)) {
            $slug = $domain;
        }
        $user = app('user');
        $userCurrentLang = app('userCurrentLang');
        $uLang = !empty($userCurrentLang) ? $userCurrentLang->id : 0;

        $itemContent = UserItemContent::where('slug', $slug)
            ->when(!empty($user), function ($q) use ($user) {
                return $q->where('user_id', $user->id);
            })
            ->first();

        if (empty($itemContent)) {
            $itemContent = UserItemContent::where('slug', $slug)->first();
        }

        if (empty($itemContent)) {
            abort(404);
        }

        $itemId = $itemContent->item_id;
        $data['uLang'] = $uLang;

        $data['product'] = UserItemContent::with('item', 'item.sliders', 'variations')
            ->where('language_id', '=', $uLang)
            ->where('item_id', $itemId)
            ->first();

        if (is_null($data['product'])) {
            $data['product'] = $itemContent;
        }

        $category_id = $data['product']->category_id ?? null;
        $category = !empty($category_id) ? UserItemCategory::where([['id', $category_id], ['status', 1]])->select('slug')->first() : null;
        $data['category_slug'] = @$category->slug;

        $data['related_product'] = UserItemContent::with('item', 'item.sliders', 'variations')
            ->where('language_id', '=', $uLang)
            ->where('category_id', '=', $category_id)
            ->where('slug', '!=', $slug)
            ->get();

        $data['ubs'] = (!empty($user) ? BasicSetting::where('user_id', $user->id)->first() : null) ?? app('userBs');

        $data['user'] = $user ?? (app('user') ?? getUser());
        $data['reviews'] = UserItemReview::where('item_id', $data['product']->item_id)->get();
        $data['product_variations'] = ProductVariation::where('item_id', $data['product']->item_id)->get();
        $data['item_id'] = $data['product']->item_id;
        return themeView('product_details', $data);
    }

    public function productDetailsQuickview($domain = null, $slug = null)
    {
        if (empty($slug)) {
            $slug = $domain;
        }
        $user = app()->bound('user') ? app('user') : getUser();
        $userCurrentLang = app()->bound('userCurrentLang') ? app('userCurrentLang') : null;
        if (empty($userCurrentLang) && !empty($user)) {
            $userCurrentLang = \App\Models\User\Language::where('user_id', $user->id)->first();
        }

        if (!empty($userCurrentLang)) {
            session()->put('user_lang', $userCurrentLang->code);
        }

        $uLang = $userCurrentLang ? $userCurrentLang->id : 0;
        $data['uLang'] = $uLang;

        $data['product'] = UserItemContent::with(['item', 'item.sliders', 'variations'])
            ->where('language_id', $uLang)
            ->where('slug', $slug)
            ->first();

        if (empty($data['product'])) {
            $data['product'] = UserItemContent::with(['item', 'item.sliders', 'variations'])
                ->where('slug', $slug)
                ->first();
        }

        if (empty($data['product'])) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        $data['item_id'] = $data['product']->item_id;

        $data['product_variations'] = ProductVariation::where('item_id', $data['product']->item_id)->get();
        $data['item_id'] = $data['product']->item_id;

        return themeView('partials.quick-view-modal', $data);
    }
}
