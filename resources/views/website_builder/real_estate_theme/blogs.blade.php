@extends('website_builder.real_estate_theme.layout')

@section('content')
@php
    $agency = $agency ?? ($interior ?? \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance());
    $blogs = !empty($agency->blogs_data) ? $agency->blogs_data : \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance()->blogs_data;
    $sub = $subdomain ?? null;
@endphp

<section class="re-subpage-hero">
    <div class="re-container">
        <div class="re-eyebrow-lines" style="color:#f3cd7a;">Real Estate Insights</div>
        <h1>Property &amp; Investment Articles</h1>
        <p>Market reports, land acquisition checklists, and luxury living guides from EliteNest advisors.</p>
    </div>
</section>

<section style="padding:52px 0;">
    <div class="re-container">
        <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(310px, 1fr));gap:24px;">
            @foreach($blogs as $bi => $blog)
                @php
                    $bId = $blog['id'] ?? ($bi + 1);
                    $bUrl = $sub
                        ? route('website-builder.subdomain.blog', ['subdomain' => $sub, 'id' => $bId])
                        : route('website-builder.templates.real_estate.blog', ['id' => $bId]);
                    $bImg = !empty($blog['image']) ? (str_starts_with($blog['image'], 'http') ? $blog['image'] : asset($blog['image'])) : asset('assets/website_builder/Templates/Real_estate/property_villa.jpg');
                @endphp
                <article class="re-prop-card" style="flex:none;border:1px solid rgba(212,161,62,0.25);">
                    <div class="re-card-media" style="height:195px;">
                        <img src="{{ $bImg }}" alt="{{ $blog['title'] ?? 'Article' }}">
                        <span class="re-badge-status">{{ $blog['category'] ?? 'Insights' }}</span>
                    </div>
                    <div class="re-card-body">
                        <div style="font-size:12px;color:#64748b;margin-bottom:6px;">{{ $blog['date'] ?? '' }} • {{ $blog['author'] ?? 'EliteNest' }}</div>
                        <h3 class="re-card-title" style="font-size:17px;margin-bottom:8px;">{{ $blog['title'] ?? '' }}</h3>
                        <p style="font-size:13.5px;color:#475569;line-height:1.55;margin:0 0 14px;">{{ $blog['excerpt'] ?? '' }}</p>
                        <a href="{{ $bUrl }}" class="re-btn-gold" style="align-self:flex-start;padding:7px 14px;font-size:12px;">Read Article <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
