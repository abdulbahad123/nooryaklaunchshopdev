@extends('website_builder.agency_template.admin.layout')

@section('content')
@php
    $fd = \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->finance_data ?? []);
    $defaults = \App\Models\WebsiteBuilder\WbAgencySetting::createFinanceDefaultInstance()->finance_data;
    $fd = array_merge($defaults, $fd);
    $sections = [
        ['kind' => 'hero_slide',     'title' => 'Hero Banner Slider Slides',       'addLabel' => '+ Add Hero Slide',    'items' => $fd['hero_slides'] ?? []],
        ['kind' => 'loan_solution',  'title' => 'Loan Solutions (4 Cards)',       'addLabel' => '+ Add Loan Solution', 'items' => $fd['loan_solutions'] ?? []],
        ['kind' => 'why_item',       'title' => 'Why Choose Us? Card Items',      'addLabel' => '+ Add Item',          'items' => $fd['why_choose_card_items'] ?? []],
        ['kind' => 'emi_type',       'title' => 'EMI Calculator Loan Types',      'addLabel' => '+ Add Loan Type',     'items' => $fd['emi_loan_types'] ?? []],
        ['kind' => 'growth_feature', 'title' => 'Your Growth Partner (6 Cards)',  'addLabel' => '+ Add Feature',       'items' => $fd['growth_features'] ?? []],
        ['kind' => 'workflow_step',  'title' => 'How It Works (4 Steps)',         'addLabel' => '+ Add Step',          'items' => $fd['workflow_steps'] ?? []],
        ['kind' => 'impact_stat',     'title' => 'Our Impact Stats',               'addLabel' => '+ Add Stat',          'items' => $fd['impact_stats'] ?? []],
        ['kind' => 'trusted_partner', 'title' => 'Our Trusted Partners',           'addLabel' => '+ Add Partner',       'items' => $fd['trusted_partners'] ?? []],
        ['kind' => 'faq',             'title' => 'Frequently Asked Questions',     'addLabel' => '+ Add FAQ',           'items' => $fd['faqs'] ?? []],
    ];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1"><i class="fa-solid fa-coins text-warning me-2"></i>Financia Studio Settings</h4>
        <p class="text-muted small mb-0">Customize every section of your Financia Finance &amp; Loans theme.</p>
    </div>
    @if(!empty($liveUrl))
        <a href="{{ $liveUrl }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Live Site</a>
    @endif
</div>

