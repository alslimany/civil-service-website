<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $availableLocales = config('government.locales', ['ar', 'en']);

        $locale = $request->route('locale')
            ?? $request->query('lang')
            ?? $request->session()->get('locale')
            ?? config('government.default_locale', 'ar');

        if (! in_array($locale, $availableLocales, true)) {
            $locale = config('government.default_locale', 'ar');
        }

        app()->setLocale($locale);
        $request->session()->put('locale', $locale);

        return $next($request);
    }
}
