<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Evently - Events Beyond Expectations')</title>
  <meta name="description" content="From intimate gatherings to grand celebrations, we create unforgettable experiences tailored to your vision.">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=Inter:wght@300;400;500;600;700;800&family=Dancing+Script:wght@600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap & FontAwesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Evently Theme CSS -->
  <link rel="stylesheet" href="{{ asset('css/website_builder/evently_theme.css') }}">

  @yield('styles')
  <style id="universal-mobile-slider-fixes">
    @media (max-width: 991.98px) {
      /* Testimonial Section & Container Mobile Padding */
      #testimonials, .ev-testimonials-section, .cn-testimonials-section {
        padding-top: 48px !important;
        padding-bottom: 56px !important;
      }
      #testimonials .container,
      #testimonials .tx-container,
      #testimonials .ic-container,
      #testimonials .ev-container,
      #testimonials .cn-container,
      .ev-testimonials-section .ev-container,
      .cn-testimonials-section .cn-container {
        padding-left: 20px !important;
        padding-right: 20px !important;
        box-sizing: border-box !important;
      }

      /* Non-Testimonial Sliders (Blogs, Services, Team) */
      .agency-mobile-slider, .ev-mobile-slider, .tx-mobile-slider, .cn-services-grid-5, .cn-team-grid,
      .blog-scroll-track, #blogsScrollTrack, #txBlogSliderTrack, #icBlogTrack, #evBlogTrack, #cnBlogTrack,
      #teamSliderTrack {
        display: flex !important;
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        scroll-snap-type: x mandatory !important;
        gap: 0 !important;
        padding-left: 20px !important;
        padding-right: 0 !important;
        padding-bottom: 16px !important;
        scroll-padding-left: 20px !important;
        scrollbar-width: none !important;
        -webkit-overflow-scrolling: touch;
        margin-left: 0 !important;
        margin-right: 0 !important;
      }
      .agency-mobile-slider::-webkit-scrollbar, .ev-mobile-slider::-webkit-scrollbar, .tx-mobile-slider::-webkit-scrollbar,
      .cn-services-grid-5::-webkit-scrollbar, .cn-team-grid::-webkit-scrollbar,
      .blog-scroll-track::-webkit-scrollbar, #blogsScrollTrack::-webkit-scrollbar, #txBlogSliderTrack::-webkit-scrollbar,
      #icBlogTrack::-webkit-scrollbar, #evBlogTrack::-webkit-scrollbar, #cnBlogTrack::-webkit-scrollbar,
      #teamSliderTrack::-webkit-scrollbar {
        display: none !important;
      }
      .agency-mobile-slider > *, .ev-mobile-slider > *, .tx-mobile-slider > *, .cn-services-grid-5 > *, .cn-team-grid > *,
      .blog-scroll-track > *, #blogsScrollTrack > *, #txBlogSliderTrack > *, #icBlogTrack > *, #evBlogTrack > *, #cnBlogTrack > *,
      #teamSliderTrack > * {
        flex: 0 0 280px !important;
        min-width: 280px !important;
        max-width: 280px !important;
        width: 280px !important;
        margin-right: 20px !important;
        margin-left: 0 !important;
        scroll-snap-align: start !important;
        scroll-snap-stop: always !important;
        box-sizing: border-box !important;
      }

      /* Testimonials Slider Track: Spacious Mobile Padding & Clean Peek */
      .testimonial-scroll-track,
      #agencyTestiTrack,
      #tstSliderTrack,
      #icTestiTrack,
      #evTestiSlider,
      #cnTestiTrack,
      .cn-testimonials-grid {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        scroll-snap-type: x mandatory !important;
        gap: 20px !important;
        width: 100% !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding: 16px 2px 28px 2px !important;
        scrollbar-width: none !important;
        box-sizing: border-box !important;
      }
      .testimonial-scroll-track::-webkit-scrollbar,
      #agencyTestiTrack::-webkit-scrollbar,
      #tstSliderTrack::-webkit-scrollbar,
      #icTestiTrack::-webkit-scrollbar,
      #evTestiSlider::-webkit-scrollbar,
      #cnTestiTrack::-webkit-scrollbar,
      .cn-testimonials-grid::-webkit-scrollbar {
        display: none !important;
      }

      /* Testimonial Card Wrappers */
      .testimonial-scroll-track > *,
      #agencyTestiTrack > *,
      #tstSliderTrack > *,
      #icTestiTrack > *,
      #evTestiSlider > *,
      #cnTestiTrack > *,
      .cn-testimonials-grid > *,
      .tx-tst-card-wrap,
      .ic-testi-card-wrap,
      .ev-testi-card-wrap,
      .testi-slide-card {
        flex: 0 0 100% !important;
        min-width: 100% !important;
        max-width: 100% !important;
        width: 100% !important;
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
        margin-right: 0 !important;
        margin-left: 0 !important;
        padding: 0 !important;
        scroll-snap-align: start !important;
        scroll-snap-stop: always !important;
        box-sizing: border-box !important;
      }

      /* Testimonial Card Interior Padding */
      .tx-tst-card,
      .ev-testimonial-card,
      .cn-testimonial-ref-card,
      .cn-tst-card,
      .ic-testi-card-wrap .card,
      .testi-slide-card .card {
        padding: 32px 24px 26px !important;
        border-radius: 18px !important;
        box-sizing: border-box !important;
        height: 100% !important;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06) !important;
      }
    }
  </style>
