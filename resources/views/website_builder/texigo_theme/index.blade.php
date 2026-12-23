@extends('website_builder.texigo_theme.layout')

@section('title', 'TaxiGo - #1 Trusted Taxi & Cab Mobility Service')

@section('content')

<style>
  @media (min-width: 992px) {
    .tx-srv-card-wrap, .tx-service-slide-card, .tx-tst-card-wrap {
      flex: 0 0 calc(25% - 18px) !important;
      width: calc(25% - 18px) !important;
      min-width: calc(25% - 18px) !important;
      max-width: calc(25% - 18px) !important;
    }
    .tx-blog-slide-card {
      flex: 0 0 calc(33.333% - 32px) !important;
      width: calc(33.333% - 32px) !important;
    }
  }
  @media (max-width: 767.98px) {
    .tx-srv-card-wrap, .tx-service-slide-card, .tx-blog-slide-card, .blog-scroll-track > *, .tx-srv-track > * {
      flex: 0 0 88% !important;
      width: 88% !important;
      min-width: 88% !important;
      max-width: 88% !important;
      scroll-snap-align: start !important;
    }
  }
  @media (min-width: 768px) and (max-width: 991.98px) {
    .tx-srv-card-wrap, .tx-service-slide-card, .tx-blog-slide-card, .blog-scroll-track > *, .tx-srv-track > * {
      flex: 0 0 calc(50% - 12px) !important;
      width: calc(50% - 12px) !important;
      min-width: calc(50% - 12px) !important;
      max-width: calc(50% - 12px) !important;
      scroll-snap-align: start !important;
    }
  }
  @media (max-width: 991.98px) {
    .tx-srv-track, .testimonial-scroll-track, .blog-scroll-track {
      display: flex !important;
      overflow-x: auto !important;
      scroll-snap-type: x mandatory !important;
      -webkit-overflow-scrolling: touch !important;
      scrollbar-width: none !important;
      gap: 16px !important;
      padding-bottom: 12px !important;
      padding-left: 4px !important;
      padding-right: 4px !important;
    }
    .tx-srv-track::-webkit-scrollbar,
    .testimonial-scroll-track::-webkit-scrollbar,
    .blog-scroll-track::-webkit-scrollbar {
      display: none !important;
    }
  }

  @media (max-width: 991.98px) {
    .testimonial-scroll-track > *, .cn-testimonial-ref-card, .tx-tst-card-wrap, .ic-testi-card-wrap, .ev-testi-card-wrap {
      flex: 0 0 100% !important;
      width: 100% !important;
      min-width: 100% !important;
      max-width: 100% !important;
      opacity: 1 !important;
      transform: none !important;
      transition: none !important;
    }
  }
</style>


@php
  $subdomainParam = isset($subdomain) && $subdomain ? $subdomain : null;
  $homeUrl    = $subdomainParam ? route('website-builder.subdomain.site',    ['subdomain' => $subdomainParam]) : route('website-builder.templates.texigo');
  $aboutUrl   = $subdomainParam ? route('website-builder.subdomain.about',   ['subdomain' => $subdomainParam]) : route('website-builder.templates.texigo.about');
  $contactUrl = $subdomainParam ? route('website-builder.subdomain.contact', ['subdomain' => $subdomainParam]) : route('website-builder.templates.texigo.contact');
  $agency     = $agency ?? $interior ?? null;
@endphp

{{-- =====================================================================
     HERO SECTION (Reference Image 1 – full background, left-side content)
     ===================================================================== --}}
@php 
  $defaultTxHero = asset('assets/website_builder/Templates/Texigo_agency/herobanner_image.png');
  $txHeroImg = $agency->hero_image ?? '';
  $isDigitalHero = empty($txHeroImg) || str_contains($txHeroImg, 'Digital_agency') || str_contains($txHeroImg, 'hero_banner.png') || str_contains($txHeroImg, 'Construction_agency');
  $heroBannerBg = !$isDigitalHero ? (str_starts_with($txHeroImg, 'http') ? $txHeroImg : asset(ltrim($txHeroImg, '/'))) : $defaultTxHero;

  $heroBadge = !empty($agency->hero_badge) ? $agency->hero_badge : '🚖 #1 Trusted Taxi Service';
  $heroTitle = !empty($agency->hero_title) ? $agency->hero_title : "Your Journey\nOur Priority";
  $heroSubtitle = !empty($agency->hero_subtitle) ? $agency->hero_subtitle : 'Reliable. Safe. Affordable. Get where you need to go with comfort and peace of mind.';
@endphp

<section class="tx-hero" style="background: url('{{ $heroBannerBg }}') no-repeat center center / cover; min-height: 540px; position: relative;">
  <!-- Left dark gradient overlay so text is readable -->
  <div class="tx-hero-overlay"></div>
  <div class="tx-container py-5" style="position:relative;z-index:2;">
    <div class="row align-items-center" style="min-height:480px;">
      <div class="col-lg-6 py-4">
        <span class="tx-pill-badge">
          {{ $heroBadge }}
        </span>
        <h1 class="tx-heading tx-hero-title mb-3">
          {!! nl2br(e($heroTitle)) !!}
        </h1>
        <p class="tx-hero-subtitle">
          {{ $heroSubtitle }}
        </p>

        <!-- CTA Buttons -->
        <div class="d-flex align-items-center gap-2 gap-sm-3 mb-4 w-100 tx-hero-actions">
          <a href="{{ $agency->primary_btn_url ?? $contactUrl }}" class="tx-btn tx-btn-yellow px-5 py-3 fw-bold fs-6">
            {{ $agency->primary_btn_text ?? 'Book Your Ride' }} <i class="fa-solid fa-arrow-right ms-1"></i>
          </a>
          <a href="{{ $agency->secondary_btn_url ?? '#services' }}" class="tx-btn tx-btn-outline-dark px-5 py-3 fw-bold fs-6">
            {{ $agency->secondary_btn_text ?? 'Explore Services' }}
          </a>
        </div>

        <!-- 3 Trust Badges -->
        <div class="d-flex align-items-center gap-4 pt-2 flex-wrap">
          <div class="d-flex align-items-center gap-2">
            <div class="tx-hero-badge-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <div>
              <div style="font-size:12px;font-weight:700;color:var(--tx-text-dark);line-height:1.2;">{{ $agency->hero_bullet_1_title ?? 'Safe &' }}</div>
              <div style="font-size:11px;font-weight:500;color:var(--tx-text-muted);">{{ $agency->hero_bullet_1_text ?? 'Secure Rides' }}</div>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <div class="tx-hero-badge-icon"><i class="fa-solid fa-headset"></i></div>
            <div>
              <div style="font-size:12px;font-weight:700;color:var(--tx-text-dark);line-height:1.2;">{{ $agency->hero_bullet_2_title ?? '24/7' }}</div>
              <div style="font-size:11px;font-weight:500;color:var(--tx-text-muted);">{{ $agency->hero_bullet_2_text ?? 'Customer Support' }}</div>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <div class="tx-hero-badge-icon"><i class="fa-solid fa-calculator"></i></div>
            <div>
              <div style="font-size:12px;font-weight:700;color:var(--tx-text-dark);line-height:1.2;">{{ $agency->hero_bullet_3_title ?? 'Affordable' }}</div>
              <div style="font-size:11px;font-weight:500;color:var(--tx-text-muted);">{{ $agency->hero_bullet_3_text ?? '& Transparent Pricing' }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- =====================================================================
     TAXI FARE CALCULATOR SECTION
     ===================================================================== --}}
