@extends('website_builder.real_estate_theme.layout')

@section('content')
@php
    $agency = $agency ?? ($interior ?? \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance());
    $re = is_array($agency->real_estate_data ?? null) ? $agency->real_estate_data : [];
    if (empty($re['properties']) || empty($re['lands'])) {
        $dummyRe = \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance()->real_estate_data;
        if (empty($re['properties'])) $re['properties'] = $dummyRe['properties'] ?? [];
        if (empty($re['lands'])) $re['lands'] = $dummyRe['lands'] ?? [];
    }
    $properties = $re['properties'] ?? [];
    $lands = $re['lands'] ?? [];
    $stats = !empty($agency->stats_data) ? $agency->stats_data : \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance()->stats_data;
    $services = !empty($agency->services_data) ? $agency->services_data : \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance()->services_data;
    $whyBullets = !empty($agency->why_bullets_data) ? $agency->why_bullets_data : \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance()->why_bullets_data;
    $testimonials = !empty($agency->testimonials_data) ? $agency->testimonials_data : \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance()->testimonials_data;

    $rawHeroImg = trim((string) ($agency->hero_image ?? ''));
    if (empty($rawHeroImg) || $rawHeroImg === 'assets/website_builder/Templates/Real_estate/hero_villa.jpg') {
        $rawHeroImg = 'assets/website_builder/Templates/Real_estate/herobanner_realestate.webp';
    }
    $heroImg = str_starts_with($rawHeroImg, 'http') ? $rawHeroImg : asset($rawHeroImg);
    $rawTitle = trim((string) ($agency->hero_title ?? "Find Your\nPerfect Property"));

    $heroSlides = !empty($re['hero_slides']) && is_array($re['hero_slides'])
        ? array_values($re['hero_slides'])
        : [];
    // Always sync Slide #1 with Main Hero Section from Pages -> Home Page
    $primarySlide = [
        'badge' => $agency->hero_badge ?? ($heroSlides[0]['badge'] ?? 'Dream • Invest • Grow'),
        'title' => $rawTitle,
        'subtitle' => $agency->hero_subtitle ?? ($heroSlides[0]['subtitle'] ?? 'Premium Properties & Land for a Better Tomorrow'),
        'script_text' => $re['hero_script_text'] ?? ($heroSlides[0]['script_text'] ?? 'Your Dream Our Priority'),
        'btn_text' => $agency->primary_btn_text ?? ($heroSlides[0]['btn_text'] ?? 'Explore Properties'),
        'btn_url' => $agency->primary_btn_url ?? ($heroSlides[0]['btn_url'] ?? '#properties'),
        'image' => $rawHeroImg,
    ];
    if (count($heroSlides) > 0) {
        $heroSlides[0] = $primarySlide;
    } else {
        $heroSlides = [$primarySlide];
    }

    $sub = $subdomain ?? null;
    $portfolioUrl = $sub ? route('website-builder.subdomain.portfolio', ['subdomain' => $sub]) : route('website-builder.templates.real_estate.portfolio');
    $aboutUrl = $sub ? route('website-builder.subdomain.about', ['subdomain' => $sub]) : route('website-builder.templates.real_estate.about');
    $servicesUrl = $sub ? route('website-builder.subdomain.services', ['subdomain' => $sub]) : route('website-builder.templates.real_estate.services');
@endphp

