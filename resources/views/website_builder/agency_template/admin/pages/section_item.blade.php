@extends('website_builder.agency_template.admin.layout')

@section('title', ($isNew ? 'Add ' : 'Edit ') . ($schema['label'] ?? 'Item'))

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h3 class="fw-bold mb-1">
      <i class="fa-solid fa-pen-to-square text-primary me-2"></i>
      {{ $isNew ? 'Add New ' . ($schema['label'] ?? 'Item') : 'Edit ' . ($schema['label'] ?? 'Item') . ' #' . ($index + 1) }}
    </h3>
    <p class="text-muted small mb-0">Manage details for this {{ strtolower($schema['label'] ?? 'item') }} and save to update your website.</p>
  </div>
  <a href="{{ route($schema['back_route']) }}" class="btn btn-outline-secondary btn-sm fw-bold">
    <i class="fa-solid fa-arrow-left me-1"></i> Back to {{ $schema['plural'] ?? 'List' }}
  </a>
</div>

@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show rounded-3 fw-bold mb-4" role="alert">
    <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<form action="{{ route('website-builder.agency-admin.section_item.save') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <input type="hidden" name="type" value="{{ $type }}">
  <input type="hidden" name="index" value="{{ $index }}">
  <input type="hidden" name="is_new" value="{{ $isNew ? '1' : '0' }}">

  <div class="card card-editor p-4 mb-4">
    <div class="row g-3">

      @if($type === 'services')
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Service Title <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="item[title]" value="{{ $item['title'] ?? '' }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">FontAwesome Icon Class</label>
          <input type="text" class="form-control" name="item[icon]" value="{{ $item['icon'] ?? 'fa-laptop-code' }}" placeholder="fa-laptop-code">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Description</label>
          <textarea class="form-control" name="item[desc]" rows="3">{{ $item['desc'] ?? ($item['description'] ?? '') }}</textarea>
        </div>

      @elseif($type === 'portfolio')
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Project Title <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="item[title]" value="{{ $item['title'] ?? '' }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Category Tag</label>
          <input type="text" class="form-control" name="item[category]" value="{{ $item['category'] ?? '' }}" placeholder="e.g. Web Design">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Button Text</label>
          <input type="text" class="form-control" name="item[btn_text]" value="{{ $item['btn_text'] ?? 'View Project' }}">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Project Link URL</label>
          <input type="text" class="form-control" name="item[link]" value="{{ $item['link'] ?? '#' }}">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Description</label>
          <textarea class="form-control" name="item[desc]" rows="3">{{ $item['desc'] ?? ($item['description'] ?? '') }}</textarea>
        </div>

      @elseif($type === 'counter')
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Number / Count <span class="text-danger">*</span></label>
          <input type="text" class="form-control fw-bold" name="item[number]" value="{{ $item['number'] ?? ($item['num'] ?? '100+') }}" required>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Label / Title <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="item[label]" value="{{ $item['label'] ?? '' }}" required>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">FontAwesome Icon Class</label>
          <input type="text" class="form-control" name="item[icon]" value="{{ $item['icon'] ?? 'fa-chart-line' }}">
        </div>

      @elseif($type === 'testimonials')
        <div class="col-md-5">
          <label class="form-label fw-semibold small">Client Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="item[name]" value="{{ $item['name'] ?? '' }}" required>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Role / Company</label>
          <input type="text" class="form-control" name="item[role]" value="{{ $item['role'] ?? '' }}">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Star Rating</label>
          @php $rt = (int) ($item['rating'] ?? 5); @endphp
          <select class="form-select" name="item[rating]">
            @for($r = 5; $r >= 1; $r--)
              <option value="{{ $r }}" {{ $rt === $r ? 'selected' : '' }}>{{ $r }} Stars</option>
            @endfor
          </select>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Video URL (Optional)</label>
          <input type="url" class="form-control" name="item[video_url]" value="{{ $item['video_url'] ?? '' }}" placeholder="https://youtube.com/...">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Testimonial Quote <span class="text-danger">*</span></label>
          <textarea class="form-control" name="item[quote]" rows="3" required>{{ $item['quote'] ?? ($item['comment'] ?? ($item['text'] ?? ($item['description'] ?? ''))) }}</textarea>
        </div>

      @elseif($type === 'blogs')
        <div class="col-md-8">
          <label class="form-label fw-semibold small">Blog Title <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="item[title]" value="{{ $item['title'] ?? '' }}" required>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Category</label>
          <input type="text" class="form-control" name="item[category]" value="{{ $item['category'] ?? 'Insights' }}">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Author</label>
          <input type="text" class="form-control" name="item[author]" value="{{ $item['author'] ?? 'Admin' }}">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Publish Date</label>
          <input type="text" class="form-control" name="item[date]" value="{{ $item['date'] ?? date('M d, Y') }}">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Short Excerpt / Content</label>
          <textarea class="form-control" name="item[excerpt]" rows="4">{{ $item['excerpt'] ?? ($item['content'] ?? ($item['desc'] ?? '')) }}</textarea>
        </div>

      @elseif($type === 'team')
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Member Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="item[name]" value="{{ $item['name'] ?? '' }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Role / Designation</label>
          <input type="text" class="form-control" name="item[role]" value="{{ $item['role'] ?? '' }}">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Short Bio</label>
          <textarea class="form-control" name="item[bio]" rows="3">{{ $item['bio'] ?? ($item['desc'] ?? '') }}</textarea>
        </div>

      @elseif($type === 'faqs')
        <div class="col-12">
          <label class="form-label fw-semibold small">Question <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="item[q]" value="{{ $item['q'] ?? ($item['question'] ?? '') }}" required>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Answer <span class="text-danger">*</span></label>
          <textarea class="form-control" name="item[a]" rows="4" required>{{ $item['a'] ?? ($item['answer'] ?? '') }}</textarea>
        </div>

      @elseif($type === 'events')
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Event Title <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="item[title]" value="{{ $item['title'] ?? '' }}" required>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Date</label>
          <input type="text" class="form-control" name="item[date]" value="{{ $item['date'] ?? '' }}" placeholder="e.g. Oct 24, 2026">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Category / Tag</label>
          <input type="text" class="form-control" name="item[category]" value="{{ $item['category'] ?? '' }}">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Location</label>
          <input type="text" class="form-control" name="item[location]" value="{{ $item['location'] ?? '' }}">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Ticket Price</label>
          <input type="text" class="form-control" name="item[price]" value="{{ $item['price'] ?? '' }}">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold small">Booking / Details URL</label>
          <input type="text" class="form-control" name="item[url]" value="{{ $item['url'] ?? ($item['link'] ?? '#contact') }}">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold small">Description</label>
          <textarea class="form-control" name="item[desc]" rows="3">{{ $item['desc'] ?? ($item['description'] ?? '') }}</textarea>
        </div>

      @elseif($type === 'vehicles')
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Vehicle Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="item[name]" value="{{ $item['name'] ?? '' }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Price Per KM (₹) <span class="text-danger">*</span></label>
          <input type="number" step="0.5" class="form-control fw-bold text-success" name="item[rate]" value="{{ $item['rate'] ?? ($item['price_per_km'] ?? 20) }}" required>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Seats Info</label>
          <input type="text" class="form-control" name="item[seats]" value="{{ $item['seats'] ?? '4 Seats' }}">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Bags Info</label>
          <input type="text" class="form-control" name="item[bags]" value="{{ $item['bags'] ?? '2 Bags' }}">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Base Fare (₹)</label>
          <input type="number" step="1" class="form-control" name="item[base_fare]" value="{{ $item['base_fare'] ?? ($item['base'] ?? 50) }}">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold small">Icon (FontAwesome)</label>
          <input type="text" class="form-control" name="item[icon]" value="{{ $item['icon'] ?? 'fa-car' }}">
        </div>
      @endif

      @if(!empty($schema['image_key']))
        @php
          $imgKey = $schema['image_key'];
          $imgVal = $item[$imgKey] ?? '';
        @endphp
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Upload Image</label>
          <input type="file" class="form-control" name="item_image_file" accept="image/*">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold small">Image Path / URL</label>
          <input type="text" class="form-control" name="item[{{ $imgKey }}]" value="{{ $imgVal }}">
          @if(!empty($imgVal))
            <div class="mt-2">
              <img src="{{ str_starts_with($imgVal, 'http') ? $imgVal : asset($imgVal) }}" style="height: 54px; width: 88px; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e1;">
            </div>
          @endif
        </div>
      @endif

    </div>
  </div>

  <div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary btn-lg fw-bold px-5">
      <i class="fa-solid fa-floppy-disk me-2"></i> Save {{ $schema['label'] ?? 'Item' }}
    </button>
    <a href="{{ route($schema['back_route']) }}" class="btn btn-outline-secondary btn-lg fw-bold px-4">Cancel</a>
  </div>
</form>

@endsection