</head>
<body class="ev-body">

@php
  $evData = $interior ?? $agency ?? null;
  $subdomainParam = isset($subdomain) && $subdomain ? $subdomain : null;

  $homeUrl      = $subdomainParam ? route('website-builder.subdomain.site',      ['subdomain' => $subdomainParam]) : route('website-builder.templates.evently');
  $aboutUrl     = $subdomainParam ? route('website-builder.subdomain.about',     ['subdomain' => $subdomainParam]) : route('website-builder.templates.evently.about');
  $servicesUrl  = $subdomainParam ? route('website-builder.subdomain.services',  ['subdomain' => $subdomainParam]) : route('website-builder.templates.evently.services');
  $contactUrl   = $subdomainParam ? route('website-builder.subdomain.contact',   ['subdomain' => $subdomainParam]) : route('website-builder.templates.evently.contact');
  $portfolioUrl = $subdomainParam ? route('website-builder.subdomain.portfolio', ['subdomain' => $subdomainParam]) : route('website-builder.templates.evently.portfolio');
  $blogUrl      = $subdomainParam ? route('website-builder.subdomain.blogs',     ['subdomain' => $subdomainParam]) : route('website-builder.templates.evently.blogs');

  $siteTitle    = $evData->site_title ?? 'Evently';
  $defaultLogo  = asset('assets/website_builder/Templates/Evently/logo.png');
  $logoSrc      = !empty($evData->site_logo)
    ? (str_starts_with($evData->site_logo, 'http') ? $evData->site_logo : asset(ltrim($evData->site_logo, '/')))
    : $defaultLogo;
@endphp

<!-- Fast Page Preloader to prevent white screen -->
<div id="wb-page-preloader" style="position:fixed;top:0;left:0;width:100vw;height:100vh;background:#0f172a;z-index:9999999;display:flex;align-items:center;justify-content:center;flex-direction:column;transition:opacity 0.35s ease, visibility 0.35s ease;">
  <div class="spinner-border text-warning" role="status" style="width: 2.8rem; height: 2.8rem;"></div>
  <p style="margin-top:14px;font-weight:700;color:#f8fafc;font-size:14px;letter-spacing:0.5px;font-family:sans-serif;">Loading {{ $siteTitle }}...</p>
</div>
<script>
  (function(){
    function hideLoader() {
      var p = document.getElementById('wb-page-preloader');
      if (p) {
        p.style.opacity = '0';
        p.style.visibility = 'hidden';
        setTimeout(function(){ if(p && p.parentNode) p.parentNode.removeChild(p); }, 380);
      }
    }
    window.addEventListener('load', hideLoader);
    setTimeout(hideLoader, 1500);
  })();
</script>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show rounded-0 mb-0 py-3 text-center border-0 fw-bold shadow-sm" style="background: var(--ev-primary); color: #fff; z-index: 9999; font-size: 14px;">
  <i class="fa-solid fa-star me-2"></i> {{ session('success') }}
  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- ===== HEADER ===== -->
