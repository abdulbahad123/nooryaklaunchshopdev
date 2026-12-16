@extends('website_builder.real_estate_theme.layout')

@section('content')
@php
    $agency = $agency ?? ($interior ?? \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance());
    $phone = $agency->phone ?? '+91 98765 43210';
    $email = $agency->email ?? 'hello@eliterealestate.com';
    $address = $agency->address ?? '123 Real Estate Ave, New York, NY';
    $hours = $agency->working_hours ?? 'Mon - Sat: 9:00 AM - 7:00 PM';
    $faqs = !empty($agency->faqs_data) ? $agency->faqs_data : [
        ['q' => 'How do I schedule a private site visit for a property or land plot?', 'a' => 'Simply use the Schedule a Site Visit form on our Home page or Property Detail page, or submit an inquiry below with your preferred date and time.'],
        ['q' => 'Are all properties and land parcels legally verified?', 'a' => 'Yes. Every property and land listing undergoes a 30-point legal title check, RERA/zoning verification, and encumbrance clearance before being listed.'],
        ['q' => 'Do you assist with home loans and property registration?', 'a' => 'Yes, our dedicated advisory & legal desk assists with bank loan approvals, stamp duty guidance, and end-to-end deed registration.'],
        ['q' => 'Are there any hidden brokerage or consultation charges?', 'a' => 'No hidden charges. All pricing, taxes, and advisory terms are shared transparently upfront.'],
    ];
    $mapQuery = urlencode($address);
    $isContactFormAllowed = isset($agency) && method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('contact_form', $customer ?? null) : true;
    $isMapAllowed         = isset($agency) && method_exists($agency, 'isFeatureEnabled') ? $agency->isFeatureEnabled('map_section', $customer ?? null) : true;
@endphp

<section class="re-subpage-hero">
    <div class="re-container">
        <div class="re-eyebrow-lines" style="color:#f3cd7a;">Contact Us</div>
        <h1>{{ $agency->contact_title ?? 'Connect With Our Property Advisors' }}</h1>
        <p>{{ $agency->contact_subtitle ?? 'Schedule a private tour or request a legal & valuation consultation for any property or land parcel.' }}</p>
    </div>
</section>

<!-- 4 Quick Contact Info Cards -->
<section style="padding:36px 0 18px;">
    <div class="re-container">
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:16px;">
            <div class="re-panel-cream" style="padding:20px;display:flex;align-items:center;gap:14px;">
                <span class="re-visit-icon-box"><i class="fa-solid fa-phone-volume"></i></span>
                <div>
                    <div style="font-size:11.5px;color:#7a5c28;font-weight:700;text-transform:uppercase;">Call Us</div>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" style="font-size:15px;font-weight:700;color:#0b1c34;text-decoration:none;">{{ $phone }}</a>
                </div>
            </div>
            <div class="re-panel-cream" style="padding:20px;display:flex;align-items:center;gap:14px;">
                <span class="re-visit-icon-box"><i class="fa-solid fa-envelope"></i></span>
                <div>
                    <div style="font-size:11.5px;color:#7a5c28;font-weight:700;text-transform:uppercase;">Email Us</div>
                    <a href="mailto:{{ $email }}" style="font-size:14.5px;font-weight:700;color:#0b1c34;text-decoration:none;word-break:break-all;">{{ $email }}</a>
                </div>
            </div>
            <div class="re-panel-cream" style="padding:20px;display:flex;align-items:center;gap:14px;">
                <span class="re-visit-icon-box"><i class="fa-solid fa-location-dot"></i></span>
                <div>
                    <div style="font-size:11.5px;color:#7a5c28;font-weight:700;text-transform:uppercase;">Visit Office</div>
                    <div style="font-size:13.5px;font-weight:700;color:#0b1c34;">{{ $address }}</div>
                </div>
            </div>
            <div class="re-panel-cream" style="padding:20px;display:flex;align-items:center;gap:14px;">
                <span class="re-visit-icon-box"><i class="fa-regular fa-clock"></i></span>
                <div>
                    <div style="font-size:11.5px;color:#7a5c28;font-weight:700;text-transform:uppercase;">Working Hours</div>
                    <div style="font-size:13.5px;font-weight:700;color:#0b1c34;">{{ $hours }}</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Split Map/Office Showcase + Inquiry Form -->
