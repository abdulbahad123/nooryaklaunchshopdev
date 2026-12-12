@extends('website_builder.salon_spa_theme.layout')
@section('title', 'Beauty & Wellness Blog — ' . ($agency->site_title ?? 'GlowStudio'))

@section('content')
@php
    $blogs = !empty($agency->blogs_data) ? $agency->blogs_data : (\App\Models\WebsiteBuilder\WbAgencySetting::createSalonSpaDefaultInstance()->blogs_data);
    $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
    $baseSub = !empty($subdomain) ? $subdomain : null;
@endphp
<section class="py-5" style="background:var(--ss-plum); color:#fff;">
    <div class="ss-container text-center">
        <div class="ss-sec-eyebrow text-warning">BEAUTY JOURNAL</div>
        <h1 class="ss-serif fw-bold mb-2">Beauty, Bridal &amp; Wellness Tips</h1>
        <p class="mb-0" style="color:rgba(255,255,255,0.8);">Expert skincare routines, bridal inspiration, and self-care guides.</p>
    </div>
</section>
<section class="py-5">
    <div class="ss-container">
        <div class="row g-4">
            @foreach($blogs as $bi => $blog)
                @php
                    $bId = $blog['id'] ?? ($bi + 1);
                    $bImgRaw = trim((string)($blog['image'] ?? 'assets/website_builder/Templates/Salon_spa/svc_skin.jpg'));
                    $bImg = str_starts_with($bImgRaw, 'http') ? $bImgRaw : asset($bImgRaw);
                    $bUrl = $isCustomDom ? url('/blog/' . $bId) : ($baseSub ? route('website-builder.subdomain.blog', ['subdomain' => $baseSub, 'id' => $bId]) : route('website-builder.templates.salon_spa.blog', ['id' => $bId]));
                @endphp
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="{{ $bImg }}" alt="{{ $blog['title'] ?? '' }}" style="height:210px; object-fit:cover;">
                        <div class="card-body p-4 d-flex flex-column">
                            <span class="small fw-semibold mb-1" style="color:#B5335E;">{{ $blog['category'] ?? 'Beauty' }} · {{ $blog['date'] ?? '' }}</span>
                            <h5 class="ss-serif fw-bold mb-2">{{ $blog['title'] ?? '' }}</h5>
                            <p class="small text-muted flex-grow-1">{{ $blog['excerpt'] ?? '' }}</p>
                            <a href="{{ $bUrl }}" class="fw-bold text-decoration-none" style="color:var(--ss-plum);">Read More <i class="fa-solid fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
