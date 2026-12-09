@extends('website_builder.real_estate_theme.layout')

@section('content')
@php
    $agency = $agency ?? ($interior ?? \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance());
    $sub = $subdomain ?? null;
    $blogsUrl = $sub ? route('website-builder.subdomain.blogs', ['subdomain' => $sub]) : route('website-builder.templates.real_estate.blogs');
    $bImg = !empty($blog['image']) ? (str_starts_with($blog['image'], 'http') ? $blog['image'] : asset($blog['image'])) : asset('assets/website_builder/Templates/Real_estate/property_villa.jpg');
@endphp

<section class="re-subpage-hero">
    <div class="re-container">
        <div class="re-eyebrow-lines" style="color:#f3cd7a;">{{ $blog['category'] ?? 'Article' }}</div>
        <h1>{{ $blog['title'] ?? 'Real Estate Insights' }}</h1>
        <p>{{ $blog['date'] ?? '' }} • By {{ $blog['author'] ?? 'EliteNest Team' }}</p>
    </div>
</section>

<section style="padding:48px 0 64px;">
    <div class="re-container" style="max-width:860px;">
        <img src="{{ $bImg }}" alt="{{ $blog['title'] ?? '' }}" style="width:100%;max-height:420px;object-fit:cover;border-radius:16px;margin-bottom:26px;">
        <div style="background:#fff;border:1px solid rgba(212,161,62,0.28);border-radius:16px;padding:28px;line-height:1.8;color:#334155;font-size:15.5px;">
            {!! nl2br(e($blog['content'] ?? ($blog['excerpt'] ?? ''))) !!}
        </div>
        <div style="margin-top:24px;">
            <a href="{{ $blogsUrl }}" class="re-btn-gold"><i class="fa-solid fa-arrow-left"></i> Back to All Articles</a>
        </div>
    </div>
</section>
@endsection