<!-- 1. HERO BANNER SLIDER -->
<section class="re-hero-slider" id="reHeroSlider">
    <style>
        .re-hero-slide { background-image: var(--re-bg-mobile) !important; background-size: cover !important; background-position: center center !important; position: relative; }
        @media (max-width: 767px) {
            .re-hero-slide::before {
                content: '';
                position: absolute;
                inset: 0;
                z-index: 1;
                pointer-events: none;
                background: linear-gradient(90deg, rgba(11, 28, 52, 0.92) 0%, rgba(11, 28, 52, 0.78) 58%, rgba(11, 28, 52, 0.08) 100%);
            }
            .re-hero-inner { position: relative; z-index: 2; }
        }
        @media (min-width: 768px) {
            .re-hero-slide { background-image: var(--re-bg-desktop) !important; }
        }
    </style>
    <div class="re-hero-track" id="reHeroTrack">
        @foreach($heroSlides as $sIdx => $slide)
            @php
                $sImgRaw = trim((string)($slide['image'] ?? $rawHeroImg));
                $sImg = str_replace(' ', '%20', str_starts_with($sImgRaw, 'http') ? $sImgRaw : asset($sImgRaw));
                $mImgRaw = \App\Models\WebsiteBuilder\WbAgencySetting::resolveMobileHeroImage($sImgRaw, $slide['mobile_image'] ?? null);
                $mImg = str_replace(' ', '%20', str_starts_with($mImgRaw, 'http') ? $mImgRaw : asset(ltrim($mImgRaw, '/')));
                $sTitle = trim((string)($slide['title'] ?? $rawTitle));
                $sLines = preg_split("/\r\n|\n|\r/", $sTitle, 2);
                $sLine1 = $sLines[0] ?? 'Find Your';
                $sLine2 = $sLines[1] ?? '';
            @endphp
            <div class="re-hero re-hero-slide {{ $sIdx === 0 ? 'active' : '' }}" style="--re-bg-desktop:url('{{ $sImg }}');--re-bg-mobile:url('{{ $mImg }}');">
                <div class="re-container re-hero-inner">
                    <div class="re-hero-content">
                        <div class="re-hero-eyebrow">{{ $slide['badge'] ?? ($agency->hero_badge ?? 'Dream • Invest • Grow') }}</div>
                        <h1 class="re-hero-title">
                            {{ $sLine1 }}
                            @if($sLine2 !== '')<span class="re-gold-line">{{ $sLine2 }}</span>@endif
                        </h1>
                        <p class="re-hero-subtitle">{{ $slide['subtitle'] ?? ($agency->hero_subtitle ?? 'Premium Properties & Land for a Better Tomorrow') }}</p>
                        <div class="re-hero-btns">
                            <a href="{{ $slide['btn_url'] ?? ($agency->primary_btn_url ?? '#properties') }}" class="re-btn-gold">
                                <span>{{ $slide['btn_text'] ?? ($agency->primary_btn_text ?? 'Explore Properties') }}</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                            <button type="button" class="re-btn-video" onclick="reOpenVideoModal()">
                                <span class="re-btn-video-circle"><i class="fa-solid fa-play"></i></span>
                                <span>{{ $agency->secondary_btn_text ?? 'Watch Video' }}</span>
                            </button>
                        </div>
                    </div>

                    <div class="re-hero-script">
                        {!! nl2br(e(str_replace('Our Priority', "\nOur Priority", $slide['script_text'] ?? ($re['hero_script_text'] ?? 'Your Dream Our Priority')))) !!}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if(count($heroSlides) > 1)
        <div class="re-hero-dots">
            @foreach($heroSlides as $sIdx => $slide)
                <button type="button" class="re-hero-dot {{ $sIdx === 0 ? 'active' : '' }}" onclick="reHeroGo({{ $sIdx }})" aria-label="Slide {{ $sIdx + 1 }}"></button>
            @endforeach
        </div>
    @endif
</section>

