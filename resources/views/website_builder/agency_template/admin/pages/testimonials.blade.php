@extends('website_builder.agency_template.admin.layout')

@section('title', 'Manage Testimonials - DesignAGENCY Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="fw-extrabold mb-1"><i class="fa-solid fa-comments text-indigo me-2" style="color: #4F46E5;"></i>Testimonials Management</h3>
    <p class="text-muted small mb-0">Manage customer reviews, testimonials badge, section title, ratings, and client avatars for all themes.</p>
  </div>
  <div class="d-flex gap-2 align-items-center">
    <button type="submit" form="adminSettingsForm" class="btn btn-success btn-sm fw-bold shadow-sm"><i class="fa-solid fa-floppy-disk me-1"></i> Save Changes</button>
    <a href="{{ $liveUrl ?? '#' }}" target="_blank" class="btn btn-outline-success btn-sm fw-bold">
    <i class="fa-solid fa-eye me-1"></i> Preview Live Site
  </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show rounded-3 fw-bold mb-4" role="alert">
    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<form action="{{ route('website-builder.agency-admin.update') }}" method="POST" enctype="multipart/form-data" id="adminSettingsForm">
  @csrf
  <input type="hidden" name="template_type" value="{{ $agency->template_type ?? session('demo_template', 'digital_agency') }}">

  <!-- TESTIMONIALS SECTION HEADINGS -->
  <div class="card card-editor p-4 mb-4">
    <h5 class="fw-bold mb-3"><i class="fa-solid fa-heading text-primary me-2"></i>Testimonials Section Headings</h5>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label fw-semibold small">Section Badge</label>
        <input type="text" class="form-control" name="testimonials_badge" value="{{ old('testimonials_badge', $agency->testimonials_badge ?? 'TESTIMONIALS') }}" placeholder="TESTIMONIALS">
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold small">Section Main Title</label>
        <input type="text" class="form-control" name="testimonials_title" value="{{ old('testimonials_title', $agency->testimonials_title ?? 'What Our Clients Say') }}" placeholder="What Our Clients Say">
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold small">Section Subtitle / Description</label>
        <input type="text" class="form-control" name="testimonials_subtitle" value="{{ old('testimonials_subtitle', $agency->testimonials_subtitle ?? 'Read feedback and reviews from happy clients across all industries.') }}" placeholder="Read feedback...">
      </div>
    </div>
    <div class="mt-3">
      <button type="submit" class="btn btn-success fw-bold px-4">
        <i class="fa-solid fa-floppy-disk me-2"></i> Save Headings
      </button>
    </div>
  </div>
</form>

  <!-- TESTIMONIALS LIST TABLE -->
  <div class="card card-editor p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
      <div>
        <h5 class="fw-bold mb-1"><i class="fa-solid fa-star text-warning me-2"></i>Client Reviews & Testimonials</h5>
        <p class="text-muted small mb-0">Click Edit on any review to open its dedicated editor page.</p>
      </div>
      <a href="{{ route('website-builder.agency-admin.section_item', ['type' => 'testimonials', 'index' => 'new']) }}" class="btn btn-sm btn-success fw-bold px-3 rounded-pill">
        <i class="fa-solid fa-plus me-1"></i> Add Testimonial
      </a>
    </div>

    @php
      $rawTesti = $agency->testimonials_data ?? null;
      if (is_string($rawTesti)) {
          $dec = json_decode($rawTesti, true);
          $rawTesti = is_string($dec) ? json_decode($dec, true) : $dec;
      }
      $testimonials = (is_array($rawTesti) && count($rawTesti) > 0)
        ? array_values($rawTesti)
        : [
            ['name' => 'John Smith',    'role' => 'CEO, Fineva',       'rating' => 5, 'quote' => 'Transformed our website and brand identity. Professional, creative, and results-driven!'],
            ['name' => 'Sarah Johnson', 'role' => 'Marketing Director', 'rating' => 5, 'quote' => 'Amazing experience from start to finish. Delivered beyond our expectations.'],
            ['name' => 'David Brown',   'role' => 'Founder, Shopious', 'rating' => 5, 'quote' => 'Modern, clean, and user-friendly designs. Our customers love the new experience!'],
          ];
    @endphp

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:55px;">#</th>
            <th>Client</th>
            <th>Rating</th>
            <th>Quote</th>
            <th style="width:155px;" class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($testimonials as $ti => $t)
            <tr>
              <td class="fw-bold text-muted">{{ $loop->iteration }}</td>
              <td>
                <div class="fw-bold text-dark">{{ $t['name'] ?? 'Client' }}</div>
                <div class="small text-muted">{{ $t['role'] ?? '' }}</div>
              </td>
              <td><span class="badge bg-warning-subtle text-dark border border-warning">{{ $t['rating'] ?? 5 }} ★</span></td>
              <td class="small text-muted">{{ \Illuminate\Support\Str::limit($t['quote'] ?? ($t['comment'] ?? ''), 70) }}</td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="{{ route('website-builder.agency-admin.section_item', ['type' => 'testimonials', 'index' => $ti]) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                    <i class="fa-solid fa-pen me-1"></i> Edit
                  </a>
                  <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDeleteSectionItem('testimonials', {{ $ti }}, 'testimonial')" title="Delete">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No testimonials added yet. Click <strong>+ Add Testimonial</strong>.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
