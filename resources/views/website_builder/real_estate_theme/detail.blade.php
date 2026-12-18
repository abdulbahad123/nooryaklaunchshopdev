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
    $galleryImgs = array_slice(array_values(array_unique($galleryImgs)), 0, 20);
    if (count($galleryImgs) < 6) {
        $padPool = $kind === 'land'
            ? [
                asset('assets/website_builder/Templates/Real_estate/land_plot_1.jpg'),
                asset('assets/website_builder/Templates/Real_estate/land_plot_2.jpg'),
                asset('assets/website_builder/Templates/Real_estate/land_plot_3.webp'),
                asset('assets/website_builder/Templates/Real_estate/land_plot_4.webp'),
                asset('assets/website_builder/Templates/Real_estate/land_plot_5.webp'),
                'https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=900&auto=format&fit=crop',
            ]
            : [
                asset('assets/website_builder/Templates/Real_estate/prop_interior_1.webp'),
                asset('assets/website_builder/Templates/Real_estate/property_villa.jpg'),
                asset('assets/website_builder/Templates/Real_estate/property_apartment.jpg'),
                asset('assets/website_builder/Templates/Real_estate/property_home.jpg'),
                asset('assets/website_builder/Templates/Real_estate/hero_villa.jpg'),
                'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=900&auto=format&fit=crop',
            ];
        foreach ($padPool as $padUrl) {
            if (count($galleryImgs) >= 6) break;
            if (!in_array($padUrl, $galleryImgs, true)) {
                $galleryImgs[] = $padUrl;
            }
        }
    }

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

