@php
    $agency = $agency ?? ($interior ?? \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance());
    $sub = $subdomain ?? null;

    $homeUrl = $sub ? route('website-builder.subdomain.site', ['subdomain' => $sub]) : route('website-builder.templates.real_estate');
    $aboutUrl = $sub ? route('website-builder.subdomain.about', ['subdomain' => $sub]) : route('website-builder.templates.real_estate.about');
    $servicesUrl = $sub ? route('website-builder.subdomain.services', ['subdomain' => $sub]) : route('website-builder.templates.real_estate.services');
    $portfolioUrl = $sub ? route('website-builder.subdomain.portfolio', ['subdomain' => $sub]) : route('website-builder.templates.real_estate.portfolio');
    $contactUrl = $sub ? route('website-builder.subdomain.contact', ['subdomain' => $sub]) : route('website-builder.templates.real_estate.contact');
    $blogsUrl = $sub ? route('website-builder.subdomain.blogs', ['subdomain' => $sub]) : route('website-builder.templates.real_estate.blogs');
    $isBlogAllowed = !isset($agency) || (method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('blog', $customer ?? null) : true);
    $privacyUrl = $sub ? route('website-builder.subdomain.policy', ['subdomain' => $sub, 'slug' => 'privacy-policy']) : route('website-builder.templates.real_estate.policy', ['slug' => 'privacy-policy']);
    $termsUrl = $sub ? route('website-builder.subdomain.policy', ['subdomain' => $sub, 'slug' => 'terms-conditions']) : route('website-builder.templates.real_estate.policy', ['slug' => 'terms-conditions']);

    $brandFull = trim((string) ($agency->site_title ?? 'EliteNest Real Estate'));
    if ($brandFull === '' || in_array(strtolower($brandFull), ['financia', 'financia finance & loans', 'careplus', 'fitzone', 'glowstudio', 'evently'], true)) {
        $brandFull = 'EliteNest Real Estate';
    }
    $brandParts = preg_split('/\s+/', $brandFull, 2);
    $brandName = $brandParts[0] ?? 'EliteNest';
    $brandSub = $brandParts[1] ?? 'Real Estate';

    $phone = $agency->phone ?? '+91 98765 43210';
    $email = $agency->email ?? 'hello@elitenest.com';
    $address = $agency->address ?? '123 Real Estate Ave, New York, NY';
    $social = is_array($agency->social_links ?? null) ? $agency->social_links : [];
    $re = is_array($agency->real_estate_data ?? null) ? $agency->real_estate_data : [];
    $navHome = $re['nav_home'] ?? 'Home';
    $navProperties = $re['nav_properties'] ?? 'Properties';
    $navLand = $re['nav_land'] ?? 'Land';
    $navCommercial = $re['nav_commercial'] ?? 'Commercial';
    $navServices = $re['nav_services'] ?? 'Our Services';
    $navAbout = $re['nav_about'] ?? 'About Us';
    $navContact = $re['nav_contact'] ?? 'Contact';
    $headerCtaText = $re['header_cta_text'] ?? 'Book a Visit';
    $footerTagline = !empty($agency->footer_text) ? $agency->footer_text : ($re['footer_tagline'] ?? 'Build. Invest. Grow.');
    $footerQuickTitle = $re['footer_quick_title'] ?? 'Quick Links';
    $footerServicesTitle = $re['footer_services_title'] ?? 'Our Services';
    $footerServicesList = !empty($agency->services_data) ? $agency->services_data : \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance()->services_data;
    $reLogoType = $agency->logo_type ?? 'image';
    $reSiteLogo = !empty($agency->site_logo) ? $agency->site_logo : ($agency->header_logo ?? '');
    $reFooterLogo = !empty($agency->site_logo) ? $agency->site_logo : ($agency->footer_logo ?? '');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $brandFull . ' — Luxury Properties & Land')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/website_builder/real_estate_theme.css') }}?v={{ filemtime(public_path('css/website_builder/real_estate_theme.css')) }}">
    @stack('styles')
</head>
<body class="re-body">

