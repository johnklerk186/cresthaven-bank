<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin · '.config('app.name'))</title>
    {!! \Illuminate\Support\Facades\Vite::fonts() !!}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-clip bg-night-950 font-sans text-ivory antialiased">
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_at_top_left,rgba(216,185,106,0.07),transparent_50%)]"></div>

    @php
        $nav = [
            ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
            ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'label' => 'Members', 'icon' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2m22 0v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75M13 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z'],
            ['route' => 'admin.transactions.index', 'pattern' => 'admin.transactions.*', 'label' => 'Transactions', 'icon' => 'M8 7h12m0 0-4-4m4 4-4 4m0 6H4m0 0 4 4m-4-4 4-4'],
            ['route' => 'admin.templates.index', 'pattern' => 'admin.templates.*', 'label' => 'Email Templates', 'icon' => 'M4 4h16v16H4zM8 8h8M8 12h8M8 16h5'],
            ['route' => 'admin.emails.compose', 'pattern' => 'admin.emails.compose', 'label' => 'Compose Email', 'icon' => 'M22 2 11 13M22 2l-7 20-4-9-9-4 20-7Z'],
            ['route' => 'admin.emails.logs', 'pattern' => 'admin.emails.logs', 'label' => 'Sent Emails', 'icon' => 'M3 8l9 6 9-6M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z'],
            ['route' => 'admin.settings.edit', 'pattern' => 'admin.settings.*', 'label' => 'Settings', 'icon' => 'M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6'],
        ];
    @endphp

    <div class="relative z-10 flex min-h-screen">
        {{-- Sidebar (desktop) --}}
        <aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col border-r border-line/70 bg-night-900/90 backdrop-blur lg:flex">
            <div class="flex h-16 items-center gap-3 border-b border-line/70 px-5">
                <svg class="h-8 w-8 text-gold-600" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                    <path d="M9 33V24a15 15 0 0 1 30 0v9" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" fill="none"/>
                    <path d="M20 5.5h8l-1.6 5.6h-4.8L20 5.5Z" fill="currentColor"/>
                    <path d="M5 38.5h38" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                    <path d="M10 43.5h28" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" opacity="0.5"/>
                </svg>
                <div class="leading-tight">
                    <div class="flex items-center gap-2">
                        <div class="text-xs font-bold tracking-[0.18em] text-gold-600">CB</div>
                        
                    </div>
                    <div class="text-[10px] tracking-[0.22em] text-mist-500">ADMIN CONSOLE</div>
                </div>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4 text-sm">
                @foreach($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs($item['pattern']) ? 'bg-night-700 text-gold-600' : 'text-mist-300 hover:bg-night-800 hover:text-ivory' }}">
                        <svg class="h-4.5 w-4.5 shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $item['icon'] }}"/></svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-line/70 p-4">
                <div class="mb-3 truncate text-sm text-mist-300">{{ auth('admin')->user()->name }}</div>
                <div class="flex gap-2">
                    <a href="{{ route('home') }}" class="flex-1 rounded-lg border border-line px-3 py-1.5 text-center text-xs text-mist-300 transition hover:text-ivory">View site</a>
                    <form method="POST" action="{{ route('admin.logout') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full rounded-lg border border-line px-3 py-1.5 text-xs text-mist-300 transition hover:border-red-400/50 hover:text-red-300">Sign out</button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Mobile drawer + overlay --}}
        <div id="admin-drawer-overlay" class="fixed inset-0 z-40 hidden bg-black/50 lg:hidden"></div>
        <aside id="admin-drawer" aria-hidden="true"
               class="invisible fixed inset-y-0 right-0 z-50 flex w-72 translate-x-full flex-col border-l border-line/70 bg-night-900 transition-transform duration-300 ease-in-out lg:hidden">
            <div class="flex h-14 items-center justify-between border-b border-line/70 px-4">
                <div class="flex items-center gap-3">
                    <svg class="h-7 w-7 text-gold-600" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <path d="M9 33V24a15 15 0 0 1 30 0v9" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" fill="none"/>
                    <path d="M20 5.5h8l-1.6 5.6h-4.8L20 5.5Z" fill="currentColor"/>
                    <path d="M5 38.5h38" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                    <path d="M10 43.5h28" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" opacity="0.5"/>
                    </svg>
                    <span class="flex items-center gap-2 text-xs font-bold tracking-[0.2em] text-gold-600">CB ADMIN </span>
                </div>
                <button type="button" id="admin-drawer-close" aria-label="{{ __('Close menu') }}"
                        class="rounded-lg p-2 text-mist-300 transition hover:bg-night-800 hover:text-ivory">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4 text-sm">
                @foreach($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs($item['pattern']) ? 'bg-night-700 text-gold-600' : 'text-mist-300 hover:bg-night-800 hover:text-ivory' }}">
                        <svg class="h-4.5 w-4.5 shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $item['icon'] }}"/></svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-line/70 p-4">
                <div class="mb-3 truncate text-sm text-mist-300">{{ auth('admin')->user()->name }}</div>
                <div class="flex gap-2">
                    <a href="{{ route('home') }}" class="flex-1 rounded-lg border border-line px-3 py-1.5 text-center text-xs text-mist-300 transition hover:text-ivory">View site</a>
                    <form method="POST" action="{{ route('admin.logout') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full rounded-lg border border-line px-3 py-1.5 text-xs text-mist-300 transition hover:border-red-400/50 hover:text-red-300">Sign out</button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Mobile top bar --}}
        <div class="fixed inset-x-0 top-0 z-30 flex h-14 items-center justify-between border-b border-line/70 bg-night-900/95 px-4 backdrop-blur lg:hidden">
            <span class="flex items-center gap-2 text-xs font-bold tracking-[0.2em] text-gold-600">CB ADMIN </span>
            <button type="button" id="admin-menu-toggle" aria-label="{{ __('Menu') }}" aria-expanded="false" aria-controls="admin-drawer"
                    class="-mr-2 rounded-lg p-2 text-mist-300 transition hover:bg-night-800 hover:text-ivory">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>

        {{-- Main --}}
        <div class="flex min-h-screen min-w-0 flex-1 flex-col pt-14 lg:pl-64 lg:pt-0">
            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:pt-8">
                @if(session('status'))
                    <div class="mb-6 rounded-xl border border-emerald-400/30 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-300">{{ session('status') }}</div>
                @endif
                @if($errors->any())
                    <div class="mb-6 rounded-xl border border-red-400/30 bg-red-400/10 px-4 py-3 text-sm text-red-300">
                        <ul class="list-inside list-disc space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
