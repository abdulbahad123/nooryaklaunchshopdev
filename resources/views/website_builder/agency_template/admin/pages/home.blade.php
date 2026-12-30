@extends('website_builder.agency_template.admin.layout')

@section('title', 'Edit Home Page - DesignAGENCY Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="fw-extrabold mb-1"><i class="fa-solid fa-house text-indigo me-2" style="color: #4F46E5;"></i>Edit Home Page</h3>
    <p class="text-muted small mb-0">Update Hero badge, main titles, photo graphic, 6 service cards, and 8 portfolio projects.</p>
  </div>
  <div class="d-flex gap-2 align-items-center">
    <button type="submit" form="adminSettingsForm" class="btn btn-success btn-sm fw-bold shadow-sm"><i class="fa-solid fa-floppy-disk me-1"></i> Save Changes</button>
    <a href="{{ $liveUrl ?? $customerLiveUrl ?? route('website-builder.templates.digital_agency') }}" target="_blank" class="btn btn-outline-success btn-sm fw-bold">
    <i class="fa-solid fa-eye me-1"></i> Preview Home Page
  </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show rounded-3 fw-bold mb-4" role="alert">
    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show rounded-3 fw-bold mb-4" role="alert">
    <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<form action="{{ route('website-builder.agency-admin.update') }}" method="POST" enctype="multipart/form-data" id="adminSettingsForm">
  @csrf
  <input type="hidden" name="template_type" value="{{ $agency->template_type ?? session('demo_template', 'digital_agency') }}">

  <!-- HERO SECTION CARD -->
  <div class="card card-editor p-4 mb-4">
    <h5 class="fw-bold mb-3"><i class="fa-solid fa-wand-magic-sparkles text-success me-2"></i>Main Hero Section</h5>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label fw-semibold small">Hero Label Pill</label>
        <input type="text" class="form-control" name="hero_badge" value="{{ $agency->hero_badge ?? '' }}">
      </div>
      <div class="col-md-8">
        <label class="form-label fw-semibold small">Hero Main Title (use line breaks)</label>
        <textarea class="form-control" name="hero_title" rows="2">{{ $agency->hero_title ?? '' }}</textarea>
      </div>
      <div class="col-md-12">
        <label class="form-label fw-semibold small">Hero Subtitle Paragraph</label>
        <textarea class="form-control" name="hero_subtitle" rows="2">{{ $agency->hero_subtitle ?? '' }}</textarea>
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold small">Upload Hero Image (Laptop)</label>
        <input type="file" class="form-control" name="hero_image_file" accept="image/*">
        <div class="form-text small text-muted">Upload a photo/graphic (PNG, JPG, WebP) for Desktop/Laptop Hero.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold small">Upload Mobile Hero Image</label>
        <input type="file" class="form-control" name="hero_mobile_image_file" accept="image/*">
        <div class="form-text small text-muted">Optional mobile-cropped banner for mobile view.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold small">Or Hero Image Path / URL</label>
        <input type="text" class="form-control" name="hero_image" value="{{ $agency->hero_image ?? '' }}">
        @if(!empty($agency->hero_image))
          <div class="mt-2 d-flex align-items-center gap-2">
            <span class="small fw-semibold text-muted">Current Preview:</span>
            <img src="{{ str_starts_with($agency->hero_image, 'http') ? $agency->hero_image : asset($agency->hero_image) }}" onerror="this.src='{{ asset('assets/website_builder/agency_hero_woman.png') }}';" style="height: 44px; width: 70px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0;">
          </div>
        @endif
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold small">Primary Button Text</label>
        <input type="text" class="form-control" name="primary_btn_text" value="{{ $agency->primary_btn_text ?? '' }}" placeholder="e.g. Start Your Project / Get Started">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold small">Primary Button Link</label>
        <input type="text" class="form-control" name="primary_btn_url" value="{{ $agency->primary_btn_url ?? '#contact' }}">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold small">Secondary Button Text</label>
        <input type="text" class="form-control" name="secondary_btn_text" value="{{ $agency->secondary_btn_text ?? '' }}" placeholder="e.g. Watch Our Story / View Our Work">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold small">Secondary Button Link</label>
        <input type="text" class="form-control" name="secondary_btn_url" value="{{ $agency->secondary_btn_url ?? '#portfolio' }}">
      </div>
    </div>
  </div>

  @php
    $homeThemeSlug = \App\Http\Controllers\WebsiteBuilder\AgencyAdminController::normalizeTemplateSlug(
        session('wb_demo_admin')
            ? session('demo_template', 'digital_agency')
            : ($agency->template_type ?? session('demo_template', 'digital_agency'))
    );
    $isTexigoTheme = ($homeThemeSlug === 'texigo');
  @endphp

  @if($isTexigoTheme)
  <!-- CAB FARE CALCULATOR & VEHICLE PRICING SECTION (TaxiGo Theme Only) -->
  <div class="card card-editor p-4 mb-4 border-warning" style="border-width: 2px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h5 class="fw-bold mb-1 text-dark">
          <span class="badge bg-warning text-dark me-2 px-2 py-1"><i class="fa-solid fa-taxi me-1"></i> TaxiGo Theme</span>
          Cab Fare Calculator & Vehicle Pricing Settings
        </h5>
        <p class="text-muted small mb-0">Manage vehicle types, price per KM, seats, bags, and base fare dynamically for your taxi website fare calculator.</p>
      </div>
      <button type="button" class="btn btn-sm btn-warning fw-bold px-3 rounded-pill text-dark" onclick="addVehicleType()">
        <i class="fa-solid fa-plus me-1"></i> Add Vehicle Type
      </button>
    </div>

    @php
      $calcData = $agency->fare_calculator_data ?? [];
      if (is_string($calcData)) {
          $dec = json_decode($calcData, true);
          $calcData = is_string($dec) ? json_decode($dec, true) : $dec;
      }
      if (!is_array($calcData)) $calcData = [];
      $calcTitle = $calcData['title'] ?? 'Estimate Your Trip Fare';
      $calcSubtitle = $calcData['subtitle'] ?? 'Instant, transparent pricing with no hidden charges. Select your route and vehicle.';
      $calcBadge = $calcData['badge'] ?? 'CAB FARE CALCULATOR';
      $calcApiKey = trim(
          $agency->google_maps_api_key
          ?? $agency->google_map_api_key
          ?? ($calcData['google_maps_api_key'] ?? '')
          ?? ($calcData['google_map_api_key'] ?? '')
          ?? ($agency->social_links['_custom_fields']['google_map_api_key'] ?? '')
          ?? ($agency->social_links['_custom_fields']['google_maps_api_key'] ?? '')
          ?? ($agency->social_links['_custom_fields']['fare_calculator_data']['google_maps_api_key'] ?? '')
          ?? ($agency->social_links['_custom_fields']['fare_calculator_data']['google_map_api_key'] ?? '')
      );
      if (session('wb_demo_admin') && empty($calcApiKey)) {
          $calcApiKey = 'AIzaSyCAPmjVF0WJRTVL-7cD3RYtjyvF2yFyLQc';
      }
      $calcVehiclesRaw = $calcData['vehicles'] ?? null;
      if (is_string($calcVehiclesRaw)) {
          $decV = json_decode($calcVehiclesRaw, true);
          $calcVehiclesRaw = is_string($decV) ? json_decode($decV, true) : $decV;
      }
      $calcVehicles = (is_array($calcVehiclesRaw) && count($calcVehiclesRaw) > 0)
        ? $calcVehiclesRaw
        : [
            ['name' => 'Sedan',     'rate' => 20, 'base_fare' => 50, 'seats' => '4 Seats', 'bags' => '3 Bags', 'icon' => 'fa-car'],
            ['name' => 'SUV',       'rate' => 30, 'base_fare' => 50, 'seats' => '6 Seats', 'bags' => '4 Bags', 'icon' => 'fa-truck-monster'],
            ['name' => 'Premium',   'rate' => 50, 'base_fare' => 50, 'seats' => '4 Seats', 'bags' => '3 Bags', 'icon' => 'fa-crown'],
            ['name' => 'Hatchback', 'rate' => 15, 'base_fare' => 50, 'seats' => '4 Seats', 'bags' => '2 Bags', 'icon' => 'fa-car-side'],
          ];
    @endphp

    <div class="row g-3 mb-4 p-3 bg-light rounded-3 border">
      <div class="col-md-3">
        <label class="form-label fw-semibold small">Calculator Badge</label>
        <input type="text" class="form-control" name="fare_calculator_data[badge]" value="{{ $calcBadge }}">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold small">Section Heading</label>
        <input type="text" class="form-control" name="fare_calculator_data[title]" value="{{ $calcTitle }}">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold small">Section Subtitle</label>
        <input type="text" class="form-control" name="fare_calculator_data[subtitle]" value="{{ $calcSubtitle }}">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold small text-primary"><i class="fa-solid fa-key me-1"></i>Google Maps API Key</label>
        <input type="text" class="form-control" name="fare_calculator_data[google_maps_api_key]" id="calcGoogleMapsApiKeyInput" value="{{ $calcApiKey }}" placeholder="AIzaSy... (Optional)" oninput="document.getElementById('hidden_google_map_api_key').value = this.value">
        <input type="hidden" name="google_map_api_key" id="hidden_google_map_api_key" value="{{ $calcApiKey }}">
      </div>
    </div>

    <h6 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-car-side me-2 text-warning"></i>Manage Vehicles & Per-KM Rates</h6>

    <div class="row g-3" id="vehiclesContainer">
      @foreach($calcVehicles as $vi => $veh)
        <div class="col-md-6 vehicle-card-item">
          <div class="border rounded-3 p-3 bg-white position-relative shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div class="fw-bold small text-warning text-dark"><i class="fa-solid fa-car me-1"></i> Vehicle #{{ $loop->iteration }}</div>
              <button type="button" class="btn btn-sm btn-link text-danger p-0 fw-bold" onclick="removeVehicleType(this)" title="Remove Vehicle"><i class="fa-solid fa-trash-can"></i></button>
            </div>
            <div class="row g-2">
              <div class="col-md-6">
                <label class="form-label small fw-semibold mb-1">Vehicle Name</label>
                <input type="text" class="form-control form-control-sm" name="fare_calculator_data[vehicles][{{ $vi }}][name]" value="{{ $veh['name'] ?? '' }}">
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold mb-1">Price Per KM (₹)</label>
                <input type="number" step="0.5" class="form-control form-control-sm fw-bold text-success" name="fare_calculator_data[vehicles][{{ $vi }}][rate]" value="{{ $veh['rate'] ?? $veh['price_per_km'] ?? 20 }}">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Seats Info</label>
                <input type="text" class="form-control form-control-sm" name="fare_calculator_data[vehicles][{{ $vi }}][seats]" value="{{ $veh['seats'] ?? '4 Seats' }}">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Bags Info</label>
                <input type="text" class="form-control form-control-sm" name="fare_calculator_data[vehicles][{{ $vi }}][bags]" value="{{ $veh['bags'] ?? '2 Bags' }}">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Base Fare (₹)</label>
                <input type="number" step="1" class="form-control form-control-sm" name="fare_calculator_data[vehicles][{{ $vi }}][base_fare]" value="{{ $veh['base_fare'] ?? $veh['base'] ?? 50 }}">
              </div>
              <div class="col-md-12">
                <label class="form-label small fw-semibold mb-1">Icon (FontAwesome Class)</label>
                <input type="text" class="form-control form-control-sm" name="fare_calculator_data[vehicles][{{ $vi }}][icon]" value="{{ $veh['icon'] ?? 'fa-car' }}">
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
  @endif

  @if($homeThemeSlug === 'construction')
  <!-- CONSTRUCTION TRUST HIGHLIGHTS BAR (Construction Theme Only) -->
  <div class="card card-editor p-4 mb-4 border-danger" style="border-width: 1px;">
    <h5 class="fw-bold mb-2 text-dark">
      <span class="badge bg-danger text-white me-2 px-2 py-1"><i class="fa-solid fa-helmet-safety me-1"></i> Construction Theme</span>
      Trust Highlights Bar (3 Items Below Hero)
    </h5>
    <p class="text-muted small mb-3">Edit the 3 trust highlights rendered at the bottom of the Construction theme hero banner.</p>

    @php
      $rawTrust = $agency->trust_bar_data ?? null;
      if (is_string($rawTrust)) {
          $dec = json_decode($rawTrust, true);
          $rawTrust = is_string($dec) ? json_decode($dec, true) : $dec;
      }
      $trustBar = (is_array($rawTrust) && count($rawTrust) > 0)
        ? $rawTrust
        : [
            ['title' => 'Safe & Quality', 'sub' => 'Construction'],
            ['title' => 'Experienced', 'sub' => 'Professional Team'],
            ['title' => 'On-Time', 'sub' => 'Project Delivery'],
          ];
    @endphp

    <div class="row g-3">
      @foreach($trustBar as $ti => $tb)
        <div class="col-md-4">
          <div class="p-3 border rounded-3 bg-light">
            <div class="fw-bold small text-danger mb-2">Item {{ $loop->iteration }}</div>
            <div class="mb-2">
              <label class="form-label small fw-semibold mb-1">Title</label>
              <input type="text" class="form-control form-control-sm" name="trust_bar_data[{{ $ti }}][title]" value="{{ $tb['title'] ?? '' }}">
            </div>
            <div>
              <label class="form-label small fw-semibold mb-1">Subtitle</label>
              <input type="text" class="form-control form-control-sm" name="trust_bar_data[{{ $ti }}][sub]" value="{{ $tb['sub'] ?? '' }}">
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
  @endif

  @if($homeThemeSlug === 'evently')
  <!-- EVENTLY OUR IMPACT FEATURES (Evently Theme Only) -->
  <div class="card card-editor p-4 mb-4 border-purple" style="border: 1px solid #6C3CE1;">
    <h5 class="fw-bold mb-2 text-dark">
      <span class="badge text-white me-2 px-2 py-1" style="background: #6C3CE1;"><i class="fa-solid fa-gem me-1"></i> Evently Theme</span>
      'Our Impact' Feature Cards (4 Badges Below Hero)
    </h5>
    <p class="text-muted small mb-3">Edit the 4 feature pill badges on the Evently homepage.</p>

    @php
      $rawImpact = $agency->impact_features_data ?? null;
      if (is_string($rawImpact)) {
          $dec = json_decode($rawImpact, true);
          $rawImpact = is_string($dec) ? json_decode($dec, true) : $dec;
      }
      $impactFeatures = (is_array($rawImpact) && count($rawImpact) > 0)
        ? $rawImpact
        : [
            ['title' => 'Creative Planning',   'icon' => 'fa-wand-magic-sparkles'],
            ['title' => 'Dedicated Support',   'icon' => 'fa-users-gear'],
            ['title' => 'Customizable Packages', 'icon' => 'fa-box-open'],
            ['title' => 'Seamless Execution',  'icon' => 'fa-heart'],
          ];
    @endphp

    <div class="row g-3">
      @foreach($impactFeatures as $ii => $imp)
        <div class="col-md-3">
          <div class="p-3 border rounded-3 bg-light">
            <div class="fw-bold small text-primary mb-2">Card {{ $loop->iteration }}</div>
            <div class="mb-2">
              <label class="form-label small fw-semibold mb-1">Title</label>
              <input type="text" class="form-control form-control-sm" name="impact_features_data[{{ $ii }}][title]" value="{{ $imp['title'] ?? '' }}">
            </div>
            <div>
              <label class="form-label small fw-semibold mb-1">Icon Class</label>
              <input type="text" class="form-control form-control-sm" name="impact_features_data[{{ $ii }}][icon]" value="{{ $imp['icon'] ?? 'fa-star' }}">
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
  @endif

  <button type="submit" class="btn btn-success btn-lg fw-bold px-5">
    <i class="fa-solid fa-floppy-disk me-2"></i> Save Home Page
  </button>
</form>

<script>

  let vehicleCounter = {{ isset($calcVehicles) ? count($calcVehicles) : 0 }};
  function addVehicleType() {
    const container = document.getElementById('vehiclesContainer');
    if (!container) return;
    const currentCount = container.querySelectorAll('.vehicle-card-item').length;
    if (currentCount >= 20) {
      alert('Vehicle types limit reached! You can add a maximum of 20 vehicle types.');
      return;
    }
    const col = document.createElement('div');
    col.className = 'col-md-6 vehicle-card-item';
    col.innerHTML = `
      <div class="border rounded-3 p-3 bg-white position-relative shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div class="fw-bold small text-warning text-dark"><i class="fa-solid fa-car me-1"></i> New Vehicle</div>
          <button type="button" class="btn btn-sm btn-link text-danger p-0 fw-bold" onclick="removeVehicleType(this)" title="Remove Vehicle"><i class="fa-solid fa-trash-can"></i></button>
        </div>
        <div class="row g-2">
          <div class="col-md-6">
            <label class="form-label small fw-semibold mb-1">Vehicle Name</label>
            <input type="text" class="form-control form-control-sm" name="fare_calculator_data[vehicles][${vehicleCounter}][name]" value="Mini Cab">
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold mb-1">Price Per KM (₹)</label>
            <input type="number" step="0.5" class="form-control form-control-sm fw-bold text-success" name="fare_calculator_data[vehicles][${vehicleCounter}][rate]" value="12">
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Seats Info</label>
            <input type="text" class="form-control form-control-sm" name="fare_calculator_data[vehicles][${vehicleCounter}][seats]" value="4 Seats">
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Bags Info</label>
            <input type="text" class="form-control form-control-sm" name="fare_calculator_data[vehicles][${vehicleCounter}][bags]" value="1 Bag">
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Base Fare (₹)</label>
            <input type="number" step="1" class="form-control form-control-sm" name="fare_calculator_data[vehicles][${vehicleCounter}][base_fare]" value="40">
          </div>
          <div class="col-md-12">
            <label class="form-label small fw-semibold mb-1">Icon (FontAwesome Class)</label>
            <input type="text" class="form-control form-control-sm" name="fare_calculator_data[vehicles][${vehicleCounter}][icon]" value="fa-car">
          </div>
        </div>
      </div>
    `;
    container.appendChild(col);
    vehicleCounter++;
  }

  function removeVehicleType(btn) {
    const cardItem = btn.closest('.vehicle-card-item');
    if (cardItem) {
      cardItem.remove();
    }
  }

</script>

@endsection