<header class="re-header">
    <div class="re-container re-header-inner">
        <a href="{{ $homeUrl }}" class="re-brand">
            @if($reLogoType === 'image' && !empty($reSiteLogo))
                <img src="{{ str_starts_with($reSiteLogo, 'http') ? $reSiteLogo : asset(ltrim($reSiteLogo, '/')) }}" alt="{{ $brandFull }}" class="re-brand-img">
            @else
                <span class="re-brand-icon"><i class="fa-solid fa-house-chimney"></i></span>
                <span class="re-brand-text">
                    <span class="re-brand-title">{{ $brandName }}</span>
                    <span class="re-brand-sub">{{ $brandSub }}</span>
                </span>
            @endif
        </a>

        <nav class="re-nav" aria-label="Main Navigation">
            <a href="{{ $homeUrl }}" class="re-nav-link {{ request()->routeIs('website-builder.templates.real_estate', 'website-builder.subdomain.site') ? 'active' : '' }}">{{ $navHome }}</a>
            <a href="{{ $portfolioUrl }}?filter=Properties" class="re-nav-link {{ request()->routeIs('*portfolio*') && request('filter') !== 'Land' ? 'active' : '' }}">{{ $navProperties }}</a>
            <a href="{{ $portfolioUrl }}?filter=Land" class="re-nav-link {{ request('filter') === 'Land' ? 'active' : '' }}">{{ $navLand }}</a>
            <a href="{{ $servicesUrl }}" class="re-nav-link {{ request()->routeIs('*services*') ? 'active' : '' }}">{{ $navServices }}</a>
            <a href="{{ $aboutUrl }}" class="re-nav-link {{ request()->routeIs('*about*') ? 'active' : '' }}">{{ $navAbout }}</a>
            @if($isBlogAllowed)<a href="{{ $blogsUrl }}" class="re-nav-link {{ request()->routeIs('*blog*') ? 'active' : '' }}">Blogs</a>@endif
            <a href="{{ $contactUrl }}" class="re-nav-link {{ request()->routeIs('*contact*') ? 'active' : '' }}">{{ $navContact }}</a>
        </nav>

        <div class="re-header-actions">
            <button type="button" class="re-mobile-toggle" onclick="document.getElementById('reMobileNav').classList.toggle('open')" aria-label="Toggle Menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="re-phone-link">
                <i class="fa-solid fa-phone-volume"></i>
                <span>{{ $phone }}</span>
            </a>
            <a href="{{ $homeUrl }}#schedule-visit" class="re-btn-gold">
                <i class="fa-regular fa-calendar-check"></i>
                <span>{{ $headerCtaText }}</span>
            </a>
        </div>
    </div>

    <div id="reMobileNav" class="re-mobile-drawer">
        <a href="{{ $homeUrl }}" class="{{ request()->routeIs('website-builder.templates.real_estate', 'website-builder.subdomain.site') ? 'active' : '' }}">{{ $navHome }}</a>
        <a href="{{ $portfolioUrl }}?filter=Properties">{{ $navProperties }}</a>
        <a href="{{ $portfolioUrl }}?filter=Land">{{ $navLand }} &amp; Plots</a>
        <a href="{{ $servicesUrl }}">{{ $navServices }}</a>
        <a href="{{ $aboutUrl }}">{{ $navAbout }}</a>
        @if($isBlogAllowed)<a href="{{ $blogsUrl }}">Insights &amp; Blogs</a>@endif
        <a href="{{ $contactUrl }}">{{ $navContact }}</a>
        <div class="re-drawer-cta">
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="re-drawer-phone">
                <i class="fa-solid fa-phone-volume" style="color:#e7b657;"></i>
                <span>{{ $phone }}</span>
            </a>
            <a href="{{ $homeUrl }}#schedule-visit" class="re-btn-gold" style="width:100%;justify-content:center;padding:10px 14px;font-size:13px;" onclick="document.getElementById('reMobileNav').classList.remove('open')">
                <i class="fa-regular fa-calendar-check"></i>
                <span>{{ $headerCtaText }}</span>
            </a>
        </div>
    </div>
</header>

<main>
    @yield('content')
</main>

