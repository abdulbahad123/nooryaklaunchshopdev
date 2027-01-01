@extends('website_builder.finance_theme.layout')

@section('title', ($loan['title'] ?? 'Home Loan') . ' — ' . ($agency->site_title ?? 'Financia'))

@section('styles')
<style>
  .ld-wrap { max-width: 1200px; margin: 0 auto; padding: 0 16px; }
  .ld-hero {
    position: relative;
    background: linear-gradient(135deg, #071A38 0%, #0E2B5C 60%, #153D7A 100%);
    color: #FFFFFF;
    padding: 24px 0 48px;
    overflow: hidden;
  }
  @media (min-width: 768px) { .ld-hero { padding: 40px 0 68px; } }
  .ld-hero-inner {
    position: relative;
    z-index: 2;
    max-width: 700px;
    margin: 0 auto;
    text-align: center;
  }
  .ld-stat-bar {
    margin-top: -28px;
    position: relative;
    z-index: 5;
    background: #FFFFFF;
    border-radius: 16px;
    box-shadow: 0 12px 30px rgba(11,36,71,0.09);
    border: 1px solid #E2E8F0;
    display: flex;
    flex-wrap: nowrap;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scrollbar-width: none;
    -webkit-overflow-scrolling: touch;
    margin-bottom: 24px;
  }
  .ld-stat-bar::-webkit-scrollbar { display: none; }
  .ld-stat-item {
    flex: 0 0 50%;
    min-width: 50%;
    scroll-snap-align: start;
    padding: 13px 10px;
    display: flex;
    align-items: center;
    gap: 9px;
    border-right: 1px solid #F1F5F9;
  }
  .ld-stat-item > div { min-width: 0; flex: 1; }
  .ld-stat-item > div > div {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  @media (min-width: 768px) {
    .ld-stat-bar {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      overflow: hidden;
      margin-bottom: 32px;
    }
    .ld-stat-item {
      flex: none;
      min-width: 0;
      padding: 16px;
      gap: 12px;
      border-bottom: 1px solid #F1F5F9;
    }
  }
  .ld-stat-item i {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #EBF3FE;
    color: var(--fin-navy);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
  }
  .ld-main-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 24px;
    margin-bottom: 36px;
  }
  #ldApplyBox { order: -1; }
  @media (min-width: 992px) {
    .ld-main-grid { grid-template-columns: 1.45fr 0.85fr; align-items: start; }
    #ldApplyBox { order: 0; }
  }
  .ld-form-card {
    background: #0B2447;
    color: #FFFFFF;
    border-radius: 18px;
    padding: 20px;
    box-shadow: 0 18px 40px rgba(11,36,71,0.2);
  }
  @media (min-width: 992px) { .ld-form-card { position: sticky; top: 84px; } }
  .ld-form-inner {
    background: #FFFFFF;
    color: #0F172A;
    border-radius: 14px;
    padding: 18px;
    margin-top: 14px;
  }
  .ld-features-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
  }
  @media (min-width: 576px) { .ld-features-grid { grid-template-columns: repeat(3, 1fr); } }
</style>
@endsection

@section('content')
@php
  $finDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createFinanceDefaultInstance()->finance_data;
  $fdRaw = \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->finance_data ?? []);
  $fd = array_merge($finDefaults, $fdRaw);
  foreach (['growth_features', 'workflow_steps', 'faqs'] as $arrKey) {
      if (empty($fd[$arrKey]) || !is_array($fd[$arrKey])) {
          $fd[$arrKey] = $finDefaults[$arrKey] ?? [];
      }
  }
  $loanTitle = $loan['title'] ?? 'Home Loan';
  $loanHeadline = preg_split('/\r\n|\r|\n/', trim((string)($loan['headline'] ?? "Turn Your Dream\nInto Reality")));
  $loanBg = str_replace(' ', '%20', resolveWebsiteBuilderImage($loan['image'] ?? 'assets/website_builder/Templates/Finance/loan_home.jpg'));
  $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
  $baseSub = !empty($subdomain) ? $subdomain : null;
  $homeUrl = $isCustomDom ? url('/') : ($baseSub ? route('website-builder.subdomain.site', ['subdomain' => $baseSub]) : route('website-builder.templates.finance'));
  $growthFeatures = $fd['growth_features'] ?? [];
  $workflowSteps = $fd['workflow_steps'] ?? [];
  $faqs = $fd['faqs'] ?? [];
  $testimonials = $agency->testimonials_data ?? [];
  $firstTesti = $testimonials[0] ?? null;
