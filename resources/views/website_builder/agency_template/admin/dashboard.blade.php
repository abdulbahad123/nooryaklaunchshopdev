@extends('website_builder.agency_template.admin.layout')

@php
  $activeSlug = $agency->template_type ?? null;
  if (empty($activeSlug) || $activeSlug === 'digital_agency') {
      if (isset($customer) && $customer) {
          $cp = \App\Models\WebsiteBuilder\WbTemplatePurchase::where(function($q) use ($customer) {
              if (!empty($customer->id)) $q->where('customer_id', $customer->id);
              if (!empty($customer->email)) $q->orWhere('customer_email', $customer->email);
          })->latest()->first();
          if ($cp && !empty($cp->template_slug) && $cp->template_slug !== 'digital_agency') {
              $activeSlug = $cp->template_slug;
          }
      }
  }
  if (empty($activeSlug)) {
      $activeSlug = session('demo_template', 'digital_agency');
  }
  $tmplTitles = [
    'digital_agency' => 'Digital Agency',
    'interior'       => 'InteriorCRAFT',
    'texigo'         => 'TaxiGo Mobility',
    'construction'   => 'BuildCraft Construction',
    'evently'        => 'Evently',
  ];
  $displayTmpl = $tmplTitles[$activeSlug] ?? ucfirst(str_replace('_', ' ', $activeSlug));
@endphp

@section('title', 'Template Dashboard - ' . $displayTmpl)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="fw-extrabold mb-1"><i class="fa-solid fa-chart-pie text-indigo me-2" style="color: #4F46E5;"></i>{{ $displayTmpl }} Admin Dashboard</h3>
    <p class="text-muted small mb-0">Overview of {{ $agency->site_title ?? $displayTmpl }} template analytics, pages & customer contact submissions.</p>
  </div>
  <a href="{{ $liveUrl ?? (isset($customer) && !empty($customer->subdomain) ? route('website-builder.subdomain.site', ['subdomain' => $customer->subdomain]) : route('website-builder.templates.digital_agency')) }}" target="_blank" class="btn btn-emerald text-white fw-bold px-4" style="background: #10B981; border-radius: 10px;">
    <i class="fa-solid fa-globe me-2"></i> Live Website
  </a>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show rounded-3 fw-bold mb-4" role="alert">
    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<!-- METRIC CARDS -->
<div class="row g-4 mb-4">
  <div class="col-md-3">
    <div class="card card-editor p-4">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <div class="small text-muted fw-bold text-uppercase mb-1" style="font-size: 11px;">Contact Inquiries</div>
          <h2 class="fw-extrabold text-slate-900 mb-0">{{ $inquiriesCount ?? 0 }}</h2>
        </div>
        <div class="p-3 rounded-circle text-indigo" style="background: #EEF2FF; color: #4F46E5;"><i class="fa-solid fa-envelope-open-text fs-4"></i></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-editor p-4">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <div class="small text-muted fw-bold text-uppercase mb-1" style="font-size: 11px;">Active Services</div>
          <h2 class="fw-extrabold text-slate-900 mb-0">6</h2>
        </div>
        <div class="rounded-circle text-emerald flex-shrink-0 d-flex align-items-center justify-content-center" style="width:52px;height:52px;background:#ECFDF5;color:#10B981;"><i class="fa-solid fa-layer-group fs-4"></i></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-editor p-4">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <div class="small text-muted fw-bold text-uppercase mb-1" style="font-size: 11px;">Portfolio Items</div>
          <h2 class="fw-extrabold text-slate-900 mb-0">8</h2>
        </div>
        <div class="p-3 rounded-circle text-purple" style="background: #F3E8FF; color: #9333EA;"><i class="fa-solid fa-briefcase fs-4"></i></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-editor p-4">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <div class="small text-muted fw-bold text-uppercase mb-1" style="font-size: 11px;">Team Members</div>
          <h2 class="fw-extrabold text-slate-900 mb-0">4</h2>
        </div>
        <div class="p-3 rounded-circle text-amber" style="background: #FEF3C7; color: #D97706;"><i class="fa-solid fa-user-group fs-4"></i></div>
      </div>
    </div>
  </div>
</div>

@if($activeSlug === 'texigo')
<!-- TEXIGO RIDE BOOKINGS TABLE (Specific to TaxiGo Theme) -->
<div class="card card-editor p-4 mb-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h5 class="fw-bold mb-1">
        <i class="fa-solid fa-taxi text-warning me-2"></i>Texigo Ride Bookings
        <span class="badge bg-warning text-dark ms-2" style="font-size: 11px;">{{ $rideBookingsCount ?? 0 }} Total</span>
      </h5>
      <p class="text-muted small mb-0">Live ride bookings submitted from the TaxiGo Fare Calculator ("Book This Ride").</p>
    </div>
    <a href="{{ route('website-builder.agency-admin.inquiries') }}" class="btn btn-sm btn-outline-dark fw-bold">All Bookings &amp; Inquiries →</a>
  </div>

  @if(isset($rideBookings) && count($rideBookings) > 0)
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light small text-uppercase">
          <tr>
            <th>Booked On</th>
            <th>Passenger</th>
            <th>Contact</th>
            <th>Ride &amp; Fare</th>
            <th>Trip Details</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($rideBookings as $rb)
            <tr>
              <td class="small text-muted fw-semibold">{{ $rb->created_at ? $rb->created_at->format('M d, Y h:i A') : '' }}</td>
              <td class="fw-bold text-slate-900">{{ $rb->name }}</td>
              <td class="small">
                <div><a href="mailto:{{ $rb->email }}" class="text-decoration-none">{{ $rb->email }}</a></div>
                <div class="text-muted">{{ $rb->phone ?? 'N/A' }}</div>
              </td>
              <td><span class="badge bg-warning text-dark fw-bold">{{ $rb->subject }}</span></td>
              <td class="small text-slate-700" style="white-space: pre-line; max-width: 280px;">{{ $rb->message }}</td>
              <td>
                <form action="{{ route('website-builder.agency-admin.inquiries.delete', $rb->id) }}" method="POST" onsubmit="return confirm('Delete this ride booking?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <div class="text-center py-4 bg-light rounded-3">
      <i class="fa-solid fa-taxi text-warning fs-2 mb-2"></i>
      <h6 class="fw-bold text-muted mb-1">No ride bookings yet.</h6>
      <p class="small text-muted mb-0">When visitors click "Book This Ride" on your TaxiGo fare calculator, bookings will appear right here.</p>
    </div>
  @endif
