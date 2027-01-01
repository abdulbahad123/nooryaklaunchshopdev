@php
  $fd = $agency->finance_data ?? [];
  $siteName = $agency->site_title ?? 'Financia';
  $tagline = $fd['logo_tagline'] ?? 'Grow Together';
  $finLogoType = $agency->logo_type ?? 'image';
  $finLogoRaw = !empty($agency->site_logo) ? $agency->site_logo : (!empty($agency->header_logo) ? $agency->header_logo : '');
  $finFooterLogoRaw = !empty($agency->footer_logo) ? $agency->footer_logo : $finLogoRaw;
  $finLogoSrc = ($finLogoType !== 'text' && !empty($finLogoRaw)) ? resolveWebsiteBuilderImage($finLogoRaw) : '';
  $finFooterLogoSrc = ($finLogoType !== 'text' && !empty($finFooterLogoRaw)) ? resolveWebsiteBuilderImage($finFooterLogoRaw) : '';
  $primary = '#0B2447';
  $accent = '#F4C44E';
  $phone = $agency->phone ?? '1800-123-4567';
  $email = $agency->email ?? 'support@financia.com';
  $address = $agency->address ?? '123 Finance Avenue, New Delhi, 110001';
  $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
  $baseSub = !empty($subdomain) ? $subdomain : null;

  $homeUrl      = $isCustomDom ? url('/') : ($baseSub ? route('website-builder.subdomain.site', ['subdomain' => $baseSub]) : route('website-builder.templates.finance'));
  $aboutUrl     = $isCustomDom ? url('/about') : ($baseSub ? route('website-builder.subdomain.about', ['subdomain' => $baseSub]) : route('website-builder.templates.finance.about'));
  $servicesUrl  = $isCustomDom ? url('/services') : ($baseSub ? route('website-builder.subdomain.services', ['subdomain' => $baseSub]) : route('website-builder.templates.finance.services'));
  $portfolioUrl = $isCustomDom ? url('/portfolio') : ($baseSub ? route('website-builder.subdomain.portfolio', ['subdomain' => $baseSub]) : route('website-builder.templates.finance.portfolio'));
  $blogsUrl     = $isCustomDom ? url('/blogs') : ($baseSub ? route('website-builder.subdomain.blogs', ['subdomain' => $baseSub]) : route('website-builder.templates.finance.blogs'));
  $contactUrl   = $isCustomDom ? url('/contact') : ($baseSub ? route('website-builder.subdomain.contact', ['subdomain' => $baseSub]) : route('website-builder.templates.finance.contact'));
  $policyBase   = $isCustomDom ? url('/policy') : ($baseSub ? url('/website-builder/' . $baseSub . '/policy') : url('/templates/finance/policy'));
  $applyLoanAction = route('website-builder.templates.finance.apply_loan');
  $loanSolutions = $fd['loan_solutions'] ?? [];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', $siteName . ' — ' . $tagline)</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Caveat:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --fin-navy: #0B2447;
      --fin-navy-dark: #071936;
      --fin-navy-mid: #133362;
      --fin-gold: #F4C44E;
      --fin-gold-hover: #E5B33A;
      --fin-bg: #F4F7FB;
      --fin-soft-blue: #EBF3FE;
      --fin-text: #0F172A;
      --fin-muted: #5B6B82;
      --fin-border: #E2E8F0;
    }
    *, *::before, *::after { box-sizing: border-box; }
    html, body {
      margin: 0;
      padding: 0;
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      color: var(--fin-text);
      background: var(--fin-bg);
      overflow-x: clip;
      -webkit-font-smoothing: antialiased;
    }
    a { text-decoration: none; }

    /* Header (Mobile-first) */
    .fin-header {
      position: sticky;
      top: 0;
      z-index: 1030;
      background: rgba(255, 255, 255, 0.97);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(11, 36, 71, 0.08);
    }
    .fin-header-inner {
      max-width: 1240px;
      margin: 0 auto;
      padding: 12px 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }
    .fin-logo {
      display: flex;
      align-items: center;
      gap: 10px;
      color: var(--fin-navy);
      flex-shrink: 0;
    }
    .fin-logo-mark {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: linear-gradient(135deg, var(--fin-navy), var(--fin-navy-mid));
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: var(--fin-gold);
      font-size: 18px;
      box-shadow: 0 4px 12px rgba(11, 36, 71, 0.2);
    }
    .fin-logo-title {
      font-weight: 800;
      font-size: 19px;
      line-height: 1.1;
      color: var(--fin-navy);
      letter-spacing: -0.02em;
    }
    .fin-logo-tag {
      font-size: 11px;
      font-weight: 600;
      color: var(--fin-muted);
      display: block;
    }
    .fin-nav {
      display: none;
      align-items: center;
      gap: 6px;
    }
    .fin-nav-link {
      font-size: 13.5px;
      font-weight: 600;
      color: #334155;
      padding: 7px 13px;
      border-radius: 8px;
      transition: all 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      white-space: nowrap;
    }
    .fin-nav-link:hover { color: var(--fin-navy); background: #F1F5F9; }
    .fin-nav-link.active { background: var(--fin-navy); color: #FFFFFF; }
    .fin-header-right {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .fin-phone-chip {
      display: none;
      align-items: center;
      gap: 8px;
      color: var(--fin-navy);
    }
    .fin-phone-chip i {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: #F1F5F9;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      color: var(--fin-navy);
    }
    .fin-phone-num { font-size: 13.5px; font-weight: 800; line-height: 1.1; display: block; }
    .fin-phone-sub { font-size: 10.5px; color: var(--fin-muted); display: block; }
    .fin-btn-gold {
      background: var(--fin-gold);
      color: var(--fin-navy-dark) !important;
      font-weight: 700;
      font-size: 13.5px;
      padding: 10px 16px;
      border-radius: 9px;
      border: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      cursor: pointer;
      transition: transform 0.18s, background 0.18s, box-shadow 0.18s;
      box-shadow: 0 4px 14px rgba(244, 196, 78, 0.35);
      white-space: nowrap;
    }
    .fin-btn-gold:hover { background: var(--fin-gold-hover); transform: translateY(-1px); }
    .fin-btn-navy {
      background: var(--fin-navy);
      color: #FFFFFF !important;
      font-weight: 700;
      font-size: 13.5px;
      padding: 10px 18px;
      border-radius: 9px;
      border: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      cursor: pointer;
      transition: background 0.18s, transform 0.18s;
      white-space: nowrap;
    }
    .fin-btn-navy:hover { background: var(--fin-navy-mid); transform: translateY(-1px); }
    .fin-mobile-toggle {
      width: 40px;
      height: 40px;
      border-radius: 9px;
      border: 1px solid var(--fin-border);
      background: #FFFFFF;
      color: var(--fin-navy);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      cursor: pointer;
    }

    @media (min-width: 992px) {
      .fin-header-inner { padding: 14px 24px; }
      .fin-nav { display: flex; }
      .fin-mobile-toggle { display: none; }
    }
    @media (min-width: 1140px) {
      .fin-phone-chip { display: flex; }
    }

    /* Footer */
    .fin-footer {
      background: linear-gradient(180deg, #091F3F 0%, #051329 100%);
      color: #CBD5E1;
      padding: 52px 16px 24px;
      margin-top: 40px;
    }
    .fin-footer-grid {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 24px 16px;
    }
    @media (max-width: 639px) {
      .fin-footer-grid > div:first-child,
      .fin-footer-grid > div:nth-child(4),
      .fin-footer-grid > div:nth-child(5) {
        grid-column: 1 / -1;
      }
    }
    @media (min-width: 640px) {
      .fin-footer-grid { grid-template-columns: repeat(2, 1fr); gap: 28px; }
    }
    @media (min-width: 992px) {
      .fin-footer-grid { grid-template-columns: 1.4fr 0.8fr 0.9fr 1.1fr 1.2fr; }
    }
    .fin-footer h5 {
      color: #FFFFFF;
      font-size: 15px;
      font-weight: 700;
      margin-bottom: 14px;
    }
    .fin-footer-links { list-style: none; padding: 0; margin: 0; }
    .fin-footer-links li { margin-bottom: 9px; font-size: 13.5px; }
    .fin-footer-links a { color: #CBD5E1; transition: color 0.18s; }
    .fin-footer-links a:hover { color: var(--fin-gold); }
    .fin-social-row { display: flex; gap: 8px; margin-top: 14px; }
    .fin-social-row a {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.12);
      color: #FFFFFF;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      transition: background 0.18s, color 0.18s;
    }
    .fin-social-row a:hover { background: var(--fin-gold); color: var(--fin-navy-dark); }
    .fin-footer-bottom {
      max-width: 1200px;
      margin: 32px auto 0;
      padding-top: 18px;
      border-top: 1px solid rgba(255, 255, 255, 0.12);
      display: flex;
      flex-direction: column;
      gap: 10px;
      font-size: 12.5px;
      color: #94A3B8;
    }
    @media (min-width: 768px) {
      .fin-footer-bottom { flex-direction: row; justify-content: space-between; align-items: center; }
    }
    .fin-footer-news-input {
      display: flex;
      background: #FFFFFF;
      border-radius: 8px;
      overflow: hidden;
      margin-top: 10px;
    }
    .fin-footer-news-input input {
      border: none;
      outline: none;
      padding: 10px 12px;
      font-size: 13px;
      flex: 1;
      min-width: 0;
    }
    .fin-footer-news-input button {
      background: var(--fin-gold);
      color: var(--fin-navy-dark);
      border: none;
      padding: 0 14px;
      font-weight: 700;
      cursor: pointer;
    }
  </style>
  @yield('styles')
</head>
<body>
  <!-- Header -->
  <header class="fin-header">
    <div class="fin-header-inner">
      <a href="{{ $homeUrl }}" class="fin-logo">
        @if(!empty($finLogoSrc))
          <img src="{{ $finLogoSrc }}" alt="{{ $siteName }}" style="height:40px;max-width:190px;width:auto;object-fit:contain;">
        @else
          <span class="fin-logo-mark"><i class="fa-solid fa-chart-line"></i></span>
          <span>
            <span class="fin-logo-title">{{ $siteName }}</span>
            <span class="fin-logo-tag">{{ $tagline }}</span>
          </span>
        @endif
      </a>

      <nav class="fin-nav">
        <a href="{{ $homeUrl }}" class="fin-nav-link {{ request()->routeIs('website-builder.templates.finance') ? 'active' : '' }}">Home</a>
        <a href="{{ $servicesUrl }}" class="fin-nav-link {{ request()->routeIs('website-builder.templates.finance.services') ? 'active' : '' }}">Loans</a>
        <a href="{{ $homeUrl }}#emi-calculator" class="fin-nav-link">Financial Planning</a>
        <a href="{{ $aboutUrl }}" class="fin-nav-link {{ request()->routeIs('website-builder.templates.finance.about') ? 'active' : '' }}">About Us</a>
        <a href="{{ $blogsUrl }}" class="fin-nav-link {{ request()->routeIs('website-builder.templates.finance.blogs*') ? 'active' : '' }}">Resources</a>
        <a href="{{ $contactUrl }}" class="fin-nav-link {{ request()->routeIs('website-builder.templates.finance.contact') ? 'active' : '' }}">Contact Us</a>
      </nav>

      <div class="fin-header-right">
        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="fin-phone-chip">
          <i class="fa-solid fa-phone-volume"></i>
          <span>
            <span class="fin-phone-num">{{ $phone }}</span>
            <span class="fin-phone-sub">Call Us Anytime</span>
          </span>
        </a>
        <button type="button" class="fin-btn-gold" onclick="openFinLoanModal('Home Loan')">
          {{ $fd['header_cta_text'] ?? 'Apply Now' }} <i class="fa-solid fa-arrow-right"></i>
        </button>
        <button type="button" class="fin-mobile-toggle" data-bs-toggle="offcanvas" data-bs-target="#finMobileNav" aria-label="Menu">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Offcanvas Nav -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="finMobileNav">
    <div class="offcanvas-header border-bottom">
      <div class="d-flex align-items-center gap-2">
        @if(!empty($finLogoSrc))
          <img src="{{ $finLogoSrc }}" alt="{{ $siteName }}" style="height:34px;max-width:160px;width:auto;object-fit:contain;">
        @else
          <span class="fin-logo-mark"><i class="fa-solid fa-chart-line"></i></span>
          <strong style="color:var(--fin-navy);font-size:18px;">{{ $siteName }}</strong>
        @endif
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-2 p-3">
      <a href="{{ $homeUrl }}" class="fin-nav-link">Home</a>
      <a href="{{ $servicesUrl }}" class="fin-nav-link">Loans</a>
      <a href="{{ $homeUrl }}#emi-calculator" class="fin-nav-link" data-bs-dismiss="offcanvas">Financial Planning / EMI</a>
      <a href="{{ $aboutUrl }}" class="fin-nav-link">About Us</a>
      <a href="{{ $blogsUrl }}" class="fin-nav-link">Resources</a>
      <a href="{{ $contactUrl }}" class="fin-nav-link">Contact Us</a>
      <hr>
      <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="fin-nav-link"><i class="fa-solid fa-phone me-2"></i>{{ $phone }}</a>
      <button type="button" class="fin-btn-gold w-100 mt-2" data-bs-dismiss="offcanvas" onclick="openFinLoanModal('Home Loan')">
        {{ $fd['header_cta_text'] ?? 'Apply Now' }} <i class="fa-solid fa-arrow-right"></i>
      </button>
    </div>
  </div>

  @if(session('success'))
    <div class="container mt-3">
      <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    </div>
  @endif

  <main>
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="fin-footer">
    <div class="fin-footer-grid">
      <div>
        <div class="d-flex align-items-center gap-2 mb-3">
          @if(!empty($finFooterLogoSrc))
            <img src="{{ $finFooterLogoSrc }}" alt="{{ $siteName }}" style="height:40px;max-width:190px;width:auto;object-fit:contain;">
          @else
            <span class="fin-logo-mark" style="background:rgba(255,255,255,0.12);"><i class="fa-solid fa-chart-line"></i></span>
            <div>
              <div style="color:#fff;font-weight:800;font-size:18px;line-height:1.1;">{{ $siteName }}</div>
              <div style="color:#94A3B8;font-size:11px;">{{ $tagline }}</div>
            </div>
          @endif
        </div>
        <p style="font-size:13px;line-height:1.65;color:#CBD5E1;">{{ $agency->footer_about ?? 'Your trusted financial partner for a brighter and more secure future.' }}</p>
        <div class="fin-social-row">
          <a href="{{ $agency->social_links['facebook'] ?? '#' }}" target="_blank" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="{{ $agency->social_links['linkedin'] ?? '#' }}" target="_blank" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="{{ $agency->social_links['youtube'] ?? '#' }}" target="_blank" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
          <a href="{{ $agency->social_links['twitter'] ?? '#' }}" target="_blank" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
          <a href="{{ $agency->social_links['instagram'] ?? '#' }}" target="_blank" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        </div>
      </div>

      <div>
        <h5>Quick Links</h5>
        <ul class="fin-footer-links">
          <li><a href="{{ $homeUrl }}">Home</a></li>
          <li><a href="{{ $servicesUrl }}">Loans</a></li>
          <li><a href="{{ $homeUrl }}#emi-calculator">Financial Planning</a></li>
          <li><a href="{{ $aboutUrl }}">About Us</a></li>
          <li><a href="{{ $contactUrl }}">Contact Us</a></li>
        </ul>
      </div>

      <div>
        <h5>Our Services</h5>
        <ul class="fin-footer-links">
          @foreach(array_slice($loanSolutions, 0, 4) as $ls)
            <li><a href="javascript:void(0)" onclick="openFinLoanModal('{{ addslashes($ls['title'] ?? 'Loan') }}')">{{ $ls['title'] ?? 'Loan' }}</a></li>
          @endforeach
          <li><a href="{{ $servicesUrl }}">Investment Advisory</a></li>
        </ul>
      </div>

      <div>
        <h5>Get in Touch</h5>
        <ul class="fin-footer-links">
          <li><i class="fa-solid fa-phone me-2" style="color:var(--fin-gold);"></i>{{ $phone }}</li>
          <li><i class="fa-solid fa-envelope me-2" style="color:var(--fin-gold);"></i>{{ $email }}</li>
          <li style="line-height:1.5;"><i class="fa-solid fa-location-dot me-2" style="color:var(--fin-gold);"></i>{{ $address }}</li>
        </ul>
      </div>

      <div>
        <h5>{{ $fd['footer_assist_title'] ?? 'Instant Loan Assistance' }}</h5>
        <p style="font-size:12.5px;color:#94A3B8;margin-bottom:10px;line-height:1.5;">
          {!! nl2br(e($fd['footer_assist_hours'] ?? "Mon – Sat: 9:00 AM – 7:00 PM\nFast digital approval & expert guidance.")) !!}
        </p>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ $contactUrl }}" class="fin-btn-gold" style="padding:9px 15px;font-size:12.5px;">
            Contact Support <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>

    <div class="fin-footer-bottom">
      <div>{{ $agency->copyright_text ?? ('© ' . date('Y') . ' ' . $siteName . '. All Rights Reserved.') }}</div>
      <div class="d-flex flex-wrap gap-3">
        <a href="{{ $policyBase }}/privacy" style="color:#CBD5E1;">Privacy Policy</a>
        <span>|</span>
        <a href="{{ $policyBase }}/terms" style="color:#CBD5E1;">Terms &amp; Conditions</a>
        <span>|</span>
        <a href="{{ $policyBase }}/disclaimer" style="color:#CBD5E1;">Disclaimer</a>
      </div>
    </div>
  </footer>

  <!-- Loan Application Modal -->
  <div class="modal fade" id="finLoanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
        <div class="modal-header text-white border-0 py-3 px-4" style="background:var(--fin-navy);">
          <h5 class="modal-title fw-bold mb-0"><i class="fa-solid fa-file-signature me-2" style="color:var(--fin-gold);"></i>Apply for a Loan</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form id="finLoanForm" action="{{ $applyLoanAction }}" method="POST">
          @csrf
          <input type="hidden" name="subdomain" value="{{ $subdomain ?? '' }}">
          <div class="modal-body p-4">
            <div class="mb-3">
              <label class="form-label fw-semibold small">Loan Type *</label>
              <select name="loan_type" id="finModalLoanType" class="form-select" required>
                @forelse($loanSolutions as $ls)
                  <option value="{{ $ls['title'] ?? 'Home Loan' }}">{{ $ls['title'] ?? 'Home Loan' }}</option>
                @empty
                  <option value="Home Loan">Home Loan</option>
                  <option value="Car Loan">Car Loan</option>
                  <option value="Personal Loan">Personal Loan</option>
                  <option value="Business Loan">Business Loan</option>
                @endforelse
              </select>
            </div>
            <div class="row g-2 mb-3">
              <div class="col-6">
                <label class="form-label fw-semibold small">Loan Amount (₹)</label>
                <input type="text" name="loan_amount" id="finModalAmount" class="form-control" value="5,00,000">
              </div>
              <div class="col-6">
                <label class="form-label fw-semibold small">Tenure (Years)</label>
                <input type="text" name="tenure" id="finModalTenure" class="form-control" value="5 Years">
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold small">Full Name *</label>
              <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
            </div>
            <div class="row g-2 mb-3">
              <div class="col-sm-6">
                <label class="form-label fw-semibold small">Email Address *</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
              </div>
              <div class="col-sm-6">
                <label class="form-label fw-semibold small">Phone Number *</label>
                <input type="text" name="phone" class="form-control" placeholder="+91 98765 43210" required>
              </div>
            </div>
            <div class="mb-2">
              <label class="form-label fw-semibold small">Notes (Optional)</label>
              <textarea name="notes" rows="2" class="form-control" placeholder="Monthly income or preferred callback time..."></textarea>
            </div>
            <div id="finModalFeedback" class="alert mt-3 mb-0 py-2 px-3 small" style="display:none;"></div>
          </div>
          <div class="modal-footer border-0 px-4 pb-4 pt-0">
            <button type="submit" class="fin-btn-gold w-100 py-2 fs-6">Submit Application <i class="fa-solid fa-arrow-right"></i></button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function openFinLoanModal(loanType, amount, tenure) {
      var modalEl = document.getElementById('finLoanModal');
      if (!modalEl) return;
      if (loanType) {
        var sel = document.getElementById('finModalLoanType');
        if (sel) {
          for (var i = 0; i < sel.options.length; i++) {
            if (sel.options[i].value.toLowerCase() === loanType.toLowerCase()) {
              sel.selectedIndex = i;
              break;
            }
          }
        }
      }
      if (amount) document.getElementById('finModalAmount').value = amount;
      if (tenure) document.getElementById('finModalTenure').value = tenure;
      var fb = document.getElementById('finModalFeedback');
      if (fb) fb.style.display = 'none';
      bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }

    document.getElementById('finLoanForm')?.addEventListener('submit', function(e) {
      e.preventDefault();
      var form = this;
      var fb = document.getElementById('finModalFeedback');
      var btn = form.querySelector('button[type="submit"]');
      btn.disabled = true;
      fetch(form.action, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
        body: new FormData(form)
      }).then(function(r) { return r.json(); }).then(function(data) {
        fb.className = 'alert mt-3 mb-0 py-2 px-3 small ' + (data.success ? 'alert-success' : 'alert-danger');
        fb.textContent = data.message || 'Submitted!';
        fb.style.display = 'block';
        if (data.success) form.reset();
      }).catch(function() {
        fb.className = 'alert mt-3 mb-0 py-2 px-3 small alert-danger';
        fb.textContent = 'Unable to submit right now. Please try again.';
        fb.style.display = 'block';
      }).finally(function() { btn.disabled = false; });
    });

    function finNewsletterSubmit(e, form) {
      e.preventDefault();
      var msg = form.querySelector('.fin-news-msg');
      if (msg) {
        msg.textContent = 'Subscribed! Thank you for joining our updates.';
        msg.style.display = 'block';
      }
      form.reset();
    }
  </script>
  @yield('scripts')
</body>
</html>
