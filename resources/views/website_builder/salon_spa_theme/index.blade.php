@extends('website_builder.salon_spa_theme.layout')

@section('content')
@php
    $ssDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createSalonSpaDefaultInstance()->salon_spa_data;
    $ssRaw = \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->salon_spa_data ?? []);
    $ss = array_merge($ssDefaults, $ssRaw);

    $rawHeroImg = trim((string) ($agency->hero_image ?? ''));
    if (empty($rawHeroImg) || $rawHeroImg === 'assets/website_builder/Templates/Salon_spa/hero_bride.jpg') {
        $rawHeroImg = 'assets/website_builder/Templates/Salon_spa/Elegant Bridal Portrait with Plum Bokeh Space.png';
    }
    $heroSlides = !empty($ss['hero_slides']) && is_array($ss['hero_slides']) ? array_values($ss['hero_slides']) : [];
    $primarySlide = [
        'badge' => $agency->hero_badge ?? ($heroSlides[0]['badge'] ?? 'Look Beautiful. Feel Relaxed. Say "I Do" in Style.'),
        'title' => $agency->hero_title ?? ($heroSlides[0]['title'] ?? "Salon, Spa &\nBridal Studio"),
        'subtitle' => $agency->hero_subtitle ?? ($heroSlides[0]['subtitle'] ?? 'Your Complete Beauty & Wellness Destination'),
        'btn_text' => $agency->primary_btn_text ?? ($heroSlides[0]['btn_text'] ?? 'Book Appointment'),
        'btn_url' => $agency->primary_btn_url ?? ($heroSlides[0]['btn_url'] ?? '#book-appointment'),
        'image' => $rawHeroImg,
    ];
    if (count($heroSlides) > 0) {
        $heroSlides[0] = $primarySlide;
        if (count($heroSlides) === 1) {
            $heroSlides[] = [
                'badge' => 'Radiant Bridal Artistry & Luxury Wellness',
                'title' => "Timeless Beauty &\nBridal Elegance",
                'subtitle' => 'Bespoke Makeup, Hair Styling & Rejuvenating Spa Rituals',
                'btn_text' => 'Book Appointment',
                'btn_url' => '#book-appointment',
                'image' => 'assets/website_builder/Templates/Salon_spa/Bridal Makeup in Mauve Elegance.png',
            ];
        }
    } else {
        $heroSlides = [
            $primarySlide,
            [
                'badge' => 'Radiant Bridal Artistry & Luxury Wellness',
                'title' => "Timeless Beauty &\nBridal Elegance",
                'subtitle' => 'Bespoke Makeup, Hair Styling & Rejuvenating Spa Rituals',
                'btn_text' => 'Book Appointment',
                'btn_url' => '#book-appointment',
                'image' => 'assets/website_builder/Templates/Salon_spa/Bridal Makeup in Mauve Elegance.png',
            ],
        ];
    }

    $highlights = !empty($ss['hero_highlights']) ? $ss['hero_highlights'] : ($ssDefaults['hero_highlights'] ?? []);
    $services = !empty($ss['services']) ? $ss['services'] : ($ssDefaults['services'] ?? []);
    $packages = !empty($ss['packages']) ? $ss['packages'] : ($ssDefaults['packages'] ?? []);
    $gallery = !empty($ss['gallery']) ? $ss['gallery'] : ($ssDefaults['gallery'] ?? []);
    $aboutBullets = !empty($ss['about_bullets']) ? $ss['about_bullets'] : ($ssDefaults['about_bullets'] ?? []);
    $testimonials = !empty($agency->testimonials_data) ? $agency->testimonials_data : (\App\Models\WebsiteBuilder\WbAgencySetting::createSalonSpaDefaultInstance()->testimonials_data);

    $aboutImgRaw = trim((string)($ss['about_image'] ?? 'assets/website_builder/Templates/Salon_spa/Luxurious Glow Studio Salon Interior.png'));
    if (empty($aboutImgRaw) || $aboutImgRaw === 'assets/website_builder/Templates/Salon_spa/about_salon.jpg') {
        $aboutImgRaw = 'assets/website_builder/Templates/Salon_spa/Luxurious Glow Studio Salon Interior.png';
    }
    $aboutImg = str_replace(' ', '%20', str_starts_with($aboutImgRaw, 'http') ? $aboutImgRaw : asset($aboutImgRaw));

    $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
    $baseSub = !empty($subdomain) ? $subdomain : null;
    $servicesUrl = $isCustomDom ? url('/services') : ($baseSub ? route('website-builder.subdomain.services', ['subdomain' => $baseSub]) : route('website-builder.templates.salon_spa.services'));
    $aboutUrl    = $isCustomDom ? url('/about') : ($baseSub ? route('website-builder.subdomain.about', ['subdomain' => $baseSub]) : route('website-builder.templates.salon_spa.about'));
