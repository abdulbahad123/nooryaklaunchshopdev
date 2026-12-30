@extends('website_builder.evently_theme.layout')

@section('title', ($interior->site_title ?? 'Evently') . ' - Events Beyond Expectations')

@section('styles')
<style>
  @media (min-width: 992px) {
    .ev-cat-card-wrap, .ev-service-slide-card, .ev-testi-card-wrap {
      flex: 0 0 calc(25% - 18px) !important;
      width: calc(25% - 18px) !important;
      min-width: calc(25% - 18px) !important;
      max-width: calc(25% - 18px) !important;
    }
    .blog-slide-card {
      flex: 0 0 calc(33.333% - 32px) !important;
      width: calc(33.333% - 32px) !important;
    }
  }
  @media (max-width: 767.98px) {
    .ev-cat-card-wrap, .ev-service-slide-card, .ev-testi-card-wrap, .service-scroll-track > *, .blog-slide-card, .blog-scroll-track > *, .ev-mobile-slider > [class*="col-"], .testimonial-scroll-track > * {
      flex: 0 0 88% !important;
      width: 88% !important;
      min-width: 88% !important;
      max-width: 88% !important;
      scroll-snap-align: start !important;
    }
  }
  @media (min-width: 768px) and (max-width: 991.98px) {
    .ev-cat-card-wrap, .ev-service-slide-card, .ev-testi-card-wrap, .service-scroll-track > *, .blog-slide-card, .blog-scroll-track > *, .ev-mobile-slider > [class*="col-"], .testimonial-scroll-track > * {
      flex: 0 0 calc(50% - 12px) !important;
      width: calc(50% - 12px) !important;
      min-width: calc(50% - 12px) !important;
      max-width: calc(50% - 12px) !important;
      scroll-snap-align: start !important;
    }
  }
  @media (max-width: 991.98px) {
    .service-scroll-track, .testimonial-scroll-track, .blog-scroll-track, .ev-mobile-slider {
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
    .service-scroll-track::-webkit-scrollbar,
    .testimonial-scroll-track::-webkit-scrollbar,
    .blog-scroll-track::-webkit-scrollbar,
    .ev-mobile-slider::-webkit-scrollbar {
      display: none !important;
    }
  }

/* ===== UPCOMING EVENTS SECTION ===== */
.ev-upcoming-section { padding: 72px 0; background: #ffffff; }

.ev-event-date-card {
  background: #ffffff;
  border-radius: 18px;
  overflow: hidden;
  border: 1px solid var(--ev-border-light);
  box-shadow: var(--ev-shadow-sm);
  transition: var(--ev-transition);
  height: 100%;
}

.ev-event-date-card:hover { transform: translateY(-5px); box-shadow: var(--ev-shadow-md); }

.ev-event-img-wrap { position: relative; height: 200px; overflow: hidden; }
.ev-event-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
.ev-event-date-card:hover .ev-event-img { transform: scale(1.06); }

.ev-event-date-badge {
  position: absolute;
  top: 14px;
  left: 14px;
  background: #ffffff;
  border-radius: 12px;
  padding: 8px 12px;
  text-align: center;
  box-shadow: 0 4px 12px rgba(0,0,0,0.12);
  min-width: 52px;
}
.ev-event-date-num { font-size: 22px; font-weight: 800; color: var(--ev-primary); line-height: 1; }
.ev-event-date-month { font-size: 10px; font-weight: 700; color: var(--ev-text-muted); text-transform: uppercase; letter-spacing: 1px; }

.ev-event-body { padding: 18px 18px 16px; }
.ev-event-location { font-size: 12px; color: var(--ev-text-muted); margin-bottom: 8px; display: flex; align-items: center; gap: 4px; }
.ev-event-name { font-size: 16px; font-weight: 800; color: var(--ev-text-dark); margin-bottom: 10px; font-family: var(--ev-font-heading); line-height: 1.3; }

.ev-event-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px; }
.ev-event-tag {
  font-size: 11px; font-weight: 600;
  padding: 3px 10px; border-radius: 30px;
  background: var(--ev-badge-bg); color: var(--ev-primary);
}

.ev-event-footer {
  display: flex; align-items: center; justify-content: space-between;
  padding-top: 10px; border-top: 1px solid var(--ev-border-light);
}
.ev-event-link {
  width: 30px; height: 30px; border-radius: 50%;
  background: var(--ev-primary); color: #ffffff;
  display: inline-flex; align-items: center; justify-content: center;
  font-size: 12px; text-decoration: none; transition: var(--ev-transition);
}
.ev-event-date-card:hover .ev-event-link { background: var(--ev-primary-dark); transform: rotate(-45deg); }

/* ===== WHY EVENTLY SECTION ===== */
.ev-why-evently { padding: 72px 0; background: var(--ev-bg-light); }

.ev-why-grid-2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 60px;
  align-items: center;
}

.ev-why-features-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  margin-top: 28px;
}

.ev-why-feat-box {
  background: #ffffff;
  border-radius: 16px;
  padding: 20px;
  border: 1px solid var(--ev-border-light);
  transition: var(--ev-transition);
}
.ev-why-feat-box:hover { border-color: var(--ev-primary-light); box-shadow: var(--ev-shadow-sm); }

.ev-why-feat-icon {
  width: 44px; height: 44px;
  border-radius: 12px;
  background: var(--ev-badge-bg);
  color: var(--ev-primary);
  display: flex; align-items: center; justify-content: center;
  font-size: 20px; margin-bottom: 12px;
}

.ev-why-feat-title { font-size: 14px; font-weight: 800; color: var(--ev-text-dark); margin-bottom: 4px; }
.ev-why-feat-desc { font-size: 12px; color: var(--ev-text-muted); line-height: 1.55; margin: 0; }

.ev-why-right-img {
  position: relative;
  border-radius: var(--ev-radius-lg);
  overflow: hidden;
  height: 480px;
}

.ev-why-right-img img {
  width: 100%; height: 100%; object-fit: cover;
}

.ev-why-img-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(to top, rgba(15,11,30,0.7) 0%, rgba(15,11,30,0.1) 60%, transparent 100%);
}

.ev-why-cursive-block {
  position: absolute;
  top: 50%; left: 50%;
  transform: translate(-50%, -50%);
  text-align: center;
  z-index: 2;
}

.ev-why-cursive-text {
  font-family: var(--ev-font-cursive);
  font-size: 36px;
  color: rgba(255,255,255,0.95);
  text-shadow: 0 2px 20px rgba(0,0,0,0.5);
  line-height: 1.25;
}

