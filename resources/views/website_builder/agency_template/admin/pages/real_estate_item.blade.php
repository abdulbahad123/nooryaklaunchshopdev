@extends('website_builder.agency_template.admin.layout')

@section('content')
@php
    $isLand = ($kind === 'land');
    $isEdit = ($index !== null);
    $galleryRaw = trim((string)($item['gallery'] ?? ''));
    $galleryItems = $galleryRaw !== '' ? array_values(array_filter(array_map('trim', explode(',', $galleryRaw)))) : [];
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1">
            <i class="fa-solid {{ $isLand ? 'fa-tree text-success' : 'fa-building text-warning' }} me-2"></i>
            {{ $isEdit ? 'Edit' : 'Add New' }} {{ $isLand ? 'Land & Plot' : 'Property' }}
        </h3>
        <p class="text-muted small mb-0">Manage full listing details, specifications, main thumbnail, and up to 20 detail-page slider images.</p>
    </div>
    <a href="{{ route('website-builder.agency-admin.real_estate') }}" class="btn btn-outline-secondary btn-sm fw-bold">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Properties &amp; Land List
    </a>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<form action="{{ route('website-builder.agency-admin.real_estate.item.save') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="kind" value="{{ $kind }}">
    @if($isEdit)
        <input type="hidden" name="index" value="{{ $index }}">
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-editor p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-circle-info text-primary me-2"></i>Basic Information</h5>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Title *</label>
                        <input type="text" name="item[title]" class="form-control" value="{{ $item['title'] ?? '' }}" placeholder="{{ $isLand ? 'e.g., Residential Land Plot' : 'e.g., Luxury Villa with Pool' }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Status Badge</label>
                        <input type="text" name="item[badge]" class="form-control" value="{{ $item['badge'] ?? 'For Sale' }}" placeholder="For Sale / For Rent">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Price (₹) *</label>
                        <input type="text" name="item[price]" class="form-control" value="{{ $item['price'] ?? '₹50,00,000' }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Location *</label>
                        <input type="text" name="item[location]" class="form-control" value="{{ $item['location'] ?? '' }}" placeholder="e.g., Beverly Hills, CA" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Category</label>
                        <input type="text" name="item[category]" class="form-control" value="{{ $item['category'] ?? ($isLand ? 'Residential Land' : 'Villa') }}">
                    </div>

                    @if($isLand)
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Plot Area</label>
                            <input type="text" name="item[area]" class="form-control" value="{{ $item['area'] ?? '2 Acres' }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Zoning / Approval</label>
                            <input type="text" name="item[zoning]" class="form-control" value="{{ $item['zoning'] ?? 'Residential / NA Approved' }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Dimensions</label>
                            <input type="text" name="item[dimensions]" class="form-control" value="{{ $item['dimensions'] ?? '60 x 120 ft' }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Road Width</label>
                            <input type="text" name="item[road_width]" class="form-control" value="{{ $item['road_width'] ?? '40 ft Paved Road' }}">
                        </div>
                    @else
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Beds</label>
                            <input type="text" name="item[beds]" class="form-control" value="{{ $item['beds'] ?? '4 Beds' }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Baths</label>
                            <input type="text" name="item[baths]" class="form-control" value="{{ $item['baths'] ?? '3 Baths' }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Built-up Area</label>
                            <input type="text" name="item[sqft]" class="form-control" value="{{ $item['sqft'] ?? '2,800 sqft' }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Possession</label>
                            <input type="text" name="item[possession]" class="form-control" value="{{ $item['possession'] ?? 'Ready to Move' }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Facing</label>
                            <input type="text" name="item[facing]" class="form-control" value="{{ $item['facing'] ?? 'East Facing' }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Parking</label>
                            <input type="text" name="item[parking]" class="form-control" value="{{ $item['parking'] ?? '2 Parks' }}">
                        </div>
                    @endif

                    <div class="col-12">
                        <label class="form-label small fw-semibold">{{ $isLand ? 'Plot Features & Approvals' : 'Amenities' }} (comma separated)</label>
                        <input type="text" name="item[amenities]" class="form-control" value="{{ $item['amenities'] ?? ($isLand ? 'Clear Title, RERA Approved, 60ft Road Access' : 'Swimming Pool, Smart Home, 24/7 Security') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Full Overview Description (Shown on Detail Page)</label>
                        <textarea name="item[description]" rows="4" class="form-control" placeholder="Describe the property/land features, neighborhood, and highlights...">{{ $item['description'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Detail Page Gallery Slider (Max 20 Images) -->
            <div class="card card-editor p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold mb-0"><i class="fa-solid fa-images text-warning me-2"></i>Detail Page Slider Images (Limit: 20 Slides)</h5>
                        <p class="text-muted small mb-0">Upload multiple photos for the interactive slider on the detail page, or remove unwanted slides below.</p>
                    </div>
                    <span class="badge bg-dark text-warning" id="reGalleryCountBadge">{{ count($galleryItems) }} / 20 Slides</span>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Upload New Slider Images (Multi-Select, up to 20 total)</label>
                    <input type="file" name="gallery_files[]" id="reGalleryFilesInput" class="form-control" accept="image/*" multiple>
                </div>

                <div id="reGalleryThumbsWrap" class="row g-2">
                    @foreach($galleryItems as $gPath)
                        @php $gSrc = str_starts_with($gPath, 'http') ? $gPath : asset($gPath); @endphp
                        <div class="col-6 col-md-3 re-gal-thumb-item">
                            <div class="border rounded-3 p-1 bg-light position-relative">
                                <img src="{{ $gSrc }}" alt="Slide" style="width:100%;height:88px;object-fit:cover;border-radius:6px;">
                                <input type="hidden" name="gallery_items[]" value="{{ $gPath }}">
                                <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 py-0 px-1" onclick="this.closest('.re-gal-thumb-item').remove(); updateGalCount();" title="Remove Slide">&times;</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-editor p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-image text-success me-2"></i>Main Card Thumbnail</h5>
                @if(!empty($item['image']))
                    @php $mSrc = str_starts_with($item['image'], 'http') ? $item['image'] : asset($item['image']); @endphp
                    <img src="{{ $mSrc }}" alt="Main Preview" class="img-fluid rounded-3 mb-3 border" style="max-height:200px;width:100%;object-fit:cover;">
                @endif
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Upload Main Image</label>
                    <input type="file" name="main_image_file" class="form-control" accept="image/*">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Or Image Path / URL</label>
                    <input type="text" name="item[image]" class="form-control form-control-sm" value="{{ $item['image'] ?? ($isLand ? 'assets/website_builder/Templates/Real_estate/land_plot_1.jpg' : 'assets/website_builder/Templates/Real_estate/property_villa.jpg') }}">
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                    <i class="fa-solid fa-floppy-disk me-2"></i> Save {{ $isLand ? 'Land Plot' : 'Property' }}
                </button>
            </div>
        </div>
    </div>
</form>

<script>
function updateGalCount() {
    const existing = document.querySelectorAll('.re-gal-thumb-item').length;
    const badge = document.getElementById('reGalleryCountBadge');
    if (badge) badge.textContent = existing + ' / 20 Slides';
}
document.getElementById('reGalleryFilesInput')?.addEventListener('change', function() {
    const existing = document.querySelectorAll('.re-gal-thumb-item').length;
    const allowed = Math.max(0, 20 - existing);
    if (this.files.length > allowed) {
        alert('Maximum 20 slider images allowed per listing. Only the first ' + allowed + ' new image(s) will be added.');
    }
});
</script>
@endsection
