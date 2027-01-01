@extends('website_builder.finance_theme.layout')

@section('styles')
<style>
  .fin-wrap { max-width: 1200px; margin: 0 auto; padding: 0 16px; }
  .fin-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 15px;
    font-weight: 800;
    color: #D97706;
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

  /* 1. Full-Background Hero Slider (Mobile-First) */
  .fin-hero {
    position: relative;
    color: #FFFFFF;
    min-height: 340px;
    overflow: hidden;
    background: #071936;
  }
  @media (min-width: 992px) { .fin-hero { min-height: 580px; } }
  .fin-hero-bg-layer {
    position: absolute;
    inset: 0;
    z-index: 1;
  }
  .fin-hero-bg-layer::after {
    content: '';
    position: absolute;
    inset: 0;
    z-index: 2;
    pointer-events: none;
    background: linear-gradient(90deg, rgba(7, 25, 54, 0.94) 0%, rgba(7, 25, 54, 0.78) 54%, rgba(7, 25, 54, 0.08) 100%);
  }
  @media (min-width: 768px) {
    .fin-hero-bg-layer::after {
      background: linear-gradient(90deg, rgba(7, 25, 54, 0.78) 0%, rgba(7, 25, 54, 0.35) 55%, rgba(7, 25, 54, 0.0) 100%);
    }
  }
  .fin-hero-bg-slide {
    position: absolute;
    inset: 0;
    background-image: var(--fin-bg-mobile);
    background-size: cover;
    background-position: center right;
    opacity: 0;
    transform: scale(1.03);
    transition: opacity 0.8s ease, transform 1.2s ease;
  }
  @media (min-width: 768px) {
    .fin-hero-bg-slide {
      background-image: var(--fin-bg-desktop);
      background-position: center right;
    }
  }
  .fin-hero-bg-slide.active {
    opacity: 1;
    transform: scale(1);
  }
  .fin-hero-content-wrap {
    position: relative;
    z-index: 3;
    padding: 28px 18px 58px;
  }
  @media (min-width: 768px) { .fin-hero-content-wrap { padding: 64px 20px 96px; } }
  @media (min-width: 992px) { .fin-hero-content-wrap { padding: 92px 20px 120px; } }
  .fin-hero-left { max-width: 58%; }
  @media (min-width: 768px) { .fin-hero-left { max-width: 600px; } }
  .fin-hero h1 {
    font-size: clamp(20px, 5.2vw, 52px);
    font-weight: 800;
    line-height: 1.12;
    letter-spacing: -0.02em;
    margin-bottom: 10px;
    color: #FFFFFF;
  }
  .fin-hero h1 .hl-gold { color: var(--fin-gold); }
  .fin-hero-sub {
    font-size: 11.5px;
    line-height: 1.45;
    color: #E2E8F0;
    max-width: 520px;
    margin-bottom: 12px;
  }
  @media (min-width: 768px) {
    .fin-hero h1 { margin-bottom: 14px; }
    .fin-hero-sub { font-size: 15.5px; line-height: 1.6; margin-bottom: 18px; }
  }
  .fin-hero-bullets {
    display: flex;
    flex-wrap: wrap;
    gap: 5px 10px;
    margin-bottom: 14px;
  }
  .fin-hero-bullets span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 10.5px;
    font-weight: 600;
    color: #F8FAFC;
  }
  .fin-hero-bullets i { color: var(--fin-gold); font-size: 12px; }
  .fin-hero-actions { display: flex; flex-wrap: nowrap; gap: 8px; align-items: center; }
  @media (max-width: 767px) {
    .fin-hero-actions .fin-btn-gold,
    .fin-hero-actions .fin-btn-outline-white {
      padding: 7px 11px !important;
      font-size: 11px !important;
      white-space: nowrap;
    }
  }
  @media (min-width: 768px) {
    .fin-hero-bullets { gap: 10px 18px; margin-bottom: 24px; }
    .fin-hero-bullets span { font-size: 13.5px; gap: 7px; }
    .fin-hero-bullets i { font-size: 15px; }
    .fin-hero-actions { flex-wrap: wrap; gap: 12px; }
  }
  .fin-btn-outline-white {
    border: 1.5px solid rgba(255,255,255,0.55);
    color: #FFFFFF;
    background: rgba(255,255,255,0.08);
    font-weight: 600;
    font-size: 13.5px;
    padding: 10px 18px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: background 0.2s;
  }
  .fin-btn-outline-white:hover { background: rgba(255,255,255,0.18); color: #fff; }
  .fin-hero-dots {
    position: absolute;
    bottom: 52px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 7px;
    z-index: 4;
    background: rgba(7, 25, 54, 0.55);
    padding: 5px 12px;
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
    top: 45%;
    transform: translateY(-50%);
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: rgba(7, 25, 54, 0.55);
    color: #FFFFFF;
    border: 1px solid rgba(255,255,255,0.28);
    display: none;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 4;
    transition: background 0.2s;
  }
  @media (min-width: 768px) { .fin-hero-arrow { display: inline-flex; } }
  .fin-hero-arrow:hover { background: var(--fin-gold); color: var(--fin-navy-dark); }
  .fin-hero-arrow.prev { left: 16px; }
  .fin-hero-arrow.next { right: 16px; }

  /* 2. Floating 4-Stat Trust Bar */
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
    display: flex;
    flex-wrap: nowrap;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scrollbar-width: none;
    -webkit-overflow-scrolling: touch;
  }
  .fin-stats-bar::-webkit-scrollbar { display: none; }
  .fin-stat-item {
    flex: 0 0 50%;
    min-width: 50%;
    scroll-snap-align: start;
    padding: 14px 10px;
    display: flex;
    align-items: center;
    gap: 9px;
    border-right: 1px solid #F1F5F9;
  }
  .fin-stat-item > div { min-width: 0; flex: 1; }
  @media (min-width: 768px) {
    .fin-stats-bar {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      overflow: hidden;
    }
    .fin-stat-item {
      flex: none;
      min-width: 0;
      padding: 18px 14px;
      gap: 12px;
      border-bottom: 1px solid #F1F5F9;
    }
  }
  .fin-stat-item i {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: var(--fin-soft-blue);
    color: var(--fin-navy);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
  }
  @media (min-width: 768px) {
    .fin-stat-item i { width: 40px; height: 40px; font-size: 17px; border-radius: 11px; }
  }
  .fin-stat-item:nth-child(2) i { background: #FEF3C7; color: #D97706; }
  .fin-stat-val {
    font-weight: 800;
    font-size: 13.5px;
    color: var(--fin-navy);
    line-height: 1.25;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .fin-stat-lbl {
    font-size: 11.5px;
    color: var(--fin-muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  @media (min-width: 768px) {
    .fin-stat-val { font-size: 14.5px; }
    .fin-stat-lbl { font-size: 12.5px; }
  }

  /* 3. About Financia + Why Choose Us Card */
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
  .fin-why-box h4 { font-weight: 800; color: #D97706; font-size: 21px; margin-bottom: 14px; }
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

  /* 4. Existing Our Loan Solutions Grid (2 Columns on Mobile) */
  .fin-loans-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin-bottom: 44px;
  }
  @media (min-width: 768px) { .fin-loans-grid { gap: 18px; } }
  @media (min-width: 992px) { .fin-loans-grid { grid-template-columns: repeat(4, 1fr); } }
  @media (max-width: 575px) {
    .fin-loan-card-grid .fin-loan-img { height: 115px; }
    .fin-loan-card-grid .fin-loan-body { padding: 11px 9px; }
    .fin-loan-card-grid h5 { font-size: 14px !important; }
    .fin-loan-card-grid p { font-size: 11.5px !important; margin-bottom: 10px !important; }
    .fin-loan-card-grid .fin-btn-navy { padding: 8px 10px; font-size: 12px; }
  }
  .fin-loan-card-grid {
    background: #FFFFFF;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid var(--fin-border);
    box-shadow: 0 8px 24px rgba(11, 36, 71, 0.05);
    transition: transform 0.2s, box-shadow 0.2s;
    display: flex;
    flex-direction: column;
  }
  .fin-loan-card-grid:hover { transform: translateY(-4px); box-shadow: 0 16px 32px rgba(11, 36, 71, 0.11); }
  .fin-loan-card-grid .fin-loan-body {
    padding: 16px;
    text-align: center;
    display: flex;
    flex-direction: column;
    flex: 1;
    justify-content: space-between;
  }
  .fin-loan-card-grid .fin-loan-body p { margin-bottom: 14px; }

  /* 3b. New Scrollable Strip Below Hero (Manual + Auto Scroll, No Button) */
  .fin-loans-scroll-wrap {
    position: relative;
    margin-bottom: 44px;
  }
  .fin-loans-slider-stage {
    position: relative;
  }
  .fin-loans-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 5;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 1px solid rgba(11, 36, 71, 0.14);
    background: #FFFFFF;
    color: var(--fin-navy);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 20px rgba(11, 36, 71, 0.14);
    cursor: pointer;
    transition: background 0.2s, color 0.2s, transform 0.2s;
  }
  .fin-loans-nav-btn:hover {
    background: var(--fin-navy);
    color: #FFFFFF;
    transform: translateY(-50%) scale(1.06);
  }
  .fin-loans-nav-btn.prev { left: -14px; }
  .fin-loans-nav-btn.next { right: -14px; }
  @media (max-width: 767px) {
    .fin-loans-nav-btn { width: 34px; height: 34px; font-size: 13px; }
    .fin-loans-nav-btn.prev { left: -4px; }
    .fin-loans-nav-btn.next { right: -4px; }
  }
  .fin-loans-scroll {
    display: flex;
    gap: 12px;
    overflow-x: auto;
    scroll-snap-type: x proximity;
    scrollbar-width: none;
    -ms-overflow-style: none;
    padding: 6px 2px 14px;
    cursor: grab;
    user-select: none;
    -webkit-user-select: none;
  }
  .fin-loans-scroll.is-dragging {
    cursor: grabbing;
    scroll-snap-type: none;
  }
  .fin-hero {
    cursor: grab;
    user-select: none;
    -webkit-user-select: none;
  }
  .fin-hero.is-dragging {
    cursor: grabbing;
  }
  @media (min-width: 768px) { .fin-loans-scroll { gap: 18px; } }
  .fin-loans-scroll::-webkit-scrollbar { display: none; }
  .fin-loan-card {
    flex: 0 0 calc(50% - 6px);
    min-width: calc(50% - 6px);
    scroll-snap-align: start;
    background: #FFFFFF;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid var(--fin-border);
    box-shadow: 0 8px 24px rgba(11, 36, 71, 0.06);
    transition: transform 0.2s, box-shadow 0.2s;
    display: flex;
    flex-direction: column;
    color: inherit;
    text-decoration: none;
  }
  @media (min-width: 768px) {
    .fin-loan-card { flex: 0 0 260px; min-width: 260px; }
  }
  @media (min-width: 992px) {
    .fin-loan-card { flex: 0 0 calc(25% - 14px); min-width: 265px; }
  }
  @media (max-width: 767px) {
    .fin-loan-card .fin-loan-thumb { height: 112px; }
    .fin-loan-card .fin-loan-body { padding: 11px 9px; }
    .fin-loan-card h5 { font-size: 14px !important; }
    .fin-loan-card p { font-size: 11.5px !important; }
  }
  .fin-loan-card:hover { transform: translateY(-4px); box-shadow: 0 16px 32px rgba(11, 36, 71, 0.12); }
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
    justify-content: center;
  }
  .fin-loan-body h4 { font-size: 17px; font-weight: 800; color: var(--fin-navy); margin-bottom: 5px; }
  .fin-loan-body p { font-size: 13px; color: var(--fin-muted); margin-bottom: 0; }

  /* 5. 4th Reference Layout: EMI Calculator (left) + Why Choose Financia (mid) + Financial Freedom (right) */
  .fin-bento-top {
    display: grid;
    grid-template-columns: 1fr;
    gap: 18px;
    margin-bottom: 24px;
  }
  @media (min-width: 992px) {
    .fin-bento-top { grid-template-columns: 1.45fr 1.1fr 0.72fr; align-items: stretch; }
  }
  .fin-emi-card {
    background-color: #092042;
    background-size: 155px auto;
    background-repeat: no-repeat;
    background-position: top 8px right -8px;
    color: #FFFFFF;
    border-radius: 20px;
    padding: 20px;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 295px;
  }
  .fin-emi-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(9, 32, 66, 0.94) 0%, rgba(9, 32, 66, 0.80) 56%, rgba(9, 32, 66, 0.25) 100%);
    z-index: 1;
    pointer-events: none;
  }
  @media (min-width: 768px) {
    .fin-emi-card {
      background-size: cover;
      background-position: right center;
      padding: 24px;
    }
    .fin-emi-card::before {
      background: linear-gradient(90deg, rgba(9, 32, 66, 0.86) 0%, rgba(9, 32, 66, 0.45) 55%, rgba(9, 32, 66, 0.08) 100%);
    }
  }
  .fin-emi-inner { position: relative; z-index: 2; max-width: 100%; }
  .fin-emi-tabs {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 6px;
    background: rgba(255,255,255,0.12);
    padding: 4px;
    border-radius: 10px;
    margin-bottom: 12px;
  }
  .fin-emi-tab {
    border: none;
    background: transparent;
    color: #E2E8F0;
    font-size: 12px;
    font-weight: 700;
    padding: 5px 11px;
    border-radius: 7px;
    cursor: pointer;
    transition: all 0.18s;
  }
  .fin-emi-tab.active { background: var(--fin-gold); color: var(--fin-navy-dark); }
  .fin-emi-controls {
    display: grid;
    grid-template-columns: 1fr;
    gap: 12px;
    align-items: end;
  }
  @media (min-width: 576px) {
    .fin-emi-controls { grid-template-columns: 1.2fr 0.85fr; }
  }
  .fin-emi-inputs {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
  }
  .fin-emi-field label { font-size: 11.5px; color: #E2E8F0; font-weight: 600; display: block; margin-bottom: 4px; }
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
    background: rgba(7, 25, 54, 0.72);
    border: 1px solid rgba(255,255,255,0.22);
    border-radius: 12px;
    padding: 12px 10px;
    text-align: center;
    backdrop-filter: blur(4px);
  }
  .fin-emi-val { font-size: 23px; font-weight: 800; color: var(--fin-gold); line-height: 1.15; }

  .fin-growth-card {
    background: #FFFFFF;
    border-radius: 20px;
    padding: 22px 18px;
    border: 1px solid var(--fin-border);
    box-shadow: 0 8px 24px rgba(11,36,71,0.05);
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .fin-growth-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-top: 14px;
  }
  @media (min-width: 576px) { .fin-growth-grid { grid-template-columns: repeat(3, 1fr); } }
  .fin-growth-tile {
    background: #F4F7FB;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 12px 8px;
    text-align: center;
  }
  .fin-growth-ico,
  .fin-growth-ico i {
    color: #FFFFFF !important;
  }
  .fin-growth-ico {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: var(--fin-navy);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    margin-bottom: 7px;
  }
  .fin-growth-tile > span:not(.fin-growth-ico) { font-size: 12px; font-weight: 700; color: var(--fin-navy); line-height: 1.25; display: block; }

  .fin-offer-card {
    background-color: #071936;
    background-size: cover;
    background-position: bottom center;
    color: #FFFFFF;
    border-radius: 20px;
    padding: 22px 18px;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    position: relative;
    overflow: hidden;
    min-height: 260px;
  }

  /* 6. 4th Reference Full-Width Simple Steps Banner + Connecting Line Animations */
  .fin-workflow-banner {
    background: linear-gradient(180deg, #EAF2FD 0%, #F4F8FE 100%);
    border-radius: 20px;
    padding: 28px 20px;
    border: 1px solid #D9E6FA;
    margin-bottom: 24px;
    overflow: hidden;
  }
  .fin-workflow-row {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0;
    margin-top: 24px;
    position: relative;
  }
  @media (min-width: 992px) {
    .fin-workflow-row {
      display: grid;
      grid-template-columns: 1fr 72px 1fr 72px 1fr 72px 1fr;
      gap: 6px;
      align-items: start;
    }
  }
  /* Step-by-step hide-to-visible connecting line & element animation (no dot) */
  .fin-step-connector {
    position: relative;
    width: 4px;
    height: 48px;
    margin: 4px auto;
    background: transparent;
    border-radius: 999px;
    overflow: visible;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .fin-step-connector::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 999px;
    background: linear-gradient(180deg, var(--fin-navy) 0%, var(--fin-gold) 100%);
    transform-origin: top center;
    transform: scaleY(0);
    opacity: 0;
    transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.35s ease;
  }
  .fin-workflow-banner.is-visible .fin-step-connector::after {
    transform: scaleY(1);
    opacity: 1;
  }
  .fin-step-connector i {
    position: relative;
    z-index: 4;
    width: 26px;
    height: 26px;
    min-width: 26px;
    aspect-ratio: 1 / 1;
    border-radius: 50%;
    background: #FFFFFF;
    border: 2px solid var(--fin-gold);
    color: var(--fin-navy);
    font-size: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(11, 36, 71, 0.16);
    transform: rotate(90deg) scale(0.4);
    opacity: 0;
    transition: opacity 0.4s ease, transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
  }
  .fin-workflow-banner.is-visible .fin-step-connector i {
    opacity: 1;
    transform: rotate(90deg) scale(1);
  }
  /* Laptop horizontal connecting line + arrow */
  @media (min-width: 992px) {
    .fin-step-connector {
      width: 100%;
      height: 4px;
      margin: 34px 0 0 0;
      overflow: visible;
    }
    .fin-step-connector::after {
      background: linear-gradient(90deg, var(--fin-navy) 0%, var(--fin-gold) 100%);
      transform-origin: left center;
      transform: scaleX(0);
    }
    .fin-workflow-banner.is-visible .fin-step-connector::after {
      transform: scaleX(1);
    }
    .fin-step-connector i {
      width: 26px;
      height: 26px;
      border-color: var(--fin-gold);
      font-size: 11px;
      transform: scale(0.4);
    }
    .fin-workflow-banner.is-visible .fin-step-connector i {
      opacity: 1;
      transform: scale(1);
    }
  }
  .fin-workflow-banner.is-visible .fin-step-item.step-1 { transition-delay: 0.05s; }
  .fin-workflow-banner.is-visible .fin-step-connector.conn-1::after,
  .fin-workflow-banner.is-visible .fin-step-connector.conn-1 i { transition-delay: 0.35s; }
  .fin-workflow-banner.is-visible .fin-step-item.step-2 { transition-delay: 0.65s; }
  .fin-workflow-banner.is-visible .fin-step-connector.conn-2::after,
  .fin-workflow-banner.is-visible .fin-step-connector.conn-2 i { transition-delay: 0.95s; }
  .fin-workflow-banner.is-visible .fin-step-item.step-3 { transition-delay: 1.25s; }
  .fin-workflow-banner.is-visible .fin-step-connector.conn-3::after,
  .fin-workflow-banner.is-visible .fin-step-connector.conn-3 i { transition-delay: 1.55s; }
  .fin-workflow-banner.is-visible .fin-step-item.step-4 { transition-delay: 1.85s; }

  .fin-step-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 8px;
    opacity: 0;
    transform: translateY(24px);
    transition: opacity 0.55s cubic-bezier(0.22, 1, 0.36, 1), transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
  }
  .fin-workflow-banner.is-visible .fin-step-item {
    opacity: 1;
    transform: translateY(0);
  }

  /* Scroll-triggered reveal animation (hidden to visible on scroll) */
  .fin-reveal {
    opacity: 0;
    transform: translateY(26px);
    transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    will-change: opacity, transform;
  }
  .fin-reveal.is-visible {
    opacity: 1;
    transform: translateY(0);
  }
  @media (prefers-reduced-motion: reduce) {
    .fin-reveal, .fin-step-item, .fin-step-connector::after, .fin-step-connector i {
      opacity: 1 !important;
      transform: none !important;
      transition: none !important;
    }
  }
  .fin-step-head {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
  }
  .fin-step-num {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: var(--fin-navy);
    color: #FFFFFF;
    font-size: 12px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .fin-step-ico {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #FFFFFF;
    color: var(--fin-navy);
    box-shadow: 0 6px 18px rgba(11, 36, 71, 0.1);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
  }

  /* 7. Testimonials + Our Impact + Latest Insights */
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
    display: flex;
    flex-wrap: nowrap;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scrollbar-width: none;
    gap: 12px;
    margin-top: 12px;
    -webkit-overflow-scrolling: touch;
  }
  .fin-insights-grid::-webkit-scrollbar { display: none; }
  .fin-blog-mini {
    flex: 0 0 100%;
    min-width: 100%;
    scroll-snap-align: start;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    overflow: hidden;
    background: #F8FAFC;
    transition: transform 0.18s;
  }
  @media (min-width: 576px) {
    .fin-blog-mini { flex: 0 0 calc(50% - 6px); min-width: calc(50% - 6px); }
  }
  .fin-blog-mini:hover { transform: translateY(-2px); }
  .fin-blog-mini img { width: 100%; height: 115px; object-fit: cover; display: block; }
  .fin-cta-btn-row {
    display: flex;
    flex-wrap: nowrap;
    gap: 8px;
    align-items: center;
  }
  .fin-cta-btn-row .fin-btn-gold,
  .fin-cta-btn-row .fin-btn-outline-white {
    flex: 1;
    justify-content: center;
    white-space: nowrap;
    padding: 10px 10px;
    font-size: 12.5px;
  }
  @media (min-width: 576px) {
    .fin-cta-btn-row .fin-btn-gold,
    .fin-cta-btn-row .fin-btn-outline-white {
      flex: 0 0 auto;
      padding: 11px 18px;
      font-size: 13.5px;
    }
  }

  /* 8. FAQ + Newsletter Bottom Row */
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
    border-radius: 12px;
    padding: 11px 14px;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--fin-navy);
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
  }
  .fin-faq-btn:hover { border-color: #CBD5E1; background: #FFFFFF; }
  .fin-faq-btn[aria-expanded="true"] {
    background: #FFFFFF;
    border-color: var(--fin-gold);
    box-shadow: 0 6px 16px rgba(11, 36, 71, 0.06);
  }
  .fin-faq-btn i {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #EBF3FE;
    color: var(--fin-navy);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    flex-shrink: 0;
    transition: transform 0.25s ease, background 0.25s ease, color 0.25s ease;
  }
  .fin-faq-btn[aria-expanded="true"] i {
    transform: rotate(180deg);
    background: var(--fin-gold);
    color: var(--fin-navy-dark);
  }
  /* Trusted Partners Bar */
  .fin-partners-strip {
    background: #FFFFFF;
    border-radius: 18px;
    border: 1px solid var(--fin-border);
    box-shadow: 0 10px 28px rgba(11, 36, 71, 0.06);
    display: grid;
    grid-template-columns: 1fr;
    overflow: hidden;
    margin-bottom: 24px;
  }
  @media (min-width: 992px) {
    .fin-partners-strip { grid-template-columns: 1.85fr 0.75fr; align-items: stretch; }
  }
  .fin-partners-left {
    padding: 18px 16px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
    overflow: hidden;
  }
  @media (min-width: 992px) {
    .fin-partners-left {
      padding: 18px 20px;
      flex-direction: row;
      align-items: center;
      gap: 18px;
    }
  }
  .fin-partners-logos {
    display: flex;
    flex-wrap: nowrap;
    overflow-x: auto;
    scrollbar-width: none;
    gap: 12px;
    align-items: center;
    width: 100%;
    flex: 1;
    min-width: 0;
  }
  .fin-partners-logos::-webkit-scrollbar { display: none; }
  .fin-partners-track {
    display: flex;
    flex-wrap: nowrap;
    gap: 12px;
    align-items: center;
    width: max-content;
    animation: finPartnerSlide 18s linear infinite;
  }
  .fin-partners-logos:hover .fin-partners-track { animation-play-state: paused; }
  @keyframes finPartnerSlide {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
  }
  @media (min-width: 992px) {
    .fin-partners-track { animation: none; width: auto; }
    .fin-partner-dup { display: none !important; }
  }
  .fin-partner-pill {
    flex: 0 0 auto;
    padding: 8px 14px;
    border-radius: 10px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    font-weight: 800;
    font-size: 12.5px;
    letter-spacing: 0.02em;
    color: var(--fin-navy);
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
  }
  .fin-partners-trust {
    background: linear-gradient(135deg, #071936 0%, #123468 100%);
    color: #FFFFFF;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .fin-partners-trust-ico {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: rgba(244, 196, 78, 0.16);
    border: 1px solid rgba(244, 196, 78, 0.45);
    color: var(--fin-gold);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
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
  $finDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createFinanceDefaultInstance()->finance_data;
  $fdRaw = \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->finance_data ?? []);
  $fd = array_merge($finDefaults, $fdRaw);
  foreach (['loan_solutions', 'why_choose_card_items', 'emi_loan_types', 'growth_features', 'workflow_steps', 'impact_stats', 'trusted_partners', 'faqs'] as $arrKey) {
      if (empty($fd[$arrKey]) || !is_array($fd[$arrKey])) {
          $fd[$arrKey] = $finDefaults[$arrKey] ?? [];
      }
  }
  $defaultTrustStats = [
      ['icon' => 'fa-shield-halved', 'number' => 'Trusted by', 'label' => '5M+ Customers'],
      ['icon' => 'fa-star', 'number' => '4.8/5', 'label' => 'Customer Rating'],
      ['icon' => 'fa-handshake', 'number' => '15+ Years', 'label' => 'of Excellence'],
      ['icon' => 'fa-landmark', 'number' => '100+ Branches', 'label' => 'Across India'],
  ];
  $rawStats = is_array($agency->stats_data ?? null) ? array_values($agency->stats_data) : [];
  $stats = [];
  for ($si = 0; $si < 4; $si++) {
      $item = $rawStats[$si] ?? null;
      if (is_array($item) && (!empty($item['number']) || !empty($item['label']))) {
          $stats[] = $item;
      } else {
          $stats[] = $defaultTrustStats[$si];
      }
  }
  $loans = $fd['loan_solutions'] ?? [];
  $extraDefaultLoans = [
      [
          'slug' => 'education-loan',
          'title' => 'Education Loan',
          'subtitle' => 'Fund higher studies in India or abroad',
          'icon' => 'fa-graduation-cap',
          'image' => 'assets/website_builder/Templates/Finance/about_building.jpg',
          'btn_text' => 'Apply Now',
          'rate' => '8.25% p.a.',
          'max_tenure' => 'Up to 15 Years',
          'max_amount' => '₹1.5 Crore',
          'approval_time' => 'Within 48 Hours',
      ],
      [
          'slug' => 'gold-loan',
          'title' => 'Gold Loan',
          'subtitle' => 'Quick cash with minimal paperwork',
          'icon' => 'fa-coins',
          'image' => 'assets/website_builder/Templates/Finance/offer_money_bag.jpg',
          'btn_text' => 'Apply Now',
          'rate' => '7.90% p.a.',
          'max_tenure' => 'Up to 3 Years',
          'max_amount' => '₹50 Lakhs',
          'approval_time' => 'Within 30 Mins',
      ],
      [
          'slug' => 'property-loan',
          'title' => 'Loan Against Property',
          'subtitle' => 'High-value secured loans at low rates',
          'icon' => 'fa-building',
          'image' => 'assets/website_builder/Templates/Finance/Modern Villa Blue Gradient Banner.png',
          'btn_text' => 'Apply Now',
          'rate' => '8.95% p.a.',
          'max_tenure' => 'Up to 20 Years',
          'max_amount' => '₹10 Crore',
          'approval_time' => 'Within 72 Hours',
      ],
      [
          'slug' => 'two-wheeler-loan',
          'title' => 'Two-Wheeler Loan',
          'subtitle' => 'Instant approval with low down payment',
          'icon' => 'fa-motorcycle',
          'image' => 'assets/website_builder/Templates/Finance/loan_car.png',
          'btn_text' => 'Apply Now',
          'rate' => '9.99% p.a.',
          'max_tenure' => 'Up to 5 Years',
          'max_amount' => '₹5 Lakhs',
          'approval_time' => 'Instant Approval',
      ],
  ];
  $heroServices = !empty($fd['hero_loan_services']) ? array_values($fd['hero_loan_services']) : array_values($loans);
  $existingHeroSlugs = array_map(function($item) {
      return strtolower(trim($item['slug'] ?? \Illuminate\Support\Str::slug($item['title'] ?? '')));
  }, $heroServices);
  foreach ($extraDefaultLoans as $extraLoan) {
      if (count($heroServices) >= 8) break;
      if (!in_array(strtolower($extraLoan['slug']), $existingHeroSlugs, true)) {
          $heroServices[] = $extraLoan;
      }
  }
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
  $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
  $baseSub = !empty($subdomain) ? $subdomain : null;
  $blogsUrl = $isCustomDom ? url('/blogs') : ($baseSub ? route('website-builder.subdomain.blogs', ['subdomain' => $baseSub]) : route('website-builder.templates.finance.blogs'));
  $aboutUrl = $isCustomDom ? url('/about') : ($baseSub ? route('website-builder.subdomain.about', ['subdomain' => $baseSub]) : route('website-builder.templates.finance.about'));
  $blogBaseUrl = $isCustomDom ? url('/blog') : ($baseSub ? url('/website-builder/' . $baseSub . '/blog') : url('/templates/finance/blog'));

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

<!-- 1. Full-Background Hero Slider -->
<section class="fin-hero" id="finHeroSlider">
  <div class="fin-hero-bg-layer">
    @foreach($heroSlides as $sIdx => $slide)
      @php
        $desktopPath = $slide['image'] ?? 'assets/website_builder/Templates/Finance/Blue Home Showcase Banner.png';
        $desktopBg = str_replace(' ', '%20', resolveWebsiteBuilderImage($desktopPath));
        $customMob = !empty($slide['mobile_image']) ? $slide['mobile_image'] : ($fd['hero_mobile_image'] ?? null);
        $mobileImgRaw = \App\Models\WebsiteBuilder\WbAgencySetting::resolveMobileHeroImage($desktopPath, $customMob);
        $mobileBg = str_replace(' ', '%20', resolveWebsiteBuilderImage($mobileImgRaw));
      @endphp
      <div class="fin-hero-bg-slide {{ $sIdx === 0 ? 'active' : '' }}"
           style="--fin-bg-desktop: url('{{ $desktopBg }}'); --fin-bg-mobile: url('{{ $mobileBg }}');"></div>
    @endforeach
  </div>

  <div class="fin-wrap fin-hero-content-wrap">
    <div class="fin-hero-left">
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
</section>

<!-- 2. Floating 4-Stat Trust Bar -->
<div class="fin-wrap fin-stats-bar-wrap">
  <div class="fin-stats-bar" id="finStatsBar">
    @foreach(array_slice($stats, 0, 4) as $st)
      @php
        $stIcon = $st['icon'] ?? 'fa-shield-halved';
        if ($stIcon === 'fa-shield-check') $stIcon = 'fa-shield-halved';
      @endphp
      <div class="fin-stat-item">
        <i class="fa-solid {{ $stIcon }}"></i>
        <div>
          <div class="fin-stat-val">{{ $st['number'] ?? '' }}</div>
          <div class="fin-stat-lbl">{{ $st['label'] ?? '' }}</div>
        </div>
      </div>
    @endforeach
  </div>
</div>

<!-- 3. New Scrollable Financial Services Strip Below Hero (Auto + Manual Scroll, Clickable Cards, No Know More Button) -->
<section class="fin-wrap fin-loans-scroll-wrap">
  <div class="text-center mb-3">
    <div class="fin-eyebrow">{{ $fd['services_strip_badge'] ?? 'Our Loan Services' }}</div>
    <h2 style="font-weight:800;font-size:clamp(24px,3.5vw,32px);color:var(--fin-navy);">
      Choose the Right Loan for Your Life Goals
    </h2>
  </div>
  <div class="fin-loans-slider-stage">
    <button type="button" class="fin-loans-nav-btn prev" aria-label="Previous loan solutions" onclick="scrollFinLoans(-1)">
      <i class="fa-solid fa-chevron-left"></i>
    </button>
    <div class="fin-loans-scroll" id="finLoansScroll">
      @foreach($heroServices as $loan)
        @php
          $loanSlug = $loan['slug'] ?? \Illuminate\Support\Str::slug($loan['title'] ?? 'home-loan');
          $loanDetailUrl = route('website-builder.templates.finance.loan', ['slug' => $loanSlug]);
        @endphp
        <a href="{{ $loanDetailUrl }}" class="fin-loan-card" draggable="false">
          <div class="fin-loan-thumb">
            <span class="fin-loan-icon-badge"><i class="fa-solid {{ $loan['icon'] ?? 'fa-landmark' }}"></i></span>
            <img src="{{ resolveWebsiteBuilderImage($loan['image'] ?? 'assets/website_builder/Templates/Finance/loan_home.jpg') }}" alt="{{ $loan['title'] ?? 'Loan' }}" draggable="false">
          </div>
          <div class="fin-loan-body">
            <h4>{{ $loan['title'] ?? 'Loan' }}</h4>
            <p>{{ $loan['subtitle'] ?? '' }}</p>
          </div>
        </a>
      @endforeach
    </div>
    <button type="button" class="fin-loans-nav-btn next" aria-label="Next loan solutions" onclick="scrollFinLoans(1)">
      <i class="fa-solid fa-chevron-right"></i>
    </button>
  </div>
</section>

<!-- 4. About Financia + Why Choose Us Card -->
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
        @php
          $wiIcon = $wi['icon'] ?? 'fa-check';
          if ($wiIcon === 'fa-file-check') $wiIcon = 'fa-file-shield';
        @endphp
        <div class="fin-why-item">
          <i class="fa-solid {{ $wiIcon }}"></i>
          <span>{{ $wi['title'] ?? '' }}</span>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- 5. Our Loan Solutions Grid (With Apply Button, Isolated Input) -->
<section class="fin-wrap" id="loans">
  <div class="text-center mb-4">
    <div class="fin-eyebrow">{{ $agency->services_badge ?? 'Our Loan Solutions' }}</div>
    <h2 style="font-weight:800;font-size:clamp(24px,3.5vw,32px);color:var(--fin-navy);">
      {{ $agency->services_title ?? 'Find the Perfect Loan for Your Needs' }}
    </h2>
  </div>
  <div class="fin-loans-grid">
    @foreach($loans as $loan)
      @php
        $loanSlug = $loan['slug'] ?? \Illuminate\Support\Str::slug($loan['title'] ?? 'home-loan');
        $loanDetailUrl = route('website-builder.templates.finance.loan', ['slug' => $loanSlug]);
      @endphp
      <div class="fin-loan-card-grid">
        <div class="fin-loan-thumb">
          <span class="fin-loan-icon-badge"><i class="fa-solid {{ $loan['icon'] ?? 'fa-landmark' }}"></i></span>
          <a href="{{ $loanDetailUrl }}">
            <img src="{{ resolveWebsiteBuilderImage($loan['image'] ?? 'assets/website_builder/Templates/Finance/loan_home.jpg') }}" alt="{{ $loan['title'] ?? 'Loan' }}">
          </a>
        </div>
        <div class="fin-loan-body">
          <div>
            <h4>{{ $loan['title'] ?? 'Loan' }}</h4>
            <p>{{ $loan['subtitle'] ?? '' }}</p>
          </div>
          <a href="{{ $loanDetailUrl }}" class="fin-btn-navy w-100">
            {{ $loan['btn_text'] ?? 'Apply Now' }} <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
    @endforeach
  </div>
</section>

<!-- 5. 4th Reference Bento Row: EMI Calculator + Why Choose Financia + Financial Freedom -->
<section class="fin-wrap" id="emi-calculator">
  <div class="fin-bento-top">
    <!-- EMI Calculator (Direct Background Image, No Extra Overlay/Corner Thumb) -->
    <div class="fin-emi-card" style="background-image: url('{{ $emiBgUrl }}');">
      <div class="fin-emi-inner">
        <span class="fin-pill-badge" style="background:var(--fin-gold);color:var(--fin-navy-dark);">
          {{ $fd['emi_badge'] ?? 'EMI Calculator' }}
        </span>
        <h3 style="font-weight:800;font-size:clamp(22px,2.5vw,27px);line-height:1.18;margin-bottom:4px;">
          {!! nl2br(e($fd['emi_title'] ?? "Calculate Your EMI\nin Seconds")) !!}
        </h3>
        <p style="font-size:13px;color:#E2E8F0;margin-bottom:12px;">{{ $fd['emi_subtitle'] ?? 'Plan better. Borrow smarter.' }}</p>

        <div class="fin-emi-tabs" id="finEmiTabs">
          @foreach($emiLoanTypes as $idx => $elt)
            <button type="button" class="fin-emi-tab {{ $idx === 0 ? 'active' : '' }}" data-rate="{{ $elt['rate'] ?? 10.5 }}" onclick="selectEmiType(this)">
              {{ $elt['label'] ?? 'Loan' }}
            </button>
          @endforeach
        </div>

        <div class="fin-emi-controls">
          @php
            $emiAmounts = !empty($fd['emi_amounts']) && is_array($fd['emi_amounts']) ? $fd['emi_amounts'] : [100000, 300000, 500000, 1000000, 2500000, 5000000];
            $emiTenures = !empty($fd['emi_tenures']) && is_array($fd['emi_tenures']) ? $fd['emi_tenures'] : [1, 2, 3, 5, 10, 15, 20];
          @endphp
          <div>
            <div class="fin-emi-inputs">
              <div class="fin-emi-field">
                <label>Loan Amount (₹)</label>
                <select id="finEmiAmount" onchange="calcFinEmi()">
                  @foreach($emiAmounts as $ai => $amt)
                    <option value="{{ $amt }}" {{ ($amt == 500000 || ($ai === 0 && !in_array(500000, $emiAmounts))) ? 'selected' : '' }}>
                      {{ number_format((int)$amt) }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="fin-emi-field">
                <label>Loan Tenure (Years)</label>
                <select id="finEmiTenure" onchange="calcFinEmi()">
                  @foreach($emiTenures as $ti => $yr)
                    <option value="{{ $yr }}" {{ ($yr == 5 || ($ti === 0 && !in_array(5, $emiTenures))) ? 'selected' : '' }}>
                      {{ $yr }} {{ (int)$yr === 1 ? 'Year' : 'Years' }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>
            <button type="button" class="fin-btn-gold w-100 mt-3" onclick="calcFinEmi(true)">
              {{ $fd['emi_btn_text'] ?? 'Calculate EMI' }} <i class="fa-solid fa-arrow-right"></i>
            </button>
          </div>

          <div class="fin-emi-result-box">
            <div style="font-size:11.5px;color:#E2E8F0;">Your Monthly EMI</div>
            <div class="fin-emi-val" id="finEmiOutput">₹ 10,747 /-</div>
            <div style="font-size:11px;color:#CBD5E1;">(Approximate Value)</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Why Choose Financia? Your Growth, Our Commitment -->
    <div class="fin-growth-card">
      <div class="text-center">
        <div class="fin-eyebrow mb-1">{{ $fd['growth_badge'] ?? 'Why Choose Financia?' }}</div>
        <h3 style="font-weight:800;font-size:20px;color:var(--fin-navy);margin:0;">Your Growth, Our Commitment</h3>
      </div>
      <div class="fin-growth-grid">
        @foreach($growthFeatures as $gf)
          <div class="fin-growth-tile">
            <span class="fin-growth-ico"><i class="fa-solid {{ $gf['icon'] ?? 'fa-check' }}"></i></span>
            <span>{{ $gf['title'] ?? '' }}</span>
          </div>
        @endforeach
      </div>
    </div>

    <!-- Financial Freedom Card (Direct Background Image, No Extra Overlay/Corner Thumb) -->
    <div class="fin-offer-card" style="background-image: url('{{ $offerBgUrl }}');">
      <div>
        <h4 style="font-weight:800;font-size:19px;line-height:1.25;margin-bottom:4px;">Financial Freedom</h4>
        <p style="font-size:12.5px;color:#E2E8F0;margin-bottom:14px;">is Closer Than You Think!</p>
        <button type="button" class="fin-btn-gold" style="padding:8px 14px;font-size:12.5px;" onclick="openFinLoanModal('Personal Loan', '5,00,000', '3 Years')">
          {{ $fd['offer_btn_text'] ?? 'Apply Now' }} <i class="fa-solid fa-arrow-right"></i>
        </button>
      </div>
    </div>
  </div>
</section>

<!-- 6. 4th Reference Full-Width Simple Steps Banner -->
<section class="fin-wrap" id="how-it-works">
  <div class="fin-workflow-banner fin-reveal">
    <div class="text-center">
      <h2 style="font-weight:800;font-size:clamp(21px,3vw,26px);color:var(--fin-navy);margin:0;">
        {{ $fd['workflow_title'] ?? 'Simple Steps to Get Your Loan' }}
      </h2>
    </div>
    <div class="fin-workflow-row">
      @foreach($workflowSteps as $idx => $step)
        @if($idx > 0)
          <div class="fin-step-connector conn-{{ $idx }}"><i class="fa-solid fa-arrow-right"></i></div>
        @endif
        <div class="fin-step-item step-{{ $idx + 1 }}">
          <div class="fin-step-head">
            <span class="fin-step-num">{{ $idx + 1 }}</span>
            <span class="fin-step-ico"><i class="fa-solid {{ $step['icon'] ?? 'fa-check' }}"></i></span>
          </div>
          <div style="font-size:13.5px;font-weight:700;color:var(--fin-navy);max-width:160px;">{{ $step['title'] ?? '' }}</div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- 7. Testimonials + Our Impact + Latest Insights -->
<section class="fin-wrap fin-reveal">
  <div class="fin-bento-mid">
    <div class="fin-testi-card">
      <div>
        <h4 style="font-weight:800;font-size:20px;margin-bottom:2px;">Real People. Real Success.</h4>
        <p style="font-size:12.5px;color:#CBD5E1;margin-bottom:16px;">Hear from our happy customers</p>
      </div>
      @php
        $firstTesti = $testimonials[0] ?? null;
        $firstRating = $firstTesti ? max(1, min(5, (int)($firstTesti['rating'] ?? 5))) : 5;
        $firstAvatar = $firstTesti ? resolveWebsiteBuilderImage($firstTesti['image'] ?? ($firstTesti['avatar'] ?? ''), 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=300') : '';
      @endphp
      <div id="finTestiBox" class="d-flex align-items-center gap-3">
        @if($firstTesti)
          <img id="finTestiAvatar" src="{{ $firstAvatar }}" alt="Customer" style="width:68px;height:68px;border-radius:50%;object-fit:cover;border:2px solid var(--fin-gold);flex-shrink:0;">
          <div>
            <p id="finTestiQuote" style="font-size:13px;line-height:1.5;font-style:italic;margin-bottom:8px;">"{{ $firstTesti['quote'] ?? $firstTesti['comment'] ?? '' }}"</p>
            <div id="finTestiName" style="font-weight:700;font-size:13.5px;">{{ $firstTesti['name'] ?? '' }}</div>
            <div id="finTestiRole" style="font-size:11.5px;color:#CBD5E1;">{{ $firstTesti['role'] ?? '' }}</div>
            <div id="finTestiStars" style="color:var(--fin-gold);font-size:12px;margin-top:4px;">{{ str_repeat('★', $firstRating) . str_repeat('☆', 5 - $firstRating) }}</div>
          </div>
        @endif
      </div>
      <div class="d-flex justify-content-end gap-2 mt-3">
        <button type="button" class="btn btn-sm btn-outline-light rounded-circle" onclick="prevFinTesti()" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
        <button type="button" class="btn btn-sm btn-outline-light rounded-circle" onclick="nextFinTesti()" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
      </div>
    </div>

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

    <div class="fin-insights-card">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div style="font-size:12px;font-weight:700;color:#D97706;">Latest Insights</div>
          <h4 style="font-weight:800;font-size:18px;color:var(--fin-navy);margin:0;">Financial Tips &amp; Updates</h4>
        </div>
        <a href="{{ $blogsUrl }}" style="font-size:12.5px;font-weight:700;color:var(--fin-navy);">View All <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="fin-insights-grid" id="finInsightsTrack">
        @foreach($blogs as $bi => $blog)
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

<!-- 7b. Our Trusted Partners + Trust Badge Strip -->
@php
  $partnersList = !empty($fd['trusted_partners']) && is_array($fd['trusted_partners']) ? $fd['trusted_partners'] : [
      ['name' => 'BAJAJ FINANCE', 'icon' => 'fa-building-columns'],
      ['name' => 'HDFC BANK', 'icon' => 'fa-landmark'],
      ['name' => 'ICICI BANK', 'icon' => 'fa-shield-halved'],
      ['name' => 'kotak', 'icon' => 'fa-coins'],
      ['name' => 'SBI', 'icon' => 'fa-circle-dot'],
  ];
@endphp
<section class="fin-wrap fin-reveal">
  <div class="fin-partners-strip">
    <div class="fin-partners-left">
      <div style="font-weight:800;font-size:15px;color:#D97706;white-space:nowrap;">{{ $fd['partners_title'] ?? 'Our Trusted Partners' }}</div>
      <div class="fin-partners-logos">
        <div class="fin-partners-track">
          @foreach($partnersList as $pt)
            <span class="fin-partner-pill">
              @if(!empty($pt['image']))
                <img src="{{ resolveWebsiteBuilderImage($pt['image']) }}" alt="{{ $pt['name'] ?? '' }}" style="height:26px;width:auto;max-width:120px;object-fit:contain;">
              @else
                <i class="fa-solid {{ $pt['icon'] ?? 'fa-landmark' }}"></i>
                {{ $pt['name'] ?? '' }}
              @endif
            </span>
          @endforeach
          @foreach($partnersList as $pt)
            <span class="fin-partner-pill fin-partner-dup" aria-hidden="true">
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
    <div class="fin-partners-trust">
      <span class="fin-partners-trust-ico"><i class="fa-solid fa-shield-halved"></i></span>
      <div>
        <div style="font-weight:800;font-size:14px;color:#FFFFFF;">{{ $fd['partners_trust_title'] ?? 'Secure. Reliable. Always.' }}</div>
        <div style="font-size:11.5px;color:#CBD5E1;">{{ $fd['partners_trust_subtitle'] ?? 'Your trust is our biggest asset.' }}</div>
      </div>
    </div>
  </div>
</section>

<!-- 8. FAQ + Instant Financial Consultation CTA Card -->
<section class="fin-wrap mb-4 fin-reveal">
  <div class="fin-bento-bot">
    <div class="fin-faq-card">
      <div>
        <h4 style="font-weight:800;font-size:20px;color:#D97706;margin-bottom:2px;">{{ $fd['faq_title'] ?? 'Frequently Asked Questions' }}</h4>
        <p style="font-size:12.5px;color:var(--fin-muted);margin-bottom:12px;">{{ $fd['faq_subtitle'] ?? 'Find answers to common queries' }}</p>
        <div class="d-flex flex-column gap-2" id="finFaqAcc">
          @foreach($faqs as $fi => $faq)
            <div>
              <button type="button" class="fin-faq-btn" data-bs-toggle="collapse" data-bs-target="#finFaq{{ $fi }}" aria-expanded="{{ $fi === 0 ? 'true' : 'false' }}">
                <span>{{ $faq['q'] ?? '' }}</span>
                <i class="fa-solid fa-chevron-down ms-2"></i>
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

    @php
      $ctaContactUrl = $isCustomDom ? url('/contact') : ($baseSub ? route('website-builder.subdomain.contact', ['subdomain' => $baseSub]) : route('website-builder.templates.finance.contact'));
    @endphp
    <div class="fin-news-banner">
      <div class="d-flex align-items-center gap-2 mb-2">
        <span style="width:38px;height:38px;border-radius:10px;background:rgba(244,196,78,0.2);color:var(--fin-gold);display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">
          <i class="fa-solid fa-headset"></i>
        </span>
        <h4 style="font-weight:800;font-size:21px;margin:0;">{{ $fd['cta_card_title'] ?? 'Need Personalized Loan Advice?' }}</h4>
      </div>
      <p style="font-size:13.5px;color:#CBD5E1;margin:0 0 14px 0;line-height:1.55;">
        {{ $fd['cta_card_subtitle'] ?? 'Talk to our certified loan experts for instant eligibility checks, zero-fee guidance, and tailored EMI plans.' }}
      </p>
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge rounded-pill" style="background:rgba(255,255,255,0.12);color:#F8FAFC;font-weight:600;padding:7px 11px;"><i class="fa-solid fa-check me-1" style="color:var(--fin-gold);"></i> Free Eligibility Check</span>
        <span class="badge rounded-pill" style="background:rgba(255,255,255,0.12);color:#F8FAFC;font-weight:600;padding:7px 11px;"><i class="fa-solid fa-bolt me-1" style="color:var(--fin-gold);"></i> Quick Callback</span>
      </div>
      <div class="fin-cta-btn-row">
        <a href="{{ $ctaContactUrl }}" class="fin-btn-gold">
          <i class="fa-solid fa-phone"></i> Contact Us
        </a>
      </div>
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
    document.querySelectorAll('#finHeroSlider .fin-hero-bg-slide').forEach(function(el, idx) {
      el.classList.toggle('active', idx === finHeroIdx);
    });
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

  (function() {
    var slider = document.getElementById('finHeroSlider');
    if (!slider) return;
    var startX = 0;
    var isDragging = false;
    var wheelLocked = false;

    // Touch swipe
    slider.addEventListener('touchstart', function(e) { startX = e.touches[0].clientX; }, { passive: true });
    slider.addEventListener('touchend', function(e) {
      var diff = e.changedTouches[0].clientX - startX;
      if (Math.abs(diff) > 40) moveFinHero(diff < 0 ? 1 : -1);
    }, { passive: true });

    // Mouse drag
    slider.addEventListener('mousedown', function(e) {
      if (e.target.closest('a, button, input, select, textarea')) return;
      isDragging = true;
      startX = e.clientX;
      slider.classList.add('is-dragging');
    });
    window.addEventListener('mouseup', function(e) {
      if (!isDragging) return;
      isDragging = false;
      slider.classList.remove('is-dragging');
      var diff = e.clientX - startX;
      if (Math.abs(diff) > 45) moveFinHero(diff < 0 ? 1 : -1);
    });
    slider.addEventListener('mouseleave', function() {
      if (!isDragging) return;
      isDragging = false;
      slider.classList.remove('is-dragging');
    });

    // Mouse wheel (horizontal or vertical notch inside hero)
    slider.addEventListener('wheel', function(e) {
      var delta = Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : e.deltaY;
      if (Math.abs(delta) < 18 || wheelLocked || finHeroSlides.length <= 1) return;
      if (Math.abs(e.deltaX) > Math.abs(e.deltaY) || e.shiftKey) {
        e.preventDefault();
      }
      wheelLocked = true;
      moveFinHero(delta > 0 ? 1 : -1);
      setTimeout(function() { wheelLocked = false; }, 650);
    }, { passive: false });
  })();

  window.scrollFinLoans = function(dir) {
    var box = document.getElementById('finLoansScroll');
    if (!box) return;
    var step = Math.max(260, Math.round(box.clientWidth * 0.72));
    if (dir > 0 && box.scrollLeft + box.clientWidth >= box.scrollWidth - 8) {
      box.scrollTo({ left: 0, behavior: 'smooth' });
    } else if (dir < 0 && box.scrollLeft <= 8) {
      box.scrollTo({ left: box.scrollWidth, behavior: 'smooth' });
    } else {
      box.scrollBy({ left: dir * step, behavior: 'smooth' });
    }
  };

  (function() {
    var box = document.getElementById('finLoansScroll');
    if (!box) return;
    var paused = false;
    var isDown = false;
    var dragStartX = 0;
    var dragStartScroll = 0;
    var moved = false;

    box.addEventListener('mouseenter', function() { paused = true; });
    box.addEventListener('mouseleave', function() {
      paused = false;
      isDown = false;
      box.classList.remove('is-dragging');
    });
    box.addEventListener('touchstart', function() { paused = true; }, { passive: true });
    box.addEventListener('touchend', function() { setTimeout(function() { paused = false; }, 2000); }, { passive: true });

    box.addEventListener('mousedown', function(e) {
      isDown = true;
      moved = false;
      paused = true;
      dragStartX = e.pageX - box.offsetLeft;
      dragStartScroll = box.scrollLeft;
      box.classList.add('is-dragging');
    });
    window.addEventListener('mouseup', function() {
      if (!isDown) return;
      isDown = false;
      box.classList.remove('is-dragging');
      setTimeout(function() { paused = false; }, 1200);
    });
    box.addEventListener('mousemove', function(e) {
      if (!isDown) return;
      var x = e.pageX - box.offsetLeft;
      var walk = (x - dragStartX) * 1.4;
      if (Math.abs(x - dragStartX) > 6) moved = true;
      if (moved) {
        e.preventDefault();
        box.scrollLeft = dragStartScroll - walk;
      }
    });
    box.addEventListener('click', function(e) {
      if (moved) {
        e.preventDefault();
        e.stopPropagation();
        moved = false;
      }
    }, true);

    setInterval(function() {
      if (paused || box.scrollWidth <= box.clientWidth) return;
      if (box.scrollLeft + box.clientWidth >= box.scrollWidth - 4) {
        box.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        box.scrollBy({ left: 280, behavior: 'smooth' });
      }
    }, 3200);
  })();

  var finCurrentRate = {{ (float)($emiLoanTypes[0]['rate'] ?? 10.5) }};
  function selectEmiType(btn) {
    document.querySelectorAll('#finEmiTabs .fin-emi-tab').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');
    finCurrentRate = parseFloat(btn.getAttribute('data-rate') || '10.5');
    calcFinEmi();
  }
  function calcFinEmi() {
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
    var av = document.getElementById('finTestiAvatar');
    var qt = document.getElementById('finTestiQuote');
    var nm = document.getElementById('finTestiName');
    var rl = document.getElementById('finTestiRole');
    var st = document.getElementById('finTestiStars');
    var imgSrc = t.image || t.avatar || '';
    if (av && imgSrc) av.src = imgSrc.startsWith('http') ? imgSrc : ('/' + imgSrc.replace(/^\/+/, ''));
    if (qt) qt.textContent = '"' + (t.quote || t.comment || '') + '"';
    if (nm) nm.textContent = t.name || '';
    if (rl) rl.textContent = t.role || '';
    if (st) {
      var r = Math.max(1, Math.min(5, parseInt(t.rating || 5, 10)));
      st.textContent = '★'.repeat(r) + '☆'.repeat(5 - r);
    }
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

  // Scroll-triggered reveal & workflow connecting line animation
  (function() {
    var reveals = document.querySelectorAll('.fin-reveal');
    if (!reveals.length) return;
    if (!('IntersectionObserver' in window)) {
      reveals.forEach(function(el) { el.classList.add('is-visible'); });
      return;
    }
    var obs = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.14, rootMargin: '0px 0px -30px 0px' });
    reveals.forEach(function(el) { obs.observe(el); });
  })();

  // Mobile auto-smooth slider for 4-Stat Trust Bar & Latest Insights
  (function() {
    function initAutoHScroll(el, stepSelector, intervalMs, mobileOnly) {
      if (!el) return;
      var paused = false;
      el.addEventListener('touchstart', function() { paused = true; }, { passive: true });
      el.addEventListener('touchend', function() { setTimeout(function() { paused = false; }, 3500); }, { passive: true });
      el.addEventListener('mouseenter', function() { paused = true; });
      el.addEventListener('mouseleave', function() { paused = false; });
      setInterval(function() {
        if (paused) return;
        if (mobileOnly && window.innerWidth >= 768) return;
        if (el.scrollWidth <= el.clientWidth + 4) return;
        var item = el.querySelector(stepSelector);
        var step = item ? item.offsetWidth + 12 : Math.round(el.clientWidth * 0.5);
        if (el.scrollLeft + el.clientWidth >= el.scrollWidth - 8) {
          el.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
          el.scrollBy({ left: step, behavior: 'smooth' });
        }
      }, intervalMs);
    }
    initAutoHScroll(document.getElementById('finStatsBar'), '.fin-stat-item', 2800, true);
    initAutoHScroll(document.getElementById('finInsightsTrack'), '.fin-blog-mini', 3600, false);
  })();
</script>
@endsection
