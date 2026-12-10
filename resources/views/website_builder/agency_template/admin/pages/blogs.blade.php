@extends('website_builder.agency_template.admin.layout')

@section('title', 'Edit Articles & Blogs - Website Admin')

@section('content')
@php
  $templateType = strtolower(trim($agency->template_type ?? session('demo_template', 'digital_agency')));
  $rawBlogs = $agency->blogs_data ?? null;
  if (is_string($rawBlogs)) {
      $dec = json_decode($rawBlogs, true);
      $rawBlogs = is_string($dec) ? json_decode($dec, true) : $dec;
  }
  $useDefaultDummy = false;
  if (empty($rawBlogs) || !is_array($rawBlogs) || count($rawBlogs) === 0) {
      $useDefaultDummy = true;
  } elseif (\App\Models\WebsiteBuilder\WbAgencySetting::isDefaultBlogPlaceholderForOtherTheme($templateType, $rawBlogs)) {
      $useDefaultDummy = true;
  }

  if ($useDefaultDummy) {
      if (in_array($templateType, ['texigo', 'taxigo', 'taxi'])) {
          $dummy = \App\Models\WebsiteBuilder\WbAgencySetting::createTexigoDefaultInstance($agency->customer_id ?? null);
      } elseif (in_array($templateType, ['construction', 'buildcraft', 'build'])) {
          $dummy = \App\Models\WebsiteBuilder\WbAgencySetting::createConstructionDefaultInstance($agency->customer_id ?? null);
      } elseif (in_array($templateType, ['interior', 'interiorcraft'])) {
          $dummy = \App\Models\WebsiteBuilder\WbAgencySetting::createInteriorDefaultInstance($agency->customer_id ?? null);
      } elseif (in_array($templateType, ['evently', 'event'])) {
          $dummy = \App\Models\WebsiteBuilder\WbAgencySetting::createEventlyDefaultInstance($agency->customer_id ?? null);
      } else {
          $dummy = \App\Models\WebsiteBuilder\WbAgencySetting::createDefaultInstance($agency->customer_id ?? null);
      }
      $blogsData = (is_array($dummy->blogs_data) ? $dummy->blogs_data : []);
  } else {
      $blogsData = $rawBlogs;
  }

  $defaultCat = match($templateType) {
      'texigo', 'taxigo', 'taxi' => 'Taxi & Travel',
      'construction', 'buildcraft', 'build' => 'Construction & Build',
      'interior', 'interiorcraft' => 'Interior Tips',
      'evently', 'event' => 'Event Planning',
      default => 'Design & Tech'
  };
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="fw-extrabold mb-1"><i class="fa-solid fa-newspaper text-indigo me-2" style="color: #4F46E5;"></i>Articles &amp; Blogs</h3>
    <p class="text-muted small mb-0">Click Edit on any article to open its dedicated editor page, or add a new blog post.</p>
  </div>
  <div class="d-flex gap-2 align-items-center">
    <a href="{{ $liveUrl ?? (isset($customer) && !empty($customer->subdomain) ? route('website-builder.subdomain.blogs', ['subdomain' => $customer->subdomain]) : route('website-builder.templates.digital_agency.blogs')) }}" target="_blank" class="btn btn-outline-success btn-sm fw-bold">
      <i class="fa-solid fa-eye me-1"></i> Preview Articles Page
    </a>
  </div>
</div>

<div class="card card-editor p-4 mb-4">
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
      <h5 class="fw-bold mb-1"><i class="fa-solid fa-newspaper text-success me-2"></i>Articles &amp; Blog Posts List</h5>
      <p class="text-muted small mb-0">Manage your blog articles cleanly in list view.</p>
    </div>
    <a href="{{ route('website-builder.agency-admin.section_item', ['type' => 'blogs', 'index' => 'new']) }}" class="btn btn-sm btn-success fw-bold px-3 rounded-pill">
      <i class="fa-solid fa-plus me-1"></i> Add Article / Blog Post
    </a>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th style="width:55px;">#</th>
          <th style="width:76px;">Cover</th>
          <th>Title</th>
          <th>Category</th>
          <th>Date</th>
          <th style="width:155px;" class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse(array_values($blogsData) as $bi => $blog)
          <tr>
            <td class="fw-bold text-muted">{{ $loop->iteration }}</td>
            <td>
              <img src="{{ str_starts_with($blog['image'] ?? '', 'http') ? $blog['image'] : asset($blog['image'] ?? 'assets/website_builder/wb_card_agency.png') }}" onerror="this.src='{{ asset('assets/website_builder/wb_card_agency.png') }}';" style="height:40px;width:58px;object-fit:cover;border-radius:6px;border:1px solid #e2e8f0;">
            </td>
            <td>
              <div class="fw-bold text-dark">{{ $blog['title'] ?? 'Untitled Article' }}</div>
              <div class="small text-muted">{{ \Illuminate\Support\Str::limit($blog['excerpt'] ?? '', 65) }}</div>
            </td>
            <td><span class="badge bg-primary-subtle text-primary border">{{ $blog['category'] ?? $defaultCat }}</span></td>
            <td class="small text-muted">{{ $blog['date'] ?? '' }}</td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="{{ route('website-builder.agency-admin.section_item', ['type' => 'blogs', 'index' => $bi]) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                  <i class="fa-solid fa-pen me-1"></i> Edit
                </a>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDeleteSectionItem('blogs', {{ $bi }}, 'blog post')" title="Delete">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted py-4">No articles added yet. Click <strong>+ Add Article / Blog Post</strong>.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
