@extends('website_builder.agency_template.admin.layout')

@section('content')
@php
    $defaults = \App\Models\WebsiteBuilder\WbAgencySetting::createSalonSpaDefaultInstance()->salon_spa_data;
    $ss = \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->salon_spa_data);
    $ss = array_merge($defaults, $ss);
    $heroSlides = !empty($ss['hero_slides']) ? $ss['hero_slides'] : ($defaults['hero_slides'] ?? []);
    $services = !empty($ss['services']) ? $ss['services'] : ($defaults['services'] ?? []);
    $packages = !empty($ss['packages']) ? $ss['packages'] : ($defaults['packages'] ?? []);
    $gallery = !empty($ss['gallery']) ? $ss['gallery'] : ($defaults['gallery'] ?? []);
    $isDemo = session('wb_demo_admin');
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1" style="color:#3B102E;"><i class="fa-solid fa-spa me-2 text-warning"></i>GlowStudio Salon &amp; Spa Manager</h4>
        <p class="text-muted small mb-0">Manage your Hero Slides, Services, Exclusive Packages, About GlowStudio, Gallery, and Newsletter dynamically.</p>
    </div>
    @if(!empty($liveUrl))
        <a href="{{ $liveUrl }}" target="_blank" class="btn btn-sm btn-outline-dark"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Live Site</a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<!-- 1. Studio Details, About & Newsletter Settings -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0"><i class="fa-solid fa-sliders me-2 text-primary"></i>Studio Highlights, About &amp; Newsletter Settings</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('website-builder.agency-admin.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="page" value="home">
            <input type="hidden" name="salon_spa_data_present" value="1">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Logo Tagline</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[logo_tagline]" value="{{ $ss['logo_tagline'] ?? 'Salon • Spa • Bridal Studio' }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Trusted Badge Count</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[trusted_badge_count]" value="{{ $ss['trusted_badge_count'] ?? '50,000+' }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Trusted Badge Label</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[trusted_badge_label]" value="{{ $ss['trusted_badge_label'] ?? 'Happy Clients' }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Services Section Title</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[services_title]" value="{{ $ss['services_title'] ?? 'Our Services' }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Services Section Subtitle</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[services_subtitle]" value="{{ $ss['services_subtitle'] ?? 'Indulge in a world of beauty, relaxation and elegance' }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Packages Section Title</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[packages_title]" value="{{ $ss['packages_title'] ?? 'Our Exclusive Packages' }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Packages Section Subtitle</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[packages_subtitle]" value="{{ $ss['packages_subtitle'] ?? 'Pamper yourself with our curated beauty & wellness packages' }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold small">About Eyebrow</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[about_badge]" value="{{ $ss['about_badge'] ?? 'ABOUT GLOWSTUDIO' }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">About Title</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[about_title]" value="{{ $ss['about_title'] ?? 'Where Beauty Meets Confidence' }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Cursive Accent Text</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[about_script_text]" value="{{ $ss['about_script_text'] ?? 'Unleash Your Inner Glow' }}">
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold small">About Description</label>
                    <textarea class="form-control form-control-sm" rows="2" name="salon_spa_data[about_desc]">{{ $ss['about_desc'] ?? '' }}</textarea>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold small">Years Badge</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[about_years]" value="{{ $ss['about_years'] ?? '10+' }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold small">Years Label</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[about_years_label]" value="{{ $ss['about_years_label'] ?? 'Years of Excellence' }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">About Salon Interior Image</label>
                    <input type="file" class="form-control form-control-sm" name="salon_spa_about_image" accept="image/*">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Gallery Title</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[gallery_title]" value="{{ $ss['gallery_title'] ?? 'Moments of Beauty' }}">
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-semibold small">Newsletter Title</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[newsletter_title]" value="{{ $ss['newsletter_title'] ?? 'Get Exclusive Offers & Beauty Tips!' }}">
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold small">Newsletter Subtitle</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[newsletter_subtitle]" value="{{ $ss['newsletter_subtitle'] ?? 'Subscribe to our newsletter for special discounts.' }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold small">Button Text</label>
                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[newsletter_btn_text]" value="{{ $ss['newsletter_btn_text'] ?? 'Subscribe' }}">
                </div>

                <!-- Hero Highlight Badges (4 Points) -->
                @php
                    $hlDefaults = $defaults['hero_highlights'] ?? [];
                    $hlItems = !empty($ss['hero_highlights']) ? $ss['hero_highlights'] : $hlDefaults;
                @endphp
                <div class="col-12 pt-2 border-top">
                    <label class="form-label fw-bold small text-primary mb-2"><i class="fa-solid fa-sparkles me-1"></i> Hero Banner Highlight Points (4 Badges)</label>
                    <div class="row g-2">
                        @for($hi = 0; $hi < 4; $hi++)
                            @php $hl = $hlItems[$hi] ?? ($hlDefaults[$hi] ?? ['icon' => 'fa-gem', 'title' => '', 'subtitle' => '']); @endphp
                            <div class="col-md-3">
                                <div class="p-2 border rounded bg-light">
                                    <input type="hidden" name="salon_spa_data[hero_highlights][{{ $hi }}][icon]" value="{{ $hl['icon'] ?? 'fa-gem' }}">
                                    <input type="text" class="form-control form-control-sm mb-1" name="salon_spa_data[hero_highlights][{{ $hi }}][title]" value="{{ $hl['title'] ?? '' }}" placeholder="Title (e.g. Premium)">
                                    <input type="text" class="form-control form-control-sm" name="salon_spa_data[hero_highlights][{{ $hi }}][subtitle]" value="{{ $hl['subtitle'] ?? '' }}" placeholder="Subtitle (e.g. Services)">
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- About Us Bullet Points -->
                @php
                    $abDefaults = $defaults['about_bullets'] ?? ['Professional & Experienced Team', 'Premium Products', 'Personalized Care'];
                    $abItems = !empty($ss['about_bullets']) ? $ss['about_bullets'] : $abDefaults;
                @endphp
                <div class="col-12 pt-2 border-top">
                    <label class="form-label fw-bold small text-primary mb-2"><i class="fa-solid fa-circle-check me-1"></i> About Us Checkmark Points</label>
                    <div class="row g-2">
                        @for($bi = 0; $bi < max(3, count($abItems)); $bi++)
                            <div class="col-md-4">
                                <input type="text" class="form-control form-control-sm" name="salon_spa_data[about_bullets][{{ $bi }}]" value="{{ $abItems[$bi] ?? '' }}" placeholder="Bullet Point #{{ $bi + 1 }}">
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
            @if(!$isDemo)
                <div class="mt-3 text-end">
                    <button type="submit" class="btn btn-primary btn-sm px-4 fw-semibold"><i class="fa-solid fa-floppy-disk me-1"></i> Save Settings</button>
                </div>
            @endif
        </form>
    </div>
</div>

@php
    $sections = [
        ['kind' => 'hero_slide', 'title' => 'Hero Banner Slides', 'icon' => 'fa-images', 'items' => $heroSlides, 'addLabel' => 'Add Hero Slide'],
        ['kind' => 'service', 'title' => 'Our Services', 'icon' => 'fa-scissors', 'items' => $services, 'addLabel' => 'Add Service'],
        ['kind' => 'package', 'title' => 'Our Exclusive Packages', 'icon' => 'fa-gift', 'items' => $packages, 'addLabel' => 'Add Package'],
        ['kind' => 'gallery', 'title' => 'Moments of Beauty (Gallery)', 'icon' => 'fa-camera', 'items' => $gallery, 'addLabel' => 'Add Photo'],
    ];
@endphp

@foreach($sections as $sec)
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="fa-solid {{ $sec['icon'] }} me-2 text-primary"></i>{{ $sec['title'] }} ({{ count($sec['items']) }})</h6>
        @if(!$isDemo)
            <a href="{{ route('website-builder.agency-admin.salon_spa.item', ['kind' => $sec['kind']]) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-plus me-1"></i> {{ $sec['addLabel'] }}</a>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:70px;">Image</th>
                        <th>Title</th>
                        <th>Subtitle / Price</th>
                        <th class="text-end" style="width:150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sec['items'] as $idx => $item)
                        @php
                            $imgRaw = trim((string)($item['image'] ?? ''));
                            $imgUrl = $imgRaw ? (str_starts_with($imgRaw, 'http') ? $imgRaw : asset($imgRaw)) : '';
                        @endphp
                        <tr>
                            <td>
                                @if($imgUrl)
                                    <img src="{{ $imgUrl }}" style="width:52px; height:40px; object-fit:cover; border-radius:6px;">
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $item['title'] ?? 'Untitled' }}</td>
                            <td class="small text-muted">{{ $item['subtitle'] ?? ($item['category'] ?? '') }} @if(!empty($item['price'])) · <strong>{{ $item['price'] }}</strong> @endif</td>
                            <td class="text-end">
                                <a href="{{ route('website-builder.agency-admin.salon_spa.item', ['kind' => $sec['kind'], 'index' => $idx]) }}" class="btn btn-xs btn-outline-primary me-1"><i class="fa-solid fa-pen"></i> Edit</a>
                                @if(!$isDemo)
                                    <form action="{{ route('website-builder.agency-admin.salon_spa.item.delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this item?');">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="kind" value="{{ $sec['kind'] }}">
                                        <input type="hidden" name="index" value="{{ $idx }}">
                                        <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No items added yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endforeach
@endsection