@php
  $calcBadge = $agency->fare_calculator_data['badge'] ?? 'CAB FARE CALCULATOR';
  $calcTitle = $agency->fare_calculator_data['title'] ?? 'Estimate Your Trip Fare';
  $calcSubtitle = $agency->fare_calculator_data['subtitle'] ?? 'Instant, transparent pricing with no hidden charges. Select your route and vehicle.';

  // Demo theme condition: only for pure demo previews without customer, NOT for real customers
  $isDemoTheme = (empty($customer) || (isset($customer) && empty($customer->id))) 
      && (session('wb_demo_admin') || request()->routeIs('website-builder.templates.*') || request()->is('*templates/texigo*') || request()->is('templates/texigo*') || request()->is('*templates*'));

  if ($isDemoTheme) {
      // Demo themes across all whitelabels get the official Google Maps API key
      $calcApiKey = 'AIzaSyCAPmjVF0WJRTVL-7cD3RYtjyvF2yFyLQc';
  } else {
      // Real customer: strictly use their own configured key (never forced to default)
      $calcApiKey = trim(
          $agency->google_maps_api_key
          ?? $agency->google_map_api_key
          ?? ($agency->fare_calculator_data['google_map_api_key'] ?? '')
          ?? ($agency->fare_calculator_data['google_maps_api_key'] ?? '')
          ?? ($agency->social_links['_custom_fields']['google_map_api_key'] ?? '')
          ?? ($agency->social_links['_custom_fields']['google_maps_api_key'] ?? '')
          ?? ($agency->social_links['_custom_fields']['fare_calculator_data']['google_maps_api_key'] ?? '')
          ?? ($agency->social_links['_custom_fields']['fare_calculator_data']['google_map_api_key'] ?? '')
      );
  }
  $calcVehicles = $agency->fare_calculator_data['vehicles'] ?? [
    ['name' => 'Sedan',     'rate' => 20, 'base_fare' => 50, 'seats' => '4 Seats', 'bags' => '3 Bags', 'icon' => 'fa-car'],
    ['name' => 'SUV',       'rate' => 30, 'base_fare' => 50, 'seats' => '6 Seats', 'bags' => '4 Bags', 'icon' => 'fa-truck-monster'],
    ['name' => 'Premium',   'rate' => 50, 'base_fare' => 50, 'seats' => '4 Seats', 'bags' => '3 Bags', 'icon' => 'fa-crown'],
    ['name' => 'Hatchback', 'rate' => 15, 'base_fare' => 50, 'seats' => '4 Seats', 'bags' => '2 Bags', 'icon' => 'fa-car-side'],
  ];
@endphp

<section id="fare-calculator" class="tx-fare-calc-section">
  <div class="tx-container">
    <div class="tx-fare-calc-card">
      <div class="text-center mb-4">
        <span class="tx-pill-badge" style="background: #FFF8E6; color: #945B00;">
          <i class="fa-solid fa-calculator me-1"></i> {{ $calcBadge }}
        </span>
        <h2 class="tx-heading mb-2" style="font-size: clamp(24px, 3vw, 36px);">{{ $calcTitle }}</h2>
        <p class="text-muted small mb-0" style="font-size: 14px;">{{ $calcSubtitle }}</p>
      </div>

      <div class="row g-4 align-items-stretch">
        <!-- Left: Route Inputs & Vehicle Selection -->
        <div class="col-lg-7">
          <!-- Locations -->
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label fw-bold text-dark small mb-1">Pickup Location (From)</label>
              <div class="tx-fare-input-group">
                <i class="fa-solid fa-location-dot tx-fare-input-icon text-success"></i>
                <input type="text" id="txCalcPickup" class="form-control tx-fare-input" placeholder="Enter pickup address..." value="City Center Mall" oninput="onRouteLocationInput()">
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold text-dark small mb-1">Drop-off Location (To)</label>
              <div class="tx-fare-input-group">
                <i class="fa-solid fa-location-crosshairs tx-fare-input-icon text-danger"></i>
                <input type="text" id="txCalcDrop" class="form-control tx-fare-input" placeholder="Enter destination address..." value="International Airport" oninput="onRouteLocationInput()">
              </div>
            </div>

            <div class="col-12">
              <label class="form-label fw-bold text-dark small mb-1 d-block">Estimated Distance (KM)</label>
              <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                <span id="txCalcStatusBadge" class="badge bg-success text-white px-2 py-1" style="display:none; font-size:11px; border-radius:6px;"></span>
                <span class="text-muted" style="font-size: 11px;"><i class="fa-solid fa-info-circle me-1"></i>Auto-calculated distance</span>
              </div>
              <div class="tx-fare-input-group">
                <i class="fa-solid fa-route tx-fare-input-icon text-warning"></i>
                <input type="text" inputmode="decimal" id="txCalcDistance" class="form-control tx-fare-input" value="15" oninput="this.value = this.value.replace(/[^0-9.]/g, ''); calculateFare();">
              </div>
            </div>
          </div>

          <!-- Vehicle Type Selector -->
          <div class="d-flex align-items-center justify-content-between mb-2">
            <label class="form-label fw-bold text-dark small mb-0">Select Vehicle Type</label>
            @if(count($calcVehicles) > 4)
              <div class="d-flex align-items-center gap-1">
                <button type="button" onclick="slideTexigoVehicles(-1)" class="btn btn-sm btn-outline-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; padding: 0;" aria-label="Previous vehicles">
                  <i class="fa-solid fa-chevron-left" style="font-size: 11px;"></i>
                </button>
                <button type="button" onclick="slideTexigoVehicles(1)" class="btn btn-sm btn-outline-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; padding: 0;" aria-label="Next vehicles">
                  <i class="fa-solid fa-chevron-right" style="font-size: 11px;"></i>
                </button>
              </div>
            @endif
          </div>
          @php $isVehicleSlider = count($calcVehicles) > 4; @endphp
          <div class="{{ $isVehicleSlider ? 'd-flex flex-nowrap overflow-auto pb-2 tx-vehicle-slider-track' : 'row g-2' }}" id="txVehicleCardsContainer" style="{{ $isVehicleSlider ? 'gap: 10px; scroll-behavior: smooth; scrollbar-width: none;' : '' }}">
            @foreach($calcVehicles as $idx => $v)
              @php
                $vRate = $v['rate'] ?? $v['price_per_km'] ?? 20;
                $vBase = $v['base_fare'] ?? $v['base'] ?? 50;
                $vSeats = $v['seats'] ?? '4 Seats';
                $vBags = $v['bags'] ?? '2 Bags';
                $vName = $v['name'] ?? 'Vehicle';
                $vIcon = $v['icon'] ?? 'fa-car';
              @endphp
              <div class="{{ $isVehicleSlider ? 'tx-vehicle-slide-item' : 'col-6 col-md-3' }}" style="{{ $isVehicleSlider ? 'flex: 0 0 calc(25% - 8px); min-width: 145px;' : '' }}">
                <div class="tx-vehicle-select-card h-100 {{ $idx === 0 ? 'active' : '' }}" 
                     data-id="{{ $vName }}" 
                     data-name="{{ $vName }}" 
                     data-rate="{{ $vRate }}" 
                     data-base="{{ $vBase }}"
                     onclick="selectVehicle(this)">
                  <div class="d-flex align-items-center justify-content-between mb-1">
                    <i class="fa-solid {{ $vIcon }} fs-5 text-dark"></i>
                    <span class="badge rounded-pill bg-warning text-dark fw-bold" style="font-size: 10px;">₹{{ $vRate }}/km</span>
                  </div>
                  <div class="fw-bold text-dark text-truncate" style="font-size: 13.5px;">{{ $vName }}</div>
                  <div class="text-muted text-truncate" style="font-size: 10.5px;">{{ $vSeats }} · {{ $vBags }}</div>
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <!-- Right: Fare Summary Card -->
        <div class="col-lg-5">
          <div class="tx-fare-summary-box">
            <div class="d-flex align-items-center justify-content-between border-bottom border-secondary pb-2 mb-3">
              <span class="text-uppercase fw-bold text-warning small" style="letter-spacing: 1px;">FARE SUMMARY</span>
              <span class="badge bg-secondary text-light fw-normal" style="font-size: 11px;">Instant Estimate</span>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2 text-white-50 small">
              <span>Trip Distance</span>
              <span class="text-white fw-bold" id="txSummaryDistance">15 KM</span>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2 text-white-50 small">
              <span>Selected Vehicle</span>
              <span class="text-white fw-bold" id="txSummaryVehicle">Sedan</span>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2 text-white-50 small">
              <span>Base Fare</span>
              <span class="text-white fw-bold" id="txSummaryBase">₹50</span>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2 text-white-50 small">
              <span>Distance Charge</span>
              <span class="text-white fw-bold" id="txSummaryDistCharge">₹300</span>
            </div>

            <div class="pt-2 mt-2 border-top border-secondary d-flex justify-content-between align-items-center">
              <div>
                <div class="text-white-50 small">Total Estimated Fare</div>
                <div class="text-warning fw-extrabold display-6 mb-0" id="txSummaryTotal">₹350</div>
              </div>
              <i class="fa-solid fa-calculator text-warning fs-1 opacity-25"></i>
            </div>

            <div class="pt-3">
              <button type="button" id="txBookRideBtn" onclick="openTexigoBookRideModal()" class="tx-btn tx-btn-yellow w-100 py-3 fw-bold fs-6 text-center border-0">
                Book This Ride <i class="fa-solid fa-arrow-right ms-1"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- =====================================================================
     ABOUT US SECTION
     ===================================================================== --}}
