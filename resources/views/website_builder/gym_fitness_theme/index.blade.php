@extends('website_builder.gym_fitness_theme.layout')

@section('content')
@php
    $gfDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createGymFitnessDefaultInstance()->gym_fitness_data;
    $gf = array_merge($gfDefaults, \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->gym_fitness_data ?? []));

    $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
    $baseSub = !empty($subdomain) ? $subdomain : null;
    $servicesUrl = $isCustomDom ? url('/services') : ($baseSub ? route('website-builder.subdomain.services', ['subdomain' => $baseSub]) : route('website-builder.templates.gym_fitness.services'));
    $classesUrl  = $isCustomDom ? url('/portfolio') : ($baseSub ? route('website-builder.subdomain.portfolio', ['subdomain' => $baseSub]) : route('website-builder.templates.gym_fitness.portfolio'));
    $aboutUrl    = $isCustomDom ? url('/about') : ($baseSub ? route('website-builder.subdomain.about', ['subdomain' => $baseSub]) : route('website-builder.templates.gym_fitness.about'));
    $blogsUrl    = $isCustomDom ? url('/blogs') : ($baseSub ? route('website-builder.subdomain.blogs', ['subdomain' => $baseSub]) : route('website-builder.templates.gym_fitness.blogs'));

    $heroSlides = !empty($gf['hero_slides']) && is_array($gf['hero_slides']) ? $gf['hero_slides'] : ($gfDefaults['hero_slides'] ?? []);
    $stats = !empty($agency->stats_data) && is_array($agency->stats_data) ? $agency->stats_data : \App\Models\WebsiteBuilder\WbAgencySetting::createGymFitnessDefaultInstance()->stats_data;
    $services = !empty($agency->services_data) && is_array($agency->services_data) ? $agency->services_data : \App\Models\WebsiteBuilder\WbAgencySetting::createGymFitnessDefaultInstance()->services_data;
    $trainers = !empty($agency->team_members_data) && is_array($agency->team_members_data) ? $agency->team_members_data : \App\Models\WebsiteBuilder\WbAgencySetting::createGymFitnessDefaultInstance()->team_members_data;
    $classes = !empty($gf['classes']) && is_array($gf['classes']) ? $gf['classes'] : ($gfDefaults['classes'] ?? []);
    $plans = !empty($gf['plans']) && is_array($gf['plans']) ? $gf['plans'] : ($gfDefaults['plans'] ?? []);
    $testimonials = !empty($agency->testimonials_data) && is_array($agency->testimonials_data) ? $agency->testimonials_data : \App\Models\WebsiteBuilder\WbAgencySetting::createGymFitnessDefaultInstance()->testimonials_data;
    $blogs = !empty($agency->blogs_data) && is_array($agency->blogs_data) ? $agency->blogs_data : \App\Models\WebsiteBuilder\WbAgencySetting::createGymFitnessDefaultInstance()->blogs_data;

    $aboutImgRaw = trim((string)($gf['about_image'] ?? 'https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?q=80&w=900&auto=format&fit=crop'));
    $aboutImg = str_starts_with($aboutImgRaw, 'http') ? $aboutImgRaw : asset(ltrim($aboutImgRaw, '/'));

    $testiImgRaw = trim((string)($gf['testimonial_banner_image'] ?? 'https://images.unsplash.com/photo-1594381898411-846e7d193883?q=80&w=700&auto=format&fit=crop'));
    $testiImg = str_starts_with($testiImgRaw, 'http') ? $testiImgRaw : asset(ltrim($testiImgRaw, '/'));
@endphp

