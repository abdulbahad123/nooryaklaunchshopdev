<?php

namespace App\Http\Controllers\WebsiteBuilder;

use App\Http\Controllers\Controller;
use App\Models\WebsiteBuilder\WbAgencySetting;
use App\Models\WebsiteBuilder\WbAgencyInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AgencyAdminController extends Controller
{
    public static function isFiveThemesTemplate($customer = null): bool
    {
        // Only apply to theme demo admin sessions, NOT for real registered customers!
        if (session('wb_demo_admin')) {
            return true;
        }

        return false;
    }

    public static function normalizeTemplateSlug(?string $slug): string
    {
        if (empty($slug)) {
            return 'digital_agency';
        }
        $s = strtolower(trim((string)$slug));
        if (in_array($s, ['interior', 'interiorcraft', 'interior_template', 'interior_agency'], true) || str_contains($s, 'interior')) {
            return 'interior';
        }
        if (in_array($s, ['texigo', 'taxigo', 'taxigo mobility', 'texigo_agency', 'texigo_theme', 'taxi', 'tex'], true) || str_contains($s, 'taxi') || str_contains($s, 'texigo')) {
            return 'texigo';
        }
        if (in_array($s, ['construction', 'buildcraft', 'construction_agency', 'construction_theme', 'build'], true) || str_contains($s, 'construct') || str_contains($s, 'buildcraft')) {
            return 'construction';
        }
        if (in_array($s, ['evently', 'evently_theme', 'event', 'events'], true) || str_contains($s, 'evently')) {
            return 'evently';
        }
        if (in_array($s, ['real_estate', 'realestate', 'real-estate', 'elitenest', 'real_estate_theme', 'real_estate_agency'], true) || str_contains($s, 'real_estate') || str_contains($s, 'realestate') || str_contains($s, 'elitenest')) {
            return 'real_estate';
        }
        if (in_array($s, ['salon_spa', 'salon-spa', 'salonspa', 'salon', 'spa', 'glowstudio', 'salon_spa_theme'], true) || str_contains($s, 'salon') || str_contains($s, 'glowstudio')) {
            return 'salon_spa';
        }
        if (in_array($s, ['gym_fitness', 'gym-fitness', 'gymfitness', 'gym', 'fitness', 'fitzone', 'gym_fitness_theme'], true) || str_contains($s, 'gym') || str_contains($s, 'fitzone') || str_contains($s, 'fitness')) {
            return 'gym_fitness';
        }
        if (in_array($s, ['doctor_clinic', 'doctor-clinic', 'doctorclinic', 'doctor', 'clinic', 'medical', 'healthcare', 'careplus', 'doctor_clinic_theme'], true) || str_contains($s, 'doctor') || str_contains($s, 'clinic') || str_contains($s, 'careplus') || str_contains($s, 'medical')) {
            return 'doctor_clinic';
        }
        if (in_array($s, ['finance', 'financia', 'finance_theme', 'financial', 'loan', 'loans'], true) || str_contains($s, 'financ')) {
            return 'finance';
        }
        return 'digital_agency';
    }

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            // Task 1: Restrict demo admin from changing or deleting demo themes content
            if (session('wb_demo_admin')) {
                $currentRoute = $request->route() ? $request->route()->getName() : null;
                $allowedDemoRoutes = [
                    'website-builder.agency-admin.logout',
                ];
                if (!in_array($currentRoute, $allowedDemoRoutes) && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
                    if ($request->expectsJson() || $request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'status'  => 'error',
                            'message' => 'Action disabled in Demo Mode: Demo theme content is protected and cannot be changed.'
                        ], 403);
                    }
                    return redirect()->back()->with('warning', 'Action disabled in Demo Mode: Demo theme content is protected and cannot be changed.');
                }
            }

            $customer = $this->getAuthenticatedCustomer();
            if ($customer && !empty($customer->expire_date) && !session('wb_demo_admin') && !self::isFiveThemesTemplate($customer)) {
                try {
                    $expDate = \Carbon\Carbon::parse($customer->expire_date);
                    $now = \Carbon\Carbon::now();
                    $diffSeconds = $now->diffInSeconds($expDate, false);
                    // If expired by more than 2 minutes (120 seconds)
                    if ($diffSeconds < -120) {
                        $currentRoute = $request->route() ? $request->route()->getName() : null;
                        $allowedRoutes = [
                            'website-builder.agency-admin.subscription',
                            'website-builder.agency-admin.renew',
                            'website-builder.agency-admin.subscription.renew',
                            'website-builder.agency-admin.logout',
                        ];
                        if (!in_array($currentRoute, $allowedRoutes)) {
                            session()->flash('warning', 'Your website plan has expired. Navigation has been locked. Please renew your plan below.');
                            return redirect()->route('website-builder.agency-admin.subscription');
                        }
                    }
                } catch (\Throwable $e) {}
            }
            return $next($request);
        });
    }

    private function getAuthenticatedCustomerId()
    {
        $id = \Illuminate\Support\Facades\Auth::guard('wb_customer')->id() ?? session('wb_customer_id');

        if (!$id && Schema::hasTable('wb_customers')) {
            // Check host subdomain first (e.g. agent4.saasreselling.com, agentll.saasreselling.com)
            try {
                $host = strtolower(request()->getHost());
                $parts = explode('.', $host);
                if (count($parts) >= 3 && !in_array($parts[0], ['www', 'app', 'websitebuilder', 'launchshop', 'admin'])) {
                    $subCandidate = strtolower($parts[0]);
                    $subCustomer = \App\Models\WebsiteBuilder\WbCustomer::where('subdomain', $subCandidate)->first();
                    if ($subCustomer) {
                        $id = $subCustomer->id;
                        session(['wb_customer_id' => $id]);
                    }
                }
            } catch (\Throwable $e) {}

            if (!$id && session()->has('wb_customer_email')) {
                $c = \App\Models\WebsiteBuilder\WbCustomer::where('email', session('wb_customer_email'))->first();
                if ($c) {
                    $id = $c->id;
                    session(['wb_customer_id' => $id]);
                }
            } elseif (!$id && \Illuminate\Support\Facades\Auth::check()) {
                $authUser = \Illuminate\Support\Facades\Auth::user();
                if ($authUser && !empty($authUser->email)) {
                    $c = \App\Models\WebsiteBuilder\WbCustomer::where('email', $authUser->email)->first();
                    if ($c) {
                        $id = $c->id;
                        session(['wb_customer_id' => $id]);
                    }
                }
            }
        }

        return $id;
    }

    private function getAuthenticatedCustomer()
    {
        $customerId = $this->getAuthenticatedCustomerId();
        if ($customerId && Schema::hasTable('wb_customers')) {
            return \App\Models\WebsiteBuilder\WbCustomer::find($customerId);
        }
        return null;
    }

    private function getLiveUrl($customer = null)
    {
        // 1. For demo admin sessions, always return the correct template's demo/preview URL
        if (session('wb_demo_admin')) {
            $demoTmpl = session('demo_template', 'digital_agency');
            $demoRouteMap = [
                'interior'     => route('website-builder.templates.interior'),
                'texigo'       => route('website-builder.templates.texigo'),
                'construction' => route('website-builder.templates.construction'),
                'evently'      => route('website-builder.templates.evently'),
                'real_estate'  => route('website-builder.templates.real_estate'),
                'salon_spa'    => route('website-builder.templates.salon_spa'),
                'gym_fitness'  => route('website-builder.templates.gym_fitness'),
                'doctor_clinic' => route('website-builder.templates.doctor_clinic'),
                'digital_agency' => route('website-builder.templates.digital_agency'),
            ];
            return $demoRouteMap[$demoTmpl] ?? route('website-builder.templates.digital_agency');
        }

        // 2. For real/secret logged-in customers
        if (!$customer) {
            $customer = $this->getAuthenticatedCustomer();
        }
        if ($customer && !empty($customer->subdomain)) {
            try {
                if (Schema::hasTable('wb_agency_settings')) {
                    $agencySetting = WbAgencySetting::where('customer_id', $customer->id)
                        ->whereNotNull('custom_domain')
                        ->where('custom_domain', '!=', '')
                        ->where('custom_domain_status', 1)
                        ->first();
                    if ($agencySetting && !empty($agencySetting->custom_domain)) {
                        $cd = normalizeWbHost($agencySetting->custom_domain);
                        if (!empty($cd)) {
                            return 'https://' . $cd;
                        }
                    }
                }
            } catch (\Throwable $e) {}
            return route('website-builder.subdomain.site', ['subdomain' => $customer->subdomain]);
        }
        return route('website-builder.templates.digital_agency');
    }

    private function getAgencySetting()
    {
        $customerId = $this->getAuthenticatedCustomerId();
        $rawTemplate = request('template') ?: session('demo_template', 'digital_agency');
        $demoTemplate = self::normalizeTemplateSlug($rawTemplate);
        session(['demo_template' => $demoTemplate]);

        if (!$customerId || session('wb_demo_admin')) {
            $setting = WbAgencySetting::getDemoDefaults($demoTemplate);
        } else {
            $setting = WbAgencySetting::getDefaults($customerId);
        }

        if ($setting) {
            $activeType = self::normalizeTemplateSlug($setting->template_type ?: $demoTemplate);
            if ($activeType !== 'digital_agency') {
                $setting->healThemeDefaults($activeType);
            }
            WbAgencySetting::applyEditableSectionDefaults($setting, $activeType, false);
        }

        return $setting;
    }

    public function dashboard()
    {
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        $inquiriesCount = 0;
        $recentInquiries = [];
        $rideBookingsCount = 0;
        $rideBookings = [];
        $siteVisitBookingsCount = 0;
        $siteVisitBookings = [];

        try {
            if (Schema::hasTable('wb_agency_inquiries')) {
                $baseQuery = WbAgencyInquiry::query();
                if ($customer && !session('wb_demo_admin')) {
                    $baseQuery->where('customer_id', $customer->id);
                } elseif (session('wb_demo_admin')) {
                    $baseQuery->whereNull('customer_id');
                }
                $inquiriesCount = (clone $baseQuery)->count();
                $recentInquiries = (clone $baseQuery)->latest()->take(5)->get();
                $rideBookingsCount = (clone $baseQuery)->where('subject', 'like', 'Ride Booking:%')->count();
                $rideBookings = (clone $baseQuery)->where('subject', 'like', 'Ride Booking:%')->latest()->take(8)->get();
                $siteVisitBookingsCount = (clone $baseQuery)->where('subject', 'like', 'Site Visit Booking:%')->count();
                $siteVisitBookings = (clone $baseQuery)->where('subject', 'like', 'Site Visit Booking:%')->latest()->take(8)->get();
            }
        } catch (\Throwable $e) {
            // handle fallback
        }

        return view('website_builder.agency_template.admin.dashboard', compact('agency', 'customer', 'liveUrl', 'inquiriesCount', 'recentInquiries', 'rideBookingsCount', 'rideBookings', 'siteVisitBookingsCount', 'siteVisitBookings'));
    }

    public function homePage()
    {
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.home', compact('agency', 'customer', 'liveUrl'));
    }

    public function aboutPage()
    {
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.about', compact('agency', 'customer', 'liveUrl'));
    }

    public function contactPage()
    {
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.contact', compact('agency', 'customer', 'liveUrl'));
    }

    public function formSettingsPage()
    {
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.form_settings', compact('agency', 'customer', 'liveUrl'));
    }

    public function footerPage()
    {
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.footer', compact('agency', 'customer', 'liveUrl'));
    }

    public function footerCtaPage()
    {
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.footer_cta', compact('agency', 'customer', 'liveUrl'));
    }

    public function counterPage()
    {
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.counter', compact('agency', 'customer', 'liveUrl'));
    }

    public function eventsPage()
    {
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.events', compact('agency', 'customer', 'liveUrl'));
    }

    public function realEstatePage()
    {
        $agency = $this->getAgencySetting();
        $activeTheme = self::normalizeTemplateSlug($agency->template_type ?? session('demo_template', 'digital_agency'));
        if ($activeTheme !== 'real_estate') {
            return redirect()->route('website-builder.agency-admin.index')
                ->with('error', 'Properties & Land settings are only available for the Elite Real Estate theme.');
        }
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.real_estate', compact('agency', 'customer', 'liveUrl'));
    }

    public function realEstateItemForm(Request $request)
    {
        $agency = $this->getAgencySetting();
        $activeTheme = self::normalizeTemplateSlug($agency->template_type ?? session('demo_template', 'digital_agency'));
        if ($activeTheme !== 'real_estate') {
            return redirect()->route('website-builder.agency-admin.index')
                ->with('error', 'Properties & Land settings are only available for the Elite Real Estate theme.');
        }
        $rawKind = $request->query('kind');
        $kind = ($rawKind === 'land') ? 'land' : (($rawKind === 'hero_slide') ? 'hero_slide' : 'property');
        $index = $request->has('index') && $request->query('index') !== '' ? (int) $request->query('index') : null;
        $re = WbAgencySetting::safeJsonDecodeArray($agency->real_estate_data);
        $defaults = WbAgencySetting::createRealEstateDefaultInstance()->real_estate_data;
        if ($kind === 'land') {
            $list = !empty($re['lands']) ? $re['lands'] : ($defaults['lands'] ?? []);
        } elseif ($kind === 'hero_slide') {
            $list = !empty($re['hero_slides']) ? $re['hero_slides'] : ($defaults['hero_slides'] ?? []);
        } else {
            $list = !empty($re['properties']) ? $re['properties'] : ($defaults['properties'] ?? []);
        }

        $item = ($index !== null && isset($list[$index])) ? $list[$index] : [];
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.real_estate_item', compact('agency', 'customer', 'liveUrl', 'kind', 'index', 'item'));
    }

    public function saveRealEstateItem(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('error', 'Demo Admin is read-only. Please sign in with a customer account to save changes.');
        }
        $setting = $this->getAgencySetting();
        $rawKind = $request->input('kind');
        $kind = ($rawKind === 'land') ? 'land' : (($rawKind === 'hero_slide') ? 'hero_slide' : 'property');
        $index = $request->filled('index') ? (int) $request->input('index') : null;

        $re = WbAgencySetting::safeJsonDecodeArray($setting->real_estate_data);
        $defaults = WbAgencySetting::createRealEstateDefaultInstance()->real_estate_data;
        $key = ($kind === 'land') ? 'lands' : (($kind === 'hero_slide') ? 'hero_slides' : 'properties');
        $list = !empty($re[$key]) ? array_values($re[$key]) : ($defaults[$key] ?? []);

        $itemData = $request->input('item', []);
        if (!is_array($itemData)) {
            $itemData = [];
        }

        if ($request->hasFile('main_image_file') && $request->file('main_image_file')->isValid()) {
            $file = $request->file('main_image_file');
            $fileName = 're_' . $kind . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/website_builder'), $fileName);
            $itemData['image'] = 'uploads/website_builder/' . $fileName;
        }
        if ($request->hasFile('mobile_image_file') && $request->file('mobile_image_file')->isValid()) {
            $mf = $request->file('mobile_image_file');
            $mFileName = 're_' . $kind . '_mobile_' . time() . '_' . rand(100, 999) . '.' . $mf->getClientOriginalExtension();
            $mf->move(public_path('uploads/website_builder'), $mFileName);
            $itemData['mobile_image'] = 'uploads/website_builder/' . $mFileName;
        }

        // Collect kept gallery slides + newly uploaded slider images (max 20)
        $galleryArr = [];
        if ($request->has('gallery_items') && is_array($request->input('gallery_items'))) {
            foreach ($request->input('gallery_items') as $gPath) {
                $gPath = trim((string) $gPath);
                if ($gPath !== '') {
                    $galleryArr[] = $gPath;
                }
            }
        } elseif (!empty($itemData['gallery'])) {
            foreach (explode(',', (string) $itemData['gallery']) as $gPath) {
                $gPath = trim($gPath);
                if ($gPath !== '') {
                    $galleryArr[] = $gPath;
                }
            }
        }
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $gIdx => $file) {
                if ($file && $file->isValid() && count($galleryArr) < 20) {
                    $fileName = 're_' . $kind . '_gal_' . time() . '_' . $gIdx . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/website_builder'), $fileName);
                    $galleryArr[] = 'uploads/website_builder/' . $fileName;
                }
            }
        }
        $itemData['gallery'] = implode(', ', array_slice(array_values(array_unique($galleryArr)), 0, 20));

        if ($index !== null && isset($list[$index])) {
            $list[$index] = array_merge($list[$index], $itemData);
        } else {
            $list[] = $itemData;
        }
        $re[$key] = array_values($list);
        $setting->real_estate_data = $re;

        $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
        if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
            $curSocial['_custom_fields'] = [];
        }
        $curSocial['_custom_fields']['real_estate_data'] = $re;
        $setting->social_links = $curSocial;

        try {
            $setting->save();
        } catch (\Throwable $e) {
            WbAgencySetting::ensureColumnsExist();
            $setting->save();
        }
        if (!empty($setting->id)) {
            try {
                $dbCols = WbAgencySetting::freshColumnListing();
                if (in_array('real_estate_data', $dbCols, true)) {
                    \Illuminate\Support\Facades\DB::table('wb_agency_settings')
                        ->where('id', $setting->id)
                        ->update(['real_estate_data' => json_encode($re)]);
                }
            } catch (\Throwable $e) {}
        }

        return redirect()->route('website-builder.agency-admin.real_estate')
            ->with('success', ($kind === 'land' ? 'Land plot' : ($kind === 'hero_slide' ? 'Hero slide' : 'Property')) . ' saved successfully!');
    }

    public function deleteRealEstateItem(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('error', 'Demo Admin is read-only.');
        }
        $setting = $this->getAgencySetting();
        $rawKind = $request->input('kind');
        $kind = ($rawKind === 'land') ? 'land' : (($rawKind === 'hero_slide') ? 'hero_slide' : 'property');
        $index = (int) $request->input('index', -1);
        $re = WbAgencySetting::safeJsonDecodeArray($setting->real_estate_data);
        $key = ($kind === 'land') ? 'lands' : (($kind === 'hero_slide') ? 'hero_slides' : 'properties');
        $list = !empty($re[$key]) ? array_values($re[$key]) : [];

        if ($index >= 0 && isset($list[$index])) {
            array_splice($list, $index, 1);
            $re[$key] = array_values($list);
            $setting->real_estate_data = $re;
            $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
            if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
                $curSocial['_custom_fields'] = [];
            }
            $curSocial['_custom_fields']['real_estate_data'] = $re;
            $setting->social_links = $curSocial;
            try { $setting->save(); } catch (\Throwable $e) {}
            if (!empty($setting->id)) {
                try {
                    \Illuminate\Support\Facades\DB::table('wb_agency_settings')
                        ->where('id', $setting->id)
                        ->update(['real_estate_data' => json_encode($re)]);
                } catch (\Throwable $e) {}
            }
        }

        return redirect()->route('website-builder.agency-admin.real_estate')
            ->with('success', ($kind === 'land' ? 'Land plot' : ($kind === 'hero_slide' ? 'Hero slide' : 'Property')) . ' deleted successfully.');
    }

    public function salonSpaPage()
    {
        $agency = $this->getAgencySetting();
        $activeTheme = self::normalizeTemplateSlug($agency->template_type ?? session('demo_template', 'digital_agency'));
        if ($activeTheme !== 'salon_spa') {
            return redirect()->route('website-builder.agency-admin.index')
                ->with('error', 'Salon & Spa settings are only available for the GlowStudio Salon & Spa theme.');
        }
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.salon_spa', compact('agency', 'customer', 'liveUrl'));
    }

    public function salonSpaItemForm(Request $request)
    {
        $agency = $this->getAgencySetting();
        $activeTheme = self::normalizeTemplateSlug($agency->template_type ?? session('demo_template', 'digital_agency'));
        if ($activeTheme !== 'salon_spa') {
            return redirect()->route('website-builder.agency-admin.index')
                ->with('error', 'Salon & Spa settings are only available for the GlowStudio Salon & Spa theme.');
        }
        $rawKind = $request->query('kind', 'service');
        $kind = in_array($rawKind, ['service', 'package', 'gallery', 'hero_slide'], true) ? $rawKind : 'service';
        $index = $request->has('index') && $request->query('index') !== '' ? (int) $request->query('index') : null;
        $ss = WbAgencySetting::safeJsonDecodeArray($agency->salon_spa_data);
        $defaults = WbAgencySetting::createSalonSpaDefaultInstance()->salon_spa_data;
        $keyMap = ['service' => 'services', 'package' => 'packages', 'gallery' => 'gallery', 'hero_slide' => 'hero_slides'];
        $key = $keyMap[$kind];
        $list = !empty($ss[$key]) ? $ss[$key] : ($defaults[$key] ?? []);
        $item = ($index !== null && isset($list[$index])) ? $list[$index] : [];
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.salon_spa_item', compact('agency', 'customer', 'liveUrl', 'kind', 'index', 'item'));
    }

    public function saveSalonSpaItem(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('error', 'Demo Admin is read-only. Please sign in with a customer account to save changes.');
        }
        $setting = $this->getAgencySetting();
        $rawKind = $request->input('kind', 'service');
        $kind = in_array($rawKind, ['service', 'package', 'gallery', 'hero_slide'], true) ? $rawKind : 'service';
        $index = $request->filled('index') ? (int) $request->input('index') : null;

        $ss = WbAgencySetting::safeJsonDecodeArray($setting->salon_spa_data);
        $defaults = WbAgencySetting::createSalonSpaDefaultInstance()->salon_spa_data;
        $keyMap = ['service' => 'services', 'package' => 'packages', 'gallery' => 'gallery', 'hero_slide' => 'hero_slides'];
        $key = $keyMap[$kind];
        $list = !empty($ss[$key]) ? array_values($ss[$key]) : ($defaults[$key] ?? []);

        $itemData = $request->input('item', []);
        if (!is_array($itemData)) $itemData = [];
        if (isset($itemData['about_bullets_text'])) {
            $itemData['about_bullets'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $itemData['about_bullets_text']))));
            unset($itemData['about_bullets_text']);
        }
        if ($index !== null && isset($list[$index]) && is_array($list[$index])) {
            $itemData = array_merge($list[$index], $itemData);
        }

        if ($request->hasFile('image_file')) {
            $f = $request->file('image_file');
            if ($f && $f->isValid()) {
                $dest = public_path('uploads/website_builder');
                if (!file_exists($dest)) @mkdir($dest, 0775, true);
                $fname = 'ss_' . $kind . '_' . time() . '_' . rand(100, 999) . '.' . $f->getClientOriginalExtension();
                $f->move($dest, $fname);
                $itemData['image'] = 'uploads/website_builder/' . $fname;
            }
        }
        if ($request->hasFile('mobile_image_file')) {
            $mf = $request->file('mobile_image_file');
            if ($mf && $mf->isValid()) {
                $dest = public_path('uploads/website_builder');
                if (!file_exists($dest)) @mkdir($dest, 0775, true);
                $mfname = 'ss_' . $kind . '_mobile_' . time() . '_' . rand(100, 999) . '.' . $mf->getClientOriginalExtension();
                $mf->move($dest, $mfname);
                $itemData['mobile_image'] = 'uploads/website_builder/' . $mfname;
            }
        }

        if ($index !== null && isset($list[$index])) {
            $list[$index] = $itemData;
        } else {
            $list[] = $itemData;
        }
        $ss[$key] = array_values($list);
        $setting->salon_spa_data = $ss;

        $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
        if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
            $curSocial['_custom_fields'] = [];
        }
        $curSocial['_custom_fields']['salon_spa_data'] = $ss;
        $setting->social_links = $curSocial;

        try {
            $setting->save();
        } catch (\Throwable $e) {
            WbAgencySetting::ensureColumnsExist();
            $setting->save();
        }
        try {
            $dbCols = \Illuminate\Support\Facades\Schema::getColumnListing('wb_agency_settings');
            if (in_array('salon_spa_data', $dbCols, true)) {
                \Illuminate\Support\Facades\DB::table('wb_agency_settings')
                    ->where('id', $setting->id)
                    ->update(['salon_spa_data' => json_encode($ss)]);
            }
        } catch (\Throwable $e) {}

        return redirect()->route('website-builder.agency-admin.salon_spa')
            ->with('success', ucfirst(str_replace('_', ' ', $kind)) . ' saved successfully!');
    }

    public function deleteSalonSpaItem(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('error', 'Demo Admin is read-only.');
        }
        $setting = $this->getAgencySetting();
        $rawKind = $request->input('kind', 'service');
        $kind = in_array($rawKind, ['service', 'package', 'gallery', 'hero_slide'], true) ? $rawKind : 'service';
        $index = (int) $request->input('index', -1);

        $ss = WbAgencySetting::safeJsonDecodeArray($setting->salon_spa_data);
        $keyMap = ['service' => 'services', 'package' => 'packages', 'gallery' => 'gallery', 'hero_slide' => 'hero_slides'];
        $key = $keyMap[$kind];
        if (!empty($ss[$key]) && isset($ss[$key][$index])) {
            unset($ss[$key][$index]);
            $ss[$key] = array_values($ss[$key]);
            $setting->salon_spa_data = $ss;
            $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
            $curSocial['_custom_fields']['salon_spa_data'] = $ss;
            $setting->social_links = $curSocial;
            $setting->save();
            try {
                $dbCols = \Illuminate\Support\Facades\Schema::getColumnListing('wb_agency_settings');
                if (in_array('salon_spa_data', $dbCols, true)) {
                    \Illuminate\Support\Facades\DB::table('wb_agency_settings')
                        ->where('id', $setting->id)
                        ->update(['salon_spa_data' => json_encode($ss)]);
                }
            } catch (\Throwable $e) {}
        }

        return redirect()->route('website-builder.agency-admin.salon_spa')
            ->with('success', 'Item removed successfully!');
    }

    public function gymFitnessPage()
    {
        $agency = $this->getAgencySetting();
        $activeTheme = self::normalizeTemplateSlug($agency->template_type ?? session('demo_template', 'digital_agency'));
        if ($activeTheme !== 'gym_fitness') {
            return redirect()->route('website-builder.agency-admin.index')
                ->with('error', 'Gym & Fitness settings are only available for the FitZone Gym & Fitness theme.');
        }
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.gym_fitness', compact('agency', 'customer', 'liveUrl'));
    }

    public function gymFitnessItemForm(Request $request)
    {
        $agency = $this->getAgencySetting();
        $activeTheme = self::normalizeTemplateSlug($agency->template_type ?? session('demo_template', 'digital_agency'));
        if ($activeTheme !== 'gym_fitness') {
            return redirect()->route('website-builder.agency-admin.index')
                ->with('error', 'Gym & Fitness settings are only available for the FitZone Gym & Fitness theme.');
        }
        $rawKind = $request->query('kind', 'class');
        $kind = in_array($rawKind, ['class', 'plan', 'hero_slide'], true) ? $rawKind : 'class';
        $index = $request->has('index') && $request->query('index') !== '' ? (int) $request->query('index') : null;
        $gf = WbAgencySetting::safeJsonDecodeArray($agency->gym_fitness_data);
        $defaults = WbAgencySetting::createGymFitnessDefaultInstance()->gym_fitness_data;
        $keyMap = ['class' => 'classes', 'plan' => 'plans', 'hero_slide' => 'hero_slides'];
        $key = $keyMap[$kind];
        $list = !empty($gf[$key]) ? $gf[$key] : ($defaults[$key] ?? []);
        $item = ($index !== null && isset($list[$index])) ? $list[$index] : [];
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.gym_fitness_item', compact('agency', 'customer', 'liveUrl', 'kind', 'index', 'item'));
    }

    public function saveGymFitnessItem(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('error', 'Demo Admin is read-only. Please sign in with a customer account to save changes.');
        }
        $setting = $this->getAgencySetting();
        $rawKind = $request->input('kind', 'class');
        $kind = in_array($rawKind, ['class', 'plan', 'hero_slide'], true) ? $rawKind : 'class';
        $index = $request->filled('index') ? (int) $request->input('index') : null;

        $gf = WbAgencySetting::safeJsonDecodeArray($setting->gym_fitness_data);
        $defaults = WbAgencySetting::createGymFitnessDefaultInstance()->gym_fitness_data;
        $keyMap = ['class' => 'classes', 'plan' => 'plans', 'hero_slide' => 'hero_slides'];
        $key = $keyMap[$kind];
        $list = !empty($gf[$key]) ? array_values($gf[$key]) : ($defaults[$key] ?? []);

        $itemData = $request->input('item', []);
        if (!is_array($itemData)) $itemData = [];
        if (isset($itemData['about_bullets_text'])) {
            $itemData['about_bullets'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $itemData['about_bullets_text']))));
            unset($itemData['about_bullets_text']);
        }
        if ($kind === 'plan') {
            $itemData['is_popular'] = !empty($itemData['is_popular']);
        }
        if ($index !== null && isset($list[$index]) && is_array($list[$index])) {
            $itemData = array_merge($list[$index], $itemData);
        }

        if ($request->hasFile('image_file')) {
            $f = $request->file('image_file');
            if ($f && $f->isValid()) {
                $dest = public_path('uploads/website_builder');
                if (!file_exists($dest)) @mkdir($dest, 0775, true);
                $fname = 'gf_' . $kind . '_' . time() . '_' . rand(100, 999) . '.' . $f->getClientOriginalExtension();
                $f->move($dest, $fname);
                $itemData['image'] = 'uploads/website_builder/' . $fname;
            }
        }
        if ($request->hasFile('mobile_image_file')) {
            $mf = $request->file('mobile_image_file');
            if ($mf && $mf->isValid()) {
                $dest = public_path('uploads/website_builder');
                if (!file_exists($dest)) @mkdir($dest, 0775, true);
                $mfname = 'gf_' . $kind . '_mobile_' . time() . '_' . rand(100, 999) . '.' . $mf->getClientOriginalExtension();
                $mf->move($dest, $mfname);
                $itemData['mobile_image'] = 'uploads/website_builder/' . $mfname;
            }
        }

        if ($index !== null && isset($list[$index])) {
            $list[$index] = $itemData;
        } else {
            $list[] = $itemData;
        }
        $gf[$key] = array_values($list);
        $setting->gym_fitness_data = $gf;

        $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
        if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
            $curSocial['_custom_fields'] = [];
        }
        $curSocial['_custom_fields']['gym_fitness_data'] = $gf;
        $setting->social_links = $curSocial;

        try {
            $setting->save();
        } catch (\Throwable $e) {
            WbAgencySetting::ensureColumnsExist();
            $setting->save();
        }
        try {
            $dbCols = \Illuminate\Support\Facades\Schema::getColumnListing('wb_agency_settings');
            if (in_array('gym_fitness_data', $dbCols, true)) {
                \Illuminate\Support\Facades\DB::table('wb_agency_settings')
                    ->where('id', $setting->id)
                    ->update(['gym_fitness_data' => json_encode($gf)]);
            }
        } catch (\Throwable $e) {}

        return redirect()->route('website-builder.agency-admin.gym_fitness')
            ->with('success', ucfirst(str_replace('_', ' ', $kind)) . ' saved successfully!');
    }

    public function deleteGymFitnessItem(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('error', 'Demo Admin is read-only.');
        }
        $setting = $this->getAgencySetting();
        $rawKind = $request->input('kind', 'class');
        $kind = in_array($rawKind, ['class', 'plan', 'hero_slide'], true) ? $rawKind : 'class';
        $index = (int) $request->input('index', -1);

        $gf = WbAgencySetting::safeJsonDecodeArray($setting->gym_fitness_data);
        $defaults = WbAgencySetting::createGymFitnessDefaultInstance()->gym_fitness_data;
        $keyMap = ['class' => 'classes', 'plan' => 'plans', 'hero_slide' => 'hero_slides'];
        $key = $keyMap[$kind];
        $list = !empty($gf[$key]) ? array_values($gf[$key]) : ($defaults[$key] ?? []);
        if (isset($list[$index])) {
            unset($list[$index]);
            $gf[$key] = array_values($list);
            $setting->gym_fitness_data = $gf;
            $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
            $curSocial['_custom_fields']['gym_fitness_data'] = $gf;
            $setting->social_links = $curSocial;
            $setting->save();
            try {
                $dbCols = \Illuminate\Support\Facades\Schema::getColumnListing('wb_agency_settings');
                if (in_array('gym_fitness_data', $dbCols, true)) {
                    \Illuminate\Support\Facades\DB::table('wb_agency_settings')
                        ->where('id', $setting->id)
                        ->update(['gym_fitness_data' => json_encode($gf)]);
                }
            } catch (\Throwable $e) {}
        }

        return redirect()->route('website-builder.agency-admin.gym_fitness')
            ->with('success', 'Item removed successfully!');
    }

    public function doctorClinicPage()
    {
        $agency = $this->getAgencySetting();
        $activeTheme = self::normalizeTemplateSlug($agency->template_type ?? session('demo_template', 'digital_agency'));
        if ($activeTheme !== 'doctor_clinic') {
            return redirect()->route('website-builder.agency-admin.index')
                ->with('error', 'Doctor & Healthcare settings are only available for the CarePlus Medical & Healthcare theme.');
        }
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.doctor_clinic', compact('agency', 'customer', 'liveUrl'));
    }

    public function doctorClinicItemForm(Request $request)
    {
        $agency = $this->getAgencySetting();
        $activeTheme = self::normalizeTemplateSlug($agency->template_type ?? session('demo_template', 'digital_agency'));
        if ($activeTheme !== 'doctor_clinic') {
            return redirect()->route('website-builder.agency-admin.index')
                ->with('error', 'Doctor & Healthcare settings are only available for the CarePlus Medical & Healthcare theme.');
        }
        $rawKind = $request->query('kind', 'hero_slide');
        $kind = in_array($rawKind, ['hero_slide', 'about_highlight'], true) ? $rawKind : 'hero_slide';
        $index = $request->has('index') && $request->query('index') !== '' ? (int) $request->query('index') : null;
        $dc = WbAgencySetting::safeJsonDecodeArray($agency->doctor_clinic_data);
        $defaults = WbAgencySetting::createDoctorClinicDefaultInstance()->doctor_clinic_data;
        $keyMap = ['hero_slide' => 'hero_slides', 'about_highlight' => 'about_highlights'];
        $key = $keyMap[$kind];
        $list = !empty($dc[$key]) ? $dc[$key] : ($defaults[$key] ?? []);
        $item = ($index !== null && isset($list[$index])) ? $list[$index] : [];
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.doctor_clinic_item', compact('agency', 'customer', 'liveUrl', 'kind', 'index', 'item'));
    }

    public function saveDoctorClinicItem(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('error', 'Demo Admin is read-only. Please sign in with a customer account to save changes.');
        }
        $setting = $this->getAgencySetting();
        $rawKind = $request->input('kind', 'hero_slide');
        $kind = in_array($rawKind, ['hero_slide', 'about_highlight'], true) ? $rawKind : 'hero_slide';
        $index = $request->filled('index') ? (int) $request->input('index') : null;

        $dc = WbAgencySetting::safeJsonDecodeArray($setting->doctor_clinic_data);
        $defaults = WbAgencySetting::createDoctorClinicDefaultInstance()->doctor_clinic_data;
        $keyMap = ['hero_slide' => 'hero_slides', 'about_highlight' => 'about_highlights'];
        $key = $keyMap[$kind];
        $list = !empty($dc[$key]) ? array_values($dc[$key]) : ($defaults[$key] ?? []);

        $itemData = $request->input('item', []);
        if (!is_array($itemData)) $itemData = [];
        if (isset($itemData['about_bullets_text'])) {
            $itemData['about_bullets'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $itemData['about_bullets_text']))));
            unset($itemData['about_bullets_text']);
        }
        if ($index !== null && isset($list[$index]) && is_array($list[$index])) {
            $itemData = array_merge($list[$index], $itemData);
        }

        if ($request->hasFile('image_file')) {
            $f = $request->file('image_file');
            if ($f && $f->isValid()) {
                $dest = public_path('uploads/website_builder');
                if (!file_exists($dest)) @mkdir($dest, 0775, true);
                $fname = 'dc_' . $kind . '_' . time() . '_' . rand(100, 999) . '.' . $f->getClientOriginalExtension();
                $f->move($dest, $fname);
                $itemData['image'] = 'uploads/website_builder/' . $fname;
            }
        }
        if ($request->hasFile('mobile_image_file')) {
            $mf = $request->file('mobile_image_file');
            if ($mf && $mf->isValid()) {
                $dest = public_path('uploads/website_builder');
                if (!file_exists($dest)) @mkdir($dest, 0775, true);
                $mfname = 'dc_' . $kind . '_mobile_' . time() . '_' . rand(100, 999) . '.' . $mf->getClientOriginalExtension();
                $mf->move($dest, $mfname);
                $itemData['mobile_image'] = 'uploads/website_builder/' . $mfname;
            }
        }

        if ($index !== null && isset($list[$index])) {
            $list[$index] = $itemData;
        } else {
            $list[] = $itemData;
        }
        $dc[$key] = array_values($list);
        $setting->doctor_clinic_data = $dc;

        $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
        if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
            $curSocial['_custom_fields'] = [];
        }
        $curSocial['_custom_fields']['doctor_clinic_data'] = $dc;
        $setting->social_links = $curSocial;

        try {
            $setting->save();
        } catch (\Throwable $e) {
            WbAgencySetting::ensureColumnsExist();
            $setting->save();
        }
        try {
            $dbCols = \Illuminate\Support\Facades\Schema::getColumnListing('wb_agency_settings');
            if (in_array('doctor_clinic_data', $dbCols, true)) {
                \Illuminate\Support\Facades\DB::table('wb_agency_settings')
                    ->where('id', $setting->id)
                    ->update(['doctor_clinic_data' => json_encode($dc)]);
            }
        } catch (\Throwable $e) {}

        return redirect()->route('website-builder.agency-admin.doctor_clinic')
            ->with('success', ucfirst(str_replace('_', ' ', $kind)) . ' saved successfully!');
    }

    public function deleteDoctorClinicItem(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('error', 'Demo Admin is read-only.');
        }
        $setting = $this->getAgencySetting();
        $rawKind = $request->input('kind', 'hero_slide');
        $kind = in_array($rawKind, ['hero_slide', 'about_highlight'], true) ? $rawKind : 'hero_slide';
        $index = (int) $request->input('index', -1);

        $dc = WbAgencySetting::safeJsonDecodeArray($setting->doctor_clinic_data);
        $defaults = WbAgencySetting::createDoctorClinicDefaultInstance()->doctor_clinic_data;
        $keyMap = ['hero_slide' => 'hero_slides', 'about_highlight' => 'about_highlights'];
        $key = $keyMap[$kind];
        $list = !empty($dc[$key]) ? array_values($dc[$key]) : ($defaults[$key] ?? []);
        if (isset($list[$index])) {
            unset($list[$index]);
            $dc[$key] = array_values($list);
            $setting->doctor_clinic_data = $dc;
            $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
            $curSocial['_custom_fields']['doctor_clinic_data'] = $dc;
            $setting->social_links = $curSocial;
            $setting->save();
            try {
                $dbCols = \Illuminate\Support\Facades\Schema::getColumnListing('wb_agency_settings');
                if (in_array('doctor_clinic_data', $dbCols, true)) {
                    \Illuminate\Support\Facades\DB::table('wb_agency_settings')
                        ->where('id', $setting->id)
                        ->update(['doctor_clinic_data' => json_encode($dc)]);
                }
            } catch (\Throwable $e) {}
        }

        return redirect()->route('website-builder.agency-admin.doctor_clinic')
            ->with('success', 'Item removed successfully!');
    }

    public function financePage()
    {
        $agency = $this->getAgencySetting();
        $activeTheme = self::normalizeTemplateSlug($agency->template_type ?? session('demo_template', 'digital_agency'));
        if ($activeTheme !== 'finance') {
            return redirect()->route('website-builder.agency-admin.index')
                ->with('error', 'Finance & Loans settings are only available for the Financia theme.');
        }
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.finance', compact('agency', 'customer', 'liveUrl'));
    }

    public function financeItemForm(Request $request)
    {
        $agency = $this->getAgencySetting();
        $activeTheme = self::normalizeTemplateSlug($agency->template_type ?? session('demo_template', 'digital_agency'));
        if ($activeTheme !== 'finance') {
            return redirect()->route('website-builder.agency-admin.index')
                ->with('error', 'Finance & Loans settings are only available for the Financia theme.');
        }
        $keyMap = [
            'hero_slide'        => 'hero_slides',
            'hero_loan_service' => 'hero_loan_services',
            'loan_solution'     => 'loan_solutions',
            'why_item'       => 'why_choose_card_items',
            'emi_type'       => 'emi_loan_types',
            'growth_feature' => 'growth_features',
            'workflow_step'  => 'workflow_steps',
            'impact_stat'     => 'impact_stats',
            'faq'             => 'faqs',
            'trusted_partner' => 'trusted_partners',
        ];
        $rawKind = $request->query('kind', 'loan_solution');
        $kind = array_key_exists($rawKind, $keyMap) ? $rawKind : 'loan_solution';
        $index = $request->has('index') && $request->query('index') !== '' ? (int) $request->query('index') : null;

        $fd = WbAgencySetting::safeJsonDecodeArray($agency->finance_data);
        $defaults = WbAgencySetting::createFinanceDefaultInstance()->finance_data;
        $key = $keyMap[$kind];
        $list = !empty($fd[$key]) ? $fd[$key] : ($defaults[$key] ?? ($key === 'hero_loan_services' ? (!empty($fd['loan_solutions']) ? $fd['loan_solutions'] : ($defaults['loan_solutions'] ?? [])) : []));
        $item = ($index !== null && isset($list[$index])) ? $list[$index] : [];
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.finance_item', compact('agency', 'customer', 'liveUrl', 'kind', 'index', 'item'));
    }

    public function saveFinanceItem(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('error', 'Demo Admin is read-only. Please sign in with a customer account to save changes.');
        }
        $setting = $this->getAgencySetting();
        $keyMap = [
            'hero_slide'        => 'hero_slides',
            'hero_loan_service' => 'hero_loan_services',
            'loan_solution'     => 'loan_solutions',
            'why_item'       => 'why_choose_card_items',
            'emi_type'       => 'emi_loan_types',
            'growth_feature' => 'growth_features',
            'workflow_step'  => 'workflow_steps',
            'impact_stat'     => 'impact_stats',
            'faq'             => 'faqs',
            'trusted_partner' => 'trusted_partners',
        ];
        $rawKind = $request->input('kind', 'loan_solution');
        $kind = array_key_exists($rawKind, $keyMap) ? $rawKind : 'loan_solution';
        $index = $request->filled('index') ? (int) $request->input('index') : null;

        $fd = WbAgencySetting::safeJsonDecodeArray($setting->finance_data);
        $defaults = WbAgencySetting::createFinanceDefaultInstance()->finance_data;
        $key = $keyMap[$kind];
        $list = !empty($fd[$key]) ? array_values($fd[$key]) : ($defaults[$key] ?? ($key === 'hero_loan_services' ? (!empty($fd['loan_solutions']) ? array_values($fd['loan_solutions']) : ($defaults['loan_solutions'] ?? [])) : []));

        $itemData = $request->input('item', []);
        if (!is_array($itemData)) $itemData = [];
        if (isset($itemData['about_bullets_text'])) {
            $itemData['about_bullets'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $itemData['about_bullets_text']))));
            unset($itemData['about_bullets_text']);
        }
        if ($index !== null && isset($list[$index]) && is_array($list[$index])) {
            $itemData = array_merge($list[$index], $itemData);
        }

        if ($request->hasFile('image_file')) {
            $f = $request->file('image_file');
            if ($f && $f->isValid()) {
                $dest = public_path('uploads/website_builder');
                if (!file_exists($dest)) @mkdir($dest, 0775, true);
                $fname = 'fin_' . $kind . '_' . time() . '_' . rand(100, 999) . '.' . $f->getClientOriginalExtension();
                $f->move($dest, $fname);
                $itemData['image'] = 'uploads/website_builder/' . $fname;
            }
        }
        if ($request->hasFile('mobile_image_file')) {
            $mf = $request->file('mobile_image_file');
            if ($mf && $mf->isValid()) {
                $dest = public_path('uploads/website_builder');
                if (!file_exists($dest)) @mkdir($dest, 0775, true);
                $mfname = 'fin_' . $kind . '_mobile_' . time() . '_' . rand(100, 999) . '.' . $mf->getClientOriginalExtension();
                $mf->move($dest, $mfname);
                $itemData['mobile_image'] = 'uploads/website_builder/' . $mfname;
            }
        }

        if ($index !== null && isset($list[$index])) {
            $list[$index] = $itemData;
        } else {
            $list[] = $itemData;
        }
        $fd[$key] = array_values($list);
        $setting->finance_data = $fd;

        $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
        if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
            $curSocial['_custom_fields'] = [];
        }
        $curSocial['_custom_fields']['finance_data'] = $fd;
        $setting->social_links = $curSocial;

        if ($setting->primary_btn_text === null) $setting->primary_btn_text = 'Apply for a Loan';
        if ($setting->secondary_btn_text === null) $setting->secondary_btn_text = 'Watch Video';
        if ($setting->hero_badge === null) $setting->hero_badge = 'Trusted Financial Partner';

        try {
            $setting->save();
        } catch (\Throwable $e) {
            WbAgencySetting::ensureColumnsExist();
            $setting->save();
        }
        try {
            $dbCols = \Illuminate\Support\Facades\Schema::getColumnListing('wb_agency_settings');
            if (in_array('finance_data', $dbCols, true)) {
                \Illuminate\Support\Facades\DB::table('wb_agency_settings')
                    ->where('id', $setting->id)
                    ->update(['finance_data' => json_encode($fd)]);
            }
        } catch (\Throwable $e) {}

        return redirect()->route('website-builder.agency-admin.finance')
            ->with('success', ucfirst(str_replace('_', ' ', $kind)) . ' saved successfully!');
    }

    public function deleteFinanceItem(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('error', 'Demo Admin is read-only.');
        }
        $setting = $this->getAgencySetting();
        $keyMap = [
            'hero_slide'        => 'hero_slides',
            'hero_loan_service' => 'hero_loan_services',
            'loan_solution'     => 'loan_solutions',
            'why_item'       => 'why_choose_card_items',
            'emi_type'       => 'emi_loan_types',
            'growth_feature' => 'growth_features',
            'workflow_step'  => 'workflow_steps',
            'impact_stat'     => 'impact_stats',
            'faq'             => 'faqs',
            'trusted_partner' => 'trusted_partners',
        ];
        $rawKind = $request->input('kind', 'loan_solution');
        $kind = array_key_exists($rawKind, $keyMap) ? $rawKind : 'loan_solution';
        $index = (int) $request->input('index', -1);

        $fd = WbAgencySetting::safeJsonDecodeArray($setting->finance_data);
        $defaults = WbAgencySetting::createFinanceDefaultInstance()->finance_data;
        $key = $keyMap[$kind];
        $list = !empty($fd[$key]) ? array_values($fd[$key]) : ($defaults[$key] ?? ($key === 'hero_loan_services' ? (!empty($fd['loan_solutions']) ? array_values($fd['loan_solutions']) : ($defaults['loan_solutions'] ?? [])) : []));
        if (isset($list[$index])) {
            unset($list[$index]);
            $fd[$key] = array_values($list);
            $setting->finance_data = $fd;
            $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
            $curSocial['_custom_fields']['finance_data'] = $fd;
            $setting->social_links = $curSocial;
            if ($setting->primary_btn_text === null) $setting->primary_btn_text = 'Apply for a Loan';
            if ($setting->secondary_btn_text === null) $setting->secondary_btn_text = 'Watch Video';
            if ($setting->hero_badge === null) $setting->hero_badge = 'Trusted Financial Partner';
            $setting->save();
            try {
                $dbCols = \Illuminate\Support\Facades\Schema::getColumnListing('wb_agency_settings');
                if (in_array('finance_data', $dbCols, true)) {
                    \Illuminate\Support\Facades\DB::table('wb_agency_settings')
                        ->where('id', $setting->id)
                        ->update(['finance_data' => json_encode($fd)]);
                }
            } catch (\Throwable $e) {}
        }

        return redirect()->route('website-builder.agency-admin.finance')
            ->with('success', 'Item removed successfully!');
    }

    private function getSectionSchema(string $type): array
    {
        $map = [
            'services' => [
                'label' => 'Service',
                'plural' => 'Services',
                'field' => 'services_data',
                'back_route' => 'website-builder.agency-admin.services',
                'image_key' => 'image',
                'max' => 50,
            ],
            'portfolio' => [
                'label' => 'Project',
                'plural' => 'Portfolio Projects',
                'field' => 'portfolio_data',
                'back_route' => 'website-builder.agency-admin.portfolio',
                'image_key' => 'image',
                'max' => 50,
            ],
            'counter' => [
                'label' => 'Counter Item',
                'plural' => 'Counters',
                'field' => 'stats_data',
                'back_route' => 'website-builder.agency-admin.counter',
                'image_key' => null,
                'max' => 5,
            ],
            'testimonials' => [
                'label' => 'Testimonial',
                'plural' => 'Testimonials',
                'field' => 'testimonials_data',
                'back_route' => 'website-builder.agency-admin.testimonials',
                'image_key' => 'avatar',
                'max' => 50,
            ],
            'blogs' => [
                'label' => 'Blog Post',
                'plural' => 'Blog Posts',
                'field' => 'blogs_data',
                'back_route' => 'website-builder.agency-admin.blogs',
                'image_key' => 'image',
                'max' => 50,
            ],
            'team' => [
                'label' => 'Team Member',
                'plural' => 'Team Members',
                'field' => 'team_members_data',
                'back_route' => 'website-builder.agency-admin.about',
                'image_key' => 'image',
                'max' => 50,
            ],
            'faqs' => [
                'label' => 'FAQ',
                'plural' => 'FAQs',
                'field' => 'faqs_data',
                'back_route' => 'website-builder.agency-admin.contact',
                'image_key' => null,
                'max' => 50,
            ],
            'events' => [
                'label' => 'Event',
                'plural' => 'Upcoming Events',
                'field' => 'events_data',
                'back_route' => 'website-builder.agency-admin.events',
                'image_key' => 'image',
                'max' => 50,
            ],
            'vehicles' => [
                'label' => 'Vehicle Type',
                'plural' => 'Vehicle Types',
                'field' => 'fare_calculator_data',
                'subkey' => 'vehicles',
                'back_route' => 'website-builder.agency-admin.home',
                'image_key' => null,
                'max' => 20,
            ],
        ];
        return $map[$type] ?? $map['services'];
    }

    private function getSectionList($setting, array $schema): array
    {
        if (!empty($schema['subkey'])) {
            $parent = WbAgencySetting::safeJsonDecodeArray($setting->{$schema['field']} ?? null);
            $raw = $parent[$schema['subkey']] ?? [];
            return is_array($raw) ? array_values($raw) : [];
        }
        $raw = WbAgencySetting::safeJsonDecodeArray($setting->{$schema['field']} ?? null);
        if (!empty($raw)) {
            return array_values($raw);
        }
        $tmpl = self::normalizeTemplateSlug($setting->template_type ?? session('demo_template', 'digital_agency'));
        $dummy = null;
        if ($tmpl === 'interior') $dummy = WbAgencySetting::getInteriorDefaults();
        elseif ($tmpl === 'texigo') $dummy = WbAgencySetting::getTexigoDefaults();
        elseif ($tmpl === 'construction') $dummy = WbAgencySetting::getConstructionDefaults();
        elseif ($tmpl === 'evently') $dummy = WbAgencySetting::getEventlyDefaults();
        elseif ($tmpl === 'real_estate') $dummy = WbAgencySetting::createRealEstateDefaultInstance();
        elseif ($tmpl === 'salon_spa') $dummy = WbAgencySetting::createSalonSpaDefaultInstance();
        elseif ($tmpl === 'gym_fitness') $dummy = WbAgencySetting::createGymFitnessDefaultInstance();
        elseif ($tmpl === 'doctor_clinic') $dummy = WbAgencySetting::createDoctorClinicDefaultInstance();
        else $dummy = WbAgencySetting::getDemoDefaults();

        $fallback = WbAgencySetting::safeJsonDecodeArray($dummy->{$schema['field']} ?? null);
        if (empty($fallback) && $schema['field'] === 'team_members_data') {
            $fallback = [
                ['name' => 'Michael Roberts', 'role' => 'Founder & CEO',       'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&auto=format&fit=crop'],
                ['name' => 'Sarah Johnson',   'role' => 'Creative Director',   'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop'],
                ['name' => 'Daniel Smith',    'role' => 'Head of Development', 'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=400&auto=format&fit=crop'],
                ['name' => 'Jessica Brown',   'role' => 'Marketing Manager',   'image' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=400&auto=format&fit=crop'],
            ];
        }
        if (empty($fallback) && $schema['field'] === 'faqs_data') {
            $fallback = [
                ['q' => 'How soon can we start our project?', 'a' => 'Once we understand your requirements, we can typically start within 2–3 business days.'],
                ['q' => 'What information do you need to get started?', 'a' => 'We will need your brand assets, project goals, target audience, and any content guidelines.'],
                ['q' => 'Do you offer ongoing support?', 'a' => 'Yes! We offer comprehensive maintenance, updates, and ongoing digital strategy support.'],
                ['q' => 'How do I know if my project is a good fit?', 'a' => 'Feel free to send us a quick message or book a discovery call, and our team will evaluate your needs!'],
            ];
        }
        return is_array($fallback) ? array_values($fallback) : [];
    }

    private function persistSectionList($setting, array $schema, array $list): void
    {
        $list = array_values($list);
        if (!empty($schema['subkey'])) {
            $parent = WbAgencySetting::safeJsonDecodeArray($setting->{$schema['field']} ?? null);
            $parent[$schema['subkey']] = $list;
            $payload = $parent;
        } else {
            $payload = $list;
        }
        $field = $schema['field'];
        $setting->{$field} = $payload;
        $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
        if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
            $curSocial['_custom_fields'] = [];
        }
        $curSocial['_custom_fields'][$field] = $payload;
        $setting->social_links = $curSocial;
        try {
            $setting->save();
        } catch (\Throwable $e) {}
        if (!empty($setting->id)) {
            try {
                $dbCols = WbAgencySetting::freshColumnListing();
                if (in_array($field, $dbCols, true)) {
                    \Illuminate\Support\Facades\DB::table('wb_agency_settings')
                        ->where('id', $setting->id)
                        ->update([$field => json_encode($payload)]);
                }
            } catch (\Throwable $e) {}
        }
    }

    public function sectionItemForm(Request $request)
    {
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        $type = $request->query('type', 'services');
        $schema = $this->getSectionSchema($type);
        $indexParam = $request->query('index', 'new');
        $isNew = ($indexParam === 'new' || $indexParam === '');
        $index = $isNew ? -1 : (int) $indexParam;
        $list = $this->getSectionList($agency, $schema);
        $item = (!$isNew && isset($list[$index]) && is_array($list[$index])) ? $list[$index] : [];

        return view('website_builder.agency_template.admin.pages.section_item', compact(
            'agency', 'customer', 'liveUrl', 'type', 'schema', 'index', 'isNew', 'item'
        ));
    }

    public function saveSectionItem(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('error', 'Demo Admin is read-only. Please log in to your customer site to save changes.');
        }
        $setting = $this->getAgencySetting();
        $type = $request->input('type', 'services');
        $schema = $this->getSectionSchema($type);
        $isNew = ($request->input('is_new') === '1');
        $index = (int) $request->input('index', -1);

        $list = $this->getSectionList($setting, $schema);
        if ($isNew && !empty($schema['max']) && count($list) >= $schema['max']) {
            return redirect()->route($schema['back_route'])
                ->with('error', $schema['plural'] . ' limit reached (max ' . $schema['max'] . ').');
        }
        $customer = $this->getAuthenticatedCustomer();
        if ($isNew && $customer && !session('wb_demo_admin')) {
            \App\Models\WebsiteBuilder\WbCustomer::ensureColumnsExist();
            if ($type === 'services') {
                $maxSvc = (int) ($customer->services_limit ?? 10);
                if (count($list) >= $maxSvc) {
                    return redirect()->route($schema['back_route'])
                        ->with('error', "Services limit reached! Your current subscription package allows a maximum of {$maxSvc} services. Please upgrade your package.");
                }
            } elseif ($type === 'portfolio') {
                $maxPort = (int) ($customer->portfolio_limit ?? 10);
                if (count($list) >= $maxPort) {
                    return redirect()->route($schema['back_route'])
                        ->with('error', "Portfolio limit reached! Your current subscription package allows a maximum of {$maxPort} items. Please upgrade your package.");
                }
            } elseif ($type === 'blogs') {
                $maxBlogs = (int) ($customer->blogs_limit ?? 10);
                if (count($list) >= $maxBlogs) {
                    return redirect()->route($schema['back_route'])
                        ->with('error', "Blog articles limit reached! Your current subscription package allows a maximum of {$maxBlogs} posts. Please upgrade your package.");
                }
            }
        }

        $item = $request->input('item', []);
        if (!is_array($item)) $item = [];

        if ($type === 'testimonials') {
            if (isset($item['quote'])) {
                $item['comment'] = $item['quote'];
                $item['text'] = $item['quote'];
            }
            if (isset($item['rating'])) {
                $item['rating'] = max(1, min(5, (int) $item['rating']));
            }
        }

        if (!empty($schema['image_key']) && $request->hasFile('item_image_file')) {
            $file = $request->file('item_image_file');
            if ($file && $file->isValid()) {
                $dest = public_path('uploads/website_builder');
                if (!file_exists($dest)) @mkdir($dest, 0775, true);
                $ext = $file->getClientOriginalExtension() ?: 'jpg';
                $fname = 'sec_' . $type . '_' . time() . '_' . rand(100, 999) . '.' . $ext;
                $file->move($dest, $fname);
                $item[$schema['image_key']] = 'uploads/website_builder/' . $fname;
            }
        }

        if (!$isNew && $index >= 0 && isset($list[$index])) {
            $list[$index] = array_merge($list[$index], $item);
        } else {
            $list[] = $item;
        }

        $this->persistSectionList($setting, $schema, $list);

        return redirect()->route($schema['back_route'])
            ->with('success', $schema['label'] . ' saved successfully!');
    }

    public function deleteSectionItem(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('error', 'Demo Admin is read-only.');
        }
        $setting = $this->getAgencySetting();
        $type = $request->input('type', 'services');
        $schema = $this->getSectionSchema($type);
        $index = (int) $request->input('index', -1);
        $list = $this->getSectionList($setting, $schema);

        if ($index >= 0 && isset($list[$index])) {
            array_splice($list, $index, 1);
            $this->persistSectionList($setting, $schema, $list);
        }

        return redirect()->route($schema['back_route'])
            ->with('success', $schema['label'] . ' deleted successfully.');
    }

    public function testimonialsPage()
    {
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.testimonials', compact('agency', 'customer', 'liveUrl'));
    }

    public function inquiriesPage(Request $request)
    {
        $inquiries = [];
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        try {
            WbAgencyInquiry::ensureTableExists();
            if (Schema::hasTable('wb_agency_inquiries')) {
                $query = WbAgencyInquiry::query();
                if ($customer && !session('wb_demo_admin')) {
                    $query->where('customer_id', $customer->id);
                } elseif (session('wb_demo_admin')) {
                    $query->whereNull('customer_id');
                }
                
                if ($request->has('date_filter') && !empty($request->date_filter)) {
                    $filter = $request->input('date_filter');
                    if ($filter === 'today') {
                        $query->whereDate('created_at', \Carbon\Carbon::today());
                    } elseif ($filter === 'yesterday') {
                        $query->whereDate('created_at', \Carbon\Carbon::yesterday());
                    } elseif ($filter === 'custom') {
                        if ($request->has('start_date') && !empty($request->start_date)) {
                            $query->whereDate('created_at', '>=', $request->start_date);
                        }
                        if ($request->has('end_date') && !empty($request->end_date)) {
                            $query->whereDate('created_at', '<=', $request->end_date);
                        }
                    }
                }
                
                $inquiries = $query->latest()->paginate(8)->withQueryString();
            }
        } catch (\Throwable $e) {
            // handle fallback
        }

        return view('website_builder.agency_template.admin.inquiries', compact('inquiries', 'agency', 'customer', 'liveUrl'));
    }

    public function deleteInquiry($id)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('warning', 'Action disabled in Demo Mode: Demo theme content is protected and cannot be changed.');
        }

        try {
            if (Schema::hasTable('wb_agency_inquiries')) {
                $customer = $this->getAuthenticatedCustomer();
                $delQ = WbAgencyInquiry::where('id', $id);
                if ($customer) {
                    $delQ->where('customer_id', $customer->id);
                }
                $delQ->delete();
            }
        } catch (\Throwable $e) {
            // handle fallback
        }

        return redirect()->back()->with('success', 'Contact message deleted successfully.');
    }

    public function logout(Request $request)
    {
        try {
            \Illuminate\Support\Facades\Auth::guard('wb_customer')->logout();
            \Illuminate\Support\Facades\Auth::guard('wb_admin')->logout();
        } catch (\Throwable $e) {}

        session()->forget(['wb_customer_id', 'wb_customer_email', 'is_secret_logged_in']);

        return redirect()->route('website-builder.login')
            ->with('success', 'You have been logged out successfully from your dashboard.');
    }

    public function update(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('warning', 'Action disabled in Demo Mode: Demo theme content is protected and cannot be changed.');
        }

        WbAgencySetting::ensureColumnsExist();
        $customerId = $this->getAuthenticatedCustomerId();

        $rawTemplate = $request->input('template_type') ?: (request('template') ?: session('demo_template', 'digital_agency'));
        $demoTemplate = self::normalizeTemplateSlug($rawTemplate);
        session(['demo_template' => $demoTemplate]);

        $setting = null;
        $isDemo = session('wb_demo_admin') || !$customerId;
        if ($customerId && !$isDemo) {
            $setting = WbAgencySetting::where('customer_id', $customerId)->first();
            if (!$setting) {
                $setting = WbAgencySetting::getDefaults($customerId);
            }
        } else {
            // Demo admin mode — always operate on the shared demo row (customer_id = NULL)
            $setting = WbAgencySetting::getDemoDefaults($demoTemplate);
        }

        if (!$setting) {
            $setting = new WbAgencySetting();
        }

        // Set customer_id for real (non-demo) users
        if ($customerId && !$isDemo) {
            $setting->customer_id = $customerId;
            $cust = $this->getAuthenticatedCustomer();
            $purch = null;
            if ($cust) {
                $purch = \App\Models\WebsiteBuilder\WbTemplatePurchase::where('customer_id', $cust->id)->orWhere('customer_email', $cust->email)->latest()->first();
            }
            $targetSlug = null;
            if ($purch && !empty($purch->template_slug) && $purch->template_slug !== 'digital_agency') {
                $targetSlug = $purch->template_slug;
            } elseif ($request->filled('template_type')) {
                $targetSlug = $request->input('template_type');
            } elseif (!empty($setting->template_type)) {
                $targetSlug = $setting->template_type;
            }
            $setting->template_type = self::normalizeTemplateSlug($targetSlug);
        } else {
            $setting->template_type = $demoTemplate;
        }

        $getFileExt = function ($file) {
            try {
                $ext = $file->getClientOriginalExtension();
                if (!empty($ext)) {
                    return $ext;
                }
            } catch (\Throwable $e) {}
            try {
                $ext = $file->guessExtension();
                if (!empty($ext)) {
                    return $ext;
                }
            } catch (\Throwable $e) {}
            return 'png';
        };

        $saveUploadedFile = function ($file, $prefix) use ($getFileExt) {
            if (!$file || !($file instanceof \Illuminate\Http\UploadedFile) || !$file->isValid()) {
                return null;
            }

            $ext = $getFileExt($file);
            $fileName = $prefix . '_' . time() . '_' . rand(1000, 9999) . '.' . $ext;

            $pubDir = public_path('uploads/website_builder');
            if (!file_exists($pubDir)) {
                @mkdir($pubDir, 0777, true);
            }

            $altDir = base_path('public_html/uploads/website_builder');
            if (!file_exists($altDir) && file_exists(base_path('public_html'))) {
                @mkdir($altDir, 0777, true);
            }

            try {
                $file->move($pubDir, $fileName);
                if (file_exists($altDir) && file_exists($pubDir . '/' . $fileName)) {
                    @copy($pubDir . '/' . $fileName, $altDir . '/' . $fileName);
                }
                return 'uploads/website_builder/' . $fileName;
            } catch (\Throwable $e) {
                if (file_exists($altDir)) {
                    try {
                        $file->move($altDir, $fileName);
                        return 'uploads/website_builder/' . $fileName;
                    } catch (\Throwable $ex) {}
                }
            }
            return null;
        };

        // Handle Site Logo File Upload or Text
        $uploadedSiteLogo = false;
        if ($request->hasFile('site_logo_file')) {
            $uploadedPath = $saveUploadedFile($request->file('site_logo_file'), 'logo');
            if ($uploadedPath) {
                $setting->site_logo = $uploadedPath;
                $setting->logo_type = 'image';
                $uploadedSiteLogo = true;
            } elseif ($request->has('site_logo') && !empty($request->input('site_logo'))) {
                $setting->site_logo = $request->input('site_logo');
            }
        } elseif ($request->has('site_logo') && !empty($request->input('site_logo'))) {
            $setting->site_logo = $request->input('site_logo');
        }

        // Handle Hero Image File Upload
        if ($request->hasFile('hero_image_file')) {
            $uploadedPath = $saveUploadedFile($request->file('hero_image_file'), 'hero');
            if ($uploadedPath) {
                $setting->hero_image = $uploadedPath;
            } elseif ($request->has('hero_image') && !empty($request->input('hero_image'))) {
                $setting->hero_image = $request->input('hero_image');
            }
        } elseif ($request->has('hero_image') && !empty($request->input('hero_image'))) {
            $setting->hero_image = $request->input('hero_image');
        }
        if ($request->hasFile('hero_mobile_image_file')) {
            $uploadedMob = $saveUploadedFile($request->file('hero_mobile_image_file'), 'hero_mobile');
            if ($uploadedMob) {
                $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
                if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
                    $curSocial['_custom_fields'] = [];
                }
                $curSocial['_custom_fields']['hero_mobile_image'] = $uploadedMob;
                $setting->social_links = $curSocial;
            }
        }

        // Handle About Hero Image File Upload
        if ($request->hasFile('about_hero_image_file')) {
            $uploadedPath = $saveUploadedFile($request->file('about_hero_image_file'), 'about_hero');
            if ($uploadedPath) {
                $setting->about_hero_image = $uploadedPath;
            } elseif ($request->has('about_hero_image') && !empty($request->input('about_hero_image'))) {
                $setting->about_hero_image = $request->input('about_hero_image');
            }
        } elseif ($request->has('about_hero_image') && !empty($request->input('about_hero_image'))) {
            $setting->about_hero_image = $request->input('about_hero_image');
        }

        // Handle Services Hero Image File Upload
        if ($request->hasFile('services_hero_image_file')) {
            $uploadedPath = $saveUploadedFile($request->file('services_hero_image_file'), 'services_hero');
            if ($uploadedPath) {
                $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
                if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
                    $curSocial['_custom_fields'] = [];
                }
                $curSocial['_custom_fields']['services_hero_image'] = $uploadedPath;
                $setting->social_links = $curSocial;
            }
        } elseif ($request->has('services_hero_image') && !empty($request->input('services_hero_image'))) {
            $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
            if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
                $curSocial['_custom_fields'] = [];
            }
            $curSocial['_custom_fields']['services_hero_image'] = $request->input('services_hero_image');
            $setting->social_links = $curSocial;
        }

        // Handle Contact Page Image File Upload
        if ($request->hasFile('contact_image_file')) {
            $uploadedPath = $saveUploadedFile($request->file('contact_image_file'), 'contact');
            if ($uploadedPath) {
                $setting->contact_image = $uploadedPath;
            } elseif ($request->has('contact_image') && !empty($request->input('contact_image'))) {
                $setting->contact_image = $request->input('contact_image');
            }
        } elseif ($request->has('contact_image') && !empty($request->input('contact_image'))) {
            $setting->contact_image = $request->input('contact_image');
        }

        // Handle CTA Banner Image Upload
        if ($request->hasFile('cta_banner_image_file')) {
            $uploadedPath = $saveUploadedFile($request->file('cta_banner_image_file'), 'cta_bg');
            if ($uploadedPath) {
                $setting->cta_banner_image = $uploadedPath;
            } elseif ($request->has('cta_banner_image') && !empty($request->input('cta_banner_image'))) {
                $setting->cta_banner_image = $request->input('cta_banner_image');
            }
        } elseif ($request->has('cta_banner_image') && !empty($request->input('cta_banner_image'))) {
            $setting->cta_banner_image = $request->input('cta_banner_image');
        }

        // Handle Portfolio Hero Image Upload
        if ($request->hasFile('portfolio_hero_image_file')) {
            $uploadedPath = $saveUploadedFile($request->file('portfolio_hero_image_file'), 'port_hero');
            if ($uploadedPath) {
                $setting->portfolio_hero_image = $uploadedPath;
            } elseif ($request->has('portfolio_hero_image') && !empty($request->input('portfolio_hero_image'))) {
                $setting->portfolio_hero_image = $request->input('portfolio_hero_image');
            }
        } elseif ($request->has('portfolio_hero_image') && !empty($request->input('portfolio_hero_image'))) {
            $setting->portfolio_hero_image = $request->input('portfolio_hero_image');
        }

        if ($request->has('logo_type') && !$uploadedSiteLogo) $setting->logo_type = $request->input('logo_type');
        if ($request->has('site_title'))         $setting->site_title         = $request->input('site_title');
        if ($request->has('top_announcement'))   $setting->top_announcement   = $request->input('top_announcement');
        if ($request->has('email'))              $setting->email              = $request->input('email');
        if ($request->exists('phone'))              $setting->phone              = $request->input('phone');
        if ($request->exists('address'))            $setting->address            = $request->input('address');
        if ($request->exists('working_hours'))      $setting->working_hours      = $request->input('working_hours');
        if ($request->has('whatsapp_crud_present') || $request->has('call_whatsapp_present') || $request->has('whatsapp_number') || $request->has('enable_whatsapp_btn_present')) {
            if ($request->has('enable_call_btn_present') || $request->has('call_phone_number') || $request->has('enable_call_btn')) {
                $setting->enable_call_btn      = $request->boolean('enable_call_btn');
                $setting->call_phone_number    = $request->input('call_phone_number');
                if ($request->has('call_btn_position')) {
                    $setting->call_btn_position = $request->input('call_btn_position', 'left');
                }
            }
            if ($request->has('enable_whatsapp_btn_present') || $request->has('whatsapp_number') || $request->has('enable_whatsapp_btn')) {
                $setting->enable_whatsapp_btn  = $request->boolean('enable_whatsapp_btn');
                $setting->whatsapp_number      = $request->input('whatsapp_number');
                if ($request->has('whatsapp_btn_position')) {
                    $setting->whatsapp_btn_position = $request->input('whatsapp_btn_position', 'right');
                }
                if ($request->has('whatsapp_default_msg')) {
                    $setting->whatsapp_default_msg = $request->input('whatsapp_default_msg');
                }
            }
            if ($request->exists('whatsapp_header_title')) {
                $setting->whatsapp_header_title = $request->input('whatsapp_header_title');
            }
            if ($request->exists('whatsapp_popup_message')) {
                $setting->whatsapp_popup_message = $request->input('whatsapp_popup_message');
            }
            if ($request->exists('whatsapp_icon')) {
                $setting->whatsapp_icon = $request->input('whatsapp_icon');
            }
            if ($request->hasFile('whatsapp_avatar_image_file')) {
                $up = $saveUploadedFile($request->file('whatsapp_avatar_image_file'), 'wa_avatar');
                if ($up) {
                    $setting->whatsapp_avatar_image = $up;
                }
            } elseif ($request->exists('whatsapp_avatar_image')) {
                $setting->whatsapp_avatar_image = $request->input('whatsapp_avatar_image');
            }
            if ($request->has('whatsapp_presets_data')) {
                $setting->whatsapp_presets_data = array_values($request->input('whatsapp_presets_data', []));
            }
        }
        if ($request->exists('hero_badge'))         $setting->hero_badge         = $request->input('hero_badge');
        if ($request->exists('contact_badge') || $request->exists('contact_form_title') || $request->exists('contact_form_subtitle')) {
            $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
            if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
                $curSocial['_custom_fields'] = [];
            }
            if ($request->exists('contact_badge')) $curSocial['_custom_fields']['contact_badge'] = $request->input('contact_badge');
            if ($request->exists('contact_form_title')) $curSocial['_custom_fields']['contact_form_title'] = $request->input('contact_form_title');
            if ($request->exists('contact_form_subtitle')) $curSocial['_custom_fields']['contact_form_subtitle'] = $request->input('contact_form_subtitle');
            $setting->social_links = $curSocial;
        }
        if ($request->exists('hero_title'))         $setting->hero_title         = $request->input('hero_title');
        if ($request->exists('hero_subtitle'))      $setting->hero_subtitle      = $request->input('hero_subtitle');
        if ($request->exists('primary_btn_text'))   $setting->primary_btn_text   = $request->input('primary_btn_text');
        if ($request->exists('primary_btn_url'))    $setting->primary_btn_url    = $request->input('primary_btn_url');
        if ($request->exists('secondary_btn_text')) $setting->secondary_btn_text = $request->input('secondary_btn_text');
        if ($request->exists('secondary_btn_url'))  $setting->secondary_btn_url  = $request->input('secondary_btn_url');
        
        if ($request->has('recaptcha_site_key'))       $setting->recaptcha_site_key       = $request->input('recaptcha_site_key');
        if ($request->has('recaptcha_secret_key'))     $setting->recaptcha_secret_key     = $request->input('recaptcha_secret_key');
        if ($request->has('smtp_host'))                $setting->smtp_host                = $request->input('smtp_host');
        if ($request->has('smtp_port'))                $setting->smtp_port                = $request->input('smtp_port');
        if ($request->has('smtp_username'))            $setting->smtp_username            = $request->input('smtp_username');
        if ($request->has('smtp_password'))            $setting->smtp_password            = $request->input('smtp_password');
        if ($request->has('smtp_encryption'))          $setting->smtp_encryption          = $request->input('smtp_encryption');
        if ($request->has('contact_receiver_email'))   $setting->contact_receiver_email   = $request->input('contact_receiver_email');
        if ($request->has('contact_receiver_subject')) $setting->contact_receiver_subject = $request->input('contact_receiver_subject');

        if ($request->exists('about_hero_title'))   $setting->about_hero_title   = $request->input('about_hero_title');
        if ($request->exists('about_hero_subtitle'))$setting->about_hero_subtitle= $request->input('about_hero_subtitle');
        if ($request->exists('story_title'))        $setting->story_title        = $request->input('story_title');
        if ($request->exists('story_text'))         $setting->story_text         = $request->input('story_text');
        if ($request->exists('contact_title'))      $setting->contact_title      = $request->input('contact_title');
        if ($request->exists('contact_subtitle'))   $setting->contact_subtitle   = $request->input('contact_subtitle');
        if ($request->has('google_map_api_key')) $setting->google_map_api_key = $request->input('google_map_api_key');
        if ($request->exists('about_primary_btn_text'))   $setting->about_primary_btn_text   = $request->input('about_primary_btn_text');
        if ($request->exists('about_primary_btn_url'))    $setting->about_primary_btn_url    = $request->input('about_primary_btn_url');
        if ($request->exists('about_secondary_btn_text')) $setting->about_secondary_btn_text = $request->input('about_secondary_btn_text');
        if ($request->exists('about_secondary_btn_url'))  $setting->about_secondary_btn_url  = $request->input('about_secondary_btn_url');
        if ($request->exists('services_badge'))     $setting->services_badge     = $request->input('services_badge');
        if ($request->exists('services_title'))     $setting->services_title     = $request->input('services_title');
        if ($request->exists('services_subtitle'))  $setting->services_subtitle  = $request->input('services_subtitle');
        if ($request->exists('portfolio_badge'))    $setting->portfolio_badge    = $request->input('portfolio_badge');
        if ($request->exists('portfolio_title'))    $setting->portfolio_title    = $request->input('portfolio_title');
        if ($request->exists('portfolio_subtitle')) $setting->portfolio_subtitle = $request->input('portfolio_subtitle');
        if ($request->exists('portfolio_primary_btn_text')) $setting->portfolio_primary_btn_text = $request->input('portfolio_primary_btn_text');
        if ($request->exists('portfolio_primary_btn_url'))  $setting->portfolio_primary_btn_url  = $request->input('portfolio_primary_btn_url');
        if ($request->exists('mission_title'))      $setting->mission_title      = $request->input('mission_title');
        if ($request->exists('mission_text'))       $setting->mission_text       = $request->input('mission_text');
        if ($request->exists('vision_title'))       $setting->vision_title       = $request->input('vision_title');
        if ($request->exists('vision_text'))        $setting->vision_text        = $request->input('vision_text');
        if ($request->exists('values_title'))       $setting->values_title       = $request->input('values_title');
        if ($request->exists('values_text'))        $setting->values_text        = $request->input('values_text');
        if ($request->exists('helpline_title'))     $setting->helpline_title     = $request->input('helpline_title');
        if ($request->exists('helpline_desc'))      $setting->helpline_desc      = $request->input('helpline_desc');
        if ($request->exists('helpline_btn_text'))  $setting->helpline_btn_text  = $request->input('helpline_btn_text');
        if ($request->exists('helpline_btn_url'))   $setting->helpline_btn_url   = $request->input('helpline_btn_url');
        if ($request->exists('mission_title') || $request->exists('mission_text') || $request->exists('vision_title') || $request->exists('vision_text') || $request->exists('values_title') || $request->exists('values_text')) {
            $setting->mission_vision_data = [
                ['title' => $setting->mission_title, 'desc' => $setting->mission_text, 'icon' => 'fa-crosshairs'],
                ['title' => $setting->vision_title,  'desc' => $setting->vision_text,  'icon' => 'fa-eye'],
                ['title' => $setting->values_title,  'desc' => $setting->values_text,  'icon' => 'fa-gem'],
            ];
        }
        if ($request->exists('cta_banner_badge'))   $setting->cta_banner_badge   = $request->input('cta_banner_badge');
        if ($request->exists('cta_banner_title'))   $setting->cta_banner_title   = $request->input('cta_banner_title');
        if ($request->exists('cta_banner_subtitle'))$setting->cta_banner_subtitle= $request->input('cta_banner_subtitle');
        if ($request->exists('cta_banner_btn_text'))$setting->cta_banner_btn_text= $request->input('cta_banner_btn_text');
        if ($request->exists('cta_banner_btn_url')) $setting->cta_banner_btn_url = $request->input('cta_banner_btn_url');
        if ($request->exists('team_badge'))         $setting->team_badge         = $request->input('team_badge');
        if ($request->exists('team_title'))         $setting->team_title         = $request->input('team_title');
        if ($request->exists('team_subtitle'))      $setting->team_subtitle      = $request->input('team_subtitle');
        if ($request->exists('testimonials_badge'))    $setting->testimonials_badge    = $request->input('testimonials_badge');
        if ($request->exists('testimonials_title'))    $setting->testimonials_title    = $request->input('testimonials_title');
        if ($request->exists('testimonials_subtitle')) $setting->testimonials_subtitle = $request->input('testimonials_subtitle');
        if ($request->exists('footer_text'))           $setting->footer_text           = $request->input('footer_text');

        if ($request->has('stats_data') || $request->has('stats_data_present')) {
            $rawStatsData = array_values($request->input('stats_data', []));
            if (count($rawStatsData) > 5) {
                return redirect()->back()->withInput()->with('error', "Counter items limit exceeded! You can add a maximum of 5 counter/stats items.");
            }
            $setting->stats_data = $rawStatsData;
        }
        if ($request->has('trust_bar_data')) {
            $setting->trust_bar_data = array_values($request->input('trust_bar_data', []));
        }
        if ($request->has('impact_features_data')) {
            $setting->impact_features_data = array_values($request->input('impact_features_data', []));
        }
        if ($request->has('contact_bullets_data') || $request->has('contact_bullets_data_present')) {
            $setting->contact_bullets_data = array_values($request->input('contact_bullets_data', []));
        }
        if ($request->has('header_nav_links')) {
            $rawLinks = $request->input('header_nav_links', []);
            $formatted = [];
            if (isset($rawLinks[0]) && is_array($rawLinks[0]) && !isset($rawLinks[0]['title'])) {
                $map = $rawLinks[0];
                if (!empty($map['home']))      $formatted[] = ['title' => $map['home'], 'url' => 'home'];
                if (!empty($map['about']))     $formatted[] = ['title' => $map['about'], 'url' => 'about'];
                if (!empty($map['services']))  $formatted[] = ['title' => $map['services'], 'url' => 'services'];
                if (!empty($map['portfolio'])) $formatted[] = ['title' => $map['portfolio'], 'url' => 'portfolio'];
                if (!empty($map['contact']))   $formatted[] = ['title' => $map['contact'], 'url' => 'contact'];
            } else {
                foreach ($rawLinks as $rl) {
                    if (is_array($rl) && isset($rl['title'])) {
                        $formatted[] = $rl;
                    }
                }
            }
            if (empty($formatted)) {
                $formatted = [
                    ['title' => 'Home', 'url' => 'home'],
                    ['title' => 'About Us', 'url' => 'about'],
                    ['title' => 'Portfolio', 'url' => 'portfolio'],
                    ['title' => 'Contact Us', 'url' => 'contact'],
                ];
            }
            $setting->header_nav_links = $formatted;
        }
        if ($request->has('events_data') || $request->has('events_data_present')) {
            $rawEventsData = $request->input('events_data', []);
            $files = $request->file('events_data');
            if (!empty($files) && is_array($files)) {
                foreach ($files as $ei => $fileData) {
                    if (isset($fileData['image_file']) && $fileData['image_file'] instanceof \Illuminate\Http\UploadedFile && isset($rawEventsData[$ei])) {
                        $up = $saveUploadedFile($fileData['image_file'], 'evt_' . $ei);
                        if ($up) {
                            $rawEventsData[$ei]['image'] = $up;
                        }
                    }
                }
            }
            $setting->events_data = array_values($rawEventsData);
        }

        // Evently Why Showcase & Event Highlight Section
        if ($request->exists('why_eyebrow'))          $setting->why_eyebrow          = $request->input('why_eyebrow');
        if ($request->exists('why_script_text'))      $setting->why_script_text      = $request->input('why_script_text');
        if ($request->exists('why_title'))            $setting->why_title            = $request->input('why_title');
        if ($request->exists('why_desc'))             $setting->why_desc             = $request->input('why_desc');
        if ($request->hasFile('why_image_file')) {
            $up = $saveUploadedFile($request->file('why_image_file'), 'why_bg');
            if ($up) $setting->why_image = $up;
        } elseif ($request->exists('why_image')) {
            $setting->why_image = $request->input('why_image');
        }
        if ($request->has('why_bullets_data')) {
            $setting->why_bullets_data = array_values($request->input('why_bullets_data', []));
        }

        if ($request->exists('event_highlight_badge'))     $setting->event_highlight_badge     = $request->input('event_highlight_badge');
        if ($request->exists('event_highlight_title'))     $setting->event_highlight_title     = $request->input('event_highlight_title');
        if ($request->exists('event_highlight_location'))  $setting->event_highlight_location  = $request->input('event_highlight_location');
        if ($request->exists('event_highlight_date'))      $setting->event_highlight_date      = $request->input('event_highlight_date');
        if ($request->exists('event_highlight_desc'))      $setting->event_highlight_desc      = $request->input('event_highlight_desc');
        if ($request->exists('event_highlight_btn_text'))  $setting->event_highlight_btn_text  = $request->input('event_highlight_btn_text');
        if ($request->exists('event_highlight_btn_url'))   $setting->event_highlight_btn_url   = $request->input('event_highlight_btn_url');
        if ($request->hasFile('event_highlight_image_file')) {
            $up = $saveUploadedFile($request->file('event_highlight_image_file'), 'ev_hl');
            if ($up) $setting->event_highlight_image = $up;
        } elseif ($request->exists('event_highlight_image')) {
            $setting->event_highlight_image = $request->input('event_highlight_image');
        }
        if ($request->exists('event_highlight_attendees')) $setting->event_highlight_attendees = $request->input('event_highlight_attendees');
        if ($request->has('fare_calculator_data') || $request->has('google_map_api_key') || $request->has('google_maps_api_key')) {
            $calcData = $request->input('fare_calculator_data', []);
            if (!is_array($calcData)) {
                $calcData = [];
            }
            if (isset($calcData['vehicles']) && is_array($calcData['vehicles'])) {
                $calcData['vehicles'] = array_values($calcData['vehicles']);
                if (count($calcData['vehicles']) > 20) {
                    return redirect()->back()->withInput()->with('error', 'Vehicle types limit exceeded! You can add a maximum of 20 vehicle types.');
                }
            }
            $submittedKey = trim(
                $request->input('google_map_api_key')
                ?? $request->input('google_maps_api_key')
                ?? ($calcData['google_maps_api_key'] ?? ($calcData['google_map_api_key'] ?? ''))
            );
            $calcData['google_map_api_key'] = $submittedKey;
            $calcData['google_maps_api_key'] = $submittedKey;
            $setting->fare_calculator_data = $calcData;
            if (\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'google_map_api_key')) {
                $setting->google_map_api_key = $submittedKey;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('wb_agency_settings', 'google_maps_api_key')) {
                $setting->google_maps_api_key = $submittedKey;
            }

            // Also backup into social_links custom fields
            $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
            if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
                $curSocial['_custom_fields'] = [];
            }
            $curSocial['_custom_fields']['google_map_api_key'] = $submittedKey;
            $curSocial['_custom_fields']['google_maps_api_key'] = $submittedKey;
            $curSocial['_custom_fields']['fare_calculator_data'] = $calcData;
            $setting->social_links = $curSocial;
        }
        if ($request->has('real_estate_data') || $request->has('real_estate_data_present')) {
            $existingRe = WbAgencySetting::safeJsonDecodeArray($setting->real_estate_data);
            $reInput = $request->input('real_estate_data', []);
            if (!is_array($reInput)) {
                $reInput = [];
            }
            $mergedRe = array_merge($existingRe, $reInput);

            if (isset($reInput['hero_slides']) && is_array($reInput['hero_slides'])) {
                $slides = array_values($reInput['hero_slides']);
                if ($request->hasFile('real_estate_hero_images')) {
                    foreach ($request->file('real_estate_hero_images') as $idx => $file) {
                        if ($file && $file->isValid() && isset($slides[$idx])) {
                            $fileName = 're_hero_' . time() . '_' . $idx . '.' . $file->getClientOriginalExtension();
                            $file->move(public_path('uploads/website_builder'), $fileName);
                            $slides[$idx]['image'] = 'uploads/website_builder/' . $fileName;
                        }
                    }
                }
                $mergedRe['hero_slides'] = $slides;
            }

            if (isset($reInput['properties']) && is_array($reInput['properties'])) {
                $props = array_values($reInput['properties']);
                if ($request->hasFile('real_estate_property_images')) {
                    foreach ($request->file('real_estate_property_images') as $idx => $file) {
                        if ($file && $file->isValid() && isset($props[$idx])) {
                            $fileName = 're_prop_' . time() . '_' . $idx . '.' . $file->getClientOriginalExtension();
                            $file->move(public_path('uploads/website_builder'), $fileName);
                            $props[$idx]['image'] = 'uploads/website_builder/' . $fileName;
                        }
                    }
                }
                if ($request->hasFile('real_estate_property_gallery_files')) {
                    foreach ($request->file('real_estate_property_gallery_files') as $idx => $files) {
                        if (is_array($files) && isset($props[$idx])) {
                            $existingGal = array_values(array_filter(array_map('trim', explode(',', (string)($props[$idx]['gallery'] ?? '')))));
                            foreach ($files as $gIdx => $file) {
                                if ($file && $file->isValid() && count($existingGal) < 20) {
                                    $fileName = 're_prop_gal_' . time() . '_' . $idx . '_' . $gIdx . '.' . $file->getClientOriginalExtension();
                                    $file->move(public_path('uploads/website_builder'), $fileName);
                                    $existingGal[] = 'uploads/website_builder/' . $fileName;
                                }
                            }
                            $props[$idx]['gallery'] = implode(', ', array_slice($existingGal, 0, 20));
                        }
                    }
                }
                $mergedRe['properties'] = $props;
            }

            if (isset($reInput['lands']) && is_array($reInput['lands'])) {
                $lands = array_values($reInput['lands']);
                if ($request->hasFile('real_estate_land_images')) {
                    foreach ($request->file('real_estate_land_images') as $idx => $file) {
                        if ($file && $file->isValid() && isset($lands[$idx])) {
                            $fileName = 're_land_' . time() . '_' . $idx . '.' . $file->getClientOriginalExtension();
                            $file->move(public_path('uploads/website_builder'), $fileName);
                            $lands[$idx]['image'] = 'uploads/website_builder/' . $fileName;
                        }
                    }
                }
                if ($request->hasFile('real_estate_land_gallery_files')) {
                    foreach ($request->file('real_estate_land_gallery_files') as $idx => $files) {
                        if (is_array($files) && isset($lands[$idx])) {
                            $existingGal = array_values(array_filter(array_map('trim', explode(',', (string)($lands[$idx]['gallery'] ?? '')))));
                            foreach ($files as $gIdx => $file) {
                                if ($file && $file->isValid() && count($existingGal) < 20) {
                                    $fileName = 're_land_gal_' . time() . '_' . $idx . '_' . $gIdx . '.' . $file->getClientOriginalExtension();
                                    $file->move(public_path('uploads/website_builder'), $fileName);
                                    $existingGal[] = 'uploads/website_builder/' . $fileName;
                                }
                            }
                            $lands[$idx]['gallery'] = implode(', ', array_slice($existingGal, 0, 20));
                        }
                    }
                }
                $mergedRe['lands'] = $lands;
            }

            $setting->real_estate_data = $mergedRe;
            $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
            if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
                $curSocial['_custom_fields'] = [];
            }
            $curSocial['_custom_fields']['real_estate_data'] = $mergedRe;
            $setting->social_links = $curSocial;
        }
        if ($request->has('salon_spa_data') || $request->has('salon_spa_data_present')) {
            $existingSs = WbAgencySetting::safeJsonDecodeArray($setting->salon_spa_data);
            $ssInput = $request->input('salon_spa_data', []);
            if (!is_array($ssInput)) $ssInput = [];
            $mergedSs = array_merge($existingSs, $ssInput);
            if ($request->hasFile('salon_spa_about_image')) {
                $file = $request->file('salon_spa_about_image');
                if ($file && $file->isValid()) {
                    $dest = public_path('uploads/website_builder');
                    if (!file_exists($dest)) @mkdir($dest, 0775, true);
                    $fname = 'ss_about_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
                    $file->move($dest, $fname);
                    $mergedSs['about_image'] = 'uploads/website_builder/' . $fname;
                }
            }
            $setting->salon_spa_data = $mergedSs;
            $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
            if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
                $curSocial['_custom_fields'] = [];
            }
            $curSocial['_custom_fields']['salon_spa_data'] = $mergedSs;
            $setting->social_links = $curSocial;
        }
        if ($request->has('gym_fitness_data') || $request->has('gym_fitness_data_present')) {
            $existingGf = WbAgencySetting::safeJsonDecodeArray($setting->gym_fitness_data);
            $gfInput = $request->input('gym_fitness_data', []);
            if (!is_array($gfInput)) $gfInput = [];
            $mergedGf = array_merge($existingGf, $gfInput);
            if ($request->hasFile('gym_fitness_about_image')) {
                $file = $request->file('gym_fitness_about_image');
                if ($file && $file->isValid()) {
                    $dest = public_path('uploads/website_builder');
                    if (!file_exists($dest)) @mkdir($dest, 0775, true);
                    $fname = 'gf_about_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
                    $file->move($dest, $fname);
                    $mergedGf['about_image'] = 'uploads/website_builder/' . $fname;
                }
            }
            if ($request->hasFile('gym_fitness_testimonial_banner_image')) {
                $file = $request->file('gym_fitness_testimonial_banner_image');
                if ($file && $file->isValid()) {
                    $dest = public_path('uploads/website_builder');
                    if (!file_exists($dest)) @mkdir($dest, 0775, true);
                    $fname = 'gf_testi_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
                    $file->move($dest, $fname);
                    $mergedGf['testimonial_banner_image'] = 'uploads/website_builder/' . $fname;
                }
            }
            if ($request->hasFile('gym_fitness_pricing_image')) {
                $file = $request->file('gym_fitness_pricing_image');
                if ($file && $file->isValid()) {
                    $dest = public_path('uploads/website_builder');
                    if (!file_exists($dest)) @mkdir($dest, 0775, true);
                    $fname = 'gf_pricing_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
                    $file->move($dest, $fname);
                    $mergedGf['pricing_image'] = 'uploads/website_builder/' . $fname;
                }
            }
            $setting->gym_fitness_data = $mergedGf;
            $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
            if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
                $curSocial['_custom_fields'] = [];
            }
            $curSocial['_custom_fields']['gym_fitness_data'] = $mergedGf;
            $setting->social_links = $curSocial;
        }
        if ($request->has('doctor_clinic_data') || $request->has('doctor_clinic_data_present')) {
            $existingDc = WbAgencySetting::safeJsonDecodeArray($setting->doctor_clinic_data);
            $dcInput = $request->input('doctor_clinic_data', []);
            if (!is_array($dcInput)) $dcInput = [];
            $mergedDc = array_merge($existingDc, $dcInput);
            if ($request->hasFile('doctor_clinic_about_image')) {
                $file = $request->file('doctor_clinic_about_image');
                if ($file && $file->isValid()) {
                    $dest = public_path('uploads/website_builder');
                    if (!file_exists($dest)) @mkdir($dest, 0775, true);
                    $fname = 'dc_about_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
                    $file->move($dest, $fname);
                    $mergedDc['about_image'] = 'uploads/website_builder/' . $fname;
                }
            }
            $setting->doctor_clinic_data = $mergedDc;
            $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
            if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
                $curSocial['_custom_fields'] = [];
            }
            $curSocial['_custom_fields']['doctor_clinic_data'] = $mergedDc;
            $setting->social_links = $curSocial;
        }
        if ($request->has('finance_data') || $request->has('finance_data_present')) {
            $finDefaults = WbAgencySetting::createFinanceDefaultInstance()->finance_data;
            $existingFd = WbAgencySetting::safeJsonDecodeArray($setting->finance_data);
            foreach ($finDefaults as $defKey => $defVal) {
                if (!isset($existingFd[$defKey]) || (is_array($defVal) && (!is_array($existingFd[$defKey]) || count($existingFd[$defKey]) === 0))) {
                    $existingFd[$defKey] = $defVal;
                }
            }
            $fdInput = $request->input('finance_data', []);
            if (!is_array($fdInput)) $fdInput = [];
            if (isset($fdInput['hero_bullets_text'])) {
                $fdInput['hero_bullets'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $fdInput['hero_bullets_text']))));
                unset($fdInput['hero_bullets_text']);
            }
            if (isset($fdInput['eligibility_items_text'])) {
                $fdInput['eligibility_items'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $fdInput['eligibility_items_text']))));
                unset($fdInput['eligibility_items_text']);
            }
            if (isset($fdInput['emi_amounts_text'])) {
                $fdInput['emi_amounts'] = array_values(array_filter(array_map(fn($v) => (int) preg_replace('/[^0-9]/', '', (string) $v), explode(',', (string) $fdInput['emi_amounts_text']))));
                unset($fdInput['emi_amounts_text']);
            }
            if (isset($fdInput['emi_tenures_text'])) {
                $fdInput['emi_tenures'] = array_values(array_filter(array_map(fn($v) => (int) preg_replace('/[^0-9]/', '', (string) $v), explode(',', (string) $fdInput['emi_tenures_text']))));
                unset($fdInput['emi_tenures_text']);
            }
            $mergedFd = array_merge($existingFd, $fdInput);
            foreach (['finance_emi_image' => 'emi_image', 'finance_offer_image' => 'offer_image', 'finance_faq_image' => 'faq_image', 'finance_hero_mobile_image' => 'hero_mobile_image'] as $fileInput => $fdKey) {
                if ($request->hasFile($fileInput)) {
                    $file = $request->file($fileInput);
                    if ($file && $file->isValid()) {
                        $dest = public_path('uploads/website_builder');
                        if (!file_exists($dest)) @mkdir($dest, 0775, true);
                        $fname = 'fin_' . $fdKey . '_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
                        $file->move($dest, $fname);
                        $mergedFd[$fdKey] = 'uploads/website_builder/' . $fname;
                    }
                }
            }
            $setting->finance_data = $mergedFd;
            $curSocial = WbAgencySetting::safeJsonDecodeArray($setting->getAttribute('social_links'));
            if (!isset($curSocial['_custom_fields']) || !is_array($curSocial['_custom_fields'])) {
                $curSocial['_custom_fields'] = [];
            }
            $curSocial['_custom_fields']['finance_data'] = $mergedFd;
            $setting->social_links = $curSocial;
        }
        if ($request->has('services_data') || $request->has('services_data_present')) {
            $rawServicesData = array_values($request->input('services_data', []));
            $customer = $this->getAuthenticatedCustomer();
            $isFiveTheme = self::isFiveThemesTemplate($customer);
            if ($customer && !$isDemo && !$isFiveTheme) {
                \App\Models\WebsiteBuilder\WbCustomer::ensureColumnsExist();
                $maxServices = (int) ($customer->services_limit ?? 10);
                if (count($rawServicesData) > $maxServices) {
                    return redirect()->back()->withInput()->with('error', "Services limit exceeded! Your current subscription package allows a maximum of {$maxServices} services. Please remove extra services or upgrade your package.");
                }
            }
            $files = $request->file('services_data');
            if (!empty($files) && is_array($files)) {
                foreach ($files as $si => $fileData) {
                    if (isset($fileData['image_file']) && $fileData['image_file'] instanceof \Illuminate\Http\UploadedFile && isset($rawServicesData[$si])) {
                        $up = $saveUploadedFile($fileData['image_file'], 'srv_' . $si);
                        if ($up) {
                            $rawServicesData[$si]['image'] = $up;
                        }
                    }
                }
            }
            foreach ($rawServicesData as &$sd) {
                $descText = $sd['desc'] ?? ($sd['description'] ?? '');
                $sd['desc'] = $descText;
                $sd['description'] = $descText;
            }
            unset($sd);
            $setting->services_data = array_values($rawServicesData);
        }
        if ($request->has('portfolio_data') || $request->has('portfolio_data_present')) {
            $rawPortfolioData = array_values($request->input('portfolio_data', []));
            $customer = $this->getAuthenticatedCustomer();
            $isFiveTheme = self::isFiveThemesTemplate($customer);
            if ($customer && !$isDemo && !$isFiveTheme) {
                \App\Models\WebsiteBuilder\WbCustomer::ensureColumnsExist();
                $maxPortfolio = $customer->portfolio_limit;
                if (count($rawPortfolioData) > $maxPortfolio) {
                    return redirect()->back()->withInput()->with('error', "Portfolio projects limit exceeded! Your current subscription plan allows a maximum of {$maxPortfolio} portfolio projects.");
                }
            }
            $files = $request->file('portfolio_data');
            if (!empty($files) && is_array($files)) {
                foreach ($files as $pi => $fileData) {
                    if (isset($fileData['image_file']) && $fileData['image_file'] instanceof \Illuminate\Http\UploadedFile && isset($rawPortfolioData[$pi])) {
                        $up = $saveUploadedFile($fileData['image_file'], 'port_' . $pi);
                        if ($up) {
                            $rawPortfolioData[$pi]['image'] = $up;
                        }
                    }
                }
            }
            foreach ($rawPortfolioData as &$pd) {
                $descText = $pd['desc'] ?? ($pd['description'] ?? '');
                $pd['desc'] = $descText;
                $pd['description'] = $descText;
            }
            unset($pd);
            $setting->portfolio_data = array_values($rawPortfolioData);
        }
        if ($request->has('testimonials_data') || $request->has('testimonials_data_present')) {
            $rawTestimonialsData = $request->input('testimonials_data', []);
            $files = $request->file('testimonials_data');
            if (!empty($files) && is_array($files)) {
                foreach ($files as $tmi => $fileData) {
                    if (isset($fileData['avatar_file']) && $fileData['avatar_file'] instanceof \Illuminate\Http\UploadedFile && isset($rawTestimonialsData[$tmi])) {
                        $up = $saveUploadedFile($fileData['avatar_file'], 'tst_' . $tmi);
                        if ($up) {
                            $rawTestimonialsData[$tmi]['avatar'] = $up;
                        }
                    }
                }
            }
            $setting->testimonials_data = array_values($rawTestimonialsData);
        }
        if ($request->has('team_members_data') || $request->has('team_members_data_present')) {
            $rawTeamData = $request->input('team_members_data', []);
            $files = $request->file('team_members_data');
            if (!empty($files) && is_array($files)) {
                foreach ($files as $ti => $fileData) {
                    if (isset($fileData['image_file']) && $fileData['image_file'] instanceof \Illuminate\Http\UploadedFile && isset($rawTeamData[$ti])) {
                        $up = $saveUploadedFile($fileData['image_file'], 'team_' . $ti);
                        if ($up) {
                            $rawTeamData[$ti]['image'] = $up;
                        }
                    }
                }
            }
            $setting->team_members_data = array_values($rawTeamData);
        }
        if ($request->has('faqs_data') || $request->has('faqs_data_present')) {
            $setting->faqs_data = array_values($request->input('faqs_data', []));
        }
        if ($request->has('social_links')) {
            $rawSocial = $setting->getAttribute('social_links');
            $existingSocial = WbAgencySetting::safeJsonDecodeArray($rawSocial);
            $customFields = $existingSocial['_custom_fields'] ?? null;

            $newSocial = $request->input('social_links', []);
            if (!is_array($newSocial)) {
                $newSocial = [];
            }
            // Sanitize URLs (auto-format bare usernames, @handles, and missing https://)
            foreach ($newSocial as $k => $v) {
                $v = trim((string)$v);
                if (!empty($v) && $v !== '#') {
                    if (str_starts_with($v, '@')) {
                        if ($k === 'instagram') $v = 'https://instagram.com/' . ltrim($v, '@');
                        elseif ($k === 'twitter') $v = 'https://twitter.com/' . ltrim($v, '@');
                        else $v = 'https://' . ltrim($v, '@/');
                    } elseif (!preg_match('#^https?://#i', $v) && !str_starts_with($v, 'mailto:') && !str_starts_with($v, 'tel:')) {
                        $v = 'https://' . ltrim($v, '/');
                    }
                }
                $newSocial[$k] = $v;
            }
            if ($customFields !== null) {
                $newSocial['_custom_fields'] = $customFields;
            }
            $setting->social_links = $newSocial;
        }

        // OTP Verification Notice Box Settings
        if ($request->hasFile('otp_notice_image_file')) {
            $upImg = $saveUploadedFile($request->file('otp_notice_image_file'), 'wb_otp_notice');
            if ($upImg) {
                $setting->otp_notice_image = $upImg;
            }
        } elseif ($request->filled('otp_notice_image')) {
            $setting->otp_notice_image = trim($request->input('otp_notice_image'));
        }
        if ($request->has('otp_notice_text')) {
            $setting->otp_notice_text = trim($request->input('otp_notice_text'));
        }
        if ($request->has('footer_quick_links')) {
            $setting->footer_quick_links = array_values($request->input('footer_quick_links', []));
        }
        if ($request->has('footer_legal_links')) {
            $setting->footer_legal_links = array_values($request->input('footer_legal_links', []));
        }

        WbAgencySetting::ensureColumnsExist();

        $pendingAttrs = $setting->getAttributes();
        try {
            $setting->save();
        } catch (\Illuminate\Database\QueryException $e) {
            WbAgencySetting::ensureColumnsExist();
            foreach ($pendingAttrs as $col => $val) {
                $setting->$col = $val;
            }
            try {
                $setting->save();
            } catch (\Illuminate\Database\QueryException $e2) {
                $existingCols = WbAgencySetting::freshColumnListing();
                $attrs = $setting->getAttributes();
                $rawSocial = $setting->getAttribute('social_links');
                $social = WbAgencySetting::safeJsonDecodeArray($rawSocial);
                if (!isset($social['_custom_fields']) || !is_array($social['_custom_fields'])) {
                    $social['_custom_fields'] = [];
                }
                foreach ($attrs as $col => $val) {
                    if (!in_array($col, $existingCols, true)) {
                        $social['_custom_fields'][$col] = $val;
                        unset($setting->$col);
                    }
                }
                $setting->social_links = $social;
                $setting->save();
            }
        }

        if (!empty($setting->id)) {
            try {
                $dbCols = WbAgencySetting::freshColumnListing();
                $directUpdates = [];
                if (in_array('google_map_api_key', $dbCols, true) && isset($setting->google_map_api_key)) {
                    $directUpdates['google_map_api_key'] = $setting->google_map_api_key;
                }
                if (in_array('fare_calculator_data', $dbCols, true) && isset($setting->fare_calculator_data)) {
                    $directUpdates['fare_calculator_data'] = is_string($setting->fare_calculator_data) ? $setting->fare_calculator_data : json_encode($setting->fare_calculator_data);
                }
                if (in_array('real_estate_data', $dbCols, true) && isset($setting->real_estate_data)) {
                    $directUpdates['real_estate_data'] = is_string($setting->real_estate_data) ? $setting->real_estate_data : json_encode($setting->real_estate_data);
                }
                if (in_array('salon_spa_data', $dbCols, true) && isset($setting->salon_spa_data)) {
                    $directUpdates['salon_spa_data'] = is_string($setting->salon_spa_data) ? $setting->salon_spa_data : json_encode($setting->salon_spa_data);
                }
                if (in_array('gym_fitness_data', $dbCols, true) && isset($setting->gym_fitness_data)) {
                    $directUpdates['gym_fitness_data'] = is_string($setting->gym_fitness_data) ? $setting->gym_fitness_data : json_encode($setting->gym_fitness_data);
                }
                if (!empty($directUpdates)) {
                    \Illuminate\Support\Facades\DB::table('wb_agency_settings')->where('id', $setting->id)->update($directUpdates);
                }
            } catch (\Throwable $dbEx) {}
        }

        return redirect()->back()->with('success', 'Template content, services, projects, and images updated successfully!');
    }

    public function customDomainPage()
    {
        WbAgencySetting::ensureColumnsExist();
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        // Dynamically resolve the CNAME target from environment or request host
        $cnameTarget = normalizeWbHost(request()->getHost() ?: ($_SERVER['HTTP_HOST'] ?? ''));
        if (in_array($cnameTarget, ['localhost', '127.0.0.1', ''], true)) {
            // Fallback: parse from APP_URL or WEBSITE_HOST env
            $cnameTarget = env('WEBSITE_HOST', '');
            if (empty($cnameTarget)) {
                $parsed = parse_url(env('APP_URL', ''));
                $cnameTarget = $parsed['host'] ?? '';
            }
            $cnameTarget = normalizeWbHost($cnameTarget);
        }
        return view('website_builder.agency_template.admin.pages.custom_domain', compact('agency', 'customer', 'liveUrl', 'cnameTarget'));
    }

    public function submitCustomDomainRequest(Request $request)
    {
        WbAgencySetting::ensureColumnsExist();

        if (session('wb_demo_admin')) {
            return redirect()->back()->with('warning', 'Action disabled in Demo Mode: Demo theme content is protected and cannot be changed.');
        }

        $request->validate([
            'custom_domain' => 'required|string|max:255',
        ]);

        $domain = trim($request->input('custom_domain'));
        $domain = normalizeWbHost($domain);

        if (empty($domain) || !str_contains($domain, '.')) {
            return redirect()->back()->with('error', 'Please enter a valid custom domain format (e.g. domain.com or www.domain.com).');
        }

        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();

        if ($agency && method_exists($agency, 'isFeatureEnabled') && !$agency->isFeatureEnabled('custom_domain', $customer)) {
            return redirect()->back()->with('error', 'Custom Domain feature is disabled for your subscription package plan. Please upgrade your package.');
        }

        // Clear custom_domain from other agencies if it was previously rejected to prevent collision
        if (!empty($domain)) {
            WbAgencySetting::where(function($q) use ($domain) {
                $q->where('custom_domain', $domain)
                  ->orWhere('custom_domain', 'www.' . $domain);
            })
            ->where('id', '!=', $agency->id)
            ->where('custom_domain_status', 2)
            ->update(['custom_domain' => null, 'custom_domain_status' => 0]);
        }

        $agency->custom_domain = $domain;
        $agency->custom_domain_status = 0; // 0 = Pending
        $agency->save();

        // Also record in LaunchShop's user_custom_domains table if available
        try {
            $customer = $this->getAuthenticatedCustomer();
            if (Schema::hasTable('user_custom_domains') && $customer) {
                \App\Models\User\UserCustomDomain::updateOrCreate(
                    ['user_id' => $customer->id],
                    [
                        'requested_domain' => $domain,
                        'status'           => 0,
                    ]
                );
            }
        } catch (\Throwable $e) {}

        return redirect()->back()->with('success', "Custom domain request for {$domain} submitted successfully! Please add the CNAME DNS record as instructed below.");
    }

    public function portfolioPage()
    {
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.portfolio', compact('agency', 'customer', 'liveUrl'));
    }

    public function updatePortfolio(Request $request)
    {
        return $this->update($request);
    }

    public function servicesPage()
    {
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.services', compact('agency', 'customer', 'liveUrl'));
    }

    public function updateServices(Request $request)
    {
        return $this->update($request);
    }

    public function whatsappPage()
    {
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.whatsapp', compact('agency', 'customer', 'liveUrl'));
    }

    public function blogsPage()
    {
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.blogs', compact('agency', 'customer', 'liveUrl'));
    }

    public function updateBlogs(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('warning', 'Action disabled in Demo Mode: Demo theme content is protected and cannot be changed.');
        }

        WbAgencySetting::ensureColumnsExist();
        $customerId   = $this->getAuthenticatedCustomerId();
        $isDemo       = session('wb_demo_admin') || !$customerId;
        $demoTemplate = $request->input('template_type')
            ?: (request('template') ?: session('demo_template', 'digital_agency'));

        if ($isDemo) {
            $agency = WbAgencySetting::getDemoDefaults($demoTemplate);
        } else {
            $agency = WbAgencySetting::where('customer_id', $customerId)->first()
                   ?? WbAgencySetting::getDefaults($customerId);
        }

        $rawBlogsInput = $request->input('blogs_data', []);

        $customer = $this->getAuthenticatedCustomer();
        $isFiveTheme = self::isFiveThemesTemplate($customer);
        if ($customer && !$isDemo && !$isFiveTheme) {
            \App\Models\WebsiteBuilder\WbCustomer::ensureColumnsExist();
            $maxBlogs = (int) ($customer->blog_limit ?? 300);
            if (count($rawBlogsInput) > $maxBlogs) {
                return redirect()->back()->withInput()->with('error', "Blogs limit exceeded! Your current subscription package allows a maximum of {$maxBlogs} blogs. Please remove extra blogs or upgrade your package.");
            }
        }

        $files = $request->file('blogs_data');
        if (!empty($files) && is_array($files)) {
            foreach ($files as $bi => $fileData) {
                if (isset($fileData['image_file'])
                    && $fileData['image_file'] instanceof \Illuminate\Http\UploadedFile
                    && $fileData['image_file']->isValid()) {
                    $f = $fileData['image_file'];
                    $ext      = $f->getClientOriginalExtension() ?: $f->guessExtension() ?: 'jpg';
                    $fileName = 'blog_' . $bi . '_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    $pubDir   = public_path('uploads/website_builder');
                    if (!file_exists($pubDir)) @mkdir($pubDir, 0777, true);
                    try {
                        $f->move($pubDir, $fileName);
                        if (isset($rawBlogsInput[$bi])) {
                            $rawBlogsInput[$bi]['image'] = 'uploads/website_builder/' . $fileName;
                        }
                    } catch (\Throwable $e) {}
                }
            }
        }

        $blogsData = array_values($rawBlogsInput);

        $agency->blogs_data    = $blogsData;
        if ($isDemo) {
            $agency->template_type = $demoTemplate;
        } elseif ($request->filled('template_type') && in_array($request->input('template_type'), ['digital_agency', 'interior', 'texigo', 'construction', 'evently', 'real_estate', 'salon_spa', 'gym_fitness'])) {
            $agency->template_type = $request->input('template_type');
        }
        try {
            $agency->save();
        } catch (\Throwable $e) {
            WbAgencySetting::ensureColumnsExist();
            $agency->save();
        }

        return redirect()->back()->with('success', 'All articles and blogs updated successfully!');
    }

    public function subscriptionPage(Request $request)
    {
        $customer = $this->getAuthenticatedCustomer();
        $agency = null;
        if ($customer) {
            $agency = \App\Models\WebsiteBuilder\WbAgencySetting::where('customer_id', $customer->id)->first();
        }
        if (!$agency && \Illuminate\Support\Facades\Schema::hasTable('wb_agency_settings')) {
            $agency = \App\Models\WebsiteBuilder\WbAgencySetting::first();
        }
        if (!$agency) {
            $agency = \App\Models\WebsiteBuilder\WbAgencySetting::getDemoDefaults();
        }

        // Fetch available packages
        $packages = collect([]);
        if (class_exists(\App\Models\WebsiteBuilder\WbPackage::class)) {
            try {
                \App\Models\WebsiteBuilder\WbPackage::ensureDefaultPackages();
                $packages = \App\Models\WebsiteBuilder\WbPackage::where(function($q) {
                    $q->where('is_active', true)->orWhereNull('is_active')->orWhere('is_active', 1);
                })
                ->whereRaw('LOWER(name) NOT LIKE ?', ['%enterprise%'])
                ->whereRaw('LOWER(slug) NOT LIKE ?', ['%enterprise%'])
                ->orderBy('id', 'asc')->get();
            } catch (\Throwable $e) {}
        }
        if ($packages->isEmpty()) {
            $packages = collect([
                (object)[
                    'id' => 1,
                    'name' => 'Starter',
                    'slug' => 'starter',
                    'monthly_price' => 299,
                    'yearly_price' => 3200,
                    'portfolio_limit' => 20,
                    'services_limit' => 100,
                    'blog_limit' => 20,
                    'custom_domain_allowed' => false,
                    'contact_form_allowed' => false,
                    'map_section_allowed' => false,
                    'call_whatsapp_allowed' => false,
                    'blog_allowed' => false,
                    'is_active' => true,
                ],
                (object)[
                    'id' => 2,
                    'name' => 'Pro',
                    'slug' => 'pro',
                    'monthly_price' => 19,
                    'yearly_price' => 5200,
                    'portfolio_limit' => 10,
                    'services_limit' => 100,
                    'blog_limit' => 0,
                    'custom_domain_allowed' => true,
                    'contact_form_allowed' => true,
                    'map_section_allowed' => true,
                    'call_whatsapp_allowed' => true,
                    'blog_allowed' => true,
                    'is_active' => true,
                    'is_popular' => true,
                ],
                (object)[
                    'id' => 3,
                    'name' => 'Business',
                    'slug' => 'business',
                    'monthly_price' => 39,
                    'yearly_price' => 390,
                    'portfolio_limit' => 100,
                    'services_limit' => 100,
                    'blog_limit' => 300,
                    'custom_domain_allowed' => true,
                    'contact_form_allowed' => true,
                    'map_section_allowed' => true,
                    'call_whatsapp_allowed' => true,
                    'blog_allowed' => true,
                    'is_active' => true,
                ],
            ]);
        }

        // Strictly exclude any enterprise package
        $packages = $packages->reject(function($p) {
            $n = strtolower($p->name ?? '');
            $s = strtolower($p->slug ?? '');
            return str_contains($n, 'enterprise') || str_contains($s, 'enterprise');
        })->values();

        $isFiveTheme = self::isFiveThemesTemplate($customer);
        if ($isFiveTheme) {
            $isExpired = false;
            $currentPackage = (object)[
                'id' => 999,
                'name' => 'Unlimited Template Package',
                'monthly_price' => 0,
                'yearly_price' => 0,
                'portfolio_limit' => 99999,
                'services_limit' => 99999,
                'blog_limit' => 99999,
                'is_active' => 1,
                'features' => [
                    'Unlimited Portfolio Projects',
                    'Unlimited Services Listed',
                    'Unlimited Blog Articles',
                    'Custom Domain & Free SSL',
                    'Contact Forms & SMTP Leads',
                    'WhatsApp Chatbot Integrated',
                    'Lifetime Unlimited Access (Never Expires)'
                ]
            ];
        } else {
            $now = \Carbon\Carbon::now();
            $isExpired = false;
            if ($customer && !empty($customer->expire_date)) {
                $isExpired = $now->greaterThan(\Carbon\Carbon::parse($customer->expire_date));
            }

            $currentPackage = null;
            if ($customer && !empty($customer->package_id)) {
                $currentPackage = $packages->firstWhere('id', $customer->package_id);
            }
            if (!$currentPackage && $packages->isNotEmpty()) {
                $currentPackage = $packages->first();
            }
        }

        // Fetch payment gateways (Razorpay, Stripe, Offline, PhonePe, Paytm, etc.)
        $onlineGateways = collect([]);
        if (class_exists(\App\Models\PaymentGateway::class) && Schema::hasTable('payment_gateways')) {
            try {
                $onlineGateways = \App\Models\PaymentGateway::where('status', 1)->get()->unique(function ($item) {
                    return strtolower($item->keyword ?? $item->name);
                });
            } catch (\Throwable $e) {}
        }

        $offlineGateways = collect([]);
        if (class_exists(\App\Models\OfflineGateway::class) && Schema::hasTable('offline_gateways')) {
            try {
                $offlineGateways = \App\Models\OfflineGateway::all();
            } catch (\Throwable $e) {}
        }

        $payment_methods = $onlineGateways->merge($offlineGateways)->unique(function ($item) {
            return strtolower($item->keyword ?? $item->name);
        });

        if ($payment_methods->isEmpty()) {
            $payment_methods = collect([
                (object)['id' => 1, 'name' => 'Razorpay', 'keyword' => 'razorpay', 'type' => 'automatic'],
                (object)['id' => 2, 'name' => 'Stripe', 'keyword' => 'stripe', 'type' => 'automatic'],
                (object)['id' => 3, 'name' => 'PhonePe', 'keyword' => 'phonepe', 'type' => 'automatic'],
                (object)['id' => 4, 'name' => 'Paytm', 'keyword' => 'paytm', 'type' => 'automatic'],
                (object)['id' => 5, 'name' => 'Bank Transfer (Offline)', 'keyword' => 'offline', 'type' => 'manual', 'instructions' => 'HDFC Bank - A/C: 50200012345678, IFSC: HDFC0001234, Name: Website Builder'],
            ]);
        }

        $razorpayKey = 'rzp_test_T9UaATIMf1qeO8';
        $dynamicUpiId = 'launchshop@ybl';
        $dynamicUpiHolderName = 'Website Builder';
        if (class_exists(\App\Models\PaymentGateway::class) && Schema::hasTable('payment_gateways')) {
            try {
                $gw = \App\Models\PaymentGateway::whereKeyword('razorpay')->first();
                if ($gw) {
                    $paydata = $gw->convertAutoData();
                    if (!empty($paydata['key'])) $razorpayKey = $paydata['key'];
                }
                $upiGw = \App\Models\PaymentGateway::where('name', 'UPI')->orWhere('keyword', 'upi')->first();
                if ($upiGw) {
                    $uInfo = is_string($upiGw->information) ? json_decode($upiGw->information, true) : ($upiGw->information ?? []);
                    if (!empty($uInfo['upi_id'])) $dynamicUpiId = trim($uInfo['upi_id']);
                    if (!empty($uInfo['holder_name'])) $dynamicUpiHolderName = trim($uInfo['holder_name']);
                }
            } catch (\Throwable $e) {}
        }

        return view('website_builder.agency_template.admin.pages.subscription', compact(
            'customer',
            'agency',
            'packages',
            'isExpired',
            'isFiveTheme',
            'currentPackage',
            'payment_methods',
            'offlineGateways',
            'razorpayKey',
            'dynamicUpiId',
            'dynamicUpiHolderName'
        ));
    }

    public function processRenewal(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('warning', 'Action disabled in Demo Mode: Demo theme content is protected and cannot be changed.');
        }

        $customer = $this->getAuthenticatedCustomer();
        if (!$customer && Schema::hasTable('wb_customers')) {
            $customer = \App\Models\WebsiteBuilder\WbCustomer::first();
        }

        if (!$customer) {
            return redirect()->back()->with('error', 'Unable to find active customer account to renew.');
        }

        $packageId = (int)$request->input('package_id', 1);
        $term = strtolower($request->input('term', 'monthly'));
        if (!in_array($term, ['monthly', 'yearly'])) {
            $term = 'monthly';
        }

        // Fetch selected package
        $package = null;
        if (class_exists(\App\Models\WebsiteBuilder\WbPackage::class) && Schema::hasTable('wb_packages')) {
            try {
                $package = \App\Models\WebsiteBuilder\WbPackage::find($packageId);
            } catch (\Throwable $e) {}
        }
        if (!$package) {
            $package = (object)[
                'id' => $packageId,
                'name' => 'Website Plan #' . $packageId,
                'monthly_price' => 39,
                'yearly_price' => 390,
            ];
        }

        $monthlyPrice = (float)($package->monthly_price ?? 39);
        $yearlyPrice = (float)($package->yearly_price ?? ($monthlyPrice * 10));
        $price = ($term === 'yearly') ? $yearlyPrice : $monthlyPrice;

        $paymentMethod = $request->input('payment_method', 'Razorpay');

        // Handle offline / UPI payment receipt upload
        $proofPath = null;
        $receiptFile = $request->file('receipt') ?: $request->file('bank_receipt');
        if ($receiptFile) {
            try {
                $filename = 'renewal_receipt_' . time() . '_' . \Illuminate\Support\Str::random(6) . '.' . $receiptFile->getClientOriginalExtension();
                $destDir = public_path('uploads/renewal_receipts');
                if (!file_exists($destDir)) {
                    mkdir($destDir, 0755, true);
                }
                $receiptFile->move($destDir, $filename);
                $proofPath = 'uploads/renewal_receipts/' . $filename;
            } catch (\Throwable $e) {}
        }

        $transactionId = $request->input('utr_number') 
            ?: ($request->input('bank_utr_number')
            ?: ($request->input('transaction_id') 
            ?: ($request->input('razorpay_payment_id') ?: ('WB_RNW_' . strtoupper(\Illuminate\Support\Str::random(10))))));

        // Calculate new expiration date
        $now = \Carbon\Carbon::now();
        $isCurrentlyActive = !empty($customer->expire_date) && \Carbon\Carbon::parse($customer->expire_date)->isFuture();
        $isUpgrade = (!empty($customer->package_id) && $customer->package_id != $packageId);
        
        $baseDate = ($isCurrentlyActive && !$isUpgrade) ? \Carbon\Carbon::parse($customer->expire_date) : $now;
        
        if ($term === 'yearly') {
            $newExpireDate = $baseDate->copy()->addYear();
        } else {
            $newExpireDate = $baseDate->copy()->addMonth();
        }

        // Update customer in database & sync session
        try {
            $customer->package_id = $packageId;
            $customer->expire_date = $newExpireDate;
            $customer->status = 1;
            $customer->save();

            session([
                'wb_customer_id'          => $customer->id,
                'wb_customer_package_id'  => $packageId,
                'wb_customer_expire_date' => $newExpireDate->toDateTimeString(),
            ]);

            // Send WhatsApp plan renewed congratulations message
            try {
                $targetPhone = !empty($customer->phone) ? $customer->phone : (!empty($request->input('phone')) ? $request->input('phone') : null);
                if (!empty($targetPhone) && class_exists('\App\Services\WhatsAppNotificationService')) {
                    $agency = $this->getAgencySetting();
                    \App\Services\WhatsAppNotificationService::sendPlanRenewedNotification(
                        $targetPhone,
                        $customer->name ?? 'Customer',
                        ($package->name ?? 'Plan') . ' (' . ucfirst($term) . ')',
                        $newExpireDate->format('M d, Y h:i A'),
                        $agency->name ?? 'Website Builder',
                        $agency ?? null
                    );
                }
            } catch (\Throwable $waEx) {
                \Illuminate\Support\Facades\Log::warning('WB renewal WhatsApp notification error: ' . $waEx->getMessage());
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Wb renewal customer update error: ' . $e->getMessage());
        }

        // Record purchase transaction in wb_template_purchases
        try {
            if (Schema::hasTable('wb_template_purchases')) {
                \App\Models\WebsiteBuilder\WbTemplatePurchase::create([
                    'customer_name'       => $customer->name ?? 'Agency Admin',
                    'customer_email'      => $customer->email ?? 'admin@saasreselling.com',
                    'customer_phone'      => $customer->phone ?? '',
                    'template_slug'       => 'subscription_renewal',
                    'template_name'       => ($package->name ?? 'Plan') . ' Renewal (' . ucfirst($term) . ')',
                    'payment_method'      => $paymentMethod,
                    'razorpay_payment_id' => $request->input('razorpay_payment_id'),
                    'transaction_id'      => $transactionId,
                    'payment_proof'       => $proofPath,
                    'amount'              => $price,
                    'currency'            => 'INR',
                    'status'              => (str_contains(strtolower($paymentMethod), 'offline') || str_contains(strtolower($paymentMethod), 'bank')) ? 'Pending Verification' : 'completed',
                ]);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Wb renewal purchase log error: ' . $e->getMessage());
        }

        // Generate Tax Invoice PDF
        $invoiceId = 'WB-' . strtoupper(substr(md5($transactionId . time()), 0, 8));
        $pdfFileName = 'Invoice_' . $invoiceId . '.pdf';
        $invoiceDir = public_path('assets/front/invoices');
        $pdfFilePath = $invoiceDir . '/' . $pdfFileName;

        try {
            if (!file_exists($invoiceDir)) {
                @mkdir($invoiceDir, 0775, true);
            }

            if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled'      => true,
                    'tempDir'              => storage_path('logs/')
                ])->loadView('pdf.wb_subscription_invoice', compact(
                    'customer',
                    'package',
                    'term',
                    'price',
                    'paymentMethod',
                    'transactionId',
                    'invoiceId',
                    'baseDate',
                    'newExpireDate'
                ));

                @file_put_contents($pdfFilePath, $pdf->output());
            }
        } catch (\Throwable $pdfEx) {
            \Illuminate\Support\Facades\Log::warning('WB Renewal PDF generation error: ' . $pdfEx->getMessage());
        }

        $invoiceUrl = url('assets/front/invoices/' . $pdfFileName);

        // 1. Send Invoice to Customer Phone via WhatsApp
        $targetPhone = !empty($customer->phone) ? $customer->phone : $request->input('phone');
        if (!empty($targetPhone) && class_exists('\App\Services\WhatsAppNotificationService')) {
            try {
                \App\Services\WhatsAppNotificationService::sendInvoice(
                    $targetPhone,
                    $invoiceId,
                    'Rs. ' . number_format($price),
                    ($package->name ?? 'Plan') . ' Renewal (' . ucfirst($term) . ')',
                    $paymentMethod,
                    $invoiceUrl,
                    'Website Builder'
                );
            } catch (\Throwable $waEx) {
                \Illuminate\Support\Facades\Log::warning('WB Renewal WhatsApp invoice error: ' . $waEx->getMessage());
            }
        }

        // 2. Send Invoice to Customer Email with PDF attachment
        $targetEmail = !empty($customer->email) ? $customer->email : $request->input('email');
        if (!empty($targetEmail)) {
            try {
                $mailData = [
                    'recipient' => $targetEmail,
                    'subject'   => 'Payment Receipt & Invoice #' . $invoiceId . ' - ' . ($package->name ?? 'Plan') . ' Subscription',
                    'invoice'   => file_exists($pdfFilePath) ? $pdfFilePath : null,
                    'body'      => '<div style="font-family: Arial, sans-serif; font-size: 15px; color: #1e293b; line-height: 1.6;">'
                        . '<h2 style="color: #4f46e5; margin-bottom: 8px;">Subscription Renewed Successfully!</h2>'
                        . '<p>Dear <strong>' . htmlspecialchars($customer->name ?? 'Customer') . '</strong>,</p>'
                        . '<p>Thank you for your payment. Your website subscription for <strong>' . htmlspecialchars($package->name ?? 'Plan') . ' (' . ucfirst($term) . ' plan)</strong> is now active.</p>'
                        . '<div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 18px; margin: 20px 0;">'
                        . '<div style="margin-bottom: 6px;"><strong>Invoice Number:</strong> #' . $invoiceId . '</div>'
                        . '<div style="margin-bottom: 6px;"><strong>Amount Paid:</strong> Rs. ' . number_format($price, 2) . '</div>'
                        . '<div style="margin-bottom: 6px;"><strong>Payment Gateway:</strong> ' . htmlspecialchars($paymentMethod) . '</div>'
                        . '<div style="margin-bottom: 6px;"><strong>Transaction ID:</strong> ' . htmlspecialchars($transactionId) . '</div>'
                        . '<div style="margin-bottom: 6px;"><strong>Plan Expiry Date:</strong> <span style="color: #10b981; font-weight: bold;">' . $newExpireDate->format('M d, Y h:i A') . '</span></div>'
                        . '</div>'
                        . '<p>Please find your detailed tax invoice attached to this email.</p>'
                        . '<div style="margin-top: 20px;">'
                        . '<a href="' . $invoiceUrl . '" style="display: inline-block; background: #4f46e5; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold;">Download Invoice PDF</a>'
                        . '</div>'
                        . '<br><p>Best regards,<br><strong>Website Builder Platform Team</strong></p>'
                        . '</div>'
                ];

                $be = null;
                try {
                    $be = \App\Models\BasicExtended::first();
                } catch (\Throwable $e) {}

                if ($be && !empty($be->is_smtp)) {
                    $mailData['smtp_status']   = 1;
                    $mailData['smtp_host']     = $be->smtp_host;
                    $mailData['smtp_port']     = $be->smtp_port;
                    $mailData['encryption']    = $be->encryption;
                    $mailData['smtp_username'] = $be->smtp_username;
                    $mailData['smtp_password'] = $be->smtp_password;
                    $mailData['from_mail']     = $be->from_mail ?: config('mail.from.address', 'noreply@saasreselling.com');
                    \App\Http\Helpers\BasicMailer::sendMail($mailData);
                } else {
                    \Illuminate\Support\Facades\Mail::send([], [], function ($message) use ($mailData, $targetEmail) {
                        $message->to($targetEmail)
                            ->subject($mailData['subject'])
                            ->html($mailData['body'], 'text/html');
                        if (!empty($mailData['invoice']) && file_exists($mailData['invoice'])) {
                            $message->attach($mailData['invoice']);
                        }
                    });
                }
            } catch (\Throwable $mailEx) {
                \Illuminate\Support\Facades\Log::warning('WB Renewal email invoice error: ' . $mailEx->getMessage());
            }
        }

        $formattedExpire = $newExpireDate->format('M d, Y h:i A');
        $msg = "Subscription for " . ($package->name ?? 'Plan') . " successfully renewed until " . $formattedExpire . " (" . ucfirst($term) . " plan)! Invoice has been sent to your phone and email.";
        if (str_contains(strtolower($paymentMethod), 'offline') || str_contains(strtolower($paymentMethod), 'bank')) {
            $msg = "Offline payment submitted! Your renewal for " . ($package->name ?? 'Plan') . " has been recorded. Invoice has been sent to your phone and email.";
        }

        try {
            if (\Illuminate\Support\Facades\Route::has('website-builder.agency-admin.subscription')) {
                return redirect()->route('website-builder.agency-admin.subscription')->with('success', $msg);
            }
        } catch (\Throwable $e) {}

        return redirect()->back()->with('success', $msg);
    }

    public function recurringWarningPage()
    {
        WbAgencySetting::ensureColumnsExist();
        $agency = $this->getAgencySetting();
        $customer = $this->getAuthenticatedCustomer();
        $liveUrl = $this->getLiveUrl($customer);
        return view('website_builder.agency_template.admin.pages.recurring_warning', compact('agency', 'customer', 'liveUrl'));
    }

    public function updateRecurringWarning(Request $request)
    {
        if (session('wb_demo_admin')) {
            return redirect()->back()->with('warning', 'Action disabled in Demo Mode: Demo theme content is protected and cannot be changed.');
        }

        WbAgencySetting::ensureColumnsExist();
        $agency = $this->getAgencySetting();

        $validated = $request->validate([
            'client_warning_first_days'  => 'nullable|integer|min:1|max:365',
            'client_warning_second_days' => 'nullable|integer|min:1|max:365',
            'client_warning_daily_days'  => 'nullable|integer|min:1|max:365',
            'client_warning_message'     => 'nullable|string',
            'client_warning_status'      => 'nullable|string',
        ]);

        if (!$request->has('client_warning_status')) {
            $validated['client_warning_status'] = '0';
        }

        $agency->update($validated);

        return redirect()->back()->with('success', 'Client Payment Recurring Warning settings updated successfully!');
    }
}