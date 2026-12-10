@extends('website_builder.agency_template.admin.layout')

@section('content')
@php
    $re = is_array($agency->real_estate_data ?? null) ? $agency->real_estate_data : [];
    $defaults = \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance()->real_estate_data;
    $heroSlides = !empty($re['hero_slides']) ? $re['hero_slides'] : ($defaults['hero_slides'] ?? []);
    $properties = !empty($re['properties']) ? $re['properties'] : ($defaults['properties'] ?? []);
    $lands = !empty($re['lands']) ? $re['lands'] : ($defaults['lands'] ?? []);
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="fa-solid fa-house-chimney text-warning me-2"></i>Real Estate Properties &amp; Land</h3>
        <p class="text-muted small mb-0">Manage Properties, Land &amp; Plots (via separate Add/Edit pages), Hero Banner Slides, and dynamic theme labels.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ $liveUrl ?? route('website-builder.templates.real_estate') }}" target="_blank" class="btn btn-outline-dark btn-sm fw-bold">
            <i class="fa-solid fa-eye me-1"></i> Preview Site
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- 1. FEATURED PROPERTIES LIST TABLE (Separate Add/Edit Page) -->
<div class="card card-editor p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-0"><i class="fa-solid fa-building text-primary me-2"></i>Featured Properties List ({{ count($properties) }})</h5>
            <p class="text-muted small mb-0">Click Edit or Add Property to open the full detail &amp; 20-image gallery slider editor page.</p>
        </div>
        <a href="{{ route('website-builder.agency-admin.real_estate.item', ['kind' => 'property']) }}" class="btn btn-sm btn-warning fw-bold text-dark">
            <i class="fa-solid fa-plus me-1"></i> Add Property
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title &amp; Category</th>
                    <th>Location</th>
                    <th>Price</th>
                    <th>Badge</th>
                    <th>Slider Images</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($properties as $pi => $prop)
                    @php
                        $pImg = !empty($prop['image']) ? (str_starts_with($prop['image'], 'http') ? $prop['image'] : asset($prop['image'])) : asset('assets/website_builder/Templates/Real_estate/property_villa.jpg');
                        $galCount = !empty($prop['gallery']) ? count(array_filter(array_map('trim', explode(',', (string)$prop['gallery'])))) : 0;
                    @endphp
                    <tr>
                        <td class="fw-bold text-muted">{{ $pi + 1 }}</td>
                        <td><img src="{{ $pImg }}" alt="" style="width:54px;height:38px;object-fit:cover;border-radius:6px;"></td>
                        <td>
                            <div class="fw-bold text-dark">{{ $prop['title'] ?? '' }}</div>
                            <div class="small text-muted">{{ $prop['beds'] ?? '' }} • {{ $prop['baths'] ?? '' }} • {{ $prop['sqft'] ?? '' }}</div>
                        </td>
                        <td class="small">{{ $prop['location'] ?? '' }}</td>
                        <td class="fw-bold text-dark">{{ preg_replace('/^\$/', '₹', (string)($prop['price'] ?? '')) }}</td>
                        <td><span class="badge bg-warning text-dark">{{ $prop['badge'] ?? 'For Sale' }}</span></td>
                        <td><span class="badge bg-secondary">{{ $galCount + 1 }} Slides</span></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('website-builder.agency-admin.real_estate.item', ['kind' => 'property', 'index' => $pi]) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                </a>
                                <form action="{{ route('website-builder.agency-admin.real_estate.item.delete') }}" method="POST" onsubmit="return confirm('Delete this property?');">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="kind" value="property">
                                    <input type="hidden" name="index" value="{{ $pi }}">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No properties added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- 2. FEATURED LAND & PLOTS LIST TABLE (Separate Add/Edit Page) -->
