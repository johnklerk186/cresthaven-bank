<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Fund Configuration
    |--------------------------------------------------------------------------
    |
    | Supported locales, display currencies and payment methods for the
    | Cresthaven Bank platform.
    |
    */

    'locales' => [
        'en' => 'English',
        'pt_BR' => 'Português (Brasil)',
        'es' => 'Español (México)',
    ],

    'default_locale' => 'en',

    /*
    | All balances are stored in USD. The rate is how many units of the
    | currency equal 1 USD (used for display conversion only).
    */
    'currencies' => [
        'USD' => ['label' => 'US Dollar', 'symbol' => '$', 'rate' => 1.0],
        'BRL' => ['label' => 'Brazilian Real', 'symbol' => 'R$', 'rate' => 5.0],
        'EUR' => ['label' => 'Euro', 'symbol' => '€', 'rate' => 0.92],
        'MXN' => ['label' => 'Mexican Peso', 'symbol' => 'MX$', 'rate' => 17.0],
    ],

    'default_currency' => 'USD',

    'pix' => [
        'key' => 'payments@cresthaven.bank',
        'key_type' => 'E-mail',
        'holder_name' => 'Cresthaven Bank',
        'bank' => 'Cresthaven Payments Ltd',
        'branch' => '0001',
        'account' => '12345-6',
    ],

];