<section style="padding:24px 0 46px;">
    <div class="re-container">
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(310px, 1fr));gap:26px;align-items:stretch;">
            <div class="re-panel-navy" style="padding:28px;display:flex;flex-direction:column;justify-content:space-between;gap:18px;">
                <div>
                    <div style="font-size:11.5px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:#e7b657;margin-bottom:6px;">Our Advisory Desk</div>
                    <h3 class="re-serif" style="margin:0 0 10px;font-size:26px;color:#fff;">Visit Our Real Estate Lounge</h3>
                    <p style="color:#cbd5e1;font-size:14px;line-height:1.6;margin:0 0 18px;">Speak directly with our senior property &amp; land acquisition advisors for private site tours, legal verification reports, and investment projections.</p>
                </div>

                @if($isMapAllowed)
                <div style="border-radius:14px;overflow:hidden;border:1px solid rgba(231,182,87,0.3);height:240px;background:#06101f;">
                    <iframe title="Office Map" width="100%" height="100%" style="border:0;" loading="lazy"
                            src="https://maps.google.com/maps?q={{ $mapQuery }}&t=&z=13&ie=UTF8&iwloc=&output=embed"></iframe>
                </div>
                @endif

                <div style="display:flex;flex-wrap:wrap;gap:12px;justify-content:space-between;padding-top:12px;border-top:1px solid rgba(255,255,255,0.12);font-size:12.5px;color:#e2e8f0;">
                    <span><i class="fa-solid fa-circle-check" style="color:#e7b657;margin-right:6px;"></i>Free Legal Consultation</span>
                    <span><i class="fa-solid fa-circle-check" style="color:#e7b657;margin-right:6px;"></i>Chauffeur Site Visits</span>
                    <span><i class="fa-solid fa-circle-check" style="color:#e7b657;margin-right:6px;"></i>Same-Day Callbacks</span>
                </div>
            </div>

            @if($isContactFormAllowed)
            <div class="re-visit-card" style="padding:28px;">
                <div class="re-visit-head">
                    <span class="re-visit-icon-box"><i class="fa-regular fa-paper-plane"></i></span>
                    <div>
                        <h3 class="re-visit-title">Send an Inquiry</h3>
                        <p class="re-visit-sub">Our advisors respond to every inquiry within 2 business hours.</p>
                    </div>
                </div>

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
                        <input type="text" name="subject" class="re-input" placeholder="Subject (e.g., Luxury Villa or Land Inquiry)">
                    </div>
                    <div style="margin-bottom:14px;">
                        <textarea name="message" rows="4" class="re-input" style="height:auto;padding:10px 12px;" placeholder="Tell us about your property, budget, or land requirements..." required></textarea>
                    </div>
                    <button type="submit" class="re-btn-navy">
                        <span>Send Message</span>
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</section>

<!-- FAQs & Immediate Consultation Section -->
<section style="padding:18px 0 64px;">
    <div class="re-container">
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(310px, 1fr));gap:26px;align-items:start;">
            <div>
                <div class="re-eyebrow-lines" style="margin-bottom:4px;">{{ $agency->faqs_badge ?? 'FAQS' }}</div>
                <h2 class="re-sec-title" style="text-align:left;margin-bottom:20px;">{{ $agency->faqs_title ?? 'Frequently Asked Questions' }}</h2>

                <div style="display:flex;flex-direction:column;gap:12px;">
                    @foreach($faqs as $fi => $f)
                        <div style="background:#fff;border:1px solid rgba(212,161,62,0.3);border-radius:14px;overflow:hidden;">
                            <button type="button" onclick="reToggleFaq({{ $fi }})"
                                    style="width:100%;padding:16px 20px;background:#fff;border:none;text-align:left;display:flex;align-items:center;justify-content:space-between;gap:12px;font-weight:700;font-size:14.5px;color:#0b1c34;cursor:pointer;">
                                <span>{{ $f['q'] ?? ($f['question'] ?? '') }}</span>
                                <span id="reFaqIcon{{ $fi }}" style="width:28px;height:28px;border-radius:50%;background:#fdf6e7;color:#0b1c34;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="fa-solid {{ $fi === 0 ? 'fa-minus' : 'fa-plus' }}"></i>
                                </span>
                            </button>
                            <div id="reFaqBody{{ $fi }}" style="display:{{ $fi === 0 ? 'block' : 'none' }};padding:0 20px 16px;font-size:13.5px;color:#475569;line-height:1.65;">
                                {{ $f['a'] ?? ($f['answer'] ?? '') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="re-panel-navy" style="padding:32px;text-align:center;">
                <span class="re-brand-icon" style="width:54px;height:54px;font-size:22px;margin:0 auto 14px;"><i class="fa-solid fa-headset"></i></span>
                <h3 class="re-serif" style="margin:0 0 10px;font-size:25px;color:#fff;">{{ $agency->helpline_title ?? 'Need Immediate Consultation?' }}</h3>
                <p style="color:#cbd5e1;font-size:14px;line-height:1.6;margin:0 0 22px;">
                    {{ $agency->helpline_desc ?? 'Speak directly with our senior property consultants for instant pricing, RERA documents, and private tour scheduling.' }}
                </p>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="re-btn-gold">
                    <i class="fa-solid fa-phone-volume"></i>
                    <span>{{ $agency->helpline_btn_text ?? 'Call Property Desk' }}</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function reToggleFaq(idx) {
    const body = document.getElementById('reFaqBody' + idx);
    const icon = document.getElementById('reFaqIcon' + idx)?.querySelector('i');
    if (!body) return;
    const isOpen = body.style.display === 'block';
    body.style.display = isOpen ? 'none' : 'block';
    if (icon) {
        icon.classList.toggle('fa-plus', isOpen);
        icon.classList.toggle('fa-minus', !isOpen);
    }
}
</script>
@endpush