<div class="card card-editor p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-0"><i class="fa-solid fa-tree text-success me-2"></i>Featured Land &amp; Plots List ({{ count($lands) }})</h5>
            <p class="text-muted small mb-0">Click Edit or Add Land Plot to open the full detail &amp; 20-image gallery slider editor page.</p>
        </div>
        <a href="{{ route('website-builder.agency-admin.real_estate.item', ['kind' => 'land']) }}" class="btn btn-sm btn-success fw-bold">
            <i class="fa-solid fa-plus me-1"></i> Add Land Plot
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title &amp; Area</th>
                    <th>Location</th>
                    <th>Price</th>
                    <th>Badge</th>
                    <th>Slider Images</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lands as $li => $land)
                    @php
                        $lImg = !empty($land['image']) ? (str_starts_with($land['image'], 'http') ? $land['image'] : asset($land['image'])) : asset('assets/website_builder/Templates/Real_estate/land_plot_1.jpg');
                        $lGalCount = !empty($land['gallery']) ? count(array_filter(array_map('trim', explode(',', (string)$land['gallery'])))) : 0;
                    @endphp
                    <tr>
                        <td class="fw-bold text-muted">{{ $li + 1 }}</td>
                        <td><img src="{{ $lImg }}" alt="" style="width:54px;height:38px;object-fit:cover;border-radius:6px;"></td>
                        <td>
                            <div class="fw-bold text-dark">{{ $land['title'] ?? '' }}</div>
                            <div class="small text-muted">{{ $land['area'] ?? '' }} • {{ $land['zoning'] ?? 'NA Approved' }}</div>
                        </td>
                        <td class="small">{{ $land['location'] ?? '' }}</td>
                        <td class="fw-bold text-dark">{{ preg_replace('/^\$/', '₹', (string)($land['price'] ?? '')) }}</td>
                        <td><span class="badge bg-warning text-dark">{{ $land['badge'] ?? 'For Sale' }}</span></td>
                        <td><span class="badge bg-secondary">{{ $lGalCount + 1 }} Slides</span></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('website-builder.agency-admin.real_estate.item', ['kind' => 'land', 'index' => $li]) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                </a>
                                <form action="{{ route('website-builder.agency-admin.real_estate.item.delete') }}" method="POST" onsubmit="return confirm('Delete this land plot?');">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="kind" value="land">
                                    <input type="hidden" name="index" value="{{ $li }}">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No land plots added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- 3. HERO BANNER SLIDER LIST TABLE (Separate Add/Edit Page) -->
