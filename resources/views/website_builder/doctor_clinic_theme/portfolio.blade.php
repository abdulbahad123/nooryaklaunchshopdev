@extends('website_builder.doctor_clinic_theme.layout')

@section('content')
@php
    $dcDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->doctor_clinic_data;
    $dc = array_merge($dcDefaults, \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->doctor_clinic_data ?? []));
    $doctors = !empty($agency->team_members_data) && is_array($agency->team_members_data) ? $agency->team_members_data : \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->team_members_data;
@endphp

<section style="background:linear-gradient(135deg,#0A2540 0%,#004C99 100%); color:#fff; padding:56px 0;">
    <div class="dc-container text-center">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(14,165,233,0.22); color:#7DD3FC;">{{ $dc['doctors_badge'] ?? 'Our Doctors' }}</span>
        <h1 class="fw-extrabold display-5 mb-2">{{ $dc['doctors_title'] ?? 'Meet Our Medical Team' }}</h1>
        <p class="mx-auto text-white-50 mb-0" style="max-width:640px;">{{ $dc['doctors_subtitle'] ?? 'Experienced. Certified. Caring.' }}</p>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="dc-container">
        <div class="row g-4">
            @foreach($doctors as $doc)
                @php
                    $dImgRaw = trim((string)($doc['image'] ?? 'assets/website_builder/Templates/Doctor_clinic/doctor_1.jpg'));
                    $dImgUrl = str_replace(' ', '%20', str_starts_with($dImgRaw, 'http') ? $dImgRaw : asset(ltrim($dImgRaw, '/')));
                @endphp
                <div class="col-md-3 col-sm-6">
                    <div class="dc-doctor-card h-100">
                        <img src="{{ $dImgUrl }}" alt="{{ $doc['name'] ?? '' }}" class="dc-doctor-img">
                        <div class="dc-doctor-body">
                            <h3 class="dc-doctor-name">{{ $doc['name'] ?? '' }}</h3>
                            <p class="dc-doctor-role">{{ $doc['role'] ?? '' }}</p>
                            <div class="dc-doctor-foot mb-3">
                                <span class="dc-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i> <span class="text-muted">{{ $doc['rating'] ?? '4.9' }}</span></span>
                            </div>
                            <button type="button" class="dc-btn-primary w-100 py-2" onclick="dcOpenApptModal('')">Book Consultation</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
