@extends('website_builder.texigo_theme.layout')

@section('no_cta')@endsection

@section('title', 'Contact Us - ' . ($agency->site_title ?? 'TaxiGo Mobility'))

@section('content')

@php
  $agency = $agency ?? $interior ?? null;
  $isContactFormAllowed = isset($agency) && method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('contact_form', $customer ?? null) : true;
  $isMapAllowed         = isset($agency) && method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('map_section', $customer ?? null) : true;

  $subdomainParam = isset($subdomain) && $subdomain ? $subdomain : null;
  $homeUrl = $subdomainParam ? route('website-builder.subdomain.site', ['subdomain' => $subdomainParam]) : route('website-builder.templates.texigo');
  $aboutUrl = $subdomainParam ? route('website-builder.subdomain.about', ['subdomain' => $subdomainParam]) : route('website-builder.templates.texigo.about');
  $contactUrl = $subdomainParam ? route('website-builder.subdomain.contact', ['subdomain' => $subdomainParam]) : route('website-builder.templates.texigo.contact');
@endphp
<style>
  /* ===== CONTACT HERO SECTION ===== */
  .tx-contact-hero-section {
    background: linear-gradient(180deg, var(--tx-bg-light) 0%, #FFFFFF 100%);
    padding: 36px 0 28px;
    position: relative;
    overflow: hidden;
  }
  .tx-contact-badge-pill {
    background: var(--tx-badge-bg);
    color: var(--tx-secondary);
    font-weight: 700;
    font-size: 13px;
    padding: 6px 16px;
    border-radius: 30px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 20px;
    border: 1px solid rgba(255, 184, 0, 0.4);
  }
  .tx-contact-badge-pill .dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--tx-primary);
    display: inline-block;
  }
  .tx-contact-hero-title {
    font-size: clamp(34px, 4.8vw, 52px);
    font-weight: 800;
    line-height: 1.15;
    color: var(--tx-text-dark);
    margin-bottom: 18px;
    letter-spacing: -0.8px;
  }
  .tx-contact-hero-title .text-yellow {
    color: var(--tx-primary) !important;
    position: relative;
    display: inline-block;
  }
  .tx-contact-hero-desc {
    font-size: 16px;
    color: var(--tx-text-muted);
    line-height: 1.65;
    margin-bottom: 32px;
    max-width: 480px;
  }

  /* Bullet Item */
  .tx-contact-bullet-item {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 24px;
  }
  .tx-contact-bullet-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: #FFF8E6;
    color: var(--tx-secondary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
  }
  .tx-contact-bullet-title {
    font-size: 16px;
    font-weight: 800;
    color: var(--tx-text-dark);
    margin-bottom: 2px;
  }
  .tx-contact-bullet-sub {
    font-size: 13.5px;
    color: var(--tx-text-muted);
    line-height: 1.5;
  }

  /* ===== CONTACT FORM CARD ===== */
  .tx-contact-form-card {
    background: #ffffff;
    border-radius: 24px;
    padding: 44px 48px;
    border: 1px solid var(--tx-border);
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
    position: relative;
    overflow: hidden;
  }
  .tx-form-card-title {
    font-size: 24px;
    font-weight: 800;
    color: var(--tx-text-dark);
    margin-bottom: 4px;
  }
  .tx-form-card-sub {
    font-size: 14px;
    color: var(--tx-text-muted);
    margin-bottom: 28px;
  }
  .tx-input-wrap {
    position: relative;
    margin-bottom: 18px;
  }
  .tx-input-wrap i {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--tx-text-muted);
    font-size: 14px;
    pointer-events: none;
  }
  .tx-input-wrap textarea + i,
  .tx-input-wrap-textarea i {
    top: 20px;
    transform: none;
  }
  .tx-custom-form-input {
    width: 100%;
    background: var(--tx-bg-light);
    border: 1.5px solid var(--tx-border);
    border-radius: 12px;
    padding: 12px 18px 12px 46px;
    font-size: 14px;
    color: var(--tx-text-dark);
    transition: all 0.25s ease;
    outline: none;
  }
  .tx-custom-form-input:focus {
    background: #ffffff;
    border-color: var(--tx-primary);
    box-shadow: 0 0 0 4px rgba(255, 184, 0, 0.2);
  }
  .tx-btn-submit {
    width: 100%;
    background: var(--tx-primary);
    color: var(--tx-secondary);
    font-weight: 800;
    font-size: 16px;
    padding: 14px 28px;
    border-radius: 12px;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.25s ease;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(255, 184, 0, 0.3);
  }
  .tx-btn-submit:hover {
    background: var(--tx-primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(255, 184, 0, 0.4);
  }

  /* Decorative yellow dot decor */
  .tx-yellow-dot-decor {
    position: absolute;
    bottom: 30px;
    right: -15px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--tx-primary);
  }

  /* ===== 4 LOCATION CARDS ROW ===== */
  .tx-info-cards-section {
    padding: 40px 0;
    background: #ffffff;
  }
  .tx-info-card-item {
    background: var(--tx-bg-light);
    border-radius: 18px;
    padding: 24px 22px;
    border: 1px solid var(--tx-border-light);
    height: 100%;
    display: flex;
    align-items: flex-start;
    gap: 16px;
    transition: all 0.25s ease;
  }
  .tx-info-card-item:hover {
    background: #ffffff;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
    transform: translateY(-3px);
  }
  .tx-info-card-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: #FFF8E6;
    color: var(--tx-secondary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
  }
  .tx-info-card-title {
    font-size: 16px;
    font-weight: 800;
    color: var(--tx-text-dark);
    margin-bottom: 4px;
  }
  .tx-info-card-desc {
    font-size: 13px;
    color: var(--tx-text-muted);
    line-height: 1.55;
    margin-bottom: 0;
  }

  /* ===== MAP SECTION WITH CENTER FLOATING CARD ===== */
  .tx-map-section {
    padding: 20px 0 50px;
    background: #ffffff;
  }
  .tx-map-container-relative {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    height: 420px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
  }

  /* ===== FAQS SECTION ===== */
  .tx-faqs-section {
    padding: 24px 0 40px;
    background: #ffffff;
  }
  .tx-faqs-badge {
    color: #945B00;
    font-weight: 800;
    font-size: 12px;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
    text-transform: uppercase;
  }
  .tx-faqs-title {
    font-size: 32px;
    font-weight: 800;
    color: var(--tx-text-dark);
    margin-bottom: 28px;
    letter-spacing: -0.5px;
  }
  .tx-custom-faq-item {
    border: 1.5px solid var(--tx-border-light);
    border-radius: 16px !important;
    margin-bottom: 14px;
    overflow: hidden;
    background: #ffffff;
    transition: all 0.25s ease;
  }
  .tx-custom-faq-button {
    background: #ffffff;
    color: var(--tx-text-dark);
    font-weight: 700;
    font-size: 15px;
    padding: 18px 24px;
    border: none;
    width: 100%;
    text-align: left;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: none !important;
  }
  .tx-custom-faq-button::after { display: none !important; }
  .tx-custom-faq-button.collapsed .faq-icon-plus { display: inline-block !important; }
  .tx-custom-faq-button.collapsed .faq-icon-minus { display: none !important; }
  .tx-custom-faq-button:not(.collapsed) .faq-icon-plus { display: none !important; }
  .tx-custom-faq-button:not(.collapsed) .faq-icon-minus { display: inline-block !important; }
  .tx-custom-faq-button:not(.collapsed) {
    color: var(--tx-secondary) !important;
    background: var(--tx-bg-light) !important;
  }
  .tx-custom-faq-button:not(.collapsed) .tx-faq-icon-toggle {
    background: var(--tx-primary) !important;
    color: var(--tx-secondary) !important;
  }

  /* Consultant Card Right */
  .tx-consultant-card {
    background: var(--tx-secondary);
    color: #ffffff;
    border-radius: 24px;
    padding: 44px 36px;
    height: 100%;
    min-height: 360px;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .tx-consultant-title {
    font-size: clamp(26px, 3.2vw, 36px);
    font-weight: 800;
    color: #ffffff;
    line-height: 1.2;
    margin-bottom: 12px;
    letter-spacing: -0.5px;
  }
  .tx-consultant-title .text-yellow {
    color: var(--tx-primary) !important;
  }
  .tx-consultant-desc {
    font-size: 14px;
    color: rgba(255, 255, 255, 0.7);
    line-height: 1.65;
    margin-bottom: 28px;
    max-width: 320px;
  }

  @media (max-width: 991px) {
    .tx-contact-form-card { padding: 32px 24px; }
    .tx-consultant-card { margin-top: 24px; }
  }
</style>

<!-- ===== CONTACT HERO & FORM SECTION ===== -->
<section class="tx-contact-hero-section">
  <div class="tx-container">
    <div class="row g-5 align-items-center">

      <!-- LEFT: Info Column -->
      <div class="col-lg-5">
        <div class="tx-contact-badge-pill">
          <span class="dot"></span> {{ $agency->contact_badge ?? 'Contact Us' }}
        </div>
        <h1 class="tx-contact-hero-title">
          {!! nl2br(e($agency->contact_title ?? "Let’s Book Your\nNext Ride Together!")) !!}
        </h1>
        <p class="tx-contact-hero-desc">
          {{ $agency->contact_subtitle ?? "Have questions about our taxi services, airport transfers, or corporate mobility? We're available 24/7 to help you." }}
        </p>

        <!-- Bullet List -->
        <div>
          @php
            $bullets = !empty($agency->contact_bullets_data) && is_array($agency->contact_bullets_data) ? $agency->contact_bullets_data : [
              ['title' => $agency->contact_bullet_1_title ?? 'Quick Response', 'text' => $agency->contact_bullet_1_text ?? 'We reply to all ride inquiries within minutes.'],
              ['title' => $agency->contact_bullet_2_title ?? '24/7 Dispatch Support', 'text' => $agency->contact_bullet_2_text ?? 'Our customer mobility support team is here to assist you 24 hours a day.'],
              ['title' => $agency->contact_bullet_3_title ?? 'Transparent Pricing', 'text' => $agency->contact_bullet_3_text ?? 'Instant booking with guaranteed upfront rates and zero hidden fees.'],
            ];
            $bulletIcons = ['fa-solid fa-clock', 'fa-solid fa-headset', 'fa-solid fa-taxi', 'fa-solid fa-shield-halved', 'fa-solid fa-route'];
          @endphp
          @foreach($bullets as $bi => $bullet)
            @php
              $bIcon = is_array($bullet) ? (!empty($bullet['icon']) ? $bullet['icon'] : ($bulletIcons[$bi % count($bulletIcons)])) : ($bulletIcons[$bi % count($bulletIcons)]);
              if (!str_contains($bIcon, 'fa-') && !str_contains($bIcon, 'bi-')) {
                  $bIcon = 'fa-solid fa-' . $bIcon;
              } elseif (!str_contains($bIcon, 'fa-solid') && !str_contains($bIcon, 'fa-regular') && !str_contains($bIcon, 'fa-brands') && !str_contains($bIcon, 'bi')) {
                  $bIcon = 'fa-solid ' . $bIcon;
              }
            @endphp
            <div class="tx-contact-bullet-item">
              <div class="tx-contact-bullet-icon">
                <i class="{{ $bIcon }}"></i>
              </div>
              <div>
                <div class="tx-contact-bullet-title">{{ is_array($bullet) ? ($bullet['title'] ?? '') : ($bullet->title ?? '') }}</div>
                <div class="tx-contact-bullet-sub">{{ is_array($bullet) ? ($bullet['text'] ?? ($bullet['desc'] ?? '')) : ($bullet->text ?? ($bullet->desc ?? '')) }}</div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- RIGHT: Form Card -->
      <div class="col-lg-7">
        <div class="tx-contact-form-card">
          <div class="tx-yellow-dot-decor d-none d-sm-block"></div>

          <div class="tx-form-card-title">{{ $agency->contact_form_title ?? 'Send Us a Message' }}</div>
          <div class="tx-form-card-sub">{{ $agency->contact_form_subtitle ?? 'Fill out the form below and our TaxiGo team will assist you immediately.' }}</div>

          @if(!$isContactFormAllowed)
            <div class="alert alert-warning border border-warning rounded-3 small fw-bold mb-4" role="alert">
              <i class="fa-solid fa-lock text-warning fs-6 me-2"></i>
              <span>Contact form messaging is disabled for this subscription package plan.</span>
            </div>
          @endif

          @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 small fw-bold mb-4" role="alert">
              <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif

          @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 small fw-bold mb-4" role="alert">
              <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif

          @php
            try {
              $submitUrl = route('website-builder.templates.texigo.contact.submit');
            } catch (\Throwable $e) {
              $submitUrl = route('website-builder.templates.digital_agency.contact.submit');
            }
            $prefillPickup = request('pickup');
            $prefillDrop = request('drop');
            $prefillDist = request('distance');
            $prefillVehicle = request('vehicle');
            $prefillFare = request('fare');
            $hasRidePrefill = !empty($prefillPickup) || !empty($prefillDrop) || !empty($prefillVehicle);
            $prefillSubject = $hasRidePrefill
                ? trim('Ride Booking: ' . ($prefillVehicle ?: 'Cab') . (!empty($prefillFare) ? ' (₹' . $prefillFare . ')' : ''))
                : old('subject');
            $prefillMessage = $hasRidePrefill
                ? "Pickup: " . ($prefillPickup ?: 'N/A') . "\nDrop-off: " . ($prefillDrop ?: 'N/A') . "\nDistance: " . ($prefillDist ?: 'N/A') . " KM\nVehicle: " . ($prefillVehicle ?: 'N/A') . "\nEstimated Fare: ₹" . ($prefillFare ?: 'N/A')
                : old('message');
          @endphp

          <form action="{{ $submitUrl }}" method="POST">
            @csrf
            <input type="hidden" name="subdomain" value="{{ $subdomainParam }}">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="tx-input-wrap">
                  <i class="fa-regular fa-user"></i>
                  <input type="text" name="name" class="tx-custom-form-input" placeholder="Your Full Name" required {{ !$isContactFormAllowed ? 'disabled' : '' }}>
                </div>
              </div>
              <div class="col-md-6">
                <div class="tx-input-wrap">
                  <i class="fa-regular fa-envelope"></i>
                  <input type="email" name="email" class="tx-custom-form-input" placeholder="Your Email Address" required {{ !$isContactFormAllowed ? 'disabled' : '' }}>
                </div>
              </div>

              <div class="col-md-6">
                <div class="tx-input-wrap">
                  <i class="fa-solid fa-phone"></i>
                  <input type="tel" name="phone" class="tx-custom-form-input" placeholder="Phone Number" {{ !$isContactFormAllowed ? 'disabled' : '' }}>
                </div>
              </div>

              <div class="col-md-6">
                <div class="tx-input-wrap">
                  <i class="fa-solid fa-taxi"></i>
                  <input type="text" name="subject" class="tx-custom-form-input" value="{{ $prefillSubject }}" placeholder="Ride / Service Required" {{ !$isContactFormAllowed ? 'disabled' : '' }}>
                </div>
              </div>

              <div class="col-12">
                <div class="tx-input-wrap tx-input-wrap-textarea">
                  <i class="fa-regular fa-comment-dots"></i>
                  <textarea name="message" rows="4" class="tx-custom-form-input" placeholder="Tell us pickup location, destination, and timing..." required {{ !$isContactFormAllowed ? 'disabled' : '' }}>{{ $prefillMessage }}</textarea>
                </div>
              </div>

              <!-- reCAPTCHA Security Verification -->
              <div class="col-12">
                @php
                  $adminSettings = \App\Models\WebsiteBuilder\WbLandingSetting::getSettings();
                  if (!empty($agency->recaptcha_site_key)) {
                      $recaptchaSiteKey = trim($agency->recaptcha_site_key);
                      $enableRecaptcha = true;
                  } else {
                      $recaptchaSiteKey = trim($adminSettings->recaptcha_site_key ?? '');
                      $enableRecaptcha = (($adminSettings->enable_recaptcha ?? '1') == '1');
                  }
                @endphp

                @if($enableRecaptcha && !empty($recaptchaSiteKey))
                  <div class="p-2">
                    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                    <div class="g-recaptcha" data-sitekey="{{ $recaptchaSiteKey }}"></div>
                  </div>
                @else
                  <div class="p-3 bg-light rounded-3 border d-flex flex-column gap-1">
                    <label class="form-label small fw-bold text-muted mb-1 d-flex align-items-center gap-1.5">
                      <i class="fa-solid fa-shield-halved text-warning"></i> Security Verification (reCAPTCHA)
                    </label>
                    <div class="tx-input-wrap mb-0">
                      <i class="fa-solid fa-lock"></i>
                      <input type="text" class="tx-custom-form-input" name="captcha" placeholder="Security Code Answer: Enter 5 + 3 = ?" required {{ !$isContactFormAllowed ? 'disabled' : '' }}>
                    </div>
                  </div>
                @endif
              </div>

              <div class="col-12">
                <button type="submit" class="tx-btn tx-btn-yellow w-100 py-3 fs-6" {{ !$isContactFormAllowed ? 'disabled style=opacity:0.65;cursor:not-allowed;' : '' }}>
                  @if($isContactFormAllowed)
                    Send Booking Inquiry <i class="fa-solid fa-paper-plane ms-2"></i>
                  @else
                    <i class="fa-solid fa-lock me-1"></i> Contact Form Disabled (Subscription Plan)
                  @endif
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ===== 4 LOCATION CARDS ROW ===== -->
<section class="tx-info-cards-section">
  <div class="tx-container">
    <div class="row g-4">
      <div class="col-lg-3 col-md-6">
        <div class="tx-info-card-item">
          <div class="tx-info-card-icon"><i class="fa-solid fa-location-dot"></i></div>
          <div>
            <div class="tx-info-card-title">Our Location</div>
            <div class="tx-info-card-desc">
              {{ $agency->address ?? '123 Mobility Way, City Center, NY 10001' }}
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="tx-info-card-item">
          <div class="tx-info-card-icon"><i class="fa-solid fa-phone"></i></div>
          <div>
            <div class="tx-info-card-title">Call Us</div>
            <div class="tx-info-card-desc">
              {{ $agency->phone ?? '+1 (234) 567-890' }}<br>24/7 Hotline
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="tx-info-card-item">
          <div class="tx-info-card-icon"><i class="fa-regular fa-envelope"></i></div>
          <div>
            <div class="tx-info-card-title">Email Us</div>
            <div class="tx-info-card-desc">
              {{ $agency->email ?? 'hello@taxigo.com' }}
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="tx-info-card-item">
          <div class="tx-info-card-icon"><i class="fa-regular fa-clock"></i></div>
          <div>
            <div class="tx-info-card-title">Working Hours</div>
            <div class="tx-info-card-desc">
              {!! nl2br(e($agency->working_hours ?? "Monday – Sunday\n24 Hours Available")) !!}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== MAP SECTION ===== -->
@if($isMapAllowed)
@php
  // Demo theme condition: only for pure demo previews without customer, NOT for real customers
  $isDemoTheme = (empty($customer) || (isset($customer) && empty($customer->id))) 
      && (session('wb_demo_admin') || request()->routeIs('website-builder.templates.*') || request()->is('*templates/texigo*') || request()->is('templates/texigo*') || request()->is('*templates*'));

  if ($isDemoTheme) {
      // Demo themes across all whitelabels get the official Google Maps API key
      $mapKey = 'AIzaSyCk9MsSiFqzbjMveoIOzZ4yBcUnjDk6zOY';
  } else {
      // Real customer: use strictly their own configured key
      $mapKey = trim(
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
  $mapUrl = !empty($mapKey) 
    ? 'https://www.google.com/maps/embed/v1/place?key=' . urlencode($mapKey) . '&q=' . urlencode($agency->address ?? '123 Mobility Way, City Center, NY 10001') 
    : 'https://maps.google.com/maps?width=100%25&amp;height=420&amp;hl=en&amp;q=' . urlencode($agency->address ?? '123 Mobility Way, City Center, NY 10001') . '&amp;t=&amp;z=13&amp;ie=UTF8&amp;iwloc=B&amp;output=embed';
@endphp
<section class="tx-map-section">
  <div class="tx-container">
    <div class="tx-map-container-relative">
      <iframe width="100%" height="420" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"
              style="border: 0; filter: contrast(1.02);"
              src="{{ $mapUrl }}"
              allowfullscreen="" loading="lazy"></iframe>
    </div>
  </div>
</section>
@endif

<!-- ===== FAQS & CONSULTANT CARD SECTION ===== -->
<section class="tx-faqs-section">
  <div class="tx-container">
    <div class="row g-5">
      <!-- LEFT: Accordion FAQs -->
      <div class="col-lg-7">
        <div class="tx-faqs-badge">{{ $agency->faqs_badge ?? 'FAQS' }}</div>
        <h2 class="tx-faqs-title">{!! nl2br(e($agency->faqs_title ?? 'Frequently Asked Questions')) !!}</h2>

        @php
          $faqs = $agency->faqs_data ?? [
            ['q' => 'How quickly can a driver arrive at my location?', 'a' => 'Our automated smart dispatch assigns the nearest driver, typically arriving within 5 to 10 minutes.'],
            ['q' => 'Can I schedule an airport transfer in advance?', 'a' => 'Yes! You can pre-book airport pickups and drop-offs days or weeks in advance with guaranteed flight tracking.'],
            ['q' => 'Are there any hidden fees or surge pricing?', 'a' => 'No. TaxiGo provides transparent, fixed upfront pricing with zero hidden charges.'],
            ['q' => 'What payment options are accepted?', 'a' => 'We accept credit/debit cards, online mobile wallets, Razorpay, and cash.'],
          ];
        @endphp

        <div id="faqAccordionCustom">
          @foreach($faqs as $fi => $f)
            <div class="tx-custom-faq-item">
              <button class="tx-custom-faq-button {{ $fi == 0 ? '' : 'collapsed' }}"
                      type="button"
                      data-bs-toggle="collapse"
                      data-bs-target="#faqCollapseItem{{ $fi }}"
                      aria-expanded="{{ $fi == 0 ? 'true' : 'false' }}">
                <span>{{ $f['q'] }}</span>
                <span class="tx-faq-icon-toggle">
                  <i class="fa-solid fa-plus faq-icon-plus"></i>
                  <i class="fa-solid fa-minus faq-icon-minus"></i>
                </span>
              </button>

              <div id="faqCollapseItem{{ $fi }}"
                   class="collapse {{ $fi == 0 ? 'show' : '' }}"
                   data-bs-parent="#faqAccordionCustom">
                <div class="tx-faq-body-text">
                  {{ $f['a'] }}
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- RIGHT: Consultant Banner Card -->
      <div class="col-lg-5">
        @php
          $consultantImg = !empty($agency->contact_image) ? (str_starts_with($agency->contact_image, 'http') ? $agency->contact_image : asset($agency->contact_image)) : null;
        @endphp
        <div class="tx-consultant-card" style="{{ $consultantImg ? 'background: linear-gradient(rgba(18, 18, 18, 0.82), rgba(18, 18, 18, 0.92)), url(' . $consultantImg . ') center/cover no-repeat;' : '' }}">
          <div class="tx-consultant-title">{!! nl2br(e($agency->helpline_title ?? $agency->consultant_title ?? "Need Immediate\nAssistance?")) !!}</div>
          <div class="tx-consultant-desc">{{ $agency->helpline_desc ?? $agency->consultant_desc ?? 'Speak directly with our 24/7 taxi dispatch helpline for quick support.' }}</div>
          <a href="{{ $agency->helpline_btn_url ?? ('tel:' . ($agency->phone ?? '+1 (234) 567-890')) }}" class="tx-btn tx-btn-yellow mt-2">
            {{ $agency->helpline_btn_text ?? 'Call Dispatch Now' }} <i class="fa-solid fa-phone ms-1"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