<header class="ev-header">
  <div class="ev-container">
    <div class="ev-header-inner">

      <!-- Logo -->
      <a href="{{ $homeUrl }}" class="ev-logo" style="text-decoration: none;">
        <img src="{{ $logoSrc }}" alt="{{ $siteTitle }}" style="max-height: 48px; width: auto; object-fit: contain;" onerror="this.onerror=null; this.src='{{ asset('assets/website_builder/Templates/Evently/logo.png') }}';">
      </a>

      <!-- Desktop Nav -->
      @php
        $currentPath = request()->path();
        $currentRoute = request()->route() ? request()->route()->getName() : '';

        $isAbout = str_contains($currentRoute, '.about') || str_ends_with($currentPath, '/about');
        $isPortfolio = str_contains($currentRoute, '.portfolio') || str_ends_with($currentPath, '/portfolio') || str_ends_with($currentPath, '/projects') || str_ends_with($currentPath, '/events');
        $isContact = str_contains($currentRoute, '.contact') || str_ends_with($currentPath, '/contact');
        $isServices = str_contains($currentRoute, '.services') || str_ends_with($currentPath, '/services');
        $isBlogs = str_contains($currentRoute, '.blogs') || str_contains($currentRoute, '.blog') || str_ends_with($currentPath, '/blogs');
        $isHome = !$isAbout && !$isPortfolio && !$isContact && !$isServices && !$isBlogs;

        $defaultNav = [
          ['title' => 'Home', 'url' => $homeUrl],
          ['title' => 'About Us', 'url' => $aboutUrl],
          ['title' => 'Services', 'url' => $servicesUrl],
          ['title' => 'Events', 'url' => $portfolioUrl],
          ['title' => 'Contact', 'url' => $contactUrl],
        ];
        $navLinks = !empty($evData->header_nav_links) && is_array($evData->header_nav_links) ? $evData->header_nav_links : $defaultNav;
        $navLinks = array_values(array_filter($navLinks, function($nl) {
          $t = strtolower($nl['title'] ?? '');
          $u = strtolower($nl['url'] ?? '');
          return !str_contains($t, 'blog') && !str_contains($u, 'blog');
        }));

        $resolveNavUrl = function($targetUrl, $titleHint = '') use ($homeUrl, $aboutUrl, $servicesUrl, $contactUrl, $portfolioUrl, $blogUrl) {
          $u = strtolower(trim($targetUrl ?? ''));
          $t = strtolower(trim($titleHint ?? ''));
          $homeLower = strtolower(trim((string)$homeUrl));
          if ($u === 'home' || $u === $homeLower || (($u === '' || $u === '#') && str_contains($t, 'home'))) return $homeUrl;
          if ($u === 'contact' || str_contains($u, 'contact') || (($u === '' || $u === '#') && str_contains($t, 'contact'))) return $contactUrl;
          if ($u === 'about' || str_contains($u, 'about') || (($u === '' || $u === '#') && str_contains($t, 'about'))) return $aboutUrl;
          if ($u === 'services' || str_contains($u, 'service') || (($u === '' || $u === '#') && str_contains($t, 'service'))) return $servicesUrl;
          if ($u === 'portfolio' || $u === 'projects' || $u === 'events' || str_ends_with($u, '/events') || str_contains($u, 'portfolio') || str_contains($u, 'project') || (($u === '' || $u === '#') && (str_contains($t, 'event') || str_contains($t, 'portfolio')))) return $portfolioUrl;
          if ($u === 'blogs' || $u === 'blog' || str_contains($u, 'blog') || (($u === '' || $u === '#') && str_contains($t, 'blog'))) return $blogUrl;
          if (empty($u) || $u === '#') return $homeUrl;
          if (str_starts_with($u, 'http') || str_starts_with($u, '/') || str_starts_with($u, '#')) return $targetUrl;
          return $homeUrl;
        };
      @endphp
      <ul class="ev-nav d-none d-lg-flex">
        @foreach($navLinks as $nl)
          @if(is_array($nl) && isset($nl['title']))
            @php
              $urlStr = strtolower($nl['url'] ?? '');
              $titleStr = strtolower($nl['title'] ?? '');
              $targetHref = $resolveNavUrl($nl['url'] ?? '', $nl['title'] ?? '');
              $isActive = false;
              if (($isAbout && (str_contains($urlStr, 'about') || str_contains($titleStr, 'about'))) ||
                  ($isPortfolio && (str_contains($urlStr, 'portfolio') || str_contains($urlStr, 'project') || str_contains($urlStr, '/events') || str_contains($titleStr, 'portfolio') || str_contains($titleStr, 'project') || str_contains($titleStr, 'event'))) ||
                  ($isContact && (str_contains($urlStr, 'contact') || str_contains($titleStr, 'contact'))) ||
                  ($isServices && (str_contains($urlStr, 'service') || str_contains($titleStr, 'service'))) ||
                  ($isBlogs && (str_contains($urlStr, 'blog') || str_contains($titleStr, 'blog'))) ||
                  ($isHome && ($urlStr === 'home' || $urlStr === '#' || str_contains($titleStr, 'home')))) {
                $isActive = true;
              }
            @endphp
            <li><a href="{{ $targetHref }}" class="ev-nav-link {{ $isActive ? 'active' : '' }}">{{ $nl['title'] }}</a></li>
          @endif
        @endforeach
      </ul>

      <!-- Desktop Right Actions -->
      <div class="ev-header-actions d-none d-lg-flex">
        <button class="ev-search-btn" type="button" aria-label="Search">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <a href="{{ $resolveNavUrl($evData->primary_btn_url ?? $contactUrl, 'contact') }}" class="ev-btn ev-btn-primary" style="padding: 10px 22px; font-size: 13.5px;">
          {{ $evData->primary_btn_text ?? 'Plan Your Event' }} <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <!-- Mobile Toggle -->
      <button class="ev-mobile-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#evMobileNav" aria-label="Toggle navigation">
        <span class="ev-burger-span"></span>
        <span class="ev-burger-span"></span>
        <span class="ev-burger-span"></span>
      </button>
    </div>
  </div>