<section id="about" style="background:#ffffff; padding:36px 0;">
  <div class="tx-container">
    <div class="row g-5 align-items-start">

      {{-- LEFT COLUMN --}}
      <div class="col-lg-5">
        <span class="tx-pill-badge">{{ $agency->about_badge ?? 'ABOUT US' }}</span>
        <h2 class="tx-heading mb-4" style="font-size:clamp(28px,3.5vw,40px);line-height:1.15;">
          {!! nl2br(e($agency->about_hero_title ?? "More Than Just a Ride\nWe Drive Better Journeys")) !!}
        </h2>
        <p class="mb-4" style="color:var(--tx-text-muted);line-height:1.75;font-size:14.5px;max-width:380px;">
          {{ $agency->about_hero_subtitle ?? 'TaxiGo is committed to providing safe, reliable, and comfortable transportation for everyone.' }}
        </p>
        <a href="{{ $aboutUrl }}" class="tx-btn tx-btn-yellow px-4 py-3 fw-bold">
          {{ $agency->about_primary_btn_text ?? 'Learn More' }} <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
      </div>

      {{-- RIGHT COLUMN — 3 equal cards --}}
      <div class="col-lg-7">
        <div class="row g-3 h-100">

          {{-- Mission card --}}
          <div class="col-6 col-md-4">
            <div class="tx-mvv-card h-100">
              <div class="tx-mvv-icon">
                <i class="fa-solid fa-bullseye" style="color:var(--tx-primary-dark);font-size:22px;"></i>
              </div>
              <h3 class="tx-mvv-title">{{ $agency->mission_title ?? 'Our Mission' }}</h3>
              <p class="tx-mvv-desc">{{ $agency->mission_text ?? 'To provide safe, reliable, and convenient rides for everyone, everywhere.' }}</p>
            </div>
          </div>

          {{-- Vision card --}}
          <div class="col-6 col-md-4">
            <div class="tx-mvv-card h-100">
              <div class="tx-mvv-icon">
                <i class="fa-regular fa-eye" style="color:var(--tx-primary-dark);font-size:22px;"></i>
              </div>
              <h3 class="tx-mvv-title">{{ $agency->vision_title ?? 'Our Vision' }}</h3>
              <p class="tx-mvv-desc">{{ $agency->vision_text ?? 'To be the most trusted global mobility platform, connecting people and places.' }}</p>
            </div>
          </div>

          {{-- Values card --}}
          <div class="col-12 col-md-4">
            <div class="tx-mvv-card h-100">
              <div class="tx-mvv-icon">
                <i class="fa-solid fa-gem" style="color:var(--tx-primary-dark);font-size:22px;"></i>
              </div>
              <h3 class="tx-mvv-title">{{ $agency->values_title ?? 'Our Values' }}</h3>
              @php
                $valText = $agency->values_text ?? "Customer First\nSafety & Reliability\nIntegrity & Transparency\nInnovation\nSustainable Mobility";
                $valItems = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n|,/', $valText))));
              @endphp
              <ul class="list-unstyled mb-0" style="font-size:12.5px;line-height:1.85;color:var(--tx-text-muted);">
                @foreach($valItems as $vi)
                  <li><i class="fa-solid fa-circle-check text-warning me-1" style="font-size:11px;"></i> {{ $vi }}</li>
                @endforeach
              </ul>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

{{-- =====================================================================
     DARK STATS BAR
     ===================================================================== --}}
@php
  $rawStats = $agency->stats_data ?? null;
  if (is_string($rawStats)) { $dec = json_decode($rawStats, true); $rawStats = is_string($dec) ? json_decode($dec, true) : $dec; }
  $stats = (is_array($rawStats) && count($rawStats) > 0)
    ? $rawStats
    : [
        ['number' => '8+',    'label' => 'Years of Experience',   'icon' => 'fa-users'],
        ['number' => '250K+', 'label' => 'Rides Completed',       'icon' => 'fa-car'],
        ['number' => '98%',   'label' => 'Customer Satisfaction', 'icon' => 'fa-star'],
        ['number' => '50+',   'label' => 'Professional Drivers',  'icon' => 'fa-user-tie'],
      ];
@endphp

<div class="tx-container">
  <div class="tx-dark-stats-bar">
    <div class="row g-0 align-items-center">
      @foreach($stats as $i => $st)
        <div class="col-6 col-lg">
          <div class="tx-stat-item {{ $i < count($stats)-1 ? 'tx-stat-border' : '' }}">
            <div class="tx-stat-icon">
              <i class="fa-solid {{ $st['icon'] ?? 'fa-car' }}"></i>
            </div>
            <div>
              <div class="tx-stat-num tx-counter-num" data-target="{{ $st['number'] ?? '' }}">{{ $st['number'] ?? '' }}</div>
              <div class="tx-stat-label">{{ $st['label'] ?? '' }}</div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>

{{-- =====================================================================
     OUR SERVICES SECTION
     ===================================================================== --}}
