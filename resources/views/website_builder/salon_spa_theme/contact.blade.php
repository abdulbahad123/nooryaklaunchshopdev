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
@endphp

<section class="py-5 position-relative" style="background:linear-gradient(135deg, #2B0922 0%, #4E143F 55%, #340B29 100%); color:#fff;">
    <div class="ss-container text-center py-2">
        <div class="ss-sec-eyebrow text-warning mb-2">GET IN TOUCH</div>
        <h1 class="ss-serif fw-bold mb-2" style="font-size:clamp(28px, 4vw, 42px);">{{ $agency->contact_title ?? 'Book Your Studio Visit' }}</h1>
        <p class="mb-0 mx-auto" style="max-width:600px; color:rgba(255,255,255,0.82);">{{ $agency->contact_subtitle ?? 'Reserve your personalized beauty, spa, or luxury wellness consultation with our expert artists.' }}</p>
    </div>
</section>

<section class="py-5" style="background:linear-gradient(180deg, #FFF7FA 0%, #FDEFF4 100%);">
    <div class="ss-container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="p-4 p-md-5 rounded-4 text-white h-100 d-flex flex-column justify-content-between" style="background:linear-gradient(150deg, #3D1032 0%, #24061C 100%); border:1px solid rgba(241,190,98,0.28); box-shadow:0 18px 40px rgba(42,11,34,0.16);">
                    <div>
                        <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(241,190,98,0.16); color:var(--ss-gold); border:1px solid rgba(241,190,98,0.35); font-weight:600;">
                            <i class="fa-solid fa-spa me-1"></i> Luxury Studio Concierge
                        </span>
                        <h3 class="ss-serif fw-bold mb-2">Visit Our Studio</h3>
                        <p class="small mb-4" style="color:rgba(255,255,255,0.78); line-height:1.65;">Our beauty artists and wellness therapists are ready to craft a relaxing, tailored experience for you.</p>

                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.08);">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:40px; height:40px; background:rgba(241,190,98,0.16); color:var(--ss-gold);">
                                    <i class="fa-solid fa-phone"></i>
                                </span>
                                <div>
                                    <div class="small fw-semibold" style="color:var(--ss-gold);">Call Us</div>
                                    <div class="small text-white">{{ $phoneVal }}</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.08);">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:40px; height:40px; background:rgba(241,190,98,0.16); color:var(--ss-gold);">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                                <div>
                                    <div class="small fw-semibold" style="color:var(--ss-gold);">Email Us</div>
                                    <div class="small text-white text-break">{{ $emailVal }}</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.08);">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:40px; height:40px; background:rgba(241,190,98,0.16); color:var(--ss-gold);">
                                    <i class="fa-solid fa-location-dot"></i>
                                </span>
                                <div>
                                    <div class="small fw-semibold" style="color:var(--ss-gold);">Studio Address</div>
                                    <div class="small text-white">{{ $addrVal }}</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.08);">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:40px; height:40px; background:rgba(241,190,98,0.16); color:var(--ss-gold);">
                                    <i class="fa-solid fa-clock"></i>
                                </span>
                                <div>
                                    <div class="small fw-semibold" style="color:var(--ss-gold);">Opening Hours</div>
                                    <div class="small text-white">Mon – Sun: 10:00 AM – 8:30 PM</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="bg-white p-4 p-md-5 rounded-4 h-100" style="border:1px solid var(--ss-border); box-shadow:0 16px 38px rgba(59,16,46,0.08);">
                    <div class="mb-4">
                        <div class="ss-sec-eyebrow text-start mb-1">SEND A MESSAGE</div>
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
                                    Send Message <i class="fa-solid fa-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