<!-- 1. HERO BANNER SLIDER -->
<section class="gf-hero-wrap">
    <div class="gf-hero-slider" id="gfHeroSlider">
        @foreach($heroSlides as $sIdx => $slide)
            @php
                $sImgRaw = trim((string)($slide['image'] ?? 'assets/website_builder/Templates/Gym_fitness/hero_fitness.jpg'));
                $sImgUrl = str_replace(' ', '%20', str_starts_with($sImgRaw, 'http') ? $sImgRaw : asset(ltrim($sImgRaw, '/')));
                $rawTitle = (string)($slide['title'] ?? "Transform Your\nFitness Journey");
                $titleLines = preg_split('/\r?\n/', $rawTitle, 2);
            @endphp
            <div class="gf-hero-slide {{ $sIdx === 0 ? 'active' : '' }}" style="background-image:url('{{ $sImgUrl }}');">
                <div class="gf-container gf-hero-inner">
                    <div class="gf-hero-content">
                        <div class="gf-hero-pill">
                            <i class="fa-solid fa-bolt" style="color:var(--gf-lime-dark);"></i>
                            <span>{{ $slide['eyebrow'] ?? 'Stronger. Healthier. Happier.' }}</span>
                        </div>
                        <h1 class="gf-hero-title">
                            {{ $titleLines[0] ?? 'Transform Your' }}
                            @if(!empty($titleLines[1]))
                                <br><span class="gf-lime-text">{{ $titleLines[1] }}</span>
                            @endif
                        </h1>
                        <p class="gf-hero-sub">{{ $slide['subtitle'] ?? '' }}</p>
                        <div class="gf-hero-btns">
                            <button type="button" class="gf-btn-lime" onclick="gfOpenJoinModal('7-Day Free Trial')">
                                {{ $slide['btn_text'] ?? 'Start Free Trial' }} <i class="fa-solid fa-arrow-right"></i>
                            </button>
                            <a href="{{ $gf['about_video_url'] ?? '#about-fitzone' }}" class="gf-btn-outline">
                                <i class="fa-solid fa-circle-play"></i> {{ $slide['secondary_btn_text'] ?? 'Watch Video' }}
                            </a>
                        </div>
                        <div class="gf-hero-stats">
                            @foreach(array_slice($stats, 0, 3) as $st)
                                <div class="gf-hero-stat">
                                    <span class="gf-hero-stat-icon"><i class="fa-solid {{ $st['icon'] ?? 'fa-star' }}"></i></span>
                                    <div>
                                        <strong>{{ $st['number'] ?? '' }}</strong>
                                        <small>{{ $st['label'] ?? '' }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @if(!empty($slide['accent_text']))
                        <div class="gf-hero-accent d-none d-lg-block">
                            @php $accLines = preg_split('/\r?\n/', $slide['accent_text'], 2); @endphp
                            {{ $accLines[0] ?? 'Your Fitness' }}
                            @if(!empty($accLines[1]))<span>{{ $accLines[1] }}</span>@endif
                        </div>
                    @endif
                </div>
            </div>
        @endforeach

        @if(count($heroSlides) > 1)
            <button type="button" class="gf-hero-arrow prev" onclick="gfHeroStep(-1)" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="gf-hero-arrow next" onclick="gfHeroStep(1)" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
            <div class="gf-hero-dots">
                @foreach($heroSlides as $sIdx => $slide)
                    <button type="button" class="gf-hero-dot {{ $sIdx === 0 ? 'active' : '' }}" onclick="gfHeroGo({{ $sIdx }})"></button>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- 2. WHAT WE OFFER (SERVICES STRIP) -->
<section class="gf-services-section">
    <div class="gf-container">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <div>
                <div class="gf-eyebrow">{{ $agency->services_badge ?? 'Our Services' }}</div>
                <h2 class="gf-sec-title">{{ $agency->services_title ?? 'What We Offer' }}</h2>
                <p class="gf-sec-sub">{{ $agency->services_subtitle ?? 'Explore our wide range of fitness services designed for all fitness levels and goals.' }}</p>
            </div>
            <a href="{{ $servicesUrl }}" class="text-decoration-none fw-bold small" style="color:var(--gf-lime-dark);">
                View All Services <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="gf-services-grid">
            @foreach($services as $svc)
                <a href="{{ $servicesUrl }}" class="gf-svc-card">
                    <span class="gf-svc-icon"><i class="fa-solid {{ $svc['icon'] ?? 'fa-dumbbell' }}"></i></span>
                    <h3 class="gf-svc-title">{{ $svc['title'] ?? '' }}</h3>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 3. ABOUT FITZONE + STATS -->
<section class="gf-about-section" id="about-fitzone">
    <div class="gf-container">
        <div class="gf-about-layout">
            <div class="gf-about-dark-card">
                <div class="gf-about-media">
                    <img src="{{ $aboutImg }}" alt="About FitZone">
                    <a href="{{ $gf['about_video_url'] ?? '#classes' }}" class="gf-play-btn" aria-label="Play Video">
                        <i class="fa-solid fa-play"></i>
                    </a>
                </div>
                <div class="gf-about-content">
                    <div class="small fw-bold text-uppercase mb-2" style="color:var(--gf-lime); letter-spacing:0.08em;">
                        {{ $gf['about_eyebrow'] ?? 'ABOUT FITZONE' }}
                    </div>
                    <h2 class="fw-extrabold mb-2" style="font-size:clamp(22px, 2.4vw, 28px); line-height:1.18;">
                        {!! nl2br(e($gf['about_title'] ?? "More Than a Gym\nIt's a Lifestyle")) !!}
                    </h2>
                    <p class="small mb-4" style="color:rgba(255,255,255,0.78); line-height:1.6;">
                        {{ $gf['about_desc'] ?? ($agency->story_text ?? '') }}
                    </p>
                    <div>
                        <a href="{{ $aboutUrl }}" class="gf-btn-lime">
                            {{ $gf['about_btn_text'] ?? 'Learn More' }} <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="gf-about-stats-col">
                @foreach(array_slice($stats, 0, 3) as $st)
                    <div class="gf-side-stat">
                        <span class="gf-side-stat-icon"><i class="fa-solid {{ $st['icon'] ?? 'fa-star' }}"></i></span>
                        <div>
                            <strong>{{ $st['number'] ?? '' }}</strong>
                            <span>{{ $st['label'] ?? '' }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- 4. OUR EXPERT TRAINERS -->
<section class="gf-split-section" id="trainers">
    <div class="gf-container">
        <div class="gf-split-row">
            <div>
                <h2 class="gf-sec-title">{{ $gf['trainers_title'] ?? 'Our Expert Trainers' }}</h2>
                <p class="gf-sec-sub mb-3">{{ $gf['trainers_subtitle'] ?? 'Train with the best. Achieve more together.' }}</p>
                <a href="{{ $aboutUrl }}#trainers" class="gf-btn-lime">
                    {{ $gf['trainers_btn_text'] ?? 'Meet Our Trainers' }} <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            <div class="gf-hscroll-grid">
                @foreach($trainers as $tr)
                    @php
                        $trImgRaw = trim((string)($tr['image'] ?? 'https://images.unsplash.com/photo-1594381898411-846e7d193883?q=80&w=600'));
                        $trImgUrl = str_starts_with($trImgRaw, 'http') ? $trImgRaw : asset(ltrim($trImgRaw, '/'));
                    @endphp
                    <div class="gf-trainer-card">
                        <img src="{{ $trImgUrl }}" alt="{{ $tr['name'] ?? 'Trainer' }}" class="gf-trainer-img">
                        <div class="gf-trainer-body">
                            <h3 class="gf-trainer-name">{{ $tr['name'] ?? '' }}</h3>
                            <p class="gf-trainer-role">{{ $tr['role'] ?? '' }}</p>
                            <div class="gf-trainer-socials">
                                <a href="{{ $tr['facebook'] ?? '#' }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                                <a href="{{ $tr['instagram'] ?? '#' }}" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                                <a href="{{ $tr['youtube'] ?? '#' }}" target="_blank"><i class="fa-brands fa-youtube"></i></a>
                                <a href="{{ $tr['linkedin'] ?? '#' }}" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- 5. FITNESS CLASSES -->
<section class="gf-split-section" id="classes" style="background:#FFFFFF;">
    <div class="gf-container">
        <div class="gf-split-row">
            <div>
                <h2 class="gf-sec-title">{{ $gf['classes_title'] ?? 'Fitness Classes' }}</h2>
                <p class="gf-sec-sub mb-3">{{ $gf['classes_subtitle'] ?? 'Choose from a variety of classes designed for all fitness levels.' }}</p>
                <a href="{{ $classesUrl }}" class="gf-btn-lime">
                    {{ $gf['classes_btn_text'] ?? 'View All Classes' }} <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            <div class="gf-hscroll-grid">
                @foreach($classes as $cls)
                    @php
                        $cImgRaw = trim((string)($cls['image'] ?? 'assets/website_builder/Templates/Gym_fitness/class_strength.jpg'));
                        $cImgUrl = str_starts_with($cImgRaw, 'http') ? $cImgRaw : asset(ltrim($cImgRaw, '/'));
                    @endphp
                    <a href="{{ $classesUrl }}" class="gf-class-card">
                        <img src="{{ $cImgUrl }}" alt="{{ $cls['title'] ?? 'Class' }}">
                        <div class="gf-class-overlay">
                            <span class="gf-class-title">{{ $cls['title'] ?? '' }}</span>
                            <span class="gf-class-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- 6. PRICING PLANS + TESTIMONIALS -->
<section class="gf-pricing-testi-section" id="pricing">
    <div class="gf-container">
        <div class="gf-pt-grid">
            <div>
                <h2 class="gf-sec-title">{{ $gf['pricing_title'] ?? 'Our Pricing Plans' }}</h2>
                <p class="gf-sec-sub">{{ $gf['pricing_subtitle'] ?? 'Flexible plans to fit your fitness goals.' }}</p>
                <div class="gf-toggle-pill">
                    <button type="button" class="gf-toggle-btn active" id="gfMonthlyBtn" onclick="gfSetBilling('monthly')">Monthly</button>
                    <button type="button" class="gf-toggle-btn" id="gfYearlyBtn" onclick="gfSetBilling('yearly')">Yearly <span class="ms-1 text-success">({{ $gf['pricing_save_badge'] ?? 'Save 20%' }})</span></button>
                </div>

                <div class="gf-plans-row">
                    @foreach($plans as $pl)
                        @php
                            $isPop = !empty($pl['is_popular']);
                            $feats = array_filter(array_map('trim', preg_split('/\r?\n/', (string)($pl['features'] ?? ''))));
                        @endphp
                        <div class="gf-plan-card {{ $isPop ? 'popular' : '' }}">
                            @if($isPop)
                                <span class="gf-popular-badge">{{ $pl['popular_badge'] ?: 'Most Popular' }}</span>
                            @endif
                            <div>
                                <div class="fw-bold fs-6 text-dark">{{ $pl['name'] ?? '' }}</div>
                                <div class="small text-muted">{{ $pl['tagline'] ?? '' }}</div>
                                <div class="gf-plan-price">
                                    <span class="gf-price-val" data-monthly="{{ $pl['monthly_price'] ?? '$29' }}" data-yearly="{{ $pl['yearly_price'] ?? '$23' }}">{{ $pl['monthly_price'] ?? '$29' }}</span>
                                    <small>/month</small>
                                </div>
                                <ul class="gf-plan-features">
                                    @foreach($feats as $ft)
                                        <li><i class="fa-solid fa-check"></i>{{ $ft }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <button type="button" class="{{ $isPop ? 'gf-btn-lime' : 'gf-btn-outline' }} w-100 py-2" onclick="gfOpenJoinModal('{{ addslashes($pl['name'] ?? '') }}')">
                                {{ $pl['btn_text'] ?? 'Get Started' }}
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="gf-testi-panel">
                <div>
                    <h2 class="gf-sec-title">{{ $gf['testimonials_title'] ?? 'What Our Members Say' }}</h2>
                    <p class="gf-sec-sub mb-3">{{ $gf['testimonials_subtitle'] ?? 'Real people. Real results.' }}</p>

                    <div id="gfTestiWrap">
                        @foreach($testimonials as $tIdx => $tm)
                            @php
                                $avRaw = trim((string)($tm['avatar'] ?? ($tm['image'] ?? '')));
                                $avUrl = $avRaw ? (str_starts_with($avRaw, 'http') ? $avRaw : asset(ltrim($avRaw, '/'))) : 'https://ui-avatars.com/api/?name=' . urlencode($tm['name'] ?? 'Member');
                            @endphp
                            <div class="gf-testi-slide {{ $tIdx === 0 ? 'active' : '' }}">
                                <div class="p-3 rounded-4 bg-light border mb-3">
                                    <i class="fa-solid fa-quote-left me-1" style="color:var(--gf-lime-dark);"></i>
                                    <span class="small text-dark fw-medium">"{{ $tm['quote'] ?? ($tm['comment'] ?? '') }}"</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $avUrl }}" alt="{{ $tm['name'] ?? '' }}" class="rounded-circle" style="width:42px; height:42px; object-fit:cover;">
                                    <div>
                                        <div class="fw-bold small text-dark">{{ $tm['name'] ?? '' }}</div>
                                        <div class="text-muted" style="font-size:11.5px;">{{ $tm['role'] ?? 'Member' }}</div>
                                    </div>
                                    <div class="gf-stars ms-auto">
                                        @for($s = 0; $s < (int)($tm['rating'] ?? 5); $s++)<i class="fa-solid fa-star"></i>@endfor
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-3 pt-2 border-top">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle" onclick="gfTestiStep(-1)"><i class="fa-solid fa-chevron-left"></i></button>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle" onclick="gfTestiStep(1)"><i class="fa-solid fa-chevron-right"></i></button>
                    </div>
                    <img src="{{ $testiImg }}" alt="Happy Member" class="rounded-3 d-none d-sm-block" style="width:92px; height:64px; object-fit:cover;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. LATEST BLOG & TIPS -->
<section class="gf-blog-section">
    <div class="gf-container">
        <div class="gf-split-row">
            <div>
                <h2 class="gf-sec-title">{{ $gf['blog_title'] ?? 'Latest Blog & Tips' }}</h2>
                <p class="gf-sec-sub mb-3">{{ $gf['blog_subtitle'] ?? 'Stay informed with expert tips and fitness advice.' }}</p>
                <a href="{{ $blogsUrl }}" class="gf-btn-lime">
                    {{ $gf['blog_btn_text'] ?? 'View All Blogs' }} <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            <div class="gf-hscroll-grid">
                @foreach($blogs as $bIdx => $bl)
                    @php
                        $bId = $bl['id'] ?? ($bIdx + 1);
                        $bUrl = $isCustomDom ? url('/blog/' . $bId) : ($baseSub ? route('website-builder.subdomain.blog', ['subdomain' => $baseSub, 'id' => $bId]) : route('website-builder.templates.gym_fitness.blog', ['id' => $bId]));
                        $bImgRaw = trim((string)($bl['image'] ?? 'https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=700'));
                        $bImgUrl = str_starts_with($bImgRaw, 'http') ? $bImgRaw : asset(ltrim($bImgRaw, '/'));
                    @endphp
                    <a href="{{ $bUrl }}" class="gf-blog-card">
                        <img src="{{ $bImgUrl }}" alt="{{ $bl['title'] ?? 'Blog' }}" class="gf-blog-img">
                        <div>
                            <div class="text-muted mb-1" style="font-size:11px;"><i class="fa-regular fa-calendar me-1" style="color:var(--gf-lime-dark);"></i>{{ $bl['date'] ?? '' }}</div>
                            <h3 class="fw-bold text-dark mb-2" style="font-size:14px; line-height:1.35;">{{ \Illuminate\Support\Str::limit($bl['title'] ?? '', 52) }}</h3>
                            <span class="fw-bold" style="font-size:12px; color:var(--gf-lime-dark);">Read More <i class="fa-solid fa-arrow-right ms-1"></i></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
let gfHeroIdx = 0;
const gfHeroSlides = document.querySelectorAll('#gfHeroSlider .gf-hero-slide');
const gfHeroDots = document.querySelectorAll('#gfHeroSlider .gf-hero-dot');
function gfHeroGo(i) {
    if (!gfHeroSlides.length) return;
    gfHeroIdx = (i + gfHeroSlides.length) % gfHeroSlides.length;
    gfHeroSlides.forEach((s, idx) => s.classList.toggle('active', idx === gfHeroIdx));
    gfHeroDots.forEach((d, idx) => d.classList.toggle('active', idx === gfHeroIdx));
}
function gfHeroStep(dir) { gfHeroGo(gfHeroIdx + dir); }
if (gfHeroSlides.length > 1) {
    setInterval(() => gfHeroStep(1), 5500);
}

let gfTestiIdx = 0;
const gfTestiSlides = document.querySelectorAll('#gfTestiWrap .gf-testi-slide');
function gfTestiStep(dir) {
    if (!gfTestiSlides.length) return;
    gfTestiIdx = (gfTestiIdx + dir + gfTestiSlides.length) % gfTestiSlides.length;
    gfTestiSlides.forEach((s, idx) => s.classList.toggle('active', idx === gfTestiIdx));
}

function gfSetBilling(mode) {
    document.getElementById('gfMonthlyBtn')?.classList.toggle('active', mode === 'monthly');
    document.getElementById('gfYearlyBtn')?.classList.toggle('active', mode === 'yearly');
    document.querySelectorAll('.gf-price-val').forEach(function(el) {
        el.textContent = mode === 'yearly' ? (el.dataset.yearly || el.dataset.monthly) : el.dataset.monthly;
    });
}
</script>
@endsection
