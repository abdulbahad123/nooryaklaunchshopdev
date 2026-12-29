<!-- Footer Area -->
<footer class="footer-area aaaaaa">
  <div class="footer-top pt-120 ">
    <div class="container">
      <div class="row">
        <div class="col-lg-3 col-md-12">
          <div class="footer-widget" data-aos="fade-up" data-aos-delay="100">
            @php
              $ftrReqHost = strtolower(request()->getHost());
              $isLaunchShopFtrHost = in_array($ftrReqHost, ['launchshop.in', 'www.launchshop.in', 'localhost', '127.0.0.1'])
                  || str_ends_with($ftrReqHost, '.launchshop.in')
                  || str_starts_with($ftrReqHost, 'launchshop.');
              $legacyLsLogos = ['be75f2df4b53f461fbaaa90384cf9c7b7f339673.png', 'e2930b94145ac45e59bdeb2794673813aec3f781.png', 'c2df32a0b7cdb73d49d8fcc4cbc3350223a04dfb.png'];
              $ftrLogoFile = !empty($bs->footer_logo) ? $bs->footer_logo : (!empty($bs->logo) ? $bs->logo : null);
              if (!$isLaunchShopFtrHost || in_array($ftrLogoFile, $legacyLsLogos, true)) { $ftrLogoFile = 'ecom_footer_logo.png'; }
              $ftrLogoImg = !empty($ftrLogoFile) && file_exists(public_path('assets/front/img/' . $ftrLogoFile))
                          ? asset('assets/front/img/' . $ftrLogoFile)
                          : asset('assets/front/img/ecom_footer_logo.png');
            @endphp
            <div style="margin-bottom: 8px;">
              <a href="{{ \Illuminate\Support\Facades\Route::has('front.index') ? route('front.index') : url('/') }}">
                <img class="lazyload" src="{{ $ftrLogoImg }}"
                  data-src="{{ $ftrLogoImg }}" alt="{{ $bs->website_title ?? 'Logo' }}" style="max-height: 75px; width: auto;">
              </a>
            </div>
            <p>{{ $bs->footer_text ?? '' }}</p>
            @php
              try {
                $footerSocials = \App\Models\Social::orderBy('serial_number', 'ASC')->get();
              } catch (\Throwable $e) {
                $footerSocials = collect();
              }
            @endphp
            @if ($footerSocials->count() > 0)
              <div class="social-link mb-2">
                @foreach ($footerSocials as $soc)
                  <a href="{{ $soc->url }}" target="_blank" title=""><i class="{{ $soc->icon }}"></i></a>
                @endforeach
              </div>
            @else
              <div class="social-link mb-2">
                <a href="https://www.instagram.com/ecombuilder.in/" target="_blank" title=""><i class="fab fa-instagram"></i></a>
                <a href="https://www.facebook.com/" target="_blank" title=""><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.linkedin.com/" target="_blank" title=""><i class="fab fa-linkedin-in"></i></a>
                <a href="https://www.youtube.com/" target="_blank" title=""><i class="fab fa-youtube"></i></a>
                <a href="https://twitter.com/" target="_blank" title=""><i class="fab fa-twitter"></i></a>
              </div>
            @endif
          </div>
        </div>
        <div class="col-lg-1 col-md-1"></div>
        <div class="col-lg-2 col-md-3 col-sm-6">
          <div class="footer-widget" data-aos="fade-up" data-aos-delay="200">
            @php
              $ulinks = App\Models\Ulink::where('language_id', $currentLang->id ?? 1)->orderby('id', 'desc')->get();
            @endphp
            <h3>{{ !empty($bs->useful_links_title) ? __($bs->useful_links_title) : __('Useful Links') }}</h3>
            <ul class="footer-links">
              @foreach ($ulinks as $ulink)
                @if (stripos($ulink->name, 'privacy') === false && stripos($ulink->name, 'terms') === false)
                  <li><a href="{{ $ulink->url }}">{{ $ulink->name }}</a></li>
                @endif
              @endforeach
              <li><a href="{{ \Illuminate\Support\Facades\Route::has('front.privacy-policy') ? route('front.privacy-policy') : url('/privacy-policy') }}">{{ __('Privacy Policy') }}</a></li>
              <li><a href="{{ \Illuminate\Support\Facades\Route::has('front.terms-conditions') ? route('front.terms-conditions') : url('/terms-conditions') }}">{{ __('Terms & Conditions') }}</a></li>
              <li><a href="{{ \Illuminate\Support\Facades\Route::has('front.refund-policy') ? route('front.refund-policy') : url('/refund-policy') }}">{{ __('Cancellation & Refund Policy') }}</a></li>
              <li><a href="{{ \Illuminate\Support\Facades\Route::has('front.shipping-policy') ? route('front.shipping-policy') : url('/shipping-policy') }}">{{ __('Shipping & Delivery Policy') }}</a></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6">
          <div class="footer-widget" data-aos="fade-up" data-aos-delay="400">
            <h3> {{ !empty($bs->contact_info_title) ? __($bs->contact_info_title) : __('Contact Us') }}</h3>

            <ul class="info-list">
              <li>
                <i class="fal fa-map-marker-alt"></i>
                <span>{{ !empty($be->contact_addresses) && stripos($be->contact_addresses, 'triplicane') === false ? $be->contact_addresses : 'Shafi Tower, Floor 1, Door, Khana Bagh Street, Police Quarters Lane, Chennai, Tamil Nadu 600001' }}</span>
              </li>

              @php
                $rawNumbers = !empty($be->contact_numbers) ? explode(',', $be->contact_numbers) : ['72007 70351', '63749 13298'];
                $numbers = [];
                foreach ($rawNumbers as $n) {
                    $cleaned = trim($n);
                    if (!empty($cleaned) && !in_array($cleaned, $numbers)) {
                        $numbers[] = $cleaned;
                    }
                }
                if (!in_array('7200770351', $numbers) && !in_array('7200770351', $numbers)) {
                    array_unshift($numbers, '7200770351');
                }
                if (!in_array('6374913298', $numbers) && !in_array('6374913298', $numbers)) {
                    $numbers[] = '6374913298';
                }

                $rawMails = !empty($be->contact_mails) ? explode(',', $be->contact_mails) : ['support@ecombuilder.in'];
                $emails = [];
                foreach ($rawMails as $m) {
                    $cleanedM = trim($m);
                    $cleanedM = str_ireplace(['suppot@launchshop.in', 'support@launchshop.in', 'contact@launchshop.in', 'launchshop.in'], ['support@ecombuilder.in', 'support@ecombuilder.in', 'support@ecombuilder.in', 'ecombuilder.in'], $cleanedM);
                    if (!empty($cleanedM) && !in_array($cleanedM, $emails)) {
                        $emails[] = $cleanedM;
                    }
                }
                if (empty($emails)) {
                    $emails[] = 'support@ecombuilder.in';
                }
                $displayContactEmail = implode(', ', $emails);
              @endphp
              <li>
                <i class="fal fa-phone" style="transform: scaleX(-1); display: inline-block;"></i>
                <a href="tel:7200770351">7200770351</a>, <a href="tel:6374913298">6374913298</a>
              </li>
              <li>
                <i class="fal fa-envelope"></i>
                <a href="mailto:{{ $emails[0] }}">{{ $displayContactEmail }}</a>
              </li>

            </ul>
          </div>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6">
          <div class="footer-widget" data-aos="fade-up" data-aos-delay="500">
            <h3>{{ $bs->newsletter_title ?? 'Newsletter' }}</h3>
            <p>{{ $bs->newsletter_subtitle ?? '' }}</p>
            <form id="footerSubscriber" action="{{ \Illuminate\Support\Facades\Route::has('front.subscribe') ? route('front.subscribe') : url('/subscribe') }}" method="POST">
              @csrf
              <div class="input-group">
                <input class="form-control" placeholder="{{ __('Enter Your Email') }}" name="email"
                  autocomplete="off">
                <button class="btn btn-sm primary-btn" type="submit">{{ __('Subscribe') }}</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  @if (($bs->copyright_section ?? 1) == 1)
    <div class="copy-right-area">
      <div class="container">
        <div class="copy-right-content">
          @if (($bs->copyright_section ?? 1) == 1)
            @php
              $ftrCopyrightRaw = $bs->copyright_text ?? 'EcomBuilder © 2026 All rights reserved.';
              $ftrCopyrightClean = str_ireplace(['launchshop.in', 'launchshop'], ['EcomBuilder', 'EcomBuilder'], $ftrCopyrightRaw);
            @endphp
            <span style="color: #ffffff !important; font-size: 14px; font-weight: 500;">
              {!! html_entity_decode(replaceBaseUrl($ftrCopyrightClean)) !!}
            </span>
          @endif
        </div>
      </div>
    </div>
  @endif
</footer>
<!-- Footer Area -->
