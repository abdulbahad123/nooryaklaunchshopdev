@extends('website_builder.gym_fitness_theme.layout')
@section('title', 'Services — ' . ($agency->site_title ?? 'FitZone'))

@section('content')
@php
    $services = !empty($agency->services_data) && is_array($agency->services_data) ? $agency->services_data : \App\Models\WebsiteBuilder\WbAgencySetting::createGymFitnessDefaultInstance()->services_data;
@endphp

<section class="py-5 text-white" style="background:linear-gradient(135deg, #111827 0%, #1F2937 100%); border-bottom:3px solid var(--gf-lime);">
    <div class="gf-container text-center">
        <div class="small fw-bold text-uppercase mb-2" style="color:var(--gf-lime); letter-spacing:0.08em;">{{ $agency->services_badge ?? 'OUR SERVICES' }}</div>
        <h1 class="fw-black mb-2">{{ $agency->services_title ?? 'What We Offer' }}</h1>
        <p class="mb-0 mx-auto" style="max-width:600px; color:rgba(255,255,255,0.78);">{{ $agency->services_subtitle ?? 'Explore our wide range of fitness services designed for all fitness levels and goals.' }}</p>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="gf-container">
        <div class="row g-4">
            @foreach($services as $svc)
                <div class="col-md-6 col-lg-4">
                    <div class="bg-white p-4 rounded-4 border shadow-sm h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="gf-svc-icon mb-3"><i class="fa-solid {{ $svc['icon'] ?? 'fa-dumbbell' }}"></i></span>
                            <h3 class="h5 fw-bold text-dark mb-2">{{ $svc['title'] ?? '' }}</h3>
                            <p class="small text-muted mb-3">{{ $svc['desc'] ?? ($svc['description'] ?? 'Expert-led training program tailored to your fitness goals.') }}</p>
                        </div>
                        <button type="button" class="gf-btn-lime align-self-start py-2 px-3" onclick="gfOpenJoinModal('7-Day Free Trial')">
                            Try Free Session <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