@endphp

<!-- Loan Hero -->
<section class="ld-hero">
  <div class="ld-wrap">
    <div class="ld-hero-inner">
      <div class="small mb-2" style="color:#CBD5E1;">
        <a href="{{ $homeUrl }}" style="color:#CBD5E1;">Home</a> &rsaquo; <span style="color:#F4C44E;">{{ $loanTitle }}</span>
      </div>
      <span class="badge rounded-pill px-3 py-2 mb-2" style="background:var(--fin-gold);color:var(--fin-navy-dark);font-weight:700;">Dream. Plan. Achieve.</span>
      <h1 style="font-size:clamp(24px,4.5vw,44px);font-weight:800;line-height:1.15;margin-bottom:10px;">
        {{ $loanTitle }}<br>
        {{ $loanHeadline[0] ?? '' }} <span style="color:var(--fin-gold);">{{ $loanHeadline[1] ?? '' }}</span>
      </h1>
      <p style="color:#E2E8F0;font-size:14.5px;margin:0 auto 18px;max-width:580px;">
        {{ !empty($loan['hero_subtitle']) ? $loan['hero_subtitle'] : 'Get affordable ' . strtolower($loanTitle) . ' options with low interest rates, flexible tenure, and a seamless digital application process.' }}
      </p>
      <div class="d-flex flex-wrap gap-2 justify-content-center">
        <a href="#ldApplyBox" class="fin-btn-gold">Apply Now <i class="fa-solid fa-arrow-right"></i></a>
        <a href="#ldProcess" class="btn btn-outline-light rounded-3 px-3 py-2 fw-semibold"><i class="fa-regular fa-circle-play me-1"></i> Watch Process</a>
      </div>
    </div>
  </div>
</section>

<!-- 4-Stat Loan Bar -->
<div class="ld-wrap">
  <div class="ld-stat-bar" id="ldStatBar">
    <div class="ld-stat-item">
      <i class="fa-solid {{ $loan['icon'] ?? 'fa-house' }}"></i>
      <div>
        <div class="small text-muted">Starting Interest Rate</div>
        <div class="fw-bold" style="color:var(--fin-navy);">{{ $loan['rate'] ?? '6.50% p.a.' }}</div>
      </div>
    </div>
    <div class="ld-stat-item">
      <i class="fa-regular fa-calendar-check"></i>
      <div>
        <div class="small text-muted">Loan Tenure</div>
        <div class="fw-bold" style="color:var(--fin-navy);">{{ $loan['max_tenure'] ?? 'Up to 30 Years' }}</div>
      </div>
    </div>
    <div class="ld-stat-item">
      <i class="fa-solid fa-indian-rupee-sign"></i>
      <div>
        <div class="small text-muted">Max Loan Amount</div>
        <div class="fw-bold" style="color:var(--fin-navy);">{{ $loan['max_amount'] ?? '₹5 Crore' }}</div>
      </div>
    </div>
    <div class="ld-stat-item">
      <i class="fa-solid fa-bolt"></i>
      <div>
        <div class="small text-muted">Approval Time</div>
        <div class="fw-bold" style="color:var(--fin-navy);">{{ $loan['approval_time'] ?? 'Within 24 Hours' }}</div>
      </div>
    </div>
  </div>
</div>

