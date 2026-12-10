@extends('website_builder.real_estate_theme.layout')

@section('content')
@php
    $agency = $agency ?? ($interior ?? \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance());
    $re = is_array($agency->real_estate_data ?? null) ? $agency->real_estate_data : [];
    if (empty($re['properties']) || empty($re['lands'])) {
        $dummyRe = \App\Models\WebsiteBuilder\WbAgencySetting::createRealEstateDefaultInstance()->real_estate_data;
        if (empty($re['properties'])) $re['properties'] = $dummyRe['properties'] ?? [];
        if (empty($re['lands'])) $re['lands'] = $dummyRe['lands'] ?? [];
    }
    $properties = $re['properties'] ?? [];
    $lands = $re['lands'] ?? [];
    $activeFilter = request('filter', 'All');
    $sub = $subdomain ?? null;
    $homeUrl = $sub ? route('website-builder.subdomain.site', ['subdomain' => $sub]) : route('website-builder.templates.real_estate');
@endphp

<section class="re-subpage-hero">
    <div class="re-container">
        <div class="re-eyebrow-lines" style="color:#f3cd7a;">{{ $agency->portfolio_badge ?? 'Exclusive Listings' }}</div>
        <h1>{{ $agency->portfolio_title ?? 'Properties & Land Portfolio' }}</h1>
        <p>{{ $agency->portfolio_subtitle ?? 'Explore handpicked luxury villas, urban apartments, family homes, and investment-ready land plots.' }}</p>
    </div>
</section>

