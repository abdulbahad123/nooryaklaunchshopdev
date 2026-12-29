@extends('website_builder.finance_theme.layout')

@section('title', ($policy['title'] ?? 'Policy') . ' — ' . ($agency->site_title ?? 'Financia'))

@section('content')
<section class="container py-5" style="max-width:860px;">
  <div class="card border rounded-4 p-4 p-md-5 shadow-sm">
    <h1 class="fw-bold mb-3" style="color:#0B2447;">{{ $policy['title'] ?? 'Policy' }}</h1>
    <div style="line-height:1.8;color:#334155;">{!! $policy['content'] ?? '<p>Policy details coming soon.</p>' !!}</div>
  </div>
</section>
@endsection
