@extends('website_builder.agency_template.admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">{{ $index !== null ? 'Edit' : 'Add' }} {{ ucwords(str_replace('_', ' ', $kind)) }}</h4>
    <a href="{{ route('website-builder.agency-admin.finance') }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Back to Financia Studio</a>
</div>

<form action="{{ route('website-builder.agency-admin.finance.item.save') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4 p-4">
    @csrf
    <input type="hidden" name="kind" value="{{ $kind }}">
    @if($index !== null)
        <input type="hidden" name="index" value="{{ $index }}">
    @endif

    <div class="row g-3">
        @if($kind === 'emi_type')
            <div class="col-md-6">
                <label class="form-label fw-bold small">Loan Type Label *</label>
                <input type="text" name="item[label]" class="form-control" value="{{ $item['label'] ?? '' }}" required placeholder="e.g. Home Loan">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small">Annual Interest Rate (%) *</label>
                <input type="number" step="0.1" name="item[rate]" class="form-control" value="{{ $item['rate'] ?? '10.5' }}" required>
            </div>
        @elseif($kind === 'faq')
            <div class="col-12">
                <label class="form-label fw-bold small">Question *</label>
                <input type="text" name="item[q]" class="form-control" value="{{ $item['q'] ?? '' }}" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold small">Answer *</label>
                <textarea name="item[a]" rows="3" class="form-control" required>{{ $item['a'] ?? '' }}</textarea>
            </div>
        @elseif($kind === 'hero_slide')
            <div class="col-12">
                <label class="form-label fw-bold small">Slide Headline (2 lines supported) *</label>
                <textarea name="item[title]" rows="2" class="form-control" required>{{ $item['title'] ?? '' }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold small">Slide Subtitle</label>
                <textarea name="item[subtitle]" rows="2" class="form-control">{{ $item['subtitle'] ?? '' }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small">Laptop / Desktop Banner Image</label>
                <input type="file" name="image_file" class="form-control" accept="image/*">
                @if(!empty($item['image']))
                    <img src="{{ resolveWebsiteBuilderImage($item['image']) }}" alt="Desktop Banner" class="mt-2 rounded" style="max-height:70px;">
                @endif
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small">Mobile Banner Image (Optional)</label>
                <input type="file" name="mobile_image_file" class="form-control" accept="image/*">
                @if(!empty($item['mobile_image']))
                    <img src="{{ resolveWebsiteBuilderImage($item['mobile_image']) }}" alt="Mobile Banner" class="mt-2 rounded" style="max-height:70px;">
                @endif
            </div>
        @elseif($kind === 'trusted_partner')
            <div class="col-md-4">
                <label class="form-label fw-bold small">Partner Name *</label>
                <input type="text" name="item[name]" class="form-control" value="{{ $item['name'] ?? '' }}" required placeholder="e.g. HDFC BANK">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">FontAwesome Icon</label>
                <input type="text" name="item[icon]" class="form-control" value="{{ $item['icon'] ?? 'fa-landmark' }}" placeholder="e.g. fa-landmark">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Partner Logo Image (Optional)</label>
                <input type="file" name="image_file" class="form-control" accept="image/*">
                @if(!empty($item['image']))
                    <img src="{{ resolveWebsiteBuilderImage($item['image']) }}" alt="Partner Logo" class="mt-2 rounded" style="max-height:44px;">
                @endif
            </div>
        @elseif($kind === 'impact_stat')
            <div class="col-md-4">
                <label class="form-label fw-bold small">Value *</label>
                <input type="text" name="item[value]" class="form-control" value="{{ $item['value'] ?? '' }}" required placeholder="e.g. 5M+">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Label *</label>
                <input type="text" name="item[label]" class="form-control" value="{{ $item['label'] ?? '' }}" required placeholder="e.g. Happy Customers">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">FontAwesome Icon</label>
                <input type="text" name="item[icon]" class="form-control" value="{{ $item['icon'] ?? 'fa-users' }}">
            </div>
        @else
            <div class="col-md-6">
                <label class="form-label fw-bold small">Title *</label>
                <input type="text" name="item[title]" class="form-control" value="{{ $item['title'] ?? '' }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small">FontAwesome Icon</label>
                <input type="text" name="item[icon]" class="form-control" value="{{ $item['icon'] ?? 'fa-check' }}" placeholder="e.g. fa-house">
            </div>
            @if(in_array($kind, ['loan_solution', 'hero_loan_service']))
                <div class="col-md-6">
                    <label class="form-label fw-bold small">Subtitle</label>
                    <input type="text" name="item[subtitle]" class="form-control" value="{{ $item['subtitle'] ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Button Text</label>
                    <input type="text" name="item[btn_text]" class="form-control" value="{{ $item['btn_text'] ?? 'Apply Now' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Interest Rate</label>
                    <input type="text" name="item[rate]" class="form-control" value="{{ $item['rate'] ?? '8.75% p.a.' }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold small">Detail Page Hero Headline (2 lines supported)</label>
                    <textarea name="item[headline]" rows="2" class="form-control" placeholder="e.g. Drive Your Dream Car&#10;With Easy EMIs">{{ $item['headline'] ?? '' }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold small">Detail Page Hero Subtitle</label>
                    <textarea name="item[hero_subtitle]" rows="2" class="form-control" placeholder="Get affordable loan options with low interest rates, flexible tenure, and a seamless digital application process.">{{ $item['hero_subtitle'] ?? '' }}</textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Max Loan Amount</label>
                    <input type="text" name="item[max_amount]" class="form-control" value="{{ $item['max_amount'] ?? '₹1 Crore' }}" placeholder="e.g. ₹1 Crore">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Loan Tenure</label>
                    <input type="text" name="item[max_tenure]" class="form-control" value="{{ $item['max_tenure'] ?? 'Up to 7 Years' }}" placeholder="e.g. Up to 7 Years">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Approval Time</label>
                    <input type="text" name="item[approval_time]" class="form-control" value="{{ $item['approval_time'] ?? 'Within 12 Hours' }}" placeholder="e.g. Within 12 Hours">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Card Image</label>
                    <input type="file" name="image_file" class="form-control" accept="image/*">
                </div>
                <div class="col-12 mt-2">
                    <hr class="my-1">
                    <div class="small fw-bold text-primary">Detail Page — About Loan Container</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold small">About Section Title</label>
                    <input type="text" name="item[about_title]" class="form-control" value="{{ $item['about_title'] ?? 'Build Your Future With Confidence' }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold small">About Bullet Points (one per line)</label>
                    <textarea name="item[about_bullets_text]" rows="3" class="form-control" placeholder="Low Interest Rates&#10;Flexible Repayment Options&#10;Minimal Documentation&#10;Quick &amp; Easy Process">{{ !empty($item['about_bullets']) && is_array($item['about_bullets']) ? implode("\n", $item['about_bullets']) : "Low Interest Rates\nFlexible Repayment Options\nMinimal Documentation\nQuick & Easy Process" }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold small">About Section Description</label>
                    <textarea name="item[about_desc]" rows="2" class="form-control" placeholder="Helps you achieve your goals with easy EMIs, competitive interest rates, and transparent terms.">{{ $item['about_desc'] ?? '' }}</textarea>
                </div>
            @endif
        @endif
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary fw-bold px-4">Save Item</button>
        <a href="{{ route('website-builder.agency-admin.finance') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
@endsection
