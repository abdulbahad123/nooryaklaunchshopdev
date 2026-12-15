@extends('website_builder.gym_fitness_theme.layout')
@section('title', 'Fitness Classes — ' . ($agency->site_title ?? 'FitZone'))

@section('content')
@php
    $gfDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createGymFitnessDefaultInstance()->gym_fitness_data;
    $gf = array_merge($gfDefaults, \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->gym_fitness_data ?? []));
    $classes = !empty($gf['classes']) && is_array($gf['classes']) ? $gf['classes'] : ($gfDefaults['classes'] ?? []);
@endphp

<section class="py-5 text-white" style="background:linear-gradient(135deg, #111827 0%, #1F2937 100%); border-bottom:3px solid var(--gf-lime);">
    <div class="gf-container text-center">
        <div class="small fw-bold text-uppercase mb-2" style="color:var(--gf-lime); letter-spacing:0.08em;">TRAINING PROGRAMS</div>
        <h1 class="fw-black mb-2">{{ $gf['classes_title'] ?? 'Fitness Classes' }}</h1>
        <p class="mb-0 mx-auto" style="max-width:600px; color:rgba(255,255,255,0.78);">{{ $gf['classes_subtitle'] ?? 'Choose from a variety of classes designed for all fitness levels.' }}</p>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="gf-container">
        <div class="row g-4">
            @foreach($classes as $cls)
                @php
                    $cImgRaw = trim((string)($cls['image'] ?? 'assets/website_builder/Templates/Gym_fitness/class_strength.jpg'));
                    $cImgUrl = str_starts_with($cImgRaw, 'http') ? $cImgRaw : asset(ltrim($cImgRaw, '/'));
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="bg-white rounded-4 border overflow-hidden shadow-sm h-100 d-flex flex-column">
                        <img src="{{ $cImgUrl }}" alt="{{ $cls['title'] ?? 'Class' }}" class="w-100" style="height:220px; object-fit:cover;">
                        <div class="p-4 d-flex flex-column flex-grow-1 justify-content-between">
                            <div>
                                @if(!empty($cls['category']))
                                    <span class="badge rounded-pill mb-2" style="background:var(--gf-lime-soft); color:var(--gf-lime-dark);">{{ $cls['category'] }}</span>
                                @endif
                                <h3 class="h5 fw-bold text-dark mb-1">{{ $cls['title'] ?? '' }}</h3>
                                @if(!empty($cls['schedule']))
                                    <p class="small text-muted mb-3"><i class="fa-regular fa-clock me-1"></i>{{ $cls['schedule'] }}</p>
                                @endif
                            </div>
                            <button type="button" class="gf-btn-lime w-100 py-2" onclick="gfOpenJoinModal('{{ addslashes($cls['title'] ?? '7-Day Free Trial') }}')">
                                Book Class <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