@php
  $rawServices = $agency->services_data ?? null;
  if (is_string($rawServices)) { $dec = json_decode($rawServices, true); $rawServices = is_string($dec) ? json_decode($dec, true) : $dec; }
  $services = (is_array($rawServices) && count($rawServices) > 0)
    ? $rawServices
    : [
    ['title'=>'City Rides',               'desc'=>'Quick and affordable rides within the city.',           'image'=>'assets/website_builder/Templates/Texigo_agency/services/service_city_rides.png', 'icon'=>'fa-city'],
    ['title'=>'Airport Transfers',        'desc'=>'On-time pickups and drop-offs guaranteed.',              'image'=>'assets/website_builder/Templates/Texigo_agency/services/service_airport_transfers.png', 'icon'=>'fa-plane-departure'],
    ['title'=>'Luxury Chauffeur Service', 'desc'=>'Premium high-end vehicles with professional drivers.',  'image'=>'assets/website_builder/Templates/Texigo_agency/service_luxury.png', 'icon'=>'fa-user-tie'],
    ['title'=>'Outstation Trips',         'desc'=>'Comfortable rides to intercity destinations.',          'image'=>'assets/website_builder/Templates/Texigo_agency/services/service_outstation_trips.png', 'icon'=>'fa-route'],
    ['title'=>'Corporate Travel',         'desc'=>'Reliable mobility solutions for business pros.',         'image'=>'assets/website_builder/Templates/Texigo_agency/services/service_corporate_travel.png', 'icon'=>'fa-briefcase'],
    ['title'=>'Express Parcel Delivery',  'desc'=>'Fast, secure same-day parcel courier service.',         'image'=>'assets/website_builder/Templates/Texigo_agency/services/service_parcel_delivery.png', 'icon'=>'fa-box'],
    ['title'=>'Wedding & Event Fleet',    'desc'=>'Luxury convoy arrangements for weddings and events.',   'image'=>'assets/website_builder/Templates/Texigo_agency/service_chauffeur.png', 'icon'=>'fa-heart'],
    ['title'=>'VIP Escort & Security',    'desc'=>'Armored luxury vehicles with trained security drivers.', 'image'=>'assets/website_builder/Templates/Texigo_agency/services/service_premium_rides.png', 'icon'=>'fa-shield-halved'],
  ];

  foreach ($services as &$sItem) {
      $img = $sItem['image'] ?? '';
      if (empty($img)) {
          $titleLower = strtolower($sItem['title'] ?? '');
          if (str_contains($titleLower, 'city')) $sItem['image'] = 'assets/website_builder/Templates/Texigo_agency/services/service_city_rides.png';
          elseif (str_contains($titleLower, 'airport')) $sItem['image'] = 'assets/website_builder/Templates/Texigo_agency/services/service_airport_transfers.png';
          elseif (str_contains($titleLower, 'outstation')) $sItem['image'] = 'assets/website_builder/Templates/Texigo_agency/services/service_outstation_trips.png';
          elseif (str_contains($titleLower, 'corporate')) $sItem['image'] = 'assets/website_builder/Templates/Texigo_agency/services/service_corporate_travel.png';
          elseif (str_contains($titleLower, 'parcel')) $sItem['image'] = 'assets/website_builder/Templates/Texigo_agency/services/service_parcel_delivery.png';
          elseif (str_contains($titleLower, 'luxury')) $sItem['image'] = 'assets/website_builder/Templates/Texigo_agency/service_luxury.png';
          elseif (str_contains($titleLower, 'wedding')) $sItem['image'] = 'assets/website_builder/Templates/Texigo_agency/service_chauffeur.png';
          else $sItem['image'] = 'assets/website_builder/Templates/Texigo_agency/services/service_city_rides.png';
      }
  }
  unset($sItem);
  $servicesCount = count($services);
@endphp

<section id="services" style="background:#ffffff; padding:36px 0;">
  <div class="tx-container">

    {{-- Section header --}}
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
      <div>
        <span class="tx-pill-badge">{{ !empty($agency->services_badge) ? $agency->services_badge : 'OUR SERVICES' }}</span>
        <h2 class="tx-heading mb-2" style="font-size:clamp(26px,3.2vw,38px);">{{ !empty($agency->services_title) ? $agency->services_title : 'Ride for Every Occasion' }}</h2>
        <p style="color:var(--tx-text-muted);font-size:14.5px;margin:0;">{{ !empty($agency->services_subtitle) ? $agency->services_subtitle : 'From daily commutes to special trips, we have the right ride for you.' }}</p>
      </div>
      <div class="d-flex align-items-center gap-2">
        <a href="{{ $contactUrl }}" class="tx-btn tx-btn-outline-dark px-4 py-2" style="font-size:13.5px;font-weight:700;border-width:1.5px;">
          View All Services <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
        @if($servicesCount > 4)
          <button id="srvPrevBtn" class="tx-slider-btn d-none d-lg-inline-flex"><i class="fa-solid fa-chevron-left"></i></button>
          <button id="srvNextBtn" class="tx-slider-btn d-none d-lg-inline-flex"><i class="fa-solid fa-chevron-right"></i></button>
        @endif
      </div>
    </div>

    @if($servicesCount > 4)
      <div class="tx-srv-slider-wrap">
        <div class="tx-srv-track d-flex gap-3 overflow-auto py-2" id="srvSliderTrack" style=" scrollbar-width: none; -ms-overflow-style: none;">
          @foreach($services as $srv)
          <div class="tx-srv-card-wrap flex-shrink-0" style="flex: 0 0 calc(25% - 18px); max-width: 310px;">
            <div class="tx-srv-card" style="transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);" onmouseover="this.style.transform='translateY(-6px) scale(1.02)';" onmouseout="this.style.transform='none';">
              <div class="tx-srv-img" style="overflow: hidden;">
                <img src="{{ str_starts_with($srv['image'] ?? '', 'http') ? $srv['image'] : asset(ltrim($srv['image'] ?? '', '/')) }}"
                     alt="{{ $srv['title'] ?? '' }}" loading="lazy" style="transition: transform 0.4s ease;" onmouseover="this.style.transform='scale(1.06)';" onmouseout="this.style.transform='none';"
                     onerror="this.onerror=null;this.src='{{ asset('assets/website_builder/Templates/Texigo_agency/services/service_city_rides.png') }}';">
              </div>
              <div class="tx-srv-info">
                @php
                  $sIcon = !empty($srv['icon']) ? $srv['icon'] : 'fa-taxi';
                  if (!str_contains($sIcon, 'fa-') && !str_contains($sIcon, 'bi-')) {
                      $sIcon = 'fa-solid fa-' . $sIcon;
                  } elseif (!str_contains($sIcon, 'fa-solid') && !str_contains($sIcon, 'fa-regular') && !str_contains($sIcon, 'fa-brands') && !str_contains($sIcon, 'bi')) {
                      $sIcon = 'fa-solid ' . $sIcon;
                  }
                @endphp
                <div class="d-flex align-items-start gap-2 flex-grow-1">
                  <div class="tx-srv-icon">
                    <i class="{{ $sIcon }}"></i>
                  </div>
                  <div>
                    <h3 class="tx-srv-title">{{ $srv['title'] ?? '' }}</h3>
                    <p class="tx-srv-desc">{{ $srv['desc'] ?? ($srv['description'] ?? '') }}</p>
                  </div>
                </div>
                <a href="{{ $contactUrl }}" class="tx-srv-arrow-btn" aria-label="View service">
                  <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    @else
      <div class="row g-4">
        @foreach($services as $srv)
        <div class="col-12 col-md-6 col-lg-3">
          <div class="tx-srv-card h-100" style="transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);" onmouseover="this.style.transform='translateY(-6px) scale(1.02)';" onmouseout="this.style.transform='none';">
            <div class="tx-srv-img" style="overflow: hidden;">
              <img src="{{ str_starts_with($srv['image'] ?? '', 'http') ? $srv['image'] : asset(ltrim($srv['image'] ?? '', '/')) }}"
                   alt="{{ $srv['title'] ?? '' }}" loading="lazy" style="transition: transform 0.4s ease;" onmouseover="this.style.transform='scale(1.06)';" onmouseout="this.style.transform='none';"
                   onerror="this.onerror=null;this.src='{{ asset('assets/website_builder/Templates/Texigo_agency/services/service_city_rides.png') }}';">
            </div>
            <div class="tx-srv-info">
              @php
                $sIcon = !empty($srv['icon']) ? $srv['icon'] : 'fa-taxi';
                if (!str_contains($sIcon, 'fa-') && !str_contains($sIcon, 'bi-')) {
                    $sIcon = 'fa-solid fa-' . $sIcon;
                } elseif (!str_contains($sIcon, 'fa-solid') && !str_contains($sIcon, 'fa-regular') && !str_contains($sIcon, 'fa-brands') && !str_contains($sIcon, 'bi')) {
                    $sIcon = 'fa-solid ' . $sIcon;
                }
              @endphp
              <div class="d-flex align-items-start gap-2 flex-grow-1">
                <div class="tx-srv-icon">
                  <i class="{{ $sIcon }}"></i>
                </div>
                <div>
                  <h3 class="tx-srv-title">{{ $srv['title'] ?? '' }}</h3>
                  <p class="tx-srv-desc">{{ $srv['desc'] ?? ($srv['description'] ?? '') }}</p>
                </div>
              </div>
              <a href="{{ $contactUrl }}" class="tx-srv-arrow-btn" aria-label="View service">
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    @endif

  </div>
