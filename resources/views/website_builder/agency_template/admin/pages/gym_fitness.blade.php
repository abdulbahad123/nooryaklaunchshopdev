@extends('website_builder.agency_template.admin.layout')
@section('title', 'FitZone Gym & Fitness Manager')

@section('content')
@php
    $gfDefaults = \App\Models\WebsiteBuilder\WbAgencySetting::createGymFitnessDefaultInstance()->gym_fitness_data;
    $gfRaw = \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->gym_fitness_data ?? []);
    $gf = array_merge($gfDefaults, $gfRaw);

    $heroSlides = !empty($gf['hero_slides']) ? array_values($gf['hero_slides']) : ($gfDefaults['hero_slides'] ?? []);
    $classes    = !empty($gf['classes']) ? array_values($gf['classes']) : ($gfDefaults['classes'] ?? []);
    $plans      = !empty($gf['plans']) ? array_values($gf['plans']) : ($gfDefaults['plans'] ?? []);
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-extrabold mb-1"><i class="fa-solid fa-dumbbell text-success me-2"></i>FitZone Gym &amp; Fitness Manager</h3>
        <p class="text-muted small mb-0">Manage Hero Slides, About FitZone, Trainers/Classes/Pricing headings, Fitness Classes, and Monthly/Yearly Plans dynamically.</p>
    </div>
    <a href="{{ $liveUrl ?? route('website-builder.templates.gym_fitness') }}" target="_blank" class="btn btn-outline-dark btn-sm fw-bold">
        <i class="fa-solid fa-up-right-from-square me-1"></i> View Live Site
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<form action="{{ route('website-builder.agency-admin.update') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    @csrf
    <input type="hidden" name="gym_fitness_data_present" value="1">
    <h5 class="fw-bold mb-3"><i class="fa-solid fa-sliders text-primary me-2"></i>Gym Studio, About, Sections &amp; Newsletter Settings</h5>

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Brand Tagline</label>
            <input type="text" class="form-control" name="gym_fitness_data[logo_tagline]" value="{{ $gf['logo_tagline'] ?? 'Stronger. Healthier. Happier.' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Header CTA Text</label>
            <input type="text" class="form-control" name="gym_fitness_data[header_cta_text]" value="{{ $gf['header_cta_text'] ?? 'Join Now' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Pricing Save Badge</label>
            <input type="text" class="form-control" name="gym_fitness_data[pricing_save_badge]" value="{{ $gf['pricing_save_badge'] ?? 'Save 20%' }}">
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-semibold">About Eyebrow</label>
            <input type="text" class="form-control" name="gym_fitness_data[about_eyebrow]" value="{{ $gf['about_eyebrow'] ?? 'ABOUT FITZONE' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">About Title (use Enter for line break)</label>
            <textarea class="form-control" rows="2" name="gym_fitness_data[about_title]">{{ $gf['about_title'] ?? "More Than a Gym\nIt's a Lifestyle" }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">About Video / Target URL</label>
            <input type="text" class="form-control" name="gym_fitness_data[about_video_url]" value="{{ $gf['about_video_url'] ?? '#classes' }}">
        </div>

        <div class="col-md-8">
            <label class="form-label small fw-semibold">About Description</label>
            <textarea class="form-control" rows="3" name="gym_fitness_data[about_desc]">{{ $gf['about_desc'] ?? '' }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">About Image</label>
            <input type="file" class="form-control mb-1" name="gym_fitness_about_image" accept="image/*">
            <input type="text" class="form-control form-control-sm" name="gym_fitness_data[about_image]" value="{{ $gf['about_image'] ?? '' }}" placeholder="Image URL or path">
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-semibold">Trainers Title</label>
            <input type="text" class="form-control" name="gym_fitness_data[trainers_title]" value="{{ $gf['trainers_title'] ?? 'Our Expert Trainers' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Trainers Subtitle</label>
            <input type="text" class="form-control" name="gym_fitness_data[trainers_subtitle]" value="{{ $gf['trainers_subtitle'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Trainers Button Text</label>
            <input type="text" class="form-control" name="gym_fitness_data[trainers_btn_text]" value="{{ $gf['trainers_btn_text'] ?? 'Meet Our Trainers' }}">
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-semibold">Classes Title</label>
            <input type="text" class="form-control" name="gym_fitness_data[classes_title]" value="{{ $gf['classes_title'] ?? 'Fitness Classes' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Classes Subtitle</label>
            <input type="text" class="form-control" name="gym_fitness_data[classes_subtitle]" value="{{ $gf['classes_subtitle'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Classes Button Text</label>
            <input type="text" class="form-control" name="gym_fitness_data[classes_btn_text]" value="{{ $gf['classes_btn_text'] ?? 'View All Classes' }}">
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-semibold">Pricing Title</label>
            <input type="text" class="form-control" name="gym_fitness_data[pricing_title]" value="{{ $gf['pricing_title'] ?? 'Our Pricing Plans' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Pricing Subtitle</label>
            <input type="text" class="form-control" name="gym_fitness_data[pricing_subtitle]" value="{{ $gf['pricing_subtitle'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Pricing Right Side Image</label>
            <input type="file" class="form-control mb-1" name="gym_fitness_pricing_image" accept="image/*">
            <input type="text" class="form-control form-control-sm" name="gym_fitness_data[pricing_image]" value="{{ $gf['pricing_image'] ?? '' }}" placeholder="Image URL or path">
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-semibold">Testimonials Title</label>
            <input type="text" class="form-control" name="gym_fitness_data[testimonials_title]" value="{{ $gf['testimonials_title'] ?? 'What Our Members Say' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Testimonials Subtitle</label>
            <input type="text" class="form-control" name="gym_fitness_data[testimonials_subtitle]" value="{{ $gf['testimonials_subtitle'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Testimonials Side Member Image</label>
            <input type="file" class="form-control mb-1" name="gym_fitness_testimonial_banner_image" accept="image/*">
            <input type="text" class="form-control form-control-sm" name="gym_fitness_data[testimonial_banner_image]" value="{{ $gf['testimonial_banner_image'] ?? '' }}">
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-semibold">Blog Section Left Title</label>
            <input type="text" class="form-control" name="gym_fitness_data[blog_title]" value="{{ $gf['blog_title'] ?? 'Latest Blog & Tips' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Blog Section Left Subtitle</label>
            <input type="text" class="form-control" name="gym_fitness_data[blog_subtitle]" value="{{ $gf['blog_subtitle'] ?? 'Stay informed with expert tips and fitness advice.' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Blog Section Left Button Text</label>
            <input type="text" class="form-control" name="gym_fitness_data[blog_btn_text]" value="{{ $gf['blog_btn_text'] ?? 'View All Blogs' }}">
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-semibold">Blog Right CTA Title</label>
            <input type="text" class="form-control" name="gym_fitness_data[newsletter_title]" value="{{ $gf['newsletter_title'] ?? 'Book Your Fitness Package' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Blog Right CTA Subtitle</label>
            <input type="text" class="form-control" name="gym_fitness_data[newsletter_subtitle]" value="{{ $gf['newsletter_subtitle'] ?? 'Reserve your membership plan or start a 7-day free trial today.' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Blog Right CTA Button Text</label>
            <input type="text" class="form-control" name="gym_fitness_data[newsletter_btn_text]" value="{{ $gf['newsletter_btn_text'] ?? 'Book Package' }}">
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary fw-bold px-4"><i class="fa-solid fa-save me-1"></i> Save Gym Settings</button>
    </div>
</form>

<!-- 1. HERO SLIDES LIST -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0"><i class="fa-solid fa-images text-success me-2"></i>Hero Banner Slides ({{ count($heroSlides) }})</h5>
        <a href="{{ route('website-builder.agency-admin.gym_fitness.item', ['kind' => 'hero_slide']) }}" class="btn btn-sm btn-success fw-bold">+ Add Hero Slide</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small"><tr><th>#</th><th>Image</th><th>Title</th><th>Eyebrow</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach($heroSlides as $idx => $sl)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td><img src="{{ str_starts_with($sl['image'] ?? '', 'http') ? $sl['image'] : asset(ltrim($sl['image'] ?? '', '/')) }}" style="width:64px; height:40px; object-fit:cover; border-radius:6px;"></td>
                        <td class="fw-bold">{{ str_replace(["\r\n", "\n"], ' ', $sl['title'] ?? '') }}</td>
                        <td class="small text-muted">{{ $sl['eyebrow'] ?? '' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('website-builder.agency-admin.gym_fitness.item', ['kind' => 'hero_slide', 'index' => $idx]) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i> Edit</a>
                            <form action="{{ route('website-builder.agency-admin.gym_fitness.item.delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this hero slide?');">
                                @csrf @method('DELETE')
                                <input type="hidden" name="kind" value="hero_slide"><input type="hidden" name="index" value="{{ $idx }}">
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- 2. FITNESS CLASSES LIST -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0"><i class="fa-solid fa-fire text-danger me-2"></i>Fitness Classes ({{ count($classes) }})</h5>
        <a href="{{ route('website-builder.agency-admin.gym_fitness.item', ['kind' => 'class']) }}" class="btn btn-sm btn-success fw-bold">+ Add Class</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small"><tr><th>#</th><th>Image</th><th>Class Title</th><th>Category</th><th>Schedule</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach($classes as $idx => $cls)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td><img src="{{ str_starts_with($cls['image'] ?? '', 'http') ? $cls['image'] : asset(ltrim($cls['image'] ?? '', '/')) }}" style="width:56px; height:42px; object-fit:cover; border-radius:6px;"></td>
                        <td class="fw-bold">{{ $cls['title'] ?? '' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $cls['category'] ?? '' }}</span></td>
                        <td class="small text-muted">{{ $cls['schedule'] ?? '' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('website-builder.agency-admin.gym_fitness.item', ['kind' => 'class', 'index' => $idx]) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i> Edit</a>
                            <form action="{{ route('website-builder.agency-admin.gym_fitness.item.delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this class?');">
                                @csrf @method('DELETE')
                                <input type="hidden" name="kind" value="class"><input type="hidden" name="index" value="{{ $idx }}">
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- 3. PRICING PLANS LIST -->
<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0"><i class="fa-solid fa-tags text-warning me-2"></i>Membership Pricing Plans ({{ count($plans) }})</h5>
        <a href="{{ route('website-builder.agency-admin.gym_fitness.item', ['kind' => 'plan']) }}" class="btn btn-sm btn-success fw-bold">+ Add Plan</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small"><tr><th>#</th><th>Plan Name</th><th>Monthly</th><th>Yearly</th><th>Popular</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach($plans as $idx => $pl)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td class="fw-bold">{{ $pl['name'] ?? '' }}</td>
                        <td>{{ $pl['monthly_price'] ?? '' }}</td>
                        <td>{{ $pl['yearly_price'] ?? '' }}</td>
                        <td>@if(!empty($pl['is_popular']))<span class="badge bg-success">Most Popular</span>@else <span class="text-muted small">-</span> @endif</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('website-builder.agency-admin.gym_fitness.item', ['kind' => 'plan', 'index' => $idx]) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i> Edit</a>
                            <form action="{{ route('website-builder.agency-admin.gym_fitness.item.delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this plan?');">
                                @csrf @method('DELETE')
                                <input type="hidden" name="kind" value="plan"><input type="hidden" name="index" value="{{ $idx }}">
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
