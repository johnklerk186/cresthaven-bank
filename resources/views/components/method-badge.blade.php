@props(['method' => 'bank_transfer'])

@php
    $pix = $method === 'pix';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold whitespace-nowrap '.($pix ? 'bg-sky-400/10 text-sky-700' : 'bg-night-700 text-mist-300')]) }}>
    {{ __($pix ? 'PIX' : 'Bank Transfer') }}
</span>
