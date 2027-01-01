@extends('website_builder.finance_theme.layout')

@section('title', 'Financial Insights — ' . ($agency->site_title ?? 'Financia'))

@section('content')
@php
  $blogs = $agency->blogs_data ?? [];
  $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
  $baseSub = !empty($subdomain) ? $subdomain : null;
  $blogBaseUrl = $isCustomDom ? url('/blog') : ($baseSub ? url('/website-builder/' . $baseSub . '/blog') : url('/templates/finance/blog'));
@endphp
<section style="background:linear-gradient(135deg,#071936,#133362);color:#fff;padding:48px 16px;">
  <div class="container" style="max-width:1160px;">
    <span class="badge rounded-pill mb-2" style="background:rgba(244,196,78,0.2);color:#F4C44E;">Latest Insights</span>
    <h1 class="fw-bold mb-2">Financial Tips &amp; Updates</h1>
  </div>
</section>
<section class="container py-5" style="max-width:1160px;">
  <div class="row g-4">
    @foreach($blogs as $bi => $blog)
      <div class="col-md-4">
        <div class="card h-100 border rounded-4 overflow-hidden shadow-sm">
          <img src="{{ resolveWebsiteBuilderImage($blog['image'] ?? 'assets/website_builder/Templates/Finance/loan_home.jpg') }}" class="card-img-top" style="height:190px;object-fit:cover;" alt="{{ $blog['title'] ?? 'Blog' }}">
          <div class="card-body d-flex flex-column justify-content-between p-4">
            <div>
              <div class="small text-muted mb-1">{{ $blog['category'] ?? 'Finance' }} • {{ $blog['date'] ?? '' }}</div>
              <h5 class="fw-bold" style="color:#0B2447;">{{ $blog['title'] ?? '' }}</h5>
              <p class="small text-muted">{{ $blog['excerpt'] ?? '' }}</p>
            </div>
            <a href="{{ $blogBaseUrl . '/' . ($blog['id'] ?? ($bi + 1)) }}" class="fin-btn-navy">Read Article <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</section>
@endsection