</header>

<!-- Mobile Offcanvas Nav -->
<div class="offcanvas offcanvas-end d-lg-none" tabindex="-1" id="evMobileNav" style="width: 300px;">
  <div class="offcanvas-header border-bottom py-3">
    <a href="{{ $homeUrl }}" class="ev-logo">
      <img src="{{ $logoSrc }}" alt="{{ $siteTitle }}" style="max-height: 40px; width: auto; object-fit: contain;" onerror="this.onerror=null; this.src='{{ asset('assets/website_builder/Templates/Evently/logo.png') }}';">
    </a>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body d-flex flex-column justify-content-between">
    <ul class="list-unstyled">
      @foreach($navLinks as $nl)
        @if(is_array($nl) && isset($nl['title']))
          @php
            $urlStr = strtolower($nl['url'] ?? '');
            $titleStr = strtolower($nl['title'] ?? '');
            $targetHref = $resolveNavUrl($nl['url'] ?? '');
            $isActive = false;
            if (($isAbout && (str_contains($urlStr, 'about') || str_contains($titleStr, 'about'))) ||
                ($isPortfolio && (str_contains($urlStr, 'portfolio') || str_contains($urlStr, 'project') || str_contains($urlStr, '/events') || str_contains($titleStr, 'portfolio') || str_contains($titleStr, 'project') || str_contains($titleStr, 'event'))) ||
                ($isContact && (str_contains($urlStr, 'contact') || str_contains($titleStr, 'contact'))) ||
                ($isServices && (str_contains($urlStr, 'service') || str_contains($titleStr, 'service'))) ||
                ($isHome && ($urlStr === 'home' || $urlStr === '#' || str_contains($titleStr, 'home')))) {
              $isActive = true;
            }
          @endphp
          <li class="py-2 border-bottom"><a href="{{ $targetHref }}" class="text-decoration-none fw-semibold text-dark fs-6 {{ $isActive ? 'text-danger' : '' }}">{{ $nl['title'] }}</a></li>
        @endif
      @endforeach
    </ul>
    <div class="pt-4 border-top">
      <a href="{{ $resolveNavUrl($evData->primary_btn_url ?? $contactUrl, 'contact') }}" class="ev-btn ev-btn-primary w-100 mb-3 justify-content-center">
        {{ $evData->primary_btn_text ?? 'Plan Your Event' }} <i class="fa-solid fa-arrow-right"></i>
      </a>
      <div class="text-muted small">
        <div class="mb-1"><i class="fa-solid fa-envelope me-1" style="color: var(--ev-primary);"></i> {{ $evData->email ?? 'hello@evently.com' }}</div>
        <div><i class="fa-solid fa-phone me-1" style="color: var(--ev-primary);"></i> {{ $evData->phone ?? '+1 (234) 567-890' }}</div>
      </div>
    </div>
  </div>
</div>

<!-- MAIN CONTENT -->
<main>
  @yield('content')
</main>

<!-- ===== COMMON FOOTER CTA BANNER ===== -->
@hasSection('no_cta')
  <!-- CTA disabled -->
@else
@php
  $ctaBg = !empty($evData->cta_banner_image) ? (str_starts_with($evData->cta_banner_image, 'http') ? $evData->cta_banner_image : asset(ltrim($evData->cta_banner_image, '/'))) : asset('assets/website_builder/Templates/Evently/event_cta_bg.png');
