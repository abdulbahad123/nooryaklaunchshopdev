@extends('website_builder.finance_theme.layout')

@section('title', 'Contact Us — ' . ($agency->site_title ?? 'Financia'))

@section('content')
<section style="background:linear-gradient(135deg,#071936,#133362);color:#fff;padding:48px 16px;">
  <div class="container" style="max-width:1160px;">
    <span class="badge rounded-pill mb-2" style="background:rgba(244,196,78,0.2);color:#F4C44E;">Get in Touch</span>
    <h1 class="fw-bold mb-2">Speak with a Financia Advisor</h1>
  </div>
</section>

<section class="container py-5" style="max-width:1160px;">
  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card border rounded-4 p-4 h-100 shadow-sm">
        <h5 class="fw-bold mb-3" style="color:#0B2447;">Contact Information</h5>
        <p class="mb-2"><i class="fa-solid fa-phone me-2 text-warning"></i> {{ $agency->phone ?? '1800-123-4567' }}</p>
        <p class="mb-2"><i class="fa-solid fa-envelope me-2 text-warning"></i> {{ $agency->email ?? 'support@financia.com' }}</p>
        <p class="mb-0"><i class="fa-solid fa-location-dot me-2 text-warning"></i> {{ $agency->address ?? '123 Finance Avenue, New Delhi, 110001' }}</p>
      </div>
    </div>
    <div class="col-lg-7">
      <div class="card border rounded-4 p-4 shadow-sm">
        <h5 class="fw-bold mb-3" style="color:#0B2447;">Send a Message or Loan Enquiry</h5>
        <form action="{{ route('website-builder.templates.finance.contact.submit') }}" method="POST">
          @csrf
          <input type="hidden" name="subdomain" value="{{ $subdomain ?? '' }}">
          <div class="row g-3">
            <div class="col-sm-6"><input type="text" name="name" class="form-control" placeholder="Full Name *" required></div>
            <div class="col-sm-6"><input type="email" name="email" class="form-control" placeholder="Email Address *" required></div>
            <div class="col-sm-6"><input type="text" name="phone" class="form-control" placeholder="Phone Number"></div>
            <div class="col-sm-6"><input type="text" name="subject" class="form-control" placeholder="Subject (e.g. Home Loan)"></div>
            <div class="col-12"><textarea name="message" rows="4" class="form-control" placeholder="How can we help you? *" required></textarea></div>
            <div class="col-12"><button type="submit" class="fin-btn-gold">Send Message <i class="fa-solid fa-arrow-right"></i></button></div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
@endsection
