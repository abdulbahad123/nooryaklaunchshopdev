@extends('website_builder.salon_spa_theme.layout')
@section('title', 'About Us — ' . ($agency->site_title ?? 'GlowStudio'))

@section('content')
@php
    $ssDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createSalonSpaDefaultInstance()->salon_spa_data;
    $ss = array_merge($ssDefaults, \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->salon_spa_data ?? []));
    $aboutBullets = !empty($ss['about_bullets']) ? $ss['about_bullets'] : ($ssDefaults['about_bullets'] ?? []);
    $aboutImgRaw = trim((string)($ss['about_image'] ?? 'assets/website_builder/Templates/Salon_spa/Luxurious Glow Studio Salon Interior.png'));
    if (empty($aboutImgRaw) || $aboutImgRaw === 'assets/website_builder/Templates/Salon_spa/about_salon.jpg') {
        $aboutImgRaw = 'assets/website_builder/Templates/Salon_spa/Luxurious Glow Studio Salon Interior.png';
    }
    $aboutImg = str_replace(' ', '%20', str_starts_with($aboutImgRaw, 'http') ? $aboutImgRaw : asset($aboutImgRaw));
@endphp
<section class="py-5" style="background:var(--ss-plum); color:#fff;">
    <div class="ss-container text-center">
        <div class="ss-sec-eyebrow text-warning">{{ $ss['about_badge'] ?? 'ABOUT GLOWSTUDIO' }}</div>
        <h1 class="ss-serif fw-bold mb-2">{{ $ss['about_title'] ?? 'Where Beauty Meets Confidence' }}</h1>
        <p class="mb-0" style="color:rgba(255,255,255,0.8);">{{ $agency->about_hero_subtitle ?? '' }}</p>
    </div>
</section>
<section class="ss-about-section">
    <div class="ss-container">
        <div class="ss-about-grid">
            <div class="ss-about-media">
                <img src="{{ $aboutImg }}" alt="About Studio" class="ss-about-img">
                <div class="ss-trust-seal ss-about-seal">
                    <strong style="font-size:24px;">{{ $ss['about_years'] ?? '10+' }}</strong>
                    <small>{{ $ss['about_years_label'] ?? 'Years of Excellence' }}</small>
                </div>
            </div>
            <div>
                <h2 class="ss-sec-title text-start mb-3">{{ $ss['about_title'] ?? 'Where Beauty Meets Confidence' }}</h2>
                <p class="text-muted mb-3" style="font-size:15px; line-height:1.75;">{{ $ss['about_desc'] ?? ($agency->story_text ?? '') }}</p>
                <ul class="ss-about-bullets">
                    @foreach($aboutBullets as $bul)
                        <li><i class="fa-solid fa-circle-check"></i> {{ $bul }}</li>
                    @endforeach
                </ul>
                <button type="button" class="ss-btn-gold" onclick="ssOpenApptModal('')">Book Appointment <i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </div>
    </div>
</section>

@php
    $statsList = !empty($agency->stats_data) && is_array($agency->stats_data) ? $agency->stats_data : [
        ['number' => '50,000+', 'label' => 'Happy Clients', 'icon' => 'fa-crown'],
        ['number' => '10+', 'label' => 'Years of Excellence', 'icon' => 'fa-award'],
        ['number' => '45+', 'label' => 'Beauty Experts', 'icon' => 'fa-sparkles'],
        ['number' => '4.9/5', 'label' => 'Client Rating', 'icon' => 'fa-star'],
    ];
@endphp
<section class="ss-stats-section">
    <div class="ss-container">
        <div class="ss-stats-bar">
            @foreach($statsList as $st)
                <div class="ss-stat-item">
                    <span class="ss-stat-icon"><i class="fa-solid {{ $st['icon'] ?? 'fa-award' }}"></i></span>
                    <div>
                        <div class="ss-stat-num">{{ $st['number'] ?? '10+' }}</div>
                        <div class="ss-stat-label">{{ $st['label'] ?? '' }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
