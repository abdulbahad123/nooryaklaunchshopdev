@extends('website_builder.gym_fitness_theme.layout')
@section('title', ($blog['title'] ?? 'Article') . ' — ' . ($agency->site_title ?? 'FitZone'))

@section('content')
@php
    $bImgRaw = trim((string)($blog['image'] ?? 'https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=900'));
    $bImgUrl = str_starts_with($bImgRaw, 'http') ? $bImgRaw : asset(ltrim($bImgRaw, '/'));
@endphp
<section class="py-5 bg-light">
    <div class="gf-container" style="max-width:860px;">
        <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm">
            <div class="small fw-bold text-uppercase mb-2" style="color:var(--gf-lime-dark);">{{ $blog['category'] ?? 'Fitness' }} &bull; {{ $blog['date'] ?? '' }}</div>
            <h1 class="fw-black text-dark mb-4">{{ $blog['title'] ?? '' }}</h1>
            <img src="{{ $bImgUrl }}" alt="{{ $blog['title'] ?? '' }}" class="w-100 rounded-4 mb-4" style="max-height:420px; object-fit:cover;">
            <div class="text-muted" style="line-height:1.8; font-size:15.5px;">
                {!! nl2br(e($blog['content'] ?? ($blog['excerpt'] ?? ''))) !!}
            </div>
        </div>
    </div>
</section>
@endsection
