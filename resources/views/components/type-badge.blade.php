@props(['type' => 'deposit'])

@php
    $deposit = $type === 'deposit';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold whitespace-nowrap '.($deposit ? 'bg-emerald-400/10 text-emerald-700' : 'bg-red-400/10 text-red-700')]) }}>
    <i class="fas {{ $deposit ? 'fa-arrow-down' : 'fa-arrow-up' }} text-[10px]"></i>
    {{ __($deposit ? 'Deposit' : 'Withdrawal') }}
</span>
