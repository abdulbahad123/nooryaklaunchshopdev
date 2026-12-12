@extends('website_builder.salon_spa_theme.layout')
@section('title', ($blog['title'] ?? 'Article') . ' — ' . ($agency->site_title ?? 'GlowStudio'))

@section('content')
@php
    $bImgRaw = trim((string)($blog['image'] ?? 'assets/website_builder/Templates/Salon_spa/svc_skin.jpg'));
    $bImg = str_starts_with($bImgRaw, 'http') ? $bImgRaw : asset($bImgRaw);
@endphp
<section class="py-5" style="background:var(--ss-plum); color:#fff;">
    <div class="ss-container text-center">
        <div class="ss-sec-eyebrow text-warning">{{ $blog['category'] ?? 'BEAUTY JOURNAL' }}</div>
        <h1 class="ss-serif fw-bold mb-2">{{ $blog['title'] ?? '' }}</h1>
        <p class="small mb-0" style="color:rgba(255,255,255,0.78);">By {{ $blog['author'] ?? 'GlowStudio Experts' }} · {{ $blog['date'] ?? '' }}</p>
    </div>
</section>
<section class="py-5">
    <div class="ss-container" style="max-width:860px;">
        <img src="{{ $bImg }}" alt="{{ $blog['title'] ?? '' }}" class="w-100 rounded-4 shadow-sm mb-4" style="max-height:420px; object-fit:cover;">
        <div class="bg-white p-4 p-md-5 rounded-4 border">
            <p class="lead text-muted mb-3">{{ $blog['excerpt'] ?? '' }}</p>
            <div style="line-height:1.8; font-size:15.5px;">{!! nl2br(e($blog['content'] ?? ($blog['excerpt'] ?? ''))) !!}</div>
        </div>
    </div>
</section>
@endsection
