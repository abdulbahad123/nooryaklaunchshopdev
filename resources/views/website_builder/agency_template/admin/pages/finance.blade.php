@extends('website_builder.agency_template.admin.layout')

@section('content')
@php
    $fd = \App\Models\WebsiteBuilder\WbAgencySetting::safeJsonDecodeArray($agency->finance_data ?? []);
    $defaults = \App\Models\WebsiteBuilder\WbAgencySetting::createFinanceDefaultInstance()->finance_data;
    $fd = array_merge($defaults, $fd);

    $emiAmountsVal = !empty($fd['emi_amounts']) && is_array($fd['emi_amounts'])
        ? implode(', ', $fd['emi_amounts'])
        : '100000, 300000, 500000, 1000000, 2500000, 5000000';
    $emiTenuresVal = !empty($fd['emi_tenures']) && is_array($fd['emi_tenures'])
        ? implode(', ', $fd['emi_tenures'])
        : '1, 2, 3, 5, 10, 15, 20';

    $sectionsByTab = [
        'hero' => [
            ['kind' => 'hero_slide', 'title' => 'Hero Banner Slider Slides', 'addLabel' => '+ Add Hero Slide', 'items' => !empty($fd['hero_slides']) ? $fd['hero_slides'] : ($defaults['hero_slides'] ?? [])],
        ],
        'about' => [
            ['kind' => 'why_item', 'title' => 'Why Choose Us? Card Items', 'addLabel' => '+ Add Item', 'items' => !empty($fd['why_choose_card_items']) ? $fd['why_choose_card_items'] : ($defaults['why_choose_card_items'] ?? [])],
        ],
        'services' => [
            ['kind' => 'hero_loan_service', 'title' => 'Hero Services Strip (Below Hero Banner)', 'addLabel' => '+ Add Hero Service', 'items' => !empty($fd['hero_loan_services']) ? $fd['hero_loan_services'] : ($fd['loan_solutions'] ?? ($defaults['loan_solutions'] ?? []))],
            ['kind' => 'loan_solution', 'title' => 'Loan Solutions Grid (With Apply Button & Detail Page)', 'addLabel' => '+ Add Loan Solution', 'items' => !empty($fd['loan_solutions']) ? $fd['loan_solutions'] : ($defaults['loan_solutions'] ?? [])],
        ],
        'emi' => [
            ['kind' => 'emi_type', 'title' => 'EMI Calculator Loan Types', 'addLabel' => '+ Add Loan Type', 'items' => !empty($fd['emi_loan_types']) ? $fd['emi_loan_types'] : ($defaults['emi_loan_types'] ?? [])],
            ['kind' => 'growth_feature', 'title' => 'Your Growth Partner (6 Cards)', 'addLabel' => '+ Add Feature', 'items' => !empty($fd['growth_features']) ? $fd['growth_features'] : ($defaults['growth_features'] ?? [])],
        ],
        'workflow' => [
            ['kind' => 'workflow_step', 'title' => 'How It Works / Apply Progress (4 Steps)', 'addLabel' => '+ Add Step', 'items' => !empty($fd['workflow_steps']) ? $fd['workflow_steps'] : ($defaults['workflow_steps'] ?? [])],
            ['kind' => 'impact_stat', 'title' => 'Our Impact Stats', 'addLabel' => '+ Add Stat', 'items' => !empty($fd['impact_stats']) ? $fd['impact_stats'] : ($defaults['impact_stats'] ?? [])],
        ],
        'footer' => [
            ['kind' => 'trusted_partner', 'title' => 'Our Trusted Partners', 'addLabel' => '+ Add Partner', 'items' => !empty($fd['trusted_partners']) ? $fd['trusted_partners'] : ($defaults['trusted_partners'] ?? [])],
            ['kind' => 'faq', 'title' => 'Frequently Asked Questions', 'addLabel' => '+ Add FAQ', 'items' => !empty($fd['faqs']) ? $fd['faqs'] : ($defaults['faqs'] ?? [])],
        ],
    ];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1"><i class="fa-solid fa-coins text-warning me-2"></i>Financia Studio Settings</h4>
        <p class="text-muted small mb-0">Switch tabs below to edit each section of your Financia theme cleanly.</p>
    </div>
    @if(!empty($liveUrl))
        <a href="{{ $liveUrl }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Live Site</a>
    @endif
</div>

<!-- SECTION-WISE TABS -->
<ul class="nav nav-pills gap-2 mb-4 flex-wrap" id="finStudioTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-bold" id="tab-hero-btn" data-bs-toggle="pill" data-bs-target="#tab-hero" type="button" role="tab">1. Header &amp; Hero</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold" id="tab-about-btn" data-bs-toggle="pill" data-bs-target="#tab-about" type="button" role="tab">2. About &amp; Why Choose Us</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold" id="tab-services-btn" data-bs-toggle="pill" data-bs-target="#tab-services" type="button" role="tab">3. Services &amp; Loans</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold" id="tab-emi-btn" data-bs-toggle="pill" data-bs-target="#tab-emi" type="button" role="tab">4. EMI &amp; Offer</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold" id="tab-workflow-btn" data-bs-toggle="pill" data-bs-target="#tab-workflow" type="button" role="tab">5. Apply Progress &amp; Impact</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold" id="tab-footer-btn" data-bs-toggle="pill" data-bs-target="#tab-footer" type="button" role="tab">6. Partners, FAQs &amp; Footer</button>
    </li>
