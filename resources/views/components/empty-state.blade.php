@props(['icon' => 'fa-inbox', 'title', 'message' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center px-6 py-14 text-center']) }}>
    <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-night-800 text-xl text-mist-500">
        <i class="fas {{ $icon }}"></i>
    </div>
    <h3 class="text-base font-semibold text-ivory">{{ $title }}</h3>
    @if($message)
        <p class="mt-1.5 max-w-sm text-sm leading-relaxed text-mist-500">{{ $message }}</p>
    @endif
    @if(isset($slot) && trim($slot) !== '')
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
