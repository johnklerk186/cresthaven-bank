<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class DetectPreferences
{
    /**
     * Countries (ISO 3166-1 alpha-2) mapped to a supported locale.
     *
     * @var array<string, string>
     */
    private const LOCALES = [
        'BR' => 'pt_BR',
        'PT' => 'pt_BR',
        'AR' => 'es', 'BO' => 'es', 'CL' => 'es', 'CO' => 'es', 'CR' => 'es',
        'CU' => 'es', 'DO' => 'es', 'EC' => 'es', 'ES' => 'es', 'GT' => 'es',
        'HN' => 'es', 'MX' => 'es', 'NI' => 'es', 'PA' => 'es', 'PE' => 'es',
        'PR' => 'es', 'PY' => 'es', 'SV' => 'es', 'UY' => 'es', 'VE' => 'es',
    ];

    /**
     * Eurozone members whose local currency we support.
     *
     * @var array<int, string>
     */
    private const EUROZONE = [
        'AT', 'BE', 'CY', 'DE', 'EE', 'ES', 'FI', 'FR', 'GR', 'HR', 'IE',
        'IT', 'LT', 'LU', 'LV', 'MT', 'NL', 'PT', 'SI', 'SK',
    ];

    /**
     * Handle an incoming request.
     *
     * Detects the visitor's country once per session and stores matching
     * locale/currency preferences. Manual choices via the preference
     * switcher always win and are never overwritten.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $session = $request->session();

        $alreadyDecided = $session->get('geo_checked')
            || ($session->has('locale') && $session->has('currency'));

        if ($alreadyDecided || ! config('services.geo.enabled', true)) {
            return $next($request);
        }

        $session->put('geo_checked', true);

        $country = $this->countryCode($request);

        if ($country !== null) {
            if (isset(self::LOCALES[$country])) {
                $session->put('locale', self::LOCALES[$country]);
            }

            $currency = $this->currencyFor($country);

            if ($currency !== null) {
                $session->put('currency', $currency);
            }
        }

        return $next($request);
    }

    /**
     * Resolve the visitor's ISO country code from CDN headers or IP lookup.
     */
    private function countryCode(Request $request): ?string
    {
        $header = $request->header('CF-IPCountry');

        if (is_string($header) && $this->isCountryCode($header) && ! in_array($header, ['XX', 'T1'], true)) {
            return $header;
        }

        try {
            $response = Http::timeout(3)->get(config('services.geo.endpoint', 'https://ipwho.is/'));

            if ($response->successful() && $response->json('success') === true) {
                $code = $response->json('country_code');

                return is_string($code) && $this->isCountryCode($code) ? $code : null;
            }
        } catch (\Throwable) {
            // Geo lookup is best-effort; the site falls back to defaults.
        }

        return null;
    }

    /**
     * Map a country to a supported display currency, when one applies.
     */
    private function currencyFor(string $country): ?string
    {
        return match (true) {
            $country === 'BR' => 'BRL',
            $country === 'MX' => 'MXN',
            in_array($country, self::EUROZONE, true) => 'EUR',
            default => null,
        };
    }

    private function isCountryCode(string $code): bool
    {
        return (bool) preg_match('/^[A-Z]{2}$/', $code);
    }
}
