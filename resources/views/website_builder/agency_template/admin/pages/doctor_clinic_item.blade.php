@extends('website_builder.agency_template.admin.layout')
@section('title', ($index !== null ? 'Edit ' : 'Add ') . ucfirst(str_replace('_', ' ', $kind)))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-extrabold mb-1">{{ $index !== null ? 'Edit' : 'Add' }} {{ ucwords(str_replace('_', ' ', $kind)) }}</h3>
        <p class="text-muted small mb-0">Update CarePlus Medical &amp; Healthcare item details below.</p>
    </div>
    <a href="{{ route('website-builder.agency-admin.doctor_clinic') }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Back to CarePlus Clinic</a>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <form action="{{ route('website-builder.agency-admin.doctor_clinic.item.save') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="kind" value="{{ $kind }}">
        @if($index !== null)
            <input type="hidden" name="index" value="{{ $index }}">
        @endif

        @if($kind === 'hero_slide')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Eyebrow Pill Text</label>
                    <input type="text" class="form-control" name="item[eyebrow]" value="{{ $item['eyebrow'] ?? 'Trusted Healthcare Partner' }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Hero Headline (use Enter for blue second line)</label>
                    <textarea class="form-control" rows="2" name="item[title]" required>{{ $item['title'] ?? "Your Health\nOur Priority" }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Subtitle</label>
                    <textarea class="form-control" rows="2" name="item[subtitle]">{{ $item['subtitle'] ?? '' }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Primary Button Text</label>
                    <input type="text" class="form-control" name="item[btn_text]" value="{{ $item['btn_text'] ?? 'Book Appointment' }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Secondary Button Text</label>
                    <input type="text" class="form-control" name="item[secondary_btn_text]" value="{{ $item['secondary_btn_text'] ?? 'Watch Video' }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Upload Hero Image (Laptop)</label>
                    <input type="file" class="form-control" name="image_file" accept="image/*">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Upload Mobile Hero Image</label>
                    <input type="file" class="form-control" name="mobile_image_file" accept="image/*">
                    @if(!empty($item['mobile_image']))
                        <img src="{{ asset($item['mobile_image']) }}" alt="Mobile Hero" class="mt-2 rounded" style="max-height:56px;">
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Or Hero Image URL / Path</label>
                    <input type="text" class="form-control" name="item[image]" value="{{ $item['image'] ?? 'assets/website_builder/Templates/Doctor_clinic/hero_banner.webp' }}">
                </div>
            </div>
        @else
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">FontAwesome Icon Class</label>
                    <input type="text" class="form-control" name="item[icon]" value="{{ $item['icon'] ?? 'fa-heart-pulse' }}" placeholder="fa-heart-pulse">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Highlight Title</label>
                    <input type="text" class="form-control" name="item[title]" value="{{ $item['title'] ?? '' }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Highlight Subtitle</label>
                    <input type="text" class="form-control" name="item[subtitle]" value="{{ $item['subtitle'] ?? '' }}">
                </div>
            </div>
        @endif

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary fw-bold px-4"><i class="fa-solid fa-save me-1"></i> Save Item</button>
            <a href="{{ route('website-builder.agency-admin.doctor_clinic') }}" class="btn btn-light">Cancel</a>
        </div>
    </form>
</div>
@endsection
