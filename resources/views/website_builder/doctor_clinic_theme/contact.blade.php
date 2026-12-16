@extends('website_builder.doctor_clinic_theme.layout')

@section('content')
@php
    $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
    $baseSub = !empty($subdomain) ? $subdomain : null;
    $submitUrl = $isCustomDom ? url('/contact') : route('website-builder.templates.doctor_clinic.contact.submit');
    $mapQuery = urlencode($agency->address ?? '123 Healthcare Blvd, New York, NY 10001');
    $isContactFormAllowed = isset($agency) && method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('contact_form', $customer ?? null) : true;
    $isMapAllowed         = isset($agency) && method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('map_section', $customer ?? null) : true;
@endphp

<section style="background:linear-gradient(135deg,#0A2540 0%,#004C99 100%); color:#fff; padding:56px 0;">
    <div class="dc-container text-center">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(14,165,233,0.22); color:#7DD3FC;">Contact Us</span>
        <h1 class="fw-extrabold display-5 mb-2">{{ $agency->contact_hero_title ?? 'Get in Touch with CarePlus' }}</h1>
        <p class="mx-auto text-white-50 mb-0" style="max-width:640px;">{{ $agency->contact_hero_subtitle ?? 'Have a question or need to schedule a consultation? Our care team is ready to help.' }}</p>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="dc-container">
        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger mb-4">{{ session('error') }}</div>
        @endif

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="border rounded-4 p-4 h-100 bg-light">
                    <h4 class="fw-bold mb-3">Clinic Information</h4>
                    <p class="mb-3"><i class="fa-solid fa-phone text-primary me-2"></i><strong>Phone:</strong> {{ $agency->phone ?? '+1 555 123 4567' }}</p>
                    <p class="mb-3"><i class="fa-solid fa-envelope text-primary me-2"></i><strong>Email:</strong> {{ $agency->email ?? 'info@careplus.com' }}</p>
                    <p class="mb-3"><i class="fa-solid fa-location-dot text-primary me-2"></i><strong>Address:</strong> {{ $agency->address ?? '123 Healthcare Blvd, New York, NY 10001' }}</p>
                    <p class="mb-4"><i class="fa-regular fa-clock text-primary me-2"></i><strong>Hours:</strong> {{ $agency->working_hours ?? 'Mon – Sun: 8:00 AM – 9:00 PM' }}</p>
                    @if($isMapAllowed)
                    <div class="rounded-4 overflow-hidden border" style="height:220px;">
                        <iframe width="100%" height="100%" style="border:0;" loading="lazy" src="https://maps.google.com/maps?q={{ $mapQuery }}&t=&z=14&ie=UTF8&iwloc=&output=embed"></iframe>
                    </div>
                    @endif
                </div>
            </div>
            @if($isContactFormAllowed)
            <div class="col-lg-7">
                <div class="border rounded-4 p-4 shadow-sm bg-white">
                    <h4 class="fw-bold mb-3">Send Us a Message</h4>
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
                                <input type="text" class="form-control" name="subject" placeholder="Appointment / Inquiry">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Message *</label>
                                <textarea class="form-control" rows="4" name="message" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="dc-btn-primary px-4 py-2">Send Message <i class="fa-solid fa-paper-plane"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection
