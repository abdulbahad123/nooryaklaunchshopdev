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

    $aboutImgRaw = trim((string)($gf['about_image'] ?? 'assets/website_builder/Templates/Gym_fitness/Focused Dumbbell Curl in Modern Gym.png'));
    $aboutImg = str_replace(' ', '%20', str_starts_with($aboutImgRaw, 'http') ? $aboutImgRaw : asset(ltrim($aboutImgRaw, '/')));

    $testiImgRaw = trim((string)($gf['testimonial_banner_image'] ?? 'assets/website_builder/Templates/Gym_fitness/Athletic Woman Curling Dumbbells in a Green Gym Setting.png'));
    $testiImg = str_replace(' ', '%20', str_starts_with($testiImgRaw, 'http') ? $testiImgRaw : asset(ltrim($testiImgRaw, '/')));
@endphp

<!-- 1. HERO BANNER SLIDER -->
<section class="gf-hero-wrap">
    <style>
        .gf-hero-slide { background-image: var(--gf-bg-mobile) !important; position: relative; }
        @media (max-width: 991px) {
            .gf-hero-slide { background-size: cover !important; background-position: center center !important; }
            .gf-hero-slide::before {
                content: '';
                position: absolute;
                inset: 0;
                z-index: 1;
                pointer-events: none;
                background: linear-gradient(90deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.85) 56%, rgba(255, 255, 255, 0.08) 100%);
            }
            .gf-hero-inner { position: relative; z-index: 2; }
        }
        @media (min-width: 768px) {
            .gf-hero-slide { background-image: var(--gf-bg-desktop) !important; }
        }
    </style>
    <div class="gf-hero-slider" id="gfHeroSlider">
        @foreach($heroSlides as $sIdx => $slide)
            @php
                $sImgRaw = trim((string)($slide['image'] ?? 'assets/website_builder/Templates/Gym_fitness/hero_fitness.jpg'));
                $sImgUrl = str_replace(' ', '%20', str_starts_with($sImgRaw, 'http') ? $sImgRaw : asset(ltrim($sImgRaw, '/')));
                $mImgRaw = \App\Models\WebsiteBuilder\WbAgencySetting::resolveMobileHeroImage($sImgRaw, $slide['mobile_image'] ?? null);
                $mImgUrl = str_replace(' ', '%20', str_starts_with($mImgRaw, 'http') ? $mImgRaw : asset(ltrim($mImgRaw, '/')));
                $rawTitle = (string)($slide['title'] ?? "Transform Your\nFitness Journey");
                $titleLines = preg_split('/\r?\n/', $rawTitle, 2);
            @endphp
            <div class="gf-hero-slide {{ $sIdx === 0 ? 'active' : '' }}" style="--gf-bg-desktop:url('{{ $sImgUrl }}');--gf-bg-mobile:url('{{ $mImgUrl }}');">
                <div class="gf-container gf-hero-inner">
                    <div class="gf-hero-content">
                        <div class="gf-hero-pill">
                            <i class="fa-solid fa-dumbbell" style="color:var(--gf-lime-dark);"></i>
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

<!-- 2. OUR SERVICES (5 PER ROW) -->
<section class="gf-services-section">
    <div class="gf-container">
        <div class="gf-head-row">
            <div>
                <h2 class="gf-sec-title gf-title-line">{{ $agency->services_title ?? 'Our Services' }}</h2>
                <p class="gf-sec-sub">{{ $agency->services_subtitle ?? 'Everything you need for a healthier, stronger you.' }}</p>
            </div>
            <a href="{{ $servicesUrl }}" class="gf-btn-outline py-2 px-3" style="font-size:12.5px;">
                View All Services <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="position-relative">
            @if(count($services) > 5)
                <button type="button" class="btn btn-light rounded-circle shadow border position-absolute top-50 start-0 translate-middle-y d-none d-lg-flex align-items-center justify-content-center" style="width:40px;height:40px;left:-16px;z-index:10;color:#66BB1A;" onclick="gfSlideTrack('gfServicesTrack', -1)" aria-label="Previous services">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
            @endif
            <div class="gf-services-grid" id="gfServicesTrack">
                @foreach($services as $svc)
                    <a href="{{ $servicesUrl }}" class="gf-svc-card">
                        <span class="gf-svc-icon"><i class="fa-solid {{ $svc['icon'] ?? 'fa-dumbbell' }}"></i></span>
                        <h3 class="gf-svc-title">{{ $svc['title'] ?? '' }}</h3>
                        <p class="gf-svc-desc">{{ $svc['desc'] ?? ($svc['description'] ?? '') }}</p>
                    </a>
                @endforeach
            </div>
            @if(count($services) > 5)
                <button type="button" class="btn btn-light rounded-circle shadow border position-absolute top-50 end-0 translate-middle-y d-none d-lg-flex align-items-center justify-content-center" style="width:40px;height:40px;right:-16px;z-index:10;color:#66BB1A;" onclick="gfSlideTrack('gfServicesTrack', 1)" aria-label="Next services">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            @endif
        </div>
    </div>
