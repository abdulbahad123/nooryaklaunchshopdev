@extends('website_builder.real_estate_theme.layout')

@section('content')
<section class="re-subpage-hero">
    <div class="re-container">
        <div class="re-eyebrow-lines" style="color:#f3cd7a;">Legal &amp; Compliance</div>
        <h1>{{ $policy['title'] ?? 'Policy' }}</h1>
    </div>
</section>

<section style="padding:48px 0 64px;">
    <div class="re-container" style="max-width:860px;">
        <div style="background:#fff;border:1px solid rgba(212,161,62,0.28);border-radius:16px;padding:30px;line-height:1.8;color:#334155;font-size:15px;">
            {!! $policy['content'] ?? '<p>All real estate listings, land titles, and client inquiries are handled in accordance with applicable privacy and brokerage regulations.</p>' !!}
        </div>
    </div>
</section>
@endsection
