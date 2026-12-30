@extends('website_builder.doctor_clinic_theme.layout')

@section('content')
@php
    $dcDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->doctor_clinic_data;
    $dc = array_merge($dcDefaults, \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->doctor_clinic_data ?? []));

    $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
    $baseSub = !empty($subdomain) ? $subdomain : null;
    $servicesUrl = $isCustomDom ? url('/services') : ($baseSub ? route('website-builder.subdomain.services', ['subdomain' => $baseSub]) : route('website-builder.templates.doctor_clinic.services'));
    $doctorsUrl  = $isCustomDom ? url('/portfolio') : ($baseSub ? route('website-builder.subdomain.portfolio', ['subdomain' => $baseSub]) : route('website-builder.templates.doctor_clinic.portfolio'));
    $aboutUrl    = $isCustomDom ? url('/about') : ($baseSub ? route('website-builder.subdomain.about', ['subdomain' => $baseSub]) : route('website-builder.templates.doctor_clinic.about'));
    $blogsUrl    = $isCustomDom ? url('/blogs') : ($baseSub ? route('website-builder.subdomain.blogs', ['subdomain' => $baseSub]) : route('website-builder.templates.doctor_clinic.blogs'));

    $heroSlides = !empty($dc['hero_slides']) && is_array($dc['hero_slides']) ? $dc['hero_slides'] : ($dcDefaults['hero_slides'] ?? []);
    $stats = !empty($agency->stats_data) && is_array($agency->stats_data) ? $agency->stats_data : \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->stats_data;
    $services = !empty($agency->services_data) && is_array($agency->services_data) ? $agency->services_data : \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->services_data;
    $doctors = !empty($agency->team_members_data) && is_array($agency->team_members_data) ? $agency->team_members_data : \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->team_members_data;
    $highlights = !empty($dc['about_highlights']) && is_array($dc['about_highlights']) ? $dc['about_highlights'] : ($dcDefaults['about_highlights'] ?? []);
    $testimonials = !empty($agency->testimonials_data) && is_array($agency->testimonials_data) ? $agency->testimonials_data : \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->testimonials_data;
    $blogs = !empty($agency->blogs_data) && is_array($agency->blogs_data) ? $agency->blogs_data : \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->blogs_data;

    $aboutImgRaw = trim((string)($dc['about_image'] ?? 'assets/website_builder/Templates/Doctor_clinic/aboutus.webp'));
    $aboutImg = str_replace(' ', '%20', str_starts_with($aboutImgRaw, 'http') ? $aboutImgRaw : asset(ltrim($aboutImgRaw, '/')));
@endphp

