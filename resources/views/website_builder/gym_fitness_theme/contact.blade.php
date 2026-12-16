@extends('website_builder.gym_fitness_theme.layout')
@section('title', 'Contact Us — ' . ($agency->site_title ?? 'FitZone'))

@section('content')
@php
    $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
    $baseSub = !empty($subdomain) ? $subdomain : null;
    $contactSubmitUrl = $isCustomDom ? url('/contact') : route('website-builder.templates.gym_fitness.contact.submit');
    $phoneVal = !empty($agency->phone) ? $agency->phone : '+1 555 123 4567';
    $emailVal = !empty($agency->email) ? $agency->email : 'hello@fitzone.com';
    $addrVal = !empty(trim((string)($agency->address ?? ''))) ? trim((string)$agency->address) : '123 Fitness Street, New York, NY 10001';
    $hoursVal = !empty($agency->working_hours) ? $agency->working_hours : 'Mon – Sun: 5:30 AM – 10:30 PM';
    $customMap = trim((string)($agency->contact_map_embed ?? ''));
    $isContactFormAllowed = isset($agency) && method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('contact_form', $customer ?? null) : true;
    $isMapAllowed         = isset($agency) && method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('map_section', $customer ?? null) : true;
    $faqs = !empty($agency->faqs_data) && is_array($agency->faqs_data) ? $agency->faqs_data : [
        ['q' => 'Do you offer a free trial?', 'a' => 'Yes! Every new visitor can book a 7-day free trial pass to experience our gym and classes.'],
        ['q' => 'Can I switch between Monthly and Yearly plans?', 'a' => 'Yes, you can upgrade or switch your membership plan anytime at our front desk.'],
        ['q' => 'Are personal trainers included?', 'a' => 'Personal training sessions are included in Premium and Elite plans, and available as add-ons for Basic members.'],
    ];
@endphp

<section class="py-5 text-white" style="background:linear-gradient(135deg, #111827 0%, #1F2937 100%); border-bottom:3px solid var(--gf-lime);">
    <div class="gf-container text-center">
        <div class="small fw-bold text-uppercase mb-2" style="color:var(--gf-lime); letter-spacing:0.08em;">CONTACT US</div>
        <h1 class="fw-black mb-2">{{ $agency->contact_title ?? 'Connect With FitZone' }}</h1>
        <p class="mb-0 mx-auto" style="max-width:600px; color:rgba(255,255,255,0.78);">{{ $agency->contact_subtitle ?? 'Have questions about memberships, personal training, or classes? Reach out today.' }}</p>
    </div>
</section>

<section class="py-4 bg-light">
    <div class="gf-container">
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="bg-white p-3 rounded-4 border shadow-sm h-100">
                    <div class="small fw-bold text-uppercase mb-1" style="color:var(--gf-lime-dark);">Call Us</div>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phoneVal) }}" class="fw-bold text-dark text-decoration-none small">{{ $phoneVal }}</a>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="bg-white p-3 rounded-4 border shadow-sm h-100">
                    <div class="small fw-bold text-uppercase mb-1" style="color:var(--gf-lime-dark);">Email Us</div>
                    <a href="mailto:{{ $emailVal }}" class="fw-bold text-dark text-decoration-none small text-break">{{ $emailVal }}</a>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="bg-white p-3 rounded-4 border shadow-sm h-100">
                    <div class="small fw-bold text-uppercase mb-1" style="color:var(--gf-lime-dark);">Gym Address</div>
                    <div class="fw-bold text-dark small">{{ $addrVal }}</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="bg-white p-3 rounded-4 border shadow-sm h-100">
                    <div class="small fw-bold text-uppercase mb-1" style="color:var(--gf-lime-dark);">Hours</div>
                    <div class="fw-bold text-dark small">{{ $hoursVal }}</div>
                </div>
            </div>
        </div>

        <div class="row g-4 align-items-stretch mb-5">
            <div class="col-lg-5">
                <div class="p-4 rounded-4 text-white h-100 d-flex flex-column justify-content-between gap-3" style="background:#111827;">
                    <div>
                        <h3 class="h4 fw-bold mb-2">Visit FitZone Club</h3>
                        <p class="small text-white-50 mb-3">Tour our training floor, meet our certified coaches, and start your fitness journey.</p>
                    </div>
                    @if($isMapAllowed)
                    <div class="rounded-4 overflow-hidden border border-secondary" style="height:260px;">
                        @if(!empty($customMap) && str_contains($customMap, '<iframe'))
                            {!! str_replace('<iframe', '<iframe style="width:100%;height:260px;border:0;"', $customMap) !!}
                        @else
                            <iframe title="Gym Map" width="100%" height="260" style="border:0;" loading="lazy"
                                    src="{{ !empty($customMap) && str_starts_with($customMap, 'http') ? $customMap : ('https://maps.google.com/maps?q=' . urlencode($addrVal) . '&t=&z=13&ie=UTF8&iwloc=&output=embed') }}"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
            @if($isContactFormAllowed)
            <div class="col-lg-7">
                <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm h-100">
                    <h3 class="h4 fw-bold text-dark mb-1">Send a Message</h3>
                    <p class="small text-muted mb-4">Our team responds to every inquiry within 2 hours.</p>
                    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                    <form action="{{ $contactSubmitUrl }}" method="POST">
                        @csrf
                        <input type="hidden" name="subdomain" value="{{ $baseSub ?? '' }}">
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
                                <input type="text" class="form-control" name="subject" value="Gym Membership Inquiry">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Message *</label>
                                <textarea class="form-control" rows="4" name="message" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="gf-btn-lime px-4">Send Message <i class="fa-solid fa-paper-plane"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        </div>

        <div id="faq" class="bg-white p-4 rounded-4 border shadow-sm">
            <h3 class="h4 fw-bold text-dark mb-3">Frequently Asked Questions</h3>
            <div class="accordion" id="gfFaqAcc">
                @foreach($faqs as $fi => $fq)
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $fi > 0 ? 'collapsed' : '' }} fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#gfFaq{{ $fi }}">
                                {{ $fq['q'] ?? ($fq['question'] ?? '') }}
                            </button>
                        </h2>
                        <div id="gfFaq{{ $fi }}" class="accordion-collapse collapse {{ $fi === 0 ? 'show' : '' }}" data-bs-parent="#gfFaqAcc">
                            <div class="accordion-body small text-muted">{{ $fq['a'] ?? ($fq['answer'] ?? '') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
