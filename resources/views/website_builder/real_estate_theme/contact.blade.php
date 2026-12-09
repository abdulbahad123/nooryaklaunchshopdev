@extends('website_builder.real_estate_theme.layout')

@section('content')
@php
    $agency = $agency ?? ($interior ?? \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance());
@endphp

<section class="re-subpage-hero">
    <div class="re-container">
        <div class="re-eyebrow-lines" style="color:#f3cd7a;">Contact Us</div>
        <h1>{{ $agency->contact_title ?? 'Connect With Our Property Advisors' }}</h1>
        <p>{{ $agency->contact_subtitle ?? 'Schedule a private tour or request a legal & valuation consultation for any property or land parcel.' }}</p>
    </div>
</section>

<section style="padding:52px 0;">
    <div class="re-container">
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));gap:28px;align-items:start;">
            <div class="re-panel-navy" style="padding:30px;">
                <h3 class="re-serif" style="margin:0 0 14px;font-size:24px;">Direct Office Channels</h3>
                <p style="color:#cbd5e1;font-size:14px;margin-bottom:24px;">Speak directly with our senior real estate & land acquisition specialists.</p>
                <div class="re-footer-contact-row" style="font-size:15px;margin-bottom:16px;"><i class="fa-solid fa-phone-volume"></i><span>{{ $agency->phone ?? '+91 98765 43210' }}</span></div>
                <div class="re-footer-contact-row" style="font-size:15px;margin-bottom:16px;"><i class="fa-solid fa-envelope"></i><span>{{ $agency->email ?? 'hello@elitenest.com' }}</span></div>
                <div class="re-footer-contact-row" style="font-size:15px;margin-bottom:16px;"><i class="fa-solid fa-location-dot"></i><span>{{ $agency->address ?? '123 Real Estate Ave, New York, NY' }}</span></div>
                <div class="re-footer-contact-row" style="font-size:15px;"><i class="fa-regular fa-clock"></i><span>{{ $agency->working_hours ?? 'Mon - Sat: 9:00 AM - 7:00 PM' }}</span></div>
            </div>

            <div class="re-visit-card" style="padding:28px;">
                <h3 class="re-serif" style="margin:0 0 8px;font-size:22px;color:#0b1c34;">Send an Inquiry</h3>
                <p style="font-size:13px;color:#5c667a;margin-bottom:16px;">Our advisors respond to every inquiry within 2 business hours.</p>

                @if(session('success'))
                    <div style="background:#dcfce7;color:#166534;padding:10px 12px;border-radius:8px;font-size:13px;margin-bottom:14px;">{{ session('success') }}</div>
                @endif

                <form action="{{ route('website-builder.templates.real_estate.contact.submit') }}" method="POST">
                    @csrf
                    @if(!empty($subdomain))
                        <input type="hidden" name="subdomain" value="{{ $subdomain }}">
                    @endif
                    <div class="re-form-field">
                        <i class="fa-regular fa-user re-f-icon"></i>
                        <input type="text" name="name" class="re-input" placeholder="Your Full Name" required>
                    </div>
                    <div class="re-form-field">
                        <i class="fa-regular fa-envelope re-f-icon"></i>
                        <input type="email" name="email" class="re-input" placeholder="Your Email Address" required>
                    </div>
                    <div class="re-form-field">
                        <i class="fa-solid fa-phone re-f-icon"></i>
                        <input type="text" name="phone" class="re-input" placeholder="Phone Number">
                    </div>
                    <div class="re-form-field">
                        <i class="fa-solid fa-tag re-f-icon"></i>
                        <input type="text" name="subject" class="re-input" placeholder="Subject (e.g., Luxury Villa Inquiry)">
                    </div>
                    <div style="margin-bottom:12px;">
                        <textarea name="message" rows="4" class="re-input" style="height:auto;padding:10px 12px;" placeholder="Tell us about your property or land requirements..." required></textarea>
                    </div>
                    <button type="submit" class="re-btn-navy">
                        <span>Send Message</span>
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
