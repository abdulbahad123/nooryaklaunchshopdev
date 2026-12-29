@extends('website_builder.finance_theme.layout')

@section('styles')
<style>
  .fin-wrap { max-width: 1200px; margin: 0 auto; padding: 0 16px; }
  .fin-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--fin-navy);
    margin-bottom: 8px;
  }
  .fin-eyebrow::before {
    content: '';
    width: 24px;
    height: 3px;
    border-radius: 2px;
    background: var(--fin-gold);
    display: inline-block;
  }
  .fin-pill-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #FFF6DD;
    color: #9A6B00;
    font-size: 12px;
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 999px;
    margin-bottom: 10px;
  }

  /* 1. Hero Section (Image 1 - Mobile First) */
  .fin-hero {
    background: radial-gradient(circle at 80% 35%, #163E7A 0%, #0B2447 55%, #071732 100%);
    color: #FFFFFF;
    padding: 36px 0 68px;
    position: relative;
    overflow: hidden;
  }
  .fin-hero-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 28px;
    align-items: center;
  }
  @media (min-width: 992px) {
    .fin-hero { padding: 48px 0 84px; }
    .fin-hero-grid { grid-template-columns: 1.05fr 0.95fr; gap: 36px; }
  }
  .fin-hero h1 {
    font-size: clamp(30px, 5.5vw, 52px);
    font-weight: 800;
    line-height: 1.12;
    letter-spacing: -0.02em;
    margin-bottom: 14px;
    color: #FFFFFF;
  }
  .fin-hero h1 .hl-gold { color: var(--fin-gold); }
  .fin-hero-sub {
    font-size: 15.5px;
    line-height: 1.6;
    color: #D8E2F0;
    max-width: 520px;
    margin-bottom: 18px;
  }
  .fin-hero-bullets {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 18px;
    margin-bottom: 24px;
  }
  .fin-hero-bullets span {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 13.5px;
    font-weight: 600;
    color: #F8FAFC;
  }
  .fin-hero-bullets i { color: var(--fin-gold); font-size: 15px; }
  .fin-hero-actions { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }
  .fin-btn-outline-white {
    border: 1.5px solid rgba(255,255,255,0.45);
    color: #FFFFFF;
    background: rgba(255,255,255,0.06);
    font-weight: 600;
    font-size: 13.5px;
    padding: 10px 18px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: background 0.2s;
  }
  .fin-btn-outline-white:hover { background: rgba(255,255,255,0.14); color: #fff; }
  .fin-hero-slider {
    position: relative;
    border-radius: 22px;
    padding: 6px;
    background: linear-gradient(135deg, var(--fin-gold) 0%, rgba(255,255,255,0.22) 100%);
    box-shadow: 0 24px 50px rgba(0, 0, 0, 0.35);
    overflow: hidden;
  }
  .fin-hero-track {
    display: flex;
    transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    border-radius: 17px;
    overflow: hidden;
  }
  .fin-hero-slide {
    min-width: 100%;
    position: relative;
  }
  .fin-hero-slide img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    display: block;
    border-radius: 17px;
  }
  @media (min-width: 768px) {
    .fin-hero-slide img { height: 360px; }
  }
  .fin-hero-dots {
    position: absolute;
    bottom: 16px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 7px;
    z-index: 4;
    background: rgba(7, 25, 54, 0.55);
    padding: 5px 10px;
    border-radius: 999px;
  }
  .fin-hero-dot {
    width: 8px;
    height: 8px;
    border-radius: 999px;
    background: rgba(255,255,255,0.45);
    border: none;
    padding: 0;
    cursor: pointer;
    transition: all 0.25s;
  }
  .fin-hero-dot.active { width: 22px; background: var(--fin-gold); }
  .fin-hero-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: rgba(7, 25, 54, 0.65);
    color: #FFFFFF;
    border: 1px solid rgba(255,255,255,0.25);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 4;
    transition: background 0.2s;
  }
  .fin-hero-arrow:hover { background: var(--fin-gold); color: var(--fin-navy-dark); }
  .fin-hero-arrow.prev { left: 14px; }
  .fin-hero-arrow.next { right: 14px; }

  /* 2. Floating 4-Stat Trust Bar (Image 1) */
  .fin-stats-bar-wrap {
    margin-top: -36px;
    position: relative;
    z-index: 5;
    margin-bottom: 36px;
  }
  .fin-stats-bar {
    background: #FFFFFF;
    border-radius: 16px;
    box-shadow: 0 12px 32px rgba(11, 36, 71, 0.08);
    border: 1px solid rgba(226, 232, 240, 0.9);
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    overflow: hidden;
  }
  @media (min-width: 768px) {
    .fin-stats-bar { grid-template-columns: repeat(4, 1fr); }
  }
  .fin-stat-item {
    padding: 18px 14px;
    display: flex;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid #F1F5F9;
    border-right: 1px solid #F1F5F9;
  }
  .fin-stat-item i {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    background: var(--fin-soft-blue);
    color: var(--fin-navy);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
  }
  .fin-stat-item:nth-child(2) i { background: #FEF3C7; color: #D97706; }
  .fin-stat-val { font-weight: 800; font-size: 14.5px; color: var(--fin-navy); line-height: 1.2; }
  .fin-stat-lbl { font-size: 12.5px; color: var(--fin-muted); }

  /* 3. About Financia + Why Choose Us Card (Image 1) */
  .fin-about-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 24px;
    align-items: center;
    margin-bottom: 48px;
  }
  @media (min-width: 992px) {
    .fin-about-grid { grid-template-columns: 1fr 1.1fr 0.95fr; gap: 28px; }
  }
  .fin-about-img {
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 14px 34px rgba(11, 36, 71, 0.12);
  }
  .fin-about-img img { width: 100%; height: 240px; object-fit: cover; display: block; }
  @media (min-width: 992px) { .fin-about-img img { height: 270px; } }
  .fin-why-box {
    background: linear-gradient(180deg, #E8F1FD 0%, #DFECFC 100%);
    border-radius: 18px;
    padding: 22px;
    border: 1px solid #D3E4FA;
  }
  .fin-why-box h4 { font-weight: 800; color: var(--fin-navy); font-size: 19px; margin-bottom: 14px; }
  .fin-why-item {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 9px 0;
    border-bottom: 1px solid rgba(11, 36, 71, 0.08);
    font-size: 13.5px;
    font-weight: 600;
    color: var(--fin-navy);
  }
  .fin-why-item:last-child { border-bottom: none; padding-bottom: 0; }
  .fin-why-item i {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: #FFFFFF;
    color: var(--fin-navy);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    flex-shrink: 0;
  }

  /* 4. Our Loan Solutions (Image 1) */
  .fin-loans-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 18px;
    margin-bottom: 44px;
  }
  @media (min-width: 576px) { .fin-loans-grid { grid-template-columns: repeat(2, 1fr); } }
  @media (min-width: 992px) { .fin-loans-grid { grid-template-columns: repeat(4, 1fr); } }
  .fin-loan-card {
    background: #FFFFFF;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid var(--fin-border);
    box-shadow: 0 8px 24px rgba(11, 36, 71, 0.05);
    transition: transform 0.2s, box-shadow 0.2s;
    display: flex;
    flex-direction: column;
  }
  .fin-loan-card:hover { transform: translateY(-4px); box-shadow: 0 16px 32px rgba(11, 36, 71, 0.11); }
  .fin-loan-thumb { position: relative; height: 155px; overflow: hidden; }
  .fin-loan-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .fin-loan-icon-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--fin-navy);
    color: #FFFFFF;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    border: 2px solid #FFFFFF;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  }
  .fin-loan-body {
    padding: 16px;
    text-align: center;
    display: flex;
    flex-direction: column;
    flex: 1;
    justify-content: space-between;
  }
  .fin-loan-body h4 { font-size: 17px; font-weight: 800; color: var(--fin-navy); margin-bottom: 5px; }
  .fin-loan-body p { font-size: 13px; color: var(--fin-muted); margin-bottom: 14px; }

  /* 5. Image 2 Upper Bento Grid: EMI Calculator + Growth Partner + Special Offer */
  .fin-bento-top {
    display: grid;
    grid-template-columns: 1fr;
    gap: 18px;
    margin-bottom: 24px;
  }
  @media (min-width: 992px) {
    .fin-bento-top { grid-template-columns: 1.25fr 1.15fr 0.85fr; align-items: stretch; }
  }
  .fin-emi-card {
    background-color: #092042;
    background-size: cover;
    background-position: center;
    color: #FFFFFF;
    border-radius: 20px;
    padding: 22px;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .fin-emi-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 14px;
  }
  .fin-emi-art {
    width: 110px;
    height: 82px;
    border-radius: 12px;
    object-fit: cover;
    border: 1px solid rgba(255,255,255,0.18);
    flex-shrink: 0;
  }
  @media (max-width: 420px) { .fin-emi-art { display: none; } }
  .fin-emi-tabs {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 6px;
    background: rgba(255,255,255,0.1);
    padding: 4px;
    border-radius: 10px;
    margin-bottom: 14px;
  }
  .fin-emi-tab {
    border: none;
    background: transparent;
    color: #CBD5E1;
    font-size: 12.5px;
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 7px;
    cursor: pointer;
    transition: all 0.18s;
  }
  .fin-emi-tab.active { background: #1D4ED8; color: #FFFFFF; }
  .fin-emi-controls {
    display: grid;
    grid-template-columns: 1fr;
    gap: 12px;
    align-items: end;
  }
  @media (min-width: 576px) {
    .fin-emi-controls { grid-template-columns: 1.25fr 0.85fr; }
  }
  .fin-emi-inputs {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
  }
  .fin-emi-field label { font-size: 11.5px; color: #CBD5E1; font-weight: 600; display: block; margin-bottom: 4px; }
  .fin-emi-field select {
    width: 100%;
    padding: 9px 10px;
    border-radius: 8px;
    border: none;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--fin-navy);
    background: #FFFFFF;
  }
  .fin-emi-result-box {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 12px;
    padding: 12px;
    text-align: center;
  }
  .fin-emi-val { font-size: 24px; font-weight: 800; color: var(--fin-gold); line-height: 1.15; }

  .fin-growth-card {
    background: #FFFFFF;
    border-radius: 20px;
    padding: 22px;
    border: 1px solid var(--fin-border);
    box-shadow: 0 8px 24px rgba(11,36,71,0.05);
  }
  .fin-growth-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-top: 14px;
  }
  @media (min-width: 576px) { .fin-growth-grid { grid-template-columns: repeat(3, 1fr); } }
  .fin-growth-tile {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 12px 10px;
    text-align: center;
  }
  .fin-growth-tile i { font-size: 18px; color: var(--fin-navy); margin-bottom: 6px; display: block; }
  .fin-growth-tile span { font-size: 12px; font-weight: 700; color: var(--fin-navy); line-height: 1.25; display: block; }

  .fin-offer-card {
    background-color: #071936;
    background-size: cover;
    background-position: center;
    color: #FFFFFF;
    border-radius: 20px;
    padding: 22px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
  }
  .fin-offer-card img {
    width: 96px;
    height: 96px;
    object-fit: cover;
    border-radius: 14px;
    align-self: flex-end;
    border: 2px solid rgba(244, 196, 78, 0.45);
  }

  /* 6. How It Works (Image 2) */
  .fin-workflow-card {
    background: #FFFFFF;
    border-radius: 20px;
    padding: 26px 20px;
    border: 1px solid var(--fin-border);
    box-shadow: 0 8px 24px rgba(11,36,71,0.05);
    margin-bottom: 24px;
  }
  .fin-workflow-steps {
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
    margin-top: 20px;
  }
  @media (min-width: 576px) { .fin-workflow-steps { grid-template-columns: repeat(2, 1fr); } }
  @media (min-width: 992px) { .fin-workflow-steps { grid-template-columns: repeat(4, 1fr); } }
  .fin-step-box {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 16px 14px;
    text-align: center;
    position: relative;
  }
  .fin-step-num {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: var(--fin-navy);
    color: #FFFFFF;
    font-size: 11.5px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 8px;
  }
  .fin-step-ico {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: var(--fin-soft-blue);
    color: var(--fin-navy);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    font-size: 18px;
  }

  /* 7. Testimonials + Impact + Latest Insights (Image 2) */
  .fin-bento-mid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 18px;
    margin-bottom: 24px;
  }
  @media (min-width: 992px) {
    .fin-bento-mid { grid-template-columns: 1.05fr 0.9fr 1.15fr; }
  }
  .fin-testi-card {
    background: linear-gradient(155deg, #081D3D 0%, #123468 100%);
    color: #FFFFFF;
    border-radius: 20px;
    padding: 22px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .fin-impact-card {
    background: #FFFFFF;
    border-radius: 20px;
    padding: 22px;
    border: 1px solid var(--fin-border);
    box-shadow: 0 8px 24px rgba(11,36,71,0.05);
    text-align: center;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .fin-impact-nums {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-top: 16px;
  }
  .fin-impact-nums .val { font-size: 22px; font-weight: 800; color: var(--fin-navy); }
  .fin-impact-nums .lbl { font-size: 11.5px; color: var(--fin-muted); }

  .fin-insights-card {
    background: #FFFFFF;
    border-radius: 20px;
    padding: 22px;
    border: 1px solid var(--fin-border);
    box-shadow: 0 8px 24px rgba(11,36,71,0.05);
  }
  .fin-insights-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 12px;
    margin-top: 12px;
  }
  @media (min-width: 576px) { .fin-insights-grid { grid-template-columns: repeat(2, 1fr); } }
  .fin-blog-mini {
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    overflow: hidden;
    background: #F8FAFC;
    transition: transform 0.18s;
  }
  .fin-blog-mini:hover { transform: translateY(-2px); }
  .fin-blog-mini img { width: 100%; height: 105px; object-fit: cover; display: block; }

  /* 8. FAQ + Newsletter Bottom Row (Image 2) */
  .fin-bento-bot {
    display: grid;
    grid-template-columns: 1fr;
    gap: 18px;
  }
  @media (min-width: 992px) {
    .fin-bento-bot { grid-template-columns: 1.05fr 0.95fr; }
  }
  .fin-faq-card {
    background: #FFFFFF;
    border-radius: 20px;
    padding: 22px;
    border: 1px solid var(--fin-border);
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
    align-items: center;
  }
  @media (min-width: 576px) { .fin-faq-card { grid-template-columns: 1.35fr 0.65fr; } }
  .fin-faq-btn {
    width: 100%;
    text-align: left;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 10px 12px;
    font-size: 13px;
    font-weight: 700;
    color: var(--fin-navy);
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
  }
  .fin-news-banner {
    background: linear-gradient(135deg, #071936 0%, #163E7A 100%);
    color: #FFFFFF;
    border-radius: 20px;
    padding: 26px 24px;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .fin-news-pill-form {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 16px;
  }
  @media (min-width: 480px) {
    .fin-news-pill-form {
      flex-direction: row;
      background: #FFFFFF;
      border-radius: 12px;
      padding: 4px;
    }
  }
  .fin-news-pill-form input {
    flex: 1;
    border: none;
    outline: none;
    padding: 11px 14px;
    border-radius: 10px;
    font-size: 13.5px;
    color: var(--fin-text);
  }
</style>
@endsection

@section('content')
@php
  $fd = $agency->finance_data ?? [];
  $stats = $agency->stats_data ?? [];
  $loans = $fd['loan_solutions'] ?? [];
  $whyCardItems = $fd['why_choose_card_items'] ?? [];
  $emiLoanTypes = $fd['emi_loan_types'] ?? [
      ['label' => 'Home Loan', 'rate' => 10.5],
      ['label' => 'Car Loan', 'rate' => 9.5],
      ['label' => 'Personal Loan', 'rate' => 12.0],
  ];
  $growthFeatures = $fd['growth_features'] ?? [];
  $workflowSteps = $fd['workflow_steps'] ?? [];
  $impactStats = $fd['impact_stats'] ?? [];
  $testimonials = $agency->testimonials_data ?? [];
  $blogs = $agency->blogs_data ?? [];
  $faqs = $fd['faqs'] ?? [];
  $isSubdomainView = !empty($subdomain);
  $blogsUrl = $isSubdomainView ? url('/blogs') : route('website-builder.templates.finance.blogs');
  $aboutUrl = $isSubdomainView ? url('/about') : route('website-builder.templates.finance.about');
  $blogBaseUrl = $isSubdomainView ? url('/blog') : url('/templates/finance/blog');

  $heroSlides = !empty($fd['hero_slides']) && is_array($fd['hero_slides']) ? array_values($fd['hero_slides']) : [
      ['title' => $agency->hero_title ?? "Your Financial\nGoals, Our Priority", 'subtitle' => $agency->hero_subtitle ?? '', 'image' => 'assets/website_builder/Templates/Finance/Blue Home Showcase Banner.png'],
      ['title' => "Turn Your Dream\nHome Into Reality", 'subtitle' => 'Low-interest home loans with instant digital approval and flexible tenures.', 'image' => 'assets/website_builder/Templates/Finance/Modern Villa Blue Gradient Banner.png'],
      ['title' => "Plan Better.\nBorrow Smarter.", 'subtitle' => 'Transparent personal, car, and business financing built for growing families.', 'image' => 'assets/website_builder/Templates/Finance/Optimistic Family Home Banner.png'],
  ];
  $firstSlide = $heroSlides[0];
  $heroTitleLines = preg_split('/\r\n|\r|\n/', trim((string)($firstSlide['title'] ?? $agency->hero_title ?? "Your Financial\nGoals, Our Priority")));
  $emiBgUrl = str_replace(' ', '%20', resolveWebsiteBuilderImage($fd['emi_bg_image'] ?? 'assets/website_builder/Templates/Finance/emicalculateback.png'));
  $offerBgUrl = str_replace(' ', '%20', resolveWebsiteBuilderImage($fd['offer_bg_image'] ?? 'assets/website_builder/Templates/Finance/financialfreedonbg.png'));
@endphp

<!-- 1. Hero Section with Smooth Banner Slider -->
<section class="fin-hero">
  <div class="fin-wrap">
    <div class="fin-hero-grid">
      <div>
        <h1 id="finHeroTitle">
          {{ $heroTitleLines[0] ?? 'Your Financial' }}<br>
          <span class="hl-gold">{{ $heroTitleLines[1] ?? 'Goals, Our Priority' }}</span>
        </h1>
        <p class="fin-hero-sub" id="finHeroSub">{{ $firstSlide['subtitle'] ?? $agency->hero_subtitle ?? 'Get the right loan, at the right time, with the best rates. Plan. Borrow. Grow.' }}</p>
        <div class="fin-hero-bullets">
          @foreach(($fd['hero_bullets'] ?? ['Low Interest Rates', 'Fast & Easy Process', 'Flexible Repayment']) as $b)
            <span><i class="fa-solid fa-circle-check"></i> {{ $b }}</span>
          @endforeach
        </div>
        <div class="fin-hero-actions">
          <button type="button" class="fin-btn-gold" style="padding:12px 22px;font-size:14.5px;" onclick="openFinLoanModal('Home Loan')">
            {{ $agency->hero_primary_btn_text ?? 'Apply for a Loan' }} <i class="fa-solid fa-arrow-right"></i>
          </button>
          <a href="{{ $agency->hero_secondary_btn_url ?? '#how-it-works' }}" class="fin-btn-outline-white">
            <i class="fa-regular fa-circle-play" style="font-size:16px;"></i> {{ $agency->hero_secondary_btn_text ?? 'Watch Video' }}
          </a>
        </div>
      </div>
      <div>
        <div class="fin-hero-slider" id="finHeroSlider">
          <div class="fin-hero-track" id="finHeroTrack">
            @foreach($heroSlides as $sIdx => $slide)
              <div class="fin-hero-slide">
                <img src="{{ str_replace(' ', '%20', resolveWebsiteBuilderImage($slide['image'] ?? 'assets/website_builder/Templates/Finance/Blue Home Showcase Banner.png')) }}" alt="Financia Slide {{ $sIdx + 1 }}">
              </div>
            @endforeach
          </div>
          @if(count($heroSlides) > 1)
            <button type="button" class="fin-hero-arrow prev" onclick="moveFinHero(-1)" aria-label="Previous Slide"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="fin-hero-arrow next" onclick="moveFinHero(1)" aria-label="Next Slide"><i class="fa-solid fa-chevron-right"></i></button>
            <div class="fin-hero-dots" id="finHeroDots">
              @foreach($heroSlides as $sIdx => $slide)
                <button type="button" class="fin-hero-dot {{ $sIdx === 0 ? 'active' : '' }}" onclick="goFinHero({{ $sIdx }})" aria-label="Slide {{ $sIdx + 1 }}"></button>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 2. Floating 4-Stat Trust Bar -->
<div class="fin-wrap fin-stats-bar-wrap">
  <div class="fin-stats-bar">
    @foreach(array_slice($stats, 0, 4) as $st)
      <div class="fin-stat-item">
        <i class="fa-solid {{ $st['icon'] ?? 'fa-shield-check' }}"></i>
        <div>
          <div class="fin-stat-val">{{ $st['number'] ?? '' }}</div>
          <div class="fin-stat-lbl">{{ $st['label'] ?? '' }}</div>
        </div>
      </div>
    @endforeach
  </div>
</div>

<!-- 3. About Financia + Why Choose Us Card -->
<section class="fin-wrap">
  <div class="fin-about-grid">
    <div class="fin-about-img">
      <img src="{{ resolveWebsiteBuilderImage($agency->about_image ?? 'assets/website_builder/Templates/Finance/about_building.jpg') }}" alt="About Financia">
    </div>
    <div>
      <div class="fin-eyebrow">{{ $agency->about_badge ?? 'About Financia' }}</div>
      <h2 class="fw-800 mb-3" style="font-size:clamp(24px,3.2vw,32px);font-weight:800;color:var(--fin-navy);line-height:1.2;">
        {{ $agency->about_title ?? 'Building a Stronger Financial Future Together' }}
      </h2>
      <p style="font-size:14.5px;line-height:1.65;color:var(--fin-muted);margin-bottom:18px;">
        {{ $agency->about_desc_1 ?? '' }}
      </p>
      <a href="{{ $aboutUrl }}" class="fin-btn-gold">Know More <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="fin-why-box">
      <h4>{{ $fd['why_choose_card_title'] ?? 'Why Choose Us?' }}</h4>
      @foreach($whyCardItems as $wi)
        <div class="fin-why-item">
          <i class="fa-solid {{ $wi['icon'] ?? 'fa-check' }}"></i>
          <span>{{ $wi['title'] ?? '' }}</span>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- 4. Our Loan Solutions -->
<section class="fin-wrap" id="loans">
  <div class="text-center mb-4">
    <div class="fin-eyebrow">{{ $agency->services_badge ?? 'Our Loan Solutions' }}</div>
    <h2 style="font-weight:800;font-size:clamp(24px,3.5vw,32px);color:var(--fin-navy);">
      {{ $agency->services_title ?? 'Find the Perfect Loan for Your Needs' }}
    </h2>
  </div>
  <div class="fin-loans-grid">
    @foreach($loans as $loan)
      <div class="fin-loan-card">
        <div class="fin-loan-thumb">
          <span class="fin-loan-icon-badge"><i class="fa-solid {{ $loan['icon'] ?? 'fa-landmark' }}"></i></span>
          <img src="{{ resolveWebsiteBuilderImage($loan['image'] ?? 'assets/website_builder/Templates/Finance/loan_home.jpg') }}" alt="{{ $loan['title'] ?? 'Loan' }}">
        </div>
        <div class="fin-loan-body">
          <div>
            <h4>{{ $loan['title'] ?? 'Loan' }}</h4>
            <p>{{ $loan['subtitle'] ?? '' }}</p>
          </div>
          <button type="button" class="fin-btn-navy w-100" onclick="openFinLoanModal('{{ addslashes($loan['title'] ?? 'Home Loan') }}')">
            {{ $loan['btn_text'] ?? 'Apply Now' }} <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>
      </div>
    @endforeach
  </div>
</section>

<!-- 5. Image 2 Bento: EMI Calculator + Growth Partner + Special Offer -->
<section class="fin-wrap" id="emi-calculator">
  <div class="fin-bento-top">
    <!-- EMI Calculator (Image 2 UI + Custom Background) -->
    <div class="fin-emi-card" style="background-image: linear-gradient(145deg, rgba(9,32,66,0.88), rgba(16,50,99,0.82)), url('{{ $emiBgUrl }}');">
      <div class="fin-emi-top">
        <div>
          <span class="fin-pill-badge" style="background:rgba(244,196,78,0.18);color:var(--fin-gold);">
            <i class="fa-solid fa-calculator"></i> {{ $fd['emi_badge'] ?? 'EMI Calculator' }}
          </span>
          <h3 style="font-weight:800;font-size:clamp(22px,2.5vw,26px);line-height:1.2;margin-bottom:4px;">
            {!! nl2br(e($fd['emi_title'] ?? "Calculate Your EMI\nin Seconds")) !!}
          </h3>
          <p style="font-size:13px;color:#CBD5E1;margin:0;">{{ $fd['emi_subtitle'] ?? 'Plan better. Borrow smarter.' }}</p>
        </div>
        <img src="{{ resolveWebsiteBuilderImage($fd['emi_image'] ?? 'assets/website_builder/Templates/Finance/emi_calc_house.jpg') }}" alt="EMI Calculator" class="fin-emi-art">
      </div>

      <div>
        <div class="fin-emi-tabs" id="finEmiTabs">
          @foreach($emiLoanTypes as $idx => $elt)
            <button type="button" class="fin-emi-tab {{ $idx === 0 ? 'active' : '' }}" data-rate="{{ $elt['rate'] ?? 10.5 }}" onclick="selectEmiType(this)">
              {{ $elt['label'] ?? 'Loan' }}
            </button>
          @endforeach
        </div>

        <div class="fin-emi-controls">
          <div>
            <div class="fin-emi-inputs">
              <div class="fin-emi-field">
                <label>Loan Amount (₹)</label>
                <select id="finEmiAmount" onchange="calcFinEmi()">
                  <option value="100000">1,00,000</option>
                  <option value="300000">3,00,000</option>
                  <option value="500000" selected>5,00,000</option>
                  <option value="1000000">10,00,000</option>
                  <option value="2500000">25,00,000</option>
                  <option value="5000000">50,00,000</option>
                </select>
              </div>
              <div class="fin-emi-field">
                <label>Loan Tenure (Years)</label>
                <select id="finEmiTenure" onchange="calcFinEmi()">
                  <option value="1">1 Year</option>
                  <option value="2">2 Years</option>
                  <option value="3">3 Years</option>
                  <option value="5" selected>5 Years</option>
                  <option value="10">10 Years</option>
                  <option value="15">15 Years</option>
                  <option value="20">20 Years</option>
                </select>
              </div>
            </div>
            <button type="button" class="fin-btn-gold w-100 mt-3" onclick="calcFinEmi(true)">
              {{ $fd['emi_btn_text'] ?? 'Calculate EMI' }} <i class="fa-solid fa-arrow-right"></i>
            </button>
          </div>

          <div class="fin-emi-result-box">
            <div style="font-size:11.5px;color:#CBD5E1;">Your Monthly EMI</div>
            <div class="fin-emi-val" id="finEmiOutput">₹ 10,736 /-</div>
            <div style="font-size:11px;color:#94A3B8;">(Approximate Value)</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Why Choose Financia? Your Growth Partner -->
    <div class="fin-growth-card">
      <div class="text-center">
        <span class="fin-pill-badge">{{ $fd['growth_badge'] ?? 'Why Choose Financia?' }}</span>
        <h3 style="font-weight:800;font-size:21px;color:var(--fin-navy);margin:0;">{{ $fd['growth_title'] ?? 'Your Growth Partner' }}</h3>
      </div>
      <div class="fin-growth-grid">
        @foreach($growthFeatures as $gf)
          <div class="fin-growth-tile">
            <i class="fa-solid {{ $gf['icon'] ?? 'fa-check' }}"></i>
            <span>{{ $gf['title'] ?? '' }}</span>
          </div>
        @endforeach
      </div>
    </div>

    <!-- Special Offer Card (Custom Background) -->
    <div class="fin-offer-card" style="background-image: linear-gradient(155deg, rgba(7,25,54,0.86), rgba(16,50,99,0.82)), url('{{ $offerBgUrl }}');">
      <div>
        <span class="fin-pill-badge" style="background:rgba(244,196,78,0.2);color:var(--fin-gold);">{{ $fd['offer_badge'] ?? 'Special Offer' }}</span>
        <h3 style="font-weight:800;font-size:23px;line-height:1.22;margin-bottom:8px;">
          {!! nl2br(e($fd['offer_title'] ?? "Get Up to\n₹5 Lakhs\nInstantly!")) !!}
        </h3>
        <p style="font-size:13px;color:#CBD5E1;margin-bottom:14px;">{{ $fd['offer_subtitle'] ?? 'Your goals, our support.' }}</p>
      </div>
      <div class="d-flex align-items-end justify-content-between gap-2">
        <button type="button" class="fin-btn-gold" onclick="openFinLoanModal('Personal Loan', '5,00,000', '3 Years')">
          {{ $fd['offer_btn_text'] ?? 'Apply Now' }} <i class="fa-solid fa-arrow-right"></i>
        </button>
        <img src="{{ resolveWebsiteBuilderImage($fd['offer_image'] ?? 'assets/website_builder/Templates/Finance/offer_money_bag.jpg') }}" alt="Special Offer">
      </div>
    </div>
  </div>
</section>

<!-- 6. How It Works (Image 2) -->
<section class="fin-wrap" id="how-it-works">
  <div class="fin-workflow-card">
    <div class="text-center">
      <span class="fin-pill-badge">{{ $fd['workflow_badge'] ?? 'How It Works' }}</span>
      <h2 style="font-weight:800;font-size:clamp(21px,3vw,26px);color:var(--fin-navy);margin:0;">
        {{ $fd['workflow_title'] ?? 'A Simple & Hassle-Free Process' }}
      </h2>
      <div style="font-family:'Caveat',cursive;font-size:22px;color:#D97706;margin-top:4px;">
        {{ str_replace(["\r", "\n"], ' ', $fd['workflow_tag'] ?? 'Easy Steps. Big Possibilities.') }}
      </div>
    </div>
    <div class="fin-workflow-steps">
      @foreach($workflowSteps as $idx => $step)
        <div class="fin-step-box">
          <span class="fin-step-num">{{ $idx + 1 }}</span>
          <div class="fin-step-ico"><i class="fa-solid {{ $step['icon'] ?? 'fa-check' }}"></i></div>
          <div style="font-size:13.5px;font-weight:700;color:var(--fin-navy);">{{ $step['title'] ?? '' }}</div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- 7. Testimonials + Our Impact + Latest Insights (Image 2) -->
<section class="fin-wrap">
  <div class="fin-bento-mid">
    <!-- Testimonials Slider -->
    <div class="fin-testi-card">
      <div>
        <h4 style="font-weight:800;font-size:20px;margin-bottom:2px;">Real People. Real Success.</h4>
        <p style="font-size:12.5px;color:#CBD5E1;margin-bottom:16px;">Hear from our happy customers</p>
      </div>
      @php $firstTesti = $testimonials[0] ?? null; @endphp
      <div id="finTestiBox" class="d-flex align-items-center gap-3">
        @if($firstTesti)
          <img id="finTestiAvatar" src="{{ $firstTesti['avatar'] ?? 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=300' }}" alt="Customer" style="width:68px;height:68px;border-radius:50%;object-fit:cover;border:2px solid var(--fin-gold);flex-shrink:0;">
          <div>
            <p id="finTestiQuote" style="font-size:13px;line-height:1.5;font-style:italic;margin-bottom:8px;">"{{ $firstTesti['quote'] ?? $firstTesti['comment'] ?? '' }}"</p>
            <div id="finTestiName" style="font-weight:700;font-size:13.5px;">{{ $firstTesti['name'] ?? '' }}</div>
            <div id="finTestiRole" style="font-size:11.5px;color:#CBD5E1;">{{ $firstTesti['role'] ?? '' }}</div>
            <div style="color:var(--fin-gold);font-size:12px;margin-top:4px;">★★★★★</div>
          </div>
        @endif
      </div>
      <div class="d-flex justify-content-end gap-2 mt-3">
        <button type="button" class="btn btn-sm btn-outline-light rounded-circle" onclick="prevFinTesti()" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
        <button type="button" class="btn btn-sm btn-outline-light rounded-circle" onclick="nextFinTesti()" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
      </div>
    </div>

    <!-- Our Impact -->
    <div class="fin-impact-card">
      <div><span class="fin-pill-badge">{{ $fd['impact_badge'] ?? 'Our Impact' }}</span></div>
      <h4 style="font-weight:800;font-size:20px;color:var(--fin-navy);margin:0;">{{ $fd['impact_title'] ?? 'A Legacy of Trust & Growth' }}</h4>
      <div class="fin-impact-nums">
        @foreach($impactStats as $is)
          <div>
            <i class="fa-solid {{ $is['icon'] ?? 'fa-users' }}" style="font-size:20px;color:var(--fin-navy);margin-bottom:6px;"></i>
            <div class="val">{{ $is['value'] ?? '' }}</div>
            <div class="lbl">{{ $is['label'] ?? '' }}</div>
          </div>
        @endforeach
      </div>
    </div>

    <!-- Latest Insights -->
    <div class="fin-insights-card">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div style="font-size:12px;font-weight:700;color:#D97706;">Latest Insights</div>
          <h4 style="font-weight:800;font-size:18px;color:var(--fin-navy);margin:0;">Financial Tips &amp; Updates</h4>
        </div>
        <a href="{{ $blogsUrl }}" style="font-size:12.5px;font-weight:700;color:var(--fin-navy);">View All <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="fin-insights-grid">
        @foreach(array_slice($blogs, 0, 2) as $bi => $blog)
          <a href="{{ $blogBaseUrl . '/' . ($blog['id'] ?? ($bi + 1)) }}" class="fin-blog-mini">
            <img src="{{ resolveWebsiteBuilderImage($blog['image'] ?? 'assets/website_builder/Templates/Finance/loan_home.jpg') }}" alt="{{ $blog['title'] ?? 'Blog' }}">
            <div class="p-2">
              <div style="font-size:13px;font-weight:700;color:var(--fin-navy);line-height:1.3;">{{ $blog['title'] ?? '' }}</div>
              <div style="font-size:11px;color:var(--fin-muted);margin-top:4px;"><i class="fa-regular fa-clock me-1"></i>{{ $blog['date'] ?? '' }}</div>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </div>
</section>

<!-- 8. FAQ + Subscribe to Newsletter (Image 2) -->
<section class="fin-wrap mb-4">
  <div class="fin-bento-bot">
    <div class="fin-faq-card">
      <div>
        <h4 style="font-weight:800;font-size:20px;color:var(--fin-navy);margin-bottom:2px;">{{ $fd['faq_title'] ?? 'Frequently Asked Questions' }}</h4>
        <p style="font-size:12.5px;color:var(--fin-muted);margin-bottom:12px;">{{ $fd['faq_subtitle'] ?? 'Find answers to common queries' }}</p>
        <div class="d-flex flex-column gap-2" id="finFaqAcc">
          @foreach($faqs as $fi => $faq)
            <div>
              <button type="button" class="fin-faq-btn" data-bs-toggle="collapse" data-bs-target="#finFaq{{ $fi }}">
                <span>{{ $faq['q'] ?? '' }}</span>
                <i class="fa-solid fa-chevron-down ms-2" style="font-size:11px;"></i>
              </button>
              <div id="finFaq{{ $fi }}" class="collapse {{ $fi === 0 ? 'show' : '' }}" data-bs-parent="#finFaqAcc">
                <div class="p-2 small text-muted">{{ $faq['a'] ?? '' }}</div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
      <div class="text-center">
        <img src="{{ resolveWebsiteBuilderImage($fd['faq_image'] ?? 'assets/website_builder/Templates/Finance/faq_man.jpg') }}" alt="FAQ" style="width:100%;max-height:220px;object-fit:cover;border-radius:14px;">
      </div>
    </div>

    <div class="fin-news-banner">
      <div class="d-flex align-items-center gap-2 mb-2">
        <span style="width:36px;height:36px;border-radius:10px;background:rgba(244,196,78,0.2);color:var(--fin-gold);display:inline-flex;align-items:center;justify-content:center;">
          <i class="fa-solid fa-envelope-open-text"></i>
        </span>
        <h4 style="font-weight:800;font-size:21px;margin:0;">{{ $fd['newsletter_title'] ?? 'Subscribe to Our Newsletter' }}</h4>
      </div>
      <p style="font-size:13.5px;color:#CBD5E1;margin:0;">{{ $fd['newsletter_subtitle'] ?? 'Get the latest updates, offers and financial tips.' }}</p>
      <form onsubmit="finNewsletterSubmit(event, this)">
        <div class="fin-news-pill-form">
          <input type="email" name="email" placeholder="Enter your email address" required>
          <button type="submit" class="fin-btn-gold">{{ $fd['newsletter_btn_text'] ?? 'Subscribe' }} <i class="fa-solid fa-arrow-right"></i></button>
        </div>
        <div class="fin-news-msg small mt-2" style="color:var(--fin-gold);display:none;"></div>
      </form>
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
  var finHeroSlides = @json($heroSlides);
  var finHeroIdx = 0;
  var finHeroTimer = null;

  function renderFinHero() {
    var track = document.getElementById('finHeroTrack');
    if (track) track.style.transform = 'translateX(-' + (finHeroIdx * 100) + '%)';
    document.querySelectorAll('#finHeroDots .fin-hero-dot').forEach(function(d, idx) {
      d.classList.toggle('active', idx === finHeroIdx);
    });
    var s = finHeroSlides[finHeroIdx] || {};
    var titleEl = document.getElementById('finHeroTitle');
    var subEl = document.getElementById('finHeroSub');
    if (titleEl && s.title) {
      var parts = String(s.title).split(/\r?\n/);
      titleEl.innerHTML = (parts[0] || '') + '<br><span class="hl-gold">' + (parts[1] || '') + '</span>';
    }
    if (subEl && s.subtitle) subEl.textContent = s.subtitle;
  }
  function moveFinHero(dir) {
    if (!finHeroSlides.length) return;
    finHeroIdx = (finHeroIdx + dir + finHeroSlides.length) % finHeroSlides.length;
    renderFinHero();
    resetFinHeroAuto();
  }
  function goFinHero(idx) {
    finHeroIdx = idx;
    renderFinHero();
    resetFinHeroAuto();
  }
  function resetFinHeroAuto() {
    if (finHeroTimer) clearInterval(finHeroTimer);
    if (finHeroSlides.length > 1) {
      finHeroTimer = setInterval(function() { moveFinHero(1); }, 4500);
    }
  }
  resetFinHeroAuto();

  // Touch swipe support on mobile for hero slider
  (function() {
    var slider = document.getElementById('finHeroSlider');
    if (!slider) return;
    var startX = 0;
    slider.addEventListener('touchstart', function(e) { startX = e.touches[0].clientX; }, { passive: true });
    slider.addEventListener('touchend', function(e) {
      var diff = e.changedTouches[0].clientX - startX;
      if (Math.abs(diff) > 40) moveFinHero(diff < 0 ? 1 : -1);
    }, { passive: true });
  })();

  var finCurrentRate = {{ (float)($emiLoanTypes[0]['rate'] ?? 10.5) }};
  function selectEmiType(btn) {
    document.querySelectorAll('#finEmiTabs .fin-emi-tab').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');
    finCurrentRate = parseFloat(btn.getAttribute('data-rate') || '10.5');
    calcFinEmi();
  }
  function calcFinEmi(scrollToRes) {
    var p = parseFloat(document.getElementById('finEmiAmount')?.value || '500000');
    var years = parseFloat(document.getElementById('finEmiTenure')?.value || '5');
    var n = years * 12;
    var r = (finCurrentRate / 12) / 100;
    var emi = r > 0 ? (p * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1) : (p / n);
    var formatted = Math.round(emi).toLocaleString('en-IN');
    var out = document.getElementById('finEmiOutput');
    if (out) out.textContent = '₹ ' + formatted + ' /-';
  }
  calcFinEmi();

  var finTestimonials = @json(array_values($testimonials));
  var finTestiIdx = 0;
  function renderFinTesti() {
    if (!finTestimonials.length) return;
    var t = finTestimonials[finTestiIdx];
    var av = document.getElementById('finTestiAvatar');
    var qt = document.getElementById('finTestiQuote');
    var nm = document.getElementById('finTestiName');
    var rl = document.getElementById('finTestiRole');
    if (av && t.avatar) av.src = t.avatar;
    if (qt) qt.textContent = '"' + (t.quote || t.comment || '') + '"';
    if (nm) nm.textContent = t.name || '';
    if (rl) rl.textContent = t.role || '';
  }
  function nextFinTesti() {
    if (!finTestimonials.length) return;
    finTestiIdx = (finTestiIdx + 1) % finTestimonials.length;
    renderFinTesti();
  }
  function prevFinTesti() {
    if (!finTestimonials.length) return;
    finTestiIdx = (finTestiIdx - 1 + finTestimonials.length) % finTestimonials.length;
    renderFinTesti();
  }
</script>
@endsection
