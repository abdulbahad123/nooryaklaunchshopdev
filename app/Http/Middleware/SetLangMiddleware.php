<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Language;
use App;

class SetLangMiddleware
{
  /**
   * Handle an incoming request.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \Closure  $next
   * @return mixed
   */
  public function handle($request, Closure $next)
  {

    if (session()->has('lang') && session()->get('lang') !== 'ar') {
      app()->setLocale(session()->get('lang'));
    } else {
      $defaultLang = Language::where('is_default', 1)->where('code', '!=', 'ar')->where('rtl', '!=', 1)->first()
        ?? Language::where('code', 'en')->first()
        ?? Language::where('code', '!=', 'ar')->first();
      if (!empty($defaultLang)) {
        session()->put('lang', $defaultLang->code);
        app()->setLocale($defaultLang->code);
      } else {
        app()->setLocale('en');
      }
    }


    return $next($request);
  }
}
