<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $dcDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->doctor_clinic_data;
        $dc = array_merge($dcDefaults, \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->doctor_clinic_data ?? []));
        $siteName = trim((string)($agency->site_title ?? 'CarePlus'));
        if ($siteName === '' || in_array(strtolower($siteName), ['designagency', 'digital agency', 'my agency', 'elitenest real estate', 'elitenest', 'elite real estate', 'fitzone', 'fitzone gym & fitness', 'glowstudio', 'glowstudio salon & spa', 'evently', 'buildcraft', 'buildcraft construction', 'taxigo', 'texigo', 'interiorcraft'])) $siteName = 'CarePlus';
        $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
        $baseSub = !empty($subdomain) ? $subdomain : null;

        $homeUrl      = $isCustomDom ? url('/') : ($baseSub ? route('website-builder.subdomain.site', ['subdomain' => $baseSub]) : route('website-builder.templates.doctor_clinic'));
        $aboutUrl     = $isCustomDom ? url('/about') : ($baseSub ? route('website-builder.subdomain.about', ['subdomain' => $baseSub]) : route('website-builder.templates.doctor_clinic.about'));
        $servicesUrl  = $isCustomDom ? url('/services') : ($baseSub ? route('website-builder.subdomain.services', ['subdomain' => $baseSub]) : route('website-builder.templates.doctor_clinic.services'));
        $doctorsUrl   = $isCustomDom ? url('/portfolio') : ($baseSub ? route('website-builder.subdomain.portfolio', ['subdomain' => $baseSub]) : route('website-builder.templates.doctor_clinic.portfolio'));
        $blogsUrl     = $isCustomDom ? url('/blogs') : ($baseSub ? route('website-builder.subdomain.blogs', ['subdomain' => $baseSub]) : route('website-builder.templates.doctor_clinic.blogs'));
        $contactUrl   = $isCustomDom ? url('/contact') : ($baseSub ? route('website-builder.subdomain.contact', ['subdomain' => $baseSub]) : route('website-builder.templates.doctor_clinic.contact'));
        $defaultLegal = [
            ['title' => 'Privacy Policy',     'slug' => 'privacy',    'url' => 'privacy'],
            ['title' => 'Terms & Conditions', 'slug' => 'terms',      'url' => 'terms'],
            ['title' => 'Disclaimer',         'slug' => 'disclaimer', 'url' => 'disclaimer'],
            ['title' => 'Refund Policy',      'slug' => 'refund',     'url' => 'refund'],
        ];
        $legalLinks = !empty($agency->footer_legal_links) && is_array($agency->footer_legal_links) ? $agency->footer_legal_links : $defaultLegal;
        $resolveLegalUrl = function($l) use ($isCustomDom, $baseSub) {
            $title = $l['title'] ?? 'Policy';
            $slug = $l['slug'] ?? ($l['url'] ?? \Illuminate\Support\Str::slug($title));
            $slugClean = strtolower(trim(ltrim((string)$slug, '#/')));
            if (empty($slugClean) || $slugClean === 'privacy-policy') $slugClean = 'privacy';
            if ($slugClean === 'terms--conditions' || $slugClean === 'terms-and-conditions') $slugClean = 'terms';
            return $isCustomDom ? url('/policy/' . $slugClean) : ($baseSub ? route('website-builder.subdomain.policy', ['subdomain' => $baseSub, 'slug' => $slugClean]) : route('website-builder.templates.doctor_clinic.policy', ['slug' => $slugClean]));
        };

        $servicesList = !empty($agency->services_data) && is_array($agency->services_data) ? $agency->services_data : \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->services_data;
        $doctorsList  = !empty($agency->team_members_data) && is_array($agency->team_members_data) ? $agency->team_members_data : \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->team_members_data;
        $logoRaw = trim((string)($agency->site_logo ?: ($agency->header_logo ?? '')));
        $logoUrl = $logoRaw !== '' ? (str_starts_with($logoRaw, 'http') ? $logoRaw : asset(ltrim($logoRaw, '/'))) : null;
        $footerLogoRaw = trim((string)($agency->footer_logo ?: $logoRaw));
        $footerLogoUrl = $footerLogoRaw !== '' ? (str_starts_with($footerLogoRaw, 'http') ? $footerLogoRaw : asset(ltrim($footerLogoRaw, '/'))) : $logoUrl;
        $logoType = $agency->logo_type ?? ($logoUrl ? 'image' : 'text');
        $isBlogAllowed = !isset($agency) || (method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('blog', $customer ?? null) : true);
        $social = \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->social_links ?? []);
    @endphp
    <title>{{ $siteName }} — Medical &amp; Healthcare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/website_builder/doctor_clinic_theme.css') }}?v={{ time() }}">
    @yield('styles')
