<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $settings->hero_title ?? 'Build Your Website in Just Few Minutes' }} - Website Builder</title>
  <meta name="description" content="{{ $settings->hero_subtitle ?? 'Create beautiful, professional websites in minutes with our intuitive drag-and-drop builder and AI-powered features.' }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    :root {
      --primary: {{ $settings->primary_color ?? '#5B4BF5' }};
      --primary-light: {{ $settings->secondary_color ?? '#7C6CF8' }};
      --primary-soft: #EEF0FD;
      --text-dark: #0F0E17;
      --text-body: #3D3D5C;
      --text-muted: #7B7B9D;
      --border: #E8E8F0;
      --bg-light: #F8F8FC;
      --bg-white: #FFFFFF;
      --hero-dark: #0B0B1E;
      --success-green: #22C55E;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    html, body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      color: var(--text-dark);
      background-color: var(--hero-dark);
      margin: 0;
      padding: 0;
      overflow-x: hidden;
      line-height: 1.6;
    }

    /* ============================================
       NAVBAR
    ============================================ */
    .wb-nav {
      position: sticky;
      top: 0;
      z-index: 1000;
      background: rgba(11, 11, 30, 0.95);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(255,255,255,0.08);
      padding: 14px 0;
    }
    .wb-nav .container {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
    }
    .wb-logo {
      display: flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
      font-weight: 800;
      font-size: 18px;
      color: #fff;
      white-space: nowrap;
    }
    .wb-logo-icon {
      width: 34px;
      height: 34px;
      background: var(--primary);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      color: #fff;
      flex-shrink: 0;
    }
    .wb-nav-links {
      display: flex;
      align-items: center;
      gap: 4px;
    }
    .wb-nav-links a {
      color: rgba(255,255,255,0.75);
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      padding: 6px 14px;
      border-radius: 6px;
      transition: all 0.2s;
    }
    .wb-nav-links a:hover { color: #fff; background: rgba(255,255,255,0.08); }
    .wb-nav-actions { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
    .btn-login {
      border: 1px solid rgba(255,255,255,0.2);
      color: #fff;
      background: transparent;
      padding: 8px 20px;
      border-radius: 8px;
      font-weight: 600;
      font-size: 14px;
      text-decoration: none;
      transition: all 0.2s;
    }
    .btn-login:hover { background: rgba(255,255,255,0.1); color: #fff; }
    .btn-getstarted {
      background: var(--primary);
      color: #fff;
      padding: 8px 20px;
      border-radius: 8px;
      font-weight: 700;
      font-size: 14px;
      text-decoration: none;
      transition: all 0.2s;
      white-space: nowrap;
    }
    .btn-getstarted:hover { background: var(--primary-light); color: #fff; transform: translateY(-1px); }
    .wb-hamburger {
      display: none;
      background: none;
      border: none;
      color: #fff;
      font-size: 22px;
      cursor: pointer;
      padding: 4px;
    }
    .mobile-menu {
      display: none;
      flex-direction: column;
      gap: 4px;
      padding: 12px 0;
      border-top: 1px solid rgba(255,255,255,0.08);
      margin-top: 12px;
    }
    .mobile-menu a {
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      padding: 10px 16px;
      border-radius: 8px;
      transition: all 0.2s;
    }
    .mobile-menu a:hover { color: #fff; background: rgba(255,255,255,0.08); }
    .mobile-menu.active { display: flex; }

    /* ============================================
       HERO SECTION
    ============================================ */
    .hero-section {
      background: linear-gradient(135deg, #0B0B1E 0%, #1a1040 40%, #0d1a3a 100%);
      min-height: 600px;
      padding: 70px 0 80px;
      position: relative;
      overflow: hidden;
    }
    .hero-section::before {
      content: '';
      position: absolute;
      top: -200px; left: 50%;
      transform: translateX(-50%);
      width: 900px; height: 900px;
      background: radial-gradient(circle, rgba(91,75,245,0.2) 0%, transparent 65%);
      pointer-events: none;
    }
    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(91,75,245,0.15);
      border: 1px solid rgba(91,75,245,0.35);
      color: #a799ff;
      font-size: 13px;
      font-weight: 600;
      padding: 5px 14px;
      border-radius: 20px;
      margin-bottom: 22px;
    }
    .hero-title {
      font-size: clamp(38px, 5vw, 62px);
      font-weight: 900;
      line-height: 1.1;
      color: #fff;
      margin-bottom: 20px;
      letter-spacing: -1.5px;
    }
    .hero-title .highlight {
      background: linear-gradient(90deg, #6B8EFF 0%, #9B7AFF 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .hero-sub {
      font-size: 16px;
      color: rgba(255,255,255,0.65);
      max-width: 480px;
      line-height: 1.7;
      margin-bottom: 34px;
    }
    .hero-cta-row {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 12px;
      margin-bottom: 36px;
    }
    .btn-hero-primary {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--primary);
      color: #fff;
      font-weight: 700;
      font-size: 15px;
      padding: 13px 26px;
      border-radius: 10px;
      text-decoration: none;
      box-shadow: 0 8px 24px rgba(91,75,245,0.4);
      transition: all 0.25s;
    }
    .btn-hero-primary:hover { background: var(--primary-light); color: #fff; transform: translateY(-2px); box-shadow: 0 12px 32px rgba(91,75,245,0.5); }
    .btn-hero-secondary {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.25);
      color: #fff;
      font-weight: 600;
      font-size: 15px;
      padding: 13px 26px;
      border-radius: 10px;
      text-decoration: none;
      transition: all 0.25s;
    }
    .btn-hero-secondary:hover { background: rgba(255,255,255,0.18); color: #fff; }
    .hero-trust-badges {
      display: flex;
      flex-wrap: wrap;
      gap: 24px;
    }
    .trust-badge-item {
      display: flex;
      align-items: center;
      gap: 8px;
      color: rgba(255,255,255,0.65);
      font-size: 13px;
      font-weight: 500;
    }
    .trust-badge-item i { color: rgba(255,255,255,0.4); font-size: 15px; }

    /* Hero Mockup */
    .hero-mockup-wrap {
      position: relative;
      padding-left: 0;
    }
    .hero-mockup {
      border-radius: 18px;
      overflow: hidden;
      box-shadow: none;
      position: relative;
      line-height: 0;
    }
    .hero-mockup img {
      width: 100%;
      display: block;
      border-radius: 18px;
    }

    /* ============================================
       WHO IS IT FOR SECTION (light bg, 2-col)
    ============================================ */
    .who-section {
      background: #fff;
      padding: 60px 0;
    }
    .section-label {
      display: inline-block;
      font-size: 12px;
      font-weight: 600;
      color: var(--primary);
      background: #eef0fe;
      padding: 5px 16px;
      border-radius: 20px;
      margin-bottom: 16px;
      letter-spacing: 0;
      text-transform: none;
    }
    .section-heading {
      font-size: clamp(26px, 4vw, 35px);
      font-weight: 800;
      color: var(--text-dark);
      line-height: 1.2;
      margin-bottom: 12px;
    }
    .section-heading span { color: var(--primary); }
    .section-sub {
      font-size: 14px;
      color: var(--text-muted);
      max-width: 440px;
      line-height: 1.6;
      margin-bottom: 32px;
    }
    .audience-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
    }
    .audience-item {
      background: #fff;
      border:  1.5px solid #d2d4da;
      border-radius: 16px;
      padding: 24px 12px 18px;
      text-align: center;
      transition: all 0.25s;
      box-shadow: 0 4px 16px rgba(0,0,0,0.02);
      cursor: default;
    }
    .audience-item:hover {
      border-color: var(--primary);
      box-shadow: 0 8px 24px rgba(91,75,245,0.12);
      transform: translateY(-3px);
    }
    .audience-icon {
      width: 50px; height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 12px;
      font-size: 22px;
    }
    .audience-label { font-size: 13px; font-weight: 700; color: var(--text-dark); }

    /* Visionaries right column */
    .visionaries-title { font-size: clamp(24px,4vw,36px); font-weight: 800; color: var(--text-dark); margin-bottom: 8px; }
    .visionaries-sub { font-size: 14px; color: var(--text-muted); margin-bottom: 24px; max-width: 380px; line-height: 1.55; }
    /* 6 cards in a single row matching left side height */
    .visionaries-grid {
      display: grid;
      grid-template-columns: repeat(6, 1fr);
      gap: 12px;
    }
    .visionary-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      cursor: pointer;
      transition: transform 0.25s;
    }
    .visionary-card:hover { transform: translateY(-4px); }
    .visionary-card-img-wrap {
      width: 100%;
      height: 275px;
      border-radius: 16px;
      overflow: hidden;
      position: relative;
      background: #0f172a;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .visionary-card-img-wrap img {
      width: 100%; height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.3s;
    }
    .visionary-card:hover .visionary-card-img-wrap img { transform: scale(1.06); }
    .visionary-card-img-wrap::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.6) 100%);
    }
    .visionary-card-icon {
      position: absolute;
      bottom: 12px;
      left: 50%;
      transform: translateX(-50%);
      width: 38px; height: 38px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      color: #fff;
      z-index: 2;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
    .visionary-card-label {
      font-size: 12px;
      font-weight: 700;
      color: var(--text-dark);
      margin-top: 10px;
      text-align: center;
    }

    /* ============================================
       PROCESS SECTION
    ============================================ */
    .process-section {
      background: #f5f5ff;
      /* padding: 64px 0 72px; */
    }
    /* Outer row: absolute-positions the button so the center text stays truly centered */
    .process-header-outer {
      position: relative;
      margin-bottom: 48px;
    }
    .process-header-center {
      text-align: center;
    }
    .process-header-outer .btn-start-building {
      position: absolute;
      right: 0;
      top: 50%;
      transform: translateY(-50%);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      border: 1.5px solid var(--primary);
      color: var(--primary);
      background: transparent;
      font-size: 14px;
      font-weight: 600;
      padding: 10px 22px;
      border-radius: 10px;
      text-decoration: none;
      transition: all 0.2s;
      white-space: nowrap;
    }
    .process-header-outer .btn-start-building:hover { background: var(--primary); color: #fff; }
    .process-card-col {
      position: relative;
    }
    .process-arrow-next {
      position: absolute;
      right: -16px;
      top: 44%;
      transform: translateY(-50%);
      color: var(--primary);
      font-size: 18px;
      z-index: 5;
    }
    .process-card {
      background: #fff;
      border: 1.5px solid #e8eaf2;
      border-radius: 16px;
      padding: 30px 26px 28px;
      height: 100%;
      transition: all 0.25s;
      box-shadow: 0 2px 12px rgba(0,0,0,0.03);
      display: flex;
      flex-direction: column;
    }
    .process-card:hover {
      box-shadow: 0 8px 30px rgba(91,75,245,0.1);
      transform: translateY(-3px);
      border-color: rgba(91,75,245,0.3);
    }
    .process-card-top {
      display: flex;
      align-items: center;
      gap: 14px;
      margin-bottom: 22px;
    }
    .process-step-num {
      width: 48px; height: 48px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      font-weight: 800;
      color: #fff;
      flex-shrink: 0;
    }
    .process-icon-box {
      width: 48px; height: 48px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      flex-shrink: 0;
    }
    .process-title {
      font-size: 17px;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 10px;
    }
    .process-desc {
      font-size: 13.5px;
      color: var(--text-muted);
      line-height: 1.6;
      margin: 0;
    }

    /* ============================================
       FEATURES SECTION
    ============================================ */
    .features-section { background: #f8f8fc; padding: 64px 0 72px; }
    .features-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
    }
    .feature-item {
      display: flex;
      align-items: flex-start;
      gap: 16px;
      padding: 22px 20px;
      border-radius: 16px;
      background: #ffffff;
      border: 1.5px solid #eaeaf4;
      box-shadow: 0 4px 16px rgba(0,0,0,0.02);
      transition: all 0.22s;
      min-width: 0;
      width: 100%;
    }
    .feature-item:hover {
      border-color: rgba(91,75,245,0.3);
      box-shadow: 0 8px 24px rgba(91,75,245,0.08);
      transform: translateY(-2px);
    }
    .feature-icon-wrap {
      width: 52px; height: 52px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      flex-shrink: 0;
    }
    .feature-icon-wrap.purple { background: #EEF0FD; color: #5B4BF5; }
    .feature-icon-wrap.green  { background: #DCFCE7; color: #16A34A; }
    .feature-icon-wrap.blue   { background: #DBEAFE; color: #2563EB; }
    .feature-icon-wrap.red    { background: #FEE2E2; color: #DC2626; }
    .feature-icon-wrap.teal   { background: #CCFBF1; color: #0D9488; }
    .feature-icon-wrap.violet { background: #EDE9FE; color: #7C3AED; }
    .feature-title { font-size: 15px; font-weight: 700; color: var(--text-dark); margin-bottom: 5px; line-height: 1.3; }
    .feature-desc  { font-size: 13px; color: var(--text-muted); line-height: 1.5; margin: 0; }

    /* ============================================
       TEMPLATES SECTION
    ============================================ */
    .templates-section { background: #ffffff;
      
      /* padding: 64px 0 72px;  */
    }
    .templates-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 36px;
      gap: 16px;
    }
    .templates-header-left { flex: 1; min-width: 0; }
    .templates-header-left .section-label { display: inline-block; margin-bottom: 8px; }
    .templates-header-left .section-heading { font-size: clamp(22px, 3vw, 34px); margin-bottom: 6px; font-weight: 800; color: var(--text-dark); }
    .templates-header-right {
      padding-top: 8px;
      flex-shrink: 0;
    }
    .btn-view-all {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: var(--primary);
      font-size: 14px;
      font-weight: 700;
      text-decoration: none;
      transition: gap 0.2s;
    }
    .btn-view-all:hover { gap: 10px; color: var(--primary); }
    .templates-row {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
    }
    .template-card {
      background: #ffffff;
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
      transition: all 0.25s;
      display: flex;
      flex-direction: column;
      min-width: 0;
      width: 100%;
    }
    .template-card:hover { box-shadow: 0 12px 36px rgba(91,75,245,0.12); transform: translateY(-4px); }
    .template-thumb {
      height: 165px;
      overflow: hidden;
      position: relative;
      background: #1a1a2e;
      flex-shrink: 0;
    }
    .template-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s;
    }
    .template-card:hover .template-thumb img { transform: scale(1.04); }
    .template-new-badge {
      position: absolute;
      top: 10px; left: 10px;
      background: var(--primary);
      color: #fff;
      font-size: 9px;
      font-weight: 800;
      padding: 3px 8px;
      border-radius: 4px;
      letter-spacing: 0.5px;
    }
    .template-body { padding: 14px 16px 16px; flex: 1; display: flex; flex-direction: column; }
    .template-name { font-size: 14px; font-weight: 800; color: var(--text-dark); margin-bottom: 4px; }
    .template-desc { font-size: 12px; color: var(--text-muted); line-height: 1.45; margin-bottom: 14px; flex: 1; }
    .template-actions { display: flex; gap: 8px; }
    .btn-view-demo {
      flex: 1;
      text-align: center;
      border: 1.5px solid var(--border);
      color: var(--text-dark);
      background: transparent;
      padding: 8px 10px;
      border-radius: 8px;
      font-size: 12px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.2s;
      white-space: nowrap;
    }
    .btn-view-demo:hover { border-color: var(--primary); color: var(--primary); }
    .btn-purchase {
      flex: 1;
      text-align: center;
      background: var(--primary);
      color: #fff;
      padding: 8px 10px;
      border-radius: 8px;
      font-size: 12px;
      font-weight: 700;
      text-decoration: none;
      transition: all 0.2s;
      white-space: nowrap;
    }
    .btn-purchase:hover { background: var(--primary-light); color: #fff; }

    /* ============================================
       PRICING SECTION (Enhanced UI/UX & Big Price Badge)
    ============================================ */
    .pricing-section {
      background: #FFFFFF !important;
      padding: 90px 0 100px;
      position: relative;
    }
    .pricing-section .section-label {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #EEF2FF;
      color: #4F46E5;
      font-size: 13px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      padding: 6px 18px;
      border-radius: 50px;
      margin-bottom: 12px;
      border: 1px solid #E0E7FF;
      box-shadow: 0 2px 8px rgba(79, 70, 229, 0.08);
    }
    .pricing-toggle {
      display: inline-flex;
      align-items: center;
      background: #F1F5F9;
      border: 1.5px solid #E2E8F0;
      border-radius: 50px;
      padding: 5px;
      margin-bottom: 48px;
      box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.03);
    }
    .pricing-toggle button {
      border: none;
      background: transparent;
      color: #64748B;
      font-size: 14.5px;
      font-weight: 700;
      padding: 9px 24px;
      border-radius: 50px;
      cursor: pointer;
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
      display: inline-flex;
      align-items: center;
    }
    .pricing-toggle button.active {
      background: #ffffff;
      color: #0F172A;
      box-shadow: 0 4px 14px rgba(15, 23, 42, 0.1);
    }
    .pricing-toggle .save-badge {
      background: #DCFCE7;
      color: #15803D;
      font-size: 11px;
      font-weight: 800;
      padding: 2px 8px;
      border-radius: 20px;
      margin-left: 6px;
      border: 1px solid #BBF7D0;
    }
    .pricing-card-wrap {
      background: #ffffff;
      border: 1.5px solid #E2E8F0;
      border-radius: 24px;
      padding: 42px 32px 36px;
      height: 100%;
      position: relative;
      transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
      box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.04), 0 0 0 1px rgba(226, 232, 240, 0.3);
      display: flex;
      flex-direction: column;
    }
    .pricing-card-wrap:hover {
      transform: translateY(-8px);
      box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.12);
      border-color: #CBD5E1;
    }
    .pricing-card-wrap.popular {
      border: 2px solid #6366F1;
      background: linear-gradient(180deg, #FFFFFF 0%, #FAF5FF 100%);
      box-shadow: 0 20px 45px -10px rgba(99, 102, 241, 0.22), 0 0 0 1px rgba(99, 102, 241, 0.15);
    }
    .pricing-card-wrap.popular:hover {
      transform: translateY(-10px);
      box-shadow: 0 28px 56px -12px rgba(99, 102, 241, 0.32);
    }
    .pricing-popular-badge {
      position: absolute;
      top: -16px;
      left: 50%;
      transform: translateX(-50%);
      background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
      color: #ffffff;
      font-size: 13px;
      font-weight: 800;
      padding: 7px 22px;
      border-radius: 30px;
      white-space: nowrap;
      box-shadow: 0 8px 20px rgba(79, 70, 229, 0.38);
      letter-spacing: 0.6px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      z-index: 3;
    }
    .pricing-tier-name {
      font-size: 24px;
      font-weight: 900;
      color: #0F172A;
      margin-bottom: 12px;
      letter-spacing: -0.4px;
    }
    .pricing-tier-sub {
      font-size: 13.5px;
      color: #64748B;
      margin-top: 6px;
      margin-bottom: 20px;
      font-weight: 500;
      line-height: 1.45;
    }

    /* Price Badge & Box */
    .pricing-price-box {
      margin-bottom: 6px;
    }
    .pricing-price-main {
      display: flex;
      align-items: baseline;
      gap: 3px;
      line-height: 1;
    }
    .pricing-currency {
      font-size: 32px;
      font-weight: 900;
      color: #4F46E5;
      line-height: 1;
      letter-spacing: -0.5px;
    }
    .price-display {
      font-size: 60px;
      font-weight: 900;
      color: #0F172A;
      line-height: 0.95;
      letter-spacing: -2px;
    }
    .pricing-period {
      font-size: 16px;
      color: #64748B;
      font-weight: 600;
      margin-left: 4px;
    }
    .pricing-billing-tag {
      margin-top: 10px;
    }
    .pricing-billing {
      font-size: 11.5px;
      color: #475569;
      font-weight: 700;
      background: #F1F5F9;
      padding: 4px 12px;
      border-radius: 6px;
      display: inline-block;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      border: 1px solid #E2E8F0;
    }
    .pricing-card-wrap.popular .pricing-billing {
      background: #EDE9FE;
      color: #6D28D9;
      border-color: #DDD6FE;
    }

    .pricing-divider {
      border: none;
      border-top: 1px solid #F1F5F9;
      margin: 20px 0 24px;
    }
    .pricing-features {
      list-style: none;
      padding: 0;
      margin: 0 0 32px;
      display: flex;
      flex-direction: column;
      gap: 13px;
      flex-grow: 1;
    }
    .pricing-features li {
      display: flex;
      align-items: center;
      gap: 11px;
      font-size: 14.5px;
      font-weight: 600;
      color: #334155;
      line-height: 1.4;
    }
    .pricing-features li strong {
      color: #0F172A;
      font-weight: 800;
    }
    .feature-icon-check {
      width: 22px;
      height: 22px;
      border-radius: 50%;
      background: #DCFCE7;
      color: #16A34A;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      flex-shrink: 0;
    }
    .pricing-main-heading {
      font-size: clamp(28px, 4.2vw, 42px);
      font-weight: 900;
      letter-spacing: -0.6px;
      line-height: 1.2;
      background: linear-gradient(135deg, #1E1B4B 0%, #4F46E5 45%, #7C3AED 80%, #2563EB 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      display: block;
      margin: 0 auto 8px auto;
    }
    .feature-icon-cross {
      width: 22px;
      height: 22px;
      border-radius: 50%;
      background: #FEE2E2 !important;
      color: #DC2626 !important;
      border: 1.5px solid #FCA5A5 !important;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      font-weight: 900;
      flex-shrink: 0;
      box-shadow: 0 1px 3px rgba(220, 38, 38, 0.15);
      text-decoration: none !important;
      vertical-align: middle;
    }
    .feature-icon-cross i {
      text-decoration: none !important;
      display: inline-block;
      line-height: 1;
    }
    .pricing-features li.feature-disabled {
      opacity: 0.85;
      color: #94A3B8 !important;
    }
    .pricing-features li.feature-disabled > span:not(.feature-icon-cross),
    .pricing-features li.feature-disabled > span:not(.feature-icon-cross) * {
      text-decoration: line-through !important;
      text-decoration-color: #EF4444 !important;
      text-decoration-thickness: 2px !important;
      color: #94A3B8 !important;
    }

    /* Action Buttons */
    .btn-pricing {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      width: 100%;
      padding: 14px 24px;
      border-radius: 14px;
      font-weight: 800;
      font-size: 15px;
      text-decoration: none;
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
      margin-top: auto;
    }
    .btn-pricing .btn-arrow {
      transition: transform 0.2s ease;
      font-size: 13px;
    }
    .btn-pricing:hover .btn-arrow {
      transform: translateX(4px);
    }
    .btn-pricing.filled {
      background: linear-gradient(135deg, #4F46E5 0%, #6366F1 50%, #7C3AED 100%);
      color: #ffffff !important;
      border: none;
      box-shadow: 0 10px 24px -4px rgba(79, 70, 229, 0.42);
    }
    .btn-pricing.filled:hover {
      background: linear-gradient(135deg, #4338CA 0%, #4F46E5 50%, #6D28D9 100%);
      transform: translateY(-2px);
      box-shadow: 0 14px 30px -4px rgba(79, 70, 229, 0.52);
      color: #ffffff !important;
    }
    .btn-pricing.outline {
      background: #ffffff;
      color: #1E293B !important;
      border: 1.5px solid #CBD5E1;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }
    .btn-pricing.outline:hover {
      background: #0F172A;
      color: #ffffff !important;
      border-color: #0F172A;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px -2px rgba(15, 23, 42, 0.2);
    }

    /* ============================================
       TESTIMONIALS SECTION & SLIDER
    ============================================ */
    .testimonials-section {
      background: var(--bg-light);
      padding: 70px 0;
      position: relative;
    }
    .testimonials-slider-container {
      position: relative;
      max-width: 1240px;
      margin: 0 auto;
      padding: 0 46px;
    }
    .testimonials-track-wrapper {
      overflow: hidden;
      width: 100%;
      border-radius: 16px;
      padding: 8px 4px 16px 4px;
    }
    .testimonials-track {
      display: flex;
      gap: 24px;
      transition: transform 0.45s cubic-bezier(0.25, 1, 0.5, 1);
      will-change: transform;
    }
    .testimonial-slide-item {
      flex: 0 0 calc((100% - 48px) / 3); /* Desktop: 3 cards per view */
      min-width: 0;
      display: flex;
    }
    .testimonial-card {
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 26px 24px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
      transition: all 0.25s ease;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      width: 100%;
      height: 100%;
    }
    .testimonial-card:hover {
      box-shadow: 0 12px 32px rgba(91, 75, 245, 0.12);
      transform: translateY(-4px);
      border-color: rgba(91, 75, 245, 0.3);
    }
    .testi-stars { color: #F59E0B; font-size: 15px; margin-bottom: 14px; display: flex; gap: 3px; }
    .testi-text {
      font-size: 14.5px;
      color: var(--text-body);
      line-height: 1.65;
      margin-bottom: 20px;
      font-style: italic;
      flex-grow: 1;
    }
    .testi-author { display: flex; align-items: center; gap: 12px; margin-top: auto; }
    .testi-avatar {
      width: 44px; height: 44px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: 700;
      font-size: 16px;
      flex-shrink: 0;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(91, 75, 245, 0.25);
    }
    .testi-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .testi-name { font-size: 14.5px; font-weight: 700; color: var(--text-dark); margin-bottom: 2px; }
    .testi-role { font-size: 12.5px; color: var(--text-muted); }

    /* Navigation Arrows (Prev / Next) */
    .testi-nav-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: #fff;
      border: 1px solid var(--border);
      color: var(--text-dark);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      cursor: pointer;
      box-shadow: 0 4px 14px rgba(0,0,0,0.08);
      transition: all 0.2s ease;
      z-index: 10;
    }
    .testi-nav-btn:hover {
      background: var(--primary);
      color: #fff;
      border-color: var(--primary);
      transform: translateY(-50%) scale(1.08);
      box-shadow: 0 6px 20px rgba(91, 75, 245, 0.3);
    }
    .testi-prev-btn { left: -4px; }
    .testi-next-btn { right: -4px; }

    /* Pagination Dots */
    .testi-dots {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      margin-top: 24px;
    }
    .testi-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: #D1D5DB;
      cursor: pointer;
      transition: all 0.3s ease;
      border: none;
      padding: 0;
    }
    .testi-dot.active {
      background: var(--primary);
      width: 28px;
      border-radius: 6px;
    }

    /* Responsive Breakpoints */
    @media (max-width: 991px) {
      .testimonial-slide-item {
        flex: 0 0 calc((100% - 24px) / 2); /* Tablet: 2 cards per row */
      }
      .testimonials-slider-container { padding: 0 35px; }
    }
    @media (max-width: 767px) {
      .testimonials-slider-container { padding: 0 8px; }
      .testimonials-track { gap: 16px; }
      .testimonial-slide-item {
        flex: 0 0 100%; /* Mobile: Strictly ONE testimonial per row */
      }
      .testi-nav-btn {
        width: 36px;
        height: 36px;
        font-size: 13px;
      }
      .testi-prev-btn { left: 0px; }
      .testi-next-btn { right: 0px; }
    }

    /* ============================================
       CTA ROCKET BANNER
    ============================================ */
    .cta-banner-section { background: #fff; padding: 80px 0; }
    .cta-banner {
      background: linear-gradient(135deg, var(--primary) 0%, #7C6CF8 50%, #8b5cf6 100%);
      border-radius: 24px;
      padding: 8px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 32px;
      position: relative;
      overflow: hidden;
    }
    .cta-banner::before {
      content: '';
      position: absolute;
      top: -100px; right: -100px;
      width: 400px; height: 400px;
      background: rgba(255,255,255,0.06);
      border-radius: 50%;
    }
    .cta-banner-content { position: relative; z-index: 1; }
    .cta-banner-title { font-size: clamp(20px, 2.5vw, 28px); font-weight: 900; color: #fff; margin-bottom: 8px; line-height: 1.2; }
    .cta-banner-sub { font-size: 14px; color: rgba(255,255,255,0.8); margin-bottom: 20px; max-width: 420px; }
    .cta-banner-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 16px; }
    .btn-cta-white {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #fff;
      color: var(--primary);
      font-weight: 700;
      font-size: 15px;
      padding: 12px 24px;
      border-radius: 10px;
      text-decoration: none;
      transition: all 0.2s;
    }
    .btn-cta-white:hover { background: #f0efff; color: var(--primary); transform: translateY(-2px); }
    .btn-cta-outline {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      border: 2px solid rgba(255,255,255,0.5);
      color: #fff;
      font-weight: 600;
      font-size: 15px;
      padding: 12px 24px;
      border-radius: 10px;
      text-decoration: none;
      transition: all 0.2s;
    }
    .btn-cta-outline:hover { background: rgba(255,255,255,0.1); color: #fff; }
    .cta-trust-row {
      display: flex;
      flex-wrap: wrap;
      gap: 16px;
    }
    .cta-trust-item { display: flex; align-items: center; gap: 6px; color: rgba(255,255,255,0.8); font-size: 13px; font-weight: 500; }
    .cta-trust-item i { color: rgba(255,255,255,0.6); }
    .cta-rocket-art { font-size: 120px; position: relative; z-index: 1; flex-shrink: 0; line-height: 1; }

    /* ============================================
       CONTACT SUPPORT SECTION
    ============================================ */
    .contact-section { background: var(--bg-light); padding: 60px 0; }
    .contact-section .section-heading { text-align: center; margin-bottom: 8px; }
    .contact-section .section-sub { text-align: center; margin: 0 auto 40px; }
    .contact-info-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
    .contact-info-item {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      padding: 20px;
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 12px;
      transition: all 0.2s;
    }
    .contact-info-item:hover { box-shadow: 0 4px 20px rgba(91,75,245,0.08); border-color: var(--primary); }
    .contact-icon-wrap {
      width: 44px; height: 44px;
      border-radius: 10px;
      background: var(--primary-soft);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      color: var(--primary);
      flex-shrink: 0;
    }
    .contact-info-label { font-size: 13px; font-weight: 700; color: var(--text-dark); margin-bottom: 4px; }
    .contact-info-value { font-size: 13px; color: var(--text-muted); }

    /* NAVBAR LOGO */
    .wb-logo img {
      max-height: 72px;
      height: 72px;
      width: auto;
      object-fit: contain;
    }
    .wb-logo-icon {
      width: 40px;
      height: 40px;
      background: var(--primary);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      color: #fff;
      flex-shrink: 0;
    }
    .wb-logo span {
      font-size: 20px;
    }

    /* FOOTER LOGO & STYLING */
    .wb-footer {
      background: var(--hero-dark, #0B0B1E) !important;
      padding: 60px 0 32px;
      margin-bottom: 0 !important;
      color: #fff;
    }
    .footer-logo img {
      max-height: 75px;
      height: 75px;
      width: auto;
      object-fit: contain;
    }
    .footer-logo { display: flex; align-items: center; gap: 8px; text-decoration: none; font-weight: 800; font-size: 18px; color: #fff; margin-bottom: 14px; }
    .footer-logo-icon { width: 36px; height: 36px; background: var(--primary); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #fff; }
    .footer-desc { font-size: 13px; color: rgba(255,255,255,0.5); line-height: 1.6; max-width: 220px; margin-bottom: 20px; }
    .footer-social { display: flex; gap: 10px; }
    .footer-social a {
      width: 32px; height: 32px;
      border-radius: 8px;
      background: rgba(255,255,255,0.08);
      display: flex;
      align-items: center;
      justify-content: center;
      color: rgba(255,255,255,0.6);
      font-size: 13px;
      text-decoration: none;
      transition: all 0.2s;
    }
    .footer-social a:hover { background: var(--primary); color: #fff; }
    .footer-col-title { font-size: 13px; font-weight: 700; color: #fff; margin-bottom: 16px; }
    .footer-links { list-style: none; padding: 0; }
    .footer-links li { margin-bottom: 10px; }
    .footer-links a { font-size: 13px; color: rgba(255,255,255,0.5); text-decoration: none; transition: color 0.2s; }
    .footer-links a:hover { color: #fff; }
    .footer-divider { border: none; border-top: 1px solid rgba(255,255,255,0.08); margin: 40px 0 24px; }
    .footer-bottom { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
    .footer-bottom span { font-size: 13px; color: rgba(255,255,255,0.35); }

    /* ============================================
       RESPONSIVE - MOBILE FIRST
    /* ============================================
       RESPONSIVE - MOBILE FIRST
    ============================================ */

    /* Prevent horizontal overflow on all screens */
    * { box-sizing: border-box; }
    html, body {
      width: 100%;
      max-width: 100vw;
      overflow-x: hidden !important;
    }
    .container {
      width: 100%;
      max-width: 1240px;
      padding-left: 20px;
      padding-right: 20px;
      margin-left: auto;
      margin-right: auto;
    }

    @media (max-width: 1200px) {
      .visionaries-grid { grid-template-columns: repeat(6, 1fr); gap: 8px; }
      .visionary-card-img-wrap { height: 220px; }
      .templates-row { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 991px) {
      .visionaries-grid { grid-template-columns: repeat(3, 1fr); gap: 12px; }
      .visionary-card-img-wrap { height: 200px; }
      .process-header-outer .btn-start-building { position: static; transform: none; margin-top: 16px; display: inline-flex; }
      .features-grid { grid-template-columns: repeat(2, 1fr); }
      .templates-row { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
      /* Navbar */
      .wb-nav-links { display: none !important; }
      .wb-nav-actions .btn-login,
      .wb-nav-actions .btn-getstarted { display: none !important; }
      .wb-hamburger { display: block !important; }

      /* Hero */
      .hero-section { padding: 36px 0 44px; }
      .hero-title { font-size: 32px !important; }
      .hero-mockup-wrap { padding-left: 0; margin-top: 28px; }

      /* Who section */
      .who-section { padding: 40px 0; }
      .audience-grid { grid-template-columns: repeat(3, 1fr); gap: 10px; }
      .audience-item { padding: 14px 8px 12px; }
      .audience-icon { width: 40px; height: 40px; font-size: 17px; margin-bottom: 7px; }
      .audience-label { font-size: 11.5px; }

      /* Visionaries */
      .visionaries-grid { grid-template-columns: repeat(3, 1fr); gap: 10px; }
      .visionary-card-img-wrap { height: 160px; }
      .visionary-card-icon { width: 30px; height: 30px; font-size: 13px; bottom: 8px; }
      .visionary-card-label { font-size: 11px; margin-top: 6px; }

      /* Process */
      .process-section { padding: 40px 0 48px; }
      .process-header-outer .btn-start-building { display: none; }
      .process-arrow-next { display: none !important; }
      .process-card { padding: 22px 18px; }

      /* Features */
      .features-grid { grid-template-columns: repeat(2, 1fr); }

      /* Templates */
      .templates-header { flex-direction: column; align-items: flex-start; }
      .templates-row { grid-template-columns: repeat(2, 1fr); gap: 14px; }

      /* Pricing */
      .pricing-section { padding: 50px 0; }

      /* Testimonials */
      .testimonial-slide { grid-template-columns: 1fr !important; gap: 14px; }

      /* CTA */
      .cta-banner { flex-direction: column; text-align: center; padding: 28px 20px; }
      .cta-banner-sub { max-width: 100%; }
      .cta-trust-row { justify-content: center; }
      .cta-right-image { display: none; }

      /* Contact */
      .contact-info-grid { grid-template-columns: repeat(2, 1fr); }

      /* Footer */
      .footer-bottom { flex-direction: column; text-align: center; }
    }
    @media (max-width: 576px) {
      /* Hero */
      .hero-title { font-size: 26px !important; letter-spacing: -0.5px; }
      .hero-sub { font-size: 13.5px; }
      .hero-cta-row { flex-direction: column; align-items: stretch; gap: 10px; }
      .btn-hero-primary, .btn-hero-secondary { width: 100%; justify-content: center; text-align: center; }
      .hero-trust-badges { flex-wrap: wrap; gap: 8px; }

      /* Who section - 2 cols on tiny screens */
      .audience-grid { grid-template-columns: repeat(2, 1fr); gap: 8px; }
      .audience-item { padding: 12px 8px; }
      .visionaries-grid { grid-template-columns: repeat(3, 1fr); gap: 6px; }
      .visionary-card-img-wrap { height: 120px; border-radius: 10px; }
      .visionary-card-icon { width: 26px; height: 26px; font-size: 11px; bottom: 5px; }
      .visionary-card-label { font-size: 9.5px; }

      /* Process */
      .process-card-top { gap: 10px; }
      .process-step-num { width: 40px; height: 40px; font-size: 14px; }
      .process-icon-box { width: 40px; height: 40px; font-size: 17px; }

      /* Features */
      .features-grid { grid-template-columns: repeat(1, 1fr); gap: 12px; }
      .feature-item { padding: 16px 14px; }

      /* Templates */
      .templates-row { grid-template-columns: 1fr; gap: 14px; }
      .template-thumb { height: 160px; }

      /* Pricing */
      .pricing-toggle { width: 100%; }
      .pricing-toggle button { flex: 1; }

      /* CTA */
      .cta-banner { padding: 24px 16px; }
      .cta-banner-actions { flex-direction: column; gap: 10px; }
      .btn-cta-white, .btn-cta-outline { width: 100%; justify-content: center; }

      /* Contact */
      .contact-info-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
@php
  $formatFaIcon = function($iconStr) {
      if (empty($iconStr)) return 'fa-solid fa-cube';
      $iconStr = trim($iconStr);
      if (str_starts_with($iconStr, 'fa-solid ') || str_starts_with($iconStr, 'fa-brands ') || str_starts_with($iconStr, 'fa-regular ')) {
          return $iconStr;
      }
      if (str_starts_with($iconStr, 'fa-')) {
          return 'fa-solid ' . $iconStr;
      }

      $iconMap = [
          'smartphone'          => 'fa-solid fa-mobile-screen',
          'mobile-screen'       => 'fa-solid fa-mobile-screen',
          'search'              => 'fa-solid fa-magnifying-glass',
          'globe'               => 'fa-solid fa-globe',
          'zap'                 => 'fa-solid fa-bolt',
          'lock'                => 'fa-solid fa-shield-halved',
          'bar-chart-3'         => 'fa-solid fa-chart-line',
          'sparkles'            => 'fa-solid fa-wand-magic-sparkles',
          'award'               => 'fa-solid fa-users',
          'shield-check'        => 'fa-solid fa-shield-halved',
          'layers'              => 'fa-solid fa-layer-group',
          'wand-magic-sparkles' => 'fa-solid fa-wand-magic-sparkles',
          'chart-line'          => 'fa-solid fa-chart-line',
          'shield-halved'       => 'fa-solid fa-shield-halved',
      ];

      return $iconMap[$iconStr] ?? ('fa-solid fa-' . $iconStr);
  };
@endphp

<!-- ===== NAVBAR ===== -->
<nav class="wb-nav">
  <div class="container">
    <a href="{{ route('website-builder.index') }}" class="wb-logo">
      @if($settings->header_logo ?? null)
        <img src="{{ asset($settings->header_logo) }}" alt="{{ $settings->brand_name ?? 'website builder' }}" style="max-height: 60px; width: auto; object-fit: contain;">
      @else
        <img src="{{ asset('assets/website_builder/WebsiteBuilder Gradient Logo.png') }}" alt="{{ $settings->brand_name ?? 'Website Builder' }}" style="max-height: 60px; width: auto; object-fit: contain;">
      @endif
    </a>
    <div class="wb-nav-links">
      <a href="#who">For You</a>
      <a href="#process">Process</a>
      <a href="#features">Features</a>
      <a href="#templates">Templates</a>
      <a href="#pricing">Pricing</a>
      <a href="#contact">Contact</a>
    </div>
    <div class="wb-nav-actions">
      <a href="{{ route('website-builder.login') }}" class="btn-login">Log In</a>
      <a href="#pricing" class="btn-getstarted">Get Started</a>
      <button class="wb-hamburger" onclick="toggleMobileMenu(this)" aria-label="Menu">
        <i class="fa-solid fa-bars"></i>
      </button>
    </div>
  </div>
  <div class="container">
    <div class="mobile-menu" id="mobileMenu">
      <a href="#who">For You</a>
      <a href="#process">Process</a>
      <a href="#features">Features</a>
      <a href="#templates">Templates</a>
      <a href="#pricing">Pricing</a>
      <a href="#contact">Contact</a>
      <a href="{{ route('website-builder.login') }}">Log In</a>
      <a href="#pricing" style="background: var(--primary); color: #fff; font-weight: 700;">Get Started</a>
    </div>
  </div>
</nav>

<!-- ===== HERO SECTION ===== -->
<section class="hero-section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="hero-badge">
          <i class="fa-solid fa-bolt"></i>
          {{ $settings->hero_badge ?? '⚡ No-coding required' }}
        </div>
        <h1 class="hero-title">
          @php
            $heroTitle = $settings->hero_title ?? "Build Your Website\nin Just Few Minutes";
            // Highlight "Few Minutes" in the title
            $heroTitle = str_replace('Few Minutes', '<span class="highlight">Few Minutes</span>', e($heroTitle));
          @endphp
          {!! nl2br($heroTitle) !!}
        </h1>
        <p class="hero-sub">{{ $settings->hero_subtitle ?? 'Create beautiful, professional websites in minutes with our intuitive drag-and-drop builder and AI-powered features.' }}</p>
        @php
          $heroCtaText = $settings->cta_primary_text ?? 'Launch website Now';
          if (in_array(strtolower(trim((string) $heroCtaText)), ['get started', 'get started free'], true)) {
              $heroCtaText = 'Launch website Now';
          }
        @endphp
        <div class="hero-cta-row">
          <a href="{{ $settings->cta_primary_url ?? '#pricing' }}" class="btn-hero-primary">
            {{ $heroCtaText }}
            <i class="fa-solid fa-arrow-right"></i>
          </a>
         
        </div>
        <div class="hero-trust-badges">
          @php
            $trustBadges = $settings->trust_badges ?? [
              ['icon' => 'shield-check', 'text' => 'No Technical Skills Required'],
              ['icon' => 'zap',          'text' => 'Instant Setup'],
              ['icon' => 'layers',       'text' => '10k+ Business Templates'],
            ];
          @endphp
          @foreach($trustBadges as $badge)
            <div class="trust-badge-item">
              <i class="fa-solid fa-check"></i>
              <span>{{ is_array($badge) ? ($badge['text'] ?? '') : $badge }}</span>
            </div>
          @endforeach
        </div>
      </div>
      <div class="col-lg-6">
        <div class="hero-mockup-wrap">
          <!-- Main Hero Screenshot Image -->
          <div class="hero-mockup">
            @if($settings->hero_image ?? null)
              <img src="{{ asset($settings->hero_image) }}" alt="Website Builder Dashboard Preview" loading="eager">
            @else
              <img src="{{ asset('assets/website_builder/hero_banner.png') }}" alt="Website Builder Dashboard Preview" loading="eager"
                   onerror="this.style.display='none'; this.parentElement.style.minHeight='380px'; this.parentElement.innerHTML += '<div style=\'background:linear-gradient(135deg,#1a1040,#0d1a3a);height:380px;display:flex;align-items:center;justify-content:center;\'><i class=\'fa-solid fa-image\' style=\'font-size:60px;color:rgba(255,255,255,0.2);\'></i></div>';">
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== WHO IS IT FOR + VISIONARIES (split 2-col) ===== -->
<section id="who" class="who-section">
  <div class="container">
    <div class="row g-5">
      <!-- Left: Who Is It For -->
      <div class="col-lg-5">
        <span class="section-label">{{ $settings->who_label ?? "Who it's for" }}</span>
        <h2 class="section-heading">Who Is <span>{{ $settings->who_brand_name ?? 'website builder' }}</span> For?</h2>
        <p style="font-size:14px;font-weight:700;color:var(--text-dark);margin-bottom:10px;">{{ $settings->who_subtitle ?? 'Perfect for Every Business & Creator' }}</p>
        <p class="section-sub" style="margin-bottom:28px;">{{ $settings->who_description ?? "Whether you're launching a personal brand, a portfolio, a local business site, or online store — website builder makes it simple." }}</p>
        <div class="audience-grid">
          @php
            $audiences = $settings->audiences_data ?? [
              ['icon' => 'fa-user-circle', 'title' => 'Freelancers', 'color' => '#5B4BF5'],
              ['icon' => 'fa-rocket',      'title' => 'Startups',    'color' => '#06B6D4'],
              ['icon' => 'fa-briefcase',   'title' => 'Agencies',    'color' => '#F59E0B'],
              ['icon' => 'fa-store',       'title' => 'Shops',       'color' => '#EC4899'],
              ['icon' => 'fa-pen-nib',     'title' => 'Bloggers',    'color' => '#8B5CF6'],
              ['icon' => 'fa-calendar-days','title' => 'Events',     'color' => '#EF4444'],
            ];
          @endphp
          @foreach($audiences as $aud)
            <div class="audience-item">
              <div class="audience-icon" style="background:{{ $aud['color'] }}18;color:{{ $aud['color'] }};">
                <i class="{{ $formatFaIcon($aud['icon'] ?? 'user') }}"></i>
              </div>
              <div class="audience-label">{{ $aud['title'] }}</div>
            </div>
          @endforeach
        </div>
      </div>
      <!-- Right: Built for Visionaries — 6 cards in single row -->
      <div class="col-lg-7">
        <span class="section-label">{{ $settings->usecases_label ?? 'Use Cases' }}</span>
        <h2 class="visionaries-title">{{ $settings->usecases_title ?? 'Built for Visionaries' }}</h2>
        <p class="visionaries-sub">{{ $settings->usecases_subtitle ?? "Whether you're a freelancer or a founder, we have the perfect starting point." }}</p>
        <div class="visionaries-grid">
          @php
            $usecases = $settings->usecases_data ?? [
              ['label' => 'Portfolio',  'icon' => 'fa-image',         'color' => '#8B5CF6', 'image' => 'assets/website_builder/wb_card_portfolio.png'],
              ['label' => 'Startup',    'icon' => 'fa-rocket',        'color' => '#06B6D4', 'image' => 'assets/website_builder/wb_card_startup.png'],
              ['label' => 'Agency',     'icon' => 'fa-briefcase',     'color' => '#F59E0B', 'image' => 'assets/website_builder/wb_card_agency.png'],
              ['label' => 'eCommerce',  'icon' => 'fa-cart-shopping', 'color' => '#EC4899', 'image' => 'assets/website_builder/wb_card_ecommerce.png'],
              ['label' => 'Restaurant', 'icon' => 'fa-utensils',      'color' => '#EF4444', 'image' => 'assets/website_builder/wb_card_restaurant.png'],
              ['label' => 'Events',     'icon' => 'fa-calendar',      'color' => '#22C55E', 'image' => 'assets/website_builder/wb_card_events.png'],
            ];
          @endphp
          @foreach($usecases as $uc)
            <div class="visionary-card">
              <div class="visionary-card-img-wrap">
                <img src="{{ asset($uc['image'] ?? '') }}" alt="{{ $uc['label'] }}" loading="lazy"
                     onerror="this.style.display='none'">
                <div class="visionary-card-icon" style="background:{{ $uc['color'] }};">
                  <i class="{{ $formatFaIcon($uc['icon'] ?? 'image') }}"></i>
                </div>
              </div>
              <span class="visionary-card-label">{{ $uc['label'] }}</span>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== TEMPLATES SECTION ===== -->
<section id="templates" class="templates-section">
  <div class="container">
    <div class="templates-header">
      <div class="templates-header-left">
        <span class="section-label">{{ $settings->templates_label ?? 'Templates' }}</span>
        <h2 class="section-heading" style="margin-bottom: 6px;">{{ $settings->templates_heading ?? 'Start with a Professional Template' }}</h2>
        <p style="color: var(--text-muted); font-size: 14px; margin: 0;">{{ $settings->templates_subtitle ?? 'Choose a design you love and make it yours.' }}</p>
      </div>
      <!-- <div class="templates-header-right">
        <a href="{{ route('website-builder.templates') }}" class="btn-view-all">View All Templates <i class="fa-solid fa-arrow-right"></i></a>
      </div> -->
    </div>
    <div class="templates-row">
      @forelse($templates as $tmpl)
      @php
        $isInterior     = ($tmpl->slug === 'interior');
        $isTexigo       = ($tmpl->slug === 'texigo');
        $isConstruction = ($tmpl->slug === 'construction');
        $isEvently      = ($tmpl->slug === 'evently');
        $isRealEstate   = in_array($tmpl->slug, ['real_estate', 'realestate', 'real-estate', 'elitenest']);
        $isSalonSpa     = in_array($tmpl->slug, ['salon_spa', 'salon-spa', 'salonspa', 'glowstudio']);
        $isGymFitness   = in_array($tmpl->slug, ['gym_fitness', 'gym-fitness', 'gymfitness', 'fitzone']);
        $isDoctorClinic = in_array($tmpl->slug, ['doctor_clinic', 'doctor-clinic', 'doctorclinic', 'careplus']);
        $isFinance      = in_array($tmpl->slug, ['finance', 'financia', 'finance_theme']);

        if ($isConstruction) {
            $demoUrl = route('website-builder.templates.construction');
            $previewImg = asset('assets/website_builder/Templates/Construction_agency/herobanner_image.png');
            $badgeText = 'CONSTRUCTION';
            $badgeBg = '#FF6B00';
        } elseif ($isTexigo) {
            $demoUrl = route('website-builder.templates.texigo');
            $previewImg = asset('assets/website_builder/Templates/Texigo_agency/herobanner_image.png');
            $badgeText = 'TAXIGO';
            $badgeBg = '#FFB800';
        } elseif ($isInterior) {
            $demoUrl = route('website-builder.templates.interior');
            $previewImg = asset('assets/website_builder/Templates/Interior_agency/service_styling.png');
            $badgeText = 'INTERIOR';
            $badgeBg = '#8B7355';
        } elseif ($isEvently) {
            $demoUrl = route('website-builder.templates.evently');
            $previewImg = 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=800&auto=format&fit=crop';
            $badgeText = 'EVENTLY';
            $badgeBg = '#6C3CE1';
        } elseif ($isRealEstate) {
            $demoUrl = route('website-builder.templates.real_estate');
            $previewImg = asset('assets/website_builder/Templates/Real_estate/hero_villa.jpg');
            $badgeText = 'REAL ESTATE';
            $badgeBg = '#0B1D38';
        } elseif ($isSalonSpa) {
            $demoUrl = route('website-builder.templates.salon_spa');
            $previewImg = asset('assets/website_builder/Templates/Salon_spa/hero_bride.jpg');
            $badgeText = 'SALON & SPA';
            $badgeBg = '#4A153B';
        } elseif ($isGymFitness) {
            $demoUrl = route('website-builder.templates.gym_fitness');
            $previewImg = asset('assets/website_builder/Templates/Gym_fitness/hero_fitness.jpg');
            $badgeText = 'GYM & FITNESS';
            $badgeBg = '#65A30D';
        } elseif ($isDoctorClinic) {
            $demoUrl = route('website-builder.templates.doctor_clinic');
            $previewImg = asset('assets/website_builder/Templates/Doctor_clinic/hero_banner.webp');
            $badgeText = 'MEDICAL & CLINIC';
            $badgeBg = '#0066CC';
        } elseif ($isFinance) {
            $demoUrl = route('website-builder.templates.finance');
            $previewImg = asset('assets/website_builder/Templates/Finance/hero_couple.jpg');
            $badgeText = 'FINANCE & LOANS';
            $badgeBg = '#0B2447';
        } else {
            $demoUrl = route('website-builder.templates.digital_agency');
            $previewImg = asset('assets/website_builder/Templates/Digital_agency/hero_banner.png');
            $badgeText = 'FEATURED';
            $badgeBg = '#10B981';
        }
      @endphp
      <div class="template-card">
        <div class="template-thumb">
          <img src="{{ $previewImg }}"
               onerror="this.src='{{ asset('assets/website_builder/agency_hero_woman.png') }}';"
               alt="{{ $tmpl->name }}" loading="lazy" style="object-fit: cover; object-position: top;">
          <span class="template-new-badge" style="background: {{ $badgeBg }};">{{ $badgeText }}</span>
        </div>
        <div class="template-body">
          <div class="template-name">{{ $tmpl->name }}</div>
          <div class="template-desc">{{ $tmpl->description }}</div>
          <div class="template-actions" style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 12px;">
            <a href="{{ $demoUrl }}" target="_blank" class="btn-view-demo text-center" style="font-size: 12.5px; padding: 9px 6px; border-radius: 8px; border: 1.5px solid var(--border); color: var(--text-dark); text-decoration: none; font-weight: 600;">View Demo</a>
            <a href="#pricing" onclick="selectTemplateForPurchase('{{ $tmpl->slug ?? 'digital_agency' }}', '{{ addslashes($tmpl->name) }}')" class="btn-purchase text-center border-0 text-white text-decoration-none" style="background: #4F46E5; font-size: 13px; font-weight: 700; padding: 9px 12px; border-radius: 8px; display: block; width: 100%;">Select Theme</a>
          </div>
        </div>
      </div>
      @empty
      <div class="template-card">
        <div class="template-thumb">
          <img src="{{ asset('assets/website_builder/Templates/Digital_agency/hero_banner.png') }}"
               onerror="this.src='{{ asset('assets/website_builder/agency_hero_woman.png') }}';"
               alt="Digital Agency" loading="lazy" style="object-fit: cover; object-position: top;">
          <span class="template-new-badge" style="background: #10B981;">FEATURED</span>
        </div>
        <div class="template-body">
          <div class="template-name">Digital Agency</div>
          <div class="template-desc">Creative digital solutions agency multipage template with dynamic hero, services, portfolio, team, and contact form.</div>
          <div class="template-actions" style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 12px;">
            <a href="{{ route('website-builder.templates.digital_agency') }}" target="_blank" class="btn-view-demo text-center" style="font-size: 12.5px; padding: 9px 6px; border-radius: 8px; border: 1.5px solid var(--border); color: var(--text-dark); text-decoration: none; font-weight: 600;">View Demo</a>
            <a href="#pricing" onclick="selectTemplateForPurchase('digital_agency', 'Digital Agency')" class="btn-purchase text-center border-0 text-white text-decoration-none" style="background: #4F46E5; font-size: 13px; font-weight: 700; padding: 9px 12px; border-radius: 8px; display: block; width: 100%;">Select Theme</a>
          </div>
        </div>
      </div>
      <div class="template-card">
        <div class="template-thumb">
          <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=800&auto=format&fit=crop"
               alt="InteriorCRAFT" loading="lazy" style="object-fit: cover; object-position: top;">
          <span class="template-new-badge" style="background: #8B7355;">INTERIOR</span>
        </div>
        <div class="template-body">
          <div class="template-name">InteriorCRAFT</div>
          <div class="template-desc">Luxury architecture & interior design template with serif typography, bespoke spatial gallery, project portfolio, and consultation booking.</div>
          <div class="template-actions" style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 12px;">
            <a href="{{ route('website-builder.templates.interior') }}" target="_blank" class="btn-view-demo text-center" style="font-size: 12.5px; padding: 9px 6px; border-radius: 8px; border: 1.5px solid var(--border); color: var(--text-dark); text-decoration: none; font-weight: 600;">View Demo</a>
            <a href="#pricing" onclick="selectTemplateForPurchase('interior', 'InteriorCRAFT')" class="btn-purchase text-center border-0 text-white text-decoration-none" style="background: #4F46E5; font-size: 13px; font-weight: 700; padding: 9px 12px; border-radius: 8px; display: block; width: 100%;">Select Theme</a>
          </div>
        </div>
      </div>
      <div class="template-card">
        <div class="template-thumb">
          <img src="{{ asset('assets/website_builder/Templates/Texigo_agency/herobanner_image.png') }}"
               alt="TaxiGo Mobility" loading="lazy" style="object-fit: cover; object-position: top;">
          <span class="template-new-badge" style="background: #FFB800;">TAXIGO</span>
        </div>
        <div class="template-body">
          <div class="template-name">TaxiGo Mobility</div>
          <div class="template-desc">Taxi & cab booking mobility template with dynamic hero, fleet vehicles, trip services, customer testimonials, and quick booking.</div>
          <div class="template-actions" style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 12px;">
            <a href="{{ route('website-builder.templates.texigo') }}" target="_blank" class="btn-view-demo text-center" style="font-size: 12.5px; padding: 9px 6px; border-radius: 8px; border: 1.5px solid var(--border); color: var(--text-dark); text-decoration: none; font-weight: 600;">View Demo</a>
            <a href="#pricing" onclick="selectTemplateForPurchase('texigo', 'TaxiGo Mobility')" class="btn-purchase text-center border-0 text-white text-decoration-none" style="background: #4F46E5; font-size: 13px; font-weight: 700; padding: 9px 12px; border-radius: 8px; display: block; width: 100%;">Select Theme</a>
          </div>
        </div>
      </div>
      <div class="template-card">
        <div class="template-thumb">
          <img src="{{ asset('assets/website_builder/Templates/Construction_agency/herobanner_image.png') }}"
               alt="BuildCraft Construction" loading="lazy" style="object-fit: cover; object-position: top;">
          <span class="template-new-badge" style="background: #FF6B00;">CONSTRUCTION</span>
        </div>
        <div class="template-body">
          <div class="template-name">BuildCraft Construction</div>
          <div class="template-desc">Premium construction company template with dynamic hero, services, project portfolio, team, client testimonials, and contact form.</div>
          <div class="template-actions" style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 12px;">
            <a href="{{ route('website-builder.templates.construction') }}" target="_blank" class="btn-view-demo text-center" style="font-size: 12.5px; padding: 9px 6px; border-radius: 8px; border: 1.5px solid var(--border); color: var(--text-dark); text-decoration: none; font-weight: 600;">View Demo</a>
            <a href="#pricing" onclick="selectTemplateForPurchase('construction', 'BuildCraft Construction')" class="btn-purchase text-center border-0 text-white text-decoration-none" style="background: #4F46E5; font-size: 13px; font-weight: 700; padding: 9px 12px; border-radius: 8px; display: block; width: 100%;">Select Theme</a>
          </div>
        </div>
      </div>
      <div class="template-card">
        <div class="template-thumb">
          <img src="https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=800&auto=format&fit=crop"
               alt="Evently" loading="lazy" style="object-fit: cover; object-position: top;">
          <span class="template-new-badge" style="background: #6C3CE1;">EVENTLY</span>
        </div>
        <div class="template-body">
          <div class="template-name">Evently</div>
          <div class="template-desc">Premium event management &amp; wedding planner template with hero, services, event categories, testimonials, and contact booking.</div>
          <div class="template-actions" style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 12px;">
            <a href="{{ route('website-builder.templates.evently') }}" target="_blank" class="btn-view-demo text-center" style="font-size: 12.5px; padding: 9px 6px; border-radius: 8px; border: 1.5px solid var(--border); color: var(--text-dark); text-decoration: none; font-weight: 600;">View Demo</a>
            <a href="#pricing" onclick="selectTemplateForPurchase('evently', 'Evently')" class="btn-purchase text-center border-0 text-white text-decoration-none" style="background: #4F46E5; font-size: 13px; font-weight: 700; padding: 9px 12px; border-radius: 8px; display: block; width: 100%;">Select Theme</a>
          </div>
        </div>
      </div>
      <div class="template-card">
        <div class="template-thumb">
          <img src="{{ asset('assets/website_builder/Templates/Real_estate/hero_villa.jpg') }}"
               alt="EliteNest Real Estate" loading="lazy" style="object-fit: cover; object-position: center;">
          <span class="template-new-badge" style="background: #0B1D38;">REAL ESTATE</span>
        </div>
        <div class="template-body">
          <div class="template-name">Elite Real Estate</div>
          <div class="template-desc">Luxury real estate &amp; land brokerage template with property &amp; plot carousels, site visit booking, and navy-gold editorial aesthetic.</div>
          <div class="template-actions" style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 12px;">
            <a href="{{ route('website-builder.templates.real_estate') }}" target="_blank" class="btn-view-demo text-center" style="font-size: 12.5px; padding: 9px 6px; border-radius: 8px; border: 1.5px solid var(--border); color: var(--text-dark); text-decoration: none; font-weight: 600;">View Demo</a>
            <a href="#pricing" onclick="selectTemplateForPurchase('real_estate', 'Elite Real Estate')" class="btn-purchase text-center border-0 text-white text-decoration-none" style="background: #4F46E5; font-size: 13px; font-weight: 700; padding: 9px 12px; border-radius: 8px; display: block; width: 100%;">Select Theme</a>
          </div>
        </div>
      </div>
      <div class="template-card">
        <div class="template-thumb">
          <img src="{{ asset('assets/website_builder/Templates/Salon_spa/hero_bride.jpg') }}"
               alt="GlowStudio Salon &amp; Spa" loading="lazy" style="object-fit: cover; object-position: center;">
          <span class="template-new-badge" style="background: #4A153B;">SALON &amp; SPA</span>
        </div>
        <div class="template-body">
          <div class="template-name">GlowStudio Salon &amp; Spa</div>
          <div class="template-desc">Luxury salon, spa &amp; bridal studio template with services showcase, exclusive packages, gallery carousel, and appointment booking.</div>
          <div class="template-actions" style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 12px;">
            <a href="{{ route('website-builder.templates.salon_spa') }}" target="_blank" class="btn-view-demo text-center" style="font-size: 12.5px; padding: 9px 6px; border-radius: 8px; border: 1.5px solid var(--border); color: var(--text-dark); text-decoration: none; font-weight: 600;">View Demo</a>
            <a href="#pricing" onclick="selectTemplateForPurchase('salon_spa', 'GlowStudio Salon &amp; Spa')" class="btn-purchase text-center border-0 text-white text-decoration-none" style="background: #4F46E5; font-size: 13px; font-weight: 700; padding: 9px 12px; border-radius: 8px; display: block; width: 100%;">Select Theme</a>
          </div>
        </div>
      </div>
      @endforelse

      @php
        $comingSoonDesigns = [
          [
            'name' => 'Coming Soon',
            'desc' => 'A brand-new professionally designed template is launching soon.',
            'image' => asset('assets/website_builder/wb_card_events.png'),
          ],
          [
            'name' => 'Coming Soon',
            'desc' => 'A brand-new professionally designed template is launching soon.',
            'image' => asset('assets/website_builder/wb_card_startup.png'),
          ],
        ];
      @endphp
      @foreach($comingSoonDesigns as $cs)
      <div class="template-card">
        <div class="template-thumb" style="position: relative; overflow: hidden;">
          <img src="{{ $cs['image'] }}"
               alt="Coming Soon" loading="lazy"
               style="object-fit: cover; object-position: center; filter: blur(6px); transform: scale(1.08);">
          <div style="position: absolute; inset: 0; background: rgba(15, 23, 42, 0.35); display: flex; align-items: center; justify-content: center;">
            <span style="background: rgba(255,255,255,0.92); color: #0F172A; font-size: 12px; font-weight: 800; letter-spacing: 0.08em; padding: 6px 14px; border-radius: 999px; box-shadow: 0 4px 12px rgba(0,0,0,0.18); text-transform: uppercase;">
              <i class="fa-regular fa-clock me-1" style="color: #4F46E5;"></i> Coming Soon
            </span>
          </div>
        </div>
        <div class="template-body">
          <div class="template-name">{{ $cs['name'] }}</div>
          <div class="template-desc">{{ $cs['desc'] }}</div>
          <div class="template-actions" style="margin-top: 12px;">
            <a href="{{ route('website-builder.checkout') }}" class="btn-purchase text-center border-0 text-white text-decoration-none" style="background: #4F46E5; font-size: 13px; font-weight: 700; padding: 10px 14px; border-radius: 8px; display: block; width: 100%;">
              Register Now <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- ===== PROCESS SECTION ===== -->
<section id="process" class="process-section">
  <div class="container">
    <div class="process-header-outer">
      <div class="process-header-center">
        <span class="section-label">{{ $settings->process_label ?? 'Process' }}</span>
        <h2 class="section-heading" style="margin-bottom: 10px; font-size: clamp(28px,4vw,44px);">{{ $settings->process_heading ?? 'Launch in 3 Simple Steps' }}</h2>
        <p style="color: var(--text-muted); font-size: 14px; max-width: 560px; margin: 0 auto;">{{ $settings->process_subtitle ?? 'Stop wrestling with code. Our visual editor makes website building as easy as editing a document.' }}</p>
      </div>
      <a href="{{ $settings->cta_primary_url ?? '#pricing' }}" class="btn-start-building d-none d-md-inline-flex">Start Building <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="row g-4 align-items-stretch">
      @php
        $processData = $settings->process_data ?? [
          ['step' => '01', 'title' => 'Choose a Template', 'desc' => 'Select from our gallery of professionally designed, conversion-optimized templates.'],
          ['step' => '02', 'title' => 'Customize Content', 'desc' => 'Use our visual editor to update text, images, and colors to match your brand.'],
          ['step' => '03', 'title' => 'Publish to World', 'desc' => 'Connect your custom domain and go live with a single click. SSL included.'],
        ];
        $stepColors = ['#5B4BF5', '#22C55E', '#00B8D9'];
        $iconBgs    = ['#ede9fe', '#dcfce7', '#e0f2fe'];
        $iconColors = ['#5B4BF5', '#16a34a', '#0284c7'];
        $icons      = ['fa-shapes', 'fa-wand-magic-sparkles', 'fa-chart-line'];
      @endphp
      @foreach($processData as $idx => $step)
        <div class="col-md-4 process-card-col">
          @if(!$loop->last)
            <div class="process-arrow-next d-none d-md-block"><i class="fa-solid fa-arrow-right"></i></div>
          @endif
          <div class="process-card">
            <div class="process-card-top">
              <div class="process-step-num" style="background: {{ $stepColors[$idx] ?? '#5B4BF5' }}">{{ $step['step'] }}</div>
              <div class="process-icon-box" style="background: {{ $iconBgs[$idx] ?? '#ede9fe' }}; color: {{ $iconColors[$idx] ?? '#5B4BF5' }}">
                <i class="fa-solid {{ $icons[$idx] ?? 'fa-cube' }}"></i>
              </div>
            </div>
            <h4 class="process-title">{{ $step['title'] }}</h4>
            <p class="process-desc">{{ $step['desc'] }}</p>
          </div>
        </div>
      @endforeach
    </div>
    <!-- Mobile: show start building button below cards -->
    <div class="text-center mt-4 d-md-none">
      <a href="#pricing" class="btn-start-building" style="position:static;transform:none;">Start Building <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- ===== FEATURES SECTION ===== -->
<section id="features" class="features-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">{{ $settings->features_label ?? 'Features' }}</span>
      <h2 class="section-heading" style="margin-bottom: 10px; font-size: clamp(28px,4vw,46px);">{{ $settings->features_heading ?? 'Everything You Need' }}</h2>
      <p style="color: var(--text-muted); font-size: 14px; max-width: 500px; margin: 0 auto;">{{ $settings->features_subtitle ?? "We've packed all the technical heavy lifting into a simple interface." }}</p>
    </div>
    @php
      $featuresData = $settings->features_data ?? [
        ['icon' => 'fa-mobile-screen',       'title' => 'Mobile Optimized',          'desc' => "Looks perfect on every screen size."],
        ['icon' => 'fa-chart-line',           'title' => 'SEO Ready',                 'desc' => "Built to rank high on Google search."],
        ['icon' => 'fa-globe',               'title' => 'Custom Domain',             'desc' => "Connect your own .com instantly."],
        ['icon' => 'fa-bolt',                'title' => 'Fast Hosting',              'desc' => "Lightning fast load times globally."],
        ['icon' => 'fa-shield-halved',       'title' => 'Secure (SSL)',              'desc' => "Free security certificate included."],
        ['icon' => 'fa-rotate',              'title' => 'Analytics',                 'desc' => "Track your visitors easily."],
        ['icon' => 'fa-wand-magic-sparkles', 'title' => 'AI Page Rewriter',          'desc' => "Regenerate or improve any section content anytime."],
        ['icon' => 'fa-users',               'title' => 'Client-Ready White Label',  'desc' => "Create & manage websites for your clients under your own brand."],
      ];
      $iconColors = ['purple','green','blue','red','green','violet','teal','blue'];
    @endphp
    <div class="features-grid">
      @foreach($featuresData as $i => $feat)
        <div class="feature-item">
          <div class="feature-icon-wrap {{ $iconColors[$i % count($iconColors)] ?? 'purple' }}">
            <i class="{{ $formatFaIcon($feat['icon'] ?? 'fa-cube') }}"></i>
          </div>
          <div>
            <div class="feature-title">{{ $feat['title'] }}</div>
            <div class="feature-desc">{{ $feat['desc'] }}</div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- ===== PRICING SECTION ===== -->
<section id="pricing" class="pricing-section" style="background: #FFFFFF !important; position: relative;">
  <div class="container">
    <div class="text-center mb-3">
      <div class="d-flex justify-content-center mb-2">
        <span class="section-label">{{ $settings->pricing_label ?? 'Pricing' }}</span>
      </div>
      <h2 class="section-heading pricing-main-heading" style="display: block; width: 100%; color: #0F172A !important; margin: 0 auto 8px auto;">
        Simple, <span style="background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 50%, #2563EB 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 900;">Transparent Pricing</span>
      </h2>
      <p style="color: #475569 !important; font-size: 15px; font-weight: 600; margin-bottom: 24px;">{{ $settings->pricing_subtitle ?? 'Choose the perfect plan for your needs' }}</p>

      <div id="selectedTemplateNotice" class="alert d-none align-items-center justify-content-between mb-4 shadow-sm mx-auto" style="max-width: 820px; background: linear-gradient(135deg, #EEF2FF 0%, #F0FDF4 100%); border: 1.5px solid #C7D2FE; border-radius: 14px; padding: 14px 22px;">
        <div class="d-flex align-items-center gap-3">
          <div style="width: 40px; height: 40px; background: rgba(91,75,245,0.12); border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="fa-solid fa-palette" style="color: #5B4BF5; font-size: 18px;"></i>
          </div>
          <div>
            <div style="font-size: 11px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">Selected Theme</div>
            <strong id="selectedTemplateTitle" style="font-size: 16px; color: #1E1B4B; font-weight: 800;">Digital Agency</strong>
            <span style="font-size: 12px; color: #10B981; font-weight: 700; margin-left: 8px;"><i class="fa-solid fa-check-circle me-1"></i>Ready to purchase</span>
          </div>
        </div>
        <div class="d-flex align-items-center gap-3">
          <small class="text-muted d-none d-sm-block"><i class="fa-solid fa-hand-pointer me-1"></i> Choose a plan below</small>
          <a href="#templates" style="font-size: 12px; color: #5B4BF5; font-weight: 700; text-decoration: none; white-space: nowrap;"><i class="fa-solid fa-arrow-left me-1"></i>Change Theme</a>
        </div>
      </div>

      <div class="pricing-toggle">
        <button class="active" id="toggleMonthly" onclick="setPricingMode('monthly')">Monthly</button>
        <button id="toggleYearly" onclick="setPricingMode('yearly')">Yearly <span class="save-badge">Save 20%</span></button>
      </div>
    </div>
    <div class="row g-4 justify-content-center align-items-stretch">
      @php
        $packages = $packages ?? collect([]);
        $defaultPackages = [
          [
            'name' => 'Starter', 
            'sub' => 'Perfect for getting started', 
            'monthly_price' => 499, 
            'yearly_price' => 399, 
            'is_popular' => false, 
            'features' => [
              ['name' => 'Portfolio Items: 10', 'enabled' => true],
              ['name' => 'Services Limit: 10', 'enabled' => true],
              ['name' => 'Blog Posts: 10', 'enabled' => true],
              ['name' => 'Custom Domain', 'enabled' => false],
              ['name' => 'Contact Form', 'enabled' => true],
              ['name' => 'Map Section', 'enabled' => false],
              ['name' => 'Call & WhatsApp Buttons', 'enabled' => false],
              ['name' => 'Blog Section', 'enabled' => false],
            ]
          ],
          [
            'name' => 'Pro', 
            'sub' => 'Best for growing businesses', 
            'monthly_price' => 999, 
            'yearly_price' => 799, 
            'is_popular' => true, 
            'features' => [
              ['name' => 'Portfolio Items: 25', 'enabled' => true],
              ['name' => 'Services Limit: 25', 'enabled' => true],
              ['name' => 'Blog Posts: 25', 'enabled' => true],
              ['name' => 'Custom Domain', 'enabled' => true],
              ['name' => 'Contact Form', 'enabled' => true],
              ['name' => 'Map Section', 'enabled' => true],
              ['name' => 'Call & WhatsApp Buttons', 'enabled' => true],
              ['name' => 'Blog Section', 'enabled' => true],
            ]
          ],
          [
            'name' => 'Business', 
            'sub' => 'For large businesses & agencies', 
            'monthly_price' => 1999, 
            'yearly_price' => 1599, 
            'is_popular' => false, 
            'features' => [
              ['name' => 'Portfolio Items: Unlimited', 'enabled' => true],
              ['name' => 'Services Limit: Unlimited', 'enabled' => true],
              ['name' => 'Blog Posts: Unlimited', 'enabled' => true],
              ['name' => 'Custom Domain', 'enabled' => true],
              ['name' => 'Contact Form', 'enabled' => true],
              ['name' => 'Map Section', 'enabled' => true],
              ['name' => 'Call & WhatsApp Buttons', 'enabled' => true],
              ['name' => 'Blog Section', 'enabled' => true],
            ]
          ],
        ];
      @endphp
      @if($packages->count() > 0)
        @foreach($packages as $pkg)
          <div class="col-lg-4 col-md-6 d-flex">
            <div class="pricing-card-wrap w-100 {{ $pkg->is_popular ? 'popular' : '' }}">
              @if($pkg->is_popular)
                <div class="pricing-popular-badge"><i class="fa-solid fa-star text-warning me-1"></i> Most Popular</div>
              @endif
              <div class="pricing-tier-name">{{ $pkg->name }}</div>
              <div class="pricing-price-box">
                <div class="pricing-price-main">
                  <span class="pricing-currency">₹</span>
                  <span class="price-display" data-monthly="{{ $pkg->monthly_price }}" data-yearly="{{ $pkg->yearly_price ?? round($pkg->monthly_price * 0.8) }}">{{ $pkg->monthly_price }}</span>
                  <span class="pricing-period">/month</span>
                </div>
                <div class="pricing-billing-tag">
                  <span class="pricing-billing">Billed monthly</span>
                </div>
              </div>
              <div class="pricing-tier-sub">{{ $pkg->description ?? 'Perfect plan for your needs' }}</div>
              <hr class="pricing-divider">
              <ul class="pricing-features">
                <li>
                  <span class="feature-icon-check"><i class="fa-solid fa-check"></i></span>
                  <span>Portfolio Items: <strong>{{ $pkg->portfolio_limit ?? 100 }}</strong></span>
                </li>
                <li>
                  <span class="feature-icon-check"><i class="fa-solid fa-check"></i></span>
                  <span>Services Limit: <strong>{{ $pkg->services_limit ?? 100 }}</strong></span>
                </li>
                <li>
                  <span class="feature-icon-check"><i class="fa-solid fa-check"></i></span>
                  <span>Blog Posts: <strong>{{ $pkg->blog_limit ?? 10 }}</strong></span>
                </li>

                @php $cdAllowed = $pkg->custom_domain_allowed ?? true; @endphp
                <li class="{{ $cdAllowed ? '' : 'feature-disabled' }}">
                  @if($cdAllowed)
                    <span class="feature-icon-check"><i class="fa-solid fa-check"></i></span>
                  @else
                    <span class="feature-icon-cross"><i class="fa-solid fa-xmark"></i></span>
                  @endif
                  <span>Custom Domain</span>
                </li>

                @php $cfAllowed = $pkg->contact_form_allowed ?? true; @endphp
                <li class="{{ $cfAllowed ? '' : 'feature-disabled' }}">
                  @if($cfAllowed)
                    <span class="feature-icon-check"><i class="fa-solid fa-check"></i></span>
                  @else
                    <span class="feature-icon-cross"><i class="fa-solid fa-xmark"></i></span>
                  @endif
                  <span>Contact Form</span>
                </li>

                @php $msAllowed = $pkg->map_section_allowed ?? true; @endphp
                <li class="{{ $msAllowed ? '' : 'feature-disabled' }}">
                  @if($msAllowed)
                    <span class="feature-icon-check"><i class="fa-solid fa-check"></i></span>
                  @else
                    <span class="feature-icon-cross"><i class="fa-solid fa-xmark"></i></span>
                  @endif
                  <span>Map Section</span>
                </li>

                @php $cwAllowed = $pkg->call_whatsapp_allowed ?? true; @endphp
                <li class="{{ $cwAllowed ? '' : 'feature-disabled' }}">
                  @if($cwAllowed)
                    <span class="feature-icon-check"><i class="fa-solid fa-check"></i></span>
                  @else
                    <span class="feature-icon-cross"><i class="fa-solid fa-xmark"></i></span>
                  @endif
                  <span>Call & WhatsApp Buttons</span>
                </li>

                @php $bgAllowed = $pkg->blog_allowed ?? true; @endphp
                <li class="{{ $bgAllowed ? '' : 'feature-disabled' }}">
                  @if($bgAllowed)
                    <span class="feature-icon-check"><i class="fa-solid fa-check"></i></span>
                  @else
                    <span class="feature-icon-cross"><i class="fa-solid fa-xmark"></i></span>
                  @endif
                  <span>Blog Section</span>
                </li>
              </ul>
              <a href="{{ route('website-builder.checkout', ['template' => request('template', session('selected_template', 'digital_agency')), 'plan' => $pkg->name ?? 'Pro', 'price' => $pkg->monthly_price ?? 0]) }}" class="btn-pricing pkg-choose-btn {{ $pkg->is_popular ? 'filled' : 'outline' }}" data-plan="{{ $pkg->name }}" data-price="{{ $pkg->monthly_price }}" data-base-url="{{ route('website-builder.checkout') }}" onclick="return onChoosePlanClick(this);">
                <span>Choose Plan</span>
                <i class="fa-solid fa-arrow-right btn-arrow"></i>
              </a>
            </div>
          </div>
        @endforeach
      @else
        @foreach($defaultPackages as $pkg)
          <div class="col-lg-4 col-md-6 d-flex">
            <div class="pricing-card-wrap w-100 {{ $pkg['is_popular'] ? 'popular' : '' }}">
              @if($pkg['is_popular'])
                <div class="pricing-popular-badge"><i class="fa-solid fa-star text-warning me-1"></i> Most Popular</div>
              @endif
              <div class="pricing-tier-name">{{ $pkg['name'] }}</div>
              <div class="pricing-price-box">
                <div class="pricing-price-main">
                  <span class="pricing-currency">₹</span>
                  <span class="price-display" data-monthly="{{ $pkg['monthly_price'] }}" data-yearly="{{ $pkg['yearly_price'] }}">{{ $pkg['monthly_price'] }}</span>
                  <span class="pricing-period">/month</span>
                </div>
                <div class="pricing-billing-tag">
                  <span class="pricing-billing">Billed monthly</span>
                </div>
              </div>
              <div class="pricing-tier-sub">{{ $pkg['sub'] }}</div>
              <hr class="pricing-divider">
              <ul class="pricing-features">
                @foreach($pkg['features'] as $feat)
                  @php $featEnabled = $feat['enabled'] ?? true; @endphp
                  <li class="{{ $featEnabled ? '' : 'feature-disabled' }}">
                    @if($featEnabled)
                      <span class="feature-icon-check"><i class="fa-solid fa-check"></i></span>
                    @else
                      <span class="feature-icon-cross"><i class="fa-solid fa-xmark"></i></span>
                    @endif
                    <span>{{ $feat['name'] }}</span>
                  </li>
                @endforeach
              </ul>
              <a href="{{ route('website-builder.checkout', ['template' => request('template', session('selected_template', 'digital_agency')), 'plan' => $pkg['name'] ?? 'Starter', 'price' => $pkg['monthly_price'] ?? 0]) }}" class="btn-pricing pkg-choose-btn {{ $pkg['is_popular'] ? 'filled' : 'outline' }}" data-plan="{{ $pkg['name'] }}" data-price="{{ $pkg['monthly_price'] }}" data-base-url="{{ route('website-builder.checkout') }}" onclick="return onChoosePlanClick(this);">
                <span>Choose Plan</span>
                <i class="fa-solid fa-arrow-right btn-arrow"></i>
              </a>
            </div>
          </div>
        @endforeach
      @endif
    </div>
  </div>
</section>

<!-- ===== TESTIMONIALS SECTION ===== -->
<section class="testimonials-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">{{ $settings->testimonials_label ?? 'Testimonials' }}</span>
      <h2 class="section-heading" style="margin-bottom: 8px;">{{ $settings->testimonials_heading ?? 'Loved by Thousands of Customers' }}</h2>
    </div>
    @php
      $testimonials = $settings->testimonials_data ?? [
        ['name' => 'Sarah Johnson', 'role' => 'Small Business Owner', 'rating' => 5, 'comment' => '"website builder made it so easy to create our business website. The templates are beautiful and the support is excellent!"', 'avatar' => null],
        ['name' => 'Mike Chen', 'role' => 'Freelance Designer', 'rating' => 5, 'comment' => '"As a freelancer, I needed a professional portfolio fast. website builder delivered exactly what I needed."', 'avatar' => null],
        ['name' => 'Emily Davis', 'role' => 'Marketing Manager', 'rating' => 5, 'comment' => '"The AI tools and ease of use are incredible. I built my entire website in just a few hours!"', 'avatar' => null],
      ];
    @endphp
    
    <div class="testimonials-slider-container">
      <!-- Left Manual Arrow -->
      <button type="button" class="testi-nav-btn testi-prev-btn" id="testiPrevBtn" aria-label="Previous Testimonials">
        <i class="fa-solid fa-chevron-left"></i>
      </button>

      <!-- Carousel Viewport -->
      <div class="testimonials-track-wrapper" id="testiTrackWrapper">
        <div class="testimonials-track" id="testiCarouselTrack">
          @foreach($testimonials as $testi)
            <div class="testimonial-slide-item">
              <div class="testimonial-card">
                <div>
                  <div class="testi-stars">
                    @for($s = 0; $s < ($testi['rating'] ?? 5); $s++)
                      <i class="fa-solid fa-star"></i>
                    @endfor
                  </div>
                  <p class="testi-text">{{ $testi['comment'] }}</p>
                </div>
                <div class="testi-author">
                  <div class="testi-avatar">
                    @if(isset($testi['avatar']) && $testi['avatar'])
                      <img src="{{ asset($testi['avatar']) }}" alt="{{ $testi['name'] }}">
                    @else
                      {{ strtoupper(substr($testi['name'], 0, 1)) }}
                    @endif
                  </div>
                  <div>
                    <div class="testi-name">{{ $testi['name'] }}</div>
                    <div class="testi-role">{{ $testi['role'] }}</div>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- Right Manual Arrow -->
      <button type="button" class="testi-nav-btn testi-next-btn" id="testiNextBtn" aria-label="Next Testimonials">
        <i class="fa-solid fa-chevron-right"></i>
      </button>
    </div>

    <!-- Pagination Dots -->
    <div class="testi-dots" id="testiDotsContainer"></div>
  </div>
</section>

<!-- ===== CTA ROCKET BANNER ===== -->
<section class="cta-banner-section">
  <div class="container">
    <div class="cta-banner">
      <div class="cta-banner-content">
        <h2 class="cta-banner-title">{{ $settings->cta_banner_title ?? 'Start Your Professional Website Today' }}</h2>
        <p class="cta-banner-sub">{{ $settings->cta_banner_subtitle ?? 'Join thousands of successful businesses who trust website builder for their online presence.' }}</p>
        <div class="cta-banner-actions">
          <a href="{{ $settings->cta_primary_url ?? '#pricing' }}" class="btn-cta-white">{{ $heroCtaText }} <i class="fa-solid fa-arrow-right"></i></a>
          <a href="{{ route('website-builder.templates') }}" class="btn-cta-outline">View Templates</a>
        </div>
        <div class="cta-trust-row">
          @foreach(($settings->cta_banner_trust ?? ['No credit card required', 'Free forever plan', 'Cancel anytime']) as $trustItem)
            <div class="cta-trust-item"><i class="fa-solid fa-check"></i> {{ $trustItem }}</div>
          @endforeach
        </div>
      </div>
      <!-- footer_cta.png as the right-side visual -->
      <div class="cta-right-image" style="position:relative;z-index:1;flex-shrink:0;">
        <img src="{{ asset('assets/website_builder/footer_cta.png') }}"
             alt="Website Builder CTA"
             style="max-width:500px;width:100%;border-radius:16px;">
      </div>
    </div>
  </div>
</section>

<!-- ===== CONTACT & SUPPORT SECTION ===== -->
<section id="contact" class="contact-section">
  <div class="container">
    <h2 class="section-heading text-center" style="margin-bottom: 8px;">{{ $settings->contact_heading ?? "Let's Build Something Amazing Together" }}</h2>
    <p class="section-sub text-center mx-auto">{{ $settings->contact_subtitle ?? "Have questions? We're here to help!" }}</p>
    <div class="contact-info-grid">
      <div class="contact-info-item">
        <div class="contact-icon-wrap"><i class="fa-solid fa-envelope"></i></div>
        <div>
          <div class="contact-info-label">Email Us</div>
          <div class="contact-info-value">{{ $settings->contact_email ?? 'hello@websitebuilder.com' }}</div>
        </div>
      </div>
      <div class="contact-info-item">
        <div class="contact-icon-wrap" style="background: #DCFCE7; color: #16A34A;"><i class="fa-solid fa-phone"></i></div>
        <div>
          <div class="contact-info-label">Call Us</div>
          <div class="contact-info-value">{{ $settings->contact_phone ?? '+1 (800) 123-4567' }}</div>
        </div>
      </div>
      <div class="contact-info-item">
        <div class="contact-icon-wrap" style="background: #DBEAFE; color: #2563EB;"><i class="fa-solid fa-comments"></i></div>
        <div>
          <div class="contact-info-label">{{ $settings->contact_chat_label ?? 'Live Chat' }}</div>
          <div class="contact-info-value">{{ $settings->contact_chat_value ?? 'Available 24/7' }}</div>
        </div>
      </div>
      <div class="contact-info-item">
        <div class="contact-icon-wrap" style="background: #FEF3C7; color: #D97706;"><i class="fa-solid fa-location-dot"></i></div>
        <div>
          <div class="contact-info-label">Visit Us</div>
          <div class="contact-info-value">{{ $settings->contact_address ?? '123 Business St, New York, NY 10001' }}</div>
        </div>
      </div>
    </div>

    <!-- ===== Interactive Contact Form with reCAPTCHA ===== -->
    <div class="contact-form-wrapper" style="max-width: 860px; margin: 44px auto 0; background: #ffffff; border: 1px solid var(--border); border-radius: 16px; padding: 40px 36px; box-shadow: 0 10px 30px rgba(15,14,23,0.06);">
      <div class="text-center mb-4">
        <h3 style="font-size: 24px; font-weight: 800; color: var(--text-dark); margin-bottom: 6px;">Send Us a Message</h3>
        <p style="font-size: 14px; color: var(--text-muted); margin: 0;">Have questions, feedback, or a project in mind? Reach out and we'll reply shortly.</p>
      </div>

      @if(session('contact_success'))
        <div class="alert alert-success d-flex align-items-center gap-2 mb-4" style="border-radius: 10px; font-size: 14px; font-weight: 600;">
          <i class="fa-solid fa-circle-check fs-5"></i>
          <div>{{ session('contact_success') }}</div>
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger mb-4" style="border-radius: 10px; font-size: 13.5px;">
          <ul class="mb-0 ps-3">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('website-builder.contact.submit') }}" method="POST" id="wbLandingContactForm">
        @csrf
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold small" style="color: var(--text-dark);">Your Name <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0" style="border-color: var(--border); color: var(--text-muted);"><i class="fa-solid fa-user"></i></span>
              <input type="text" class="form-control border-start-0" name="name" value="{{ old('name') }}" placeholder="John Doe" required style="border-color: var(--border); font-size: 14px;">
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold small" style="color: var(--text-dark);">Email Address <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0" style="border-color: var(--border); color: var(--text-muted);"><i class="fa-solid fa-envelope"></i></span>
              <input type="email" class="form-control border-start-0" name="email" value="{{ old('email') }}" placeholder="john@example.com" required style="border-color: var(--border); font-size: 14px;">
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold small" style="color: var(--text-dark);">Phone Number</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0" style="border-color: var(--border); color: var(--text-muted);"><i class="fa-solid fa-phone"></i></span>
              <input type="tel" class="form-control border-start-0" name="phone" value="{{ old('phone') }}" placeholder="+1 (555) 000-0000" style="border-color: var(--border); font-size: 14px;">
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold small" style="color: var(--text-dark);">Subject <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0" style="border-color: var(--border); color: var(--text-muted);"><i class="fa-solid fa-tag"></i></span>
              <input type="text" class="form-control border-start-0" name="subject" value="{{ old('subject') }}" placeholder="How can we help?" required style="border-color: var(--border); font-size: 14px;">
            </div>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold small" style="color: var(--text-dark);">Your Message <span class="text-danger">*</span></label>
            <textarea class="form-control" name="message" rows="4" placeholder="Tell us about your requirements or questions..." required style="border-color: var(--border); font-size: 14px;">{{ old('message') }}</textarea>
          </div>

          @php
            $wbRecaptchaEnabled = (($settings->enable_recaptcha ?? '1') == '1');
            $wbRecaptchaSiteKey = trim($settings->recaptcha_site_key ?? '');
          @endphp

          @if($wbRecaptchaEnabled && !empty($wbRecaptchaSiteKey))
            <div class="col-12 d-flex justify-content-center pt-2">
              <div class="g-recaptcha" data-sitekey="{{ $wbRecaptchaSiteKey }}"></div>
            </div>
          @endif

          <div class="col-12 text-center pt-3">
            <button type="submit" id="btnContactSubmit" class="btn btn-primary px-5 py-2 fw-bold" style="background: var(--primary); border: none; border-radius: 10px; font-size: 15px; box-shadow: 0 4px 14px rgba(91,75,245,0.35); min-width: 220px;">
              <i class="fa-solid fa-paper-plane me-2"></i> Submit Inquiry
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="wb-footer">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <a href="{{ route('website-builder.index') }}" class="footer-logo">
          @if($settings->footer_logo ?? null)
            <img src="{{ asset($settings->footer_logo) }}" alt="{{ $settings->footer_brand_name ?? 'website builder' }}" style="max-height: 60px; height: 75px; width: auto; object-fit: contain;">
          @elseif($settings->header_logo ?? null)
            <img src="{{ asset($settings->header_logo) }}" alt="{{ $settings->footer_brand_name ?? 'website builder' }}" style="max-height: 75px; height: 75px; width: auto; object-fit: contain;">
          @else
            <img src="{{ asset('assets/website_builder/WebsiteBuilder Gradient Logo.png') }}" alt="{{ $settings->footer_brand_name ?? 'Website Builder' }}" style="max-height: 75px; height: 75px; width: auto; object-fit: contain;">
          @endif
        </a>
        <p class="footer-desc">{{ $settings->footer_text ?? 'The easiest way to build professional websites. No coding required.' }}</p>
        <div class="footer-social">
          @foreach(($settings->footer_social ?? [['icon'=>'fa-brands fa-facebook-f','url'=>'#'],['icon'=>'fa-brands fa-twitter','url'=>'#'],['icon'=>'fa-brands fa-linkedin-in','url'=>'#'],['icon'=>'fa-brands fa-instagram','url'=>'#']]) as $social)
            <a href="{{ $social['url'] }}"><i class="{{ $social['icon'] }}"></i></a>
          @endforeach
        </div>
      </div>
      <div class="col-lg-2 col-md-3 col-6">
        <div class="footer-col-title">Products</div>
        <ul class="footer-links">
          @php
            $wbBase = str_contains(request()->getHost(), 'saasreselling') ? 'saasreselling.com' : (request()->getHost() ?: 'saasreselling.com');
            $footerProducts = $settings->footer_products ?? [
              ['name' => 'Website Builder', 'url' => route('website-builder.index')],
              ['name' => 'WhatsApp Bulk', 'url' => 'https://whatsappbulk.' . $wbBase],
              ['name' => 'LaunchShop Ecom', 'url' => 'https://' . $wbBase],
            ];
          @endphp
          @foreach($footerProducts as $fp)
            @if(!empty($fp['name']))
              <li><a href="{{ $fp['url'] ?? '#' }}" target="{{ !empty($fp['url']) && str_starts_with($fp['url'], 'http') ? '_blank' : '_self' }}">{{ $fp['name'] }}</a></li>
            @endif
          @endforeach
        </ul>
      </div>
      <div class="col-lg-2 col-md-3 col-6">
        <div class="footer-col-title">Quick Links</div>
        <ul class="footer-links">
          <li><a href="#features">Features</a></li>
          <li><a href="#templates">Templates</a></li>
          <li><a href="#pricing">Pricing</a></li>
          <li><a href="#">Updates</a></li>
        </ul>
      </div>
      <div class="col-lg-2 col-md-3 col-6">
        <div class="footer-col-title">Company</div>
        <ul class="footer-links">
          <li><a href="#">About Us</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </div>
      <div class="col-lg-2 col-md-3 col-6">
        <div class="footer-col-title">Legal</div>
        <ul class="footer-links">
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms of Service</a></li>
          <li><a href="#">Refund Policy</a></li>
        </ul>
      </div>
    </div>
    <hr class="footer-divider">
    <div class="footer-bottom">
      <span>{{ $settings->footer_copyright ?? '© ' . date('Y') . ' website builder. All rights reserved.' }}</span>
      <span>Made with ❤️ for builders everywhere</span>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Mobile Menu Toggle
  function toggleMobileMenu(btn) {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('active');
    btn.querySelector('i').className = menu.classList.contains('active') ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
  }

  // Close mobile menu when clicking a link
  document.querySelectorAll('#mobileMenu a').forEach(link => {
    link.addEventListener('click', () => {
      document.getElementById('mobileMenu').classList.remove('active');
      document.querySelector('.wb-hamburger i').className = 'fa-solid fa-bars';
    });
  });

  // Pricing Toggle Monthly / Yearly
  function setPricingMode(mode) {
    const isYearly = mode === 'yearly';
    document.getElementById('toggleMonthly').classList.toggle('active', !isYearly);
    document.getElementById('toggleYearly').classList.toggle('active', isYearly);
    document.querySelectorAll('.price-display').forEach(el => {
      el.textContent = isYearly ? el.dataset.yearly : el.dataset.monthly;
    });
    document.querySelectorAll('.pricing-billing').forEach(el => {
      el.textContent = isYearly ? 'Billed yearly' : 'Billed monthly';
    });
    document.querySelectorAll('.btn-pricing').forEach(btn => {
      try {
        let url = new URL(btn.href, window.location.origin);
        let card = btn.closest('.pricing-card-wrap');
        if (card) {
          let priceDisplay = card.querySelector('.price-display');
          if (priceDisplay) {
            let p = isYearly ? priceDisplay.dataset.yearly : priceDisplay.dataset.monthly;
            url.searchParams.set('price', p);
            btn.href = url.toString();
          }
        }
      } catch(e) {}
    });
  }

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      if (href === '#') return;
      const target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // Active nav link on scroll
  const sections = document.querySelectorAll('section[id]');
  window.addEventListener('scroll', () => {
    const scrollY = window.scrollY + 100;
    sections.forEach(sec => {
      const offset = sec.offsetTop;
      const height = sec.offsetHeight;
      const id = sec.getAttribute('id');
      const link = document.querySelector(`.wb-nav-links a[href="#${id}"]`);
      if (link) {
        link.style.color = (scrollY >= offset && scrollY < offset + height) ? '#fff' : '';
      }
    });
  });
</script>

<!-- Razorpay Template Purchase Modal -->
<div class="modal fade" id="razorpayPurchaseModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
      <div class="modal-header bg-dark text-white border-0 py-3">
        <h5 class="modal-title fw-bold fs-6 mb-0">Launch Website Template</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('website-builder.templates.purchase') }}" method="POST" id="purchaseTemplateForm">
        @csrf
        <div class="modal-body p-4">
          <div class="alert alert-info py-2 small mb-3">
            <i class="fa-solid fa-rocket me-1"></i> Quick Template Launch
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold small">Your Full Name</label>
            <input type="text" name="customer_name" class="form-control" placeholder="e.g. Rahul Sharma" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold small">Your Email Address</label>
            <input type="email" name="customer_email" class="form-control" placeholder="name@example.com" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold small">Phone Number (Optional)</label>
            <input type="text" name="customer_phone" class="form-control" placeholder="+91 98765 43210">
          </div>
          <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id_field">
        </div>
        <div class="modal-footer bg-light border-0 py-3">
          <button type="button" class="btn btn-outline-secondary btn-sm rounded-3" data-bs-dismiss="modal">Cancel</button>
          <button type="button" onclick="triggerRazorpayCheckout()" class="btn btn-primary btn-sm rounded-3 fw-bold">
            <i class="fa-solid fa-rocket me-1"></i> Launch Template
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
function setPricingMode(mode) {
  var btnMonthly = document.getElementById('toggleMonthly');
  var btnYearly = document.getElementById('toggleYearly');
  if (!btnMonthly || !btnYearly) return;

  if (mode === 'yearly') {
    btnYearly.classList.add('active');
    btnMonthly.classList.remove('active');
  } else {
    btnMonthly.classList.add('active');
    btnYearly.classList.remove('active');
  }

  var cards = document.querySelectorAll('.pricing-card-wrap');
  cards.forEach(function(card) {
    var priceDisplay = card.querySelector('.price-display');
    var periodEl = card.querySelector('.pricing-period');
    var billingEl = card.querySelector('.pricing-billing');
    var btn = card.querySelector('.btn-pricing');

    if (priceDisplay) {
      var price = (mode === 'yearly') ? priceDisplay.getAttribute('data-yearly') : priceDisplay.getAttribute('data-monthly');
      if (price) {
        priceDisplay.textContent = price;
      }

      if (periodEl) periodEl.textContent = (mode === 'yearly') ? '/year' : '/month';
      if (billingEl) billingEl.textContent = (mode === 'yearly') ? 'Billed annually (Save 20%)' : 'Billed monthly';

      if (btn) {
        btn.setAttribute('data-price', price);
        var href = btn.getAttribute('href');
        if (href) {
          try {
            var url = new URL(href, window.location.origin);
            url.searchParams.set('price', price);
            url.searchParams.set('period', mode);
            btn.setAttribute('href', url.toString());
          } catch(e) {
            if (href.indexOf('price=') !== -1) {
              href = href.replace(/price=\d+/, 'price=' + price);
            } else {
              href += (href.indexOf('?') !== -1 ? '&' : '?') + 'price=' + price;
            }
            btn.setAttribute('href', href);
          }
        }
      }
    }
  });
}

function openPurchaseModal() {
  var myModal = new bootstrap.Modal(document.getElementById('razorpayPurchaseModal'));
  myModal.show();
}

function triggerRazorpayCheckout() {
  var name = document.querySelector('input[name="customer_name"]').value;
  var email = document.querySelector('input[name="customer_email"]').value;
  var phone = document.querySelector('input[name="customer_phone"]').value;

  if(!name || !email) {
    alert('Please enter your name and email address.');
    return;
  }

  var options = {
      "key": "rzp_test_T9UaATIMf1qeO8",
      "amount": "0",
      "currency": "INR",
      "name": "Website Builder",
      "description": "Template Launch",
      "image": "{{ asset('assets/website_builder/Templates/Digital_agency/hero_banner.png') }}",
      "handler": function (response){
          document.getElementById('razorpay_payment_id_field').value = response.razorpay_payment_id;
          document.getElementById('purchaseTemplateForm').submit();
      },
      "prefill": {
          "name": name,
          "email": email,
          "contact": phone
      },
      "theme": {
          "color": "#10B981"
      }
  };
  try {
    var rzp1 = new Razorpay(options);
    rzp1.on('payment.failed', function (response){
        document.getElementById('razorpay_payment_id_field').value = 'PAY_FAILED_' + Math.random().toString(36).substring(7);
        document.getElementById('purchaseTemplateForm').submit();
    });
    rzp1.open();
  } catch(e) {
    // If popup blocked or test fallback
    document.getElementById('razorpay_payment_id_field').value = 'PAY_TEST_' + Math.random().toString(36).substring(7);
    document.getElementById('purchaseTemplateForm').submit();
  }
}
</script>

<!-- Top Right Floating Toast Notification Banner -->
<div id="top_right_toast" class="position-fixed" style="top: 24px; right: 24px; z-index: 999999; display: none; max-width: 380px; animation: slideInRight 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
  <div class="card border-0 shadow-lg p-3 text-white rounded-4 d-flex flex-row align-items-center gap-3" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%); border: 1px solid rgba(255,255,255,0.25) !important; box-shadow: 0 15px 35px rgba(16,185,129,0.3) !important;">
    <div class="fs-3 text-white flex-shrink-0"><i class="fa-solid fa-circle-check"></i></div>
    <div class="flex-grow-1">
      <div class="fw-extrabold small" id="toast_title" style="font-size: 14px; letter-spacing: -0.2px;">Success!</div>
      <div class="small opacity-90" id="toast_message" style="font-size: 13px; line-height: 1.35;">You have selected the theme successfully.</div>
    </div>
    <button type="button" class="btn-close btn-close-white ms-auto small flex-shrink-0" onclick="hideTopRightToast()"></button>
  </div>
</div>

<style>
@keyframes slideInRight {
  from { transform: translateX(100%); opacity: 0; }
  to { transform: translateX(0); opacity: 1; }
}
</style>

<script>
var toastTimer = null;
function showTopRightToast(title, message) {
  var toast = document.getElementById('top_right_toast');
  var tTitle = document.getElementById('toast_title');
  var tMsg = document.getElementById('toast_message');
  if (toast && tTitle && tMsg) {
    tTitle.innerText = title;
    tMsg.innerText = message;
    toast.style.display = 'block';
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(function() {
      hideTopRightToast();
    }, 4500);
  }
}

function showTopLeftToast(title, message) {
  showTopRightToast(title, message);
}

function hideTopRightToast() {
  var toast = document.getElementById('top_right_toast');
  if (toast) toast.style.display = 'none';
}

function hideTopLeftToast() {
  hideTopRightToast();
}

let currentSelectedTemplate = 'digital_agency';

function selectTemplateForPurchase(slug, name) {
  currentSelectedTemplate = slug;
  try { localStorage.setItem('selected_wb_template', slug); } catch(e){}
  var notice = document.getElementById('selectedTemplateNotice');
  var title = document.getElementById('selectedTemplateTitle');
  if (notice && title) {
    title.textContent = name;
    notice.classList.remove('d-none');
    notice.classList.add('d-flex');
  }

  // Update all Choose Plan buttons to carry the selected template slug
  document.querySelectorAll('.pkg-choose-btn').forEach(function(btn) {
    var plan  = btn.getAttribute('data-plan') || 'Pro';
    var price = btn.getAttribute('data-price') || 0;
    var baseUrl = btn.getAttribute('data-base-url') || '{{ route("website-builder.checkout") }}';
    btn.href = baseUrl + '?template=' + encodeURIComponent(slug) + '&plan=' + encodeURIComponent(plan) + '&price=' + price;
  });

  // Display top-left toast notification message
  showTopLeftToast('Theme Selected! 🎉', 'You have selected "' + name + '" successfully! Now pick a plan below.');

  // Scroll smoothly down to the plan/pricing section
  var pricingEl = document.getElementById('pricing');
  if (pricingEl) {
    setTimeout(function() {
      pricingEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 200);
  }
}

function onChoosePlanClick(btn) {
  var selectedTmpl = currentSelectedTemplate || localStorage.getItem('selected_wb_template') || '{{ request("template", session("selected_template", "digital_agency")) }}';
  var plan  = btn.getAttribute('data-plan') || 'Pro';
  var price = btn.getAttribute('data-price') || 0;
  var card  = btn.closest('.pricing-card-wrap');
  if (card) {
    var pDisp = card.querySelector('.price-display');
    if (pDisp && pDisp.textContent) {
      price = pDisp.textContent.trim();
    }
  }
  var baseUrl = btn.getAttribute('data-base-url') || '{{ route("website-builder.checkout") }}';
  window.location.href = baseUrl + '?template=' + encodeURIComponent(selectedTmpl) + '&plan=' + encodeURIComponent(plan) + '&price=' + price;
  return false;
}

document.addEventListener('DOMContentLoaded', function() {
  var urlParams = new URLSearchParams(window.location.search);
  var urlTmpl = urlParams.get('template') || urlParams.get('theme') || urlParams.get('template_slug');
  var rawTmpl = urlTmpl || localStorage.getItem('selected_wb_template');
  if (rawTmpl) {
    var pslug = rawTmpl.toLowerCase().trim();
    if (['interior', 'interiorcraft', 'interior_template'].indexOf(pslug) !== -1) pslug = 'interior';
    else if (['texigo', 'taxigo', 'texigo_agency', 'texigo_theme', 'taxi'].indexOf(pslug) !== -1) pslug = 'texigo';
    else if (['construction', 'buildcraft', 'construction_agency', 'construction_theme', 'build'].indexOf(pslug) !== -1) pslug = 'construction';
    else if (['evently', 'evently_theme', 'event'].indexOf(pslug) !== -1) pslug = 'evently';
    else pslug = 'digital_agency';

    var names = {
      'digital_agency': 'Digital Agency',
      'interior': 'InteriorCRAFT',
      'texigo': 'TaxiGo Mobility',
      'construction': 'BuildCraft Construction',
      'evently': 'Evently'
    };
    if (urlTmpl) {
      selectTemplateForPurchase(pslug, names[pslug] || pslug);
    } else {
      currentSelectedTemplate = pslug;
      document.querySelectorAll('.pkg-choose-btn').forEach(function(btn) {
        var plan  = btn.getAttribute('data-plan') || 'Pro';
        var price = btn.getAttribute('data-price') || 0;
        var baseUrl = btn.getAttribute('data-base-url') || '{{ route("website-builder.checkout") }}';
        btn.href = baseUrl + '?template=' + encodeURIComponent(pslug) + '&plan=' + encodeURIComponent(plan) + '&price=' + price;
      });
    }
  }
});

// ===== TESTIMONIALS AUTO & MANUAL SLIDER =====
(function initTestimonialsSlider() {
  const track = document.getElementById('testiCarouselTrack');
  const prevBtn = document.getElementById('testiPrevBtn');
  const nextBtn = document.getElementById('testiNextBtn');
  const dotsContainer = document.getElementById('testiDotsContainer');
  const wrapper = document.getElementById('testiTrackWrapper');
  if (!track) return;

  const slides = Array.from(track.querySelectorAll('.testimonial-slide-item'));
  if (slides.length === 0) return;

  let currentIndex = 0;
  let autoPlayTimer = null;
  let isHovered = false;

  function getVisibleCount() {
    if (window.innerWidth < 768) return 1; // Mobile: 1 testimonial per view
    if (window.innerWidth < 992) return 2; // Tablet: 2 testimonials per view
    return 3;                              // Laptop/Desktop: 3 testimonials per view
  }

  function getMaxIndex() {
    return Math.max(0, slides.length - getVisibleCount());
  }

  function renderDots() {
    if (!dotsContainer) return;
    dotsContainer.innerHTML = '';
    const maxIdx = getMaxIndex();
    if (maxIdx <= 0) {
      if (prevBtn) prevBtn.style.display = 'none';
      if (nextBtn) nextBtn.style.display = 'none';
      return;
    } else {
      if (prevBtn) prevBtn.style.display = 'flex';
      if (nextBtn) nextBtn.style.display = 'flex';
    }

    for (let i = 0; i <= maxIdx; i++) {
      const dot = document.createElement('button');
      dot.type = 'button';
      dot.className = 'testi-dot' + (i === currentIndex ? ' active' : '');
      dot.setAttribute('aria-label', 'Go to testimonial ' + (i + 1));
      dot.addEventListener('click', function() {
        goToSlide(i);
        startAutoPlay();
      });
      dotsContainer.appendChild(dot);
    }
  }

  function updateDots() {
    if (!dotsContainer) return;
    const dots = dotsContainer.querySelectorAll('.testi-dot');
    dots.forEach((dot, idx) => {
      dot.classList.toggle('active', idx === currentIndex);
    });
  }

  function goToSlide(index) {
    const maxIdx = getMaxIndex();
    if (maxIdx <= 0) {
      currentIndex = 0;
      track.style.transform = 'translateX(0px)';
      updateDots();
      return;
    }

    if (index > maxIdx) {
      currentIndex = 0; // Wrap around to first slide
    } else if (index < 0) {
      currentIndex = maxIdx; // Wrap to last slide
    } else {
      currentIndex = index;
    }

    const firstSlide = slides[0];
    if (firstSlide) {
      const slideWidth = firstSlide.getBoundingClientRect().width;
      const gap = window.innerWidth < 768 ? 16 : 24;
      const moveAmount = currentIndex * (slideWidth + gap);
      track.style.transform = `translateX(-${moveAmount}px)`;
    }
    updateDots();
  }

  function nextSlide() {
    goToSlide(currentIndex + 1);
  }

  function prevSlide() {
    goToSlide(currentIndex - 1);
  }

  function startAutoPlay() {
    stopAutoPlay();
    if (getMaxIndex() > 0 && !isHovered) {
      autoPlayTimer = setInterval(nextSlide, 3800);
    }
  }

  function stopAutoPlay() {
    if (autoPlayTimer) {
      clearInterval(autoPlayTimer);
      autoPlayTimer = null;
    }
  }

  // Manual buttons
  nextBtn?.addEventListener('click', function() {
    nextSlide();
    startAutoPlay();
  });

  prevBtn?.addEventListener('click', function() {
    prevSlide();
    startAutoPlay();
  });

  // Pause on hover (Laptop / Desktop)
  wrapper?.addEventListener('mouseenter', function() {
    isHovered = true;
    stopAutoPlay();
  });

  wrapper?.addEventListener('mouseleave', function() {
    isHovered = false;
    startAutoPlay();
  });

  // Mobile Touch Swipe
  let touchStartX = 0;
  let touchEndX = 0;
  let isTouching = false;

  wrapper?.addEventListener('touchstart', function(e) {
    if (e.touches && e.touches.length > 0) {
      touchStartX = e.touches[0].clientX;
      touchEndX = touchStartX;
      isTouching = true;
      stopAutoPlay();
    }
  }, { passive: true });

  wrapper?.addEventListener('touchmove', function(e) {
    if (!isTouching) return;
    if (e.touches && e.touches.length > 0) {
      touchEndX = e.touches[0].clientX;
    }
  }, { passive: true });

  wrapper?.addEventListener('touchend', function() {
    if (!isTouching) return;
    isTouching = false;
    const swipeDistance = touchStartX - touchEndX;
    if (Math.abs(swipeDistance) > 40) {
      if (swipeDistance > 0) {
        nextSlide();
      } else {
        prevSlide();
      }
    }
    startAutoPlay();
  });

  // Resize handler
  window.addEventListener('resize', function() {
    const maxIdx = getMaxIndex();
    if (currentIndex > maxIdx) currentIndex = maxIdx;
    renderDots();
    goToSlide(currentIndex);
  });

  // Initialize
  renderDots();
  goToSlide(0);
  startAutoPlay();
})();
</script>

@if($settings->custom_css ?? null)
<style>{!! $settings->custom_css !!}</style>
@endif

@if(($settings->enable_recaptcha ?? '1') == '1' && !empty($settings->recaptcha_site_key))
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endif

</body>
</html>
