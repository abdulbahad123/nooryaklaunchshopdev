@extends('website_builder.salon_spa_theme.layout')
@section('title', 'Our Services — ' . ($agency->site_title ?? 'GlowStudio'))

@section('content')
@php
    $ssDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createSalonSpaDefaultInstance()->salon_spa_data;
    $ss = array_merge($ssDefaults, \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->salon_spa_data ?? []));
    $services = !empty($ss['services']) ? $ss['services'] : ($ssDefaults['services'] ?? []);
@endphp
<section class="py-5" style="background:var(--ss-plum); color:#fff;">
    <div class="ss-container text-center">
        <div class="ss-sec-eyebrow text-warning">OUR SERVICES</div>
        <h1 class="ss-serif fw-bold mb-2">{{ $ss['services_title'] ?? 'Our Services' }}</h1>
        <p class="mb-0" style="color:rgba(255,255,255,0.8);">{{ $ss['services_subtitle'] ?? 'Indulge in a world of beauty, relaxation and elegance' }}</p>
    </div>
</section>
<section class="py-5" id="spa">
    <div class="ss-container">
        <div class="row g-4">
            @foreach($services as $svc)
                @php
                    $imgRaw = trim((string)($svc['image'] ?? 'assets/website_builder/Templates/Salon_spa/svc_hair.jpg'));
                    $imgUrl = str_starts_with($imgRaw, 'http') ? $imgRaw : asset($imgRaw);
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="{{ $imgUrl }}" alt="{{ $svc['title'] ?? '' }}" style="height:230px; object-fit:cover;">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge rounded-pill" style="background:#FDEAF0; color:#B5335E;">{{ $svc['duration'] ?? '60 mins' }}</span>
                                <strong style="color:#B5335E;">{{ $svc['price'] ?? '' }}</strong>
                            </div>
                            <h5 class="ss-serif fw-bold mb-1">{{ $svc['title'] ?? '' }}</h5>
                            <p class="small text-muted mb-3 flex-grow-1">{{ $svc['description'] ?? ($svc['subtitle'] ?? '') }}</p>
                            <button type="button" class="ss-btn-gold w-100" onclick="ssOpenApptModal('{{ addslashes($svc['title'] ?? '') }}')">Book Service <i class="fa-solid fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