<section style="padding:36px 0 64px;">
    <div class="re-container">
        <div class="re-detail-layout">
            <!-- Left Scrollable Detail Column -->
            <div class="re-detail-main">
                <div style="background:#fff;border:1px solid rgba(212,161,62,0.32);border-radius:18px;overflow:hidden;box-shadow:0 12px 32px rgba(15,23,42,0.07);margin-bottom:24px;">
                    <div style="position:relative;height:420px;background:#0b1c34;overflow:hidden;">
                        <img id="reDetailMainImg" src="{{ $mainImg }}" alt="{{ $title }}" style="width:100%;height:100%;object-fit:cover;transition:opacity .25s ease;">
                        <span class="re-badge-status" style="top:16px;left:16px;font-size:12.5px;padding:6px 15px;">{{ $badge }}</span>
                        <span style="position:absolute;top:16px;right:16px;padding:6px 12px;border-radius:999px;background:rgba(8,21,41,0.78);border:1px solid rgba(231,182,87,0.45);color:#f3cd7a;font-size:11.5px;font-weight:700;">
                            <i class="fa-solid fa-shield-halved me-1"></i> Verified Listing
                        </span>
                        @if(count($galleryImgs) > 1)
                            <button type="button" onclick="reDetailSlide(-1)" aria-label="Previous image"
                                    style="position:absolute;left:14px;top:50%;transform:translateY(-50%);width:38px;height:38px;border-radius:50%;background:rgba(8,21,41,0.8);border:1px solid #e7b657;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                                <i class="fa-solid fa-chevron-left"></i>
                            </button>
                            <button type="button" onclick="reDetailSlide(1)" aria-label="Next image"
                                    style="position:absolute;right:14px;top:50%;transform:translateY(-50%);width:38px;height:38px;border-radius:50%;background:rgba(8,21,41,0.8);border:1px solid #e7b657;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                                <i class="fa-solid fa-chevron-right"></i>
                            </button>
                            <span id="reDetailSlideCounter"
                                  style="position:absolute;bottom:14px;right:16px;padding:4px 12px;border-radius:999px;background:rgba(8,21,41,0.82);color:#e7b657;font-size:12px;font-weight:700;">
                                1 / {{ count($galleryImgs) }}
                            </span>
                        @endif
                    </div>
                    @if(count($galleryImgs) > 1)
                        <div style="position:relative;background:#fdfaf3;border-top:1px solid rgba(212,161,62,0.18);padding:12px {{ count($galleryImgs) > 6 ? '38px' : '14px' }};">
                            @if(count($galleryImgs) > 6)
                                <button type="button" onclick="reThumbScroll(-1)" aria-label="Previous thumbnails"
                                        style="position:absolute;left:8px;top:50%;transform:translateY(-50%);width:26px;height:26px;border-radius:50%;background:#0b1c34;border:1px solid #e7b657;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:11px;z-index:2;">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </button>
                                <button type="button" onclick="reThumbScroll(1)" aria-label="Next thumbnails"
                                        style="position:absolute;right:8px;top:50%;transform:translateY(-50%);width:26px;height:26px;border-radius:50%;background:#0b1c34;border:1px solid #e7b657;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:11px;z-index:2;">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            @endif
                            <div id="reDetailThumbTrack" style="display:flex;gap:10px;overflow-x:auto;scroll-behavior:smooth;scrollbar-width:none;">
                                @foreach($galleryImgs as $gi => $gUrl)
                                    <img src="{{ $gUrl }}" alt="Gallery {{ $gi + 1 }}" onclick="reDetailGo({{ $gi }})"
                                         class="re-detail-thumb" data-idx="{{ $gi }}"
                                         style="flex:0 0 calc((100% - 50px) / 6);min-width:calc((100% - 50px) / 6);height:64px;object-fit:cover;border-radius:10px;cursor:pointer;border:2px solid {{ $gi === 0 ? '#0b1c34' : 'rgba(212,161,62,0.3)' }};transition:all .2s;">
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Price + Specs Summary -->
                <div class="re-panel-navy" style="padding:24px;margin-bottom:24px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;padding-bottom:16px;border-bottom:1px solid rgba(255,255,255,0.12);margin-bottom:16px;">
                        <div>
                            <div style="font-size:12px;color:#cbd5e1;text-transform:uppercase;letter-spacing:0.06em;">Asking Price</div>
                            <div style="font-size:30px;font-weight:800;color:#e7b657;line-height:1.15;">{{ $price }}</div>
                        </div>
                        <span class="re-btn-gold" style="pointer-events:none;">{{ $item['category'] ?? ($kind === 'land' ? 'Land & Plot' : 'Residence') }}</span>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(150px, 1fr));gap:12px;">
                        @if($kind === 'land')
                            <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(231,182,87,0.16);padding:12px 14px;border-radius:12px;">
                                <div style="font-size:11px;color:#cbd5e1;margin-bottom:3px;">Plot Area</div>
                                <div style="font-weight:700;font-size:14.5px;color:#fff;"><i class="fa-solid fa-vector-square" style="color:#e7b657;margin-right:6px;"></i>{{ $item['area'] ?? ($defaultFallback['area'] ?? '2 Acres') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(231,182,87,0.16);padding:12px 14px;border-radius:12px;">
                                <div style="font-size:11px;color:#cbd5e1;margin-bottom:3px;">Zoning / Approval</div>
                                <div style="font-weight:700;font-size:14.5px;color:#fff;"><i class="fa-solid fa-file-shield" style="color:#e7b657;margin-right:6px;"></i>{{ $item['zoning'] ?? ($defaultFallback['zoning'] ?? 'NA Approved') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(231,182,87,0.16);padding:12px 14px;border-radius:12px;">
                                <div style="font-size:11px;color:#cbd5e1;margin-bottom:3px;">Dimensions</div>
                                <div style="font-weight:700;font-size:14.5px;color:#fff;"><i class="fa-solid fa-ruler-combined" style="color:#e7b657;margin-right:6px;"></i>{{ $item['dimensions'] ?? ($defaultFallback['dimensions'] ?? 'Standard Plot') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(231,182,87,0.16);padding:12px 14px;border-radius:12px;">
                                <div style="font-size:11px;color:#cbd5e1;margin-bottom:3px;">Road Width</div>
                                <div style="font-weight:700;font-size:14.5px;color:#fff;"><i class="fa-solid fa-road" style="color:#e7b657;margin-right:6px;"></i>{{ $item['road_width'] ?? ($defaultFallback['road_width'] ?? '40 ft Road') }}</div>
                            </div>
                        @else
                            <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(231,182,87,0.16);padding:12px 14px;border-radius:12px;">
                                <div style="font-size:11px;color:#cbd5e1;margin-bottom:3px;">Bedrooms</div>
                                <div style="font-weight:700;font-size:14.5px;color:#fff;"><i class="fa-solid fa-bed" style="color:#e7b657;margin-right:6px;"></i>{{ $item['beds'] ?? ($defaultFallback['beds'] ?? '4 Beds') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(231,182,87,0.16);padding:12px 14px;border-radius:12px;">
                                <div style="font-size:11px;color:#cbd5e1;margin-bottom:3px;">Bathrooms</div>
                                <div style="font-weight:700;font-size:14.5px;color:#fff;"><i class="fa-solid fa-bath" style="color:#e7b657;margin-right:6px;"></i>{{ $item['baths'] ?? ($defaultFallback['baths'] ?? '3 Baths') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(231,182,87,0.16);padding:12px 14px;border-radius:12px;">
                                <div style="font-size:11px;color:#cbd5e1;margin-bottom:3px;">Built-up Area</div>
                                <div style="font-weight:700;font-size:14.5px;color:#fff;"><i class="fa-solid fa-ruler-combined" style="color:#e7b657;margin-right:6px;"></i>{{ $item['sqft'] ?? ($defaultFallback['sqft'] ?? '2,800 sqft') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(231,182,87,0.16);padding:12px 14px;border-radius:12px;">
                                <div style="font-size:11px;color:#cbd5e1;margin-bottom:3px;">Possession</div>
                                <div style="font-weight:700;font-size:14.5px;color:#fff;"><i class="fa-solid fa-key" style="color:#e7b657;margin-right:6px;"></i>{{ $item['possession'] ?? ($defaultFallback['possession'] ?? 'Ready to Move') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(231,182,87,0.16);padding:12px 14px;border-radius:12px;">
                                <div style="font-size:11px;color:#cbd5e1;margin-bottom:3px;">Facing</div>
                                <div style="font-weight:700;font-size:14.5px;color:#fff;"><i class="fa-regular fa-compass" style="color:#e7b657;margin-right:6px;"></i>{{ $item['facing'] ?? ($defaultFallback['facing'] ?? 'East Facing') }}</div>
                            </div>
                            <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(231,182,87,0.16);padding:12px 14px;border-radius:12px;">
                                <div style="font-size:11px;color:#cbd5e1;margin-bottom:3px;">Parking</div>
                                <div style="font-weight:700;font-size:14.5px;color:#fff;"><i class="fa-solid fa-car" style="color:#e7b657;margin-right:6px;"></i>{{ $item['parking'] ?? ($defaultFallback['parking'] ?? '2 Covered Parks') }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                @if($desc !== '')
                <div style="background:#fff;border:1px solid rgba(212,161,62,0.28);border-radius:18px;padding:26px;margin-bottom:24px;box-shadow:0 6px 20px rgba(15,23,42,0.04);">
                    <h3 class="re-serif" style="margin:0 0 12px;font-size:22px;color:#0b1c34;">Overview &amp; Highlights</h3>
                    <p style="margin:0;color:#475569;line-height:1.8;font-size:15px;">{!! nl2br(e($desc)) !!}</p>
                </div>
                @endif

                @if(count($amenities) > 0)
                <div style="background:#fff;border:1px solid rgba(212,161,62,0.28);border-radius:18px;padding:26px;box-shadow:0 6px 20px rgba(15,23,42,0.04);">
                    <h3 class="re-serif" style="margin:0 0 14px;font-size:22px;color:#0b1c34;">{{ $kind === 'land' ? 'Plot Features & Approvals' : 'Amenities & Features' }}</h3>
                    <div style="display:flex;flex-wrap:wrap;gap:10px;">
                        @foreach($amenities as $am)
                            <span style="padding:8px 15px;border-radius:999px;background:#fdf6e7;border:1px solid rgba(212,161,62,0.4);color:#0b1c34;font-size:13px;font-weight:600;">
                                <i class="fa-solid fa-circle-check" style="color:#d8a23d;margin-right:6px;"></i>{{ $am }}
                            </span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column: Sticky / Fixed on Scroll Schedule a Site Visit / Enquiry Card -->
            <div class="re-visit-card re-detail-sticky">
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
const reDetailImgs = @json($galleryImgs);
let reDetailIdx = 0;
function reDetailGo(idx) {
    if (!reDetailImgs.length) return;
    reDetailIdx = (idx + reDetailImgs.length) % reDetailImgs.length;
    const main = document.getElementById('reDetailMainImg');
    if (main) main.src = reDetailImgs[reDetailIdx];
    const cnt = document.getElementById('reDetailSlideCounter');
    if (cnt) cnt.textContent = (reDetailIdx + 1) + ' / ' + reDetailImgs.length;
    document.querySelectorAll('.re-detail-thumb').forEach((t, i) => {
        t.style.borderColor = (i === reDetailIdx) ? '#0b1c34' : 'rgba(212,161,62,0.3)';
        if (i === reDetailIdx) {
            t.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
        }
    });
}
function reDetailSlide(dir) { reDetailGo(reDetailIdx + dir); }
function reThumbScroll(dir) {
    const tr = document.getElementById('reDetailThumbTrack');
    if (tr) tr.scrollBy({ left: dir * Math.max(180, Math.round(tr.clientWidth * 0.8)), behavior: 'smooth' });
}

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
