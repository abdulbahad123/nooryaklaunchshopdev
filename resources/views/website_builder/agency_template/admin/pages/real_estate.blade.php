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
        <p class="text-muted small mb-0">Manage Featured Properties, Featured Land &amp; Plots, and Site Visit form settings for your EliteNest Real Estate site.</p>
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

<form action="{{ route('website-builder.agency-admin.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="real_estate_data_present" value="1">

    <!-- Hero Banner Slider -->
    <div class="card card-editor p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-0"><i class="fa-solid fa-images text-warning me-2"></i>Hero Banner Slider (Image &amp; Content per Slide)</h5>
                <p class="text-muted small mb-0">Add multiple hero slides with custom banner image, headline, subtitle, script accent, and CTA button.</p>
            </div>
            <button type="button" class="btn btn-sm btn-warning fw-bold text-dark" onclick="addReHeroSlide()">
                <i class="fa-solid fa-plus me-1"></i> Add Hero Slide
            </button>
        </div>

        <div id="reHeroSlidesWrap" class="row g-3">
            @foreach($heroSlides as $hi => $slide)
                <div class="col-md-6 re-hero-box">
                    <div class="border rounded-3 p-3 bg-light h-100 position-relative">
                        <button type="button" class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2" onclick="this.closest('.re-hero-box').remove()" title="Remove">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                        <h6 class="fw-bold text-dark mb-3">Hero Slide #{{ $hi + 1 }}</h6>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold mb-1">Eyebrow / Badge</label>
                                <input type="text" name="real_estate_data[hero_slides][{{ $hi }}][badge]" class="form-control form-control-sm" value="{{ $slide['badge'] ?? '' }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold mb-1">Script Accent</label>
                                <input type="text" name="real_estate_data[hero_slides][{{ $hi }}][script_text]" class="form-control form-control-sm" value="{{ $slide['script_text'] ?? 'Your Dream Our Priority' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold mb-1">Headline (use line break for Gold line)</label>
                                <textarea name="real_estate_data[hero_slides][{{ $hi }}][title]" rows="2" class="form-control form-control-sm" required>{{ $slide['title'] ?? '' }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold mb-1">Subtitle</label>
                                <input type="text" name="real_estate_data[hero_slides][{{ $hi }}][subtitle]" class="form-control form-control-sm" value="{{ $slide['subtitle'] ?? '' }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold mb-1">Button Text</label>
                                <input type="text" name="real_estate_data[hero_slides][{{ $hi }}][btn_text]" class="form-control form-control-sm" value="{{ $slide['btn_text'] ?? 'Explore Properties' }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold mb-1">Button Link</label>
                                <input type="text" name="real_estate_data[hero_slides][{{ $hi }}][btn_url]" class="form-control form-control-sm" value="{{ $slide['btn_url'] ?? '#properties' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold mb-1">Slide Image Path / URL or Upload</label>
                                <input type="text" name="real_estate_data[hero_slides][{{ $hi }}][image]" class="form-control form-control-sm mb-1" value="{{ $slide['image'] ?? '' }}">
                                <input type="file" name="real_estate_hero_images[{{ $hi }}]" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Section Headings, Buttons & Header/Footer Labels -->
    <div class="card card-editor p-4 mb-4">
        <h5 class="fw-bold mb-3"><i class="fa-solid fa-sliders text-primary me-2"></i>Showcase Headings, Buttons, Header &amp; Footer Labels</h5>
        <div class="row g-3">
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
            <div class="col-6 col-md-4">
                <label class="form-label small mb-1">Nav #1 (Home)</label>
                <input type="text" name="real_estate_data[nav_home]" class="form-control form-control-sm" value="{{ $re['nav_home'] ?? 'Home' }}">
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label small mb-1">Nav #2 (Properties)</label>
                <input type="text" name="real_estate_data[nav_properties]" class="form-control form-control-sm" value="{{ $re['nav_properties'] ?? 'Properties' }}">
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label small mb-1">Nav #3 (Land)</label>
                <input type="text" name="real_estate_data[nav_land]" class="form-control form-control-sm" value="{{ $re['nav_land'] ?? 'Land' }}">
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label small mb-1">Nav #4 (Services)</label>
                <input type="text" name="real_estate_data[nav_services]" class="form-control form-control-sm" value="{{ $re['nav_services'] ?? 'Our Services' }}">
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label small mb-1">Nav #5 (About)</label>
                <input type="text" name="real_estate_data[nav_about]" class="form-control form-control-sm" value="{{ $re['nav_about'] ?? 'About Us' }}">
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label small mb-1">Nav #6 (Contact)</label>
                <input type="text" name="real_estate_data[nav_contact]" class="form-control form-control-sm" value="{{ $re['nav_contact'] ?? 'Contact' }}">
            </div>
        </div>
    </div>

    <!-- Featured Properties -->
    <div class="card card-editor p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="fa-solid fa-building text-primary me-2"></i>Featured Properties</h5>
            <button type="button" class="btn btn-sm btn-warning fw-bold text-dark" onclick="addReProperty()">
                <i class="fa-solid fa-plus me-1"></i> Add Property
            </button>
        </div>

        <div id="rePropertiesWrap" class="row g-3">
            @foreach($properties as $pi => $prop)
                <div class="col-md-6 re-prop-box">
                    <div class="border rounded-3 p-3 bg-light h-100 position-relative">
                        <button type="button" class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2" onclick="this.closest('.re-prop-box').remove()" title="Remove">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                        <h6 class="fw-bold text-dark mb-3">Property #<span class="re-p-idx">{{ $pi + 1 }}</span></h6>
                        <div class="row g-2">
                            <div class="col-8">
                                <label class="form-label small fw-semibold mb-1">Title</label>
                                <input type="text" name="real_estate_data[properties][{{ $pi }}][title]" class="form-control form-control-sm" value="{{ $prop['title'] ?? '' }}" required>
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold mb-1">Badge</label>
                                <input type="text" name="real_estate_data[properties][{{ $pi }}][badge]" class="form-control form-control-sm" value="{{ $prop['badge'] ?? 'For Sale' }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold mb-1">Location</label>
                                <input type="text" name="real_estate_data[properties][{{ $pi }}][location]" class="form-control form-control-sm" value="{{ $prop['location'] ?? '' }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold mb-1">Price</label>
                                <input type="text" name="real_estate_data[properties][{{ $pi }}][price]" class="form-control form-control-sm" value="{{ $prop['price'] ?? '' }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold mb-1">Beds</label>
                                <input type="text" name="real_estate_data[properties][{{ $pi }}][beds]" class="form-control form-control-sm" value="{{ $prop['beds'] ?? '4 Beds' }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold mb-1">Baths</label>
                                <input type="text" name="real_estate_data[properties][{{ $pi }}][baths]" class="form-control form-control-sm" value="{{ $prop['baths'] ?? '3 Baths' }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold mb-1">Area (Sqft)</label>
                                <input type="text" name="real_estate_data[properties][{{ $pi }}][sqft]" class="form-control form-control-sm" value="{{ $prop['sqft'] ?? '2,800 sqft' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold mb-1">Image Path / URL or Upload</label>
                                <input type="text" name="real_estate_data[properties][{{ $pi }}][image]" class="form-control form-control-sm mb-1" value="{{ $prop['image'] ?? '' }}">
                                <input type="file" name="real_estate_property_images[{{ $pi }}]" class="form-control form-control-sm" accept="image/*">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold mb-1">Possession</label>
                                <input type="text" name="real_estate_data[properties][{{ $pi }}][possession]" class="form-control form-control-sm" value="{{ $prop['possession'] ?? 'Ready to Move' }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold mb-1">Facing</label>
                                <input type="text" name="real_estate_data[properties][{{ $pi }}][facing]" class="form-control form-control-sm" value="{{ $prop['facing'] ?? 'East Facing' }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold mb-1">Parking</label>
                                <input type="text" name="real_estate_data[properties][{{ $pi }}][parking]" class="form-control form-control-sm" value="{{ $prop['parking'] ?? '2 Covered Parks' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold mb-1">Amenities (comma separated)</label>
                                <input type="text" name="real_estate_data[properties][{{ $pi }}][amenities]" class="form-control form-control-sm" value="{{ $prop['amenities'] ?? 'Swimming Pool, Smart Home, 24/7 Security' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold mb-1">Full Detail Description</label>
                                <textarea name="real_estate_data[properties][{{ $pi }}][description]" rows="2" class="form-control form-control-sm">{{ $prop['description'] ?? '' }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold mb-1">Detail Slider Gallery Images (Up to 20 Slides — Paths or Multi-Upload)</label>
                                <input type="text" name="real_estate_data[properties][{{ $pi }}][gallery]" class="form-control form-control-sm mb-1" value="{{ $prop['gallery'] ?? '' }}" placeholder="Comma-separated paths/URLs (max 20)">
                                <input type="file" name="real_estate_property_gallery_files[{{ $pi }}][]" class="form-control form-control-sm" accept="image/*" multiple>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Featured Land & Plots -->
    <div class="card card-editor p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="fa-solid fa-tree text-success me-2"></i>Featured Land &amp; Plots</h5>
            <button type="button" class="btn btn-sm btn-success fw-bold" onclick="addReLand()">
                <i class="fa-solid fa-plus me-1"></i> Add Land Plot
            </button>
        </div>

        <div id="reLandsWrap" class="row g-3">
            @foreach($lands as $li => $land)
                <div class="col-md-6 re-land-box">
                    <div class="border rounded-3 p-3 bg-light h-100 position-relative">
                        <button type="button" class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2" onclick="this.closest('.re-land-box').remove()" title="Remove">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                        <h6 class="fw-bold text-dark mb-3">Land Plot #<span class="re-l-idx">{{ $li + 1 }}</span></h6>
                        <div class="row g-2">
                            <div class="col-8">
                                <label class="form-label small fw-semibold mb-1">Title</label>
                                <input type="text" name="real_estate_data[lands][{{ $li }}][title]" class="form-control form-control-sm" value="{{ $land['title'] ?? '' }}" required>
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold mb-1">Badge</label>
                                <input type="text" name="real_estate_data[lands][{{ $li }}][badge]" class="form-control form-control-sm" value="{{ $land['badge'] ?? 'For Sale' }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold mb-1">Location</label>
                                <input type="text" name="real_estate_data[lands][{{ $li }}][location]" class="form-control form-control-sm" value="{{ $land['location'] ?? '' }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold mb-1">Price</label>
                                <input type="text" name="real_estate_data[lands][{{ $li }}][price]" class="form-control form-control-sm" value="{{ $land['price'] ?? '' }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold mb-1">Area</label>
                                <input type="text" name="real_estate_data[lands][{{ $li }}][area]" class="form-control form-control-sm" value="{{ $land['area'] ?? '2 Acres' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold mb-1">Image Path / URL or Upload</label>
                                <input type="text" name="real_estate_data[lands][{{ $li }}][image]" class="form-control form-control-sm mb-1" value="{{ $land['image'] ?? '' }}">
                                <input type="file" name="real_estate_land_images[{{ $li }}]" class="form-control form-control-sm" accept="image/*">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold mb-1">Zoning / Approval</label>
                                <input type="text" name="real_estate_data[lands][{{ $li }}][zoning]" class="form-control form-control-sm" value="{{ $land['zoning'] ?? 'Residential / NA Approved' }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold mb-1">Dimensions</label>
                                <input type="text" name="real_estate_data[lands][{{ $li }}][dimensions]" class="form-control form-control-sm" value="{{ $land['dimensions'] ?? '60 x 120 ft' }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold mb-1">Road Width</label>
                                <input type="text" name="real_estate_data[lands][{{ $li }}][road_width]" class="form-control form-control-sm" value="{{ $land['road_width'] ?? '40 ft Paved Road' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold mb-1">Plot Features / Amenities (comma separated)</label>
                                <input type="text" name="real_estate_data[lands][{{ $li }}][amenities]" class="form-control form-control-sm" value="{{ $land['amenities'] ?? 'Clear Title, RERA Approved, Electricity & Water' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold mb-1">Full Land Description</label>
                                <textarea name="real_estate_data[lands][{{ $li }}][description]" rows="2" class="form-control form-control-sm">{{ $land['description'] ?? '' }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold mb-1">Detail Slider Gallery Images (Up to 20 Slides — Paths or Multi-Upload)</label>
                                <input type="text" name="real_estate_data[lands][{{ $li }}][gallery]" class="form-control form-control-sm mb-1" value="{{ $land['gallery'] ?? '' }}" placeholder="Comma-separated paths/URLs (max 20)">
                                <input type="file" name="real_estate_land_gallery_files[{{ $li }}][]" class="form-control form-control-sm" accept="image/*" multiple>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="text-end mb-5">
        <button type="submit" class="btn btn-primary px-4 py-2 fw-bold">
            <i class="fa-solid fa-floppy-disk me-2"></i> Save Real Estate Listings
        </button>
    </div>
</form>

<script>
let reHeroCount = {{ count($heroSlides) }};
let rePropCount = {{ count($properties) }};
let reLandCount = {{ count($lands) }};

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

function addReProperty() {
    const idx = rePropCount++;
    const html = `
    <div class="col-md-6 re-prop-box">
      <div class="border rounded-3 p-3 bg-light h-100 position-relative">
        <button type="button" class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2" onclick="this.closest('.re-prop-box').remove()"><i class="fa-solid fa-trash"></i></button>
        <h6 class="fw-bold text-dark mb-3">Property #${idx + 1}</h6>
        <div class="row g-2">
          <div class="col-8"><label class="form-label small fw-semibold mb-1">Title</label><input type="text" name="real_estate_data[properties][${idx}][title]" class="form-control form-control-sm" value="New Luxury Residence" required></div>
          <div class="col-4"><label class="form-label small fw-semibold mb-1">Badge</label><input type="text" name="real_estate_data[properties][${idx}][badge]" class="form-control form-control-sm" value="For Sale"></div>
          <div class="col-6"><label class="form-label small fw-semibold mb-1">Location</label><input type="text" name="real_estate_data[properties][${idx}][location]" class="form-control form-control-sm" value="Beverly Hills, CA"></div>
          <div class="col-6"><label class="form-label small fw-semibold mb-1">Price</label><input type="text" name="real_estate_data[properties][${idx}][price]" class="form-control form-control-sm" value="$1,200,000"></div>
          <div class="col-4"><label class="form-label small fw-semibold mb-1">Beds</label><input type="text" name="real_estate_data[properties][${idx}][beds]" class="form-control form-control-sm" value="4 Beds"></div>
          <div class="col-4"><label class="form-label small fw-semibold mb-1">Baths</label><input type="text" name="real_estate_data[properties][${idx}][baths]" class="form-control form-control-sm" value="3 Baths"></div>
          <div class="col-4"><label class="form-label small fw-semibold mb-1">Area</label><input type="text" name="real_estate_data[properties][${idx}][sqft]" class="form-control form-control-sm" value="2,600 sqft"></div>
          <div class="col-12"><label class="form-label small fw-semibold mb-1">Image Path / URL or Upload</label><input type="text" name="real_estate_data[properties][${idx}][image]" class="form-control form-control-sm mb-1" value="assets/website_builder/Templates/Real_estate/property_villa.jpg"><input type="file" name="real_estate_property_images[${idx}]" class="form-control form-control-sm" accept="image/*"></div>
        </div>
      </div>
    </div>`;
    document.getElementById('rePropertiesWrap').insertAdjacentHTML('beforeend', html);
}

function addReLand() {
    const idx = reLandCount++;
    const html = `
    <div class="col-md-6 re-land-box">
      <div class="border rounded-3 p-3 bg-light h-100 position-relative">
        <button type="button" class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2" onclick="this.closest('.re-land-box').remove()"><i class="fa-solid fa-trash"></i></button>
        <h6 class="fw-bold text-dark mb-3">Land Plot #${idx + 1}</h6>
        <div class="row g-2">
          <div class="col-8"><label class="form-label small fw-semibold mb-1">Title</label><input type="text" name="real_estate_data[lands][${idx}][title]" class="form-control form-control-sm" value="Prime Investment Plot" required></div>
          <div class="col-4"><label class="form-label small fw-semibold mb-1">Badge</label><input type="text" name="real_estate_data[lands][${idx}][badge]" class="form-control form-control-sm" value="For Sale"></div>
          <div class="col-4"><label class="form-label small fw-semibold mb-1">Location</label><input type="text" name="real_estate_data[lands][${idx}][location]" class="form-control form-control-sm" value="Austin, TX"></div>
          <div class="col-4"><label class="form-label small fw-semibold mb-1">Price</label><input type="text" name="real_estate_data[lands][${idx}][price]" class="form-control form-control-sm" value="$550,000"></div>
          <div class="col-4"><label class="form-label small fw-semibold mb-1">Area</label><input type="text" name="real_estate_data[lands][${idx}][area]" class="form-control form-control-sm" value="3 Acres"></div>
          <div class="col-12"><label class="form-label small fw-semibold mb-1">Image Path / URL or Upload</label><input type="text" name="real_estate_data[lands][${idx}][image]" class="form-control form-control-sm mb-1" value="assets/website_builder/Templates/Real_estate/land_plot_1.jpg"><input type="file" name="real_estate_land_images[${idx}]" class="form-control form-control-sm" accept="image/*"></div>
        </div>
      </div>
    </div>`;
    document.getElementById('reLandsWrap').insertAdjacentHTML('beforeend', html);
}
</script>
@endsection
