@extends('website_builder.gym_fitness_theme.layout')
@section('title', ($policy['title'] ?? 'Policy') . ' — ' . ($agency->site_title ?? 'FitZone'))

@section('content')
<section class="py-5 bg-light">
    <div class="gf-container" style="max-width:860px;">
        <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm">
            <h1 class="fw-black text-dark mb-3">{{ $policy['title'] ?? 'Policy' }}</h1>
            <div class="text-muted" style="line-height:1.8;">{!! $policy['content'] ?? '<p>Policy details coming soon.</p>' !!}</div>
        </div>
    </div>
</section>
@endsection
