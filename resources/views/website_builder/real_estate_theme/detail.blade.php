@extends('website_builder.real_estate_theme.layout')

@section('content')
@php
    $agency = $agency ?? ($interior ?? \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance());
    $re = is_array($agency->real_estate_data ?? null) ? $agency->real_estate_data : [];
    $sub = $subdomain ?? null;
    $homeUrl = $sub ? route('website-builder.subdomain.site', ['subdomain' => $sub]) : route('website-builder.templates.real_estate');
    $portfolioUrl = $sub ? route('website-builder.subdomain.portfolio', ['subdomain' => $sub]) : route('website-builder.templates.real_estate.portfolio');

    $title = $item['title'] ?? ($defaultFallback['title'] ?? 'Listing');
    $location = $item['location'] ?? ($defaultFallback['location'] ?? '');
    $price = preg_replace('/^\$/', '₹', (string)($item['price'] ?? ($defaultFallback['price'] ?? '')));
    $badge = $item['badge'] ?? ($defaultFallback['badge'] ?? 'For Sale');
    $mainImgRaw = $item['image'] ?? ($defaultFallback['image'] ?? 'assets/website_builder/Templates/Real_estate/property_villa.jpg');
    $mainImg = str_starts_with($mainImgRaw, 'http') ? $mainImgRaw : asset($mainImgRaw);

    $galleryRaw = trim((string)($item['gallery'] ?? ($defaultFallback['gallery'] ?? '')));
    $galleryImgs = [$mainImg];
    if ($galleryRaw !== '') {
        foreach (explode(',', $galleryRaw) as $gPath) {
            $gPath = trim($gPath);
            if ($gPath !== '') {
                $galleryImgs[] = str_starts_with($gPath, 'http') ? $gPath : asset($gPath);
            }
        }
    }
    $galleryImgs = array_values(array_unique($galleryImgs));

    $desc = trim((string)($item['description'] ?? ($defaultFallback['description'] ?? '')));
    $amenitiesRaw = trim((string)($item['amenities'] ?? ($defaultFallback['amenities'] ?? '')));
    $amenities = array_values(array_filter(array_map('trim', explode(',', $amenitiesRaw))));
@endphp

<section class="re-subpage-hero" style="padding:36px 0 32px;">
    <div class="re-container">
        <div style="font-size:13px;color:#cbd5e1;margin-bottom:10px;">
            <a href="{{ $homeUrl }}" style="color:#e7b657;text-decoration:none;">Home</a>
            <span style="margin:0 8px;">/</span>
            <a href="{{ $portfolioUrl }}?filter={{ $kind === 'land' ? 'Land' : 'Properties' }}" style="color:#e7b657;text-decoration:none;">
                {{ $kind === 'land' ? 'Land & Plots' : 'Properties' }}
            </a>
            <span style="margin:0 8px;">/</span>
            <span>{{ $title }}</span>
        </div>
        <h1 style="margin-bottom:8px;">{{ $title }}</h1>
        <p><i class="fa-solid fa-location-dot" style="color:#e7b657;margin-right:6px;"></i>{{ $location }}</p>
    </div>
</section>

