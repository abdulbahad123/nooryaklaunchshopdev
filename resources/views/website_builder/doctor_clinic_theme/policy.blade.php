@extends('website_builder.doctor_clinic_theme.layout')

@section('content')
<section class="py-5 bg-white">
    <div class="dc-container" style="max-width:860px;">
        <h1 class="fw-extrabold mb-3">{{ $policy['title'] ?? 'Policy' }}</h1>
        <div class="text-muted" style="line-height:1.8;">{!! $policy['content'] ?? '<p>Standard clinic privacy and patient care policy.</p>' !!}</div>
    </div>
</section>
@endsection