</section>

{{-- =====================================================================
     FLEET SECTION
     ===================================================================== --}}
<section id="fleet" style="background:#F8F9FA; padding:36px 0;">
  <div class="tx-container">

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
      <div>
        <span class="tx-pill-badge">{{ !empty($agency->portfolio_badge) ? $agency->portfolio_badge : 'OUR FLEET' }}</span>
        <h2 class="tx-heading mb-2" style="font-size:clamp(26px,3.2vw,38px);">{{ !empty($agency->portfolio_title) ? $agency->portfolio_title : 'Choose Your Perfect Ride' }}</h2>
        <p style="color:var(--tx-text-muted);font-size:14.5px;margin:0;">{{ !empty($agency->portfolio_subtitle) ? $agency->portfolio_subtitle : 'A wide range of vehicles to suit your needs and budget.' }}</p>
      </div>
      <div class="d-none d-lg-flex align-items-center gap-2">
        <button type="button" class="tx-slider-btn" onclick="document.getElementById('fleetGridContainer').scrollBy({left: -320, behavior: 'smooth'});" aria-label="Previous vehicles"><i class="fa-solid fa-chevron-left"></i></button>
        <button type="button" class="tx-slider-btn" onclick="document.getElementById('fleetGridContainer').scrollBy({left: 320, behavior: 'smooth'});" aria-label="Next vehicles"><i class="fa-solid fa-chevron-right"></i></button>
      </div>
    </div>

    @php
      $fleet = $agency->portfolio_data ?? [
        ['title'=>'Hatchback','seats'=>'4 Seats','bags'=>'2 Bags','image'=>'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?q=80&w=800&auto=format&fit=crop'],
        ['title'=>'Sedan',    'seats'=>'4 Seats','bags'=>'3 Bags','image'=>'https://images.unsplash.com/photo-1550355291-bbee04a92027?q=80&w=800&auto=format&fit=crop'],
        ['title'=>'SUV',      'seats'=>'6 Seats','bags'=>'4 Bags','image'=>'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?q=80&w=800&auto=format&fit=crop'],
        ['title'=>'Premium',  'seats'=>'4 Seats','bags'=>'3 Bags','image'=>'https://images.unsplash.com/photo-1563720223185-11003d516935?q=80&w=800&auto=format&fit=crop'],
      ];
    @endphp

    <div class="tx-srv-track d-flex gap-3 overflow-auto py-2" id="fleetGridContainer" style="scroll-behavior: smooth; scrollbar-width: none; -ms-overflow-style: none;">
      @foreach($fleet as $fl)
      <div class="tx-srv-card-wrap flex-shrink-0" style="flex: 0 0 calc(25% - 14px); max-width: 310px;">
        <div class="tx-fleet-card h-100">
          <div class="tx-fleet-img-wrap">
            <img src="{{ str_starts_with($fl['image'] ?? '', 'http') ? $fl['image'] : asset(ltrim($fl['image'] ?? '', '/')) }}"
                 alt="{{ $fl['title'] ?? '' }}" loading="lazy">
          </div>
          <h3 class="tx-fleet-name">{{ $fl['title'] ?? '' }}</h3>
          <div class="tx-fleet-meta">
            <span><i class="fa-solid fa-user me-1"></i>{{ $fl['seats'] ?? '4 Seats' }}</span>
            <span><i class="fa-solid fa-suitcase me-1"></i>{{ $fl['bags'] ?? '2 Bags' }}</span>
          </div>
        </div>
      </div>
      @endforeach
    </div>

  </div>
</section>

{{-- =====================================================================
     TESTIMONIALS SECTION
     ===================================================================== --}}
@php
  $testimonials = $agency->testimonials_data ?? [
    ['name'=>'Emily Carter', 'role'=>'Frequent Traveler',  'comment'=>'TaxiGo made my airport transfer so easy and stress-free. Highly recommended!',         'avatar'=>'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=200&auto=format&fit=crop'],
    ['name'=>'James Walker', 'role'=>'Business Executive', 'comment'=>'Reliable, professional, and affordable. The best taxi service in the city!',            'avatar'=>'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200&auto=format&fit=crop'],
    ['name'=>'Sophia Lee',   'role'=>'Regular Customer',   'comment'=>'Great service and very friendly drivers. I always choose TaxiGo!',                      'avatar'=>'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200&auto=format&fit=crop'],
  ];
  $testimonialsCount = count($testimonials);
@endphp

