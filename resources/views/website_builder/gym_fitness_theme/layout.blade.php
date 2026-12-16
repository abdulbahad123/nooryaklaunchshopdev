<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($agency->site_title ?? 'FitZone') . ' — Gym & Fitness Studio')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/website_builder/gym_fitness_theme.css') }}?v={{ time() }}">
</head>
<body class="gf-body">
@php
    $gfDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createGymFitnessDefaultInstance()->gym_fitness_data;
    $gfRaw = \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->gym_fitness_data ?? []);
    $gf = array_merge($gfDefaults, $gfRaw);

    $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
    $baseSub = !empty($subdomain) ? $subdomain : null;
    $homeUrl     = $isCustomDom ? url('/') : ($baseSub ? route('website-builder.subdomain.site', ['subdomain' => $baseSub]) : route('website-builder.templates.gym_fitness'));
    $servicesUrl = $isCustomDom ? url('/services') : ($baseSub ? route('website-builder.subdomain.services', ['subdomain' => $baseSub]) : route('website-builder.templates.gym_fitness.services'));
    $classesUrl  = $isCustomDom ? url('/portfolio') : ($baseSub ? route('website-builder.subdomain.portfolio', ['subdomain' => $baseSub]) : route('website-builder.templates.gym_fitness.portfolio'));
    $aboutUrl    = $isCustomDom ? url('/about') : ($baseSub ? route('website-builder.subdomain.about', ['subdomain' => $baseSub]) : route('website-builder.templates.gym_fitness.about'));
    $blogsUrl    = $isCustomDom ? url('/blogs') : ($baseSub ? route('website-builder.subdomain.blogs', ['subdomain' => $baseSub]) : route('website-builder.templates.gym_fitness.blogs'));
    $isBlogAllowed = !isset($agency) || (method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('blog', $customer ?? null) : true);
    $contactUrl  = $isCustomDom ? url('/contact') : ($baseSub ? route('website-builder.subdomain.contact', ['subdomain' => $baseSub]) : route('website-builder.templates.gym_fitness.contact'));
    $privacyUrl  = $isCustomDom ? url('/policy/privacy-policy') : ($baseSub ? route('website-builder.subdomain.policy', ['subdomain' => $baseSub, 'slug' => 'privacy-policy']) : route('website-builder.templates.gym_fitness.policy', ['slug' => 'privacy-policy']));
    $termsUrl    = $isCustomDom ? url('/policy/terms-and-conditions') : ($baseSub ? route('website-builder.subdomain.policy', ['subdomain' => $baseSub, 'slug' => 'terms-and-conditions']) : route('website-builder.templates.gym_fitness.policy', ['slug' => 'terms-and-conditions']));

    $rawSiteTitle = trim((string) ($agency->site_title ?? ''));
    $otherThemeNames = ['EliteNest Real Estate', 'Elite Real Estate', 'GlowStudio', 'DesignAGENCY', 'Digital Agency', 'InteriorCRAFT', 'TaxiGo Mobility', 'BuildCraft Construction', 'Evently', 'My Agency'];
    $siteTitle = (!empty($rawSiteTitle) && !in_array($rawSiteTitle, $otherThemeNames, true)) ? $rawSiteTitle : 'FitZone';

    $phoneDisplay = $agency->phone ?: '+1 555 123 4567';
    $emailDisplay = $agency->email ?: 'hello@fitzone.com';
    $addrDisplay = $agency->address ?: '123 Fitness Street, New York, NY 10001';

    $logoType = !empty($agency->logo_type) ? $agency->logo_type : ((!empty($agency->site_logo) || !empty($agency->header_logo)) ? 'image' : 'text');
    $rawHeaderLogo = !empty($agency->header_logo) ? $agency->header_logo : ($agency->site_logo ?? '');
    $rawFooterLogo = !empty($agency->footer_logo) ? $agency->footer_logo : ($agency->site_logo ?? $rawHeaderLogo);
    $headerLogo = !empty($rawHeaderLogo) ? (str_starts_with($rawHeaderLogo, 'http') ? $rawHeaderLogo : asset(ltrim($rawHeaderLogo, '/'))) : null;
    $footerLogo = !empty($rawFooterLogo) ? (str_starts_with($rawFooterLogo, 'http') ? $rawFooterLogo : asset(ltrim($rawFooterLogo, '/'))) : null;
    $showHeaderLogoImg = !empty($headerLogo) && $logoType === 'image';
    $showFooterLogoImg = !empty($footerLogo) && $logoType === 'image';

    $plansList = !empty($gf['plans']) ? $gf['plans'] : ($gfDefaults['plans'] ?? []);
    $socials = \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->social_links ?? []);
@endphp

