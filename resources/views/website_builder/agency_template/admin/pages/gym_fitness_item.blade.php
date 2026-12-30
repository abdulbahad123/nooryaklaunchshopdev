@extends('website_builder.agency_template.admin.layout')
@section('title', ($index !== null ? 'Edit ' : 'Add ') . ucfirst(str_replace('_', ' ', $kind)))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-extrabold mb-0">{{ $index !== null ? 'Edit' : 'Add' }} {{ ucfirst(str_replace('_', ' ', $kind)) }}</h3>
    <a href="{{ route('website-builder.agency-admin.gym_fitness') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Back to FitZone Manager</a>
</div>

<form action="{{ route('website-builder.agency-admin.gym_fitness.item.save') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4 p-4">
    @csrf
    <input type="hidden" name="kind" value="{{ $kind }}">
    @if($index !== null)<input type="hidden" name="index" value="{{ $index }}">@endif

    @if($kind === 'hero_slide')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Eyebrow Pill</label>
                <input type="text" class="form-control" name="item[eyebrow]" value="{{ $item['eyebrow'] ?? '' }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Right Accent Text (use Enter for 2 lines)</label>
                <textarea class="form-control" rows="2" name="item[accent_text]">{{ $item['accent_text'] ?? "Your Fitness\nOur Priority" }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Headline (2nd line turns Lime Green)</label>
                <textarea class="form-control" rows="2" name="item[title]" required>{{ $item['title'] ?? '' }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Subtitle</label>
                <textarea class="form-control" rows="2" name="item[subtitle]">{{ $item['subtitle'] ?? '' }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Primary Button Text</label>
                <input type="text" class="form-control" name="item[btn_text]" value="{{ $item['btn_text'] ?? 'Start Free Trial' }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Secondary Button Text</label>
                <input type="text" class="form-control" name="item[secondary_btn_text]" value="{{ $item['secondary_btn_text'] ?? 'Watch Video' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Upload Banner Image (Laptop)</label>
                <input type="file" class="form-control" name="image_file" accept="image/*">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Upload Mobile Banner Image</label>
                <input type="file" class="form-control" name="mobile_image_file" accept="image/*">
                @if(!empty($item['mobile_image']))
                    <img src="{{ asset($item['mobile_image']) }}" alt="Mobile Hero" class="mt-2 rounded" style="max-height:56px;">
                @endif
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Or Image Path / URL</label>
                <input type="text" class="form-control" name="item[image]" value="{{ $item['image'] ?? '' }}">
            </div>
        </div>
    @elseif($kind === 'class')
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Class Title *</label>
                <input type="text" class="form-control" name="item[title]" value="{{ $item['title'] ?? '' }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Category</label>
                <input type="text" class="form-control" name="item[category]" value="{{ $item['category'] ?? '' }}" placeholder="Strength / Cardio / Yoga">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Schedule</label>
                <input type="text" class="form-control" name="item[schedule]" value="{{ $item['schedule'] ?? '' }}" placeholder="Mon / Wed / Fri • 7:00 AM">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Upload Class Image</label>
                <input type="file" class="form-control" name="image_file" accept="image/*">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Or Image Path / URL</label>
                <input type="text" class="form-control" name="item[image]" value="{{ $item['image'] ?? '' }}">
            </div>
        </div>
    @elseif($kind === 'plan')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Plan Name *</label>
                <input type="text" class="form-control" name="item[name]" value="{{ $item['name'] ?? '' }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Short Tagline</label>
                <input type="text" class="form-control" name="item[tagline]" value="{{ $item['tagline'] ?? '' }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Monthly Price *</label>
                <input type="text" class="form-control" name="item[monthly_price]" value="{{ $item['monthly_price'] ?? '₹1,499' }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Yearly Price (per mo) *</label>
                <input type="text" class="form-control" name="item[yearly_price]" value="{{ $item['yearly_price'] ?? '₹1,199' }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Popular Badge Text</label>
                <input type="text" class="form-control" name="item[popular_badge]" value="{{ $item['popular_badge'] ?? 'Most Popular' }}">
            </div>
            <div class="col-md-3 d-flex align-items-end pb-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="item[is_popular]" value="1" id="gfPopChk" {{ !empty($item['is_popular']) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold small" for="gfPopChk">Highlight as Most Popular</label>
                </div>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold small">Features (one per line)</label>
                <textarea class="form-control" rows="4" name="item[features]">{{ $item['features'] ?? "Access to Gym\nGroup Classes\nBasic Support" }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Button Text</label>
                <input type="text" class="form-control" name="item[btn_text]" value="{{ $item['btn_text'] ?? 'Get Started' }}">
            </div>
        </div>
    @endif

    <div class="mt-4">
        <button type="submit" class="btn btn-primary fw-bold px-4"><i class="fa-solid fa-save me-1"></i> Save</button>
    </div>
</form>
@endsection
