@extends('website_builder.agency_template.admin.layout')

@section('title', 'Edit Counter / Stats Section - DesignAGENCY Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="fw-extrabold mb-1"><i class="fa-solid fa-calculator text-indigo me-2" style="color: #4F46E5;"></i>Edit Counter / Stats Section</h3>
    <p class="text-muted small mb-0">Update statistical numbers, badges, labels, and icons displayed across all theme homepages and about pages.</p>
  </div>
  <div class="d-flex gap-2 align-items-center">
    <button type="submit" form="adminSettingsForm" class="btn btn-success btn-sm fw-bold shadow-sm"><i class="fa-solid fa-floppy-disk me-1"></i> Save Changes</button>
    <a href="{{ $liveUrl ?? (isset($customer) && !empty($customer->subdomain) ? route('website-builder.subdomain.site', ['subdomain' => $customer->subdomain]) : route('website-builder.templates.digital_agency')) }}" target="_blank" class="btn btn-outline-success btn-sm fw-bold">
    <i class="fa-solid fa-eye me-1"></i> Preview Live Website
  </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show rounded-3 fw-bold mb-4" role="alert">
    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

  <div class="card card-editor p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
      <div>
        <h5 class="fw-bold mb-1"><i class="fa-solid fa-arrow-up-right-dots text-success me-2"></i>Counter & Achievements List</h5>
        <p class="text-muted small mb-0">Click Edit on any counter item to open its dedicated editor page (max 5 items).</p>
      </div>
      <a href="{{ route('website-builder.agency-admin.section_item', ['type' => 'counter', 'index' => 'new']) }}" class="btn btn-sm btn-success fw-bold px-3 rounded-pill">
        <i class="fa-solid fa-plus me-1"></i> Add Counter Item
      </a>
    </div>

    @php
      $rawStats = $agency->stats_data ?? null;
      if (is_string($rawStats)) {
          $dec = json_decode($rawStats, true);
          $rawStats = is_string($dec) ? json_decode($dec, true) : $dec;
      }
      $statsData = (is_array($rawStats) && count($rawStats) > 0)
        ? array_values($rawStats)
        : [
            ['number' => '8+',   'label' => 'Years of Experience', 'icon' => 'fa-building-columns'],
            ['number' => '120+', 'label' => 'Projects Completed',   'icon' => 'fa-envelope'],
            ['number' => '98%',  'label' => 'Client Satisfaction',  'icon' => 'fa-circle-check'],
            ['number' => '24/7', 'label' => 'Support Available',   'icon' => 'fa-headset'],
          ];
    @endphp

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:55px;">#</th>
            <th>Number / Count</th>
            <th>Label / Title</th>
            <th>Icon</th>
            <th style="width:155px;" class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($statsData as $ci => $st)
            <tr>
              <td class="fw-bold text-muted">{{ $loop->iteration }}</td>
              <td class="fw-bold text-primary fs-6">{{ $st['number'] ?? ($st['num'] ?? '') }}</td>
              <td class="fw-semibold text-dark">{{ $st['label'] ?? '' }}</td>
              <td><span class="badge bg-light text-dark border">{{ $st['icon'] ?? 'fa-chart-line' }}</span></td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="{{ route('website-builder.agency-admin.section_item', ['type' => 'counter', 'index' => $ci]) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                    <i class="fa-solid fa-pen me-1"></i> Edit
                  </a>
                  <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDeleteSectionItem('counter', {{ $ci }}, 'counter item')" title="Delete">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No counters added yet. Click <strong>+ Add Counter Item</strong>.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
