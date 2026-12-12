<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($agency->site_title ?? 'GlowStudio') . ' — Salon, Spa & Bridal Studio')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/website_builder/salon_spa_theme.css') }}?v={{ time() }}">
</head>
<body class="ss-body">
@php
    $ssDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createSalonSpaDefaultInstance()->salon_spa_data;
    $ssRaw = \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->salon_spa_data ?? []);
    $ss = array_merge($ssDefaults, $ssRaw);

    $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
    $baseSub = !empty($subdomain) ? $subdomain : null;
    $homeUrl     = $isCustomDom ? url('/') : ($baseSub ? route('website-builder.subdomain.site', ['subdomain' => $baseSub]) : route('website-builder.templates.salon_spa'));
    $servicesUrl = $isCustomDom ? url('/services') : ($baseSub ? route('website-builder.subdomain.services', ['subdomain' => $baseSub]) : route('website-builder.templates.salon_spa.services'));
    $galleryUrl  = $isCustomDom ? url('/portfolio') : ($baseSub ? route('website-builder.subdomain.portfolio', ['subdomain' => $baseSub]) : route('website-builder.templates.salon_spa.portfolio'));
    $aboutUrl    = $isCustomDom ? url('/about') : ($baseSub ? route('website-builder.subdomain.about', ['subdomain' => $baseSub]) : route('website-builder.templates.salon_spa.about'));
    $blogsUrl    = $isCustomDom ? url('/blogs') : ($baseSub ? route('website-builder.subdomain.blogs', ['subdomain' => $baseSub]) : route('website-builder.templates.salon_spa.blogs'));
    $contactUrl  = $isCustomDom ? url('/contact') : ($baseSub ? route('website-builder.subdomain.contact', ['subdomain' => $baseSub]) : route('website-builder.templates.salon_spa.contact'));
    $privacyUrl  = $isCustomDom ? url('/policy/privacy-policy') : ($baseSub ? route('website-builder.subdomain.policy', ['subdomain' => $baseSub, 'slug' => 'privacy-policy']) : route('website-builder.templates.salon_spa.policy', ['slug' => 'privacy-policy']));
    $termsUrl    = $isCustomDom ? url('/policy/terms-and-conditions') : ($baseSub ? route('website-builder.subdomain.policy', ['subdomain' => $baseSub, 'slug' => 'terms-and-conditions']) : route('website-builder.templates.salon_spa.policy', ['slug' => 'terms-and-conditions']));

    $rawSiteTitle = trim((string) ($agency->site_title ?? ''));
    $otherThemeNames = ['EliteNest Real Estate', 'Elite Real Estate', 'DesignAGENCY', 'Digital Agency', 'InteriorCRAFT', 'TaxiGo Mobility', 'BuildCraft Construction', 'Evently', 'My Agency'];
    $siteTitle = (!empty($rawSiteTitle) && !in_array($rawSiteTitle, $otherThemeNames, true) && !str_contains(strtolower($rawSiteTitle), 'real estate'))
        ? $rawSiteTitle
        : 'GlowStudio';
    $logoTagline = $ss['logo_tagline'] ?? 'Salon • Spa • Bridal Studio';
    $phoneDisplay = $agency->phone ?: '+91 98765 43210';
    $emailDisplay = $agency->email ?: 'hello@glowstudio.com';
    $addrDisplay = $agency->address ?: '123 Beauty Lane, New York, NY';
    $logoType = $agency->logo_type ?? 'text';
    $headerLogo = !empty($agency->header_logo) ? (str_starts_with($agency->header_logo, 'http') ? $agency->header_logo : asset($agency->header_logo)) : null;

    $servicesList = !empty($ss['services']) ? $ss['services'] : ($ssDefaults['services'] ?? []);
    $packagesList = !empty($ss['packages']) ? $ss['packages'] : ($ssDefaults['packages'] ?? []);
    $socials = \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->social_links ?? []);
@endphp