@endphp
<section class="ev-full-bg-cta" style="background: url('{{ $ctaBg }}') no-repeat center / cover;">
  <div class="ev-full-bg-cta-overlay"></div>
  <div class="ev-container" style="position: relative; z-index: 2;">
    <div class="row align-items-center">
      
      <!-- Left Content -->
      <div class="col-12 col-lg-8">
        <div class="ev-cta-gold-eyebrow">{{ !empty($evData->cta_banner_badge) ? $evData->cta_banner_badge : 'LET\'S CREATE SOMETHING AMAZING' }}</div>
        <h2 class="ev-cta-title-gold">
          {!! nl2br(e(!empty($evData->cta_banner_title) ? $evData->cta_banner_title : 'Ready to Plan Your Next Event?')) !!}
        </h2>
        <p class="ev-cta-sub-white">
          {{ !empty($evData->cta_banner_subtitle) ? $evData->cta_banner_subtitle : (!empty($evData->cta_subtitle) ? $evData->cta_subtitle : "From concept to celebration, we're here to make it extraordinary.") }}
        </p>

        <div class="d-flex align-items-center gap-4 flex-wrap">
          <a href="{{ $resolveNavUrl(!empty($evData->cta_banner_btn_url) ? $evData->cta_banner_btn_url : $contactUrl, 'contact') }}" class="ev-btn ev-btn-primary" style="font-size: 15px; padding: 14px 32px;">
            {{ !empty($evData->cta_banner_btn_text) ? $evData->cta_banner_btn_text : 'Get a Free Consultation' }} <i class="fa-solid fa-arrow-right ms-1"></i>
          </a>

          <div class="ev-cta-gold-badges">
            <div class="ev-cta-gold-item">
              <div class="ev-cta-gold-icon"><i class="fa-solid fa-comments"></i></div>
              <span>Free Consultation</span>
            </div>
            <div class="ev-cta-gold-item">
              <div class="ev-cta-gold-icon"><i class="fa-solid fa-box-open"></i></div>
              <span>Custom Packages</span>
            </div>
            <div class="ev-cta-gold-item">
              <div class="ev-cta-gold-icon"><i class="fa-solid fa-headset"></i></div>
              <span>24/7 Support</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Script Accent -->
      <div class="col-12 col-lg-4 d-none d-lg-block text-end">
        <div class="ev-cta-script-right">
          Your Event<br>
          <span style="color: #F59E0B; text-decoration: underline;">Our Passion</span>
        </div>
      </div>

    </div>
  </div>
</section>
@endif