<header class="gf-header">
    <div class="gf-container gf-header-inner">
        <a href="{{ $homeUrl }}" class="gf-logo">
            @if($showHeaderLogoImg)
                <img src="{{ $headerLogo }}" alt="{{ $siteTitle }}" style="height:40px; width:auto; max-width:175px; object-fit:contain;">
            @else
                <span class="gf-logo-icon"><i class="fa-solid fa-dumbbell"></i></span>
                <span class="gf-logo-title">{{ $siteTitle }}</span>
            @endif
        </a>

        <nav class="gf-nav">
            <a href="{{ $homeUrl }}" class="{{ rtrim(request()->url(), '/') === rtrim($homeUrl, '/') ? 'active' : '' }}">Home</a>
            <a href="{{ $aboutUrl }}" class="{{ str_contains(request()->url(), '/about') ? 'active' : '' }}">About</a>
            <a href="{{ $servicesUrl }}" class="{{ str_contains(request()->url(), '/services') ? 'active' : '' }}">Services</a>
            <a href="{{ $homeUrl }}#trainers">Trainers</a>
            <a href="{{ $classesUrl }}" class="{{ str_contains(request()->url(), '/portfolio') ? 'active' : '' }}">Classes</a>
            <a href="{{ $homeUrl }}#pricing">Pricing</a>
            @if($isBlogAllowed)<a href="{{ $blogsUrl }}" class="{{ str_contains(request()->url(), '/blog') ? 'active' : '' }}">Blog</a>@endif
            <a href="{{ $contactUrl }}" class="{{ str_contains(request()->url(), '/contact') ? 'active' : '' }}">Contact</a>
        </nav>

        <div class="gf-header-right">
            <a href="{{ $classesUrl }}" class="gf-search-btn" aria-label="Explore Classes"><i class="fa-solid fa-magnifying-glass"></i></a>
            <button type="button" class="gf-btn-lime" onclick="gfOpenJoinModal('')">
                {{ $gf['header_cta_text'] ?? 'Join Now' }} <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

        <button type="button" class="gf-burger" onclick="gfToggleDrawer(true)" aria-label="Menu">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>
</header>

<div id="gfDrawerBackdrop" class="gf-drawer-backdrop" onclick="gfToggleDrawer(false)"></div>
<aside id="gfMobileDrawer" class="gf-mobile-drawer" aria-label="Mobile Navigation">
    <div>
        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom border-secondary">
            <span class="fw-bold text-white fs-5">{{ $siteTitle }}</span>
            <button type="button" class="btn btn-sm btn-outline-light rounded-circle" onclick="gfToggleDrawer(false)"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="gf-drawer-links">
            <a href="{{ $homeUrl }}" onclick="gfToggleDrawer(false)">Home</a>
            <a href="{{ $aboutUrl }}" onclick="gfToggleDrawer(false)">About</a>
            <a href="{{ $servicesUrl }}" onclick="gfToggleDrawer(false)">Services</a>
            <a href="{{ $homeUrl }}#trainers" onclick="gfToggleDrawer(false)">Trainers</a>
            <a href="{{ $classesUrl }}" onclick="gfToggleDrawer(false)">Classes</a>
            <a href="{{ $homeUrl }}#pricing" onclick="gfToggleDrawer(false)">Pricing</a>
            @if($isBlogAllowed)<a href="{{ $blogsUrl }}" onclick="gfToggleDrawer(false)">Blog</a>@endif
            <a href="{{ $contactUrl }}" onclick="gfToggleDrawer(false)">Contact</a>
        </div>
    </div>
    <div class="pt-3 border-top border-secondary">
        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phoneDisplay) }}" class="d-block text-warning text-decoration-none fw-bold small mb-2">
            <i class="fa-solid fa-phone me-2"></i>{{ $phoneDisplay }}
        </a>
        <button type="button" class="gf-btn-lime w-100" onclick="gfToggleDrawer(false); gfOpenJoinModal('');">
            {{ $gf['header_cta_text'] ?? 'Join Now' }} <i class="fa-solid fa-arrow-right"></i>
        </button>
    </div>
</aside>

<main>@yield('content')</main>

