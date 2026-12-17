<?php

use App\Models\Setting;
use App\Support\Currency;

if (! function_exists('money')) {
    /**
     * Format a USD-base amount in the visitor's selected currency.
     */
    function money(float|int|string|null $amount, ?string $currency = null): string
    {
        return Currency::format($amount, $currency);
    }
}

if (! function_exists('setting')) {
    /**
     * Read a runtime-editable site setting with a fallback default.
     */
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::get($key, $default);
    }
}
