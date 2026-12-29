@extends('website_builder.finance_theme.layout')

@section('title', 'Financial Planning — ' . ($agency->site_title ?? 'Financia'))

@section('content')
@php
  $fd = $agency->finance_data ?? [];
  $workflowSteps = $fd['workflow_steps'] ?? [];
@endphp
<section style="background:linear-gradient(135deg,#071936,#133362);color:#fff;padding:48px 16px;">
  <div class="container" style="max-width:1160px;">
    <span class="badge rounded-pill mb-2" style="background:rgba(244,196,78,0.2);color:#F4C44E;">{{ $fd['workflow_badge'] ?? 'How It Works' }}</span>
    <h1 class="fw-bold mb-2">{{ $fd['workflow_title'] ?? 'A Simple & Hassle-Free Process' }}</h1>
    <p class="mb-0" style="color:#CBD5E1;">Transparent steps from eligibility check to instant disbursal.</p>
  </div>
</section>
<section class="container py-5" style="max-width:1160px;">
  <div class="row g-4">
    @foreach($workflowSteps as $idx => $step)
      <div class="col-sm-6 col-lg-3">
        <div class="card h-100 border rounded-4 p-4 text-center shadow-sm">
          <div class="badge rounded-pill mx-auto mb-3" style="background:#0B2447;width:32px;height:32px;line-height:22px;">{{ $idx + 1 }}</div>
          <i class="fa-solid {{ $step['icon'] ?? 'fa-check' }} fs-2 mb-3" style="color:#0B2447;"></i>
          <h6 class="fw-bold" style="color:#0B2447;">{{ $step['title'] ?? '' }}</h6>
        </div>
      </div>
    @endforeach
  </div>
</section>
@endsection