</section>

<!-- 3. 3-COLUMN ABOUT FITZONE + VIDEO PROMO -->
<section class="gf-about-section" id="about-fitzone">
    <div class="gf-container">
        <div class="gf-about-3col">
            <div class="gf-about-photo-wrap">
                <img src="{{ $aboutImg }}" alt="About FitZone" class="gf-about-photo">
                <div class="gf-exp-badge">
                    <strong>20+</strong>
                    <small>Years of Experience</small>
                </div>
            </div>

            <div>
                <span class="gf-about-pill">{{ $gf['about_eyebrow'] ?? 'About FitZone' }}</span>
                <h2 class="gf-sec-title mb-2" style="font-size:clamp(24px, 2.8vw, 31px);">
                    @php $abLines = preg_split('/\r?\n/', (string)($gf['about_title'] ?? "More Than a Gym\nIt's a Lifestyle"), 2); @endphp
                    {{ $abLines[0] ?? 'More Than a Gym' }}
                    @if(!empty($abLines[1]))<br><span style="color:var(--gf-lime);">{{ $abLines[1] }}</span>@endif
                </h2>
                <p class="small text-muted mb-2" style="line-height:1.65;">{{ $gf['about_desc'] ?? ($agency->story_text ?? '') }}</p>
                <ul class="gf-about-checks">
                    <li><i class="fa-solid fa-circle-check"></i> Modern Equipment</li>
                    <li><i class="fa-solid fa-circle-check"></i> Expert Trainers</li>
                    <li><i class="fa-solid fa-circle-check"></i> Supportive Community</li>
                </ul>
                <a href="{{ $aboutUrl }}" class="gf-btn-lime">
                    {{ $gf['about_btn_text'] ?? 'Learn More' }} <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="gf-video-promo-card">
                <img src="{{ $testiImg }}" alt="Your Health Our Priority">
                <div style="position:relative; z-index:2; max-width:56%;">
                    <h3 class="fw-black text-dark mb-0" style="font-size:20px; line-height:1.2;">Your Health<br>Our Priority</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. OUR EXPERT TRAINERS (5 PER ROW) -->
<section class="gf-section-pad" id="trainers">
    <div class="gf-container">
        <div class="gf-head-row">
            <div>
                <h2 class="gf-sec-title gf-title-line">{{ $gf['trainers_title'] ?? 'Our Expert Trainers' }}</h2>
                <p class="gf-sec-sub">{{ $gf['trainers_subtitle'] ?? 'Learn from the best. Train with the best.' }}</p>
            </div>
            <a href="{{ $aboutUrl }}#trainers" class="gf-btn-outline py-2 px-3" style="font-size:12.5px;">
                {{ $gf['trainers_btn_text'] ?? 'View All Trainers' }} <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="position-relative">
            @if(count($trainers) > 5)
                <button type="button" class="btn btn-light rounded-circle shadow border position-absolute top-50 start-0 translate-middle-y d-none d-lg-flex align-items-center justify-content-center" style="width:40px;height:40px;left:-16px;z-index:10;color:#66BB1A;" onclick="gfSlideTrack('gfTrainersTrack', -1)" aria-label="Previous trainers">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
            @endif
            <div class="gf-hscroll-5" id="gfTrainersTrack">
                @foreach($trainers as $tr)
                    @php
                        $trImgRaw = trim((string)($tr['image'] ?? 'assets/website_builder/Templates/Gym_fitness/trainer_1.jpg'));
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
            @if(count($trainers) > 5)
                <button type="button" class="btn btn-light rounded-circle shadow border position-absolute top-50 end-0 translate-middle-y d-none d-lg-flex align-items-center justify-content-center" style="width:40px;height:40px;right:-16px;z-index:10;color:#66BB1A;" onclick="gfSlideTrack('gfTrainersTrack', 1)" aria-label="Next trainers">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            @endif
        </div>
    </div>
