@extends('website_builder.agency_template.admin.layout')

@section('title', 'Contact Submitted - Agency Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="fw-extrabold mb-1"><i class="fa-solid fa-envelope-open-text text-indigo me-2" style="color: #4F46E5;"></i>Contact Submitted</h3>
    <p class="text-muted small mb-0">Messages submitted by visitors through the Contact Us form on your website.</p>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show rounded-3 fw-bold mb-4" role="alert">
    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<!-- Filter Form -->
<div class="card p-3 mb-4 shadow-sm" style="border: 1px solid #e2e8f0;">
  <form action="{{ route('website-builder.agency-admin.inquiries') }}" method="GET" class="row g-3 align-items-end" id="filterForm">
    <div class="col-md-3">
      <label class="form-label small fw-bold text-muted mb-1">Filter by Date</label>
      <select name="date_filter" class="form-select form-select-sm fw-semibold" onchange="toggleCustomDates(this.value)">
        <option value="">All Time</option>
        <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Today</option>
        <option value="yesterday" {{ request('date_filter') == 'yesterday' ? 'selected' : '' }}>Yesterday</option>
        <option value="custom" {{ request('date_filter') == 'custom' ? 'selected' : '' }}>Custom Date Range</option>
      </select>
    </div>
    <div class="col-md-3 custom-date-col" style="{{ request('date_filter') == 'custom' ? '' : 'display:none;' }}">
      <label class="form-label small fw-bold text-muted mb-1">Start Date</label>
      <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
    </div>
    <div class="col-md-3 custom-date-col" style="{{ request('date_filter') == 'custom' ? '' : 'display:none;' }}">
      <label class="form-label small fw-bold text-muted mb-1">End Date</label>
      <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
    </div>
    <div class="col-md-3">
      <button type="submit" class="btn btn-primary btn-sm fw-bold w-100" style="background: #4F46E5; border: none;">
        <i class="fa-solid fa-filter me-1"></i> Apply Filter
      </button>
    </div>
  </form>
</div>

<script>
function toggleCustomDates(val) {
  const cols = document.querySelectorAll('.custom-date-col');
  cols.forEach(col => {
    col.style.display = val === 'custom' ? 'block' : 'none';
  });
}
</script>

<div class="card card-editor p-4">
  @if(isset($inquiries) && count($inquiries) > 0)
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light small text-uppercase">
          <tr>
            <th>#</th>
            <th>Submitted Date</th>
            <th>Client Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($inquiries as $idx => $inq)
            <tr>
              <td class="fw-bold text-muted">{{ $idx + 1 }}</td>
              <td class="small text-muted fw-semibold">{{ $inq->created_at->format('M d, Y h:i A') }}</td>
              <td class="fw-bold text-slate-900">{{ $inq->name }}</td>
              <td><a href="mailto:{{ $inq->email }}" class="text-decoration-none fw-semibold">{{ $inq->email }}</a></td>
              <td>{{ $inq->phone ?? 'N/A' }}</td>
              <td>
                @if(str_starts_with((string) ($inq->subject ?? ''), 'Ride Booking:'))
                  <span class="badge bg-warning text-dark fw-bold"><i class="fa-solid fa-taxi me-1"></i>{{ $inq->subject }}</span>
                @else
                  <span class="badge bg-light text-dark border">{{ $inq->subject ?? 'General Inquiry' }}</span>
                @endif
              </td>
              <td class="small text-slate-700" style="max-width: 240px;">
                <span class="d-inline-block text-truncate" style="max-width: 230px;" title="{{ $inq->message }}">
                  {{ \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', (string) $inq->message), 60) }}
                </span>
              </td>
              <td>
                <div class="d-flex align-items-center gap-2 text-nowrap">
                  <button type="button"
                          class="btn btn-sm btn-outline-primary"
                          title="View Details"
                          data-name="{{ $inq->name }}"
                          data-email="{{ $inq->email }}"
                          data-phone="{{ $inq->phone ?? 'N/A' }}"
                          data-subject="{{ $inq->subject ?? 'General Inquiry' }}"
                          data-date="{{ $inq->created_at->format('M d, Y h:i A') }}"
                          data-message="{{ $inq->message }}"
                          onclick="openInquiryViewModal(this)">
                    <i class="fa-solid fa-eye"></i> View
                  </button>
                  <form action="{{ route('website-builder.agency-admin.inquiries.delete', $inq->id) }}" method="POST" class="m-0" onsubmit="return confirm('Delete this message?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Message"><i class="fa-solid fa-trash"></i> Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="mt-4 d-flex justify-content-center">
      {{ $inquiries->links('pagination::bootstrap-5') }}
    </div>
  @else
    <div class="text-center py-5 bg-light rounded-3">
      <i class="fa-solid fa-envelope-open text-muted fs-1 mb-2"></i>
      <h6 class="fw-bold text-muted mb-1">No contact submissions received yet.</h6>
      <p class="small text-muted mb-0">When visitors fill out the Contact Us form on your live site, their messages will show up here.</p>
    </div>
  @endif
</div>

<!-- View Inquiry Modal -->
<div class="modal fade" id="inquiryViewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom bg-light rounded-top-4">
        <h5 class="modal-title fw-bold mb-0"><i class="fa-solid fa-envelope-open-text text-primary me-2"></i>Submission Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <div class="small text-muted fw-semibold">Client Name</div>
            <div class="fw-bold text-dark" id="inqModalName">-</div>
          </div>
          <div class="col-md-6">
            <div class="small text-muted fw-semibold">Submitted Date</div>
            <div class="fw-semibold text-dark" id="inqModalDate">-</div>
          </div>
          <div class="col-md-6">
            <div class="small text-muted fw-semibold">Email</div>
            <div><a href="#" id="inqModalEmail" class="text-decoration-none fw-semibold">-</a></div>
          </div>
          <div class="col-md-6">
            <div class="small text-muted fw-semibold">Phone</div>
            <div class="fw-semibold text-dark" id="inqModalPhone">-</div>
          </div>
          <div class="col-12">
            <div class="small text-muted fw-semibold mb-1">Subject</div>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2" id="inqModalSubject">-</span>
          </div>
        </div>
        <div class="p-3 bg-light rounded-3 border">
          <div class="small text-muted fw-semibold mb-2">Full Message / Details</div>
          <div id="inqModalMessage" class="text-dark" style="white-space: pre-line; line-height: 1.65;"></div>
        </div>
      </div>
      <div class="modal-footer border-top bg-light rounded-bottom-4">
        <button type="button" class="btn btn-secondary btn-sm fw-semibold" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
function openInquiryViewModal(btn) {
  document.getElementById('inqModalName').textContent = btn.dataset.name || '-';
  document.getElementById('inqModalDate').textContent = btn.dataset.date || '-';
  var emailEl = document.getElementById('inqModalEmail');
  var email = btn.dataset.email || '';
  emailEl.textContent = email || '-';
  emailEl.href = email ? ('mailto:' + email) : '#';
  document.getElementById('inqModalPhone').textContent = btn.dataset.phone || 'N/A';
  document.getElementById('inqModalSubject').textContent = btn.dataset.subject || 'General Inquiry';
  document.getElementById('inqModalMessage').textContent = btn.dataset.message || '';
  var modal = new bootstrap.Modal(document.getElementById('inquiryViewModal'));
  modal.show();
}
</script>
@endsection