<section id="testimonials" style="background:#ffffff; padding:36px 0;">
  <div class="tx-container">

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
      <div>
        <span class="tx-pill-badge">{{ $agency->testimonials_badge ?? 'TESTIMONIALS' }}</span>
        <h2 class="tx-heading mb-2" style="font-size:clamp(26px,3.2vw,38px);">{{ $agency->testimonials_title ?? 'What Our Customers Say' }}</h2>
        <p style="color:var(--tx-text-muted);font-size:14.5px;margin:0;">{{ $agency->testimonials_subtitle ?? 'Real stories from people who ride with TaxiGo every day.' }}</p>
      </div>
      @if($testimonialsCount > 4)
      <div class="d-flex align-items-center gap-2">
        <button id="tstPrevBtn" class="tx-slider-btn"><i class="fa-solid fa-chevron-left"></i></button>
        <button id="tstNextBtn" class="tx-slider-btn"><i class="fa-solid fa-chevron-right"></i></button>
      </div>
      @endif
    </div>

    @if($testimonialsCount > 0)
      <div class="d-flex gap-3 overflow-auto py-2 testimonial-scroll-track" id="tstSliderTrack" style=" scrollbar-width: none; -ms-overflow-style: none;">
        @foreach($testimonials as $t)
        <div class="tx-tst-card-wrap flex-shrink-0" style="width: calc(33.333% - 32px);">
          <div class="tx-tst-card h-100 d-flex flex-column justify-content-between">
            <div>
              <div class="tx-tst-quote"><i class="fa-solid fa-quote-left"></i></div>
              <p class="tx-tst-text">"{{ $t['comment'] ?? '' }}"</p>
              <div class="tx-tst-stars mb-3">
                @for($s = 0; $s < (int)($t['rating'] ?? 5); $s++)
                  <i class="fa-solid fa-star"></i>
                @endfor
              </div>
            </div>
            <div>
              <div class="tx-tst-author">
                @php
                $tAvatar = !empty($t['avatar']) ? (str_starts_with($t['avatar'], 'http') ? $t['avatar'] : asset(ltrim($t['avatar'], '/'))) : 'https://ui-avatars.com/api/?name=' . urlencode($t['name'] ?? 'Rider') . '&size=200&background=F5A623&color=fff';
              @endphp
              <img src="{{ $tAvatar }}"
                   alt="{{ $t['name'] ?? '' }}" 
                   onerror="this.src='https://ui-avatars.com/api/?name=' + encodeURIComponent('{{ addslashes($t['name'] ?? 'Rider') }}') + '&size=200&background=F5A623&color=fff';"
                   class="tx-tst-avatar">
                <div>
                  <div class="tx-tst-name">{{ $t['name'] ?? '' }}</div>
                  <div class="tx-tst-role">{{ $t['role'] ?? '' }}</div>
                </div>
              </div>
              <a href="{{ !empty($t['review_url']) ? $t['review_url'] : (!empty($t['link']) ? $t['link'] : '#') }}" target="_blank" class="tx-btn tx-btn-yellow btn-sm w-100 mt-3 py-1 fw-bold text-center text-decoration-none d-inline-block" style="font-size:12px;">
                  View Review <i class="fa-solid fa-external-link ms-1"></i>
                </a>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    @endif

  </div>
</section>

{{-- =====================================================================
     BLOG & NEWS SECTION
     ===================================================================== --}}
@if(!isset($agency) || (method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('blog', $customer ?? null) : true))
@php
  $blogs = $agency->blogs_data ?? [];
  if (empty($blogs) || \App\Models\WebsiteBuilder\WbAgencySetting::isDefaultBlogPlaceholderForOtherTheme('texigo', $blogs)) {
      $blogs = \App\Models\WebsiteBuilder\WbAgencySetting::createTexigoDefaultInstance($agency->customer_id ?? null)->blogs_data ?? [];
  }
  $blogsCount = count($blogs);
  $subdomainSlug = $subdomain ?? (isset($customer) && !empty($customer->subdomain) ? $customer->subdomain : null);
@endphp

<section id="blogs" style="background:#FFFFFF; padding:48px 0 36px;">
  <div class="tx-container">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
      <div>
        <span class="tx-pill-badge" style="background: #FFF8E6; color: #945B00;">LATEST INSIGHTS</span>
        <h2 class="tx-heading mb-2" style="font-size:clamp(26px,3.2vw,38px);">Taxi & Mobility News</h2>
        <p style="color:var(--tx-text-muted);font-size:14.5px;margin:0;">Stay updated with safety tips, fleet news, and city travel guides.</p>
      </div>
      <div class="d-flex align-items-center gap-2">
        @if($blogsCount > 3)
          <button id="txBlogPrevBtn" class="tx-slider-btn"><i class="fa-solid fa-chevron-left"></i></button>
          <button id="txBlogNextBtn" class="tx-slider-btn"><i class="fa-solid fa-chevron-right"></i></button>
        @endif
      </div>
    </div>

    @if($blogsCount > 0)
      <div class="d-flex gap-4 overflow-auto py-3 px-1 blog-scroll-track" id="txBlogSliderTrack" style=" scrollbar-width: none; -ms-overflow-style: none;">
        @foreach($blogs as $b)
          @php
            $blogId = $b['id'] ?? $loop->iteration;
            $blogDetailUrl = $subdomainSlug
              ? route('website-builder.subdomain.blog', ['subdomain' => $subdomainSlug, 'id' => $blogId])
              : url('/website-builder/templates/texigo/blog/' . $blogId);
          @endphp
          <div class="tx-blog-slide-card flex-shrink-0">
            <div class="card border-0 h-100 shadow-sm overflow-hidden" style="border-radius: 18px; background: #F8F9FA;">
              <div style="height: 190px; overflow: hidden;" class="position-relative">
                <img src="{{ str_starts_with($b['image'] ?? '', 'http') ? $b['image'] : asset(ltrim($b['image'] ?? '', '/')) }}" alt="{{ $b['title'] ?? '' }}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='{{ asset('assets/website_builder/Templates/Texigo_agency/services/service_city_rides.png') }}';">
                <span class="position-absolute top-0 start-0 m-3 badge bg-warning text-dark px-3 py-2 fw-bold" style="border-radius: 20px; font-size: 11px;">
                  {{ $b['category'] ?? 'Article' }}
                </span>
              </div>
              <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                <div>
                  <div class="d-flex align-items-center gap-3 text-muted small mb-2" style="font-size: 12px;">
                    <span><i class="fa-regular fa-calendar me-1 text-warning"></i> {{ $b['date'] ?? date('M d, Y') }}</span>
                    <span><i class="fa-regular fa-user me-1 text-warning"></i> {{ $b['author'] ?? 'Admin' }}</span>
                  </div>
                  <h5 class="fw-bold fs-6 text-dark mb-2" style="line-height: 1.4;">{{ $b['title'] ?? '' }}</h5>
                  <p class="text-muted small mb-3" style="font-size: 12.5px; line-height: 1.5;">{{ $b['excerpt'] ?? '' }}</p>
                </div>
                <a href="{{ $blogDetailUrl }}" class="fw-bold text-decoration-none small text-warning mt-auto">
                  Read Article <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
      </div>
    @endif
  </div>
