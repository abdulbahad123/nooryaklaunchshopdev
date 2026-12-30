@extends('website_builder.agency_template.admin.layout')

@section('content')
@php
    $titles = [
        'hero_slide' => 'Hero Banner Slide',
        'service' => 'Salon & Spa Service',
        'package' => 'Exclusive Package',
        'gallery' => 'Gallery Photo',
    ];
    $label = $titles[$kind] ?? 'Item';
    $imgRaw = trim((string)($item['image'] ?? ''));
    $imgUrl = $imgRaw ? (str_starts_with($imgRaw, 'http') ? $imgRaw : asset($imgRaw)) : '';
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">{{ $index !== null ? 'Edit ' . $label : 'Add ' . $label }}</h4>
        <p class="text-muted small mb-0">Changes reflect immediately on your live GlowStudio website.</p>
    </div>
    <a href="{{ route('website-builder.agency-admin.salon_spa') }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Back to Salon &amp; Spa</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('website-builder.agency-admin.salon_spa.item.save') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="kind" value="{{ $kind }}">
            @if($index !== null)
                <input type="hidden" name="index" value="{{ $index }}">
            @endif

            <div class="row g-3">
                @if($kind === 'hero_slide')
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Top Tagline</label>
                        <input type="text" class="form-control" name="item[badge]" value="{{ $item['badge'] ?? 'Look Beautiful. Feel Relaxed. Say "I Do" in Style.' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Subtitle</label>
                        <input type="text" class="form-control" name="item[subtitle]" value="{{ $item['subtitle'] ?? 'Your Complete Beauty & Wellness Destination' }}">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold small">Main Headline (2nd line displays in Gold)</label>
                        <textarea class="form-control" rows="2" name="item[title]" required>{{ $item['title'] ?? "Salon, Spa &\nBridal Studio" }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Button Text</label>
                        <input type="text" class="form-control" name="item[btn_text]" value="{{ $item['btn_text'] ?? 'Book Appointment' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Button URL</label>
                        <input type="text" class="form-control" name="item[btn_url]" value="{{ $item['btn_url'] ?? '#book-appointment' }}">
                    </div>
                @elseif($kind === 'service')
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Service Title</label>
                        <input type="text" class="form-control" name="item[title]" value="{{ $item['title'] ?? '' }}" required placeholder="e.g. Hair Services">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Short Tagline</label>
                        <input type="text" class="form-control" name="item[subtitle]" value="{{ $item['subtitle'] ?? '' }}" placeholder="e.g. Cut, Color, Style">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Starting Price</label>
                        <input type="text" class="form-control" name="item[price]" value="{{ $item['price'] ?? '₹999' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Duration</label>
                        <input type="text" class="form-control" name="item[duration]" value="{{ $item['duration'] ?? '60 mins' }}">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold small">Service Description</label>
                        <textarea class="form-control" rows="3" name="item[description]">{{ $item['description'] ?? '' }}</textarea>
                    </div>
                @elseif($kind === 'package')
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Package Name</label>
                        <input type="text" class="form-control" name="item[title]" value="{{ $item['title'] ?? '' }}" required placeholder="e.g. Salon Glow Package">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Included Services</label>
                        <input type="text" class="form-control" name="item[subtitle]" value="{{ $item['subtitle'] ?? '' }}" placeholder="e.g. Haircut + Hair Spa + Blow Dry">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Offer Price</label>
                        <input type="text" class="form-control" name="item[price]" value="{{ $item['price'] ?? '₹2,499' }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Original Price (Strikethrough)</label>
                        <input type="text" class="form-control" name="item[old_price]" value="{{ $item['old_price'] ?? '₹3,500' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Badge</label>
                        <input type="text" class="form-control" name="item[badge]" value="{{ $item['badge'] ?? 'Popular' }}">
                    </div>
                @elseif($kind === 'gallery')
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Photo Title</label>
                        <input type="text" class="form-control" name="item[title]" value="{{ $item['title'] ?? '' }}" required placeholder="e.g. Bridal Hair Artistry">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Category</label>
                        <input type="text" class="form-control" name="item[category]" value="{{ $item['category'] ?? 'Bridal' }}" placeholder="e.g. Bridal / Skin Care / Spa">
                    </div>
                @endif

                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Upload Image (Laptop)</label>
                    <input type="file" class="form-control" name="image_file" accept="image/*">
                    <input type="hidden" name="item[image]" value="{{ $item['image'] ?? '' }}">
                    @if($imgUrl)
                        <div class="mt-2">
                            <img src="{{ $imgUrl }}" style="height:80px; border-radius:8px; object-fit:cover; border:1px solid #ddd;">
                        </div>
                    @endif
                </div>
                @if($kind === 'hero_slide')
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Upload Mobile Banner Image</label>
                    <input type="file" class="form-control" name="mobile_image_file" accept="image/*">
                    @if(!empty($item['mobile_image']))
                        <div class="mt-2">
                            <img src="{{ asset($item['mobile_image']) }}" style="height:80px; border-radius:8px; object-fit:cover; border:1px solid #ddd;">
                        </div>
                    @endif
                </div>
                @endif
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4 fw-semibold"><i class="fa-solid fa-check me-1"></i> Save {{ $label }}</button>
                <a href="{{ route('website-builder.agency-admin.salon_spa') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
