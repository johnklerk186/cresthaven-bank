<?php

namespace App\Support;

use App\Models\User;

class Currency
{
    /**
     * All supported currencies keyed by ISO code.
     *
     * @return array<string, array{label: string, symbol: string, rate: float}>
     */
    public static function supported(): array
    {
        return config('fund.currencies', []);
    }

    /**
     * @return array<int, string>
     */
    public static function codes(): array
    {
        return array_keys(static::supported());
    }

    public static function isSupported(?string $code): bool
    {
        return $code !== null && array_key_exists($code, static::supported());
    }

    /**
     * The currency used for the current request (user preference > session > default).
     */
    public static function current(): string
    {
        $code = auth()->user()?->currency
            ?? session('currency')
            ?? config('fund.default_currency', 'USD');

        return static::isSupported($code) ? $code : config('fund.default_currency', 'USD');
    }

    /**
     * The currency a specific user prefers (falls back to session/default).
     */
    public static function forUser(?User $user = null): string
    {
        $code = $user?->currency ?? static::current();

        return static::isSupported($code) ? $code : config('fund.default_currency', 'USD');
    }

    /**
     * Units of the target currency per 1 USD.
     */
    public static function rate(?string $code = null): float
    {
        $code = static::isSupported($code) ? $code : static::current();

        return (float) (static::supported()[$code]['rate'] ?? 1.0);
    }

    /**
     * Convert a USD-base amount into the target currency.
     */
    public static function convert(float|int|string $usdAmount, ?string $code = null): float
    {
        return (float) $usdAmount * static::rate($code);
    }

    public static function symbol(?string $code = null): string
    {
        $code = static::isSupported($code) ? $code : static::current();

        return static::supported()[$code]['symbol'] ?? '$';
    }

    /**
     * Format a USD-base amount in the display currency.
     */
    public static function format(float|int|string|null $usdAmount, ?string $code = null): string
    {
        $code = static::isSupported($code) ? $code : static::current();
        $converted = static::convert((float) ($usdAmount ?? 0), $code);

        [$thousands, $decimal] = static::separators();
        $formatted = number_format($converted, 2, $decimal, $thousands);

        return static::symbol($code).' '.$formatted;
    }

    /**
     * Thousands/decimal separators matching the active locale.
     *
     * @return array{0: string, 1: string}
     */
    protected static function separators(): array
    {
        return app()->getLocale() === 'pt_BR' ? ['.', ','] : [',', '.'];
    }
}