</section>

<!-- 5. OUR FITNESS CLASSES (5 PER ROW) -->
<section class="gf-section-pad" id="classes">
    <div class="gf-container">
        <div class="gf-head-row">
            <div>
                <h2 class="gf-sec-title gf-title-line">{{ $gf['classes_title'] ?? 'Our Fitness Classes' }}</h2>
                <p class="gf-sec-sub">{{ $gf['classes_subtitle'] ?? 'Choose from a variety of classes designed for all fitness levels.' }}</p>
            </div>
            <a href="{{ $classesUrl }}" class="gf-btn-outline py-2 px-3" style="font-size:12.5px;">
                {{ $gf['classes_btn_text'] ?? 'View All Classes' }} <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="position-relative">
            @if(count($classes) > 5)
                <button type="button" class="btn btn-light rounded-circle shadow border position-absolute top-50 start-0 translate-middle-y d-none d-lg-flex align-items-center justify-content-center" style="width:40px;height:40px;left:-16px;z-index:10;color:#66BB1A;" onclick="gfSlideTrack('gfClassesTrack', -1)" aria-label="Previous classes">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
            @endif
            <div class="gf-hscroll-5" id="gfClassesTrack">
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
            @if(count($classes) > 5)
                <button type="button" class="btn btn-light rounded-circle shadow border position-absolute top-50 end-0 translate-middle-y d-none d-lg-flex align-items-center justify-content-center" style="width:40px;height:40px;right:-16px;z-index:10;color:#66BB1A;" onclick="gfSlideTrack('gfClassesTrack', 1)" aria-label="Next classes">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            @endif
        </div>
    </div>
</section>

