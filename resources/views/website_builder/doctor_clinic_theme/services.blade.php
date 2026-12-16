@extends('website_builder.doctor_clinic_theme.layout')

@section('content')
@php
    $services = !empty($agency->services_data) && is_array($agency->services_data) ? $agency->services_data : \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->services_data;
@endphp

<section style="background:linear-gradient(135deg,#0A2540 0%,#004C99 100%); color:#fff; padding:56px 0;">
    <div class="dc-container text-center">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(14,165,233,0.22); color:#7DD3FC;">{{ $agency->services_badge ?? 'Our Services' }}</span>
        <h1 class="fw-extrabold display-5 mb-2">{{ $agency->services_title ?? 'Comprehensive Healthcare Services' }}</h1>
        <p class="mx-auto text-white-50 mb-0" style="max-width:640px;">{{ $agency->services_subtitle ?? "From preventive care to specialized treatments, we've got you covered." }}</p>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="dc-container">
        <div class="row g-4">
            @foreach($services as $svc)
                <div class="col-md-4">
                    <div class="card h-100 border rounded-4 p-4 shadow-sm">
                        <span class="dc-svc-icon mb-3"><i class="fa-solid {{ $svc['icon'] ?? 'fa-stethoscope' }}"></i></span>
                        <h4 class="fw-bold mb-2">{{ $svc['title'] ?? '' }}</h4>
                        <p class="text-muted small mb-4">{{ $svc['desc'] ?? ($svc['description'] ?? '') }}</p>
                        <button type="button" class="dc-btn-outline mt-auto align-self-start" onclick="dcOpenApptModal('{{ addslashes($svc['title'] ?? '') }}')">
                            Book Service <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