</div>
@endif

@if($activeSlug === 'real_estate')
<div class="card card-editor p-4 mb-4" style="border-left: 4px solid #E7B657;">
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
      <h5 class="fw-bold mb-1">
        <i class="fa-solid fa-calendar-check text-warning me-2"></i>Real Estate Site Visit Bookings
        <span class="badge bg-dark text-warning ms-2" style="font-size:11px;">{{ $siteVisitBookingsCount ?? 0 }} Total</span>
      </h5>
      <p class="text-muted small mb-0">Property &amp; land site visit appointments submitted from your EliteNest "Schedule a Site Visit" form (with automated email copy).</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('website-builder.agency-admin.real_estate') }}" class="btn btn-sm btn-warning fw-bold text-dark"><i class="fa-solid fa-house-chimney me-1"></i> Manage Properties &amp; Land</a>
      <a href="{{ route('website-builder.agency-admin.inquiries') }}" class="btn btn-sm btn-outline-primary fw-bold">View All Inquiries →</a>
    </div>
  </div>

  @if(isset($siteVisitBookings) && count($siteVisitBookings) > 0)
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light small text-uppercase">
          <tr>
            <th>Booked On</th>
            <th>Client</th>
            <th>Email &amp; Phone</th>
            <th>Property &amp; Visit Date</th>
            <th>Details</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($siteVisitBookings as $sv)
            <tr>
              <td class="small text-muted fw-semibold">{{ $sv->created_at ? $sv->created_at->format('M d, Y h:i A') : '' }}</td>
              <td class="fw-bold text-slate-900">{{ $sv->name }}</td>
              <td class="small">
                <div><a href="mailto:{{ $sv->email }}" class="text-decoration-none">{{ $sv->email }}</a></div>
                <div class="text-muted">{{ $sv->phone ?? 'N/A' }}</div>
              </td>
              <td><span class="badge bg-dark text-warning fw-bold">{{ $sv->subject }}</span></td>
              <td class="small text-slate-700" style="white-space: pre-line; max-width: 280px;">{{ $sv->message }}</td>
              <td>
                <form action="{{ route('website-builder.agency-admin.inquiries.delete', $sv->id) }}" method="POST" onsubmit="return confirm('Delete this site visit booking?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <div class="text-center py-4 bg-light rounded-3">
      <i class="fa-solid fa-calendar-check text-warning fs-2 mb-2"></i>
      <h6 class="fw-bold text-muted mb-1">No site visit bookings yet.</h6>
      <p class="small text-muted mb-0">When visitors submit the "Schedule a Site Visit" form on your Real Estate site, bookings will appear right here.</p>
    </div>
  @endif
</div>
@endif

<!-- USER SUBMITTED CONTACT INQUIRIES TABLE (User Task 2 Match) -->
<div class="card card-editor p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h5 class="fw-bold mb-1"><i class="fa-solid fa-inbox text-indigo me-2"></i>Recent Contact Form Submissions</h5>
      <p class="text-muted small mb-0">User submitted data received directly from the frontend contact form.</p>
    </div>
    <a href="{{ route('website-builder.agency-admin.inquiries') }}" class="btn btn-sm btn-outline-primary fw-bold">View All Submissions →</a>
  </div>

  @if(isset($recentInquiries) && count($recentInquiries) > 0)
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light small text-uppercase">
          <tr>
            <th>Date</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($recentInquiries as $inq)
            <tr>
              <td class="small text-muted fw-semibold">{{ $inq->created_at->format('M d, Y h:i A') }}</td>
              <td class="fw-bold text-slate-900">{{ $inq->name }}</td>
              <td><a href="mailto:{{ $inq->email }}" class="text-decoration-none">{{ $inq->email }}</a></td>
              <td>{{ $inq->phone ?? 'N/A' }}</td>
              <td><span class="badge bg-light text-dark border">{{ $inq->subject ?? 'General Inquiry' }}</span></td>
              <td class="small text-muted" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $inq->message }}</td>
              <td>
                <form action="{{ route('website-builder.agency-admin.inquiries.delete', $inq->id) }}" method="POST" onsubmit="return confirm('Delete this message?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <div class="text-center py-5 bg-light rounded-3">
      <i class="fa-solid fa-envelope-open text-muted fs-1 mb-2"></i>
      <h6 class="fw-bold text-muted mb-1">No contact submissions received yet.</h6>
      <p class="small text-muted mb-0">When visitors fill out the Contact Us form on your live site, their messages will show up here.</p>
    </div>
  @endif
</div>
@endsection
