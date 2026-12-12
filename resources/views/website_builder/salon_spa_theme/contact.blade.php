@extends('website_builder.salon_spa_theme.layout')
@section('title', 'Contact Us — ' . ($agency->site_title ?? 'GlowStudio'))

@section('content')
@php
    $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
    $baseSub = !empty($subdomain) ? $subdomain : null;
    $contactSubmitUrl = $isCustomDom ? url('/contact') : ($baseSub ? route('website-builder.subdomain.contact.submit', ['subdomain' => $baseSub]) : route('website-builder.templates.salon_spa.contact.submit'));
@endphp
<section class="py-5" style="background:var(--ss-plum); color:#fff;">
    <div class="ss-container text-center">
        <div class="ss-sec-eyebrow text-warning">CONTACT US</div>
        <h1 class="ss-serif fw-bold mb-2">{{ $agency->contact_title ?? 'Book Your Appointment' }}</h1>
        <p class="mb-0" style="color:rgba(255,255,255,0.8);">{{ $agency->contact_subtitle ?? 'Reserve your personalized beauty, spa, or bridal consultation today.' }}</p>
    </div>
</section>
<section class="py-5">
    <div class="ss-container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="p-4 rounded-4 text-white h-100" style="background:var(--ss-plum);">
                    <h4 class="ss-serif fw-bold mb-3">Visit Our Studio</h4>
                    <p class="small mb-4" style="color:rgba(255,255,255,0.78);">Our beauty artists and wellness therapists are ready to pamper you.</p>
                    <div class="d-flex flex-column gap-3 small">
                        <div><i class="fa-solid fa-phone text-warning me-2"></i> {{ $agency->phone ?? '+91 98765 43210' }}</div>
                        <div><i class="fa-solid fa-envelope text-warning me-2"></i> {{ $agency->email ?? 'hello@glowstudio.com' }}</div>
                        <div><i class="fa-solid fa-location-dot text-warning me-2"></i> {{ $agency->address ?? '123 Beauty Lane, New York, NY' }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm">
                    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                    <form action="{{ $contactSubmitUrl }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Full Name *</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Email *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Phone</label>
                                <input type="text" class="form-control" name="phone">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Subject</label>
                                <input type="text" class="form-control" name="subject" value="Salon / Bridal Enquiry">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Message *</label>
                                <textarea class="form-control" rows="4" name="message" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="ss-btn-gold px-4">Send Message <i class="fa-solid fa-arrow-right"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