.ev-play-btn-overlay {
  position: absolute;
  bottom: 28px;
  right: 28px;
  width: 56px; height: 56px;
  border-radius: 50%;
  background: rgba(255,255,255,0.15);
  backdrop-filter: blur(8px);
  border: 2px solid rgba(255,255,255,0.4);
  color: #ffffff;
  display: flex; align-items: center; justify-content: center;
  font-size: 16px; cursor: pointer;
  transition: var(--ev-transition);
  text-decoration: none;
  z-index: 3;
}
.ev-play-btn-overlay:hover { background: var(--ev-primary); border-color: var(--ev-primary); color: #ffffff; }

/* ===== TESTIMONIALS ===== */
.ev-testi-nav { display: flex; gap: 8px; }

/* ===== DARK CTA BANNER ===== */
.ev-dark-cta {
  background: linear-gradient(135deg, #0F0B1E 0%, #1A1230 50%, #2D1B6B 100%);
  padding: 64px 0;
  position: relative;
  overflow: hidden;
}

.ev-dark-cta::before {
  content: '';
  position: absolute;
  top: -100px; right: -80px;
  width: 340px; height: 340px;
  border-radius: 50%;
  background: rgba(108, 60, 225, 0.15);
}

.ev-dark-cta-grid {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 40px;
  align-items: center;
}

.ev-dark-cta-eyebrow {
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--ev-primary-light);
  margin-bottom: 10px;
}

.ev-dark-cta-title {
  font-family: var(--ev-font-heading);
  font-size: clamp(28px, 4vw, 48px);
  font-weight: 800;
  color: #ffffff;
  margin-bottom: 12px;
  line-height: 1.1;
}

.ev-dark-cta-title span { color: var(--ev-primary-light); }

.ev-dark-cta-sub {
  font-size: 15px;
  color: rgba(255,255,255,0.7);
  margin-bottom: 32px;
  max-width: 520px;
  line-height: 1.6;
}

.ev-cta-badges {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  margin-top: 28px;
}

.ev-cta-badge-item {
  display: flex;
  align-items: center;
  gap: 8px;
  color: rgba(255,255,255,0.8);
  font-size: 13px;
  font-weight: 600;
}

.ev-cta-badge-icon {
  width: 32px; height: 32px;
  border-radius: 50%;
  background: rgba(108, 60, 225, 0.3);
  border: 1px solid rgba(108, 60, 225, 0.5);
  display: flex; align-items: center; justify-content: center;
  font-size: 13px; color: var(--ev-primary-light);
  flex-shrink: 0;
}

.ev-dark-cta-right {
  font-family: var(--ev-font-cursive);
  font-size: 52px;
  color: rgba(255,255,255,0.12);
  text-align: right;
  line-height: 1.1;
  white-space: nowrap;
  position: relative;
  z-index: 1;
}

@media (max-width: 991.98px) {
  .ev-why-grid-2 { grid-template-columns: 1fr; gap: 36px; }
  .ev-dark-cta-grid { grid-template-columns: 1fr; }
  .ev-dark-cta-right { display: none; }
  .ev-why-right-img { height: 320px; }
  .ev-why-features-grid { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 575.98px) {
  .ev-why-features-grid { grid-template-columns: 1fr; }
  .ev-cta-badges { gap: 12px; }
}
</style>
@endsection

@section('content')

@php
  $evData = $interior ?? $agency ?? null;
  $subdomainParam = isset($subdomain) && $subdomain ? $subdomain : null;

  $homeUrl      = $subdomainParam ? route('website-builder.subdomain.site',      ['subdomain' => $subdomainParam]) : route('website-builder.templates.evently');
  $aboutUrl     = $subdomainParam ? route('website-builder.subdomain.about',     ['subdomain' => $subdomainParam]) : route('website-builder.templates.evently.about');
  $contactUrl   = $subdomainParam ? route('website-builder.subdomain.contact',   ['subdomain' => $subdomainParam]) : route('website-builder.templates.evently.contact');
  $portfolioUrl = $subdomainParam ? route('website-builder.subdomain.portfolio', ['subdomain' => $subdomainParam]) : route('website-builder.templates.evently.portfolio');

  $defaultHero = asset('assets/website_builder/Templates/Evently/hero_banner.png');
  $heroImg = $evData->hero_image ?? '';
  $isDefault = empty($heroImg) || str_contains($heroImg, 'unsplash.com') || str_contains($heroImg, 'agency_template') || str_contains($heroImg, 'herobanner_right') || str_contains($heroImg, 'homepage_hero') || str_contains($heroImg, 'Digital_agency') || str_contains($heroImg, 'hero_banner.png') || str_contains($heroImg, 'Construction_agency') || str_contains($heroImg, 'Texigo_agency');
  $heroRel = !$isDefault ? ltrim($heroImg, '/') : 'assets/website_builder/Templates/Evently/hero_banner.png';
  $heroSrc = !$isDefault ? (str_starts_with($heroImg, 'http') ? $heroImg : asset($heroRel)) : $defaultHero;
  $customEvMobile = $evData->social_links['_custom_fields']['hero_mobile_image'] ?? null;
  $heroMobileRel = \App\Models\WebsiteBuilder\WbAgencySetting::resolveMobileHeroImage($heroRel, $customEvMobile);
  $heroMobileSrc = str_starts_with($heroMobileRel, 'http') ? $heroMobileRel : asset(ltrim($heroMobileRel, '/'));

  $heroBadge = !empty($evData->hero_badge) ? $evData->hero_badge : 'Make Every Moment Extraordinary';
  $heroTitle = !empty($evData->hero_title) ? $evData->hero_title : "Events That Bring\nPeople Together";
  $heroSub   = !empty($evData->hero_subtitle) ? $evData->hero_subtitle : 'From intimate gatherings to grand celebrations, we create unforgettable experiences tailored to your vision.';
@endphp

<!-- ===== HERO SECTION (Full Cover Background Image End-to-End) ===== -->
<style>
  .ev-hero-full {
    background-image: var(--ev-bg-mobile) !important;
    background-repeat: no-repeat !important;
    background-position: center center !important;
    background-size: cover !important;
  }
  @media (max-width: 767px) {
    .ev-hero-full::before {
      content: '';
      position: absolute;
      inset: 0;
      z-index: 1;
      pointer-events: none;
      background: linear-gradient(90deg, rgba(18, 12, 36, 0.92) 0%, rgba(18, 12, 36, 0.76) 58%, rgba(18, 12, 36, 0.12) 100%);
    }
  }
  @media (min-width: 768px) {
    .ev-hero-full { background-image: var(--ev-bg-desktop) !important; }
  }
</style>
<section class="ev-hero-full" style="--ev-bg-desktop: url('{{ $heroSrc }}'); --ev-bg-mobile: url('{{ $heroMobileSrc }}'); min-height: 580px; position: relative;">
  <div class="ev-hero-full-overlay"></div>

  <!-- Top Right Cursive Overlay -->
  <div class="ev-hero-script-overlay d-none d-lg-block">
    Events Create Stories
  </div>

  <div class="ev-container" style="position: relative; z-index: 2; width: 100%;">
    <div class="ev-hero-grid align-items-center">

      <!-- LEFT: Content -->
      <div class="ev-hero-content-left">
        <div class="ev-hero-badge-full">
          <span class="ev-dot-full"></span>
          {{ $heroBadge }}
        </div>

        <h1 class="ev-hero-title-full">
          {!! nl2br(e($heroTitle)) !!}
        </h1>

        <p class="ev-hero-subtitle-full">
          {{ $heroSub }}
        </p>

        <div class="ev-hero-actions">
          @php
            $evHeroBtnUrl = $evData->primary_btn_url ?? $contactUrl;
            if (empty($evHeroBtnUrl) || str_contains(strtolower((string)$evHeroBtnUrl), 'contact')) {
              $evHeroBtnUrl = $contactUrl;
            }
          @endphp
          <a href="{{ $evHeroBtnUrl }}" class="ev-btn ev-btn-primary" style="padding: 14px 32px; font-size: 15px;">
            {{ $evData->primary_btn_text ?? 'Plan Your Event' }}
            <i class="fa-solid fa-arrow-right ms-1"></i>
          </a>
        </div>

        <!-- Trust Bar -->
        <div class="ev-hero-trust mt-4">
          <div class="ev-trust-avatars">
            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=100&auto=format&fit=crop" alt="Client">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=100&auto=format&fit=crop" alt="Client">
            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=100&auto=format&fit=crop" alt="Client">
            <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?q=80&w=100&auto=format&fit=crop" alt="Client">
          </div>
          <div class="ev-trust-text-full">
            Trusted by <strong>10K+</strong> Happy Clients
          </div>
        </div>
      </div>

      <!-- RIGHT: Translucent Floating Feature Cards -->
      <div class="ev-hero-cards-right d-none d-lg-flex flex-column gap-3 align-items-end">
        
        <!-- Badge 1: Top Floating Badge -->
        <div class="ev-glass-card">
          <div class="ev-glass-icon"><i class="fa-solid fa-heart"></i></div>
          <div>
            <div class="ev-glass-title">Memorable Events</div>
            <div class="ev-glass-sub">Tailored to your vision</div>
          </div>
        </div>

        <!-- Badge 2: Middle Floating Badge -->
        <div class="ev-glass-card">
          <div class="ev-glass-icon"><i class="fa-regular fa-calendar-check"></i></div>
          <div>
            <div class="ev-glass-title">Celebrations & Conferences</div>
            <div class="ev-glass-sub">Weddings, galas & trade shows</div>
          </div>
        </div>

        <!-- Badge 3: Bottom Floating Badge -->
        <div class="ev-glass-card">
          <div class="ev-glass-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
          <div class="d-flex align-items-center gap-2">
            <div>
              <div class="ev-glass-title">Turning Ideas Into Reality</div>
              <div class="ev-glass-sub">Extraordinary experiences</div>
            </div>
            <a href="{{ $contactUrl }}" class="ev-glass-arrow">
              <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>

<!-- ===== FEATURES + STATS BAR ===== -->
<section class="ev-features-bar">
  <div class="ev-container">
    <div class="row g-4 align-items-stretch">
      
      <!-- LEFT: 4 Features Box -->
      <div class="col-12 col-xl-7">
        <div class="ev-features-pill-card">
          @php
            $rawImpact = $evData->impact_features_data ?? null;
            if (is_string($rawImpact)) {
                $dec = json_decode($rawImpact, true);
                $rawImpact = is_string($dec) ? json_decode($dec, true) : $dec;
            }
            if (!is_array($rawImpact) || count($rawImpact) === 0) {
                $rawImpact = [
                    ['title' => "Creative\nPlanning",     'icon' => 'fa-wand-magic-sparkles'],
                    ['title' => "Dedicated\nSupport",     'icon' => 'fa-users-gear'],
                    ['title' => "Customizable\nPackages", 'icon' => 'fa-box-open'],
                    ['title' => "Seamless\nExecution",    'icon' => 'fa-heart'],
                ];
            }
            $impactCards = $rawImpact;
          @endphp
          <div class="row g-3 w-100">
            @foreach($impactCards as $impCard)
              @php
                $rawIcon = trim($impCard['icon'] ?? 'fa-star');
                $cardIcon = str_starts_with($rawIcon, 'fa') ? $rawIcon : ('fa-solid ' . $rawIcon);
                if (!str_contains($cardIcon, ' ')) {
                    $cardIcon = 'fa-solid ' . $cardIcon;
                }
              @endphp
              <div class="col-6 col-sm-3">
                <div class="ev-feature-item">
                  <div class="ev-feature-icon"><i class="{{ $cardIcon }}"></i></div>
                  <div class="ev-feature-title">{!! nl2br(e($impCard['title'] ?? '')) !!}</div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- RIGHT: Dark Impact Stats Box -->
      <div class="col-12 col-xl-5">
        <div class="ev-stats-dark-card">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
              <div class="ev-stats-dark-label">OUR IMPACT</div>
              <div class="ev-stats-dark-title mb-0">In Numbers</div>
            </div>
            <a href="{{ $portfolioUrl }}" class="ev-btn-outline-white">
              View More <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>

          @php
            $rawStats = $evData->stats_data ?? null;
            if (is_string($rawStats)) { $dec = json_decode($rawStats, true); $rawStats = is_string($dec) ? json_decode($dec, true) : $dec; }
            $stats = (is_array($rawStats) && count($rawStats) > 0)
              ? $rawStats
              : [
                ['number' => '500+', 'label' => 'Events Managed',    'icon' => 'fa-calendar-check'],
                ['number' => '50K+', 'label' => 'Happy Attendees',   'icon' => 'fa-users'],
                ['number' => '98%',  'label' => 'Client Satisfaction','icon' => 'fa-star'],
                ['number' => '15+',  'label' => 'Years of Experience','icon' => 'fa-trophy'],
              ];
          @endphp

          <div class="ev-stats-dark-grid">
            @foreach($stats as $st)
              <div class="ev-stat-item-dark">
                <div class="ev-stat-icon-dark"><i class="fa-solid {{ $st['icon'] ?? 'fa-star' }}"></i></div>
                <div class="ev-stat-num-dark ev-counter-num" data-target="{{ $st['number'] ?? ($st['num'] ?? '') }}">{{ $st['number'] ?? ($st['num'] ?? '') }}</div>
                <div class="ev-stat-lbl-dark">{{ $st['label'] ?? '' }}</div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ===== EVENT CATEGORIES ===== -->
@php
  $rawEvServices = $evData->services_data ?? null;
  if (is_string($rawEvServices)) { $dec = json_decode($rawEvServices, true); $rawEvServices = is_string($dec) ? json_decode($dec, true) : $dec; }
  if (empty($rawEvServices) || !is_array($rawEvServices) || count($rawEvServices) === 0) {
    $eventCategories = [
      ['title' => 'Corporate Galas & Summits', 'desc' => 'Flawless execution for high-profile business conferences and award galas.', 'image' => asset('assets/website_builder/Templates/Evently/service_gala.png'), 'icon' => 'fa-building-columns'],
      ['title' => 'Luxury Weddings', 'desc' => 'Bespoke wedding planning, floral design, lighting, and guest experiences.', 'image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=600&auto=format&fit=crop', 'icon' => 'fa-gem'],
      ['title' => 'Concerts & Live Festivals', 'desc' => 'Stage production, sound engineering, artist management, and crowd logistics.', 'image' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?q=80&w=600&auto=format&fit=crop', 'icon' => 'fa-music'],
      ['title' => 'Private Parties & VIP Lounge', 'desc' => 'Exclusive birthday bashes, anniversary galas, and VIP private dining.', 'image' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?q=80&w=600&auto=format&fit=crop', 'icon' => 'fa-champagne-glasses'],
      ['title' => 'Exhibitions & Trade Shows', 'desc' => 'Custom booth designs, interactive displays, and high-footfall event coordination.', 'image' => asset('assets/website_builder/Templates/Evently/service_exhibition.png'), 'icon' => 'fa-display'],
      ['title' => 'Catering & Gourmet Dining', 'desc' => 'Curated multi-course banquet menus, mixology bars, and gourmet dining experiences.', 'image' => asset('assets/website_builder/Templates/Evently/service_catering.png'), 'icon' => 'fa-utensils'],
      ['title' => 'Stage Lighting & SFX', 'desc' => 'State-of-the-art intelligent lighting, laser shows, pyrotechnics, and LED walls.', 'image' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?q=80&w=600&auto=format&fit=crop', 'icon' => 'fa-lightbulb'],
      ['title' => 'Destination Event Planning', 'desc' => 'Turnkey international destination weddings, beach resort galas, and travel logistics.', 'image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=600&auto=format&fit=crop', 'icon' => 'fa-plane'],
    ];
  } else {
    $eventCategories = $rawEvServices;
  }
  $categoriesCount = count($eventCategories);
@endphp

<section class="ev-categories-section" id="events">
  <div class="ev-container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-4 mb-4" style="margin-bottom: 36px !important;">
      <div style="max-width: 680px; flex: 1 1 340px;">
        <div class="ev-pill-badge mb-2"><span class="ev-dot"></span> {{ !empty($evData->services_badge) ? $evData->services_badge : 'OUR SERVICES' }}</div>
        @php
          $rawServicesTitle = !empty($evData->services_title) ? $evData->services_title : "Crafting Unforgettable\nEvent Experiences";
          // Prevent orphan '&' sitting isolated on a line by itself
          $cleanServicesTitle = preg_replace('/(\S+)\s*&\s*\n(\S+)/u', "$1 & $2", $rawServicesTitle);
          $cleanServicesTitle = str_replace([" &\n", " & \n"], " & ", $cleanServicesTitle);
        @endphp
        <h2 class="ev-section-title mb-0" style="font-family: var(--ev-font-heading); line-height: 1.25;">
          {!! nl2br(e($cleanServicesTitle)) !!}
        </h2>
      </div>
      <div class="d-flex flex-column align-items-md-end justify-content-end text-md-end gap-3" style="max-width: 480px; flex: 1 1 280px;">
        <p class="ev-section-subtitle mb-0" style="line-height: 1.6;">{{ !empty($evData->services_subtitle) ? $evData->services_subtitle : 'Whatever the occasion, we have the expertise to make it extraordinary.' }}</p>
        @if($categoriesCount > 4)
        <div class="ev-nav-arrows d-none d-lg-flex mt-1">
          <button class="ev-arrow-btn" id="catPrev" type="button" onclick="document.getElementById('catSlider').scrollBy({left: -320, behavior: 'smooth'});" aria-label="Previous"><i class="fa-solid fa-arrow-left"></i></button>
          <button class="ev-arrow-btn" id="catNext" type="button" onclick="document.getElementById('catSlider').scrollBy({left: 320, behavior: 'smooth'});" aria-label="Next"><i class="fa-solid fa-arrow-right"></i></button>
        </div>
        @endif
      </div>
    </div>

    @if($categoriesCount > 4)
      <style>
        @media (max-width: 767px) {
          #catSlider { gap: 12px !important; }
          #catSlider .ev-cat-card-wrap { flex: 0 0 calc(50% - 6px) !important; max-width: calc(50% - 6px) !important; }
          #catSlider .ev-cat-card { min-height: 240px; }
        }
      </style>
      <div class="d-flex gap-3 gap-md-4 overflow-auto py-2 service-scroll-track" id="catSlider" style=" scrollbar-width: none; -ms-overflow-style: none;">
        @foreach($eventCategories as $cat)
          @php
            $catImg = $cat['image'] ?? '';
            $catImgUrl = str_starts_with($catImg, 'http') ? $catImg : asset(ltrim($catImg, '/'));
          @endphp
          <div class="flex-shrink-0 ev-cat-card-wrap" style="flex: 0 0 calc(25% - 18px); max-width: 310px;">
            <div class="ev-cat-card h-100" style="transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);" onmouseover="this.style.transform='translateY(-6px) scale(1.02)';" onmouseout="this.style.transform='none';">
              <img src="{{ $catImgUrl }}"
                   alt="{{ $cat['title'] ?? '' }}"
                   onerror="this.src='{{ asset('assets/website_builder/Templates/Evently/event_corporate_gala.png') }}';"
                   class="ev-cat-img" style="transition: transform 0.4s ease;" onmouseover="this.style.transform='scale(1.06)';" onmouseout="this.style.transform='none';">
              <div class="ev-cat-overlay"></div>
              <div class="ev-cat-content">
                <div class="ev-cat-title">{{ $cat['title'] ?? '' }}</div>
                <div class="ev-cat-desc">{{ $cat['desc'] ?? $cat['description'] ?? '' }}</div>
                <a href="{{ $portfolioUrl }}" class="ev-cat-link">
                  <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="row g-3 g-md-4">
        @foreach($eventCategories as $cat)
          @php
            $catImg = $cat['image'] ?? '';
            $catImgUrl = str_starts_with($catImg, 'http') ? $catImg : asset(ltrim($catImg, '/'));
          @endphp
          <div class="col-6 col-md-6 col-lg-3">
            <div class="ev-cat-card h-100" style="transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);" onmouseover="this.style.transform='translateY(-6px) scale(1.02)';" onmouseout="this.style.transform='none';">
              <img src="{{ $catImgUrl }}"
                   alt="{{ $cat['title'] ?? '' }}"
                   onerror="this.src='{{ asset('assets/website_builder/Templates/Evently/event_corporate_gala.png') }}';"
                   class="ev-cat-img" style="transition: transform 0.4s ease;" onmouseover="this.style.transform='scale(1.06)';" onmouseout="this.style.transform='none';">
              <div class="ev-cat-overlay"></div>
              <div class="ev-cat-content">
                <div class="ev-cat-title">{{ $cat['title'] ?? '' }}</div>
                <div class="ev-cat-desc">{{ $cat['desc'] ?? $cat['description'] ?? '' }}</div>
                <a href="{{ $portfolioUrl }}" class="ev-cat-link">
                  <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>

<!-- ===== UPCOMING EVENTS ===== -->
<section class="ev-upcoming-section" id="upcoming-events">
  <div class="ev-container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <div class="ev-pill-badge"><span class="ev-dot"></span> {{ !empty($evData->portfolio_badge) ? $evData->portfolio_badge : 'EVENTS' }}</div>
        <h2 class="ev-section-title" style="font-family: var(--ev-font-heading);">
          {!! nl2br(e(!empty($evData->portfolio_title) ? $evData->portfolio_title : "Events You\nWould Love")) !!}
        </h2>
        <p class="ev-section-subtitle mb-0" style="max-width: 420px;">
          {{ !empty($evData->portfolio_subtitle) ? $evData->portfolio_subtitle : ($evData->upcoming_desc ?? 'Discover and be a part of our events. From business conferences to gala nights, there\'s always something exciting happening.') }}
        </p>
      </div>
      <div class="d-flex align-items-center gap-2">
        <div class="ev-nav-arrows d-none d-lg-flex">
          <button class="ev-arrow-btn" type="button" onclick="document.getElementById('evEventsSlider').scrollBy({left: -340, behavior: 'smooth'});" aria-label="Previous events"><i class="fa-solid fa-arrow-left"></i></button>
          <button class="ev-arrow-btn" type="button" onclick="document.getElementById('evEventsSlider').scrollBy({left: 340, behavior: 'smooth'});" aria-label="Next events"><i class="fa-solid fa-arrow-right"></i></button>
        </div>
        <a href="{{ $portfolioUrl }}" class="ev-btn ev-btn-primary">
          View All Events <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>

    @php
      $upcomingEvents = (!empty($evData->portfolio_data) && is_array($evData->portfolio_data) && count($evData->portfolio_data) > 0)
        ? $evData->portfolio_data
        : ($evData->events_data ?? $evData->upcoming_events_data ?? [
        [
          'title'    => 'Business Growth Summit 2024',
          'location' => 'New York, USA',
          'date_day' => '24',
          'date_month' => 'AUG',
          'categories' => 'Conference, Business',
          'image'    => asset('assets/website_builder/Templates/Evently/event_business_summit.png'),
        ],
        [
          'title'    => 'The Grand Wedding Expo',
          'location' => 'Los Angeles, USA',
          'date_day' => '15',
          'date_month' => 'SEP',
          'categories' => 'Wedding, Exhibition',
          'image'    => asset('assets/website_builder/Templates/Evently/event_grand_wedding.png'),
        ],
        [
          'title'    => 'Music Fest 2024',
          'location' => 'Chicago, USA',
          'date_day' => '10',
          'date_month' => 'OCT',
          'categories' => 'Concert, Entertainment',
          'image'    => asset('assets/website_builder/Templates/Evently/event_music_fest.png'),
        ],
        [
          'title'    => 'Annual Corporate Gala Night',
          'location' => 'Miami, USA',
          'date_day' => '22',
          'date_month' => 'NOV',
          'categories' => 'Corporate, Networking',
          'image'    => asset('assets/website_builder/Templates/Evently/event_corporate_gala.png'),
        ],
      ]);
    @endphp

    <div class="d-flex gap-4 overflow-auto py-2 service-scroll-track" id="evEventsSlider" style="scrollbar-width: none; -ms-overflow-style: none;">
      @foreach($upcomingEvents as $idx => $ev)
        <div class="ev-cat-card-wrap flex-shrink-0">
          <div class="ev-event-date-card">
            <div class="ev-event-img-wrap">
              <img src="{{ str_starts_with($ev['image'] ?? '', 'http') ? ($ev['image'] ?? '') : ($ev['image'] ?? asset('assets/website_builder/Templates/Evently/event_corporate_gala.png')) }}"
                   alt="{{ $ev['title'] ?? '' }}"
                   onerror="this.src='{{ asset('assets/website_builder/Templates/Evently/event_corporate_gala.png') }}';"
                   class="ev-event-img">
              <div class="ev-event-date-badge">
                <div class="ev-event-date-num">{{ $ev['date_num'] ?? $ev['date_day'] ?? sprintf('%02d', ($idx % 28) + 1) }}</div>
                <div class="ev-event-date-month">{{ $ev['date_mon'] ?? $ev['date_month'] ?? 'EVENT' }}</div>
              </div>
            </div>
            <div class="ev-event-body">
              <div class="ev-event-location">
                <i class="fa-solid fa-location-dot" style="color: var(--ev-primary);"></i>
                {{ $ev['location'] ?? 'Featured Event' }}
              </div>
              <div class="ev-event-name">{{ $ev['title'] ?? '' }}</div>
              <div class="ev-event-tags">
                @if(!empty($ev['category']))
                  <span class="ev-event-tag">{{ $ev['category'] }}</span>
                @elseif(!empty($ev['categories']))
                  @foreach(explode(',', $ev['categories']) as $cTag)
                    <span class="ev-event-tag">{{ trim($cTag) }}</span>
                  @endforeach
                @elseif(!empty($ev['tags']) && is_array($ev['tags']))
                  @foreach($ev['tags'] as $tag)
                    <span class="ev-event-tag">{{ $tag }}</span>
                  @endforeach
                @endif
              </div>
              <div class="ev-event-footer">
                <span class="text-muted" style="font-size: 12px; font-weight: 600;">Register Now</span>
                <a href="{{ !empty($ev['url']) ? $ev['url'] : (!empty($ev['link']) ? $ev['link'] : $contactUrl) }}" class="ev-event-link">
                  <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- ===== WHY EVENTLY / CREATING MOMENTS (Fully Dynamic from Admin) ===== -->
<section class="ev-why-redesign-section" id="why-evently">
  <div class="ev-container">
    <div class="row g-4 align-items-stretch">

      @php
        $whyBg = !empty($evData->why_image)
          ? (str_starts_with($evData->why_image, 'http') ? $evData->why_image : asset(ltrim($evData->why_image, '/')))
          : asset('assets/website_builder/Templates/Evently/why_evently.png');

        $whyEyebrow = !empty($evData->why_eyebrow) ? $evData->why_eyebrow : 'WHY CHOOSE EVENTLY';
        $whyScript  = !empty($evData->why_script_text) ? $evData->why_script_text : "Your Vision\nOur Passion";
        $whyTitle   = !empty($evData->why_title) ? $evData->why_title : "More Than Events,\nWe Create Experiences";
        $whyDesc    = !empty($evData->why_desc) ? $evData->why_desc : 'We combine creativity, expertise, and passion to deliver events that leave a lasting impression.';

        $rawWhyBullets = $evData->why_bullets_data ?? null;
        if (is_string($rawWhyBullets)) {
            $dec = json_decode($rawWhyBullets, true);
            $rawWhyBullets = is_string($dec) ? json_decode($dec, true) : $dec;
        }
        $whyBullets = (is_array($rawWhyBullets) && count($rawWhyBullets) > 0)
          ? $rawWhyBullets
          : [
              ['icon' => 'fa-solid fa-bullseye', 'text' => 'Personalized Planning'],
              ['icon' => 'fa-solid fa-lightbulb', 'text' => 'Innovative Concepts'],
              ['icon' => 'fa-solid fa-handshake', 'text' => 'Trusted Network'],
              ['icon' => 'fa-solid fa-scale-balanced', 'text' => 'Stress-Free Execution'],
            ];

        $hlBadge    = !empty($evData->event_highlight_badge) ? $evData->event_highlight_badge : 'UPCOMING EVENT HIGHLIGHT';
        $hlTitle    = !empty($evData->event_highlight_title) ? $evData->event_highlight_title : 'Global Business Summit 2024';
        $hlLocation = !empty($evData->event_highlight_location) ? $evData->event_highlight_location : 'New York, USA';
        $hlDate     = !empty($evData->event_highlight_date) ? $evData->event_highlight_date : '24 - 26 Nov 2024';
        $hlDesc     = !empty($evData->event_highlight_desc) ? $evData->event_highlight_desc : 'Join industry leaders, innovators, and thinkers for three days of inspiration, networking, and growth.';
        $hlBtnText  = !empty($evData->event_highlight_btn_text) ? $evData->event_highlight_btn_text : 'Register Now';
        $hlBtnUrl   = !empty($evData->event_highlight_btn_url) ? $evData->event_highlight_btn_url : ($contactUrl ?? '#contact');
        if (str_contains(strtolower((string)$hlBtnUrl), 'contact')) {
            $hlBtnUrl = $contactUrl;
        }
        $hlImg      = !empty($evData->event_highlight_image)
          ? (str_starts_with($evData->event_highlight_image, 'http') ? $evData->event_highlight_image : asset(ltrim($evData->event_highlight_image, '/')))
          : asset('assets/website_builder/Templates/Evently/event_speaker_stage.png');
        $hlAttendees= !empty($evData->event_highlight_attendees) ? $evData->event_highlight_attendees : '500+ Attendees Expected';
      @endphp

      <!-- LEFT: Image Card with Dark Overlay + Features Bullets -->
      <div class="col-12 col-xl-7">
        <div class="ev-why-left-card" style="background: url('{{ $whyBg }}') no-repeat center / cover;">
          <div class="ev-why-left-overlay"></div>

          <!-- Top Right Cursive Script -->
          <div class="ev-why-script-text d-none d-sm-block">
            {!! nl2br(e($whyScript)) !!}
          </div>

          <div class="ev-why-left-content">
            <div class="ev-why-eyebrow">{{ $whyEyebrow }}</div>
            <h2 class="ev-why-title-white">
              {!! nl2br(e($whyTitle)) !!}
            </h2>
            <p class="ev-why-desc-white">
              {{ $whyDesc }}
            </p>

            <div class="ev-why-bullets-grid">
              @foreach($whyBullets as $wb)
                @php
                  $bIcon = trim($wb['icon'] ?? 'fa-check');
                  if (!str_starts_with($bIcon, 'fa')) {
                      $bIcon = 'fa-solid ' . $bIcon;
                  } elseif (!str_contains($bIcon, ' ')) {
                      $bIcon = 'fa-solid ' . $bIcon;
                  }
                @endphp
                <div class="ev-why-bullet-item">
                  <div class="ev-why-bullet-icon"><i class="{{ $bIcon }}"></i></div>
                  <span>{{ $wb['text'] ?? '' }}</span>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT: Upcoming Event Highlight Card -->
      <div class="col-12 col-xl-5">
        <div class="ev-upcoming-card-right">
          <div>
            <div class="ev-pill-badge mb-2"><span class="ev-dot"></span> {{ $hlBadge }}</div>
            <h3 class="ev-heading fs-3 mb-2" style="font-family: var(--ev-font-heading);">
              {{ $hlTitle }}
            </h3>

            <div class="text-muted small fw-semibold mb-3 d-flex align-items-center gap-3">
              <span><i class="fa-solid fa-location-dot me-1" style="color: var(--ev-primary);"></i> {{ $hlLocation }}</span>
              <span>|</span>
              <span><i class="fa-regular fa-calendar me-1" style="color: var(--ev-primary);"></i> {{ $hlDate }}</span>
            </div>

            <p class="text-muted small mb-4" style="line-height: 1.6;">
              {{ $hlDesc }}
            </p>

            <a href="{{ $hlBtnUrl }}" class="ev-btn ev-btn-primary mb-3">
              {{ $hlBtnText }} <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>

          <div class="ev-event-img-stage-wrap">
            <img src="{{ $hlImg }}"
                 alt="{{ $hlTitle }}"
                 onerror="this.src='{{ asset('assets/website_builder/Templates/Evently/event_business_summit.png') }}';"
                 class="ev-event-img-stage">
            <div class="ev-event-attendees-badge">
              <i class="fa-solid fa-users"></i>
              <span>{{ $hlAttendees }}</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
@php
  $testimonials = $evData->testimonials_data ?? [
    ['name' => 'Daniel Carter',  'role' => 'CEO, TechNova',      'comment' => '"Evently made our corporate event seamless and truly memorable. Their attention to detail is unmatched!!"',     'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200'],
    ['name' => 'Sophia Williams','role' => 'Bride',               'comment' => '"Our dream wedding was beyond perfect. The team understood our vision and executed it beautifully."',              'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200'],
    ['name' => 'Michael Brown',  'role' => 'Marketing Head, GlobalCorp','comment' => '"Professional, creative, and reliable. Highly recommend Evently for any kind of event!!"',             'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=200'],
    ['name' => 'Priya Sharma',   'role' => 'Birthday Host',       'comment' => '"My birthday party was absolutely magical. Evently turned my dream celebration into a stunning reality."',      'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=200'],
    ['name' => 'James Wilson',   'role' => 'Conference Organizer','comment' => '"Everything was handled with extreme professionalism. I would 100% hire Evently again for future events."',    'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=200'],
  ];
  $testimonialsCount = count($testimonials);
@endphp

<section id="testimonials" class="ev-testimonials-section">
  <div class="ev-container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-5">
      <div>
        <div class="ev-pill-badge"><span class="ev-dot"></span> {{ $evData->testimonials_badge ?? 'Client Testimonials' }}</div>
        <h2 class="ev-section-title" style="font-family: var(--ev-font-heading);">
          {!! nl2br(e($evData->testimonials_title ?? "What Our Clients Say")) !!}
        </h2>
        <p class="ev-section-subtitle mb-0">{{ $evData->testimonials_subtitle ?? 'Real stories. Real experiences. Real smiles.' }}</p>
      </div>
      @if($testimonialsCount > 4)
      <div class="ev-testi-nav">
        <button type="button" id="testiPrev" class="ev-arrow-btn"><i class="fa-solid fa-arrow-left"></i></button>
        <button type="button" id="testiNext" class="ev-arrow-btn"><i class="fa-solid fa-arrow-right"></i></button>
      </div>
      @endif
    </div>

    @if($testimonialsCount > 0)
      <div class="d-flex gap-4 overflow-auto py-2 testimonial-scroll-track" id="evTestiSlider" style=" scrollbar-width: none; -ms-overflow-style: none;">
        @foreach($testimonials as $t)
          <div class="flex-shrink-0 ev-testi-card-wrap" style="width: calc(33.333% - 32px);">
            <div class="ev-testimonial-card h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="ev-testimonial-stars">
                  @for($s = 0; $s < (int)($t['rating'] ?? 5); $s++)
                    <i class="fa-solid fa-star"></i>
                  @endfor
                </div>
                <p class="ev-testimonial-quote">{{ $t['comment'] ?? $t['quote'] ?? '' }}</p>
              </div>
              <div>
                <div class="ev-testimonial-author">
                  @php
                    $tAvatar = !empty($t['avatar']) ? (str_starts_with($t['avatar'], 'http') ? $t['avatar'] : asset(ltrim($t['avatar'], '/'))) : 'https://ui-avatars.com/api/?name=' . urlencode($t['name'] ?? 'Guest') . '&size=200&background=6C5CE7&color=fff';
                  @endphp
                  <img src="{{ $tAvatar }}"
                       alt="{{ $t['name'] ?? '' }}" class="ev-testimonial-avatar"
                       onerror="this.src='https://ui-avatars.com/api/?name=' + encodeURIComponent('{{ addslashes($t['name'] ?? 'Guest') }}') + '&size=200&background=6C5CE7&color=fff';">
                  <div>
                    <div class="ev-testimonial-name">{{ $t['name'] ?? '' }}</div>
                    <div class="ev-testimonial-role">{{ $t['role'] ?? '' }}</div>
                  </div>
                </div>
                <a href="{{ !empty($t['review_url']) ? $t['review_url'] : (!empty($t['link']) ? $t['link'] : '#') }}" target="_blank" class="ev-btn ev-btn-primary btn-sm w-100 mt-3 py-1 fw-bold text-center text-decoration-none d-inline-block" style="font-size:12px;">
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

<!-- ===== BLOG & INSIGHTS ===== -->
@php
  $blogsRaw = ($agency ?? $interior)->blogs_data ?? [];
  if (empty($blogsRaw) || \App\Models\WebsiteBuilder\WbAgencySetting::isDefaultBlogPlaceholderForOtherTheme('evently', $blogsRaw)) {
      $blogsRaw = \App\Models\WebsiteBuilder\WbAgencySetting::createEventlyDefaultInstance(($agency ?? $interior)->customer_id ?? null)->blogs_data ?? [];
  }
  $blogsCount = count($blogsRaw);
@endphp

<section id="blog" class="ev-blog-section">
  <div class="ev-container">
    <div class="d-flex align-items-end justify-content-between mb-5 flex-wrap gap-3">
      <div>
        <div class="ev-pill-badge"><span class="ev-dot"></span> Blog & Insights</div>
        <h2 class="ev-section-title" style="font-family: var(--ev-font-heading);">Latest Event Tips & Ideas</h2>
        <p class="ev-section-subtitle mb-0">Get inspired with expert tips, trends, and creative ideas for your next event.</p>
      </div>
      @if($blogsCount > 3)
      <div class="d-none d-md-flex gap-2">
        <button type="button" class="ev-arrow-btn" onclick="scrollEvBlogTrack(-340)"><i class="fa-solid fa-chevron-left"></i></button>
        <button type="button" class="ev-arrow-btn" onclick="scrollEvBlogTrack(340)"><i class="fa-solid fa-chevron-right"></i></button>
      </div>
      @endif
    </div>

    @if($blogsCount > 0)
      <div class="d-flex gap-4 overflow-auto py-3 px-1 blog-scroll-track" id="evBlogSliderTrack" style=" scrollbar-width: none; -ms-overflow-style: none;">
        @foreach($blogsRaw as $bi => $b)
          @php
            $blogId = $b['id'] ?? ($loop->iteration);
            $blogDetailUrl = $subdomainParam 
              ? route('website-builder.subdomain.blog', ['subdomain' => $subdomainParam, 'id' => $blogId]) 
              : route('website-builder.templates.evently.blog', ['id' => $blogId]);
            $bBadge = $b['category'] ?? $b['badge'] ?? 'Event Tips';
            $bImg = str_starts_with($b['image'] ?? '', 'http') ? $b['image'] : asset($b['image'] ?? 'assets/website_builder/Templates/Evently/event_corporate_gala.png');
          @endphp
          <div class="blog-slide-card flex-shrink-0">
            <div class="ev-blog-card h-100">
              <div class="ev-blog-img-wrap">
                <a href="{{ $blogDetailUrl }}">
                  <img src="{{ $bImg }}" alt="{{ $b['title'] ?? '' }}" class="ev-blog-img"
                       onerror="this.src='{{ asset('assets/website_builder/Templates/Evently/event_corporate_gala.png') }}';">
                </a>
                <span class="ev-blog-badge">{{ $bBadge }}</span>
              </div>
              <div class="ev-blog-body">
                <div class="ev-blog-date"><i class="fa-regular fa-calendar me-1"></i> {{ $b['date'] ?? date('M d, Y') }}</div>
                <div class="ev-blog-title"><a href="{{ $blogDetailUrl }}" style="color: inherit; text-decoration: none;">{{ $b['title'] ?? 'Event Article' }}</a></div>
                <div class="ev-blog-desc d-none d-md-block">{{ $b['excerpt'] ?? $b['desc'] ?? '' }}</div>
                <a href="{{ $blogDetailUrl }}" class="ev-blog-link">Read Article <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Category slider arrows
  var catSlider = document.getElementById('catSlider');
  if (catSlider) {
    document.getElementById('catPrev')?.addEventListener('click', function() {
      var card = catSlider.querySelector('.ev-cat-card-wrap');
      var step = card ? (card.offsetWidth + 24) : (catSlider.clientWidth / 3 + 16);
      catSlider.scrollBy({ left: -step, behavior: 'smooth' });
    });
    document.getElementById('catNext')?.addEventListener('click', function() {
      var card = catSlider.querySelector('.ev-cat-card-wrap');
      var step = card ? (card.offsetWidth + 24) : (catSlider.clientWidth / 3 + 16);
      if (catSlider.scrollLeft + catSlider.clientWidth >= catSlider.scrollWidth - 10) {
        catSlider.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        catSlider.scrollBy({ left: step, behavior: 'smooth' });
      }
    });

    var isPaused = false;
    catSlider.addEventListener('mouseenter', function() { isPaused = true; });
    catSlider.addEventListener('mouseleave', function() { isPaused = false; });
    catSlider.addEventListener('touchstart', function() { isPaused = true; }, {passive: true});
    catSlider.addEventListener('touchend', function() { isPaused = false; }, {passive: true});

    setInterval(function() {
      if (!isPaused) {
        var card = catSlider.querySelector('.ev-cat-card-wrap');
        var step = card ? (card.offsetWidth + 24) : (catSlider.clientWidth / 3 + 16);
        if (catSlider.scrollLeft + catSlider.clientWidth >= catSlider.scrollWidth - 10) {
          catSlider.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
          catSlider.scrollBy({ left: step, behavior: 'smooth' });
        }
      }
    }, 3500);
  }

  // Testimonial slider arrows & auto-slide
  var testiSlider = document.getElementById('evTestiSlider');
  if (testiSlider) {
    document.getElementById('testiPrev')?.addEventListener('click', function() {
      var card = testiSlider.querySelector('.ev-testi-card-wrap');
      var step = card ? (card.offsetWidth + 24) : (testiSlider.clientWidth / 3 + 16);
      testiSlider.scrollBy({ left: -step, behavior: 'smooth' });
    });
    document.getElementById('testiNext')?.addEventListener('click', function() {
      var card = testiSlider.querySelector('.ev-testi-card-wrap');
      var step = card ? (card.offsetWidth + 24) : (testiSlider.clientWidth / 3 + 16);
      if (testiSlider.scrollLeft + testiSlider.clientWidth >= testiSlider.scrollWidth - 10) {
        testiSlider.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        testiSlider.scrollBy({ left: step, behavior: 'smooth' });
      }
    });

    var isTPaused = false;
    testiSlider.addEventListener('mouseenter', function() { isTPaused = true; });
    testiSlider.addEventListener('mouseleave', function() { isTPaused = false; });
    testiSlider.addEventListener('touchstart', function() { isTPaused = true; }, {passive: true});
    testiSlider.addEventListener('touchend', function() { isTPaused = false; }, {passive: true});

    setInterval(function() {
      if (!isTPaused) {
        var card = testiSlider.querySelector('.ev-testi-card-wrap');
        var step = card ? (card.offsetWidth + 24) : (testiSlider.clientWidth / 3 + 16);
        if (testiSlider.scrollLeft + testiSlider.clientWidth >= testiSlider.scrollWidth - 10) {
          testiSlider.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
          testiSlider.scrollBy({ left: step, behavior: 'smooth' });
        }
      }
    }, 3500);
    
    var evBlogTrack = document.getElementById('evBlogSliderTrack');
    if (evBlogTrack) {
      var isBPaused = false;
      evBlogTrack.addEventListener('mouseenter', function() { isBPaused = true; });
      evBlogTrack.addEventListener('mouseleave', function() { isBPaused = false; });
      evBlogTrack.addEventListener('touchstart', function() { isBPaused = true; }, {passive: true});
      evBlogTrack.addEventListener('touchend', function() { isBPaused = false; }, {passive: true});

      setInterval(function() {
        if (!isBPaused) {
          var firstCard = evBlogTrack.querySelector('.blog-slide-card');
          var step = firstCard ? (firstCard.offsetWidth + 24) : 340;
          if (evBlogTrack.scrollLeft + evBlogTrack.clientWidth >= evBlogTrack.scrollWidth - 10) {
            evBlogTrack.scrollTo({ left: 0, behavior: 'smooth' });
          } else {
            evBlogTrack.scrollBy({ left: step, behavior: 'smooth' });
          }
        }
      }, 3500);
    }
  }
});

function scrollEvBlogTrack(amount) {
  var track = document.getElementById('evBlogSliderTrack');
  if (track) {
    var step = (window.innerWidth <= 991) ? track.clientWidth : (track.querySelector('.blog-slide-card') ? track.querySelector('.blog-slide-card').offsetWidth + 24 : 340);
    if (amount < 0) {
      track.scrollBy({ left: -step, behavior: 'smooth' });
    } else {
      var max = track.scrollWidth - track.clientWidth;
      if (track.scrollLeft >= max - 10) {
        track.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        track.scrollBy({ left: step, behavior: 'smooth' });
      }
    }
  }
}
</script>
@endsection
