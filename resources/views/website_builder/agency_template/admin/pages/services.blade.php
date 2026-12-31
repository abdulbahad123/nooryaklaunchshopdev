@extends('website_builder.agency_template.admin.layout')

@section('title', 'Edit Services Page - User Dashboard Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="fw-extrabold mb-1"><i class="fa-solid fa-layer-group text-primary me-2"></i>Edit Services Page</h3>
    <p class="text-muted small mb-0">Update services hero banner, title, subtitle, and perform CRUD operations on services grid cards.</p>
  </div>
  <div class="d-flex gap-2 align-items-center">
    <button type="submit" form="adminSettingsForm" class="btn btn-success btn-sm fw-bold shadow-sm"><i class="fa-solid fa-floppy-disk me-1"></i> Save Changes</button>
    <a href="{{ $liveUrl ?? route('website-builder.templates.digital_agency') }}" target="_blank" class="btn btn-outline-success btn-sm fw-bold">
    <i class="fa-solid fa-eye me-1"></i> Preview Live Services Page
  </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show rounded-3 fw-bold mb-4" role="alert">
    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

@php
  $activeTheme = $agency->template_type ?? session('demo_template', 'digital_agency');
  $themeDefs = \App\Models\WebsiteBuilder\WbAgencySetting::editableSectionDefaults($activeTheme);
@endphp

<form action="{{ route('website-builder.agency-admin.services.update') }}" method="POST" enctype="multipart/form-data" id="adminSettingsForm">
  @csrf
  <input type="hidden" name="template_type" value="{{ $agency->template_type ?? session('demo_template', 'digital_agency') }}">

  <!-- SERVICES HERO BANNER SECTION CARD -->
  <div class="card card-editor p-4 mb-4">
    <h5 class="fw-bold mb-3"><i class="fa-solid fa-heading me-2 text-primary"></i>Services Hero Banner Section</h5>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label small fw-semibold text-muted">Hero Badge / Tag</label>
        <input type="text" class="form-control rounded-3" name="services_badge" value="{{ $agency->services_badge ?? ($themeDefs['services_badge'] ?? 'OUR SERVICES') }}" placeholder="e.g. OUR SERVICES">
      </div>
      <div class="col-md-8">
        <label class="form-label small fw-semibold text-muted">Hero Main Title</label>
        <input type="text" class="form-control rounded-3" name="services_title" value="{{ $agency->services_title ?? ($themeDefs['services_title'] ?? 'Our Services') }}" placeholder="e.g. High-Impact Digital Services">
      </div>
      <div class="col-12">
        <label class="form-label small fw-semibold text-muted">Hero Subtitle / Description</label>
        <textarea class="form-control rounded-3" name="services_subtitle" rows="2" placeholder="e.g. We craft bespoke digital experiences, strategic marketing, and high-performance applications.">{{ $agency->services_subtitle ?? ($themeDefs['services_subtitle'] ?? '') }}</textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold text-muted">Upload Services Hero Banner Image</label>
        <input type="file" class="form-control rounded-3" name="services_hero_image_file" accept="image/*">
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold text-muted">Or Services Hero Image Path / URL</label>
        <input type="text" class="form-control rounded-3" name="services_hero_image" value="{{ $agency->services_hero_image ?? ($agency->social_links['_custom_fields']['services_hero_image'] ?? '') }}" placeholder="assets/website_builder/...">
        @php $srvHeroPreview = $agency->services_hero_image ?? ($agency->social_links['_custom_fields']['services_hero_image'] ?? ''); @endphp
        @if(!empty($srvHeroPreview))
          <div class="mt-2 d-flex align-items-center gap-2">
            <span class="small fw-semibold text-muted">Preview:</span>
            <img src="{{ str_starts_with($srvHeroPreview, 'http') ? $srvHeroPreview : asset(ltrim($srvHeroPreview, '/')) }}" style="height: 40px; width: 72px; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e1;">
          </div>
        @endif
      </div>
    </div>
    <div class="mt-3">
      <button type="submit" class="btn btn-success fw-bold px-4">
        <i class="fa-solid fa-floppy-disk me-2"></i> Save Services Heading
      </button>
    </div>
  </div>
</form>

  <!-- SERVICES LIST TABLE CARD -->
  <div class="card card-editor p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
      <div>
        <h5 class="fw-bold mb-1"><i class="fa-solid fa-cubes text-success me-2"></i>Services List</h5>
        <p class="text-muted small mb-0">Click Edit on any service to open its dedicated editor page, or add a new service.</p>
      </div>
      <a href="{{ route('website-builder.agency-admin.section_item', ['type' => 'services', 'index' => 'new']) }}" class="btn btn-sm btn-success fw-bold px-3 rounded-pill">
        <i class="fa-solid fa-plus me-1"></i> Add New Service
      </a>
    </div>

    @php
      $rawServices = $agency->services_data ?? null;
      if (is_string($rawServices)) {
          $dec = json_decode($rawServices, true);
          $rawServices = is_string($dec) ? json_decode($dec, true) : $dec;
      }
      $tmplSlug = strtolower(trim((string)($agency->template_type ?? session('demo_template', ''))));
      if ((empty($tmplSlug) || $tmplSlug === 'digital_agency') && isset($customer) && $customer) {
          $cpTmpl = \App\Models\WebsiteBuilder\WbTemplatePurchase::where(function($q) use ($customer) {
              if (!empty($customer->id)) $q->where('customer_id', $customer->id);
              if (!empty($customer->email)) $q->orWhere('customer_email', $customer->email);
          })->latest()->first();
          if ($cpTmpl && !empty($cpTmpl->template_slug)) {
              $tmplSlug = strtolower(trim((string)$cpTmpl->template_slug));
          }
      }
      $isFinanceTheme = in_array($tmplSlug, ['finance', 'financia', 'finance_theme', 'financial', 'loan', 'loans']) || str_contains($tmplSlug, 'financ');
      $hasAgencyDefaultsOnly = is_array($rawServices) && count($rawServices) > 0 && ($rawServices[0]['title'] ?? '') === 'Web Design & Development';
      if ($isFinanceTheme && (!is_array($rawServices) || count($rawServices) === 0 || $hasAgencyDefaultsOnly)) {
          $finData = \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->finance_data ?? []);
          $finLoans = !empty($finData['loan_solutions']) ? $finData['loan_solutions'] : (\App\Models\WebsiteBuilder\WbAgencySetting::createFinanceDefaultInstance()->finance_data['loan_solutions'] ?? []);
          $servicesData = collect($finLoans)->map(fn($l) => [
              'title' => $l['title'] ?? 'Loan Service',
              'desc' => $l['subtitle'] ?? ($l['desc'] ?? ''),
              'icon' => $l['icon'] ?? 'fa-landmark',
              'image' => $l['image'] ?? 'assets/website_builder/Templates/Finance/loan_home.jpg',
          ])->values()->all();
      } else {
          $servicesData = (is_array($rawServices) && count($rawServices) > 0)
            ? array_values($rawServices)
            : [
                ['title' => 'Web Design & Development', 'desc' => 'Custom responsive websites engineered for high speed, conversion, and brand growth.', 'icon' => 'fa-laptop-code', 'image' => 'assets/website_builder/wb_card_agency.png'],
                ['title' => 'UI/UX Mobile App Design', 'desc' => 'User-centric mobile app designs with intuitive UX journeys and sleek modern UI aesthetics.', 'icon' => 'fa-mobile-screen-button', 'image' => 'assets/website_builder/wb_card_startup.png'],
                ['title' => 'Brand Identity & Strategy', 'desc' => 'Cohesive brand identity, logo design, style guides, and positioning strategy for startups.', 'icon' => 'fa-bullhorn', 'image' => 'assets/website_builder/wb_card_portfolio.png'],
              ];
      }
    @endphp

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:55px;">#</th>
            <th style="width:76px;">Image</th>
            <th>Title</th>
            <th>Icon</th>
            <th style="width:155px;" class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($servicesData as $si => $srv)
            <tr>
              <td class="fw-bold text-muted">{{ $loop->iteration }}</td>
              <td>
                @if(!empty($srv['image']))
                  <img src="{{ str_starts_with($srv['image'], 'http') ? $srv['image'] : asset(ltrim($srv['image'], '/')) }}" onerror="this.src='{{ asset('assets/website_builder/wb_card_agency.png') }}';" style="height:40px;width:58px;object-fit:cover;border-radius:6px;border:1px solid #e2e8f0;">
                @else
                  <div class="d-flex align-items-center justify-content-center bg-light border rounded" style="height:40px;width:58px;"><i class="fa-solid {{ $srv['icon'] ?? 'fa-cube' }} text-success"></i></div>
                @endif
              </td>
              <td>
                <div class="fw-bold text-dark">{{ $srv['title'] ?? 'Untitled Service' }}</div>
                <div class="small text-muted">{{ \Illuminate\Support\Str::limit($srv['desc'] ?? ($srv['description'] ?? ''), 75) }}</div>
              </td>
              <td><span class="badge bg-light text-dark border">{{ $srv['icon'] ?? 'fa-cube' }}</span></td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="{{ route('website-builder.agency-admin.section_item', ['type' => 'services', 'index' => $si]) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                    <i class="fa-solid fa-pen me-1"></i> Edit
                  </a>
                  <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDeleteSectionItem('services', {{ $si }}, 'service')" title="Delete">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No services added yet. Click <strong>+ Add New Service</strong>.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