<footer class="gf-footer">
    <div class="gf-container">
        <div class="gf-footer-grid">
            <div>
                <a href="{{ $homeUrl }}" class="gf-logo mb-3">
                    @if($showFooterLogoImg)
                        <img src="{{ $footerLogo }}" alt="{{ $siteTitle }}" style="height:40px; width:auto; max-width:175px; object-fit:contain;">
                    @else
                        <span class="gf-logo-icon"><i class="fa-solid fa-dumbbell"></i></span>
                        <span class="gf-logo-title text-white">{{ $siteTitle }}</span>
                    @endif
                </a>
                <p class="small mb-0" style="color:rgba(255,255,255,0.72);">{{ !empty($agency->footer_text) ? $agency->footer_text : ($gf['logo_tagline'] ?? 'Stronger. Healthier. Happier.') }}</p>
                <div class="gf-socials">
                    @if(!empty($socials['facebook']))<a href="{{ $socials['facebook'] }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>@endif
                    @if(!empty($socials['instagram']))<a href="{{ $socials['instagram'] }}" target="_blank"><i class="fa-brands fa-instagram"></i></a>@endif
                    @if(!empty($socials['youtube']))<a href="{{ $socials['youtube'] }}" target="_blank"><i class="fa-brands fa-youtube"></i></a>@endif
                    @if(!empty($socials['linkedin']))<a href="{{ $socials['linkedin'] }}" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>@endif
                </div>
            </div>
            <div>
                <h5>Quick Links</h5>
                <ul class="gf-footer-links">
                    <li><a href="{{ $homeUrl }}">Home</a></li>
                    <li><a href="{{ $aboutUrl }}">About</a></li>
                    <li><a href="{{ $servicesUrl }}">Services</a></li>
                    <li><a href="{{ $homeUrl }}#trainers">Trainers</a></li>
                </ul>
            </div>
            <div>
                <h5>Support</h5>
                <ul class="gf-footer-links">
                    <li><a href="{{ $contactUrl }}#faq">FAQ</a></li>
                    <li><a href="{{ $termsUrl }}">Terms &amp; Conditions</a></li>
                    <li><a href="{{ $privacyUrl }}">Privacy Policy</a></li>
                    <li><a href="{{ $contactUrl }}">Contact</a></li>
                </ul>
            </div>
            <div>
                <h5>Contact Us</h5>
                <ul class="gf-footer-links">
                    <li><i class="fa-solid fa-phone me-2" style="color:var(--gf-lime);"></i>{{ $phoneDisplay }}</li>
                    <li><i class="fa-solid fa-envelope me-2" style="color:var(--gf-lime);"></i>{{ $emailDisplay }}</li>
                    <li><i class="fa-solid fa-location-dot me-2" style="color:var(--gf-lime);"></i>{{ $addrDisplay }}</li>
                </ul>
            </div>
            <div>
                <h5>Get the {{ $siteTitle }} App</h5>
                <div class="d-flex flex-column gap-2">
                    <a href="javascript:void(0)" onclick="gfOpenJoinModal('7-Day Free Trial')" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 text-white text-decoration-none border border-secondary" style="background:rgba(255,255,255,0.06); font-size:12px;">
                        <i class="fa-brands fa-apple fs-5"></i>
                        <span><small class="d-block text-white-50" style="font-size:9.5px;">Download on the</small><strong>App Store</strong></span>
                    </a>
                    <a href="javascript:void(0)" onclick="gfOpenJoinModal('7-Day Free Trial')" class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 text-white text-decoration-none border border-secondary" style="background:rgba(255,255,255,0.06); font-size:12px;">
                        <i class="fa-brands fa-google-play fs-5" style="color:var(--gf-lime);"></i>
                        <span><small class="d-block text-white-50" style="font-size:9.5px;">GET IT ON</small><strong>Google Play</strong></span>
                    </a>
                </div>
            </div>
        </div>
        <div class="gf-footer-bottom">
            <div>&copy; {{ date('Y') }} {{ $siteTitle }}. All rights reserved.</div>
            <div>
                @php
                    $gfLegal = !empty($agency->footer_legal_links) && is_array($agency->footer_legal_links)
                        ? $agency->footer_legal_links
                        : [['title' => 'Privacy Policy', 'slug' => 'privacy'], ['title' => 'Terms & Conditions', 'slug' => 'terms']];
                @endphp
                @foreach($gfLegal as $li => $ll)
                    @php
                        $lSlug = strtolower(trim(ltrim((string)($ll['slug'] ?? ($ll['url'] ?? \Illuminate\Support\Str::slug($ll['title'] ?? 'policy'))), '#/')));
                        if ($lSlug === 'privacy-policy' || $lSlug === '') $lSlug = 'privacy';
                        if ($lSlug === 'terms-and-conditions' || $lSlug === 'terms--conditions') $lSlug = 'terms';
                        $lHref = $isCustomDom ? url('/policy/' . $lSlug) : ($baseSub ? route('website-builder.subdomain.policy', ['subdomain' => $baseSub, 'slug' => $lSlug]) : route('website-builder.templates.gym_fitness.policy', ['slug' => $lSlug]));
                    @endphp
                    @if($li > 0)<span class="mx-2 text-white-50">|</span>@endif
                    <a href="{{ $lHref }}" class="text-white-50 text-decoration-none">{{ $ll['title'] ?? 'Policy' }}</a>
                @endforeach
            </div>
        </div>
    </div>