<section style="padding:38px 0 60px;">
    <div class="re-container">
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(310px, 1fr));gap:26px;align-items:start;">
            <!-- Left Detail Column (Gallery, Specs, Description, Amenities) -->
            <div style="grid-column: span 1;">
                <div style="background:#fff;border:1px solid rgba(212,161,62,0.3);border-radius:16px;overflow:hidden;box-shadow:0 10px 28px rgba(15,23,42,0.06);margin-bottom:22px;">
                    <div style="position:relative;height:380px;background:#0b1c34;">
                        <img id="reDetailMainImg" src="{{ $mainImg }}" alt="{{ $title }}" style="width:100%;height:100%;object-fit:cover;">
                        <span class="re-badge-status" style="top:16px;left:16px;font-size:12.5px;padding:6px 14px;">{{ $badge }}</span>
                    </div>
                    @if(count($galleryImgs) > 1)
                        <div style="display:flex;gap:10px;padding:12px;overflow-x:auto;background:#fdfaf3;">
                            @foreach($galleryImgs as $gUrl)
                                <img src="{{ $gUrl }}" alt="Gallery" onclick="document.getElementById('reDetailMainImg').src=this.src"
                                     style="width:88px;height:62px;object-fit:cover;border-radius:8px;cursor:pointer;border:2px solid rgba(212,161,62,0.45);flex-shrink:0;">
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Price + Specs Summary -->
                <div class="re-panel-navy" style="padding:22px;margin-bottom:22px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;padding-bottom:14px;border-bottom:1px solid rgba(255,255,255,0.12);margin-bottom:14px;">
                        <div>
                            <div style="font-size:12px;color:#cbd5e1;">Asking Price</div>
                            <div style="font-size:28px;font-weight:800;color:#e7b657;">{{ $price }}</div>
                        </div>
                        <span class="re-btn-gold" style="pointer-events:none;">{{ $item['category'] ?? ($kind === 'land' ? 'Land & Plot' : 'Residence') }}</span>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(130px, 1fr));gap:12px;">
                        @if($kind === 'land')
                            <div style="background:rgba(255,255,255,0.05);padding:10px 12px;border-radius:10px;">
                                <div style="font-size:11px;color:#cbd5e1;">Plot Area</div>
                                <div style="font-weight:700;font-size:14px;"><i class="fa-solid fa-vector-square text-warning"></i> {{ $item['area'] ?? ($defaultFallback['area'] ?? '2 Acres') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.05);padding:10px 12px;border-radius:10px;">
                                <div style="font-size:11px;color:#cbd5e1;">Zoning / Approval</div>
                                <div style="font-weight:700;font-size:14px;">{{ $item['zoning'] ?? ($defaultFallback['zoning'] ?? 'NA Approved') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.05);padding:10px 12px;border-radius:10px;">
                                <div style="font-size:11px;color:#cbd5e1;">Dimensions</div>
                                <div style="font-weight:700;font-size:14px;">{{ $item['dimensions'] ?? ($defaultFallback['dimensions'] ?? 'Standard Plot') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.05);padding:10px 12px;border-radius:10px;">
                                <div style="font-size:11px;color:#cbd5e1;">Road Width</div>
                                <div style="font-weight:700;font-size:14px;">{{ $item['road_width'] ?? ($defaultFallback['road_width'] ?? '40 ft Road') }}</div>
                            </div>
                        @else
                            <div style="background:rgba(255,255,255,0.05);padding:10px 12px;border-radius:10px;">
                                <div style="font-size:11px;color:#cbd5e1;">Bedrooms</div>
                                <div style="font-weight:700;font-size:14px;"><i class="fa-solid fa-bed"></i> {{ $item['beds'] ?? ($defaultFallback['beds'] ?? '4 Beds') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.05);padding:10px 12px;border-radius:10px;">
                                <div style="font-size:11px;color:#cbd5e1;">Bathrooms</div>
                                <div style="font-weight:700;font-size:14px;"><i class="fa-solid fa-bath"></i> {{ $item['baths'] ?? ($defaultFallback['baths'] ?? '3 Baths') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.05);padding:10px 12px;border-radius:10px;">
                                <div style="font-size:11px;color:#cbd5e1;">Built-up Area</div>
                                <div style="font-weight:700;font-size:14px;"><i class="fa-solid fa-ruler-combined"></i> {{ $item['sqft'] ?? ($defaultFallback['sqft'] ?? '2,800 sqft') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.05);padding:10px 12px;border-radius:10px;">
                                <div style="font-size:11px;color:#cbd5e1;">Possession</div>
                                <div style="font-weight:700;font-size:14px;">{{ $item['possession'] ?? ($defaultFallback['possession'] ?? 'Ready to Move') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.05);padding:10px 12px;border-radius:10px;">
                                <div style="font-size:11px;color:#cbd5e1;">Facing</div>
                                <div style="font-weight:700;font-size:14px;">{{ $item['facing'] ?? ($defaultFallback['facing'] ?? 'East Facing') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.05);padding:10px 12px;border-radius:10px;">
                                <div style="font-size:11px;color:#cbd5e1;">Parking</div>
                                <div style="font-weight:700;font-size:14px;">{{ $item['parking'] ?? ($defaultFallback['parking'] ?? '2 Covered Parks') }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                @if($desc !== '')
                <div style="background:#fff;border:1px solid rgba(212,161,62,0.28);border-radius:16px;padding:24px;margin-bottom:22px;">
                    <h3 class="re-serif" style="margin:0 0 12px;font-size:22px;color:#0b1c34;">Overview &amp; Highlights</h3>
                    <p style="margin:0;color:#475569;line-height:1.75;font-size:15px;">{!! nl2br(e($desc)) !!}</p>
                </div>
                @endif

                @if(count($amenities) > 0)
                <div style="background:#fff;border:1px solid rgba(212,161,62,0.28);border-radius:16px;padding:24px;">
                    <h3 class="re-serif" style="margin:0 0 14px;font-size:22px;color:#0b1c34;">{{ $kind === 'land' ? 'Plot Features & Approvals' : 'Amenities & Features' }}</h3>
                    <div style="display:flex;flex-wrap:wrap;gap:10px;">
                        @foreach($amenities as $am)
                            <span style="padding:7px 14px;border-radius:999px;background:#fdf6e7;border:1px solid rgba(212,161,62,0.4);color:#0b1c34;font-size:13px;font-weight:600;">
                                <i class="fa-solid fa-circle-check" style="color:#d8a23d;margin-right:6px;"></i>{{ $am }}
                            </span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column: Sticky Schedule a Site Visit / Enquiry Card -->
            <div class="re-visit-card" style="position:sticky;top:90px;">
                <div class="re-visit-head">
                    <span class="re-visit-icon-box"><i class="fa-regular fa-calendar-check"></i></span>
                    <div>
                        <h3 class="re-visit-title">{{ $re['visit_card_title'] ?? 'Schedule a Site Visit' }}</h3>
                        <p class="re-visit-sub">Interested in {{ $title }}? Book a private tour or send an enquiry.</p>
                    </div>
                </div>

                <div class="re-visit-tabs">
                    <button type="button" class="re-visit-tab-btn active" onclick="reSwitchDetailTab('visit', this)">
                        <i class="fa-regular fa-calendar-check"></i> Site Visit
                    </button>
                    <button type="button" class="re-visit-tab-btn" onclick="reSwitchDetailTab('enquiry', this)">
                        <i class="fa-regular fa-envelope"></i> {{ $re['enquiry_tab_label'] ?? 'Send Enquiry' }}
                    </button>
                </div>

                <div id="reDetailAlert" style="display:none;padding:10px 12px;border-radius:8px;font-size:12.5px;margin-bottom:10px;"></div>

                <form id="reDetailVisitForm" action="{{ route('website-builder.templates.real_estate.book_visit') }}" method="POST">
                    @csrf
                    @if(!empty($subdomain))<input type="hidden" name="subdomain" value="{{ $subdomain }}">@endif
                    <input type="hidden" name="property" value="{{ $title }} ({{ $location }}) — {{ $price }}">
                    <div class="re-form-field"><i class="fa-regular fa-user re-f-icon"></i><input type="text" name="name" class="re-input" placeholder="Your Name" required></div>
                    <div class="re-form-field"><i class="fa-regular fa-envelope re-f-icon"></i><input type="email" name="email" class="re-input" placeholder="Your Email" required></div>
                    <div class="re-form-field"><i class="fa-solid fa-phone re-f-icon"></i><input type="text" name="phone" class="re-input" placeholder="Phone Number"></div>
                    <div class="re-form-field"><i class="fa-regular fa-calendar re-f-icon"></i><input type="date" name="visit_date" class="re-input" min="{{ date('Y-m-d') }}" required></div>
                    <button type="submit" class="re-btn-navy" id="reDetailVisitBtn">
                        <span>{{ $re['visit_btn_text'] ?? 'Book Appointment' }}</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                <form id="reDetailEnquiryForm" action="{{ route('website-builder.templates.real_estate.contact.submit') }}" method="POST" style="display:none;">
                    @csrf
                    @if(!empty($subdomain))<input type="hidden" name="subdomain" value="{{ $subdomain }}">@endif
                    <input type="hidden" name="subject" value="Enquiry: {{ $title }} ({{ $price }})">
                    <div class="re-form-field"><i class="fa-regular fa-user re-f-icon"></i><input type="text" name="name" class="re-input" placeholder="Your Name" required></div>
                    <div class="re-form-field"><i class="fa-regular fa-envelope re-f-icon"></i><input type="email" name="email" class="re-input" placeholder="Your Email" required></div>
                    <div class="re-form-field"><i class="fa-solid fa-phone re-f-icon"></i><input type="text" name="phone" class="re-input" placeholder="Phone Number"></div>
                    <div class="re-form-field"><textarea name="message" rows="3" class="re-input" style="height:auto;padding:8px 12px;" placeholder="Ask about floor plan, pricing, or legal documents..." required></textarea></div>
                    <button type="submit" class="re-btn-navy" id="reDetailEnquiryBtn">
                        <span>{{ $re['enquiry_btn_text'] ?? 'Submit Enquiry' }}</span>
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function reSwitchDetailTab(tab, btn) {
    document.querySelectorAll('.re-visit-tab-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    const vf = document.getElementById('reDetailVisitForm');
    const ef = document.getElementById('reDetailEnquiryForm');
    if (tab === 'enquiry') { vf.style.display = 'none'; ef.style.display = 'block'; }
    else { ef.style.display = 'none'; vf.style.display = 'block'; }
}
['reDetailVisitForm', 'reDetailEnquiryForm'].forEach(function(fid) {
    const f = document.getElementById(fid);
    const alertBox = document.getElementById('reDetailAlert');
    if (!f) return;
    f.addEventListener('submit', function(e) {
        e.preventDefault();
        fetch(f.action, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: new FormData(f)
        }).then(r => r.json()).then(res => {
            alertBox.style.display = 'block';
            alertBox.style.background = res.success ? '#dcfce7' : '#fee2e2';
            alertBox.style.color = res.success ? '#166534' : '#991b1b';
            alertBox.textContent = res.message || 'Submitted!';
            if (res.success) f.reset();
        });
    });
});
</script>
@endpush