<!-- 1. HERO BANNER SLIDER -->
<section class="dc-hero-wrap">
    <style>
        .dc-hero-slide { background-image: var(--dc-bg-mobile) !important; position: relative; }
        @media (max-width: 991px) {
            .dc-hero-slide { background-size: cover !important; background-position: center center !important; }
            .dc-hero-slide::before {
                content: '';
                position: absolute;
                inset: 0;
                z-index: 1;
                pointer-events: none;
                background: linear-gradient(90deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.84) 56%, rgba(255, 255, 255, 0.08) 100%);
            }
            .dc-hero-inner { position: relative; z-index: 2; }
        }
        @media (min-width: 768px) {
            .dc-hero-slide { background-image: var(--dc-bg-desktop) !important; }
        }
    </style>
    <div class="dc-hero-slider" id="dcHeroSlider">
        @foreach($heroSlides as $sIdx => $slide)
            @php
                $sImgRaw = trim((string)($slide['image'] ?? 'assets/website_builder/Templates/Doctor_clinic/hero_banner.webp'));
                $sImgUrl = str_replace(' ', '%20', str_starts_with($sImgRaw, 'http') ? $sImgRaw : asset(ltrim($sImgRaw, '/')));
                $mImgRaw = \App\Models\WebsiteBuilder\WbAgencySetting::resolveMobileHeroImage($sImgRaw, $slide['mobile_image'] ?? null);
                $mImgUrl = str_replace(' ', '%20', str_starts_with($mImgRaw, 'http') ? $mImgRaw : asset(ltrim($mImgRaw, '/')));
                $rawTitle = (string)($slide['title'] ?? "Your Health\nOur Priority");
                $titleLines = preg_split('/\r?\n/', $rawTitle, 2);
            @endphp
            <div class="dc-hero-slide {{ $sIdx === 0 ? 'active' : '' }}" style="--dc-bg-desktop:url('{{ $sImgUrl }}');--dc-bg-mobile:url('{{ $mImgUrl }}');">
                <div class="dc-container dc-hero-inner">
                    <div class="dc-hero-content">
                        <div class="dc-hero-pill">
                            <i class="fa-solid fa-heart-pulse"></i>
                            <span>{{ $slide['eyebrow'] ?? 'Trusted Healthcare Partner' }}</span>
                        </div>
                        <h1 class="dc-hero-title">
                            {{ $titleLines[0] ?? 'Your Health' }}
                            @if(!empty($titleLines[1]))
                                <br><span class="dc-blue-text">{{ $titleLines[1] }}</span>
                            @endif
                        </h1>
                        <p class="dc-hero-sub">{{ $slide['subtitle'] ?? '' }}</p>
                        <div class="dc-hero-btns">
                            <button type="button" class="dc-btn-primary" onclick="dcOpenApptModal('')">
                                {{ $slide['btn_text'] ?? 'Book Appointment' }} <i class="fa-solid fa-arrow-right"></i>
                            </button>
                            <a href="{{ $dc['about_video_url'] ?? '#about-careplus' }}" class="dc-btn-outline">
                                <i class="fa-solid fa-circle-play"></i> {{ $slide['secondary_btn_text'] ?? 'Watch Video' }}
                            </a>
                        </div>
                        <div class="dc-hero-stats">
                            @foreach(array_slice($stats, 0, 3) as $st)
                                <div class="dc-hero-stat">
                                    <span class="dc-hero-stat-icon"><i class="fa-solid {{ $st['icon'] ?? 'fa-star' }}"></i></span>
                                    <div>
                                        <strong>{{ $st['number'] ?? '' }}</strong>
                                        <small>{{ $st['label'] ?? '' }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        @if(count($heroSlides) > 1)
            <div class="dc-hero-dots">
                @foreach($heroSlides as $sIdx => $slide)
                    <button type="button" class="dc-hero-dot {{ $sIdx === 0 ? 'active' : '' }}" onclick="dcHeroGo({{ $sIdx }})"></button>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- 2. COMPREHENSIVE HEALTHCARE SERVICES (6 PER ROW) -->
<section class="dc-services-section" id="services">
    <div class="dc-container">
        <div class="text-center mb-4">
            <span class="dc-sec-pill">{{ $agency->services_badge ?? 'Our Services' }}</span>
            <h2 class="dc-sec-title">{{ $agency->services_title ?? 'Comprehensive Healthcare Services' }}</h2>
            <p class="dc-sec-sub">{{ $agency->services_subtitle ?? "From preventive care to specialized treatments, we've got you covered." }}</p>
        </div>

        <div class="position-relative">
            @if(count($services) > 6)
                <button type="button" class="btn btn-light rounded-circle shadow border position-absolute top-50 start-0 translate-middle-y d-none d-lg-flex align-items-center justify-content-center" style="width:40px;height:40px;left:-16px;z-index:10;color:#0066CC;" onclick="dcSlideTrack('dcServicesTrack', -1)" aria-label="Previous services">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
            @endif
            <div class="dc-services-grid" id="dcServicesTrack">
                @foreach($services as $svc)
                    <a href="{{ $servicesUrl }}" class="dc-svc-card">
                        <div>
                            <span class="dc-svc-icon"><i class="fa-solid {{ $svc['icon'] ?? 'fa-stethoscope' }}"></i></span>
                            <h3 class="dc-svc-title">{{ $svc['title'] ?? '' }}</h3>
                        </div>
                        <span class="dc-svc-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                @endforeach
            </div>
            @if(count($services) > 6)
                <button type="button" class="btn btn-light rounded-circle shadow border position-absolute top-50 end-0 translate-middle-y d-none d-lg-flex align-items-center justify-content-center" style="width:40px;height:40px;right:-16px;z-index:10;color:#0066CC;" onclick="dcSlideTrack('dcServicesTrack', 1)" aria-label="Next services">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            @endif
        </div>
    </div>
</section>

<!-- 3. ABOUT CAREPLUS (3-COLUMN) -->
<section class="dc-about-section" id="about-careplus">
    <div class="dc-container">
        <div class="dc-about-3col">
            <div>
                <img src="{{ $aboutImg }}" alt="About CarePlus" class="dc-about-photo">
            </div>
            <div>
                <span class="dc-sec-pill">{{ $dc['about_eyebrow'] ?? 'About CarePlus' }}</span>
                <h2 class="dc-sec-title">{{ $dc['about_title'] ?? 'Compassionate Care for a Healthier Tomorrow' }}</h2>
                <p class="dc-sec-sub mb-4" style="line-height:1.65;">{{ $dc['about_desc'] ?? '' }}</p>
                <a href="{{ $aboutUrl }}" class="dc-btn-primary">
                    {{ $dc['about_btn_text'] ?? 'Learn More' }} <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            <div class="dc-highlights-col">
                @foreach($highlights as $hl)
                    <div class="dc-highlight-card">
                        <span class="dc-highlight-icon"><i class="fa-solid {{ $hl['icon'] ?? 'fa-heart-pulse' }}"></i></span>
                        <div>
                            <strong>{{ $hl['title'] ?? '' }}</strong>
                            <small>{{ $hl['subtitle'] ?? '' }}</small>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- 4. MEET OUR MEDICAL TEAM (4 PER ROW SLIDER) -->
<section class="dc-doctors-section">
    <div class="dc-container">
        <div class="text-center mb-4">
            <span class="dc-sec-pill">{{ $dc['doctors_badge'] ?? 'Our Doctors' }}</span>
            <h2 class="dc-sec-title">{{ $dc['doctors_title'] ?? 'Meet Our Medical Team' }}</h2>
            <p class="dc-sec-sub">{{ $dc['doctors_subtitle'] ?? 'Experienced. Certified. Caring.' }}</p>
        </div>

        <div class="dc-doctors-track">
            @foreach($doctors as $doc)
                @php
                    $dImgRaw = trim((string)($doc['image'] ?? 'assets/website_builder/Templates/Doctor_clinic/doctor_1.jpg'));
                    $dImgUrl = str_replace(' ', '%20', str_starts_with($dImgRaw, 'http') ? $dImgRaw : asset(ltrim($dImgRaw, '/')));
                @endphp
                <div class="dc-doctor-card">
                    <img src="{{ $dImgUrl }}" alt="{{ $doc['name'] ?? '' }}" class="dc-doctor-img">
                    <div class="dc-doctor-body">
                        <h3 class="dc-doctor-name">{{ $doc['name'] ?? '' }}</h3>
                        <p class="dc-doctor-role">{{ $doc['role'] ?? '' }}</p>
                        <div class="dc-doctor-foot">
                            <span class="dc-stars">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                <span class="text-muted ms-1" style="font-size:11px;">{{ $doc['rating'] ?? '4.9 (1.5k+)' }}</span>
                            </span>
                            <a href="{{ $doctorsUrl }}" class="dc-svc-arrow"><i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 5. TESTIMONIALS -->
<section class="dc-testi-section">
    <div class="dc-container">
        <div class="dc-testi-row">
            <div>
                <span class="dc-sec-pill">{{ $dc['testimonials_badge'] ?? 'Testimonials' }}</span>
                <h2 class="dc-sec-title">{{ $dc['testimonials_title'] ?? 'What Our Patients Say' }}</h2>
                <p class="dc-sec-sub">{{ $dc['testimonials_subtitle'] ?? 'Real stories. Real care.' }}</p>
            </div>
            <div class="dc-testi-slider-box">
                <button type="button" class="btn btn-sm btn-light border rounded-circle d-none d-md-inline-flex" onclick="dcSlideTrack('dcTestiTrack', -1)"><i class="fa-solid fa-chevron-left"></i></button>
                <div class="dc-testi-track" id="dcTestiTrack">
                    @foreach($testimonials as $tm)
                        @php
                            $avRaw = trim((string)($tm['avatar'] ?? ($tm['image'] ?? '')));
                            $avUrl = $avRaw ? (str_starts_with($avRaw, 'http') ? $avRaw : asset(ltrim($avRaw, '/'))) : 'https://ui-avatars.com/api/?name=' . urlencode($tm['name'] ?? 'Patient');
                        @endphp
                        <div class="dc-testi-card">
                            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                                <div class="d-flex align-items-center gap-3" style="flex:1; min-width:220px;">
                                    <img src="{{ $avUrl }}" alt="{{ $tm['name'] ?? '' }}" class="rounded-circle" style="width:52px; height:52px; object-fit:cover;">
                                    <div>
                                        <p class="small text-dark mb-1" style="line-height:1.55;">"{{ $tm['quote'] ?? ($tm['comment'] ?? '') }}"</p>
                                        <div class="fw-bold small text-dark">— {{ $tm['name'] ?? '' }} <span class="text-muted fw-normal">({{ $tm['role'] ?? 'Patient' }})</span></div>
                                    </div>
                                </div>
                                <div class="dc-stars">
                                    @for($s = 0; $s < (int)($tm['rating'] ?? 5); $s++)<i class="fa-solid fa-star"></i>@endfor
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-sm btn-light border rounded-circle d-none d-md-inline-flex" onclick="dcSlideTrack('dcTestiTrack', 1)"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>
    </div>
</section>

<!-- 6. HEALTH ARTICLES & BLOGS -->
@php
    $isBlogAllowed = !isset($agency) || (method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('blog', $customer ?? null) : true);
@endphp
@if($isBlogAllowed && count($blogs) > 0)
<section class="dc-blogs-section">
    <div class="dc-container">
        <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
            <div>
                <span class="dc-sec-pill">Health Tips</span>
                <h2 class="dc-sec-title">Latest Medical Articles</h2>
            </div>
            <a href="{{ $blogsUrl }}" class="dc-btn-outline">View All Articles <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="dc-blogs-track">
            @foreach($blogs as $bIdx => $bl)
                @php
                    $bId = $bl['id'] ?? ($bIdx + 1);
                    $bUrl = $isCustomDom ? url('/blog/' . $bId) : ($baseSub ? route('website-builder.subdomain.blog', ['subdomain' => $baseSub, 'id' => $bId]) : route('website-builder.templates.doctor_clinic.blog', ['id' => $bId]));
                    $bImgRaw = trim((string)($bl['image'] ?? 'assets/website_builder/Templates/Doctor_clinic/blog_checkup.jpg'));
                    $bImgUrl = str_starts_with($bImgRaw, 'http') ? $bImgRaw : asset(ltrim($bImgRaw, '/'));
                @endphp
                <a href="{{ $bUrl }}" class="dc-blog-card">
                    <img src="{{ $bImgUrl }}" alt="{{ $bl['title'] ?? 'Article' }}">
                    <div class="dc-blog-body">
                        <div class="text-muted mb-1" style="font-size:11.5px;"><i class="fa-regular fa-calendar me-1 text-primary"></i>{{ $bl['date'] ?? '' }}</div>
                        <h3 class="fw-bold text-dark fs-6 mb-1">{{ \Illuminate\Support\Str::limit($bl['title'] ?? '', 56) }}</h3>
                        <p class="small text-muted mb-0">{{ \Illuminate\Support\Str::limit($bl['excerpt'] ?? '', 85) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 7. READY TO PRIORITIZE YOUR HEALTH CTA BANNER (ABOVE FOOTER) -->
<section class="dc-cta-section" id="book-appointment">
    <div class="dc-container">
        <div class="dc-cta-banner">
            <div class="d-flex align-items-center gap-3" style="flex:1; min-width:260px;">
                <span class="dc-cta-icon"><i class="fa-regular fa-calendar-check"></i></span>
                <div>
                    <h3 class="fw-extrabold fs-4 mb-1">{{ $dc['cta_title'] ?? 'Ready to Prioritize Your Health?' }}</h3>
                    <p class="small mb-0" style="color:rgba(255,255,255,0.88);">{{ $dc['cta_subtitle'] ?? 'Book an appointment today and take the first step towards better health.' }}</p>
                </div>
            </div>
            <button type="button" class="dc-cta-btn-white" onclick="dcOpenApptModal('')">
                {{ $dc['cta_btn_text'] ?? 'Book Appointment' }} <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
let dcHeroIdx = 0;
const dcHeroSlides = document.querySelectorAll('#dcHeroSlider .dc-hero-slide');
const dcHeroDots = document.querySelectorAll('#dcHeroSlider .dc-hero-dot');
function dcHeroGo(i) {
    if (!dcHeroSlides.length) return;
    dcHeroIdx = (i + dcHeroSlides.length) % dcHeroSlides.length;
    dcHeroSlides.forEach((s, idx) => s.classList.toggle('active', idx === dcHeroIdx));
    dcHeroDots.forEach((d, idx) => d.classList.toggle('active', idx === dcHeroIdx));
}
function dcHeroStep(dir) { dcHeroGo(dcHeroIdx + dir); }
if (dcHeroSlides.length > 1) {
    setInterval(() => dcHeroStep(1), 5500);
    const heroEl = document.getElementById('dcHeroSlider');
    if (heroEl) {
        let hDown = false, hStartX = 0;
        heroEl.addEventListener('mousedown', function(e) {
            if (e.target.closest('button, a')) return;
            hDown = true; hStartX = e.clientX;
        });
        window.addEventListener('mouseup', function(e) {
            if (!hDown) return;
            hDown = false;
            const diff = e.clientX - hStartX;
            if (Math.abs(diff) > 40) dcHeroStep(diff < 0 ? 1 : -1);
        });
        heroEl.addEventListener('touchstart', function(e) {
            if (e.touches && e.touches.length) hStartX = e.touches[0].clientX;
        }, { passive: true });
        heroEl.addEventListener('touchend', function(e) {
            if (!e.changedTouches || !e.changedTouches.length) return;
            const diff = e.changedTouches[0].clientX - hStartX;
            if (Math.abs(diff) > 40) dcHeroStep(diff < 0 ? 1 : -1);
        }, { passive: true });
    }
}

function dcSlideTrack(id, dir) {
    const el = document.getElementById(id);
    if (!el) return;
    el.scrollBy({ left: dir * Math.max(260, Math.round(el.clientWidth * 0.75)), behavior: 'smooth' });
}

document.querySelectorAll('.dc-services-grid, .dc-doctors-track, .dc-testi-track, .dc-blogs-track').forEach(function(track) {
    let isDown = false, startX = 0, scrollLeft = 0, moved = false;
    track.addEventListener('dragstart', function(e) { e.preventDefault(); });
    track.addEventListener('mousedown', function(e) {
        if (e.target.closest('button')) return;
        isDown = true; moved = false; startX = e.clientX; scrollLeft = track.scrollLeft;
    });
    window.addEventListener('mouseup', function() { isDown = false; });
    track.addEventListener('mousemove', function(e) {
        if (!isDown) return;
        const dx = e.clientX - startX;
        if (Math.abs(dx) > 5) moved = true;
        track.scrollLeft = scrollLeft - dx * 1.35;
    });
    track.addEventListener('click', function(e) {
        if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; }
    }, true);
});
document.querySelectorAll('.dc-hero-stats').forEach(function(bar) {
    let paused = false;
    bar.addEventListener('touchstart', function() { paused = true; }, { passive: true });
    bar.addEventListener('touchend', function() { setTimeout(function() { paused = false; }, 3500); }, { passive: true });
    setInterval(function() {
        if (paused || window.innerWidth >= 768 || bar.scrollWidth <= bar.clientWidth + 4) return;
        const item = bar.querySelector('.dc-hero-stat');
        const step = item ? item.offsetWidth + 8 : Math.round(bar.clientWidth * 0.5);
        if (bar.scrollLeft + bar.clientWidth >= bar.scrollWidth - 8) {
            bar.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
            bar.scrollBy({ left: step, behavior: 'smooth' });
        }
    }, 2800);
});
</script>
@endsection
