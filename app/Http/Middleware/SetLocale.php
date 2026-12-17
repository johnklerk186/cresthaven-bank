<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->user()?->locale
            ?? $request->session()->get('locale')
            ?? config('fund.default_locale', 'en');

        if (! array_key_exists($locale, config('fund.locales', ['en' => 'English']))) {
            $locale = config('fund.default_locale', 'en');
        }

        App::setLocale($locale);

        return $next($request);
    }
}