<!-- Main 2-Column Content + Sticky Apply Form -->
<div class="ld-wrap">
  <div class="ld-main-grid">
    <div>
      <!-- About Loan -->
      <div class="bg-white rounded-4 p-4 border shadow-sm mb-4">
        <div class="row g-3 align-items-center">
          <div class="col-md-7">
            <div class="small fw-bold" style="color:#D97706;">About {{ $loanTitle }}</div>
            <h3 class="fw-bold mb-2" style="color:var(--fin-navy);">{{ !empty($loan['about_title']) ? $loan['about_title'] : 'Build Your Future With Confidence' }}</h3>
            <p class="text-muted small mb-3">
              {{ !empty($loan['about_desc']) ? $loan['about_desc'] : 'A ' . strtolower($loanTitle) . ' from ' . ($agency->site_title ?? 'Financia') . ' helps you achieve your goals with easy EMIs, competitive interest rates, and transparent terms.' }}
            </p>
            @php
              $aboutBullets = (!empty($loan['about_bullets']) && is_array($loan['about_bullets']))
                ? $loan['about_bullets']
                : ['Low Interest Rates', 'Flexible Repayment Options', 'Minimal Documentation', 'Quick & Easy Process'];
            @endphp
            <div class="d-flex flex-column gap-2 small fw-semibold" style="color:var(--fin-navy);">
              @foreach($aboutBullets as $ab)
                <span><i class="fa-solid fa-circle-check text-warning me-2"></i>{{ $ab }}</span>
              @endforeach
            </div>
          </div>
          <div class="col-md-5">
            <img src="{{ $loanBg }}" alt="{{ $loanTitle }}" class="img-fluid rounded-4 w-100" style="height:190px;object-fit:cover;">
          </div>
        </div>
      </div>

      <!-- Key Features + Eligibility -->
      <div class="row g-3 mb-4">
        <div class="col-md-7">
          <div class="bg-white rounded-4 p-4 border shadow-sm h-100">
            <h5 class="fw-bold mb-3" style="color:var(--fin-navy);">Key Features That Make a Difference</h5>
            <div class="ld-features-grid">
              @foreach(array_slice($growthFeatures, 0, 6) as $gf)
                <div class="p-3 rounded-3 text-center" style="background:#F4F7FB;border:1px solid #E2E8F0;">
                  <i class="fa-solid {{ $gf['icon'] ?? 'fa-check' }} mb-2" style="color:var(--fin-navy);"></i>
                  <div class="small fw-bold" style="color:var(--fin-navy);font-size:12px;">{{ $gf['title'] ?? '' }}</div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
        <div class="col-md-5">
          <div class="rounded-4 p-4 border h-100" style="background:linear-gradient(180deg,#E8F1FD,#DFECFC);">
            <h5 class="fw-bold mb-1" style="color:var(--fin-navy);">{{ $fd['eligibility_title'] ?? 'Eligibility Criteria' }}</h5>
            <p class="small text-muted mb-3">{{ $fd['eligibility_subtitle'] ?? "Check if you're eligible!" }}</p>
            <ul class="list-unstyled small fw-semibold d-flex flex-column gap-2 mb-3" style="color:var(--fin-navy);">
              @foreach(($fd['eligibility_items'] ?? ['Age: 21 – 65 Years', 'Monthly Income: ₹15,000+', 'Salaried / Self-Employed', 'Good Credit Score']) as $eligItem)
                <li><i class="fa-solid fa-check text-primary me-2"></i>{{ $eligItem }}</li>
              @endforeach
            </ul>
            <a href="#ldApplyBox" class="fin-btn-navy w-100">Check Eligibility <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
      </div>

      <!-- 4-Step Process -->
      <div class="bg-white rounded-4 p-4 border shadow-sm mb-4" id="ldProcess">
        <div class="text-center mb-3">
          <div class="small fw-bold" style="color:#D97706;">Our Simple 4-Step Process</div>
          <h4 class="fw-bold mb-0" style="color:var(--fin-navy);">Get Your {{ $loanTitle }} in Easy Steps</h4>
        </div>
        <div class="row g-3">
          @foreach($workflowSteps as $idx => $step)
            <div class="col-6 col-md-3 text-center">
              <div class="badge rounded-pill mb-2" style="background:var(--fin-navy);">{{ $idx + 1 }}</div>
              <div class="mb-2"><i class="fa-solid {{ $step['icon'] ?? 'fa-check' }} fs-4" style="color:var(--fin-navy);"></i></div>
              <div class="small fw-bold" style="color:var(--fin-navy);">{{ $step['title'] ?? '' }}</div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- Right Sticky Apply Form -->
    <div id="ldApplyBox">
      <div class="ld-form-card">
        <div class="d-flex align-items-center gap-2">
          <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width:38px;height:38px;background:rgba(244,196,78,0.2);color:var(--fin-gold);">
            <i class="fa-solid fa-file-signature"></i>
          </span>
          <div>
            <h5 class="fw-bold mb-0">Apply for {{ $loanTitle }}</h5>
            <div class="small" style="color:#CBD5E1;">Get started in just a few steps!</div>
          </div>
        </div>
        <div class="ld-form-inner">
          <form action="{{ route('website-builder.templates.finance.apply_loan') }}" method="POST">
            @csrf
            <input type="hidden" name="subdomain" value="{{ $subdomain ?? '' }}">
            <input type="hidden" name="loan_type" value="{{ $loanTitle }}">
            <div class="mb-2">
              <label class="form-label small fw-bold mb-1">Full Name *</label>
              <input type="text" name="name" class="form-control form-control-sm" placeholder="Enter your full name" required>
            </div>
            <div class="mb-2">
              <label class="form-label small fw-bold mb-1">Mobile Number *</label>
              <input type="text" name="phone" class="form-control form-control-sm" placeholder="+91 Enter your mobile number" required>
            </div>
            <div class="mb-2">
              <label class="form-label small fw-bold mb-1">Email Address *</label>
              <input type="email" name="email" class="form-control form-control-sm" placeholder="Enter your email address" required>
            </div>
            <div class="mb-2">
              <label class="form-label small fw-bold mb-1">Loan Amount Required *</label>
              <select name="loan_amount" class="form-select form-select-sm">
                <option value="5,00,000">₹5,00,000</option>
                <option value="10,00,000">₹10,00,000</option>
                <option value="25,00,000">₹25,00,000</option>
                <option value="50,00,000">₹50,00,000</option>
                <option value="1,00,00,000">₹1 Crore+</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold mb-1">Loan Tenure *</label>
              <select name="tenure" class="form-select form-select-sm">
                <option value="3 Years">3 Years</option>
                <option value="5 Years" selected>5 Years</option>
                <option value="10 Years">10 Years</option>
                <option value="15 Years">15 Years</option>
                <option value="20 Years">20 Years</option>
              </select>
            </div>
            <button type="submit" class="fin-btn-gold w-100 py-2">Apply Now <i class="fa-solid fa-arrow-right"></i></button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bottom Row: Customer Quote + FAQs + CTA -->
  <div class="row g-3 mb-4">
    @if($firstTesti)
      @php $ftRating = max(1, min(5, (int)($firstTesti['rating'] ?? 5))); @endphp
      <div class="col-lg-4">
        <div class="rounded-4 p-4 text-white h-100" style="background:linear-gradient(155deg,#081D3D,#123468);">
          <h5 class="fw-bold mb-3">What Our Customers Say</h5>
          <p class="small fst-italic mb-3">"{{ $firstTesti['quote'] ?? $firstTesti['comment'] ?? '' }}"</p>
          <div class="fw-bold small">{{ $firstTesti['name'] ?? '' }}</div>
          <div class="small text-white-50">{{ $firstTesti['role'] ?? '' }}</div>
          <div class="text-warning small mt-1">{{ str_repeat('★', $ftRating) . str_repeat('☆', 5 - $ftRating) }}</div>
        </div>
      </div>
    @endif
    <div class="col-lg-4">
      <div class="bg-white rounded-4 p-4 border h-100">
        <h5 class="fw-bold mb-3" style="color:var(--fin-navy);">Frequently Asked Questions</h5>
        @foreach($faqs as $fi => $faq)
          <div class="mb-2">
            <button type="button" class="btn btn-light btn-sm w-100 text-start fw-bold border" data-bs-toggle="collapse" data-bs-target="#ldFaq{{ $fi }}">
              {{ $faq['q'] ?? '' }}
            </button>
            <div id="ldFaq{{ $fi }}" class="collapse {{ $fi === 0 ? 'show' : '' }}">
              <div class="p-2 small text-muted">{{ $faq['a'] ?? '' }}</div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
    <div class="col-lg-4">
      <div class="rounded-4 p-4 h-100 d-flex flex-column justify-content-center" style="background:linear-gradient(135deg,#DBEAFE,#EFF6FF);border:1px solid #BFDBFE;">
        <h4 class="fw-bold mb-2" style="color:var(--fin-navy);">{{ $fd['detail_cta_title'] ?? "Let's Build Your Dream Together!" }}</h4>
        <p class="small text-muted mb-3">{{ $fd['detail_cta_subtitle'] ?? 'Fast approvals, transparent rates, and dedicated guidance at every step.' }}</p>
        <a href="#ldApplyBox" class="fin-btn-gold align-self-start">Apply Now <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  (function() {
    var bar = document.getElementById('ldStatBar');
    if (!bar) return;
    var paused = false;
    bar.addEventListener('touchstart', function() { paused = true; }, { passive: true });
    bar.addEventListener('touchend', function() { setTimeout(function() { paused = false; }, 3500); }, { passive: true });
    setInterval(function() {
      if (paused || window.innerWidth >= 768 || bar.scrollWidth <= bar.clientWidth + 4) return;
      var item = bar.querySelector('.ld-stat-item');
      var step = item ? item.offsetWidth : Math.round(bar.clientWidth * 0.5);
      if (bar.scrollLeft + bar.clientWidth >= bar.scrollWidth - 8) {
        bar.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        bar.scrollBy({ left: step, behavior: 'smooth' });
      }
    }, 2800);
  })();
</script>
@endsection
