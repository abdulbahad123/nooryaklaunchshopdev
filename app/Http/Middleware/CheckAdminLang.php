<?php

namespace App\Http\Middleware;

use App\Models\Language;
use Closure;
use Illuminate\Http\Request;

class CheckAdminLang
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (session()->has('admin_lang') && session()->get('admin_lang') !== 'admin_ar') {
            app()->setLocale(session()->get('admin_lang'));
        } else {
            $default = Language::where('is_default', 1)->where('code', '!=', 'ar')->where('rtl', '!=', 1)->first()
                ?? Language::where('code', 'en')->first()
                ?? Language::where('code', '!=', 'ar')->first();
            if (!empty($default)) {
                session()->put('admin_lang', 'admin_' . $default->code);
                app()->setLocale('admin_' . $default->code);
            } else {
                app()->setLocale('admin_en');
            }
        }
        return $next($request);
    }
}