</head>
<body class="dc-body">

<header class="dc-header">
    <div class="dc-container dc-header-inner">
        <a href="{{ $homeUrl }}" class="dc-logo">
            @if($logoType === 'image' && $logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $siteName }}" style="max-height:42px; width:auto; object-fit:contain;">
            @else
                <span class="dc-logo-icon"><i class="fa-solid fa-heart-pulse"></i></span>
                <span class="dc-logo-text">
                    <strong>{{ $siteName }}</strong>
                    <small>{{ $dc['logo_tagline'] ?? 'Health for a Better Life' }}</small>
                </span>
            @endif
        </a>

        <nav class="dc-nav" aria-label="Main Navigation">
            <a href="{{ $homeUrl }}" class="{{ rtrim(request()->url(), '/') === rtrim($homeUrl, '/') ? 'active' : '' }}">Home</a>
            <a href="{{ $servicesUrl }}" class="{{ str_contains(request()->url(), '/services') ? 'active' : '' }}">Services</a>
            <a href="{{ $doctorsUrl }}" class="{{ str_contains(request()->url(), '/portfolio') ? 'active' : '' }}">Our Doctors</a>
            <a href="{{ $aboutUrl }}" class="{{ str_contains(request()->url(), '/about') ? 'active' : '' }}">About</a>
            @if($isBlogAllowed)<a href="{{ $blogsUrl }}" class="{{ str_contains(request()->url(), '/blog') ? 'active' : '' }}">Blog</a>@endif
            <a href="{{ $contactUrl }}" class="{{ str_contains(request()->url(), '/contact') ? 'active' : '' }}">Contact</a>
        </nav>

        <div class="dc-header-right">
            <button type="button" class="dc-btn-primary" onclick="dcOpenApptModal('')">
                {{ $dc['header_cta_text'] ?? 'Book Appointment' }} <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

        <button type="button" class="dc-burger" onclick="dcToggleDrawer(true)" aria-label="Open menu">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>
</header>

<div class="dc-drawer-backdrop" id="dcDrawerBackdrop" onclick="dcToggleDrawer(false)"></div>
<aside class="dc-mobile-drawer" id="dcMobileDrawer" aria-label="Mobile Navigation">
    <div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-bold text-white fs-5"><i class="fa-solid fa-heart-pulse me-2 text-info"></i>{{ $siteName }}</span>
            <button type="button" class="btn-close btn-close-white" onclick="dcToggleDrawer(false)"></button>
        </div>
        <div class="dc-drawer-links">
            <a href="{{ $homeUrl }}" class="{{ rtrim(request()->url(), '/') === rtrim($homeUrl, '/') ? 'active' : '' }}">Home</a>
            <a href="{{ $servicesUrl }}" class="{{ str_contains(request()->url(), '/services') ? 'active' : '' }}">Services</a>
            <a href="{{ $doctorsUrl }}" class="{{ str_contains(request()->url(), '/portfolio') ? 'active' : '' }}">Our Doctors</a>
            <a href="{{ $aboutUrl }}" class="{{ str_contains(request()->url(), '/about') ? 'active' : '' }}">About</a>
            @if($isBlogAllowed)<a href="{{ $blogsUrl }}" class="{{ str_contains(request()->url(), '/blog') ? 'active' : '' }}">Blog</a>@endif
            <a href="{{ $contactUrl }}" class="{{ str_contains(request()->url(), '/contact') ? 'active' : '' }}">Contact</a>
        </div>
    </div>
    <button type="button" class="dc-btn-primary w-100" onclick="dcToggleDrawer(false); dcOpenApptModal('');">
        {{ $dc['header_cta_text'] ?? 'Book Appointment' }} <i class="fa-solid fa-arrow-right"></i>
    </button>
