@extends('website_builder.finance_theme.layout')

@section('title', 'About Us — ' . ($agency->site_title ?? 'Financia'))

@section('content')
@php
  $fd = $agency->finance_data ?? [];
  $whyCardItems = $fd['why_choose_card_items'] ?? [];
  $impactStats = $fd['impact_stats'] ?? [];
  $testimonials = $agency->testimonials_data ?? [];
@endphp
<section style="background:linear-gradient(135deg,#071936,#133362);color:#fff;padding:48px 16px;">
  <div class="container" style="max-width:1160px;">
    <span class="badge rounded-pill mb-2" style="background:rgba(244,196,78,0.2);color:#F4C44E;font-size:14px;font-weight:800;">{{ $agency->about_badge ?? 'About Financia' }}</span>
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
      <h3 class="fw-bold mb-3" style="color:#D97706;font-size:21px;font-weight:800;">{{ $fd['why_choose_card_title'] ?? 'Why Choose Us?' }}</h3>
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

<!-- What Our Customers Say (About Page) -->
<section class="container pb-5" style="max-width:1160px;">
  <div class="text-center mb-4">
    <div class="d-inline-flex align-items-center gap-2 mb-1" style="color:#D97706;font-weight:800;font-size:15px;">
      <span style="width:24px;height:3px;background:#F4C44E;border-radius:2px;display:inline-block;"></span>
      What Our Customers Say
    </div>
    <h2 style="font-weight:800;color:#0B2447;">Real Stories. Real Success.</h2>
  </div>
  <div class="position-relative">
    <div class="d-flex gap-3 overflow-auto pb-2" id="aboutTestiTrack" style="scroll-snap-type:x mandatory;scrollbar-width:none;">
      @foreach($testimonials as $t)
        @php
          $tRating = max(1, min(5, (int)($t['rating'] ?? 5)));
          $tImg = resolveWebsiteBuilderImage($t['image'] ?? ($t['avatar'] ?? ''), 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=300');
        @endphp
        <div class="bg-white rounded-4 p-4 border shadow-sm d-flex align-items-center gap-3 flex-shrink-0" style="flex:0 0 calc(33.333% - 11px);min-width:290px;scroll-snap-align:start;">
          <img src="{{ $tImg }}" alt="{{ $t['name'] ?? 'Customer' }}" style="width:66px;height:66px;border-radius:50%;object-fit:cover;border:2px solid #F4C44E;flex-shrink:0;">
          <div>
            <p class="small text-muted mb-2 fst-italic">"{{ $t['quote'] ?? $t['comment'] ?? '' }}"</p>
            <div class="fw-bold small" style="color:#0B2447;">{{ $t['name'] ?? '' }}</div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <span class="text-muted" style="font-size:11.5px;">{{ $t['role'] ?? '' }}</span>
              <span style="color:#F4C44E;font-size:12px;">{{ str_repeat('★', $tRating) . str_repeat('☆', 5 - $tRating) }}</span>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <!-- Our Trusted Partners + Trust Badge -->
  @php
    $partnersList = !empty($fd['trusted_partners']) && is_array($fd['trusted_partners']) ? $fd['trusted_partners'] : [
        ['name' => 'BAJAJ FINANCE', 'icon' => 'fa-building-columns'],
        ['name' => 'HDFC BANK', 'icon' => 'fa-landmark'],
        ['name' => 'ICICI BANK', 'icon' => 'fa-shield-halved'],
        ['name' => 'kotak', 'icon' => 'fa-coins'],
        ['name' => 'SBI', 'icon' => 'fa-circle-dot'],
    ];
  @endphp
  <style>
    .about-partners-logos { overflow: hidden; width: 100%; }
    .about-partners-track { display: flex; flex-wrap: nowrap; gap: 10px; width: max-content; animation: aboutPartnerSlide 18s linear infinite; }
    .about-partners-logos:hover .about-partners-track { animation-play-state: paused; }
    @keyframes aboutPartnerSlide { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
    @media (min-width: 992px) {
      .about-partners-track { animation: none; width: auto; flex-wrap: wrap; }
      .about-partner-dup { display: none !important; }
    }
  </style>
  <div class="bg-white rounded-4 border shadow-sm overflow-hidden mt-4 d-grid" style="grid-template-columns:1fr;">
    <div class="row g-0 align-items-stretch">
      <div class="col-lg-8 p-3 p-md-4 d-flex flex-column align-items-start gap-3">
        <span style="font-weight:800;font-size:15px;color:#D97706;">{{ $fd['partners_title'] ?? 'Our Trusted Partners' }}</span>
        <div class="about-partners-logos">
          <div class="about-partners-track">
            @foreach($partnersList as $pt)
              <span class="px-3 py-2 rounded-3 bg-light border fw-bold small d-inline-flex align-items-center gap-2 text-nowrap" style="color:#0B2447;">
                @if(!empty($pt['image']))
                  <img src="{{ resolveWebsiteBuilderImage($pt['image']) }}" alt="{{ $pt['name'] ?? '' }}" style="height:26px;width:auto;max-width:120px;object-fit:contain;">
                @else
                  <i class="fa-solid {{ $pt['icon'] ?? 'fa-landmark' }}"></i>
                  {{ $pt['name'] ?? '' }}
                @endif
              </span>
            @endforeach
            @foreach($partnersList as $pt)
              <span class="px-3 py-2 rounded-3 bg-light border fw-bold small d-inline-flex align-items-center gap-2 text-nowrap about-partner-dup" aria-hidden="true" style="color:#0B2447;">
                @if(!empty($pt['image']))
                  <img src="{{ resolveWebsiteBuilderImage($pt['image']) }}" alt="" style="height:26px;width:auto;max-width:120px;object-fit:contain;">
                @else
                  <i class="fa-solid {{ $pt['icon'] ?? 'fa-landmark' }}"></i>
                  {{ $pt['name'] ?? '' }}
                @endif
              </span>
            @endforeach
          </div>
        </div>
      </div>
      <div class="col-lg-4 p-3 p-md-4 text-white d-flex align-items-center gap-3" style="background:linear-gradient(135deg,#071936,#123468);">
        <span class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:44px;height:44px;background:rgba(244,196,78,0.16);border:1px solid rgba(244,196,78,0.45);color:#F4C44E;font-size:20px;">
          <i class="fa-solid fa-shield-halved"></i>
        </span>
        <div>
          <div class="fw-bold" style="font-size:14px;">{{ $fd['partners_trust_title'] ?? 'Secure. Reliable. Always.' }}</div>
          <div style="font-size:11.5px;color:#CBD5E1;">{{ $fd['partners_trust_subtitle'] ?? 'Your trust is our biggest asset.' }}</div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