<!-- ===== FOOTER ===== -->
<footer class="ev-footer">
  <div class="ev-container">
    <div class="ev-footer-grid">
      <!-- Col 1: Brand -->
      <div>
        <div class="mb-3">
          <a href="{{ $homeUrl }}" class="d-inline-block">
            <img src="{{ $logoSrc }}" alt="{{ $siteTitle }}" style="max-height: 48px; width: auto; object-fit: contain;" onerror="this.onerror=null; this.src='{{ asset('assets/website_builder/Templates/Evently/logo.png') }}';">
          </a>
        </div>
        <p class="ev-footer-bio">
          {{ $evData->footer_text ?? 'We create unforgettable event experiences that bring people together and leave lasting memories.' }}
        </p>
        @php
          $evSocial = $evData->social_links ?? [];
          if (is_string($evSocial)) {
              $dec = json_decode($evSocial, true);
              $evSocial = is_string($dec) ? json_decode($dec, true) : $dec;
          }
          if (!is_array($evSocial)) { $evSocial = []; }

          $formatSocialUrl = function($url, $platform = '') {
              if (empty($url) || $url === '#') return '#';
              $u = trim((string)$url);
              if (str_starts_with($u, '@')) {
                  if ($platform === 'instagram') return 'https://instagram.com/' . ltrim($u, '@');
                  if ($platform === 'twitter') return 'https://twitter.com/' . ltrim($u, '@');
                  return 'https://' . ltrim($u, '@/');
              }
              if (!preg_match('#^https?://#i', $u) && !str_starts_with($u, 'mailto:') && !str_starts_with($u, 'tel:')) {
                  return 'https://' . ltrim($u, '/');
              }
              return $u;
          };

          $fbUrl = $formatSocialUrl($evSocial['facebook'] ?? ($evSocial['fb'] ?? ($evSocial['facebook_url'] ?? '#')), 'facebook');
          $igUrl = $formatSocialUrl($evSocial['instagram'] ?? ($evSocial['ig'] ?? ($evSocial['insta'] ?? ($evSocial['instagram_url'] ?? '#'))), 'instagram');
          $liUrl = $formatSocialUrl($evSocial['linkedin'] ?? ($evSocial['li'] ?? ($evSocial['linkedin_url'] ?? '#')), 'linkedin');
          $ytUrl = $formatSocialUrl($evSocial['youtube'] ?? ($evSocial['yt'] ?? ($evSocial['youtube_url'] ?? '#')), 'youtube');
          $twUrl = $formatSocialUrl($evSocial['twitter'] ?? ($evSocial['tw'] ?? ($evSocial['x'] ?? ($evSocial['twitter_url'] ?? ''))), 'twitter');
        @endphp
        <div class="ev-footer-socials">
          <a href="{{ $fbUrl }}" class="ev-social-icon" target="{{ $fbUrl !== '#' ? '_blank' : '_self' }}" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="{{ $igUrl }}" class="ev-social-icon" target="{{ $igUrl !== '#' ? '_blank' : '_self' }}" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="{{ $liUrl }}" class="ev-social-icon" target="{{ $liUrl !== '#' ? '_blank' : '_self' }}" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="{{ $ytUrl }}" class="ev-social-icon" target="{{ $ytUrl !== '#' ? '_blank' : '_self' }}" rel="noopener noreferrer" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
          @if(!empty($twUrl) && $twUrl !== '#')
            <a href="{{ $twUrl }}" class="ev-social-icon" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
          @endif
        </div>
      </div>

      <!-- Col 2: Quick Links -->
      <div>
        <h4 class="ev-footer-heading">Quick Links</h4>
        <ul class="ev-footer-list">
          @if(!empty($evData->footer_quick_links) && is_array($evData->footer_quick_links))
            @foreach($evData->footer_quick_links as $ql)
              @php
                $qTitle = $ql['title'] ?? '';
                $qUrlTarget = strtolower(trim($ql['url'] ?? ''));
                $qHref = $homeUrl;
                if ($qUrlTarget === 'about' || str_contains($qUrlTarget, 'about')) $qHref = $aboutUrl;
                elseif ($qUrlTarget === 'portfolio' || $qUrlTarget === 'projects' || $qUrlTarget === 'events' || str_contains($qUrlTarget, 'portfolio') || str_contains($qUrlTarget, 'event')) $qHref = $portfolioUrl;
                elseif ($qUrlTarget === 'contact' || str_contains($qUrlTarget, 'contact')) $qHref = $contactUrl;
                elseif (str_starts_with($qUrlTarget, 'http')) $qHref = $ql['url'];
              @endphp
              <li><a href="{{ $qHref }}">{{ $qTitle }}</a></li>
            @endforeach
          @else
            @foreach($navLinks as $nl)
              @if(is_array($nl) && !empty($nl['title']))
                <li><a href="{{ $resolveNavUrl($nl['url'] ?? '') }}">{{ $nl['title'] }}</a></li>
              @endif
            @endforeach
          @endif
        </ul>
      </div>

      <!-- Col 3: Services -->
      <div>
        <h4 class="ev-footer-heading">Our Services</h4>
        <ul class="ev-footer-list">
          @php
            $servicesList = $evData->services_data ?? [];
            if (is_string($servicesList)) { $dec = json_decode($servicesList, true); $servicesList = is_string($dec) ? json_decode($dec, true) : $dec; }
            if (!is_array($servicesList)) { $servicesList = []; }
          @endphp
          @if(count($servicesList) > 0)
            @foreach(array_slice($servicesList, 0, 5) as $srv)
              <li><a href="{{ $portfolioUrl }}">{{ $srv['title'] ?? '' }}</a></li>
            @endforeach
          @else
            <li><a href="{{ $portfolioUrl }}">Corporate Events</a></li>
            <li><a href="{{ $portfolioUrl }}">Weddings & Galas</a></li>
            <li><a href="{{ $portfolioUrl }}">Private Parties</a></li>
            <li><a href="{{ $portfolioUrl }}">Concerts & Festivals</a></li>
            <li><a href="{{ $portfolioUrl }}">Brand Activations</a></li>
          @endif
        </ul>
      </div>

      <!-- Col 4: Support & Policies -->
      @php
        $resolveLegalUrl = function($l) use ($subdomainParam) {
          $title = $l['title'] ?? 'Policy';
          $slug = $l['slug'] ?? $l['url'] ?? \Illuminate\Support\Str::slug($title);
          $slugClean = strtolower(trim(ltrim($slug, '#/')));
          if (empty($slugClean) || $slugClean === 'privacy-policy') $slugClean = 'privacy';
          if ($slugClean === 'terms--conditions') $slugClean = 'terms';

          if ($subdomainParam) {
            return route('website-builder.subdomain.policy', ['subdomain' => $subdomainParam, 'slug' => $slugClean]);
          } else {
            return route('website-builder.templates.evently.policy', ['slug' => $slugClean]);
          }
        };

        $defaultLegal = [
          ['title' => 'Privacy Policy',     'slug' => 'privacy'],
          ['title' => 'Terms & Conditions', 'slug' => 'terms'],
          ['title' => 'Disclaimer',         'slug' => 'disclaimer'],
          ['title' => 'Refund Policy',      'slug' => 'refund'],
        ];
        $legalLinks = (isset($evData) && !empty($evData->footer_legal_links)) ? $evData->footer_legal_links : ((isset($agency) && !empty($agency->footer_legal_links)) ? $agency->footer_legal_links : $defaultLegal);
      @endphp
      <div>
        <h4 class="ev-footer-heading">Legal & Policies</h4>
        <ul class="ev-footer-list">
          @foreach($legalLinks as $llink)
            <li><a href="{{ $resolveLegalUrl($llink) }}">{{ $llink['title'] ?? '' }}</a></li>
          @endforeach
        </ul>
      </div>

      <!-- Col 5: Contact -->
      <div>
        <h4 class="ev-footer-heading">Contact Us</h4>
        <div class="ev-footer-contact-row">
          <i class="fa-solid fa-location-dot"></i>
          <div>{{ $evData->address ?? '123 Event Avenue, City, CA 94043' }}</div>
        </div>
        <div class="ev-footer-contact-row">
          <i class="fa-solid fa-phone"></i>
          <div>{{ $evData->phone ?? '+1 (234) 567-890' }}</div>
        </div>
        <div class="ev-footer-contact-row">
          <i class="fa-solid fa-envelope"></i>
          <div>{{ $evData->email ?? 'hello@evently.com' }}</div>
        </div>
        <div class="ev-footer-contact-row">
          <i class="fa-solid fa-clock"></i>
          <div>{!! nl2br(e($evData->working_hours ?? "Mon - Fri: 9AM - 7PM")) !!}</div>
        </div>
      </div>
    </div>

    <!-- Bottom bar -->
    <div class="ev-footer-bottom">
      <div>&copy; {{ date('Y') }} {{ $siteTitle }}. All rights reserved.</div>
      <div>Events Beyond Expectations <i class="fa-solid fa-gem ms-1" style="color: var(--ev-primary);"></i></div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  // ---- Scroll Reveal Animation ----
  const animTargets = document.querySelectorAll('section, .ev-cta-banner, .card, .ev-service-card, .ev-cat-card, .ev-testimonial-card, .ev-blog-card, .ev-project-card, .ev-info-card, .ev-why-feature, .ev-stat-circle');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('ev-revealed', 'ic-revealed', 'cn-revealed', 'tx-revealed', 'agency-revealed');
        entry.target.style.opacity = '1';
      } else {
        entry.target.classList.remove('ev-revealed', 'ic-revealed', 'cn-revealed', 'tx-revealed', 'agency-revealed');
      }
    });
  }, { threshold: 0.08, rootMargin: '0px 0px -10px 0px' });

  animTargets.forEach((el, i) => {
    if (!el.classList.contains('ev-reveal') && !el.classList.contains('ev-reveal-left') && !el.classList.contains('ev-reveal-right') && !el.classList.contains('ev-reveal-zoom')) {
      if (i % 4 === 0) el.classList.add('ev-reveal-left');
      else if (i % 4 === 1) el.classList.add('ev-reveal');
      else if (i % 4 === 2) el.classList.add('ev-reveal-right');
      else el.classList.add('ev-reveal-zoom');
    }
    observer.observe(el);
  });

  setTimeout(() => {
    animTargets.forEach(el => {
      el.classList.add('ev-revealed', 'ic-revealed', 'cn-revealed', 'tx-revealed', 'agency-revealed');
      el.style.opacity = '1';
    });
  }, 600);

  // ---- Counter Animation (Replays on re-entry into viewport) ----
  var statNumbers = document.querySelectorAll('.ev-counter-num, .cn-stat-num, .tx-counter-num, .ic-stat-counter-num, .agency-counter-num, [data-target]');
  var counterObserver = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      var el = entry.target;
      if (!el.dataset.originalText) {
        el.dataset.originalText = (el.getAttribute('data-target') || el.innerText || '').trim();
      }
      var text = el.dataset.originalText;
      if (!text) return;
      var match = text.match(/(\d+)/);
      if (!match) return;

      var targetNum = parseInt(match[1], 10);
      var prefix = text.substring(0, match.index);
      var suffix = text.substring(match.index + match[0].length);

      if (entry.isIntersecting) {
        if (!el.dataset.animating) {
          el.dataset.animating = 'true';
          var count = 0;
          var duration = 1400;
          var steps = 30;
          var increment = Math.max(1, Math.ceil(targetNum / steps));
          var stepTime = Math.floor(duration / steps);
          if (el._timer) clearInterval(el._timer);
          el.innerText = prefix + '0' + suffix;
          el._timer = setInterval(function() {
            count += increment;
            if (count >= targetNum) {
              count = targetNum;
              clearInterval(el._timer);
              el.dataset.animating = '';
            }
            el.innerText = prefix + count + suffix;
          }, stepTime);
        }
      } else {
        if (el._timer) clearInterval(el._timer);
        el.dataset.animating = '';
        el.innerText = prefix + '0' + suffix;
      }
    });
  }, { threshold: 0.1 });

  statNumbers.forEach(function(el) {
    if (!el.dataset.originalText) {
      el.dataset.originalText = (el.getAttribute('data-target') || el.innerText || '').trim();
    }
    counterObserver.observe(el);
  });

  // ---- Universal Mobile Auto Sliders ----
  document.querySelectorAll('.agency-mobile-slider, .blog-scroll-track, #blogsScrollTrack, #txBlogSliderTrack, #icBlogTrack, #evBlogTrack, #cnBlogTrack, #agencyTestiTrack, #tstSliderTrack, #evTestiSlider, #teamSliderTrack, .ev-mobile-slider, .tx-mobile-slider, .cn-services-grid-5, .cn-testimonials-grid, .cn-team-grid, .testimonial-scroll-track').forEach(function(slider) {
    var timer = null;
    function startAuto() {
      if (timer) clearInterval(timer);
      timer = setInterval(function() {
        if (window.innerWidth < 992) {
          var maxScroll = slider.scrollWidth - slider.clientWidth;
          if (maxScroll > 10) {
            if (slider.scrollLeft >= maxScroll - 15) {
              slider.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
              var card = slider.querySelector('[class*="col-"]');
              if (!card) card = slider.children[0];
              var cardWidth = card ? card.offsetWidth + 16 : 280;
              slider.scrollBy({ left: cardWidth, behavior: 'smooth' });
            }
          }
        }
      }, 3500);
    }
    startAuto();
    slider.addEventListener('touchstart', function() { if (timer) clearInterval(timer); }, { passive: true });
    slider.addEventListener('touchend', function() { setTimeout(startAuto, 2000); }, { passive: true });
    slider.addEventListener('mouseenter', function() { if (timer) clearInterval(timer); });
    slider.addEventListener('mouseleave', function() { startAuto(); });
  });

  // ---- FAQ Toggle ----
  document.querySelectorAll('.ev-faq-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const wasActive = this.classList.contains('active-faq');
      document.querySelectorAll('.ev-faq-btn').forEach(b => {
        b.classList.remove('active-faq');
        const icon = b.querySelector('i');
        if (icon) { icon.classList.remove('fa-minus'); icon.classList.add('fa-plus'); }
      });
      if (!wasActive) {
        this.classList.add('active-faq');
        const icon = this.querySelector('i');
        if (icon) { icon.classList.remove('fa-plus'); icon.classList.add('fa-minus'); }
      }
    });
  });
});
</script>
<script>
(function() {
  try {
    var rawData = localStorage.getItem('wb_pending_checkout_customer');
    var rawTmpl = localStorage.getItem('selected_wb_template');
    if (rawData) {
      var data = JSON.parse(rawData);
      if (!data.template) data.template = rawTmpl || 'evently';
      if (!data.template_slug) data.template_slug = rawTmpl || 'evently';
      if (data && (data.email || data.customer_email || data.subdomain)) {
        fetch('/checkout/client-sync', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify(data)
        })
        .then(function(res) { return res.json(); })
        .then(function(resData) {
          localStorage.removeItem('wb_pending_checkout_customer');
          localStorage.removeItem('selected_wb_template');
          if (resData && resData.success) {
            window.location.reload();
          }
        })
        .catch(function(err) {
          localStorage.removeItem('wb_pending_checkout_customer');
          localStorage.removeItem('selected_wb_template');
        });
      } else {
        localStorage.removeItem('wb_pending_checkout_customer');
        localStorage.removeItem('selected_wb_template');
      }
    }
  } catch(e) {}
})();
</script>
@yield('scripts')
@include('website_builder.partials.launch_celebration')
@include('website_builder.partials.floating_call_whatsapp')
@include('website_builder.partials.form_submit_guard')
</body>
</html>