<header class="ss-header">
    <div class="ss-container ss-header-inner">
        <a href="{{ $homeUrl }}" class="ss-logo">
            @if($logoType === 'image' && $headerLogo)
                <img src="{{ $headerLogo }}" alt="{{ $siteTitle }}" style="height:40px; width:auto; object-fit:contain;">
            @else
                <span class="ss-logo-icon"><i class="fa-solid fa-spa"></i></span>
                <span class="ss-logo-text">
                    <span class="ss-logo-title">{{ $siteTitle }}</span>
                    <span class="ss-logo-sub">{{ $logoTagline }}</span>
                </span>
            @endif
        </a>

        <nav class="ss-nav">
            <a href="{{ $homeUrl }}" class="{{ request()->url() === $homeUrl ? 'active' : '' }}">Home</a>
            <a href="{{ $servicesUrl }}">Our Services</a>
            <a href="{{ $galleryUrl }}">Gallery</a>
            <a href="{{ $aboutUrl }}">About Us</a>
            <a href="{{ $blogsUrl }}">Blog</a>
            <a href="{{ $contactUrl }}">Contact</a>
        </nav>

        <div class="ss-header-right">
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phoneDisplay) }}" class="ss-phone-link">
                <i class="fa-solid fa-phone"></i> {{ $phoneDisplay }}
            </a>
            <button type="button" class="ss-btn-gold" onclick="ssOpenApptModal('')">
                Book Appointment <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

        <button type="button" class="ss-burger" onclick="document.getElementById('ssMobileDrawer').classList.toggle('d-none')" aria-label="Menu">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    <div id="ssMobileDrawer" class="d-none p-3 border-top" style="background:#1B0615; border-color:rgba(255,255,255,0.12) !important;">
        <div class="d-flex flex-column gap-2">
            <a href="{{ $homeUrl }}" class="text-white text-decoration-none py-1">Home</a>
            <a href="{{ $servicesUrl }}" class="text-white text-decoration-none py-1">Our Services</a>
            <a href="{{ $galleryUrl }}" class="text-white text-decoration-none py-1">Gallery</a>
            <a href="{{ $aboutUrl }}" class="text-white text-decoration-none py-1">About Us</a>
            <a href="{{ $blogsUrl }}" class="text-white text-decoration-none py-1">Blog</a>
            <a href="{{ $contactUrl }}" class="text-white text-decoration-none py-1">Contact</a>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phoneDisplay) }}" class="text-warning text-decoration-none py-1"><i class="fa-solid fa-phone me-1"></i> {{ $phoneDisplay }}</a>
            <button type="button" class="ss-btn-gold mt-1" onclick="ssOpenApptModal('')">Book Appointment</button>
        </div>
    </div>
</header>

<main>@yield('content')</main>

<!-- Floating Newsletter Card -->
<section class="ss-newsletter-wrap">
    <div class="ss-container">
        <div class="ss-newsletter-card">
            <div class="ss-newsletter-inner">
                <div class="d-flex align-items-center gap-3">
                    <span class="ss-news-icon"><i class="fa-solid fa-gift"></i></span>
                    <div>
                        <div class="fw-bold fs-5">{{ $ss['newsletter_title'] ?? 'Get Exclusive Offers & Beauty Tips!' }}</div>
                        <div class="small" style="color:rgba(255,255,255,0.82);">{{ $ss['newsletter_subtitle'] ?? 'Subscribe to our newsletter for special discounts.' }}</div>
                    </div>
                </div>
                <form class="ss-news-form" onsubmit="event.preventDefault(); alert('Thank you for subscribing to {{ addslashes($siteTitle) }}!'); this.reset();">
                    <input type="email" required placeholder="Enter your email address">
                    <button type="submit" class="ss-news-btn">{{ $ss['newsletter_btn_text'] ?? 'Subscribe' }} <i class="fa-solid fa-arrow-right ms-1"></i></button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Deep Plum Footer -->
<footer class="ss-footer">
    <div class="ss-container">
        <div class="ss-footer-grid">
            <div>
                <a href="{{ $homeUrl }}" class="ss-logo mb-3">
                    <span class="ss-logo-icon"><i class="fa-solid fa-spa"></i></span>
                    <span class="ss-logo-text">
                        <span class="ss-logo-title">{{ $siteTitle }}</span>
                        <span class="ss-logo-sub">{{ $logoTagline }}</span>
                    </span>
                </a>
                <p class="small mb-0" style="color:rgba(255,255,255,0.74); line-height:1.65;">{{ !empty($agency->footer_text) ? $agency->footer_text : 'Your trusted sanctuary for luxury hair artistry, rejuvenating spa rituals, and bespoke beauty care.' }}</p>
            </div>
            <div>
                <h5>Quick Links</h5>
                <ul class="ss-footer-links">
                    <li><a href="{{ $homeUrl }}">Home</a></li>
                    <li><a href="{{ $servicesUrl }}">Services</a></li>
                    <li><a href="{{ $galleryUrl }}">Gallery</a></li>
                    <li><a href="{{ $aboutUrl }}">About Us</a></li>
                    <li><a href="{{ $contactUrl }}">Contact</a></li>
                </ul>
            </div>
            <div>
                <h5>Contact Us</h5>
                <ul class="ss-footer-links">
                    <li><i class="fa-solid fa-phone me-2 text-warning"></i> {{ $phoneDisplay }}</li>
                    <li><i class="fa-solid fa-envelope me-2 text-warning"></i> {{ $emailDisplay }}</li>
                    <li><i class="fa-solid fa-location-dot me-2 text-warning"></i> {{ $addrDisplay }}</li>
                </ul>
            </div>
            <div>
                <h5>Follow Us</h5>
                <div class="ss-socials">
                    @if(!empty($socials['facebook']))<a href="{{ $socials['facebook'] }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>@endif
                    @if(!empty($socials['instagram']))<a href="{{ $socials['instagram'] }}" target="_blank"><i class="fa-brands fa-instagram"></i></a>@endif
                    @if(!empty($socials['youtube']))<a href="{{ $socials['youtube'] }}" target="_blank"><i class="fa-brands fa-youtube"></i></a>@endif
                    @if(!empty($socials['pinterest']))<a href="{{ $socials['pinterest'] }}" target="_blank"><i class="fa-brands fa-pinterest-p"></i></a>@endif
                </div>
            </div>
        </div>
        <div class="ss-footer-bottom">
            <div>&copy; {{ date('Y') }} {{ $siteTitle }}. All Rights Reserved.</div>
            <div>
                <a href="{{ $privacyUrl }}" class="text-white-50 text-decoration-none me-2">Privacy Policy</a> |
                <a href="{{ $termsUrl }}" class="text-white-50 text-decoration-none ms-2">Terms &amp; Conditions</a>
            </div>
        </div>
    </div>
