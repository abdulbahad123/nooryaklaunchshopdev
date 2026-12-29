@extends('website_builder.finance_theme.layout')

@section('title', 'About Us — ' . ($agency->site_title ?? 'Financia'))

@section('content')
@php
  $fd = $agency->finance_data ?? [];
  $whyCardItems = $fd['why_choose_card_items'] ?? [];
  $impactStats = $fd['impact_stats'] ?? [];
@endphp
<section style="background:linear-gradient(135deg,#071936,#133362);color:#fff;padding:48px 16px;">
  <div class="container" style="max-width:1160px;">
    <span class="badge rounded-pill mb-2" style="background:rgba(244,196,78,0.2);color:#F4C44E;">{{ $agency->about_badge ?? 'About Financia' }}</span>
    <h1 class="fw-800 mb-2" style="font-weight:800;">{{ $agency->about_title ?? 'Building a Stronger Financial Future Together' }}</h1>
    <p class="mb-0" style="color:#CBD5E1;max-width:680px;">{{ $agency->about_desc_1 ?? '' }}</p>
  </div>
</section>

<section class="container py-5" style="max-width:1160px;">
  <div class="row g-4 align-items-center">
    <div class="col-lg-6">
      <img src="{{ resolveWebsiteBuilderImage($agency->about_image ?? 'assets/website_builder/Templates/Finance/about_building.jpg') }}" alt="About Financia" class="img-fluid rounded-4 shadow-sm w-100" style="max-height:360px;object-fit:cover;">
    </div>
    <div class="col-lg-6">
      <h3 class="fw-bold mb-3" style="color:#0B2447;">{{ $fd['why_choose_card_title'] ?? 'Why Choose Us?' }}</h3>
      <div class="d-flex flex-column gap-2">
        @foreach($whyCardItems as $wi)
          <div class="p-3 bg-white rounded-3 border d-flex align-items-center gap-3">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3" style="width:40px;height:40px;background:#EBF3FE;color:#0B2447;">
              <i class="fa-solid {{ $wi['icon'] ?? 'fa-check' }}"></i>
            </span>
            <strong style="color:#0B2447;">{{ $wi['title'] ?? '' }}</strong>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <div class="row g-3 mt-4">
    @foreach($impactStats as $is)
      <div class="col-md-4">
        <div class="p-4 bg-white rounded-4 border text-center shadow-sm">
          <i class="fa-solid {{ $is['icon'] ?? 'fa-users' }} fs-2 mb-2" style="color:#0B2447;"></i>
          <div class="fs-2 fw-bold" style="color:#0B2447;">{{ $is['value'] ?? '' }}</div>
          <div class="text-muted small">{{ $is['label'] ?? '' }}</div>
        </div>
      </div>
    @endforeach
  </div>
</section>
@endsection
