@extends('website_builder.real_estate_theme.layout')

@section('content')
@php
    $agency = $agency ?? ($interior ?? \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance());
    $stats = !empty($agency->stats_data) ? $agency->stats_data : \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance()->stats_data;
    $whyBullets = !empty($agency->why_bullets_data) ? $agency->why_bullets_data : \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance()->why_bullets_data;
@endphp

<section class="re-subpage-hero">
    <div class="re-container">
        <div class="re-eyebrow-lines" style="color:#f3cd7a;">About Us</div>
        <h1>{{ $agency->about_hero_title ?? 'About EliteNest Real Estate' }}</h1>
        <p>{{ $agency->about_hero_subtitle ?? 'Trusted by thousands of families and investors for transparent, high-value property & land acquisitions.' }}</p>
    </div>
</section>

<section style="padding:52px 0;">
    <div class="re-container">
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));gap:32px;align-items:center;">
            <div>
                <div class="re-eyebrow-lines">Our Story</div>
                <h2 class="re-sec-title" style="text-align:left;">{{ $agency->story_title ?? 'Build. Invest. Grow with Confidence.' }}</h2>
                <p style="color:#475569;line-height:1.7;font-size:15px;margin-bottom:20px;">
                    {{ $agency->story_text ?? 'For over 15 years, EliteNest Real Estate has helped discerning buyers, families, and institutional investors discover luxury residences, high-yield apartments, and prime land parcels with full legal clarity and dedicated advisory.' }}
                </p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="re-panel-cream" style="padding:16px;">
                        <h4 style="margin:0 0 6px;font-size:15px;color:#0b1c34;">{{ $agency->mission_title ?? 'Our Mission' }}</h4>
                        <p style="margin:0;font-size:13px;color:#475569;line-height:1.5;">{{ $agency->mission_text ?? 'Deliver verified residential properties and investment-grade land plots with complete pricing transparency.' }}</p>
                    </div>
                    <div class="re-panel-cream" style="padding:16px;">
                        <h4 style="margin:0 0 6px;font-size:15px;color:#0b1c34;">{{ $agency->vision_title ?? 'Our Vision' }}</h4>
                        <p style="margin:0;font-size:13px;color:#475569;line-height:1.5;">{{ $agency->vision_text ?? 'To be the most trusted real estate partner connecting dreamers with enduring architectural value.' }}</p>
                    </div>
                </div>
            </div>

            <div>
                <img src="{{ !empty($agency->about_hero_image) ? asset($agency->about_hero_image) : asset('assets/website_builder/Templates/Real_estate/hero_villa.jpg') }}"
                     alt="About EliteNest" style="width:100%;border-radius:18px;box-shadow:0 16px 36px rgba(8,21,41,0.18);border:2px solid rgba(231,182,87,0.35);">
            </div>
        </div>
    </div>
</section>

<section style="padding:0 0 46px;">
    <div class="re-container">
        <div class="re-stats-bar">
            @foreach(array_slice($stats, 0, 4) as $st)
                <div class="re-stat-item">
                    <span class="re-stat-icon"><i class="fa-solid {{ $st['icon'] ?? 'fa-award' }}"></i></span>
                    <div>
                        <div class="re-stat-num">{{ $st['number'] ?? '15+' }}</div>
                        <div class="re-stat-label">{{ $st['label'] ?? '' }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section style="padding:10px 0 56px;">
    <div class="re-container">
        <div class="re-why-card" style="padding:36px;">
            <div class="re-why-left">
                <h3 class="re-why-title">{{ $agency->why_title ?? 'Why Choose EliteNest?' }}</h3>
                <p class="re-why-desc">{{ $agency->why_desc ?? 'Your trusted real estate partner for over 15 years.' }}</p>
            </div>
            <div class="re-why-pillars">
                @foreach(array_slice($whyBullets, 0, 4) as $wb)
                    <div class="re-why-pillar">
                        <div class="re-why-pillar-icon"><i class="fa-solid {{ $wb['icon'] ?? 'fa-shield-halved' }}"></i></div>
                        <div class="re-why-pillar-title">{{ $wb['title'] ?? '' }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