<!-- 6. OUR PRICING PLANS (MINT SHELL) -->
<section class="gf-pricing-section" id="pricing">
    <div class="gf-container">
        <div class="gf-pricing-shell">
            <div>
                <h2 class="gf-sec-title">{{ $gf['pricing_title'] ?? 'Our Pricing Plans' }}</h2>
                <p class="gf-sec-sub mb-3">{{ $gf['pricing_subtitle'] ?? 'Flexible plans to fit your fitness goals.' }}</p>
                <div class="gf-toggle-pill">
                    <button type="button" class="gf-toggle-btn active" id="gfMonthlyBtn" onclick="gfSetBilling('monthly')">Monthly</button>
                    <button type="button" class="gf-toggle-btn" id="gfYearlyBtn" onclick="gfSetBilling('yearly')">Yearly</button>
                </div>
                <ul class="gf-about-checks mt-1 mb-3">
                    <li><i class="fa-solid fa-circle-check"></i> No Hidden Fees</li>
                    <li><i class="fa-solid fa-circle-check"></i> Cancel Anytime</li>
                    <li><i class="fa-solid fa-circle-check"></i> 24/7 Support</li>
                </ul>
                <button type="button" class="gf-btn-lime" onclick="gfOpenJoinModal('')">
                    Choose Your Plan <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>

            <div class="position-relative" style="min-width:0;">
                @if(count($plans) > 3)
                    <button type="button" class="btn btn-light rounded-circle shadow border position-absolute top-50 start-0 translate-middle-y d-none d-lg-flex align-items-center justify-content-center" style="width:36px;height:36px;left:-14px;z-index:10;color:#66BB1A;" onclick="gfSlideTrack('gfPlansTrack', -1)" aria-label="Previous plans">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                @endif
                <div class="gf-plans-3" id="gfPlansTrack">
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
                                        <span class="gf-price-val" data-monthly="{{ $pl['monthly_price'] ?? '₹1,499' }}" data-yearly="{{ $pl['yearly_price'] ?? '₹1,199' }}">{{ $pl['monthly_price'] ?? '₹1,499' }}</span>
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
                @if(count($plans) > 3)
                    <button type="button" class="btn btn-light rounded-circle shadow border position-absolute top-50 end-0 translate-middle-y d-none d-lg-flex align-items-center justify-content-center" style="width:36px;height:36px;right:-14px;z-index:10;color:#66BB1A;" onclick="gfSlideTrack('gfPlansTrack', 1)" aria-label="Next plans">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                @endif
            </div>

            @php
                $pricingImgRaw = trim((string)($gf['pricing_image'] ?? 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=700&auto=format&fit=crop'));
                $pricingImgUrl = str_replace(' ', '%20', str_starts_with($pricingImgRaw, 'http') ? $pricingImgRaw : asset(ltrim($pricingImgRaw, '/')));
            @endphp
            <div>
                <img src="{{ $pricingImgUrl }}" alt="FitZone Athlete" class="gf-pricing-athlete">
            </div>
        </div>
    </div>
</section>

<!-- 7. WHAT OUR MEMBERS SAY (3-COLUMN SLIDER) -->
<section class="gf-testi-section">
    <div class="gf-container">
        <div class="gf-testi-row">
            <div>
                <h2 class="gf-sec-title">{{ $gf['testimonials_title'] ?? 'What Our Members Say' }}</h2>
                <p class="gf-sec-sub">{{ $gf['testimonials_subtitle'] ?? 'Real stories. Real results.' }}</p>
            </div>
            <div class="gf-testi-slider-box">
                <button type="button" class="btn btn-sm btn-light border rounded-circle d-none d-md-inline-flex" onclick="gfSlideTrack('gfTestiTrack', -1)"><i class="fa-solid fa-chevron-left"></i></button>
                <div class="gf-testi-track" id="gfTestiTrack">
                    @foreach($testimonials as $tm)
                        @php
                            $avRaw = trim((string)($tm['avatar'] ?? ($tm['image'] ?? '')));
                            $avUrl = $avRaw ? (str_starts_with($avRaw, 'http') ? $avRaw : asset(ltrim($avRaw, '/'))) : 'https://ui-avatars.com/api/?name=' . urlencode($tm['name'] ?? 'Member');
                        @endphp
                        <div class="gf-testi-card">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <img src="{{ $avUrl }}" alt="{{ $tm['name'] ?? '' }}" class="rounded-circle" style="width:40px; height:40px; object-fit:cover;">
                                <div>
                                    <div class="gf-stars mb-1">@for($s = 0; $s < (int)($tm['rating'] ?? 5); $s++)<i class="fa-solid fa-star"></i>@endfor</div>
                                    <div class="fw-bold small text-dark">{{ $tm['name'] ?? '' }} <span class="text-success" style="font-size:10px;"><i class="fa-solid fa-circle-check"></i> Verified</span></div>
                                </div>
                            </div>
                            <p class="small text-muted mb-0" style="line-height:1.5;">"{{ $tm['quote'] ?? ($tm['comment'] ?? '') }}"</p>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-sm btn-light border rounded-circle d-none d-md-inline-flex" onclick="gfSlideTrack('gfTestiTrack', 1)"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>
    </div>
</section>

<!-- 8. LATEST BLOG & TIPS + DARK NEWSLETTER CARD -->
<section class="gf-blog-news-section">
    <div class="gf-container">
        <div class="gf-blog-news-grid">
            <div class="d-flex flex-column justify-content-center">
                <h2 class="gf-sec-title">{{ $gf['blog_title'] ?? 'Latest Blog & Tips' }}</h2>
                <p class="gf-sec-sub mb-3">{{ $gf['blog_subtitle'] ?? 'Stay informed with expert tips and fitness advice.' }}</p>
                <div>
                    <a href="{{ $blogsUrl }}" class="gf-btn-lime">
                        {{ $gf['blog_btn_text'] ?? 'View All Blogs' }} <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="gf-blogs-3">
                @foreach($blogs as $bIdx => $bl)
                    @php
                        $bId = $bl['id'] ?? ($bIdx + 1);
                        $bUrl = $isCustomDom ? url('/blog/' . $bId) : ($baseSub ? route('website-builder.subdomain.blog', ['subdomain' => $baseSub, 'id' => $bId]) : route('website-builder.templates.gym_fitness.blog', ['id' => $bId]));
                        $bImgRaw = trim((string)($bl['image'] ?? 'https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=700'));
                        $bImgUrl = str_starts_with($bImgRaw, 'http') ? $bImgRaw : asset(ltrim($bImgRaw, '/'));
                    @endphp
                    <a href="{{ $bUrl }}" class="gf-blog-vcard">
                        <img src="{{ $bImgUrl }}" alt="{{ $bl['title'] ?? 'Blog' }}">
                        <div class="gf-blog-vbody">
                            <div class="text-muted mb-1" style="font-size:11px;"><i class="fa-regular fa-calendar me-1" style="color:var(--gf-lime-dark);"></i>{{ $bl['date'] ?? '' }}</div>
                            <h3 class="fw-bold text-dark mb-0" style="font-size:13.5px; line-height:1.35;">{{ \Illuminate\Support\Str::limit($bl['title'] ?? '', 52) }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="gf-news-dark-card">
                <div class="mb-2"><i class="fa-solid fa-dumbbell fs-3" style="color:var(--gf-lime);"></i></div>
                <h4 class="fw-bold fs-6 mb-1">{{ !empty($gf['newsletter_title']) ? $gf['newsletter_title'] : 'Book Your Fitness Package' }}</h4>
                <p class="small mb-3" style="color:rgba(255,255,255,0.78);">{{ !empty($gf['newsletter_subtitle']) ? $gf['newsletter_subtitle'] : 'Reserve your membership plan or start a 7-day free trial today.' }}</p>
                <button type="button" class="gf-btn-lime w-100 py-2" onclick="gfOpenJoinModal('Premium Plan')">
                    {{ !empty($gf['newsletter_btn_text']) ? $gf['newsletter_btn_text'] : 'Book Package' }} <i class="fa-solid fa-arrow-right ms-1"></i>
                </button>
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
    const heroEl = document.getElementById('gfHeroSlider');
    if (heroEl) {
        let hDown = false, hStartX = 0, hMoved = false;
        heroEl.addEventListener('mousedown', function(e) {
            if (e.target.closest('button, a')) return;
            hDown = true; hMoved = false; hStartX = e.clientX;
        });
        window.addEventListener('mousemove', function(e) {
            if (!hDown) return;
            if (Math.abs(e.clientX - hStartX) > 12) hMoved = true;
        });
        window.addEventListener('mouseup', function(e) {
            if (!hDown) return;
            hDown = false;
            const diff = e.clientX - hStartX;
            if (Math.abs(diff) > 40) {
                gfHeroStep(diff < 0 ? 1 : -1);
            }
        });
        heroEl.addEventListener('touchstart', function(e) {
            if (e.touches && e.touches.length) hStartX = e.touches[0].clientX;
        }, { passive: true });
        heroEl.addEventListener('touchend', function(e) {
            if (!e.changedTouches || !e.changedTouches.length) return;
            const diff = e.changedTouches[0].clientX - hStartX;
            if (Math.abs(diff) > 40) gfHeroStep(diff < 0 ? 1 : -1);
        }, { passive: true });
    }
}

function gfSlideTrack(id, dir) {
    const el = document.getElementById(id);
    if (!el) return;
    el.scrollBy({ left: dir * Math.max(260, Math.round(el.clientWidth * 0.7)), behavior: 'smooth' });
}

function gfSetBilling(mode) {
    document.getElementById('gfMonthlyBtn')?.classList.toggle('active', mode === 'monthly');
    document.getElementById('gfYearlyBtn')?.classList.toggle('active', mode === 'yearly');
    document.querySelectorAll('.gf-price-val').forEach(function(el) {
        el.textContent = mode === 'yearly' ? (el.dataset.yearly || el.dataset.monthly) : el.dataset.monthly;
    });
}

document.querySelectorAll('.gf-services-grid, .gf-hscroll-5, .gf-plans-3, .gf-testi-track, .gf-blogs-3').forEach(function(track) {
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
document.querySelectorAll('.gf-hero-stats').forEach(function(bar) {
    let paused = false;
    bar.addEventListener('touchstart', function() { paused = true; }, { passive: true });
    bar.addEventListener('touchend', function() { setTimeout(function() { paused = false; }, 3500); }, { passive: true });
    setInterval(function() {
        if (paused || window.innerWidth >= 768 || bar.scrollWidth <= bar.clientWidth + 4) return;
        const item = bar.querySelector('.gf-hero-stat');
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
