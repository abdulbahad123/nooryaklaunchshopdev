@extends('website_builder.salon_spa_theme.layout')
@section('title', 'Contact Us — ' . ($agency->site_title ?? 'GlowStudio'))

@section('content')
@php
    $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
    $baseSub = !empty($subdomain) ? $subdomain : null;
    $contactSubmitUrl = $isCustomDom ? url('/contact') : route('website-builder.templates.salon_spa.contact.submit');
    $phoneVal = !empty($agency->phone) ? $agency->phone : '+91 98765 43210';
    $emailVal = !empty($agency->email) ? $agency->email : 'hello@glowstudio.com';
    $addrVal = !empty($agency->address) ? $agency->address : '123 Beauty Lane, New York, NY';
    $hoursVal = !empty($agency->working_hours) ? $agency->working_hours : 'Mon – Sun: 10:00 AM – 8:30 PM';
    $mapQuery = urlencode($addrVal);
    $isContactFormAllowed = isset($agency) && method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('contact_form', $customer ?? null) : true;
    $isMapAllowed         = isset($agency) && method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('map_section', $customer ?? null) : true;
@endphp

<section class="py-5 position-relative" style="background:linear-gradient(135deg, #2B0922 0%, #4E143F 55%, #340B29 100%); color:#fff;">
    <div class="ss-container text-center py-2">
        <div class="ss-sec-eyebrow text-warning mb-2">CONTACT US</div>
        <h1 class="ss-serif fw-bold mb-2" style="font-size:clamp(28px, 4vw, 42px);">{{ $agency->contact_title ?? 'Connect With Our Beauty Studio' }}</h1>
        <p class="mb-0 mx-auto" style="max-width:600px; color:rgba(255,255,255,0.82);">{{ $agency->contact_subtitle ?? 'Reserve your personalized beauty, spa, or luxury wellness consultation with our expert artists.' }}</p>
    </div>
</section>

<!-- 4 Quick Contact Info Cards (like Real Estate) -->
<section style="padding:36px 0 18px; background:#FFF7FA;">
    <div class="ss-container">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:16px;">
            <div class="p-3 rounded-4 bg-white d-flex align-items-center gap-3" style="border:1px solid var(--ss-border); box-shadow:0 8px 22px rgba(59,16,46,0.06);">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:44px; height:44px; background:rgba(241,190,98,0.18); color:#B5335E; font-size:18px;">
                    <i class="fa-solid fa-phone-volume"></i>
                </span>
                <div>
                    <div style="font-size:11px; color:#B5335E; font-weight:700; text-transform:uppercase; letter-spacing:0.06em;">Call Us</div>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phoneVal) }}" style="font-size:14.5px; font-weight:700; color:var(--ss-plum); text-decoration:none;">{{ $phoneVal }}</a>
                </div>
            </div>
            <div class="p-3 rounded-4 bg-white d-flex align-items-center gap-3" style="border:1px solid var(--ss-border); box-shadow:0 8px 22px rgba(59,16,46,0.06);">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:44px; height:44px; background:rgba(241,190,98,0.18); color:#B5335E; font-size:18px;">
                    <i class="fa-solid fa-envelope"></i>
                </span>
                <div style="min-width:0;">
                    <div style="font-size:11px; color:#B5335E; font-weight:700; text-transform:uppercase; letter-spacing:0.06em;">Email Us</div>
                    <a href="mailto:{{ $emailVal }}" style="font-size:14px; font-weight:700; color:var(--ss-plum); text-decoration:none; word-break:break-all;">{{ $emailVal }}</a>
                </div>
            </div>
            <div class="p-3 rounded-4 bg-white d-flex align-items-center gap-3" style="border:1px solid var(--ss-border); box-shadow:0 8px 22px rgba(59,16,46,0.06);">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:44px; height:44px; background:rgba(241,190,98,0.18); color:#B5335E; font-size:18px;">
                    <i class="fa-solid fa-location-dot"></i>
                </span>
                <div>
                    <div style="font-size:11px; color:#B5335E; font-weight:700; text-transform:uppercase; letter-spacing:0.06em;">Visit Studio</div>
                    <div style="font-size:13.5px; font-weight:700; color:var(--ss-plum);">{{ $addrVal }}</div>
                </div>
            </div>
            <div class="p-3 rounded-4 bg-white d-flex align-items-center gap-3" style="border:1px solid var(--ss-border); box-shadow:0 8px 22px rgba(59,16,46,0.06);">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:44px; height:44px; background:rgba(241,190,98,0.18); color:#B5335E; font-size:18px;">
                    <i class="fa-regular fa-clock"></i>
                </span>
                <div>
                    <div style="font-size:11px; color:#B5335E; font-weight:700; text-transform:uppercase; letter-spacing:0.06em;">Working Hours</div>
                    <div style="font-size:13.5px; font-weight:700; color:var(--ss-plum);">{{ $hoursVal }}</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Split Map/Studio Showcase + Inquiry Form (like Real Estate) -->