<section style="padding:44px 0 60px;">
    <div class="re-container">
        <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-bottom:32px;">
            <button type="button" class="re-btn-gold re-filter-btn" data-filter="All" onclick="reFilterListings('All', this)">All Listings</button>
            <button type="button" class="re-btn-gold re-filter-btn" data-filter="Properties" onclick="reFilterListings('Properties', this)" style="background:#fff;border:1px solid #d8a23d;">Properties</button>
            <button type="button" class="re-btn-gold re-filter-btn" data-filter="Land" onclick="reFilterListings('Land', this)" style="background:#fff;border:1px solid #d8a23d;">Land &amp; Plots</button>
            <button type="button" class="re-btn-gold re-filter-btn" data-filter="Rent" onclick="reFilterListings('Rent', this)" style="background:#fff;border:1px solid #d8a23d;">For Rent</button>
        </div>

        <div id="reListingsGrid" style="display:grid;grid-template-columns:repeat(auto-fill, minmax(290px, 1fr));gap:22px;">
            @foreach($properties as $pIdx => $prop)
                @php
                    $pImg = !empty($prop['image']) ? (str_starts_with($prop['image'], 'http') ? $prop['image'] : asset($prop['image'])) : asset('assets/website_builder/Templates/Real_estate/property_villa.jpg');
                    $isRent = stripos($prop['badge'] ?? '', 'rent') !== false;
                    $pDetailUrl = $sub
                        ? route('website-builder.subdomain.property', ['subdomain' => $sub, 'index' => $pIdx])
                        : route('website-builder.templates.real_estate.property', ['index' => $pIdx]);
                @endphp
                <article class="re-prop-card re-listing-item" data-kind="Properties {{ $isRent ? 'Rent' : 'Sale' }}" style="flex:none;border:1px solid rgba(212,161,62,0.25);">
                    <div class="re-card-media" style="height:190px;">
                        <a href="{{ $pDetailUrl }}" style="display:block;width:100%;height:100%;">
                            <img src="{{ $pImg }}" alt="{{ $prop['title'] ?? 'Property' }}">
                        </a>
                        <span class="re-badge-status">{{ $prop['badge'] ?? 'For Sale' }}</span>
                    </div>
                    <div class="re-card-body">
                        <h4 class="re-card-title"><a href="{{ $pDetailUrl }}" style="color:inherit;text-decoration:none;">{{ $prop['title'] ?? 'Luxury Villa' }}</a></h4>
                        <p class="re-card-loc"><i class="fa-solid fa-location-dot"></i> {{ $prop['location'] ?? '' }}</p>
                        <div class="re-card-price-row">
                            <span class="re-card-rooms"><i class="fa-solid fa-bed"></i> {{ $prop['rooms_count'] ?? '4' }}</span>
                            <span class="re-card-price">{{ preg_replace('/^\$/', '₹', (string)($prop['price'] ?? '')) }}</span>
                        </div>
                        <div class="re-card-specs" style="margin-bottom:12px;">
                            <span><i class="fa-solid fa-bed"></i> {{ $prop['beds'] ?? '' }}</span>
                            <span><i class="fa-solid fa-bath"></i> {{ $prop['baths'] ?? '' }}</span>
                            <span><i class="fa-solid fa-ruler-combined"></i> {{ $prop['sqft'] ?? '' }}</span>
                        </div>
                        <a href="{{ $pDetailUrl }}" class="re-btn-navy" style="height:36px;font-size:12.5px;text-decoration:none;">View Property Details</a>
                    </div>
                </article>
            @endforeach

            @foreach($lands as $lIdx => $land)
                @php
                    $lImg = !empty($land['image']) ? (str_starts_with($land['image'], 'http') ? $land['image'] : asset($land['image'])) : asset('assets/website_builder/Templates/Real_estate/land_plot_1.jpg');
                    $lDetailUrl = $sub
                        ? route('website-builder.subdomain.land', ['subdomain' => $sub, 'index' => $lIdx])
                        : route('website-builder.templates.real_estate.land', ['index' => $lIdx]);
                @endphp
                <article class="re-land-card re-listing-item" data-kind="Land Commercial" style="flex:none;">
                    <div class="re-card-media" style="height:190px;">
                        <a href="{{ $lDetailUrl }}" style="display:block;width:100%;height:100%;">
                            <img src="{{ $lImg }}" alt="{{ $land['title'] ?? 'Land Plot' }}">
                        </a>
                        <span class="re-badge-status">{{ $land['badge'] ?? 'For Sale' }}</span>
                    </div>
                    <div class="re-card-body">
                        <h4 class="re-card-title"><a href="{{ $lDetailUrl }}" style="color:inherit;text-decoration:none;">{{ $land['title'] ?? 'Land Plot' }}</a></h4>
                        <p class="re-card-loc"><i class="fa-solid fa-location-dot"></i> {{ $land['location'] ?? '' }}</p>
                        <div class="re-card-price-row">
                            <span class="re-card-rooms"><i class="fa-solid fa-tree"></i> Plot</span>
                            <span class="re-card-price">{{ preg_replace('/^\$/', '₹', (string)($land['price'] ?? '')) }}</span>
                        </div>
                        <div class="re-card-specs" style="margin-bottom:12px;">
                            <span><i class="fa-solid fa-vector-square"></i> {{ $land['area'] ?? '' }}</span>
                        </div>
                        <a href="{{ $lDetailUrl }}" class="re-btn-navy" style="height:36px;font-size:12.5px;text-decoration:none;">View Land Details</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function reFilterListings(filter, btn) {
    document.querySelectorAll('.re-filter-btn').forEach(b => {
        b.style.background = '#fff';
        b.style.border = '1px solid #d8a23d';
    });
    if (btn) {
        btn.style.background = 'linear-gradient(135deg, #f3cd7a, #d8a23d)';
        btn.style.border = 'none';
    }
    document.querySelectorAll('.re-listing-item').forEach(card => {
        const kinds = (card.getAttribute('data-kind') || '').toLowerCase();
        if (filter === 'All' || kinds.includes(filter.toLowerCase())) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}
document.addEventListener('DOMContentLoaded', function() {
    const initial = @json($activeFilter);
    const targetBtn = document.querySelector('.re-filter-btn[data-filter="' + initial + '"]');
    if (targetBtn) reFilterListings(initial, targetBtn);
});
</script>
@endpush