</section>
@endif

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Universal slider setup
  function setupSlider(trackId, prevId, nextId) {
    const track = document.getElementById(trackId);
    const prev  = document.getElementById(prevId);
    const next  = document.getElementById(nextId);
    if (!track) return;

    function getStep() {
      const firstChild = track.firstElementChild;
      return firstChild ? firstChild.offsetWidth + parseInt(getComputedStyle(track).gap || 0) : 300;
    }

    if (prev) prev.addEventListener('click', () => track.scrollBy({ left: -getStep(), behavior: 'smooth' }));
    if (next) next.addEventListener('click', () => track.scrollBy({ left:  getStep(), behavior: 'smooth' }));

    // Auto-slide
    let timer = setInterval(() => {
      const maxScroll = track.scrollWidth - track.clientWidth;
      if (maxScroll > 0) {
        track.scrollLeft >= maxScroll - 5
          ? track.scrollTo({ left: 0, behavior: 'smooth' })
          : track.scrollBy({ left: getStep(), behavior: 'smooth' });
      }
    }, 4000);

    track.addEventListener('touchstart',  () => clearInterval(timer), { passive: true });
    track.addEventListener('touchend',    () => {
      timer = setInterval(() => {
        const maxScroll = track.scrollWidth - track.clientWidth;
        if (maxScroll > 0) {
          track.scrollLeft >= maxScroll - 5
            ? track.scrollTo({ left: 0, behavior: 'smooth' })
            : track.scrollBy({ left: getStep(), behavior: 'smooth' });
        }
      }, 4000);
    }, { passive: true });
  }

  setupSlider('srvSliderTrack',   'srvPrevBtn',   'srvNextBtn');
  setupSlider('fleetSliderTrack', 'fleetPrevBtn', 'fleetNextBtn');
  setupSlider('tstSliderTrack',   'tstPrevBtn',   'tstNextBtn');
  setupSlider('txBlogSliderTrack','txBlogPrevBtn','txBlogNextBtn');

  // Taxi Fare Calculator & Google Maps Auto-Distance Logic
  let routeCalcTimeout = null;

  window.onRouteLocationInput = function() {
    window.calculateFare();
    if (routeCalcTimeout) clearTimeout(routeCalcTimeout);
    routeCalcTimeout = setTimeout(() => {
      window.fetchRouteDistance();
    }, 600);
  };

  window.selectVehicle = function(el) {
    document.querySelectorAll('.tx-vehicle-select-card').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    calculateFare();
  };

  window.updateStatusBadge = function(msg, isGoogle = false) {
    const badge = document.getElementById('txCalcStatusBadge');
    if (!badge) return;
    if (!msg) {
      badge.style.display = 'none';
      return;
    }
    badge.style.display = 'inline-block';
    if (isGoogle) {
      badge.className = 'badge bg-primary text-white border me-2 small';
      badge.innerHTML = '<i class="fa-brands fa-google me-1"></i>' + msg;
    } else {
      badge.className = 'badge bg-success text-white border me-2 small';
      badge.innerHTML = '<i class="fa-solid fa-route me-1"></i>' + msg;
    }
  };

  window.TX_CALC_API_KEY = @json($calcApiKey ?? '');

  window.fetchRouteDistance = async function() {
    const pickup = (document.getElementById('txCalcPickup')?.value || '').trim();
    const drop = (document.getElementById('txCalcDrop')?.value || '').trim();
    if (!pickup || !drop || pickup.length < 3 || drop.length < 3) return;

    // 1. Use Google Routes API (New) if API key is configured
    if (window.TX_CALC_API_KEY) {
      try {
        const res = await fetch('https://routes.googleapis.com/directions/v2:computeRoutes', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-Goog-Api-Key': window.TX_CALC_API_KEY,
            'X-Goog-FieldMask': 'routes.distanceMeters'
          },
          body: JSON.stringify({
            origin: { address: pickup },
            destination: { address: drop },
            travelMode: 'DRIVE'
          })
        });
        if (res.ok) {
          const data = await res.json();
          const meters = data?.routes?.[0]?.distanceMeters;
          if (typeof meters === 'number' && meters > 0) {
            const km = Math.max(1, Math.round(meters / 100) / 10);
            const distInput = document.getElementById('txCalcDistance');
            if (distInput) {
              distInput.value = km;
              if (typeof window.calculateFare === 'function') window.calculateFare();
            }
            window.updateStatusBadge(km + ' KM (Google Route)', true);
            return;
          }
        }
      } catch (e) {
        // Fall through to OSRM fallback
      }
    }

    // 2. Free OpenStreetMap / OSRM routing fallback
    window.fetchFallbackOSRMDistance(pickup, drop);
  };

  window.fetchFallbackOSRMDistance = async function(pickup, drop) {
    try {
      const r1 = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(pickup)}`).then(res => res.json());
      const r2 = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(drop)}`).then(res => res.json());
      if (r1 && r1[0] && r2 && r2[0]) {
        const lat1 = r1[0].lat, lon1 = r1[0].lon;
        const lat2 = r2[0].lat, lon2 = r2[0].lon;
        const osrm = await fetch(`https://router.project-osrm.org/route/v1/driving/${lon1},${lat1};${lon2},${lat2}?overview=false`).then(res => res.json());
        if (osrm && osrm.routes && osrm.routes[0]) {
          const meters = osrm.routes[0].distance;
          const km = Math.max(1, Math.round(meters / 100) / 10);
          const distInput = document.getElementById('txCalcDistance');
          if (distInput) {
            distInput.value = km;
            calculateFare();
          }
          window.updateStatusBadge(km + ' KM Auto Route', false);
        }
      }
    } catch (e) {
      // Quiet fallback to manual KM calculation
    }
  };

  window.slideTexigoVehicles = function(dir) {
    const track = document.getElementById('txVehicleCardsContainer');
    if (!track) return;
    const step = Math.max(track.clientWidth * 0.75, 220);
    track.scrollBy({ left: dir * step, behavior: 'smooth' });
  };

  window.calculateFare = function() {
    const activeCard = document.querySelector('.tx-vehicle-select-card.active') || document.querySelector('.tx-vehicle-select-card');
    if (!activeCard) return;

    const rate = parseFloat(activeCard.getAttribute('data-rate') || 20);
    const base = parseFloat(activeCard.getAttribute('data-base') || 50);
    const vName = activeCard.getAttribute('data-name') || 'Sedan';

    const distInput = document.getElementById('txCalcDistance');
    let dist = parseFloat(distInput ? distInput.value : 15);
    if (isNaN(dist) || dist < 1) dist = 1;

    const distCharge = dist * rate;
    const totalFare = base + distCharge;

    const pickup = (document.getElementById('txCalcPickup')?.value || '').trim();
    const drop = (document.getElementById('txCalcDrop')?.value || '').trim();

    // Update summary UI
    const summaryDist = document.getElementById('txSummaryDistance');
    const summaryVehicle = document.getElementById('txSummaryVehicle');
    const summaryBase = document.getElementById('txSummaryBase');
    const summaryDistCharge = document.getElementById('txSummaryDistCharge');
    const summaryTotal = document.getElementById('txSummaryTotal');

    if (summaryDist) summaryDist.innerText = dist + ' KM';
    if (summaryVehicle) summaryVehicle.innerText = vName + ' (₹' + rate + '/km)';
    if (summaryBase) summaryBase.innerText = '₹' + Math.round(base);
    if (summaryDistCharge) summaryDistCharge.innerText = '₹' + Math.round(distCharge);
    if (summaryTotal) summaryTotal.innerText = '₹' + Math.round(totalFare);

    // Store latest fare quote for Book This Ride modal
    window.txLatestQuote = {
      pickup: pickup,
      drop: drop,
      distance: dist,
      vehicle: vName,
      fare: Math.round(totalFare),
      rate: rate,
      base: Math.round(base)
    };
  };

  window.openTexigoBookRideModal = function() {
    window.calculateFare();
    const q = window.txLatestQuote || {};
    document.getElementById('txModalPickupText').innerText = q.pickup || 'Not specified';
    document.getElementById('txModalDropText').innerText = q.drop || 'Not specified';
    document.getElementById('txModalVehicleText').innerText = (q.vehicle || 'Sedan') + ' (' + (q.distance || 15) + ' KM)';
    document.getElementById('txModalFareText').innerText = '₹' + (q.fare || 0);

    document.getElementById('txBookPickupInput').value = q.pickup || '';
    document.getElementById('txBookDropInput').value = q.drop || '';
    document.getElementById('txBookDistanceInput').value = q.distance || 15;
    document.getElementById('txBookVehicleInput').value = q.vehicle || 'Sedan';
    document.getElementById('txBookFareInput').value = q.fare || 0;

    const alertBox = document.getElementById('txBookRideAlert');
    if (alertBox) {
      alertBox.className = 'alert d-none mb-3 small fw-semibold';
      alertBox.innerHTML = '';
    }

    const modalEl = document.getElementById('txBookRideModal');
    if (modalEl && typeof bootstrap !== 'undefined') {
      bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
  };

  window.submitTexigoRideBooking = function(e) {
    e.preventDefault();
    const form = e.target;
    const btn = document.getElementById('txBookRideSubmitBtn');
    const alertBox = document.getElementById('txBookRideAlert');
    const origHtml = btn.innerHTML;

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Confirming Booking...';
    alertBox.className = 'alert d-none mb-3 small fw-semibold';

    fetch("{{ route('website-builder.templates.texigo.book_ride') }}", {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json'
      },
      body: new FormData(form)
    })
    .then(async res => {
      const data = await res.json().catch(() => ({}));
      if (!res.ok || !data.status) {
        throw new Error(data.message || 'Unable to submit booking. Please check your details.');
      }
      alertBox.className = 'alert alert-success mb-3 small fw-semibold';
      alertBox.innerHTML = '<i class="fa-solid fa-circle-check me-2"></i>' + data.message;
      form.reset();
    })
    .catch(err => {
      alertBox.className = 'alert alert-danger mb-3 small fw-semibold';
      alertBox.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-2"></i>' + (err.message || 'Failed to book ride.');
    })
    .finally(() => {
      btn.disabled = false;
      btn.innerHTML = origHtml;
    });
  };

  calculateFare();
  fetchRouteDistance();
});