<section class="py-4 pb-5" style="background:linear-gradient(180deg, #FFF7FA 0%, #FDEFF4 100%);">
    <div class="ss-container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="p-4 p-md-4 rounded-4 text-white h-100 d-flex flex-column justify-content-between gap-3" style="background:linear-gradient(150deg, #3D1032 0%, #24061C 100%); border:1px solid rgba(241,190,98,0.28); box-shadow:0 18px 40px rgba(42,11,34,0.16);">
                    <div>
                        <div style="font-size:11.5px; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; color:var(--ss-gold); margin-bottom:6px;">Luxury Studio Concierge</div>
                        <h3 class="ss-serif fw-bold mb-2">Visit Our Studio Lounge</h3>
                        <p class="small mb-3" style="color:rgba(255,255,255,0.78); line-height:1.65;">Our beauty artists and wellness therapists are ready to craft a relaxing, tailored experience for you.</p>
                    </div>

                    @if($isMapAllowed)
                    <div style="border-radius:14px; overflow:hidden; border:1px solid rgba(241,190,98,0.35); height:250px; background:#1B0615;">
                        @if(!empty($agency->contact_map_embed) && str_contains($agency->contact_map_embed, '<iframe'))
                            {!! $agency->contact_map_embed !!}
                        @else
                            <iframe title="Studio Map" width="100%" height="100%" style="border:0;" loading="lazy"
                                    src="https://maps.google.com/maps?q={{ $mapQuery }}&t=&z=13&ie=UTF8&iwloc=&output=embed"></iframe>
                        @endif
                    </div>
                    @endif

                    <div class="d-flex flex-wrap gap-3 justify-content-between pt-3" style="border-top:1px solid rgba(255,255,255,0.12); font-size:12.5px; color:rgba(255,255,255,0.88);">
                        <span><i class="fa-solid fa-circle-check me-1" style="color:var(--ss-gold);"></i> Free Consultation</span>
                        <span><i class="fa-solid fa-circle-check me-1" style="color:var(--ss-gold);"></i> Certified Experts</span>
                        <span><i class="fa-solid fa-circle-check me-1" style="color:var(--ss-gold);"></i> Same-Day Callbacks</span>
                    </div>
                </div>
            </div>

            @if($isContactFormAllowed)
            <div class="col-lg-7">
                <div class="bg-white p-4 p-md-5 rounded-4 h-100" style="border:1px solid var(--ss-border); box-shadow:0 16px 38px rgba(59,16,46,0.08);">
                    <div class="mb-4">
                        <div class="ss-sec-eyebrow text-start mb-1">SEND AN INQUIRY</div>
                        <h3 class="ss-serif fw-bold mb-1" style="color:var(--ss-plum);">We'd Love to Hear From You</h3>
                        <p class="small text-muted mb-0">Fill out the form below and our studio team will respond shortly.</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success rounded-3 border-0 shadow-sm">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger rounded-3 border-0 shadow-sm">
                            <ul class="mb-0 small">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ $contactSubmitUrl }}" method="POST">
                        @csrf
                        <input type="hidden" name="subdomain" value="{{ $baseSub ?? '' }}">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold" style="color:var(--ss-plum);">Full Name *</label>
                                <input type="text" class="form-control py-2 px-3 rounded-3" name="name" value="{{ old('name') }}" required placeholder="Your full name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold" style="color:var(--ss-plum);">Email Address *</label>
                                <input type="email" class="form-control py-2 px-3 rounded-3" name="email" value="{{ old('email') }}" required placeholder="you@example.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold" style="color:var(--ss-plum);">Phone Number</label>
                                <input type="text" class="form-control py-2 px-3 rounded-3" name="phone" value="{{ old('phone') }}" placeholder="+91 98765 43210">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold" style="color:var(--ss-plum);">Subject</label>
                                <input type="text" class="form-control py-2 px-3 rounded-3" name="subject" value="{{ old('subject', 'Salon / Spa Enquiry') }}" placeholder="How can we help?">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold" style="color:var(--ss-plum);">Your Message *</label>
                                <textarea class="form-control py-2 px-3 rounded-3" rows="5" name="message" required placeholder="Tell us about your preferred service, date, or questions...">{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12 pt-2">
                                <button type="submit" class="ss-btn-gold px-4 py-2">
                                    Send Message <i class="fa-solid fa-paper-plane ms-1"></i>
                                </button>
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
