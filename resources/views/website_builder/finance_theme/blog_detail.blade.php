@extends('website_builder.finance_theme.layout')

@section('title', ($blog['title'] ?? 'Financial Insight') . ' — ' . ($agency->site_title ?? 'Financia'))

@section('content')
<section class="container py-5" style="max-width:860px;">
  <div class="card border rounded-4 overflow-hidden shadow-sm">
    @if(!empty($blog['image']))
      <img src="{{ resolveWebsiteBuilderImage($blog['image']) }}" alt="{{ $blog['title'] ?? 'Blog' }}" style="width:100%;max-height:360px;object-fit:cover;">
    @endif
    <div class="card-body p-4 p-md-5">
      <div class="small text-muted mb-2">{{ $blog['category'] ?? 'Finance' }} • {{ $blog['date'] ?? '' }} • {{ $blog['author'] ?? 'Financia Advisory' }}</div>
      <h1 class="fw-bold mb-3" style="color:#0B2447;">{{ $blog['title'] ?? '' }}</h1>
      <p style="line-height:1.8;color:#334155;">{{ $blog['content'] ?? $blog['excerpt'] ?? '' }}</p>
    </div>
  </div>
</section>
@endsection