</aside>

<main>
    @yield('content')
</main>

<footer class="dc-footer">
    <div class="dc-container">
        <div class="dc-footer-grid">
            <div>
                <a href="{{ $homeUrl }}" class="dc-logo mb-3">
                    @if($logoType === 'image' && $footerLogoUrl)
                        <img src="{{ $footerLogoUrl }}" alt="{{ $siteName }}" style="max-height:40px; width:auto; object-fit:contain;">
                    @else
                        <span class="dc-logo-icon"><i class="fa-solid fa-heart-pulse"></i></span>
                        <span class="dc-logo-text"><strong class="text-white">{{ $siteName }}</strong><small style="color:rgba(255,255,255,0.65);">{{ $dc['logo_tagline'] ?? 'Health for a Better Life' }}</small></span>
                    @endif
                </a>
                <p class="small mb-2" style="color:rgba(255,255,255,0.72);">{{ $agency->footer_text ?? 'Your trusted partner in health and wellness. We are here to care, always.' }}</p>
                <div class="dc-socials">
                    @if(!empty($social['facebook']))<a href="{{ $social['facebook'] }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>@endif
                    @if(!empty($social['twitter']))<a href="{{ $social['twitter'] }}" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>@endif
                    @if(!empty($social['linkedin']))<a href="{{ $social['linkedin'] }}" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>@endif
                    @if(!empty($social['youtube']))<a href="{{ $social['youtube'] }}" target="_blank"><i class="fa-brands fa-youtube"></i></a>@endif
                    @if(!empty($social['instagram']))<a href="{{ $social['instagram'] }}" target="_blank"><i class="fa-brands fa-instagram"></i></a>@endif
                </div>
            </div>

            <div>
                <h5>Quick Links</h5>
                <ul class="dc-footer-links">
                    <li><a href="{{ $homeUrl }}">Home</a></li>
                    <li><a href="{{ $servicesUrl }}">Services</a></li>
                    <li><a href="{{ $doctorsUrl }}">Our Doctors</a></li>
                    <li><a href="{{ $aboutUrl }}">About</a></li>
                    <li><a href="{{ $contactUrl }}">Contact</a></li>
                </ul>
            </div>

            <div>
                <h5>Our Services</h5>
                <ul class="dc-footer-links">
                    @foreach(array_slice($servicesList, 0, 5) as $svc)
                        <li><a href="{{ $servicesUrl }}">{{ $svc['title'] ?? '' }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h5>Contact Us</h5>
                <ul class="dc-footer-links">
                    <li><i class="fa-solid fa-phone me-2 text-info"></i>{{ $agency->phone ?? '+1 555 123 4567' }}</li>
                    <li><i class="fa-solid fa-envelope me-2 text-info"></i>{{ $agency->email ?? 'info@careplus.com' }}</li>
                    <li><i class="fa-solid fa-location-dot me-2 text-info"></i>{{ $agency->address ?? '123 Healthcare Blvd, New York, NY 10001' }}</li>
                </ul>
            </div>

            <div>
                <h5>Policies</h5>
                <ul class="dc-footer-links">
                    @foreach($legalLinks as $ll)
                        <li><a href="{{ $resolveLegalUrl($ll) }}">{{ $ll['title'] ?? 'Policy' }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="dc-footer-bottom">
            <span>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</span>
            <div class="d-flex gap-3 flex-wrap">
                @foreach($legalLinks as $ll)
                    <a href="{{ $resolveLegalUrl($ll) }}" class="text-white-50 text-decoration-none">{{ $ll['title'] ?? 'Policy' }}</a>
                @endforeach
            </div>
        </div>
    </div>
</footer>

<!-- Book Appointment Modal -->
<div class="modal fade" id="dcApptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header text-white border-0" style="background:#0A2540;">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-calendar-check me-2 text-info"></i>Book Your Appointment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('website-builder.templates.doctor_clinic.book_appointment') }}" method="POST" id="dcApptForm">
                @csrf
                <input type="hidden" name="subdomain" value="{{ $baseSub ?? '' }}">
                <div class="modal-body p-4 bg-light">
                    <div id="dcApptAlert" class="alert d-none mb-3"></div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Department / Service *</label>
                            <select class="form-select" name="service" id="dcApptService" required>
                                @foreach($servicesList as $svc)
                                    <option value="{{ $svc['title'] ?? '' }}">{{ $svc['title'] ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Preferred Doctor</label>
                            <select class="form-select" name="doctor" id="dcApptDoctor">
                                <option value="Any Available Specialist">Any Available Specialist</option>
                                @foreach($doctorsList as $doc)
                                    <option value="{{ $doc['name'] ?? '' }}">{{ $doc['name'] ?? '' }} ({{ $doc['role'] ?? '' }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Patient Name *</label>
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
                            <label class="form-label fw-semibold small">Preferred Date</label>
                            <input type="date" class="form-control" name="date">
                        </div>
                    </div>
                    <div>
                        <label class="form-label fw-semibold small">Symptoms / Notes (Optional)</label>
                        <textarea class="form-control" rows="2" name="notes" placeholder="Briefly describe your visit reason..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-white">
                    <button type="submit" class="dc-btn-primary w-100 py-2">Confirm Appointment <i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('website_builder.partials.floating_call_whatsapp')

<nav class="dc-bottom-nav" aria-label="Mobile Bottom Navigation">
    <a href="{{ $homeUrl }}" class="dc-bnav-item {{ rtrim(request()->url(), '/') === rtrim($homeUrl, '/') ? 'active' : '' }}"><i class="fa-solid fa-house"></i><span>Home</span></a>
    <a href="{{ $servicesUrl }}" class="dc-bnav-item {{ str_contains(request()->url(), '/services') ? 'active' : '' }}"><i class="fa-solid fa-stethoscope"></i><span>Services</span></a>
    <a href="{{ $doctorsUrl }}" class="dc-bnav-item {{ str_contains(request()->url(), '/portfolio') ? 'active' : '' }}"><i class="fa-solid fa-user-doctor"></i><span>Doctors</span></a>
    <a href="{{ $aboutUrl }}" class="dc-bnav-item {{ str_contains(request()->url(), '/about') ? 'active' : '' }}"><i class="fa-solid fa-circle-info"></i><span>About</span></a>
    <a href="{{ $contactUrl }}" class="dc-bnav-item {{ str_contains(request()->url(), '/contact') ? 'active' : '' }}"><i class="fa-solid fa-headset"></i><span>Contact</span></a>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function dcToggleDrawer(open) {
    var d = document.getElementById('dcMobileDrawer');
    var b = document.getElementById('dcDrawerBackdrop');
    if (!d || !b) return;
    d.classList.toggle('open', !!open);
    b.classList.toggle('open', !!open);
    document.body.style.overflow = open ? 'hidden' : '';
}
function dcAdjustFloatingBtns() {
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
window.addEventListener('resize', dcAdjustFloatingBtns);
document.addEventListener('DOMContentLoaded', dcAdjustFloatingBtns);
dcAdjustFloatingBtns();

function dcOpenApptModal(preselectService) {
    var sel = document.getElementById('dcApptService');
    if (sel && preselectService) {
        for (var i = 0; i < sel.options.length; i++) {
            if (sel.options[i].value === preselectService) { sel.selectedIndex = i; break; }
        }
    }
    new bootstrap.Modal(document.getElementById('dcApptModal')).show();
}
document.getElementById('dcApptForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    var form = this;
    var alertBox = document.getElementById('dcApptAlert');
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
