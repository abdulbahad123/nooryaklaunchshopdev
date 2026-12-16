@extends('website_builder.doctor_clinic_theme.layout')

@section('content')
@php
    $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
    $baseSub = !empty($subdomain) ? $subdomain : null;
    $blogsUrl = $isCustomDom ? url('/blogs') : ($baseSub ? route('website-builder.subdomain.blogs', ['subdomain' => $baseSub]) : route('website-builder.templates.doctor_clinic.blogs'));
    $bImgRaw = trim((string)($blog['image'] ?? 'assets/website_builder/Templates/Doctor_clinic/blog_checkup.jpg'));
    $bImgUrl = str_starts_with($bImgRaw, 'http') ? $bImgRaw : asset(ltrim($bImgRaw, '/'));
@endphp

<section class="py-5 bg-white">
    <div class="dc-container" style="max-width:860px;">
        <a href="{{ $blogsUrl }}" class="dc-btn-outline mb-4"><i class="fa-solid fa-arrow-left"></i> Back to Articles</a>
        <div class="text-muted small mb-2">
            <span class="badge bg-primary-subtle text-primary me-2">{{ $blog['category'] ?? 'Healthcare' }}</span>
            <i class="fa-regular fa-calendar me-1"></i>{{ $blog['date'] ?? '' }} &bull; By {{ $blog['author'] ?? 'CarePlus Team' }}
        </div>
        <h1 class="fw-extrabold mb-4">{{ $blog['title'] ?? 'Medical Article' }}</h1>
        <img src="{{ $bImgUrl }}" alt="{{ $blog['title'] ?? '' }}" class="w-100 rounded-4 mb-4" style="max-height:420px; object-fit:cover;">
        <p class="lead text-dark mb-3">{{ $blog['excerpt'] ?? '' }}</p>
        <div class="text-muted" style="line-height:1.8;">{!! nl2br(e($blog['content'] ?? '')) !!}</div>
    </div>
</section>
@endsection