<!-- 2. FLOATING DARK NAVY STATS BAR -->
<section class="re-stats-wrap">
    <div class="re-container">
        <div class="re-stats-bar">
            @foreach(array_slice($stats, 0, 4) as $st)
                <div class="re-stat-item">
                    <span class="re-stat-icon"><i class="fa-solid {{ $st['icon'] ?? 'fa-award' }}"></i></span>
                    <div>
                        <div class="re-stat-num" data-count-target="{{ $st['number'] ?? '15+' }}">{{ $st['number'] ?? '15+' }}</div>
                        <div class="re-stat-label">{{ $st['label'] ?? '' }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 3. OUR SERVICES (6 Cream Cards) -->
<section class="re-services-sec" id="services">
    <div class="re-container">
        <div class="re-sec-header">
            <div class="re-eyebrow-lines">{{ $agency->services_badge ?? 'Our Services' }}</div>
            <h2 class="re-sec-title">{{ $agency->services_title ?? 'Comprehensive Real Estate Solutions' }}</h2>
            <p class="re-sec-sub">{{ $agency->services_subtitle ?? 'From buying to investing, we are here to guide you at every step.' }}</p>
        </div>

        @php $isServicesSlider = count($services) > 6; @endphp
        <div class="{{ $isServicesSlider ? 're-carousel-box' : '' }}">
            @if($isServicesSlider)
                <button type="button" class="re-slide-arrow prev" onclick="reSlideTrack('reServicesTrack', -1)" aria-label="Previous services">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
            @endif
            <div class="re-services-grid {{ $isServicesSlider ? 're-services-slider' : '' }}" id="reServicesTrack">
                @foreach($services as $srv)
                    <div class="re-service-card">
                        <div>
                            <div class="re-service-icon">
                                <i class="fa-solid {{ $srv['icon'] ?? 'fa-house-chimney' }}"></i>
                            </div>
                            <h3 class="re-service-title">{{ $srv['title'] ?? 'Service' }}</h3>
                            <p class="re-service-desc">{{ $srv['description'] ?? ($srv['desc'] ?? '') }}</p>
                        </div>
                        <a href="{{ $servicesUrl }}" class="re-service-arrow" aria-label="{{ $srv['title'] ?? 'Learn more' }}">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                @endforeach
            </div>
            @if($isServicesSlider)
                <button type="button" class="re-slide-arrow next" onclick="reSlideTrack('reServicesTrack', 1)" aria-label="Next services">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            @endif
        </div>
    </div>
</section>

<!-- 4. FEATURED PROPERTIES (Full-width Single Row 5-Col Slider) & FEATURED LAND & PLOTS (Full-width Single Row 5-Col Slider Below) -->
<section class="re-showcase-sec" id="properties">
    <div class="re-container">
        <div class="re-showcase-stack">
            <!-- Row 1: Full-width Dark Navy Featured Properties Slider -->
            <div class="re-panel-navy">
                <div class="re-panel-head">
                    <div class="re-panel-title-wrap">
                        <span class="re-panel-badge-icon"><i class="fa-solid fa-house-chimney"></i></span>
                        <div>
                            <h3 class="re-panel-title">{{ $re['properties_title'] ?? 'Featured Properties' }}</h3>
                            <p class="re-panel-sub">{{ $re['properties_subtitle'] ?? 'Luxury homes, modern apartments and more...' }}</p>
                        </div>
                    </div>
                    <a href="{{ $portfolioUrl }}?filter=Properties" class="re-btn-gold" style="padding:7px 14px;font-size:12px;">
                        <span>{{ $re['properties_btn_text'] ?? 'View All Properties' }}</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="re-carousel-box">
                    <button type="button" class="re-slide-arrow prev" onclick="reSlideTrack('rePropsTrack', -1)" aria-label="Previous property">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <div class="re-carousel-track" id="rePropsTrack">
                        @foreach($properties as $pIdx => $prop)
                            @php
                                $pImg = !empty($prop['image'])
                                    ? (str_starts_with($prop['image'], 'http') ? $prop['image'] : asset($prop['image']))
                                    : asset('assets/website_builder/Templates/Real_estate/property_villa.jpg');
                                $pDetailUrl = $sub
                                    ? route('website-builder.subdomain.property', ['subdomain' => $sub, 'index' => $pIdx])
                                    : route('website-builder.templates.real_estate.property', ['index' => $pIdx]);
                            @endphp
                            <article class="re-prop-card">
                                <div class="re-card-media">
                                    <a href="{{ $pDetailUrl }}" style="display:block;width:100%;height:100%;">
                                        <img src="{{ $pImg }}" alt="{{ $prop['title'] ?? 'Property' }}">
                                    </a>
                                    <span class="re-badge-status">{{ $prop['badge'] ?? 'For Sale' }}</span>
                                    <button type="button" class="re-fav-btn" onclick="this.classList.toggle('liked')" aria-label="Wishlist">
                                        <i class="fa-regular fa-heart"></i>
                                    </button>
                                </div>
                                <div class="re-card-body">
                                    <h4 class="re-card-title"><a href="{{ $pDetailUrl }}" style="color:inherit;text-decoration:none;">{{ $prop['title'] ?? 'Luxury Villa' }}</a></h4>
                                    <p class="re-card-loc"><i class="fa-solid fa-location-dot"></i> {{ $prop['location'] ?? 'Beverly Hills, CA' }}</p>
                                    <div class="re-card-price-row">
                                        <span class="re-card-rooms"><i class="fa-solid fa-bed"></i> {{ $prop['rooms_count'] ?? '4' }}</span>
                                        <span class="re-card-price">{{ preg_replace('/^\$/', '₹', (string)($prop['price'] ?? '₹2,50,00,000')) }}</span>
                                    </div>
                                    <div class="re-card-specs">
                                        <span><i class="fa-solid fa-bed"></i> {{ $prop['beds'] ?? '5 Beds' }}</span>
                                        <span><i class="fa-solid fa-bath"></i> {{ $prop['baths'] ?? '4 Baths' }}</span>
                                        <span><i class="fa-solid fa-ruler-combined"></i> {{ $prop['sqft'] ?? '4,500 sqft' }}</span>
                                    </div>
                                    <a href="{{ $pDetailUrl }}" style="margin-top:8px;font-size:11.5px;font-weight:700;color:#0b1c34;text-decoration:none;display:inline-flex;align-items:center;gap:4px;">View Details <i class="fa-solid fa-arrow-right" style="color:#d8a23d;"></i></a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <button type="button" class="re-slide-arrow next" onclick="reSlideTrack('rePropsTrack', 1)" aria-label="Next property">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <!-- Row 2: Full-width Warm Cream Featured Land & Plots Slider Below -->
            <div class="re-panel-cream" id="land">
                <div class="re-panel-head">
                    <div class="re-panel-title-wrap">
                        <span class="re-panel-badge-icon"><i class="fa-solid fa-tree"></i></span>
                        <div>
                            <h3 class="re-panel-title">{{ $re['land_title'] ?? 'Featured Land & Plots' }}</h3>
                            <p class="re-panel-sub">{{ $re['land_subtitle'] ?? 'Prime land for your future projects...' }}</p>
                        </div>
                    </div>
                    <a href="{{ $portfolioUrl }}?filter=Land" class="re-btn-gold" style="padding:7px 14px;font-size:12px;">
                        <span>{{ $re['land_btn_text'] ?? 'View All Land' }}</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="re-carousel-box">
                    <button type="button" class="re-slide-arrow prev" onclick="reSlideTrack('reLandTrack', -1)" aria-label="Previous land">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <div class="re-carousel-track" id="reLandTrack">
                        @foreach($lands as $lIdx => $land)
                            @php
                                $lImg = !empty($land['image'])
                                    ? (str_starts_with($land['image'], 'http') ? $land['image'] : asset($land['image']))
                                    : asset('assets/website_builder/Templates/Real_estate/land_plot_1.jpg');
                                $lDetailUrl = $sub
                                    ? route('website-builder.subdomain.land', ['subdomain' => $sub, 'index' => $lIdx])
                                    : route('website-builder.templates.real_estate.land', ['index' => $lIdx]);
                            @endphp
                            <article class="re-land-card">
                                <div class="re-card-media">
                                    <a href="{{ $lDetailUrl }}" style="display:block;width:100%;height:100%;">
                                        <img src="{{ $lImg }}" alt="{{ $land['title'] ?? 'Land Plot' }}">
                                    </a>
                                    <span class="re-badge-status">{{ $land['badge'] ?? 'For Sale' }}</span>
                                    <button type="button" class="re-fav-btn" onclick="this.classList.toggle('liked')" aria-label="Wishlist">
                                        <i class="fa-regular fa-heart"></i>
                                    </button>
                                </div>
                                <div class="re-card-body">
                                    <h4 class="re-card-title"><a href="{{ $lDetailUrl }}" style="color:inherit;text-decoration:none;">{{ $land['title'] ?? 'Residential Land Plot' }}</a></h4>
                                    <p class="re-card-loc"><i class="fa-solid fa-location-dot"></i> {{ $land['location'] ?? 'Green Valley, TX' }}</p>
                                    <div class="re-card-price-row" style="margin-bottom:6px;">
                                        <span class="re-card-price">{{ preg_replace('/^\$/', '₹', (string)($land['price'] ?? '₹45,00,000')) }}</span>
                                    </div>
                                    <div class="re-card-specs">
                                        <span><i class="fa-solid fa-vector-square"></i> {{ $land['area'] ?? '2 Acres' }}</span>
                                    </div>
                                    <a href="{{ $lDetailUrl }}" style="margin-top:8px;font-size:11.5px;font-weight:700;color:#0b1c34;text-decoration:none;display:inline-flex;align-items:center;gap:4px;">View Details <i class="fa-solid fa-arrow-right" style="color:#d8a23d;"></i></a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <button type="button" class="re-slide-arrow next" onclick="reSlideTrack('reLandTrack', 1)" aria-label="Next land">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. WHY CHOOSE ELITENEST + SCHEDULE A SITE VISIT -->
<section class="re-why-visit-sec" id="schedule-visit">
    <div class="re-container">
        <div class="re-why-visit-grid">
            <div class="re-why-card" style="flex-direction:column;align-items:stretch;justify-content:space-between;gap:20px;">
                <!-- Top Header: Eyebrow + Title + Description -->
                <div style="position:relative;z-index:2;text-align:left;">
                    <div style="font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#e7b657;margin-bottom:6px;">{{ $agency->why_eyebrow ?? 'Why Choose Us' }}</div>
                    <h3 class="re-why-title" style="margin-bottom:6px;">{{ $agency->why_title ?? 'Why Choose Elite Real Estate?' }}</h3>
                    <p class="re-why-desc" style="margin-bottom:0;max-width:640px;">{{ $agency->why_desc ?? 'Your trusted real estate partner for over 15 years.' }}</p>
                </div>

                <!-- Middle: All 4 Pillar Containers -->
                <div class="re-why-pillars" style="flex:none;width:100%;">
                    @php $reDefaultPillarTitles = ['Trusted & Secure', 'Transparent Process', 'Premium Properties', 'Dedicated Support']; @endphp
                    @foreach(array_slice($whyBullets, 0, 4) as $wIdx => $wb)
                        <div class="re-why-pillar">
                            <div class="re-why-pillar-icon"><i class="fa-solid {{ $wb['icon'] ?? 'fa-shield-halved' }}"></i></div>
                            <div class="re-why-pillar-title">{{ !empty($wb['title']) ? $wb['title'] : (!empty($wb['text']) ? $wb['text'] : ($reDefaultPillarTitles[$wIdx] ?? '')) }}</div>
                        </div>
                    @endforeach
                </div>

                <!-- Bottom: Trust Highlights + Learn More Button -->
                <div style="display:flex;flex-wrap:wrap;gap:14px;align-items:center;justify-content:space-between;padding-top:16px;border-top:1px solid rgba(231,182,87,0.22);position:relative;z-index:2;">
                    <div style="display:flex;flex-wrap:wrap;gap:14px;">
                        <span style="font-size:12.5px;color:#e2e8f0;display:inline-flex;align-items:center;gap:6px;">
                            <i class="fa-solid fa-circle-check" style="color:#e7b657;"></i>
                            {{ $re['why_highlight_1'] ?? '100% RERA & Title Verified' }}
                        </span>
                        <span style="font-size:12.5px;color:#e2e8f0;display:inline-flex;align-items:center;gap:6px;">
                            <i class="fa-solid fa-circle-check" style="color:#e7b657;"></i>
                            {{ $re['why_highlight_2'] ?? 'Zero Hidden Brokerage Fees' }}
                        </span>
                        <span style="font-size:12.5px;color:#e2e8f0;display:inline-flex;align-items:center;gap:6px;">
                            <i class="fa-solid fa-circle-check" style="color:#e7b657;"></i>
                            {{ $re['why_highlight_3'] ?? 'End-to-End Legal & Loan Support' }}
                        </span>
                    </div>
                    <a href="{{ $aboutUrl }}" class="re-btn-gold">
                        <span>{{ $re['why_btn_text'] ?? 'Learn More' }}</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="re-visit-card">
                <div class="re-visit-head">
                    <span class="re-visit-icon-box"><i class="fa-regular fa-calendar-check"></i></span>
                    <div>
                        <h3 class="re-visit-title">{{ $re['visit_card_title'] ?? 'Schedule a Site Visit' }}</h3>
                        <p class="re-visit-sub">{{ $re['visit_card_subtitle'] ?? 'Book a visit or send an enquiry to explore your dream property.' }}</p>
                    </div>
                </div>

                <div class="re-visit-tabs">
                    <button type="button" class="re-visit-tab-btn active" onclick="reSwitchFormTab('visit', this)">
                        <i class="fa-regular fa-calendar-check"></i> {{ $re['visit_card_title'] ?? 'Schedule a Site Visit' }}
                    </button>
                    <button type="button" class="re-visit-tab-btn" onclick="reSwitchFormTab('enquiry', this)">
                        <i class="fa-regular fa-envelope"></i> {{ $re['enquiry_tab_label'] ?? 'Send Enquiry' }}
                    </button>
                </div>

                <div id="reVisitAlert" style="display:none;padding:10px 12px;border-radius:8px;font-size:12.5px;margin-bottom:10px;"></div>

                <form id="reSiteVisitForm" action="{{ route('website-builder.templates.real_estate.book_visit') }}" method="POST">
                    @csrf
                    @if(!empty($subdomain))
                        <input type="hidden" name="subdomain" value="{{ $subdomain }}">
                    @endif
                    <div class="re-form-field">
                        <i class="fa-regular fa-user re-f-icon"></i>
                        <input type="text" name="name" class="re-input" placeholder="Your Name" required>
                    </div>
                    <div class="re-form-field">
                        <i class="fa-regular fa-envelope re-f-icon"></i>
                        <input type="email" name="email" class="re-input" placeholder="Your Email" required>
                    </div>
                    <div class="re-form-field">
                        <i class="fa-solid fa-building re-f-icon"></i>
                        <select name="property" class="re-input" required>
                            <option value="">Select Property</option>
                            @foreach($properties as $prop)
                                <option value="{{ $prop['title'] ?? 'Property' }} ({{ $prop['location'] ?? '' }})">{{ $prop['title'] ?? 'Property' }} — {{ preg_replace('/^\$/', '₹', (string)($prop['price'] ?? '')) }}</option>
                            @endforeach
                            @foreach($lands as $land)
                                <option value="{{ $land['title'] ?? 'Land Plot' }} ({{ $land['location'] ?? '' }})">{{ $land['title'] ?? 'Land Plot' }} — {{ preg_replace('/^\$/', '₹', (string)($land['price'] ?? '')) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="re-form-field">
                        <i class="fa-regular fa-calendar re-f-icon"></i>
                        <input type="date" name="visit_date" class="re-input" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <button type="submit" class="re-btn-navy" id="reVisitBtn">
                        <span>{{ $re['visit_btn_text'] ?? 'Book Appointment' }}</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                <form id="reEnquiryForm" action="{{ route('website-builder.templates.real_estate.contact.submit') }}" method="POST" style="display:none;">
                    @csrf
                    @if(!empty($subdomain))
                        <input type="hidden" name="subdomain" value="{{ $subdomain }}">
                    @endif
                    <div class="re-form-field">
                        <i class="fa-regular fa-user re-f-icon"></i>
                        <input type="text" name="name" class="re-input" placeholder="Your Name" required>
                    </div>
                    <div class="re-form-field">
                        <i class="fa-regular fa-envelope re-f-icon"></i>
                        <input type="email" name="email" class="re-input" placeholder="Your Email" required>
                    </div>
                    <div class="re-form-field">
                        <i class="fa-solid fa-phone re-f-icon"></i>
                        <input type="text" name="phone" class="re-input" placeholder="Phone Number">
                    </div>
                    <div class="re-form-field">
                        <i class="fa-solid fa-tag re-f-icon"></i>
                        <input type="text" name="subject" class="re-input" placeholder="Property / Enquiry Subject" required>
                    </div>
                    <div class="re-form-field" style="margin-bottom:10px;">
                        <textarea name="message" rows="2" class="re-input" style="height:auto;padding:8px 12px;" placeholder="Tell us your requirements..." required></textarea>
                    </div>
                    <button type="submit" class="re-btn-navy" id="reEnquiryBtn">
                        <span>{{ $re['enquiry_btn_text'] ?? 'Submit Enquiry' }}</span>
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- 6. TESTIMONIALS -->
<section class="re-testimonials-sec" id="testimonials">
    <div class="re-container">
        <div class="re-sec-header" style="margin-bottom:20px;">
            <div class="re-eyebrow-lines">{{ $agency->testimonials_badge ?? 'Testimonials' }}</div>
            <h2 class="re-sec-title">{{ $agency->testimonials_title ?? 'What Our Clients Say' }}</h2>
        </div>

        @php $isTestiSlider = count($testimonials) > 3; @endphp
        <div class="re-testi-wrap {{ $isTestiSlider ? 're-carousel-box' : '' }}">
            @if($isTestiSlider)
                <button type="button" class="re-slide-arrow prev" onclick="reSlideTrack('reTestiTrack', -1)" aria-label="Previous testimonials">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
            @endif
            <div class="re-testi-grid {{ $isTestiSlider ? 're-testi-slider' : '' }}" id="reTestiTrack">
                @foreach($testimonials as $t)
                    <div class="re-testi-card">
                        <img src="{{ !empty($t['avatar']) ? (str_starts_with($t['avatar'], 'http') ? $t['avatar'] : asset($t['avatar'])) : 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=180&auto=format&fit=crop' }}"
                             alt="{{ $t['name'] ?? 'Client' }}" class="re-testi-avatar">
                        <div>
                            <p class="re-testi-quote">"{{ $t['text'] ?? ($t['quote'] ?? '') }}"</p>
                            <div class="re-testi-meta">
                                <span class="re-testi-name">{{ $t['name'] ?? 'Client' }}</span>
                                <span class="re-testi-stars">★★★★★</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($isTestiSlider)
                <button type="button" class="re-slide-arrow next" onclick="reSlideTrack('reTestiTrack', 1)" aria-label="Next testimonials">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            @endif
        </div>
    </div>
</section>

<!-- 7. INSIGHTS & BLOGS -->
@php
    $reBlogsRaw = !empty($agency->blogs_data) && is_array($agency->blogs_data)
        ? $agency->blogs_data
        : (\App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance()->blogs_data ?? []);
    $reBlogs = array_values($reBlogsRaw);
    $isBlogsSlider = count($reBlogs) > 3;
    $reBlogsPageUrl = $sub
        ? route('website-builder.subdomain.blogs', ['subdomain' => $sub])
        : route('website-builder.templates.real_estate.blogs');
@endphp
@if(count($reBlogs) > 0)
<section style="padding:56px 0 64px;background:#faf8f3;" id="blogs">
    <div class="re-container">
        <div class="re-sec-header" style="margin-bottom:28px;">
            <div class="re-eyebrow-lines">{{ $agency->blogs_badge ?? 'Insights & Guides' }}</div>
            <h2 class="re-sec-title">{{ $agency->blogs_title ?? 'Latest Real Estate Insights' }}</h2>
        </div>

        <div class="{{ $isBlogsSlider ? 're-carousel-box' : '' }}">
            @if($isBlogsSlider)
                <button type="button" class="re-slide-arrow prev" onclick="reSlideTrack('reBlogsTrack', -1)" aria-label="Previous articles">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
            @endif
            <div class="re-blogs-grid {{ $isBlogsSlider ? 're-blogs-slider' : '' }}" id="reBlogsTrack">
            @foreach($reBlogs as $bIdx => $bItem)
                @php
                    $bImg = !empty($bItem['image'])
                        ? (str_starts_with($bItem['image'], 'http') ? $bItem['image'] : asset(ltrim($bItem['image'], '/')))
                        : asset('assets/website_builder/Templates/Real_estate/property_villa.jpg');
                    $bUrl = $sub
                        ? route('website-builder.subdomain.blog', ['subdomain' => $sub, 'id' => $bIdx])
                        : route('website-builder.templates.real_estate.blog', ['id' => $bIdx]);
                @endphp
                <article class="re-blog-card" style="background:#fff;border-radius:16px;overflow:hidden;border:1px solid #ebe3d0;box-shadow:0 8px 24px rgba(11,28,52,0.06);display:flex;flex-direction:column;">
                    <a href="{{ $bUrl }}" style="display:block;height:195px;overflow:hidden;position:relative;">
                        <img src="{{ $bImg }}" alt="{{ $bItem['title'] ?? 'Blog' }}" style="width:100%;height:100%;object-fit:cover;transition:transform .35s ease;" onerror="this.src='{{ asset('assets/website_builder/Templates/Real_estate/property_villa.jpg') }}';">
                        <span style="position:absolute;top:12px;left:12px;background:#0b1c34;color:#e7b657;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;">{{ $bItem['category'] ?? 'Real Estate' }}</span>
                    </a>
                    <div style="padding:18px 20px;display:flex;flex-direction:column;flex:1;">
                        <div style="font-size:12px;color:#64748b;margin-bottom:8px;display:flex;gap:12px;">
                            <span><i class="fa-regular fa-calendar" style="color:#d8a23d;"></i> {{ $bItem['date'] ?? date('M d, Y') }}</span>
                            <span><i class="fa-regular fa-user" style="color:#d8a23d;"></i> {{ $bItem['author'] ?? 'Admin' }}</span>
                        </div>
                        <h3 style="font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:#0b1c34;margin:0 0 8px;line-height:1.35;">
                            <a href="{{ $bUrl }}" style="color:inherit;text-decoration:none;">{{ $bItem['title'] ?? 'Real Estate Market Update' }}</a>
                        </h3>
                        <p style="font-size:13.5px;color:#475569;line-height:1.55;margin:0 0 14px;flex:1;">{{ \Illuminate\Support\Str::limit($bItem['excerpt'] ?? ($bItem['content'] ?? ''), 105) }}</p>
                        <a href="{{ $bUrl }}" style="font-size:13px;font-weight:700;color:#0b1c34;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
                            Read Article <i class="fa-solid fa-arrow-right" style="color:#d8a23d;"></i>
                        </a>
                    </div>
                </article>
            @endforeach
            </div>
            @if($isBlogsSlider)
                <button type="button" class="re-slide-arrow next" onclick="reSlideTrack('reBlogsTrack', 1)" aria-label="Next articles">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            @endif
        </div>

        <div style="text-align:center;margin-top:26px;">
            <a href="{{ $reBlogsPageUrl }}" class="re-btn-gold">
                <span>View All Articles</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Watch Video Modal -->
<div id="reVideoModal" class="re-modal-backdrop" onclick="if(event.target===this)reCloseVideoModal()">
    <div class="re-modal-box">
        <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 18px;border-bottom:1px solid rgba(255,255,255,.1);">
            <strong class="re-serif" style="font-size:17px;">Property Walkthrough Tour</strong>
            <button type="button" onclick="reCloseVideoModal()" style="background:none;border:none;color:#fff;font-size:20px;cursor:pointer;">&times;</button>
        </div>
        <div style="position:relative;padding-top:56.25%;">
            <iframe id="reVideoIframe" data-src="{{ $re['video_url'] ?? 'https://www.youtube.com/embed/ysz5S6PUM-U' }}" src="about:blank" title="Property Tour"
                    style="position:absolute;inset:0;width:100%;height:100%;border:0;" allowfullscreen></iframe>
        </div>
    </div>
</div>
<script>
function reOpenVideoModal() {
    var m = document.getElementById('reVideoModal');
    var f = document.getElementById('reVideoIframe');
    if (f && f.dataset.src) f.src = f.dataset.src;
    if (m) m.classList.add('open');
}
function reCloseVideoModal() {
    var m = document.getElementById('reVideoModal');
    var f = document.getElementById('reVideoIframe');
    if (m) m.classList.remove('open');
    if (f) f.src = 'about:blank';
}
document.addEventListener('DOMContentLoaded', function() {
    const statEls = document.querySelectorAll('.re-stat-num[data-count-target]');
    if (!statEls.length) return;
    const animateStat = function(el) {
        if (el.dataset.animated) return;
        el.dataset.animated = '1';
        const raw = (el.dataset.countTarget || '').trim();
        const match = raw.match(/^([^0-9]*)([0-9]+(?:\.[0-9]+)?)(.*)$/);
        if (!match) return;
        const prefix = match[1] || '';
        const target = parseFloat(match[2]);
        const suffix = match[3] || '';
        const isFloat = match[2].includes('.');
        const duration = 1400;
        const start = performance.now();
        const step = function(now) {
            const p = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            const val = target * eased;
            el.textContent = prefix + (isFloat ? val.toFixed(1) : Math.round(val).toLocaleString('en-IN')) + suffix;
            if (p < 1) requestAnimationFrame(step);
            else el.textContent = raw;
        };
        requestAnimationFrame(step);
    };
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(function(entries) {
            entries.forEach(function(e) {
                if (e.isIntersecting) { animateStat(e.target); io.unobserve(e.target); }
            });
        }, { threshold: 0.2 });
        statEls.forEach(function(el) { io.observe(el); });
    } else {
        statEls.forEach(animateStat);
    }
    document.querySelectorAll('.re-stats-bar').forEach(function(bar) {
        let paused = false;
        bar.addEventListener('touchstart', function() { paused = true; }, { passive: true });
        bar.addEventListener('touchend', function() { setTimeout(function() { paused = false; }, 3500); }, { passive: true });
        setInterval(function() {
            if (paused || window.innerWidth >= 768 || bar.scrollWidth <= bar.clientWidth + 4) return;
            const item = bar.querySelector('.re-stat-item');
            const step = item ? item.offsetWidth : Math.round(bar.clientWidth * 0.5);
            if (bar.scrollLeft + bar.clientWidth >= bar.scrollWidth - 8) {
                bar.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                bar.scrollBy({ left: step, behavior: 'smooth' });
            }
        }, 2800);
    });
});
</script>
@endsection

@push('scripts')
<script>
let reHeroIdx = 0;
let reHeroTimer = null;
function reHeroGo(idx) {
    const track = document.getElementById('reHeroTrack');
    const slides = document.querySelectorAll('#reHeroSlider .re-hero-slide');
    const dots = document.querySelectorAll('#reHeroSlider .re-hero-dot');
    if (!slides.length) return;
    reHeroIdx = (idx + slides.length) % slides.length;
    if (track) {
        track.style.transform = 'translateX(-' + (reHeroIdx * 100) + '%)';
    }
    slides.forEach((s, i) => s.classList.toggle('active', i === reHeroIdx));
    dots.forEach((d, i) => d.classList.toggle('active', i === reHeroIdx));
}
function reHeroStep(dir) {
    reHeroGo(reHeroIdx + dir);
    reHeroRestartTimer();
}
function reHeroRestartTimer() {
    if (reHeroTimer) clearInterval(reHeroTimer);
    reHeroTimer = setInterval(function() {
        const slides = document.querySelectorAll('#reHeroSlider .re-hero-slide');
        if (slides.length > 1) {
            reHeroGo(reHeroIdx + 1);
        }
    }, 4500);
}
(function() {
    const slider = document.getElementById('reHeroSlider');
    if (!slider) return;
    reHeroRestartTimer();

    let startX = 0;
    let isDragging = false;
    slider.addEventListener('touchstart', function(e) {
        if (!e.touches || !e.touches.length) return;
        startX = e.touches[0].clientX;
        isDragging = true;
    }, { passive: true });
    slider.addEventListener('touchend', function(e) {
        if (!isDragging || !e.changedTouches || !e.changedTouches.length) return;
        const diff = e.changedTouches[0].clientX - startX;
        isDragging = false;
        if (Math.abs(diff) >= 40) {
            reHeroStep(diff < 0 ? 1 : -1);
        }
    }, { passive: true });

    slider.addEventListener('mousedown', function(e) {
        if (e.button !== 0 || e.target.closest('a, button')) return;
        startX = e.clientX;
        isDragging = true;
    });
    window.addEventListener('mouseup', function(e) {
        if (!isDragging) return;
        const diff = e.clientX - startX;
        isDragging = false;
        if (Math.abs(diff) >= 40) {
            reHeroStep(diff < 0 ? 1 : -1);
        }
    });
})();

function reSlideTrack(trackId, dir) {
    const el = document.getElementById(trackId);
    if (!el) return;
    const step = Math.max(240, Math.round(el.clientWidth * 0.72));
    el.scrollBy({ left: dir * step, behavior: 'smooth' });
}

function reSwitchFormTab(tab, btn) {
    document.querySelectorAll('.re-visit-tab-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    const visitForm = document.getElementById('reSiteVisitForm');
    const enqForm = document.getElementById('reEnquiryForm');
    const alertBox = document.getElementById('reVisitAlert');
    if (alertBox) alertBox.style.display = 'none';
    if (tab === 'enquiry') {
        if (visitForm) visitForm.style.display = 'none';
        if (enqForm) enqForm.style.display = 'block';
    } else {
        if (enqForm) enqForm.style.display = 'none';
        if (visitForm) visitForm.style.display = 'block';
    }
}

function reBindAjaxForm(formId, btnId, defaultBtnHtml) {
    const form = document.getElementById(formId);
    const alertBox = document.getElementById('reVisitAlert');
    const btn = document.getElementById(btnId);
    if (!form) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        if (btn) { btn.disabled = true; btn.innerHTML = '<span>Submitting...</span>'; }
        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: new FormData(form)
        })
        .then(r => r.json())
        .then(res => {
            alertBox.style.display = 'block';
            if (res.success) {
                alertBox.style.background = '#dcfce7';
                alertBox.style.color = '#166534';
                alertBox.textContent = res.message;
                form.reset();
            } else {
                alertBox.style.background = '#fee2e2';
                alertBox.style.color = '#991b1b';
                alertBox.textContent = res.message || 'Please check your details and try again.';
            }
        })
        .catch(() => {
            alertBox.style.display = 'block';
            alertBox.style.background = '#fee2e2';
            alertBox.style.color = '#991b1b';
            alertBox.textContent = 'Unable to submit right now. Please try again.';
        })
        .finally(() => {
            if (btn) { btn.disabled = false; btn.innerHTML = defaultBtnHtml; }
        });
    });
}