// Google Places API (New) Autocomplete Callback
window.attachTexigoPlacesAutocomplete = function(inputEl) {
  if (!inputEl || !window.google?.maps?.places?.AutocompleteSuggestion) return;
  const parent = inputEl.parentElement;
  if (!parent) return;
  if (getComputedStyle(parent).position === 'static') {
    parent.style.position = 'relative';
  }

  let menu = parent.querySelector('.tx-places-dropdown');
  if (!menu) {
    menu = document.createElement('div');
    menu.className = 'tx-places-dropdown list-group shadow-sm';
    menu.style.cssText = 'position:absolute; top:100%; left:0; right:0; z-index:1050; max-height:220px; overflow-y:auto; display:none; margin-top:4px; border-radius:10px; background:#fff;';
    parent.appendChild(menu);
  }

  let acTimer = null;
  inputEl.addEventListener('input', function() {
    const val = (inputEl.value || '').trim();
    if (acTimer) clearTimeout(acTimer);
    if (val.length < 3) {
      menu.style.display = 'none';
      menu.innerHTML = '';
      return;
    }
    acTimer = setTimeout(async () => {
      try {
        const { suggestions } = await google.maps.places.AutocompleteSuggestion.fetchAutocompleteSuggestions({ input: val });
        menu.innerHTML = '';
        if (!suggestions || !suggestions.length) {
          menu.style.display = 'none';
          return;
        }
        suggestions.slice(0, 5).forEach((s) => {
          const pred = s.placePrediction;
          if (!pred) return;
          const label = pred.text?.toString() || '';
          if (!label) return;
          const item = document.createElement('button');
          item.type = 'button';
          item.className = 'list-group-item list-group-item-action small text-start py-2 px-3';
          item.innerHTML = '<i class="fa-solid fa-location-dot text-muted me-2"></i>' + label.replace(/</g, '&lt;').replace(/>/g, '&gt;');
          item.addEventListener('mousedown', (ev) => {
            ev.preventDefault();
            inputEl.value = label;
            menu.style.display = 'none';
            if (typeof window.fetchRouteDistance === 'function') {
              window.fetchRouteDistance();
            }
          });
          menu.appendChild(item);
        });
        menu.style.display = menu.children.length ? 'block' : 'none';
      } catch (e) {
        menu.style.display = 'none';
      }
    }, 250);
  });

  inputEl.addEventListener('blur', () => {
    setTimeout(() => { menu.style.display = 'none'; }, 180);
  });
};

window.initTexigoGooglePlaces = async function() {
  if (typeof google === 'undefined' || !google.maps) return;
  try {
    if (!google.maps.places && typeof google.maps.importLibrary === 'function') {
      await google.maps.importLibrary('places');
    }
  } catch (e) {}

  if (google.maps.places?.AutocompleteSuggestion) {
    window.attachTexigoPlacesAutocomplete(document.getElementById('txCalcPickup'));
    window.attachTexigoPlacesAutocomplete(document.getElementById('txCalcDrop'));
  }
  if (typeof window.fetchRouteDistance === 'function') {
    window.fetchRouteDistance();
  }
};
</script>

@if(!empty($calcApiKey))
  <script src="https://maps.googleapis.com/maps/api/js?key={{ $calcApiKey }}&libraries=places&loading=async&callback=initTexigoGooglePlaces" async defer></script>
@endif

<!-- Book This Ride Modal (Texigo Theme) -->
<div class="modal fade" id="txBookRideModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
      <div class="modal-header border-0 text-white" style="background: #0D0F12; padding: 20px 24px;">
        <div>
          <span class="badge bg-warning text-dark fw-bold mb-1" style="font-size: 10px;">INSTANT RIDE BOOKING</span>
          <h5 class="modal-title fw-bold mb-0">Confirm Your TaxiGo Ride</h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form id="txBookRideForm" onsubmit="submitTexigoRideBooking(event)">
        <div class="modal-body p-4">
          <input type="hidden" name="subdomain" value="{{ $subdomainParam }}">
          <input type="hidden" name="pickup" id="txBookPickupInput">
          <input type="hidden" name="drop" id="txBookDropInput">
          <input type="hidden" name="distance" id="txBookDistanceInput">
          <input type="hidden" name="vehicle" id="txBookVehicleInput">
          <input type="hidden" name="fare" id="txBookFareInput">

          <div class="p-3 rounded-3 mb-3 text-white" style="background: #161A20;">
            <div class="d-flex justify-content-between align-items-center mb-1 small">
              <span class="text-white-50">Pickup:</span>
              <span class="fw-semibold text-end" id="txModalPickupText">—</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-1 small">
              <span class="text-white-50">Drop-off:</span>
              <span class="fw-semibold text-end" id="txModalDropText">—</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-1 small">
              <span class="text-white-50">Cab &amp; Distance:</span>
              <span class="fw-semibold" id="txModalVehicleText">—</span>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top border-secondary">
              <span class="text-white-50 small">Estimated Fare</span>
              <span class="text-warning fw-bold fs-5" id="txModalFareText">₹0</span>
            </div>
          </div>

          <div id="txBookRideAlert" class="alert d-none mb-3 small fw-semibold"></div>

          <div class="row g-3">
            <div class="col-12">
              <label class="form-label small fw-bold text-dark mb-1">Full Name <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold text-dark mb-1">Email Address <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold text-dark mb-1">Phone Number <span class="text-danger">*</span></label>
              <input type="tel" name="phone" class="form-control" placeholder="+91 9876543210" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold text-dark mb-1">Pickup Date &amp; Time</label>
              <input type="datetime-local" name="pickup_time" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold text-dark mb-1">Notes (Optional)</label>
              <input type="text" name="notes" class="form-control" placeholder="Flight no. / luggage info">
            </div>
          </div>
        </div>
        <div class="modal-footer border-0 px-4 pb-4 pt-0">
          <button type="submit" id="txBookRideSubmitBtn" class="tx-btn tx-btn-yellow w-100 py-3 fw-bold border-0">
            Confirm Ride Booking <i class="fa-solid fa-paper-plane ms-1"></i>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