</footer>

<!-- Free Trial / Membership Modal -->
<div class="modal fade" id="gfJoinModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header text-white border-0" style="background:#111827;">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-dumbbell me-2" style="color:var(--gf-lime);"></i>Start Your Fitness Journey</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('website-builder.templates.gym_fitness.join_trial') }}" method="POST" id="gfJoinForm">
                @csrf
                <input type="hidden" name="subdomain" value="{{ $baseSub ?? '' }}">
                <div class="modal-body p-4 bg-light">
                    <div id="gfJoinAlert" class="alert d-none mb-3"></div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Select Plan / Trial *</label>
                        <select class="form-select" name="plan" id="gfJoinPlan" required>
                            <option value="7-Day Free Trial">7-Day Free Trial</option>
                            @foreach($plansList as $pl)
                                <option value="{{ $pl['name'] ?? '' }}">{{ $pl['name'] ?? '' }} ({{ $pl['monthly_price'] ?? '' }}/mo)</option>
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
                            <input type="text" class="form-control" name="phone" placeholder="+1 555 123 4567">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Email *</label>
                            <input type="email" class="form-control" name="email" required placeholder="you@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Fitness Goal</label>
                            <input type="text" class="form-control" name="goal" placeholder="Weight Loss / Muscle Gain">
                        </div>
                    </div>
                    <div>
                        <label class="form-label fw-semibold small">Notes (Optional)</label>
                        <textarea class="form-control" rows="2" name="notes" placeholder="Preferred workout time or trainer..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-white">
                    <button type="submit" class="gf-btn-lime w-100 py-2">Confirm &amp; Join Now <i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('website_builder.partials.floating_call_whatsapp')

<nav class="gf-bottom-nav" aria-label="Mobile Bottom Navigation">
    <a href="{{ $homeUrl }}" class="gf-bnav-item {{ rtrim(request()->url(), '/') === rtrim($homeUrl, '/') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i><span>Home</span>
    </a>
    <a href="{{ $servicesUrl }}" class="gf-bnav-item {{ str_contains(request()->url(), '/services') ? 'active' : '' }}">
        <i class="fa-solid fa-dumbbell"></i><span>Services</span>
    </a>
    <a href="{{ $classesUrl }}" class="gf-bnav-item {{ str_contains(request()->url(), '/portfolio') ? 'active' : '' }}">
        <i class="fa-solid fa-fire"></i><span>Classes</span>
    </a>
    <a href="{{ $aboutUrl }}" class="gf-bnav-item {{ str_contains(request()->url(), '/about') ? 'active' : '' }}">
        <i class="fa-solid fa-circle-info"></i><span>About</span>
    </a>
    <a href="{{ $contactUrl }}" class="gf-bnav-item {{ str_contains(request()->url(), '/contact') ? 'active' : '' }}">
        <i class="fa-solid fa-headset"></i><span>Contact</span>
    </a>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function gfToggleDrawer(open) {
    var d = document.getElementById('gfMobileDrawer');
    var b = document.getElementById('gfDrawerBackdrop');
    if (!d || !b) return;
    d.classList.toggle('open', !!open);
    b.classList.toggle('open', !!open);
    document.body.style.overflow = open ? 'hidden' : '';
}
function gfAdjustFloatingBtns() {
    var isMob = window.innerWidth <= 991;
    document.querySelectorAll('.wb-floating-action-btn').forEach(function(btn) {
        if (isMob) {
            btn.style.setProperty('bottom', btn.classList.contains('stacked-same-side') ? '144px' : '84px', 'important');
            btn.style.setProperty('z-index', '9990', 'important');
        } else {
            btn.style.setProperty('bottom', btn.classList.contains('stacked-same-side') ? '92px' : '24px', 'important');
            btn.style.setProperty('z-index', '99999', 'important');
        }
    });
}
window.addEventListener('resize', gfAdjustFloatingBtns);
document.addEventListener('DOMContentLoaded', gfAdjustFloatingBtns);
gfAdjustFloatingBtns();

function gfOpenJoinModal(preselect) {
    var sel = document.getElementById('gfJoinPlan');
    if (sel && preselect) {
        for (var i = 0; i < sel.options.length; i++) {
            if (sel.options[i].value === preselect) { sel.selectedIndex = i; break; }
        }
    }
    var m = new bootstrap.Modal(document.getElementById('gfJoinModal'));
    m.show();
}
document.getElementById('gfJoinForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    var form = this;
    var alertBox = document.getElementById('gfJoinAlert');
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
@include('website_builder.partials.form_submit_guard')
</body>
</html>
