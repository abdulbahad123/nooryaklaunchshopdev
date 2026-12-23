@extends('user.layout')

@section('content')
  @if (!empty($features) && is_array($features) && in_array('Subdomain', $features))
    <div class="page-header">
      <h4 class="page-title">{{ __('Subdomain & Path URL') }}</h4>
      <ul class="breadcrumbs">
        <li class="nav-home">
          <a href="{{ route('user-dashboard') }}">
            <i class="flaticon-home"></i>
          </a>
        </li>
        <li class="separator">
          <i class="flaticon-right-arrow"></i>
        </li>
        <li class="nav-item">
          <a href="#">{{ __('Site Settings') }}</a>
        </li>
        <li class="separator">
          <i class="flaticon-right-arrow"></i>
        </li>
        <li class="nav-item">
          <a href="#">{{ __('Domains & URLs') }}</a>
        </li>
        <li class="separator">
          <i class="flaticon-right-arrow"></i>
        </li>
        <li class="nav-item">
          <a href="#">{{ __('Subdomain & Path URL') }}</a>
        </li>
      </ul>
    </div>
  @else
    <div class="page-header">
      <h4 class="page-title">{{ __('Path Based URL') }}</h4>
      <ul class="breadcrumbs">
        <li class="nav-home">
          <a href="{{ route('user-dashboard') }}">
            <i class="flaticon-home"></i>
          </a>
        </li>
        <li class="separator">
          <i class="flaticon-right-arrow"></i>
        </li>
        <li class="nav-item">
          <a href="#">{{ __('Path Based URL') }}</a>
        </li>
      </ul>
    </div>
  @endif

  @php
    $reqHost = strtolower(preg_replace('/:\d+$/', '', (string) request()->getHost()));
    $reqHost = preg_replace('/^www\./i', '', $reqHost);
    if (in_array($reqHost, ['launchshop.in', 'launchshop.top', 'localhost', '127.0.0.1'], true) || str_ends_with($reqHost, '.launchshop.in')) {
        $baseHost = in_array($reqHost, ['localhost', '127.0.0.1'], true) ? env('WEBSITE_HOST', 'launchshop.in') : 'launchshop.in';
    } else {
        $baseHost = !empty($reqHost) ? $reqHost : env('WEBSITE_HOST', 'launchshop.in');
    }
    $subdomain = strtolower(Auth::user()->username) . '.' . $baseHost;
    $pathUrl = $baseHost . '/' . Auth::user()->username;
  @endphp

  <div class="row">
    @if (cPackageHasSubdomain(Auth::user()))
      <div class="col-md-6">

        <div class="card">
          <div class="card-header">
            <div class="row">
              <div class="col-lg-4">
                <div class="card-title d-inline-block">{{ __('Subdomain') }}</div>
              </div>
            </div>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-lg-12">
                <div class="table-responsive">
                  <table class="table table-striped">
                    <thead>
                      <tr>
                        <th scope="col">{{ __('Subdomain') }}</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>
                          <a href="//{{ $subdomain }}" target="_blank">{{ $subdomain }}</a>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endif

    <div class="{{ cPackageHasSubdomain(Auth::user()) ? 'col-md-6' : 'col-md-12' }}">
      <div class="card">
        <div class="card-header card-title">
          {{ __('Path Based URL') }}
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table-striped table">
              <thead>
                <tr>
                  <th>{{ __('URL') }}</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <a href="//{{ $pathUrl }}" target="_blank">{{ $pathUrl }}</a>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