<form action="{{ route('website-builder.agency-admin.update') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    @csrf
    <input type="hidden" name="finance_data_present" value="1">

    <h6 class="fw-bold text-primary mb-3">Header, Hero &amp; About Section</h6>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label small fw-bold">Site Brand Name</label>
            <input type="text" name="site_title" class="form-control" value="{{ $agency->site_title ?? 'Financia' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Logo Tagline</label>
            <input type="text" name="finance_data[logo_tagline]" class="form-control" value="{{ $fd['logo_tagline'] ?? 'Grow Together' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Header CTA Button Text</label>
            <input type="text" name="finance_data[header_cta_text]" class="form-control" value="{{ $fd['header_cta_text'] ?? 'Apply Now' }}">
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-bold">Hero Headline (2 lines supported)</label>
            <textarea name="hero_title" rows="2" class="form-control">{{ $agency->hero_title ?? "Your Financial\nGoals, Our Priority" }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-bold">Hero Subtitle</label>
            <textarea name="hero_subtitle" rows="2" class="form-control">{{ $agency->hero_subtitle ?? '' }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-bold">Hero Trust Bullets (one per line)</label>
            <textarea name="finance_data[hero_bullets_text]" rows="3" class="form-control">{{ implode("\n", $fd['hero_bullets'] ?? []) }}</textarea>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Laptop Hero Banner Image</label>
            <input type="file" name="hero_image_file" class="form-control" accept="image/*">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Mobile Hero Banner Image</label>
            <input type="file" name="finance_hero_mobile_image" class="form-control" accept="image/*">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">About Badge</label>
            <input type="text" name="about_badge" class="form-control" value="{{ $agency->about_badge ?? 'About Financia' }}">
        </div>
        <div class="col-md-8">
            <label class="form-label small fw-bold">About Title</label>
            <input type="text" name="about_title" class="form-control" value="{{ $agency->about_title ?? '' }}">
        </div>
        <div class="col-md-8">
            <label class="form-label small fw-bold">About Description</label>
            <textarea name="about_desc_1" rows="2" class="form-control">{{ $agency->about_desc_1 ?? '' }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">About Image</label>
            <input type="file" name="about_image" class="form-control" accept="image/*">
        </div>
    </div>

    <h6 class="fw-bold text-primary mb-3">4-Counter Trust Bar (Below Hero)</h6>
    @php
        $defaultTrustStats = \App\Models\WebsiteBuilder\WbAgencySetting::createFinanceDefaultInstance()->stats_data;
        $curStats = is_array($agency->stats_data ?? null) ? array_values($agency->stats_data) : [];
        for ($si = 0; $si < 4; $si++) {
            if (empty($curStats[$si]) || (empty($curStats[$si]['number']) && empty($curStats[$si]['label']))) {
                $curStats[$si] = $defaultTrustStats[$si] ?? ['icon' => 'fa-shield-halved', 'number' => '', 'label' => ''];
            }
        }
    @endphp
    <input type="hidden" name="stats_data_present" value="1">
    <div class="row g-3 mb-4">
        @for($si = 0; $si < 4; $si++)
            <div class="col-md-6 col-lg-3">
                <div class="border rounded-3 p-2 bg-light">
                    <div class="small fw-bold text-muted mb-1">Counter #{{ $si + 1 }}</div>
                    <input type="text" name="stats_data[{{ $si }}][number]" class="form-control form-control-sm mb-1" value="{{ $curStats[$si]['number'] ?? '' }}" placeholder="Value (e.g. 5M+)">
                    <input type="text" name="stats_data[{{ $si }}][label]" class="form-control form-control-sm mb-1" value="{{ $curStats[$si]['label'] ?? '' }}" placeholder="Label (e.g. Happy Customers)">
                    <input type="text" name="stats_data[{{ $si }}][icon]" class="form-control form-control-sm" value="{{ $curStats[$si]['icon'] ?? 'fa-shield-halved' }}" placeholder="FA Icon (e.g. fa-star)">
                </div>
            </div>
        @endfor
    </div>

    <h6 class="fw-bold text-primary mb-3">EMI Calculator, Special Offer, Workflow &amp; Consultation Card</h6>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label small fw-bold">EMI Calculator Title</label>
            <input type="text" name="finance_data[emi_title]" class="form-control" value="{{ $fd['emi_title'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">EMI Subtitle</label>
            <input type="text" name="finance_data[emi_subtitle]" class="form-control" value="{{ $fd['emi_subtitle'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">EMI Graphic Image</label>
            <input type="file" name="finance_emi_image" class="form-control" accept="image/*">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Special Offer Title</label>
            <input type="text" name="finance_data[offer_title]" class="form-control" value="{{ $fd['offer_title'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Special Offer Button Text</label>
            <input type="text" name="finance_data[offer_btn_text]" class="form-control" value="{{ $fd['offer_btn_text'] ?? 'Apply Now' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Special Offer Image</label>
            <input type="file" name="finance_offer_image" class="form-control" accept="image/*">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">How It Works Title</label>
            <input type="text" name="finance_data[workflow_title]" class="form-control" value="{{ $fd['workflow_title'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">FAQ Title</label>
            <input type="text" name="finance_data[faq_title]" class="form-control" value="{{ $fd['faq_title'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">FAQ Image</label>
            <input type="file" name="finance_faq_image" class="form-control" accept="image/*">
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-bold">Consultation CTA Title (Next to FAQ)</label>
            <input type="text" name="finance_data[cta_card_title]" class="form-control" value="{{ $fd['cta_card_title'] ?? 'Need Personalized Loan Advice?' }}">
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-bold">Consultation CTA Subtitle</label>
            <input type="text" name="finance_data[cta_card_subtitle]" class="form-control" value="{{ $fd['cta_card_subtitle'] ?? 'Talk to our certified loan experts for instant eligibility checks and tailored EMI plans.' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Top Loan Strip Eyebrow</label>
            <input type="text" name="finance_data[services_strip_badge]" class="form-control" value="{{ $fd['services_strip_badge'] ?? 'Our Loan Services' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Trusted Partners Title</label>
            <input type="text" name="finance_data[partners_title]" class="form-control" value="{{ $fd['partners_title'] ?? 'Our Trusted Partners' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Trust Shield Title</label>
            <input type="text" name="finance_data[partners_trust_title]" class="form-control" value="{{ $fd['partners_trust_title'] ?? 'Secure. Reliable. Always.' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Trust Shield Subtitle</label>
            <input type="text" name="finance_data[partners_trust_subtitle]" class="form-control" value="{{ $fd['partners_trust_subtitle'] ?? 'Your trust is our biggest asset.' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Footer Assistance Title</label>
            <input type="text" name="finance_data[footer_assist_title]" class="form-control" value="{{ $fd['footer_assist_title'] ?? 'Instant Loan Assistance' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Footer Assistance Hours (2 lines)</label>
            <textarea name="finance_data[footer_assist_hours]" rows="2" class="form-control">{{ $fd['footer_assist_hours'] ?? "Mon – Sat: 9:00 AM – 7:00 PM\nFast digital approval & expert guidance." }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Loan Detail Eligibility Title</label>
            <input type="text" name="finance_data[eligibility_title]" class="form-control" value="{{ $fd['eligibility_title'] ?? 'Eligibility Criteria' }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Loan Detail Bottom CTA Title</label>
            <input type="text" name="finance_data[detail_cta_title]" class="form-control" value="{{ $fd['detail_cta_title'] ?? "Let's Build Your Dream Together!" }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Loan Detail Eligibility Items (one per line)</label>
            <textarea name="finance_data[eligibility_items_text]" rows="3" class="form-control">{{ implode("\n", $fd['eligibility_items'] ?? []) }}</textarea>
        </div>
    </div>

    <div class="text-end">
        <button type="submit" class="btn btn-primary fw-bold px-4">Save Financia Settings</button>
    </div>
</form>

@foreach($sections as $sec)
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">{{ $sec['title'] }}</h6>
        <a href="{{ route('website-builder.agency-admin.finance.item', ['kind' => $sec['kind']]) }}" class="btn btn-sm btn-primary fw-bold">{{ $sec['addLabel'] }}</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr>
                    <th>Title / Label</th>
                    <th>Details</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sec['items'] as $idx => $it)
                <tr>
                    <td class="fw-semibold">{{ $it['title'] ?? $it['name'] ?? $it['label'] ?? $it['q'] ?? 'Item' }}</td>
                    <td class="text-muted small">{{ $it['subtitle'] ?? (isset($it['rate']) ? $it['rate'] . '% p.a.' : ($it['value'] ?? $it['icon'] ?? $it['a'] ?? '')) }}</td>
                    <td class="text-end">
                        <a href="{{ route('website-builder.agency-admin.finance.item', ['kind' => $sec['kind'], 'index' => $idx]) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i> Edit</a>
                        <form action="{{ route('website-builder.agency-admin.finance.item.delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this item?');">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="kind" value="{{ $sec['kind'] }}">
                            <input type="hidden" name="index" value="{{ $idx }}">
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-muted small text-center py-3">No items yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endforeach
@endsection
