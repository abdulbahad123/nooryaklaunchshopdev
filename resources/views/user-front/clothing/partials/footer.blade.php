<!-- Footer v10 (Clothing) Start -->
<footer class="footer-area footer-v10">

  <!-- Newsletter Strip (Horizontal) -->
  <div class="newsletter-strip-horizontal">
    <div class="container">
      <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap:20px;">
        <div>
          <h3>{{ @$footer->subscriber_title ?? ($keywords['Get 10% Off Your First Order'] ?? __('Get 10% Off Your First Order')) }}</h3>
          <p>{{ @$footer->subscriber_text ?? ($keywords['Join our newsletter and be the first to know about new arrivals, exclusive offers and more.'] ?? __('Join our newsletter and be the first to know about new arrivals, exclusive offers and more.')) }}</p>
        </div>
        <form class="newsletter-form" action="{{ route('front.user.subscribe', getParam()) }}">
          @csrf
          <input placeholder="{{ $keywords['Enter Your Email'] ?? __('Enter Your Email') }}" type="email" name="email" autocomplete="off" required>
          <button type="submit">{{ $keywords['Subscribe'] ?? __('Subscribe') }}</button>
        </form>
      </div>
    </div>
  </div>

  <div class="footer-top">
    <div class="container">
      <div class="row gx-xl-5 gy-4">
        <!-- Brand Info -->
        <div class="col-lg-3 col-md-6 col-12">
          <div class="footer-widget">
            <div class="footer-logo" style="margin-bottom:20px;">
              <a href="{{ route('front.user.detail.view', getParam()) }}">
                @if(!empty(@$footer->footer_logo))
                  <img src="{{ asset('assets/front/img/footer/' . @$footer->footer_logo) }}" alt="Logo" style="max-height: 60px; max-width: 220px; object-fit: contain;">
                @elseif(!empty(@$userBs->dark_logo))
                  <img src="{{ asset('assets/front/img/user/' . @$userBs->dark_logo) }}" alt="Logo" style="max-height: 60px; max-width: 220px; object-fit: contain;">
                @elseif(!empty(@$userBs->logo))
                  <img src="{{ asset('assets/front/img/user/' . @$userBs->logo) }}" alt="Logo" style="max-height: 60px; max-width: 220px; object-fit: contain;">
                @else
                  <span style="font-family:var(--clothing-body-font);font-size:26px;font-weight:700;letter-spacing:0.5px;color:#000;text-transform:uppercase;">{{ $userBs->website_title ?? $user->username }}<span>.</span></span>
                @endif
              </a>
            </div>
            <p class="footer-desc footer_description" style="font-size:13px;line-height:1.6;margin-bottom:20px;">
              {{ @$footer->footer_text ?? ($keywords['Modern style for every story. Quality you can feel.'] ?? __('Modern style for every story. Quality you can feel.')) }}
            </p>
            @if(count($social_medias) > 0)
              <div class="social-link" style="margin-top:20px;display:flex;gap:10px;">
                @foreach($social_medias as $social)
                  @php $url = preg_match('/^https?:\/\//', $social->url) ? $social->url : 'http://' . $social->url; @endphp
                  <a style="width:32px;height:32px;border-radius:50%;background:#e0e0e0;color:#000;display:flex;align-items:center;justify-content:center;font-size:13px;transition:background 0.3s;" href="{{ $url }}" target="_blank" onmouseover="this.style.background='#000';this.style.color='#fff';" onmouseout="this.style.background='#e0e0e0';this.style.color='#000';">
                    <i class="{{ $social->icon }}"></i>
                  </a>
                @endforeach
              </div>
            @endif
          </div>
        </div>

        <!-- Useful Links & Policies -->
        <div class="col-lg-3 col-md-6 col-6">
          <div class="footer-widget">
            <h4 class="footer-heading">{{ $footer->useful_links_title ?? __('Quick Links') }}</h4>
            <ul class="footer-links" style="list-style:none;padding-left:0;line-height:2.2;">
              @if (count($ulinks) > 0)
                @foreach($ulinks as $link)
                  <li><a href="{{ $link->url }}">{{ $link->name }}</a></li>
                @endforeach
              @else
                <li><a href="{{ route('front.user.privacy_policy', getParam()) }}">{{ $keywords['Privacy Policy'] ?? __('Privacy Policy') }}</a></li>
                <li><a href="{{ route('front.user.terms_conditions', getParam()) }}">{{ $keywords['Terms & Conditions'] ?? __('Terms & Conditions') }}</a></li>
                <li><a href="{{ route('front.user.refund_policy', getParam()) }}">{{ $keywords['Refund Policy'] ?? __('Refund Policy') }}</a></li>
                <li><a href="{{ route('front.user.shipping_policy', getParam()) }}">{{ $keywords['Shipping Policy'] ?? __('Shipping Policy') }}</a></li>
              @endif
            </ul>
          </div>
        </div>

        <!-- Collections -->
        <div class="col-lg-3 col-md-6 col-6">
          <div class="footer-widget">
            <h4 class="footer-heading">{{ $keywords['Collections'] ?? __('Collections') }}</h4>
            <ul class="footer-links" style="list-style:none;padding-left:0;line-height:2.2;">
              @foreach($categories->take(6) as $cat)
                <li><a href="{{ route('front.user.shop', [getParam(), 'category=' . $cat->slug]) }}">{{ $cat->name }}</a></li>
              @endforeach
            </ul>
          </div>
        </div>

        <!-- Contact Us -->
        <div class="col-lg-3 col-md-6 col-12">
          <div class="footer-widget">
            <h4 class="footer-heading">{{ $keywords['Contact Us'] ?? __('Contact Us') }}</h4>
            @php
              $phoneRaw = !empty(@$userContact->contact_numbers) ? $userContact->contact_numbers : (!empty(@$user->phone) ? $user->phone : @$userBs->contact_number);
              $mailRaw = !empty(@$userContact->contact_mails) ? $userContact->contact_mails : (!empty(@$user->email) ? $user->email : @$userBs->email);
              $addrRaw = !empty(@$userContact->contact_addresses) ? $userContact->contact_addresses : (!empty(@$user->address) ? $user->address : @$userBs->address);
              $phone_numbers = !empty($phoneRaw) ? explode(',', $phoneRaw) : [];
              $emails = !empty($mailRaw) ? explode(',', $mailRaw) : [];
              $addresses = !empty($addrRaw) ? preg_split('/\r\n|\r|\n/', $addrRaw) : [];
            @endphp
            <ul class="footer-links" style="list-style:none;padding-left:0;line-height:2.2;font-size:13px;color:#555;">
              @if(count($phone_numbers) > 0)
                <li style="display: flex; flex-wrap: wrap; align-items: center; gap: 4px;">
                  <i class="fal fa-phone" style="margin-right:8px;"></i>
                  @php
                    $cleanPhones = array_values(array_filter(array_map('trim', $phone_numbers)));
                  @endphp
                  @foreach($cleanPhones as $phone)
                    <span class="phone-item" style="display: inline-flex; align-items: center; white-space: nowrap;">
                      <a href="tel:{{ $phone }}">{{ $phone }}</a>@if(!$loop->last)<span>,</span>@endif
                    </span>
                  @endforeach
                </li>
              @endif
              @if(count($emails) > 0)
                <li>
                  <i class="fal fa-envelope" style="margin-right:8px;"></i>
                  @foreach($emails as $em)
                    @php $eTrim = trim($em); @endphp
                    @if (!empty($eTrim))
                      <a href="mailto:{{ $eTrim }}" style="display: block; margin-left: 20px; word-break: break-all;">{{ $eTrim }}</a>
                    @endif
                  @endforeach
                </li>
              @endif
              @if(count($addresses) > 0)
                @foreach($addresses as $address)
                  @if(!empty(trim($address)))
                    <li>
                      <i class="fal fa-map-marker-alt" style="margin-right:8px;"></i>
                      {{ trim($address) }}
                    </li>
                  @endif
                @endforeach
              @endif
            </ul>
            @includeIf('user-front.partials.pwa-app-button')
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="container">
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <p>{!! replaceBaseUrl($footer->copyright_text ?? null) ?: ('Copyright &copy; ' . date('Y') . ' ' . ($userBs->website_title ?? 'Metroshop') . '. All Rights Reserved.') !!}
              @php $_ebPowered = function_exists('getEcomBuilderPoweredByInfo') ? getEcomBuilderPoweredByInfo() : ['brand_name' => 'EcomBuilder', 'brand_url' => 'https://launchshop.in/', 'is_custom_domain' => false]; @endphp
              <span class="powered-by-link"> | Powered by <a href="{{ $_ebPowered['brand_url'] }}" target="_blank" rel="noopener noreferrer" style="color: inherit; text-decoration: underline; font-weight: 600;">{{ $_ebPowered['brand_name'] }}</a>@if(!$_ebPowered['is_custom_domain']) | <a href="javascript:void(0)" class="launchshop-disclaimer-trigger" style="color: inherit; text-decoration: underline; font-weight: 600; font-size: 13.5px;"><i class="fal fa-shield-alt mr-1"></i> Disclaimer</a>@endif</span> </p>
        <p style="font-size:12px;color:rgba(0,0,0,0.4);">
          <i class="fal fa-shield-alt" style="margin-right:6px;"></i>{{ $keywords['Secure Payments'] ?? __('Secure Payments') }}
        </p>
      </div>
    </div>
  </div>
</footer>
<!-- Footer v10 (Clothing) End -->

@includeIf('user-front.clothing.partials.mobile-menu')
