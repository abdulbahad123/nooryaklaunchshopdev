@extends('website_builder.salon_spa_theme.layout')
@section('title', ($policy['title'] ?? 'Policy') . ' — ' . ($agency->site_title ?? 'GlowStudio'))

@section('content')
<section class="py-5" style="background:var(--ss-plum); color:#fff;">
    <div class="ss-container text-center">
        <h1 class="ss-serif fw-bold mb-0">{{ $policy['title'] ?? 'Policy' }}</h1>
    </div>
</section>
<section class="py-5">
    <div class="ss-container" style="max-width:860px;">
        <div class="bg-white p-4 p-md-5 rounded-4 border" style="line-height:1.8;">
            {!! $policy['content'] ?? '' !!}
        </div>
    </div>
</section>
@endsection
