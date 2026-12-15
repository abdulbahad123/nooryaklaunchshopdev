@extends('website_builder.gym_fitness_theme.layout')
@section('title', 'About Us — ' . ($agency->site_title ?? 'FitZone'))

@section('content')
@php
    $gfDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createGymFitnessDefaultInstance()->gym_fitness_data;
    $gf = array_merge($gfDefaults, \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->gym_fitness_data ?? []));
    $stats = !empty($agency->stats_data) && is_array($agency->stats_data) ? $agency->stats_data : \App\Models\WebsiteBuilder\WbAgencySetting::createGymFitnessDefaultInstance()->stats_data;
    $trainers = !empty($agency->team_members_data) && is_array($agency->team_members_data) ? $agency->team_members_data : \App\Models\WebsiteBuilder\WbAgencySetting::createGymFitnessDefaultInstance()->team_members_data;
    $aboutImgRaw = trim((string)($gf['about_image'] ?? 'assets/website_builder/Templates/Gym_fitness/Focused Dumbbell Curl in Modern Gym.png'));
    $aboutImg = str_replace(' ', '%20', str_starts_with($aboutImgRaw, 'http') ? $aboutImgRaw : asset(ltrim($aboutImgRaw, '/')));
@endphp

<section class="py-5 text-white" style="background:linear-gradient(135deg, #111827 0%, #1F2937 100%); border-bottom:3px solid var(--gf-lime);">
    <div class="gf-container text-center">
        <div class="small fw-bold text-uppercase mb-2" style="color:var(--gf-lime); letter-spacing:0.08em;">{{ $gf['about_eyebrow'] ?? 'ABOUT FITZONE' }}</div>
        <h1 class="fw-black mb-2">{!! nl2br(e($gf['about_title'] ?? "More Than a Gym\nIt's a Lifestyle")) !!}</h1>
        <p class="mb-0 mx-auto" style="max-width:620px; color:rgba(255,255,255,0.78);">{{ $agency->about_hero_subtitle ?? ($gf['about_desc'] ?? '') }}</p>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="gf-container">
        <div class="row g-4 align-items-center mb-5">
            <div class="col-lg-6">
                <img src="{{ $aboutImg }}" alt="About FitZone" class="w-100 rounded-4 shadow" style="height:360px; object-fit:cover;">
            </div>
            <div class="col-lg-6">
                <div class="gf-eyebrow">{{ $gf['about_eyebrow'] ?? 'ABOUT FITZONE' }}</div>
                <h2 class="gf-sec-title mb-3">{!! nl2br(e($gf['about_title'] ?? "More Than a Gym\nIt's a Lifestyle")) !!}</h2>
                <p class="text-muted mb-4" style="line-height:1.75;">{{ $gf['about_desc'] ?? ($agency->story_text ?? '') }}</p>
                <button type="button" class="gf-btn-lime" onclick="gfOpenJoinModal('7-Day Free Trial')">
                    Start Free Trial <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <div class="row g-3 mb-5">
            @foreach($stats as $st)
                <div class="col-6 col-md-4">
                    <div class="gf-side-stat">
                        <span class="gf-side-stat-icon"><i class="fa-solid {{ $st['icon'] ?? 'fa-star' }}"></i></span>
                        <div>
                            <strong>{{ $st['number'] ?? '' }}</strong>
                            <span>{{ $st['label'] ?? '' }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div id="trainers" class="pt-3">
            <div class="text-center mb-4">
                <h2 class="gf-sec-title">{{ $gf['trainers_title'] ?? 'Our Expert Trainers' }}</h2>
                <p class="gf-sec-sub">{{ $gf['trainers_subtitle'] ?? 'Train with the best. Achieve more together.' }}</p>
            </div>
            <div class="row g-3">
                @foreach($trainers as $tr)
                    @php
                        $trImgRaw = trim((string)($tr['image'] ?? ''));
                        $trImgUrl = $trImgRaw ? (str_starts_with($trImgRaw, 'http') ? $trImgRaw : asset(ltrim($trImgRaw, '/'))) : 'https://ui-avatars.com/api/?name=' . urlencode($tr['name'] ?? 'Coach');
                    @endphp
                    <div class="col-6 col-md-4 col-lg">
                        <div class="gf-trainer-card w-100">
                            <img src="{{ $trImgUrl }}" alt="{{ $tr['name'] ?? 'Trainer' }}" class="gf-trainer-img">
                            <div class="gf-trainer-body">
                                <h3 class="gf-trainer-name">{{ $tr['name'] ?? '' }}</h3>
                                <p class="gf-trainer-role">{{ $tr['role'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
