@props(['status' => 'pending'])

@php
    $map = [
        'completed' => ['label' => 'Completed', 'classes' => 'bg-emerald-400/10 text-emerald-700', 'dot' => 'bg-emerald-500', 'pulse' => false],
        'pending' => ['label' => 'Pending', 'classes' => 'bg-amber-400/15 text-amber-700', 'dot' => 'bg-amber-500', 'pulse' => true],
        'rejected' => ['label' => 'Rejected', 'classes' => 'bg-red-400/10 text-red-700', 'dot' => 'bg-red-500', 'pulse' => false],
        'active' => ['label' => 'Active', 'classes' => 'bg-emerald-400/10 text-emerald-700', 'dot' => 'bg-emerald-500', 'pulse' => false],
        'suspended' => ['label' => 'Suspended', 'classes' => 'bg-red-400/10 text-red-700', 'dot' => 'bg-red-500', 'pulse' => false],
    ];
    $item = $map[$status] ?? ['label' => ucfirst((string) $status), 'classes' => 'bg-night-700 text-mist-300', 'dot' => null, 'pulse' => false];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold whitespace-nowrap '.$item['classes']]) }}>
    @if($item['pulse'])
        <span class="h-1.5 w-1.5 animate-pulse rounded-full {{ $item['dot'] }}"></span>
    @endif
    {{ __($item['label']) }}
</span>