@endphp

<!-- 1. HERO BANNER SLIDER -->
<section class="ss-hero-slider" id="ssHeroSlider">
    <style>
        .ss-hero-slide { background-image: var(--ss-bg-mobile) !important; background-size: cover !important; background-position: center center !important; position: relative; }
        @media (max-width: 767px) {
            .ss-hero-slide::before {
                content: '';
                position: absolute;
                inset: 0;
                z-index: 1;
                pointer-events: none;
                background: linear-gradient(90deg, rgba(35, 11, 31, 0.92) 0%, rgba(35, 11, 31, 0.76) 56%, rgba(35, 11, 31, 0.08) 100%);
            }
            .ss-hero-inner { position: relative; z-index: 2; }
        }
        @media (min-width: 768px) {
            .ss-hero-slide { background-image: var(--ss-bg-desktop) !important; }
        }
    </style>
    <div class="ss-hero-track" id="ssHeroTrack">
        @foreach($heroSlides as $sIdx => $slide)
            @php
                $sImgRaw = trim((string)($slide['image'] ?? $rawHeroImg));
                $sImg = str_replace(' ', '%20', str_starts_with($sImgRaw, 'http') ? $sImgRaw : asset($sImgRaw));
                $mImgRaw = \App\Models\WebsiteBuilder\WbAgencySetting::resolveMobileHeroImage($sImgRaw, $slide['mobile_image'] ?? null);
                $mImg = str_replace(' ', '%20', str_starts_with($mImgRaw, 'http') ? $mImgRaw : asset(ltrim($mImgRaw, '/')));
                $sTitle = trim((string)($slide['title'] ?? "Salon, Spa &\nBridal Studio"));
                $sLines = preg_split("/\r\n|\n|\r/", $sTitle, 2);
                $sLine1 = $sLines[0] ?? 'Salon, Spa &';
                $sLine2 = $sLines[1] ?? '';
            @endphp
            <div class="ss-hero-slide" style="--ss-bg-desktop:url('{{ $sImg }}');--ss-bg-mobile:url('{{ $mImg }}');">
                <div class="ss-container ss-hero-inner">
                    <div class="ss-hero-content">
                        <div class="ss-hero-eyebrow">{{ $slide['badge'] ?? 'Look Beautiful. Feel Relaxed. Say "I Do" in Style.' }}</div>
                        <h1 class="ss-hero-title">
                            {{ $sLine1 }}
                            @if($sLine2)<span class="ss-gold-line">{{ $sLine2 }}</span>@endif
                        </h1>
                        <p class="ss-hero-subtitle">{{ $slide['subtitle'] ?? 'Your Complete Beauty & Wellness Destination' }}</p>

                        <div class="ss-hero-highlights">
                            @foreach(array_slice($highlights, 0, 4) as $hl)
                                <div class="ss-hl-item">
                                    <span class="ss-hl-icon"><i class="fa-solid {{ $hl['icon'] ?? 'fa-gem' }}"></i></span>
                                    <div>
                                        <div class="fw-bold">{{ $hl['title'] ?? '' }}</div>
                                        <div style="opacity:0.8;">{{ $hl['subtitle'] ?? '' }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="ss-hero-btns">
                            <button type="button" class="ss-btn-gold" onclick="ssOpenApptModal('')">
                                {{ $slide['btn_text'] ?? 'Book Appointment' }} <i class="fa-solid fa-arrow-right"></i>
                            </button>
                            <a href="{{ $servicesUrl }}" class="ss-btn-outline">
                                <i class="fa-regular fa-circle-play text-warning"></i> {{ $agency->secondary_btn_text ?? 'Explore Services' }}
                            </a>
                        </div>
                    </div>

                    <div class="ss-trust-seal">
                        <i class="fa-solid fa-crown"></i>
                        <small>Trusted by</small>
                        <strong>{{ $ss['trusted_badge_count'] ?? '50,000+' }}</strong>
                        <small>{{ $ss['trusted_badge_label'] ?? 'Happy Clients' }}</small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if(count($heroSlides) > 1)
        <div class="ss-hero-dots">
            @foreach($heroSlides as $sIdx => $slide)
                <button type="button" class="ss-hero-dot {{ $sIdx === 0 ? 'active' : '' }}" onclick="ssHeroGo({{ $sIdx }})"></button>
            @endforeach
        </div>
    @endif
</section>

<!-- 2. OUR SERVICES (6 Cards) -->
<section class="ss-curve-section" id="services">
    <div class="ss-container">
        <div class="ss-sec-head">
            <h2 class="ss-sec-title">{{ $ss['services_title'] ?? 'Our Services' }}</h2>
            <p class="ss-sec-sub">{{ $ss['services_subtitle'] ?? 'Indulge in a world of beauty, relaxation and elegance' }}</p>
        </div>

        <div class="ss-slider-wrap">
            <button type="button" class="ss-slide-arrow prev" onclick="ssSlideTrack('ssServicesTrack', -1)" aria-label="Previous services"><i class="fa-solid fa-arrow-left"></i></button>
            <div class="ss-services-grid" id="ssServicesTrack">
                @foreach($services as $svc)
                    @php
                        $imgRaw = trim((string)($svc['image'] ?? 'assets/website_builder/Templates/Salon_spa/svc_hair.jpg'));
                        $imgUrl = str_starts_with($imgRaw, 'http') ? $imgRaw : asset($imgRaw);
                    @endphp
                    <a href="{{ $servicesUrl }}" class="ss-svc-card">
                        <img src="{{ $imgUrl }}" alt="{{ $svc['title'] ?? 'Service' }}" class="ss-svc-img">
                        <div class="ss-svc-body">
                            <h3 class="ss-svc-title">{{ $svc['title'] ?? '' }}</h3>
                            <p class="ss-svc-sub">{{ $svc['subtitle'] ?? '' }}</p>
                            <span class="ss-svc-link">Explore <i class="fa-solid fa-arrow-right ms-1"></i></span>
                        </div>
                    </a>
                @endforeach
            </div>
            <button type="button" class="ss-slide-arrow next" onclick="ssSlideTrack('ssServicesTrack', 1)" aria-label="Next services"><i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </div>
</section>

<!-- 3. OUR EXCLUSIVE PACKAGES -->
<section class="ss-packages-section" id="packages">
    <div class="ss-container">
        <div class="ss-sec-head">
            <h2 class="ss-sec-title">{{ $ss['packages_title'] ?? 'Our Exclusive Packages' }}</h2>
            <p class="ss-sec-sub">{{ $ss['packages_subtitle'] ?? 'Pamper yourself with our curated beauty & wellness packages' }}</p>
        </div>

        <div class="ss-packages-grid">
            @foreach($packages as $pIdx => $pkg)
                @php
                    $pImgRaw = trim((string)($pkg['image'] ?? 'assets/website_builder/Templates/Salon_spa/svc_hair.jpg'));
                    $pImgUrl = str_starts_with($pImgRaw, 'http') ? $pImgRaw : asset($pImgRaw);
                    $pkgSub = trim((string)($pkg['subtitle'] ?? ''));
                    $isLongPkgSub = strlen($pkgSub) > 55;
                @endphp
                <div class="ss-pkg-card">
                    <img src="{{ $pImgUrl }}" alt="{{ $pkg['title'] ?? 'Package' }}" class="ss-pkg-img">
                    <div class="ss-pkg-body">
                        <h3 class="ss-pkg-title">{{ $pkg['title'] ?? '' }}</h3>
                        <p class="ss-pkg-sub {{ $isLongPkgSub ? 'clamped' : '' }}" id="ssPkgSub_{{ $pIdx }}">{{ $pkgSub }}</p>
                        @if($isLongPkgSub)
                            <button type="button" class="ss-readmore-btn" onclick="ssTogglePkgReadMore({{ $pIdx }}, this)">Read More</button>
                        @endif
                        <div class="ss-pkg-price-row">
                            <span class="ss-pkg-price">{{ $pkg['price'] ?? '' }}</span>
                            @if(!empty($pkg['old_price']))
                                <span class="ss-pkg-old">{{ $pkg['old_price'] }}</span>
                            @endif
                        </div>
                        <div>
                            <button type="button" class="ss-btn-gold py-2 px-3" style="font-size:12.5px;" onclick="ssOpenApptModal('{{ addslashes($pkg['title'] ?? '') }}')">
                                Book Now <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. ABOUT GLOWSTUDIO -->
<section class="ss-about-section">
    <div class="ss-container">
        <div class="ss-about-grid">
            <div class="ss-about-media">
                <img src="{{ $aboutImg }}" alt="{{ $ss['about_title'] ?? 'About Studio' }}" class="ss-about-img">
                <div class="ss-trust-seal ss-about-seal">
                    <strong style="font-size:24px;">{{ $ss['about_years'] ?? '10+' }}</strong>
                    <small>{{ $ss['about_years_label'] ?? 'Years of Excellence' }}</small>
                </div>
            </div>
            <div>
                <div class="ss-sec-eyebrow">{{ $ss['about_badge'] ?? 'ABOUT GLOWSTUDIO' }}</div>
                <h2 class="ss-sec-title text-start mb-3">{{ $ss['about_title'] ?? 'Where Beauty Meets Confidence' }}</h2>
                <p class="text-muted mb-3" style="font-size:14.5px; line-height:1.7;">{{ $ss['about_desc'] ?? '' }}</p>
                <ul class="ss-about-bullets">
                    @foreach($aboutBullets as $bul)
                        <li><i class="fa-solid fa-circle-check"></i> {{ $bul }}</li>
                    @endforeach
                </ul>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <a href="{{ $aboutUrl }}" class="ss-btn-gold">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. OUR GALLERY (Moments of Beauty) -->
<section class="py-5" style="background:#FFF5F8;">
    <div class="ss-container">
        <div class="ss-sec-head">
            <div class="ss-sec-eyebrow">{{ $ss['gallery_badge'] ?? 'OUR GALLERY' }}</div>
            <h2 class="ss-sec-title">{{ $ss['gallery_title'] ?? 'Moments of Beauty' }}</h2>
        </div>
        <div class="ss-slider-wrap">
            <button type="button" class="ss-slide-arrow prev" onclick="ssSlideTrack('ssGalleryTrack', -1)"><i class="fa-solid fa-arrow-left"></i></button>
            <div class="ss-slider-track" id="ssGalleryTrack">
                @foreach($gallery as $gal)
                    @php
                        $gImgRaw = trim((string)($gal['image'] ?? 'assets/website_builder/Templates/Salon_spa/gallery_hairstyle.jpg'));
                        $gImgUrl = str_starts_with($gImgRaw, 'http') ? $gImgRaw : asset($gImgRaw);
                    @endphp
                    <div class="ss-gallery-card">
                        <img src="{{ $gImgUrl }}" alt="{{ $gal['title'] ?? 'Gallery' }}">
                    </div>
                @endforeach
            </div>
            <button type="button" class="ss-slide-arrow next" onclick="ssSlideTrack('ssGalleryTrack', 1)"><i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </div>
</section>

<!-- 6. TESTIMONIALS (What Our Clients Say) -->
<section class="py-5" style="background:linear-gradient(180deg, #FDEFF4 0%, #FFF7FA 100%);">
    <div class="ss-container">
        <div class="ss-sec-head">
            <div class="ss-sec-eyebrow">TESTIMONIALS</div>
            <h2 class="ss-sec-title">What Our Clients Say</h2>
        </div>
        <div class="ss-slider-wrap">
            <button type="button" class="ss-slide-arrow prev" onclick="ssSlideTrack('ssTestiTrack', -1)"><i class="fa-solid fa-arrow-left"></i></button>
            <div class="ss-slider-track" id="ssTestiTrack">
                @foreach($testimonials as $tm)
                    @php
                        $tImgRaw = trim((string)($tm['avatar'] ?? ($tm['image'] ?? 'assets/website_builder/Templates/Salon_spa/svc_hair.jpg')));
                        $tImgUrl = str_starts_with($tImgRaw, 'http') ? $tImgRaw : asset($tImgRaw);
                        $tQuote = $tm['quote'] ?? ($tm['comment'] ?? ($tm['description'] ?? ''));
                    @endphp
                    <div class="ss-testi-card">
                        <img src="{{ $tImgUrl }}" alt="{{ $tm['name'] ?? 'Client' }}" class="ss-testi-avatar">
                        <div>
                            <p class="mb-2 text-muted" style="font-size:13px; line-height:1.5;">"{{ $tQuote }}"</p>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <strong style="font-size:13.5px; color:var(--ss-plum);">{{ $tm['name'] ?? '' }}</strong>
                                <span class="ss-stars">
                                    @for($s = 0; $s < (int)($tm['rating'] ?? 5); $s++)<i class="fa-solid fa-star"></i>@endfor
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" class="ss-slide-arrow next" onclick="ssSlideTrack('ssTestiTrack', 1)"><i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
let ssHeroIdx = 0;
let ssHeroTimer = null;
function ssHeroGo(idx) {
    const track = document.getElementById('ssHeroTrack');
    const slides = document.querySelectorAll('#ssHeroSlider .ss-hero-slide');
    const dots = document.querySelectorAll('#ssHeroSlider .ss-hero-dot');
    if (!slides.length) return;
    ssHeroIdx = (idx + slides.length) % slides.length;
    if (track) track.style.transform = 'translateX(-' + (ssHeroIdx * 100) + '%)';
    dots.forEach((d, i) => d.classList.toggle('active', i === ssHeroIdx));
}
function ssHeroRestartTimer() {
    if (ssHeroTimer) clearInterval(ssHeroTimer);
    ssHeroTimer = setInterval(() => {
        const slides = document.querySelectorAll('#ssHeroSlider .ss-hero-slide');
        if (slides.length > 1) ssHeroGo(ssHeroIdx + 1);
    }, 4500);
}
(function() {
    const slider = document.getElementById('ssHeroSlider');
    if (!slider) return;
    ssHeroRestartTimer();
    let startX = 0, dragging = false;
    slider.addEventListener('touchstart', (e) => { if (e.touches?.length) { startX = e.touches[0].clientX; dragging = true; } }, { passive: true });
    slider.addEventListener('touchend', (e) => {
        if (!dragging || !e.changedTouches?.length) return;
        const diff = e.changedTouches[0].clientX - startX;
        dragging = false;
        if (Math.abs(diff) >= 40) { ssHeroGo(ssHeroIdx + (diff < 0 ? 1 : -1)); ssHeroRestartTimer(); }
    }, { passive: true });
    slider.addEventListener('dragstart', (e) => e.preventDefault());
    slider.addEventListener('mousedown', (e) => { if (e.button === 0 && !e.target.closest('a,button')) { startX = e.clientX; dragging = true; } });
    window.addEventListener('mouseup', (e) => {
        if (!dragging) return;
        const diff = e.clientX - startX;
        dragging = false;
        if (Math.abs(diff) >= 30) { ssHeroGo(ssHeroIdx + (diff < 0 ? 1 : -1)); ssHeroRestartTimer(); }
    });

    document.querySelectorAll('.ss-slider-track, .ss-services-grid, .ss-packages-grid').forEach((el) => {
        let isDown = false, startScrollX = 0, scrollLeft = 0;
        el.addEventListener('mousedown', (e) => {
            if (e.button !== 0 || e.target.closest('a,button')) return;
            isDown = true;
            startScrollX = e.pageX - el.offsetLeft;
            scrollLeft = el.scrollLeft;
        });
        window.addEventListener('mouseup', () => { isDown = false; });
        el.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - el.offsetLeft;
            el.scrollLeft = scrollLeft - (x - startScrollX);
        });
    });
})();

function ssSlideTrack(id, dir) {
    const el = document.getElementById(id);
    if (!el) return;
    el.scrollBy({ left: dir * Math.max(260, Math.round(el.clientWidth * 0.7)), behavior: 'smooth' });
}

function ssTogglePkgReadMore(idx, btn) {
    const el = document.getElementById('ssPkgSub_' + idx);
    if (!el) return;
    const isClamped = el.classList.toggle('clamped');
    btn.textContent = isClamped ? 'Read More' : 'Show Less';
}

document.querySelectorAll('.ss-hero-highlights').forEach(function(bar) {
    let paused = false;
    bar.addEventListener('touchstart', function() { paused = true; }, { passive: true });
    bar.addEventListener('touchend', function() { setTimeout(function() { paused = false; }, 3500); }, { passive: true });
    setInterval(function() {
        if (paused || window.innerWidth >= 768 || bar.scrollWidth <= bar.clientWidth + 4) return;
        const item = bar.querySelector('.ss-hl-item');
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
