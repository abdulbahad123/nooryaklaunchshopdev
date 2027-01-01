@extends('website_builder.finance_theme.layout')

@section('title', 'Loan Solutions — ' . ($agency->site_title ?? 'Financia'))

@section('content')
@php
  $finDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createFinanceDefaultInstance()->finance_data;
  $fd = \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->finance_data ?? []);
  $loans = !empty($fd['loan_solutions']) ? $fd['loan_solutions'] : ($finDefaults['loan_solutions'] ?? []);
@endphp
<section style="background:linear-gradient(135deg,#071936,#133362);color:#fff;padding:48px 16px;">
  <div class="container" style="max-width:1160px;">
    <span class="badge rounded-pill mb-2" style="background:rgba(244,196,78,0.2);color:#F4C44E;">{{ $agency->services_badge ?? 'Our Loan Solutions' }}</span>
    <h1 class="fw-bold mb-2">{{ $agency->services_title ?? 'Find the Perfect Loan for Your Needs' }}</h1>
    <p class="mb-0" style="color:#CBD5E1;max-width:680px;">{{ $agency->services_subtitle ?? '' }}</p>
  </div>
</section>

<section class="container py-5" style="max-width:1160px;">
  <div class="row g-4">
    @foreach($loans as $loan)
      @php
        $loanSlug = $loan['slug'] ?? \Illuminate\Support\Str::slug($loan['title'] ?? 'home-loan');
        $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
        $loanDetailUrl = $isCustomDom
            ? url('/loan/' . $loanSlug)
            : route('website-builder.templates.finance.loan', ['slug' => $loanSlug]);
      @endphp
      <div class="col-sm-6 col-lg-3">
        <div class="card h-100 border rounded-4 overflow-hidden shadow-sm">
          <a href="{{ $loanDetailUrl }}">
            <img src="{{ resolveWebsiteBuilderImage($loan['image'] ?? 'assets/website_builder/Templates/Finance/loan_home.jpg') }}" class="card-img-top" style="height:175px;object-fit:cover;" alt="{{ $loan['title'] ?? 'Loan' }}">
          </a>
          <div class="card-body d-flex flex-column justify-content-between text-center p-4">
            <div>
              <h5 class="fw-bold" style="color:#0B2447;">{{ $loan['title'] ?? 'Loan' }}</h5>
              <p class="text-muted small">{{ $loan['subtitle'] ?? '' }}</p>
            </div>
            <a href="{{ $loanDetailUrl }}" class="fin-btn-navy w-100">
              {{ $loan['btn_text'] ?? 'Apply Now' }} <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</section>
@endsection
