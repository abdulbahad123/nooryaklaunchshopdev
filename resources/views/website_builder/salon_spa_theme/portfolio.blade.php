@extends('website_builder.salon_spa_theme.layout')
@section('title', 'Gallery — ' . ($agency->site_title ?? 'GlowStudio'))

@section('content')
@php
    $ssDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createSalonSpaDefaultInstance()->salon_spa_data;
    $ss = array_merge($ssDefaults, \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->salon_spa_data ?? []));
    $gallery = !empty($ss['gallery']) ? $ss['gallery'] : ($ssDefaults['gallery'] ?? []);
@endphp
<section class="py-5" style="background:var(--ss-plum); color:#fff;">
    <div class="ss-container text-center">
        <div class="ss-sec-eyebrow text-warning">{{ $ss['gallery_badge'] ?? 'OUR GALLERY' }}</div>
        <h1 class="ss-serif fw-bold mb-2">{{ $ss['gallery_title'] ?? 'Moments of Beauty' }}</h1>
        <p class="mb-0" style="color:rgba(255,255,255,0.8);">Bridal transformations, luxury hair artistry, and serene spa moments.</p>
    </div>
</section>
<section class="py-5">
    <div class="ss-container">
        <div class="row g-4">
            @foreach($gallery as $gal)
                @php
                    $gImgRaw = trim((string)($gal['image'] ?? 'assets/website_builder/Templates/Salon_spa/gallery_hairstyle.jpg'));
                    $gImgUrl = str_starts_with($gImgRaw, 'http') ? $gImgRaw : asset($gImgRaw);
                @endphp
                <div class="col-sm-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="{{ $gImgUrl }}" alt="{{ $gal['title'] ?? '' }}" style="height:260px; object-fit:cover;">
                        <div class="card-body p-3 d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0">{{ $gal['title'] ?? '' }}</h6>
                            <span class="badge rounded-pill" style="background:#FDEAF0; color:#B5335E;">{{ $gal['category'] ?? 'Beauty' }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
