@extends('website_builder.real_estate_theme.layout')

@section('content')
@php
    $agency = $agency ?? ($interior ?? \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance());
    $services = !empty($agency->services_data) ? $agency->services_data : \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance()->services_data;
    $sub = $subdomain ?? null;
    $contactUrl = $sub ? route('website-builder.subdomain.contact', ['subdomain' => $sub]) : route('website-builder.templates.real_estate.contact');
@endphp

<section class="re-subpage-hero">
    <div class="re-container">
        <div class="re-eyebrow-lines" style="color:#f3cd7a;">{{ $agency->services_badge ?? 'Our Services' }}</div>
        <h1>{{ $agency->services_title ?? 'Comprehensive Real Estate Solutions' }}</h1>
        <p>{{ $agency->services_subtitle ?? 'From buying to investing, we are here to guide you at every step.' }}</p>
    </div>
</section>

<section style="padding:52px 0;">
    <div class="re-container">
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));gap:20px;">
            @foreach($services as $srv)
                <div class="re-service-card" style="padding:28px 22px;text-align:left;align-items:flex-start;">
                    <div>
                        <div class="re-service-icon" style="font-size:32px;margin-bottom:14px;"><i class="fa-solid {{ $srv['icon'] ?? 'fa-house-chimney' }}"></i></div>
                        <h3 class="re-service-title" style="font-size:18px;margin-bottom:8px;">{{ $srv['title'] ?? 'Service' }}</h3>
                        <p class="re-service-desc" style="font-size:14px;margin-bottom:18px;">{{ $srv['description'] ?? '' }}</p>
                    </div>
                    <a href="{{ $contactUrl }}" class="re-btn-gold" style="padding:8px 16px;font-size:12.5px;">
                        <span>Request Consultation</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