document.addEventListener('DOMContentLoaded', function() {
    reBindAjaxForm('reSiteVisitForm', 'reVisitBtn', '<span>{{ addslashes($re["visit_btn_text"] ?? "Book Appointment") }}</span><i class="fa-solid fa-arrow-right"></i>');
    reBindAjaxForm('reEnquiryForm', 'reEnquiryBtn', '<span>{{ addslashes($re["enquiry_btn_text"] ?? "Submit Enquiry") }}</span><i class="fa-solid fa-paper-plane"></i>');
});
document.addEventListener('DOMContentLoaded', function() {
    const statEls = document.querySelectorAll('.re-stat-num[data-count-target]');
    if (!statEls.length) return;
    const animateStat = function(el) {
        if (el.dataset.animated) return;
        el.dataset.animated = '1';
        const raw = (el.dataset.countTarget || '').trim();
        const match = raw.match(/^([^0-9]*)([0-9]+(?:\.[0-9]+)?)(.*)$/);
        if (!match) return;
        const prefix = match[1] || '';
        const target = parseFloat(match[2]);
        const suffix = match[3] || '';
        const isFloat = match[2].includes('.');
        const duration = 1400;
        const start = performance.now();
        const step = function(now) {
            const p = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            const val = target * eased;
            el.textContent = prefix + (isFloat ? val.toFixed(1) : Math.round(val).toLocaleString('en-IN')) + suffix;
            if (p < 1) requestAnimationFrame(step);
            else el.textContent = raw;
        };
        requestAnimationFrame(step);
    };
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(function(entries) {
            entries.forEach(function(e) {
                if (e.isIntersecting) { animateStat(e.target); io.unobserve(e.target); }
            });
        }, { threshold: 0.2 });
        statEls.forEach(function(el) { io.observe(el); });
    } else {
        statEls.forEach(animateStat);
    }
    document.querySelectorAll('.re-stats-bar').forEach(function(bar) {
        let paused = false;
        bar.addEventListener('touchstart', function() { paused = true; }, { passive: true });
        bar.addEventListener('touchend', function() { setTimeout(function() { paused = false; }, 3500); }, { passive: true });
        setInterval(function() {
            if (paused || window.innerWidth >= 768 || bar.scrollWidth <= bar.clientWidth + 4) return;
            const item = bar.querySelector('.re-stat-item');
            const step = item ? item.offsetWidth : Math.round(bar.clientWidth * 0.5);
            if (bar.scrollLeft + bar.clientWidth >= bar.scrollWidth - 8) {
                bar.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                bar.scrollBy({ left: step, behavior: 'smooth' });
            }
        }, 2800);
    });
});
</script>
@endpush
