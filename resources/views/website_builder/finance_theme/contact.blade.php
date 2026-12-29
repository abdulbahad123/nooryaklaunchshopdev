@extends('website_builder.finance_theme.layout')

@section('title', 'Contact Us — ' . ($agency->site_title ?? 'Financia'))

@section('content')
@php
    $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
    $baseSub = !empty($subdomain) ? $subdomain : null;
    $submitUrl = $isCustomDom ? url('/contact') : route('website-builder.templates.finance.contact.submit');
    $mapQuery = urlencode($agency->address ?? '123 Finance Avenue, New Delhi, 110001');
    $isMapAllowed = isset($agency) && method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('map_section', $customer ?? null) : true;
@endphp

<section style="background:linear-gradient(135deg,#071936 0%,#133362 100%); color:#fff; padding:52px 16px;">
    <div class="container text-center" style="max-width:1160px;">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(244,196,78,0.2); color:#F4C44E;">Contact Us</span>
        <h1 class="fw-bold display-6 mb-2">{{ $agency->contact_hero_title ?? ('Get in Touch with ' . ($agency->site_title ?? 'Financia')) }}</h1>
        <p class="mx-auto text-white-50 mb-0" style="max-width:640px;">{{ $agency->contact_hero_subtitle ?? 'Have a question about loan eligibility, rates, or your application? Our financial advisors are ready to help.' }}</p>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container" style="max-width:1160px;">
        @if(session('error'))
            <div class="alert alert-danger mb-4">{{ session('error') }}</div>
        @endif

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="border rounded-4 p-4 h-100" style="background:#F4F7FB;">
                    <h4 class="fw-bold mb-3" style="color:#0B2447;">Office Information</h4>
                    <p class="mb-3"><i class="fa-solid fa-phone me-2" style="color:#D97706;"></i><strong>Phone:</strong> {{ $agency->phone ?? '1800-123-4567' }}</p>
                    <p class="mb-3"><i class="fa-solid fa-envelope me-2" style="color:#D97706;"></i><strong>Email:</strong> {{ $agency->email ?? 'support@financia.com' }}</p>
                    <p class="mb-3"><i class="fa-solid fa-location-dot me-2" style="color:#D97706;"></i><strong>Address:</strong> {{ $agency->address ?? '123 Finance Avenue, New Delhi, 110001' }}</p>
                    <p class="mb-4"><i class="fa-regular fa-clock me-2" style="color:#D97706;"></i><strong>Hours:</strong> {{ $agency->working_hours ?? 'Mon – Sat: 9:30 AM – 6:30 PM' }}</p>
                    @if($isMapAllowed)
                    <div class="rounded-4 overflow-hidden border" style="height:220px;">
                        <iframe width="100%" height="100%" style="border:0;" loading="lazy" src="https://maps.google.com/maps?q={{ $mapQuery }}&t=&z=14&ie=UTF8&iwloc=&output=embed"></iframe>
                    </div>
                    @endif
                </div>
            </div>
            <div class="col-lg-7">
                <div class="border rounded-4 p-4 shadow-sm bg-white h-100">
                    <h4 class="fw-bold mb-3" style="color:#0B2447;">Send Us a Message</h4>
                    <form action="{{ $submitUrl }}" method="POST">
                        @csrf
                        <input type="hidden" name="subdomain" value="{{ $baseSub ?? '' }}">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Full Name *</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Email Address *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Phone Number</label>
                                <input type="text" class="form-control" name="phone">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Subject</label>
                                <input type="text" class="form-control" name="subject" placeholder="Loan Inquiry / Consultation">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Message *</label>
                                <textarea class="form-control" rows="4" name="message" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="fin-btn-gold px-4 py-2">Send Message <i class="fa-solid fa-paper-plane"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
