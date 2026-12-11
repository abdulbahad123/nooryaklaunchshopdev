@extends('website_builder.agency_template.admin.layout')

@section('title', 'Edit Contact Page - DesignAGENCY Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="fw-extrabold mb-1"><i class="fa-solid fa-envelope text-indigo me-2" style="color: #4F46E5;"></i>Edit Contact Page</h3>
    <p class="text-muted small mb-0">Update contact headings, sub-headings, and 4 FAQs accordion questions.</p>
  </div>
  <div class="d-flex gap-2 align-items-center">
    <button type="submit" form="adminSettingsForm" class="btn btn-success btn-sm fw-bold shadow-sm"><i class="fa-solid fa-floppy-disk me-1"></i> Save Changes</button>
    <a href="{{ $liveUrl ?? $customerLiveUrl ?? route('website-builder.templates.digital_agency') }}" target="_blank" class="btn btn-outline-success btn-sm fw-bold">
    <i class="fa-solid fa-eye me-1"></i> Preview Contact Page
  </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show rounded-3 fw-bold mb-4" role="alert">
    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

@php
  $activeTheme = $agency->template_type ?? session('demo_template', 'digital_agency');
  $themeDefs = \App\Models\WebsiteBuilder\WbAgencySetting::editableSectionDefaults($activeTheme);
  $rawBullets = $agency->contact_bullets_data ?? null;
  if (is_string($rawBullets)) {
      $dec = json_decode($rawBullets, true);
      $rawBullets = is_string($dec) ? json_decode($dec, true) : $dec;
  }
  $bullets = (is_array($rawBullets) && count($rawBullets) > 0)
    ? $rawBullets
    : ($themeDefs['contact_bullets_data'] ?? [
        ['title' => 'Quick Response', 'text' => 'We reply to all inquiries within 24 hours.'],
        ['title' => 'Expert Support', 'text' => 'Our lead planners are here to help you 24/7.'],
        ['title' => 'Plan Your Project', 'text' => 'Let us turn your vision into extraordinary reality.'],
      ]);
@endphp

<form action="{{ route('website-builder.agency-admin.update') }}" method="POST" enctype="multipart/form-data" id="adminSettingsForm">
  @csrf
  <input type="hidden" name="template_type" value="{{ $agency->template_type ?? session('demo_template', 'digital_agency') }}">
  <input type="hidden" name="contact_bullets_data_present" value="1">

  <!-- CONTACT HEADINGS & BANNER IMAGE -->
  <div class="card card-editor p-4 mb-4">
    <h5 class="fw-bold mb-3"><i class="fa-solid fa-heading text-success me-2"></i>Contact Page Headings & Banner</h5>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label fw-semibold small">Contact Badge Pill</label>
        <input type="text" class="form-control" name="contact_badge" value="{{ $agency->contact_badge ?? ($agency->social_links['_custom_fields']['contact_badge'] ?? 'Contact Us') }}">
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold small">Contact Main Title</label>
        <input type="text" class="form-control" name="contact_title" value="{{ $agency->contact_title ?? "Let's Build Something Amazing Together!" }}">
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold small">Contact Subtitle</label>
        <input type="text" class="form-control" name="contact_subtitle" value="{{ $agency->contact_subtitle ?? "Have a project in mind or just want to say hello? We'd love to hear from you." }}">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold small">Contact Form Title</label>
        <input type="text" class="form-control" name="contact_form_title" value="{{ $agency->contact_form_title ?? ($agency->social_links['_custom_fields']['contact_form_title'] ?? 'Send Us a Message') }}">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold small">Contact Form Subtitle</label>
        <input type="text" class="form-control" name="contact_form_subtitle" value="{{ $agency->contact_form_subtitle ?? ($agency->social_links['_custom_fields']['contact_form_subtitle'] ?? 'Fill out the form below and our team will assist you immediately.') }}">
      </div>
      <div class="col-md-12">
        <label class="form-label fw-semibold small">Working Hours (Contact Card & Footer)</label>
        <textarea class="form-control" name="working_hours" rows="2" placeholder="e.g. Monday – Sunday&#10;24 Hours Available">{{ $agency->working_hours ?? "Monday – Sunday\n24 Hours Available" }}</textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold small">Upload 'Ready to Start Your Project?' Image File</label>
        <input type="file" class="form-control" name="contact_image_file" accept="image/*">
        <div class="form-text small text-muted">Upload a photo for the consultant card on the Contact Us page.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold small">Or Image Path / URL</label>
        <input type="text" class="form-control" name="contact_image" value="{{ $agency->contact_image ?? 'assets/website_builder/Templates/Digital_agency/contact_footer.png' }}">
        @if(!empty($agency->contact_image))
          <div class="mt-2 d-flex align-items-center gap-2">
            <span class="small fw-semibold text-muted">Current Preview:</span>
            <img src="{{ str_starts_with($agency->contact_image, 'http') ? $agency->contact_image : asset($agency->contact_image) }}" onerror="this.src='{{ asset('assets/website_builder/Templates/Digital_agency/contact_footer.png') }}';" style="height: 44px; width: 60px; object-fit: contain; border-radius: 6px; border: 1px solid #e2e8f0; background: #ECFDF5;">
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- GOOGLE MAPS API KEY & LOCATION SETTINGS -->
  <div class="card card-editor p-4 mb-4">
    <h5 class="fw-bold mb-3"><i class="fa-solid fa-map-location-dot text-danger me-2"></i>Google Maps API Key & Location</h5>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label fw-semibold small">Google Maps API Key (Specifically for Texigo & Map Embeds)</label>
        <input type="text" class="form-control" name="google_map_api_key" value="{{ $agency->google_map_api_key ?? $agency->google_maps_api_key ?? '' }}" placeholder="AIzaSy...">
        <div class="form-text small text-muted">Enter your Google Maps JavaScript / Places / Distance Matrix API key for live auto-distance calculation and map embeds.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold small">Map Location / Business Address</label>
        <input type="text" class="form-control" name="address" value="{{ $agency->address ?? '123 Mobility Way, City Center, NY 10001' }}" placeholder="123 Mobility Way, City Center, NY 10001">
        <div class="form-text small text-muted">This address is used to render your map location on the contact page.</div>
      </div>
    </div>
  </div>

  <!-- 24/7 HELPLINE & CONTACT HIGHLIGHT BULLETS -->
  <div class="card card-editor p-4 mb-4">
    <h5 class="fw-bold mb-3"><i class="fa-solid fa-headset text-primary me-2"></i>24/7 Helpline Box & Contact Left Side Bullets</h5>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label fw-semibold small">Helpline Box Title</label>
        <input type="text" class="form-control" name="helpline_title" value="{{ $agency->helpline_title ?? ($themeDefs['helpline_title'] ?? 'Need Immediate Assistance?') }}" placeholder="Need Immediate Assistance?">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold small">Helpline Button Text</label>
        <input type="text" class="form-control" name="helpline_btn_text" value="{{ $agency->helpline_btn_text ?? ($themeDefs['helpline_btn_text'] ?? 'Call Dispatch Now') }}" placeholder="Call Dispatch Now">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold small">Helpline Description</label>
        <input type="text" class="form-control" name="helpline_desc" value="{{ $agency->helpline_desc ?? ($themeDefs['helpline_desc'] ?? 'Speak directly with our helpline for quick support.') }}" placeholder="Speak directly with our helpline...">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold small">Helpline Button Phone / URL</label>
        <input type="text" class="form-control" name="helpline_btn_url" value="{{ $agency->helpline_btn_url ?? ($themeDefs['helpline_btn_url'] ?? 'tel:9360157880') }}" placeholder="tel:9360157880 or /contact">
      </div>

      <div class="col-12 mt-4">
        <h6 class="fw-bold text-dark mb-2">Contact Highlight Bullets (Left Side)</h6>
        <div class="row g-2">
          @foreach($bullets as $bi => $bullet)
            <div class="col-md-4">
              <div class="p-3 border rounded-3 bg-light">
                <div class="fw-bold small text-primary mb-2">Bullet {{ $loop->iteration }}</div>
                <div class="mb-2">
                  <label class="form-label small fw-semibold">Title</label>
                  <input type="text" class="form-control form-control-sm" name="contact_bullets_data[{{ $bi }}][title]" value="{{ $bullet['title'] ?? '' }}">
                </div>
                <div>
                  <label class="form-label small fw-semibold">Description</label>
                  <textarea class="form-control form-control-sm" name="contact_bullets_data[{{ $bi }}][text]" rows="2">{{ $bullet['text'] ?? ($bullet['desc'] ?? '') }}</textarea>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  <!-- FAQS -->
  <button type="submit" class="btn btn-success btn-lg fw-bold px-5 mb-4">
    <i class="fa-solid fa-floppy-disk me-2"></i> Save Contact Page
  </button>
</form>

  <!-- FAQ LIST TABLE -->
  <div class="card card-editor p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
      <div>
        <h5 class="fw-bold mb-1"><i class="fa-solid fa-circle-question text-success me-2"></i>Frequently Asked Questions List</h5>
        <p class="text-muted small mb-0">Click Edit on any FAQ to open its dedicated editor page.</p>
      </div>
      <a href="{{ route('website-builder.agency-admin.section_item', ['type' => 'faqs', 'index' => 'new']) }}" class="btn btn-sm btn-success fw-bold px-3 rounded-pill">
        <i class="fa-solid fa-plus me-1"></i> Add FAQ
      </a>
    </div>

    @php
      $rawFaqs = $agency->faqs_data ?? null;
      if (is_string($rawFaqs)) {
          $dec = json_decode($rawFaqs, true);
          $rawFaqs = is_string($dec) ? json_decode($dec, true) : $dec;
      }
      $faqsData = (is_array($rawFaqs) && count($rawFaqs) > 0)
        ? array_values($rawFaqs)
        : [
            ['q' => 'How soon can we start our project?', 'a' => 'Once we understand your requirements, we can typically start within 2–3 business days.'],
            ['q' => 'What information do you need to get started?', 'a' => 'We will need your brand assets, project goals, target audience, and any content guidelines.'],
            ['q' => 'Do you offer ongoing support?', 'a' => 'Yes! We offer comprehensive maintenance, updates, and ongoing digital strategy support.'],
            ['q' => 'How do I know if my project is a good fit?', 'a' => 'Feel free to send us a quick message or book a discovery call, and our team will evaluate your needs!'],
          ];
    @endphp

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:55px;">#</th>
            <th>Question</th>
            <th>Answer</th>
            <th style="width:155px;" class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($faqsData as $fi => $faq)
            <tr>
              <td class="fw-bold text-muted">{{ $loop->iteration }}</td>
              <td class="fw-bold text-dark">{{ $faq['q'] ?? ($faq['question'] ?? '') }}</td>
              <td class="small text-muted">{{ \Illuminate\Support\Str::limit($faq['a'] ?? ($faq['answer'] ?? ''), 70) }}</td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="{{ route('website-builder.agency-admin.section_item', ['type' => 'faqs', 'index' => $fi]) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                    <i class="fa-solid fa-pen me-1"></i> Edit
                  </a>
                  <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDeleteSectionItem('faqs', {{ $fi }}, 'FAQ')" title="Delete">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-center text-muted py-4">No FAQs added yet. Click <strong>+ Add FAQ</strong>.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
