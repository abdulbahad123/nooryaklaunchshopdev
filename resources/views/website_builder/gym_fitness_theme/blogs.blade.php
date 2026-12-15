@extends('website_builder.gym_fitness_theme.layout')
@section('title', 'Blog & Tips — ' . ($agency->site_title ?? 'FitZone'))

@section('content')
@php
    $isCustomDom = request()->attributes->get('is_wb_agency_custom_domain') || request()->attributes->get('wb_custom_domain_resolved');
    $baseSub = !empty($subdomain) ? $subdomain : null;
    $blogs = !empty($agency->blogs_data) && is_array($agency->blogs_data) ? $agency->blogs_data : \App\Models\WebsiteBuilder\WbAgencySetting::createGymFitnessDefaultInstance()->blogs_data;
@endphp

<section class="py-5 text-white" style="background:linear-gradient(135deg, #111827 0%, #1F2937 100%); border-bottom:3px solid var(--gf-lime);">
    <div class="gf-container text-center">
        <div class="small fw-bold text-uppercase mb-2" style="color:var(--gf-lime); letter-spacing:0.08em;">FITNESS JOURNAL</div>
        <h1 class="fw-black mb-2">Latest Blog &amp; Tips</h1>
        <p class="mb-0" style="color:rgba(255,255,255,0.78);">Stay informed with expert workout guides, nutrition advice, and motivation.</p>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="gf-container">
        <div class="row g-4">
            @foreach($blogs as $bIdx => $bl)
                @php
                    $bId = $bl['id'] ?? ($bIdx + 1);
                    $bUrl = $isCustomDom ? url('/blog/' . $bId) : ($baseSub ? route('website-builder.subdomain.blog', ['subdomain' => $baseSub, 'id' => $bId]) : route('website-builder.templates.gym_fitness.blog', ['id' => $bId]));
                    $bImgRaw = trim((string)($bl['image'] ?? 'https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=700'));
                    $bImgUrl = str_starts_with($bImgRaw, 'http') ? $bImgRaw : asset(ltrim($bImgRaw, '/'));
                @endphp
                <div class="col-md-6 col-lg-4">
                    <a href="{{ $bUrl }}" class="card h-100 border rounded-4 overflow-hidden shadow-sm text-decoration-none text-dark">
                        <img src="{{ $bImgUrl }}" alt="{{ $bl['title'] ?? 'Blog' }}" class="w-100" style="height:210px; object-fit:cover;">
                        <div class="card-body p-4">
                            <div class="small text-muted mb-2"><i class="fa-regular fa-calendar me-1" style="color:var(--gf-lime-dark);"></i>{{ $bl['date'] ?? '' }}</div>
                            <h3 class="h5 fw-bold mb-2">{{ $bl['title'] ?? '' }}</h3>
                            <p class="small text-muted mb-3">{{ \Illuminate\Support\Str::limit($bl['excerpt'] ?? ($bl['content'] ?? ''), 110) }}</p>
                            <span class="fw-bold small" style="color:var(--gf-lime-dark);">Read More <i class="fa-solid fa-arrow-right ms-1"></i></span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
