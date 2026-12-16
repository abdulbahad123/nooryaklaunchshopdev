@extends('website_builder.doctor_clinic_theme.layout')

@section('content')
@php
    $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
    $baseSub = !empty($subdomain) ? $subdomain : null;
    $blogs = !empty($agency->blogs_data) && is_array($agency->blogs_data) ? $agency->blogs_data : \App\Models\WebsiteBuilder\WbAgencySetting::createDoctorClinicDefaultInstance()->blogs_data;
@endphp

<section style="background:linear-gradient(135deg,#0A2540 0%,#004C99 100%); color:#fff; padding:56px 0;">
    <div class="dc-container text-center">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(14,165,233,0.22); color:#7DD3FC;">Health Tips &amp; News</span>
        <h1 class="fw-extrabold display-5 mb-2">Medical Articles &amp; Guides</h1>
        <p class="mx-auto text-white-50 mb-0" style="max-width:640px;">Evidence-based wellness advice from our certified physicians and dentists.</p>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="dc-container">
        <div class="row g-4">
            @foreach($blogs as $bIdx => $bl)
                @php
                    $bId = $bl['id'] ?? ($bIdx + 1);
                    $bUrl = $isCustomDom ? url('/blog/' . $bId) : ($baseSub ? route('website-builder.subdomain.blog', ['subdomain' => $baseSub, 'id' => $bId]) : route('website-builder.templates.doctor_clinic.blog', ['id' => $bId]));
                    $bImgRaw = trim((string)($bl['image'] ?? 'assets/website_builder/Templates/Doctor_clinic/blog_checkup.jpg'));
                    $bImgUrl = str_starts_with($bImgRaw, 'http') ? $bImgRaw : asset(ltrim($bImgRaw, '/'));
                @endphp
                <div class="col-md-4">
                    <a href="{{ $bUrl }}" class="dc-blog-card d-block h-100">
                        <img src="{{ $bImgUrl }}" alt="{{ $bl['title'] ?? '' }}">
                        <div class="dc-blog-body">
                            <div class="text-muted small mb-1"><i class="fa-regular fa-calendar me-1 text-primary"></i>{{ $bl['date'] ?? '' }}</div>
                            <h4 class="fw-bold text-dark fs-5 mb-2">{{ $bl['title'] ?? '' }}</h4>
                            <p class="small text-muted mb-0">{{ $bl['excerpt'] ?? '' }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
