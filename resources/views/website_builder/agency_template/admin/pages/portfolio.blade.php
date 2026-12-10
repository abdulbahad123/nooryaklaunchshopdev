@extends('website_builder.agency_template.admin.layout')

@section('title', 'Edit Portfolio Page - DesignAGENCY Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="fw-extrabold mb-1"><i class="fa-solid fa-briefcase text-indigo me-2" style="color: #4F46E5;"></i>Edit Portfolio Page</h3>
    <p class="text-muted small mb-0">Update portfolio hero badge, projects grid items, category tags, and cover images.</p>
  </div>
  <div class="d-flex gap-2 align-items-center">
    <button type="submit" form="adminSettingsForm" class="btn btn-success btn-sm fw-bold shadow-sm"><i class="fa-solid fa-floppy-disk me-1"></i> Save Changes</button>
    <a href="{{ $liveUrl ?? $customerLiveUrl ?? route('website-builder.templates.digital_agency') }}" target="_blank" class="btn btn-outline-success btn-sm fw-bold">
    <i class="fa-solid fa-eye me-1"></i> Preview Portfolio Page
  </a>
  </div>
</div>



<form action="{{ route('website-builder.agency-admin.portfolio.update') }}" method="POST" enctype="multipart/form-data" id="adminSettingsForm">
  @csrf
  <input type="hidden" name="template_type" value="{{ $agency->template_type ?? session('demo_template', 'digital_agency') }}">

  <!-- PORTFOLIO HERO SECTION CARD -->
  <div class="card card-editor p-4 mb-4">
    <h5 class="fw-bold mb-3"><i class="fa-solid fa-heading me-2" style="color: #4F46E5;"></i>Portfolio Hero Section</h5>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label small fw-semibold text-muted">Hero Badge / Tag</label>
        <input type="text" class="form-control rounded-3" name="portfolio_badge" value="{{ old('portfolio_badge', $agency->portfolio_badge ?? 'Portfolio') }}" placeholder="e.g. Portfolio">
      </div>
      <div class="col-md-8">
        <label class="form-label small fw-semibold text-muted">Hero Main Title</label>
        <input type="text" class="form-control rounded-3" name="portfolio_title" value="{{ old('portfolio_title', $agency->portfolio_title ?? 'Our Latest Work & Projects') }}" placeholder="e.g. Our Latest Work & Projects">
      </div>
      <div class="col-12">
        <label class="form-label small fw-semibold text-muted">Hero Subtitle / Description</label>
        <textarea class="form-control rounded-3" name="portfolio_subtitle" rows="2" placeholder="e.g. Explore our recent digital agency projects">{{ old('portfolio_subtitle', $agency->portfolio_subtitle ?? '') }}</textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold text-muted">Hero Primary Button Text</label>
        <input type="text" class="form-control rounded-3" name="portfolio_primary_btn_text" value="{{ old('portfolio_primary_btn_text', $agency->portfolio_primary_btn_text ?? ($agency->primary_btn_text ?? 'Start Your Project')) }}" placeholder="e.g. Start Your Project">
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold text-muted">Hero Primary Button Link / URL</label>
        <input type="text" class="form-control rounded-3" name="portfolio_primary_btn_url" value="{{ old('portfolio_primary_btn_url', $agency->portfolio_primary_btn_url ?? ($agency->primary_btn_url ?? '#contact')) }}" placeholder="e.g. #contact or /contact">
      </div>
      <div class="col-12">
        <label class="form-label small fw-semibold text-muted">Portfolio Hero Banner / Background Image</label>
        <input type="file" class="form-control rounded-3" name="portfolio_hero_image_file" accept="image/*">
        <input type="hidden" name="portfolio_hero_image" value="{{ $agency->portfolio_hero_image ?? '' }}">
        @if(!empty($agency->portfolio_hero_image))
          <div class="mt-2 d-flex align-items-center gap-2 p-2 bg-white rounded border">
            <span class="small fw-semibold text-muted">Current Hero Image Preview:</span>
            <img src="{{ str_starts_with($agency->portfolio_hero_image, 'http') ? $agency->portfolio_hero_image : asset($agency->portfolio_hero_image) }}" style="height: 45px; max-width: 140px; object-fit: cover; border-radius: 6px;">
          </div>
        @endif
      </div>
    </div>
    <div class="mt-3">
      <button type="submit" class="btn btn-success fw-bold px-4">
        <i class="fa-solid fa-floppy-disk me-2"></i> Save Portfolio Hero
      </button>
    </div>
  </div>
</form>

  <!-- PORTFOLIO PROJECTS LIST TABLE CARD -->
  <div class="card card-editor p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
      <div>
        <h5 class="fw-bold mb-1"><i class="fa-solid fa-grid-2 text-success me-2"></i>Portfolio Projects List</h5>
        <p class="text-muted small mb-0">Click Edit on any project to open its dedicated editor page.</p>
      </div>
      <a href="{{ route('website-builder.agency-admin.section_item', ['type' => 'portfolio', 'index' => 'new']) }}" class="btn btn-sm btn-success fw-bold px-3 rounded-pill">
        <i class="fa-solid fa-plus me-1"></i> Add Portfolio Project
      </a>
    </div>

    @php
      $rawPort = $agency->portfolio_data ?? null;
      if (is_string($rawPort)) {
          $dec = json_decode($rawPort, true);
          $rawPort = is_string($dec) ? json_decode($dec, true) : $dec;
      }
      $portfolioData = (is_array($rawPort) && count($rawPort) > 0) ? array_values($rawPort) : [];
      if (empty($portfolioData)) {
        $currTmpl = $agency->template_type ?? session('demo_template', 'digital_agency');
        $dummyTmplAgency = \App\Models\WebsiteBuilder\WbAgencySetting::getDemoDefaults($currTmpl);
        $portfolioData = is_array($dummyTmplAgency->portfolio_data) ? array_values($dummyTmplAgency->portfolio_data) : [];
      }
    @endphp

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:55px;">#</th>
            <th style="width:76px;">Image</th>
            <th>Title</th>
            <th>Category</th>
            <th style="width:155px;" class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($portfolioData as $pi => $port)
            <tr>
              <td class="fw-bold text-muted">{{ $loop->iteration }}</td>
              <td>
                <img src="{{ str_starts_with($port['image'] ?? '', 'http') ? $port['image'] : asset($port['image'] ?? 'assets/website_builder/wb_card_agency.png') }}" onerror="this.src='{{ asset('assets/website_builder/wb_card_agency.png') }}';" style="height:40px;width:58px;object-fit:cover;border-radius:6px;border:1px solid #e2e8f0;">
              </td>
              <td>
                <div class="fw-bold text-dark">{{ $port['title'] ?? 'Untitled Project' }}</div>
                <div class="small text-muted">{{ \Illuminate\Support\Str::limit($port['desc'] ?? ($port['description'] ?? ''), 70) }}</div>
              </td>
              <td><span class="badge bg-success-subtle text-success border border-success">{{ $port['category'] ?? 'Project' }}</span></td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="{{ route('website-builder.agency-admin.section_item', ['type' => 'portfolio', 'index' => $pi]) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                    <i class="fa-solid fa-pen me-1"></i> Edit
                  </a>
                  <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDeleteSectionItem('portfolio', {{ $pi }}, 'project')" title="Delete">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No projects added yet. Click <strong>+ Add Portfolio Project</strong>.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