</footer>

<!-- Book Appointment Modal -->
<div class="modal fade" id="ssApptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header text-white border-0" style="background:var(--ss-plum);">
                <h5 class="modal-title fw-bold ss-serif"><i class="fa-solid fa-spa text-warning me-2"></i>Book Your Appointment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('website-builder.templates.salon_spa.book_appointment') }}" method="POST" id="ssApptForm">
                @csrf
                <input type="hidden" name="subdomain" value="{{ $baseSub ?? '' }}">
                <div class="modal-body p-4" style="background:#FFF8FA;">
                    <div id="ssApptAlert" class="alert d-none mb-3"></div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Service / Package *</label>
                        <select class="form-select" name="service" id="ssApptService" required>
                            @foreach($packagesList as $pkg)
                                <option value="{{ $pkg['title'] ?? '' }}">{{ $pkg['title'] ?? '' }} ({{ $pkg['price'] ?? '' }})</option>
                            @endforeach
                            @foreach($servicesList as $svc)
                                <option value="{{ $svc['title'] ?? '' }}">{{ $svc['title'] ?? '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Your Name *</label>
                            <input type="text" class="form-control" name="name" required placeholder="Full name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Phone Number</label>
                            <input type="text" class="form-control" name="phone" placeholder="+91 98765 43210">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Email *</label>
                            <input type="email" class="form-control" name="email" required placeholder="you@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Preferred Date &amp; Time *</label>
                            <input type="text" class="form-control" name="date" required placeholder="e.g. Tomorrow 4:00 PM">
                        </div>
                    </div>
                    <div>
                        <label class="form-label fw-semibold small">Notes (Optional)</label>
                        <textarea class="form-control" rows="2" name="notes" placeholder="Any special request..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-white">
                    <button type="submit" class="ss-btn-gold w-100 py-2">Confirm Appointment <i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

@if(!empty($agency->enable_whatsapp_btn) && !empty($agency->whatsapp_number))
    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $agency->whatsapp_number) }}" target="_blank" title="Chat on WhatsApp"
       style="position:fixed; bottom:22px; left:22px; width:50px; height:50px; border-radius:50%; background:#25D366; color:#fff; display:flex; align-items:center; justify-content:center; font-size:24px; box-shadow:0 8px 22px rgba(37,211,102,0.4); z-index:999; text-decoration:none;">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function ssOpenApptModal(preselect) {
    var sel = document.getElementById('ssApptService');
    if (sel && preselect) {
        for (var i = 0; i < sel.options.length; i++) {
            if (sel.options[i].value === preselect) { sel.selectedIndex = i; break; }
        }
    }
    var m = new bootstrap.Modal(document.getElementById('ssApptModal'));
    m.show();
}
document.getElementById('ssApptForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    var form = this;
    var alertBox = document.getElementById('ssApptAlert');
    fetch(form.action, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
        body: new FormData(form)
    }).then(r => r.json()).then(res => {
        alertBox.className = 'alert mb-3 ' + (res.success ? 'alert-success' : 'alert-danger');
        alertBox.textContent = res.message || 'Submitted!';
        if (res.success) form.reset();
    }).catch(() => {
        alertBox.className = 'alert alert-danger mb-3';
        alertBox.textContent = 'Could not submit right now. Please try again.';
    });
});
</script>
@yield('scripts')
</body>
</html>