<div class="card card-editor p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-0"><i class="fa-solid fa-images text-warning me-2"></i>Hero Banner Slider List ({{ count($heroSlides) }})</h5>
            <p class="text-muted small mb-0">Click Edit or Add Hero Slide to manage each slide banner image and content on a dedicated page.</p>
        </div>
        <a href="{{ route('website-builder.agency-admin.real_estate.item', ['kind' => 'hero_slide']) }}" class="btn btn-sm btn-warning fw-bold text-dark">
            <i class="fa-solid fa-plus me-1"></i> Add Hero Slide
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase">
                <tr>
                    <th>#</th>
                    <th>Banner Image</th>
                    <th>Headline &amp; Subtitle</th>
                    <th>Badge</th>
                    <th>Button</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($heroSlides as $hi => $slide)
                    @php
                        $sImg = !empty($slide['image']) ? (str_starts_with($slide['image'], 'http') ? $slide['image'] : asset($slide['image'])) : asset('assets/website_builder/Templates/Real_estate/herobanner_realestate.webp');
                    @endphp
                    <tr>
                        <td class="fw-bold text-muted">{{ $hi + 1 }}</td>
                        <td><img src="{{ $sImg }}" alt="" style="width:76px;height:40px;object-fit:cover;border-radius:6px;"></td>
                        <td>
                            <div class="fw-bold text-dark">{{ str_replace(["\r\n", "\n", "\r"], ' ', (string)($slide['title'] ?? '')) }}</div>
                            <div class="small text-muted">{{ \Illuminate\Support\Str::limit((string)($slide['subtitle'] ?? ''), 65) }}</div>
                        </td>
                        <td><span class="badge bg-dark text-warning">{{ $slide['badge'] ?? '' }}</span></td>
                        <td class="small fw-semibold">{{ $slide['btn_text'] ?? 'Explore Properties' }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('website-builder.agency-admin.real_estate.item', ['kind' => 'hero_slide', 'index' => $hi]) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                </a>
                                <form action="{{ route('website-builder.agency-admin.real_estate.item.delete') }}" method="POST" onsubmit="return confirm('Delete this hero slide?');">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="kind" value="hero_slide">
                                    <input type="hidden" name="index" value="{{ $hi }}">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No hero slides added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- 4. WHY CHOOSE HIGHLIGHTS, & DYNAMIC LABELS FORM -->
<form action="{{ route('website-builder.agency-admin.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="real_estate_data_present" value="1">

    <!-- Section Headings, Why Choose Bottom Highlights, Buttons & Header/Footer Labels -->
    <div class="card card-editor p-4 mb-4">
        <h5 class="fw-bold mb-3"><i class="fa-solid fa-sliders text-primary me-2"></i>Showcase Headings, Why Choose Section, Buttons &amp; Header/Footer Labels</h5>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Why Choose Eyebrow</label>
                <input type="text" name="why_eyebrow" class="form-control" value="{{ $agency->why_eyebrow ?? 'Why Elite' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Why Choose Heading</label>
                <input type="text" name="why_title" class="form-control" value="{{ $agency->why_title ?? 'Why Choose Elite?' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Why Choose Description</label>
                <input type="text" name="why_desc" class="form-control" value="{{ $agency->why_desc ?? 'Your trusted real estate partner for over 15 years.' }}">
            </div>

            @php
                $reAdminBullets = !empty($agency->why_bullets_data) && is_array($agency->why_bullets_data)
                    ? array_values($agency->why_bullets_data)
                    : [
                        ['icon' => 'fa-shield-halved', 'title' => 'Trusted & Secure'],
                        ['icon' => 'fa-handshake', 'title' => 'Transparent Process'],
                        ['icon' => 'fa-gem', 'title' => 'Premium Properties'],
                        ['icon' => 'fa-headset', 'title' => 'Dedicated Support'],
                    ];
            @endphp
            @for($wbi = 0; $wbi < 4; $wbi++)
                @php $wbItem = $reAdminBullets[$wbi] ?? ['icon' => 'fa-shield-halved', 'title' => '']; @endphp
                <div class="col-md-3">
                    <div class="p-2 border rounded-3 bg-light">
                        <div class="fw-bold small text-primary mb-1">Pillar #{{ $wbi + 1 }}</div>
                        <label class="form-label small fw-semibold mb-1">Icon Class</label>
                        <input type="text" name="why_bullets_data[{{ $wbi }}][icon]" class="form-control form-control-sm mb-2" value="{{ $wbItem['icon'] ?? 'fa-shield-halved' }}" placeholder="fa-shield-halved">
                        <label class="form-label small fw-semibold mb-1">Pillar Title</label>
                        <input type="text" name="why_bullets_data[{{ $wbi }}][title]" class="form-control form-control-sm" value="{{ $wbItem['title'] ?? ($wbItem['text'] ?? '') }}" placeholder="Pillar Title">
                    </div>
                </div>
            @endfor

            <div class="col-md-4">
                <label class="form-label fw-semibold small">Why Choose Highlight #1</label>
                <input type="text" name="real_estate_data[why_highlight_1]" class="form-control" value="{{ $re['why_highlight_1'] ?? '100% RERA & Title Verified' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Why Choose Highlight #2</label>
                <input type="text" name="real_estate_data[why_highlight_2]" class="form-control" value="{{ $re['why_highlight_2'] ?? 'Zero Hidden Brokerage Fees' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Why Choose Highlight #3</label>
                <input type="text" name="real_estate_data[why_highlight_3]" class="form-control" value="{{ $re['why_highlight_3'] ?? 'End-to-End Legal & Loan Support' }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold small">Hero Script Accent</label>
                <input type="text" name="real_estate_data[hero_script_text]" class="form-control" value="{{ $re['hero_script_text'] ?? 'Your Dream Our Priority' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Walkthrough Video Embed URL</label>
                <input type="text" name="real_estate_data[video_url]" class="form-control" value="{{ $re['video_url'] ?? 'https://www.youtube.com/embed/ysz5S6PUM-U' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Header CTA Button Text</label>
                <input type="text" name="real_estate_data[header_cta_text]" class="form-control" value="{{ $re['header_cta_text'] ?? 'Book a Visit' }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold small">Properties Section Heading</label>
                <input type="text" name="real_estate_data[properties_title]" class="form-control" value="{{ $re['properties_title'] ?? 'Featured Properties' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Properties Section Subtitle</label>
                <input type="text" name="real_estate_data[properties_subtitle]" class="form-control" value="{{ $re['properties_subtitle'] ?? 'Luxury homes, modern apartments and more...' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Properties Button Text</label>
                <input type="text" name="real_estate_data[properties_btn_text]" class="form-control" value="{{ $re['properties_btn_text'] ?? 'View All Properties' }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold small">Land Section Heading</label>
                <input type="text" name="real_estate_data[land_title]" class="form-control" value="{{ $re['land_title'] ?? 'Featured Land & Plots' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Land Section Subtitle</label>
                <input type="text" name="real_estate_data[land_subtitle]" class="form-control" value="{{ $re['land_subtitle'] ?? 'Prime land for your future projects...' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Land Button Text</label>
                <input type="text" name="real_estate_data[land_btn_text]" class="form-control" value="{{ $re['land_btn_text'] ?? 'View All Land' }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold small">Why Choose Button Text</label>
                <input type="text" name="real_estate_data[why_btn_text]" class="form-control" value="{{ $re['why_btn_text'] ?? 'Learn More' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Site Visit Tab / Card Title</label>
                <input type="text" name="real_estate_data[visit_card_title]" class="form-control" value="{{ $re['visit_card_title'] ?? 'Schedule a Site Visit' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Site Visit Card Subtitle</label>
                <input type="text" name="real_estate_data[visit_card_subtitle]" class="form-control" value="{{ $re['visit_card_subtitle'] ?? 'Book a visit or send an enquiry to explore your dream property.' }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold small">Site Visit Submit Button</label>
                <input type="text" name="real_estate_data[visit_btn_text]" class="form-control" value="{{ $re['visit_btn_text'] ?? 'Book Appointment' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Enquiry Tab Label</label>
                <input type="text" name="real_estate_data[enquiry_tab_label]" class="form-control" value="{{ $re['enquiry_tab_label'] ?? 'Send Enquiry' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Enquiry Submit Button</label>
                <input type="text" name="real_estate_data[enquiry_btn_text]" class="form-control" value="{{ $re['enquiry_btn_text'] ?? 'Submit Enquiry' }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold small">Footer Tagline</label>
                <input type="text" name="real_estate_data[footer_tagline]" class="form-control" value="{{ $re['footer_tagline'] ?? 'Build. Invest. Grow.' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Footer Quick Links Heading</label>
                <input type="text" name="real_estate_data[footer_quick_title]" class="form-control" value="{{ $re['footer_quick_title'] ?? 'Quick Links' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Footer Services Heading</label>
                <input type="text" name="real_estate_data[footer_services_title]" class="form-control" value="{{ $re['footer_services_title'] ?? 'Our Services' }}">
            </div>
        </div>

        <hr class="my-3">
        <h6 class="fw-bold mb-2 text-muted small text-uppercase">Header Navigation Labels</h6>
        <div class="row g-2">
            <div class="col-6 col-md-4"><label class="form-label small mb-1">Nav #1 (Home)</label><input type="text" name="real_estate_data[nav_home]" class="form-control form-control-sm" value="{{ $re['nav_home'] ?? 'Home' }}"></div>
            <div class="col-6 col-md-4"><label class="form-label small mb-1">Nav #2 (Properties)</label><input type="text" name="real_estate_data[nav_properties]" class="form-control form-control-sm" value="{{ $re['nav_properties'] ?? 'Properties' }}"></div>
            <div class="col-6 col-md-4"><label class="form-label small mb-1">Nav #3 (Land)</label><input type="text" name="real_estate_data[nav_land]" class="form-control form-control-sm" value="{{ $re['nav_land'] ?? 'Land' }}"></div>
            <div class="col-6 col-md-4"><label class="form-label small mb-1">Nav #4 (Services)</label><input type="text" name="real_estate_data[nav_services]" class="form-control form-control-sm" value="{{ $re['nav_services'] ?? 'Our Services' }}"></div>
            <div class="col-6 col-md-4"><label class="form-label small mb-1">Nav #5 (About)</label><input type="text" name="real_estate_data[nav_about]" class="form-control form-control-sm" value="{{ $re['nav_about'] ?? 'About Us' }}"></div>
            <div class="col-6 col-md-4"><label class="form-label small mb-1">Nav #6 (Contact)</label><input type="text" name="real_estate_data[nav_contact]" class="form-control form-control-sm" value="{{ $re['nav_contact'] ?? 'Contact' }}"></div>
        </div>
    </div>

    <div class="text-end mb-5">
        <button type="submit" class="btn btn-primary px-4 py-2 fw-bold">
            <i class="fa-solid fa-floppy-disk me-2"></i> Save Slider &amp; Theme Settings
        </button>
    </div>
</form>

<script>
let reHeroCount = {{ count($heroSlides) }};
function addReHeroSlide() {
    const idx = reHeroCount++;
    const html = `
    <div class="col-md-6 re-hero-box">
      <div class="border rounded-3 p-3 bg-light h-100 position-relative">
        <button type="button" class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2" onclick="this.closest('.re-hero-box').remove()"><i class="fa-solid fa-trash"></i></button>
        <h6 class="fw-bold text-dark mb-3">Hero Slide #${idx + 1}</h6>
        <div class="row g-2">
          <div class="col-6"><label class="form-label small fw-semibold mb-1">Eyebrow / Badge</label><input type="text" name="real_estate_data[hero_slides][${idx}][badge]" class="form-control form-control-sm" value="Dream • Invest • Grow"></div>
          <div class="col-6"><label class="form-label small fw-semibold mb-1">Script Accent</label><input type="text" name="real_estate_data[hero_slides][${idx}][script_text]" class="form-control form-control-sm" value="Your Dream Our Priority"></div>
          <div class="col-12"><label class="form-label small fw-semibold mb-1">Headline</label><textarea name="real_estate_data[hero_slides][${idx}][title]" rows="2" class="form-control form-control-sm" required>Luxury Living\nRedefined</textarea></div>
          <div class="col-12"><label class="form-label small fw-semibold mb-1">Subtitle</label><input type="text" name="real_estate_data[hero_slides][${idx}][subtitle]" class="form-control form-control-sm" value="Discover verified homes and investment land."></div>
          <div class="col-6"><label class="form-label small fw-semibold mb-1">Button Text</label><input type="text" name="real_estate_data[hero_slides][${idx}][btn_text]" class="form-control form-control-sm" value="Explore Properties"></div>
          <div class="col-6"><label class="form-label small fw-semibold mb-1">Button Link</label><input type="text" name="real_estate_data[hero_slides][${idx}][btn_url]" class="form-control form-control-sm" value="#properties"></div>
          <div class="col-12"><label class="form-label small fw-semibold mb-1">Slide Image Path / URL or Upload</label><input type="text" name="real_estate_data[hero_slides][${idx}][image]" class="form-control form-control-sm mb-1" value="assets/website_builder/Templates/Real_estate/herobanner_realestate.webp"><input type="file" name="real_estate_hero_images[${idx}]" class="form-control form-control-sm" accept="image/*"></div>
        </div>
      </div>
    </div>`;
    document.getElementById('reHeroSlidesWrap').insertAdjacentHTML('beforeend', html);
}
</script>
@endsection
