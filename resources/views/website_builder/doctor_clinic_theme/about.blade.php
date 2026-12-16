@extends('website_builder.doctor_clinic_theme.layout')

@section('content')
@php
    $dcDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->doctor_clinic_data;
    $dc = array_merge($dcDefaults, \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->doctor_clinic_data ?? []));
    $stats = !empty($agency->stats_data) && is_array($agency->stats_data) ? $agency->stats_data : \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->stats_data;
    $highlights = !empty($dc['about_highlights']) && is_array($dc['about_highlights']) ? $dc['about_highlights'] : ($dcDefaults['about_highlights'] ?? []);
    $aboutImgRaw = trim((string)($dc['about_image'] ?? 'assets/website_builder/Templates/Doctor_clinic/aboutus.webp'));
    $aboutImg = str_replace(' ', '%20', str_starts_with($aboutImgRaw, 'http') ? $aboutImgRaw : asset(ltrim($aboutImgRaw, '/')));
@endphp

<section style="background:linear-gradient(135deg,#0A2540 0%,#004C99 100%); color:#fff; padding:56px 0;">
    <div class="dc-container text-center">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(14,165,233,0.22); color:#7DD3FC;">{{ $dc['about_eyebrow'] ?? 'About CarePlus' }}</span>
        <h1 class="fw-extrabold display-5 mb-2">{{ $dc['about_title'] ?? 'Compassionate Care for a Healthier Tomorrow' }}</h1>
        <p class="mx-auto text-white-50 mb-0" style="max-width:640px;">{{ $dc['about_desc'] ?? '' }}</p>
    </div>
</section>

<section class="dc-about-section">
    <div class="dc-container">
        <div class="dc-about-3col">
            <div><img src="{{ $aboutImg }}" alt="CarePlus Clinic" class="dc-about-photo"></div>
            <div>
                <h2 class="dc-sec-title mb-3">{{ !empty($dc['about_title']) ? $dc['about_title'] : ($agency->story_title ?? 'Compassionate Care for a Healthier Tomorrow') }}</h2>
                <p class="dc-sec-sub mb-4" style="line-height:1.7;">{{ !empty($dc['about_desc']) ? $dc['about_desc'] : ($agency->story_text ?? '') }}</p>
                <button type="button" class="dc-btn-primary" onclick="dcOpenApptModal('')">{{ $dc['header_cta_text'] ?? ($dc['cta_btn_text'] ?? 'Book Appointment') }} <i class="fa-solid fa-arrow-right"></i></button>
            </div>
            <div class="dc-highlights-col">
                @foreach($highlights as $hl)
                    <div class="dc-highlight-card">
                        <span class="dc-highlight-icon"><i class="fa-solid {{ $hl['icon'] ?? 'fa-heart-pulse' }}"></i></span>
                        <div><strong>{{ $hl['title'] ?? '' }}</strong><small>{{ $hl['subtitle'] ?? '' }}</small></div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="row g-3 mt-4">
            @foreach($stats as $st)
                <div class="col-md-4">
                    <div class="bg-white border rounded-4 p-4 text-center shadow-sm">
                        <div class="dc-svc-icon mx-auto mb-2"><i class="fa-solid {{ $st['icon'] ?? 'fa-star' }}"></i></div>
                        <div class="fs-3 fw-extrabold text-dark">{{ $st['number'] ?? '' }}</div>
                        <div class="small text-muted fw-semibold">{{ $st['label'] ?? '' }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