</ul>

<form action="{{ route('website-builder.agency-admin.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="finance_data_present" value="1">

    <div class="tab-content" id="finStudioTabContent">
        <!-- TAB 1: HEADER & HERO -->
        <div class="tab-pane fade show active" id="tab-hero" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold text-primary mb-3">Header &amp; Hero Banner</h6>
                <div class="row g-3">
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
                </div>
                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary fw-bold px-4">Save Financia Settings</button>
                </div>
            </div>
        </div>

        <!-- TAB 2: ABOUT & WHY CHOOSE US -->
        <div class="tab-pane fade" id="tab-about" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold text-primary mb-3">About Section</h6>
                <div class="row g-3">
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
                        <textarea name="about_desc_1" rows="3" class="form-control">{{ $agency->about_desc_1 ?? '' }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">About Image</label>
                        <input type="file" name="about_image" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary fw-bold px-4">Save Financia Settings</button>
                </div>
            </div>
        </div>

        <!-- TAB 3: SERVICES & LOANS -->
        <div class="tab-pane fade" id="tab-services" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold text-primary mb-3">Loan Services Headings</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Top Loan Strip Eyebrow</label>
                        <input type="text" name="finance_data[services_strip_badge]" class="form-control" value="{{ $fd['services_strip_badge'] ?? 'Our Loan Services' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Loan Grid Eyebrow</label>
                        <input type="text" name="services_badge" class="form-control" value="{{ $agency->services_badge ?? 'Our Loan Solutions' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Loan Grid Title</label>
                        <input type="text" name="services_title" class="form-control" value="{{ $agency->services_title ?? 'Find the Perfect Loan for Your Needs' }}">
                    </div>
                </div>
                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary fw-bold px-4">Save Financia Settings</button>
                </div>
            </div>
        </div>

        <!-- TAB 4: EMI & OFFER -->
        <div class="tab-pane fade" id="tab-emi" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold text-primary mb-3">EMI Calculator &amp; Special Offer</h6>
                <div class="row g-3">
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
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">EMI Loan Amounts (₹, comma-separated)</label>
                        <input type="text" name="finance_data[emi_amounts_text]" class="form-control" value="{{ $emiAmountsVal }}" placeholder="100000, 300000, 500000, 1000000, 2500000">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">EMI Loan Tenures (Years, comma-separated)</label>
                        <input type="text" name="finance_data[emi_tenures_text]" class="form-control" value="{{ $emiTenuresVal }}" placeholder="1, 2, 3, 5, 10, 15, 20">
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
                </div>
                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary fw-bold px-4">Save Financia Settings</button>
                </div>
            </div>
        </div>

        <!-- TAB 5: APPLY PROGRESS & IMPACT -->
        <div class="tab-pane fade" id="tab-workflow" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold text-primary mb-3">Apply Progress &amp; Impact Section</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">How It Works / Apply Progress Title</label>
                        <input type="text" name="finance_data[workflow_title]" class="form-control" value="{{ $fd['workflow_title'] ?? '' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Impact Title</label>
                        <input type="text" name="finance_data[impact_title]" class="form-control" value="{{ $fd['impact_title'] ?? 'A Legacy of Trust & Growth' }}">
                    </div>
                </div>
                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary fw-bold px-4">Save Financia Settings</button>
                </div>
            </div>
        </div>

        <!-- TAB 6: PARTNERS, FAQS & FOOTER -->
        <div class="tab-pane fade" id="tab-footer" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold text-primary mb-3">Partners, Loan Detail Eligibility &amp; Footer Assistance</h6>
                <div class="row g-3">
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
                    <div class="col-md-8">
                        <label class="form-label small fw-bold">Loan Detail Eligibility Items (one per line)</label>
                        <textarea name="finance_data[eligibility_items_text]" rows="3" class="form-control">{{ implode("\n", $fd['eligibility_items'] ?? []) }}</textarea>
                    </div>
                </div>
                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary fw-bold px-4">Save Financia Settings</button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- ITEM TABLES MATCHED TO ACTIVE TAB -->
<div id="finTabItemLists">
    @foreach($sectionsByTab as $tabKey => $tabSections)
        <div class="fin-tab-list-group {{ $tabKey === 'hero' ? '' : 'd-none' }}" data-tab-group="{{ $tabKey }}">
            @foreach($tabSections as $sec)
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
                                    <td class="text-muted small">{{ $it['subtitle'] ?? (isset($it['rate']) ? $it['rate'] : ($it['value'] ?? $it['icon'] ?? $it['a'] ?? '')) }}</td>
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
        </div>
    @endforeach
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var tabButtons = document.querySelectorAll('#finStudioTabs button[data-bs-toggle="pill"]');
    var groups = document.querySelectorAll('.fin-tab-list-group');
    function syncGroups(targetSelector) {
        var key = String(targetSelector || '').replace('#tab-', '');
        groups.forEach(function(g) {
            if (g.getAttribute('data-tab-group') === key) {
                g.classList.remove('d-none');
            } else {
                g.classList.add('d-none');
            }
        });
    }
    tabButtons.forEach(function(btn) {
        btn.addEventListener('shown.bs.tab', function(e) {
            syncGroups(e.target.getAttribute('data-bs-target'));
        });
    });
});
</script>
@endsection