<!-- Bottom CTA Band -->
<section class="re-cta-band">
    <div class="re-container re-cta-inner">
        <div class="re-cta-left">
            <span class="re-cta-icon"><i class="fa-solid fa-house-chimney"></i></span>
            <div>
                <h3 class="re-cta-title">{{ $agency->cta_banner_title ?? 'Ready to Find Your Dream Home or Land?' }}</h3>
                <p class="re-cta-sub">{{ $agency->cta_banner_subtitle ?? 'Get expert advice and the best deals in the market.' }}</p>
            </div>
        </div>
        <a href="{{ $contactUrl }}" class="re-btn-gold">
            <span>{{ $agency->cta_banner_btn_text ?? 'Contact Us' }}</span>
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</section>

<!-- Dark Navy Footer -->
<footer class="re-footer">
    <div class="re-container">
        <div class="re-footer-grid">
            <div class="re-footer-brand">
                <a href="{{ $homeUrl }}" class="re-brand">
                    @if($reLogoType === 'image' && !empty($reFooterLogo))
                        <img src="{{ str_starts_with($reFooterLogo, 'http') ? $reFooterLogo : asset(ltrim($reFooterLogo, '/')) }}" alt="{{ $brandFull }}" class="re-brand-img">
                    @else
                        <span class="re-brand-icon"><i class="fa-solid fa-house-chimney"></i></span>
                        <span class="re-brand-text">
                            <span class="re-brand-title">{{ $brandName }}</span>
                            <span class="re-brand-sub">{{ $brandSub }}</span>
                        </span>
                    @endif
                </a>
                <p class="re-footer-tagline">{{ $footerTagline }}</p>
            </div>

            <div class="re-footer-quick">
                <h5>{{ $footerQuickTitle }}</h5>
                <ul>
                    @if(!empty($agency->footer_quick_links) && is_array($agency->footer_quick_links))
                        @foreach($agency->footer_quick_links as $fql)
                            @if(is_array($fql) && !empty($fql['title']))
                                @php
                                    $qu = strtolower(trim($fql['url'] ?? ''));
                                    $qHref = $homeUrl;
                                    if (str_contains($qu, 'land')) $qHref = $portfolioUrl . '?filter=Land';
                                    elseif (str_contains($qu, 'propert') || str_contains($qu, 'portfolio')) $qHref = $portfolioUrl . '?filter=Properties';
                                    elseif (str_contains($qu, 'service')) $qHref = $servicesUrl;
                                    elseif (str_contains($qu, 'about')) $qHref = $aboutUrl;
                                    elseif (str_contains($qu, 'blog')) $qHref = $blogsUrl;
                                    elseif (str_contains($qu, 'contact')) $qHref = $contactUrl;
                                    elseif (str_starts_with($qu, 'http')) $qHref = $fql['url'];
                                @endphp
                                <li><a href="{{ $qHref }}">{{ $fql['title'] }}</a></li>
                            @endif
                        @endforeach
                    @else
                        <li><a href="{{ $homeUrl }}">{{ $navHome }}</a></li>
                        <li><a href="{{ $portfolioUrl }}?filter=Properties">{{ $navProperties }}</a></li>
                        <li><a href="{{ $portfolioUrl }}?filter=Land">{{ $navLand }}</a></li>
                        <li><a href="{{ $servicesUrl }}">{{ $navServices }}</a></li>
                        <li><a href="{{ $aboutUrl }}">{{ $navAbout }}</a></li>
                        @if($isBlogAllowed)<li><a href="{{ $blogsUrl }}">Insights &amp; Blogs</a></li>@endif
                        <li><a href="{{ $contactUrl }}">{{ $navContact }}</a></li>
                    @endif
                </ul>
            </div>

            <div class="re-footer-services">
                <h5>{{ $footerServicesTitle }}</h5>
                <ul>
                    @foreach(array_slice($footerServicesList, 0, 6) as $fSrv)
                        <li><a href="{{ $servicesUrl }}">{{ $fSrv['title'] ?? 'Service' }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="re-footer-contact">
                <h5>Contact Us</h5>
                <div class="re-footer-contact-row">
                    <i class="fa-solid fa-phone-volume"></i>
                    <span>{{ $phone }}</span>
                </div>
                <div class="re-footer-contact-row">
                    <i class="fa-solid fa-envelope"></i>
                    <span>{{ $email }}</span>
                </div>
                <div class="re-footer-contact-row">
                    <i class="fa-solid fa-location-dot"></i>
                    <span>{{ $address }}</span>
                </div>
            </div>

            <div class="re-footer-social">
                <h5>Follow Us</h5>
                <div class="re-social-row">
                    <a href="{{ $social['facebook'] ?? '#' }}" target="_blank" class="re-social-btn" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="{{ $social['instagram'] ?? '#' }}" target="_blank" class="re-social-btn" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="{{ $social['linkedin'] ?? '#' }}" target="_blank" class="re-social-btn" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="{{ $social['youtube'] ?? '#' }}" target="_blank" class="re-social-btn" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
        </div>

        <div class="re-footer-bottom">
            <div>{{ !empty($agency->footer_copyright) ? $agency->footer_copyright : ('© ' . date('Y') . ' ' . $brandFull . '. All Rights Reserved.') }}</div>
            <div>
                @php
                    $reLegal = !empty($agency->footer_legal_links) && is_array($agency->footer_legal_links)
                        ? $agency->footer_legal_links
                        : [['title' => 'Privacy Policy', 'slug' => 'privacy'], ['title' => 'Terms & Conditions', 'slug' => 'terms']];
                @endphp
                @foreach($reLegal as $li => $ll)
                    @php
                        $lSlug = strtolower(trim(ltrim((string)($ll['slug'] ?? ($ll['url'] ?? \Illuminate\Support\Str::slug($ll['title'] ?? 'policy'))), '#/')));
                        if ($lSlug === 'privacy-policy' || $lSlug === '') $lSlug = 'privacy';
                        if ($lSlug === 'terms-and-conditions' || $lSlug === 'terms--conditions') $lSlug = 'terms';
                        $lHref = $sub ? route('website-builder.subdomain.policy', ['subdomain' => $sub, 'slug' => $lSlug]) : route('website-builder.templates.real_estate.policy', ['slug' => $lSlug]);
                    @endphp
                    @if($li > 0)<span style="margin:0 8px;opacity:.5;">|</span>@endif
                    <a href="{{ $lHref }}">{{ $ll['title'] ?? 'Policy' }}</a>
                @endforeach
            </div>
        </div>
    </div>
</footer>

@include('website_builder.partials.floating_call_whatsapp')

<!-- Mobile Sticky Bottom Nav Bar (based on Real Estate Nav Links) -->
<nav class="re-bottom-nav" aria-label="Mobile Bottom Navigation">
    <a href="{{ $homeUrl }}" class="re-bnav-item {{ request()->routeIs('website-builder.templates.real_estate', 'website-builder.subdomain.site') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i>
        <span>{{ $navHome }}</span>
    </a>
    <a href="{{ $portfolioUrl }}?filter=Properties" class="re-bnav-item {{ request()->routeIs('*portfolio*') && request('filter') !== 'Land' ? 'active' : '' }}">
        <i class="fa-solid fa-building"></i>
        <span>{{ $navProperties }}</span>
    </a>
    <a href="{{ $portfolioUrl }}?filter=Land" class="re-bnav-item {{ request('filter') === 'Land' ? 'active' : '' }}">
        <i class="fa-solid fa-tree"></i>
        <span>{{ $navLand }}</span>
    </a>
    <a href="{{ $servicesUrl }}" class="re-bnav-item {{ request()->routeIs('*services*') ? 'active' : '' }}">
        <i class="fa-solid fa-briefcase"></i>
        <span>{{ $navServices }}</span>
    </a>
    <a href="{{ $contactUrl }}" class="re-bnav-item {{ request()->routeIs('*contact*') ? 'active' : '' }}">
        <i class="fa-solid fa-headset"></i>
        <span>{{ $navContact }}</span>
    </a>
</nav>

@stack('scripts')
@include('website_builder.partials.form_submit_guard')
</body>
</html>
