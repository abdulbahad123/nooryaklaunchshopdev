@extends('website_builder.agency_template.admin.layout')
@section('title', 'CarePlus Medical & Healthcare Manager')

@section('content')
@php
    $dcDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->doctor_clinic_data;
    $dcRaw = \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->doctor_clinic_data ?? []);
    $dc = array_merge($dcDefaults, $dcRaw);

    $heroSlides = !empty($dc['hero_slides']) ? array_values($dc['hero_slides']) : ($dcDefaults['hero_slides'] ?? []);
    $highlights = !empty($dc['about_highlights']) ? array_values($dc['about_highlights']) : ($dcDefaults['about_highlights'] ?? []);
    $doctors    = !empty($agency->team_members_data) && is_array($agency->team_members_data) ? array_values($agency->team_members_data) : \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->team_members_data;
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-extrabold mb-1"><i class="fa-solid fa-stethoscope text-primary me-2"></i>CarePlus Medical &amp; Healthcare Manager</h3>
        <p class="text-muted small mb-0">Manage Hero Slides, About CarePlus, About Highlights, Doctors/Testimonials/CTA headings, and Footer CTA dynamically.</p>
    </div>
    <a href="{{ $liveUrl ?? route('website-builder.templates.doctor_clinic') }}" target="_blank" class="btn btn-outline-dark btn-sm fw-bold">
        <i class="fa-solid fa-up-right-from-square me-1"></i> View Live Site
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<form action="{{ route('website-builder.agency-admin.update') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    @csrf
    <input type="hidden" name="doctor_clinic_data_present" value="1">
    <h5 class="fw-bold mb-3"><i class="fa-solid fa-sliders text-primary me-2"></i>Clinic Studio, About, Sections &amp; Appointment CTA Settings</h5>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Brand Tagline</label>
            <input type="text" class="form-control" name="doctor_clinic_data[logo_tagline]" value="{{ $dc['logo_tagline'] ?? 'Health for a Better Life' }}">
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Header CTA Button Text</label>
            <input type="text" class="form-control" name="doctor_clinic_data[header_cta_text]" value="{{ $dc['header_cta_text'] ?? 'Book Appointment' }}">
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-semibold">About Eyebrow</label>
            <input type="text" class="form-control" name="doctor_clinic_data[about_eyebrow]" value="{{ $dc['about_eyebrow'] ?? 'About CarePlus' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">About Title</label>
            <input type="text" class="form-control" name="doctor_clinic_data[about_title]" value="{{ $dc['about_title'] ?? 'Compassionate Care for a Healthier Tomorrow' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">About Button Text</label>
            <input type="text" class="form-control" name="doctor_clinic_data[about_btn_text]" value="{{ $dc['about_btn_text'] ?? 'Learn More' }}">
        </div>

        <div class="col-md-8">
            <label class="form-label small fw-semibold">About Description</label>
            <textarea class="form-control" rows="3" name="doctor_clinic_data[about_desc]">{{ $dc['about_desc'] ?? '' }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">About Image</label>
            <input type="file" class="form-control mb-1" name="doctor_clinic_about_image" accept="image/*">
            <input type="text" class="form-control form-control-sm" name="doctor_clinic_data[about_image]" value="{{ $dc['about_image'] ?? '' }}" placeholder="Image URL or path">
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-semibold">Doctors Section Badge</label>
            <input type="text" class="form-control" name="doctor_clinic_data[doctors_badge]" value="{{ $dc['doctors_badge'] ?? 'Our Doctors' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Doctors Section Title</label>
            <input type="text" class="form-control" name="doctor_clinic_data[doctors_title]" value="{{ $dc['doctors_title'] ?? 'Meet Our Medical Team' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Doctors Section Subtitle</label>
            <input type="text" class="form-control" name="doctor_clinic_data[doctors_subtitle]" value="{{ $dc['doctors_subtitle'] ?? 'Experienced. Certified. Caring.' }}">
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-semibold">Testimonials Badge</label>
            <input type="text" class="form-control" name="doctor_clinic_data[testimonials_badge]" value="{{ $dc['testimonials_badge'] ?? 'Testimonials' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Testimonials Title</label>
            <input type="text" class="form-control" name="doctor_clinic_data[testimonials_title]" value="{{ $dc['testimonials_title'] ?? 'What Our Patients Say' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Testimonials Subtitle</label>
            <input type="text" class="form-control" name="doctor_clinic_data[testimonials_subtitle]" value="{{ $dc['testimonials_subtitle'] ?? 'Real stories. Real care.' }}">
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-semibold">Banner CTA Title</label>
            <input type="text" class="form-control" name="doctor_clinic_data[cta_title]" value="{{ $dc['cta_title'] ?? 'Ready to Prioritize Your Health?' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Banner CTA Subtitle</label>
            <input type="text" class="form-control" name="doctor_clinic_data[cta_subtitle]" value="{{ $dc['cta_subtitle'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Banner CTA Button Text</label>
            <input type="text" class="form-control" name="doctor_clinic_data[cta_btn_text]" value="{{ $dc['cta_btn_text'] ?? 'Book Appointment' }}">
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-semibold">Footer Right Box Title</label>
            <input type="text" class="form-control" name="doctor_clinic_data[newsletter_title]" value="{{ $dc['newsletter_title'] ?? 'Book Your Consultation' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Footer Right Box Subtitle</label>
            <input type="text" class="form-control" name="doctor_clinic_data[newsletter_subtitle]" value="{{ $dc['newsletter_subtitle'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Footer Right Box Button Text</label>
            <input type="text" class="form-control" name="doctor_clinic_data[newsletter_btn_text]" value="{{ $dc['newsletter_btn_text'] ?? 'Book Appointment' }}">
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary fw-bold px-4"><i class="fa-solid fa-save me-1"></i> Save Clinic Settings</button>
    </div>
</form>

<!-- 1. HERO SLIDES LIST -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0"><i class="fa-solid fa-images text-primary me-2"></i>Hero Banner Slides ({{ count($heroSlides) }})</h5>
        <a href="{{ route('website-builder.agency-admin.doctor_clinic.item', ['kind' => 'hero_slide']) }}" class="btn btn-sm btn-primary fw-bold">+ Add Hero Slide</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small"><tr><th>#</th><th>Image</th><th>Title</th><th>Eyebrow</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach($heroSlides as $idx => $sl)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td><img src="{{ str_starts_with($sl['image'] ?? '', 'http') ? $sl['image'] : asset(ltrim($sl['image'] ?? '', '/')) }}" style="width:64px; height:40px; object-fit:cover; border-radius:6px;"></td>
                        <td class="fw-bold">{{ str_replace(["\r\n", "\n"], ' ', $sl['title'] ?? '') }}</td>
                        <td class="small text-muted">{{ $sl['eyebrow'] ?? '' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('website-builder.agency-admin.doctor_clinic.item', ['kind' => 'hero_slide', 'index' => $idx]) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i> Edit</a>
                            <form action="{{ route('website-builder.agency-admin.doctor_clinic.item.delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this hero slide?');">
                                @csrf @method('DELETE')
                                <input type="hidden" name="kind" value="hero_slide"><input type="hidden" name="index" value="{{ $idx }}">
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- 2. ABOUT HIGHLIGHTS LIST -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0"><i class="fa-solid fa-heart-pulse text-info me-2"></i>About Feature Highlights ({{ count($highlights) }})</h5>
        <a href="{{ route('website-builder.agency-admin.doctor_clinic.item', ['kind' => 'about_highlight']) }}" class="btn btn-sm btn-primary fw-bold">+ Add Highlight</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small"><tr><th>#</th><th>Icon</th><th>Title</th><th>Subtitle</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach($highlights as $idx => $hl)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td><i class="fa-solid {{ $hl['icon'] ?? 'fa-heart-pulse' }} text-primary"></i> <code class="small">{{ $hl['icon'] ?? '' }}</code></td>
                        <td class="fw-bold">{{ $hl['title'] ?? '' }}</td>
                        <td class="small text-muted">{{ $hl['subtitle'] ?? '' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('website-builder.agency-admin.doctor_clinic.item', ['kind' => 'about_highlight', 'index' => $idx]) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i> Edit</a>
                            <form action="{{ route('website-builder.agency-admin.doctor_clinic.item.delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this highlight?');">
                                @csrf @method('DELETE')
                                <input type="hidden" name="kind" value="about_highlight"><input type="hidden" name="index" value="{{ $idx }}">
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- 3. OUR DOCTORS / MEDICAL TEAM LIST -->
<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0"><i class="fa-solid fa-user-doctor text-primary me-2"></i>Our Doctors / Medical Team ({{ count($doctors) }})</h5>
        <a href="{{ route('website-builder.agency-admin.section_item', ['type' => 'team']) }}" class="btn btn-sm btn-primary fw-bold">+ Add Doctor</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small"><tr><th>#</th><th>Photo</th><th>Doctor Name</th><th>Specialty / Role</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach($doctors as $idx => $doc)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td><img src="{{ str_starts_with($doc['image'] ?? '', 'http') ? $doc['image'] : asset(ltrim($doc['image'] ?? '', '/')) }}" style="width:44px; height:44px; object-fit:cover; border-radius:50%;"></td>
                        <td class="fw-bold">{{ $doc['name'] ?? '' }}</td>
                        <td class="small text-muted">{{ $doc['role'] ?? '' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('website-builder.agency-admin.section_item', ['type' => 'team', 'index' => $idx]) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i> Edit</a>
                            <form action="{{ route('website-builder.agency-admin.section_item.delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this doctor?');">
                                @csrf @method('DELETE')
                                <input type="hidden" name="type" value="team"><input type="hidden" name="index" value="{{ $idx }}">
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
