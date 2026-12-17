<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <title>Admin Sign In · Cresthaven Bank</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    {!! \Illuminate\Support\Facades\Vite::fonts() !!}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-night-950 px-4 font-sans text-ivory antialiased">
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_at_center,rgba(38,64,105,0.14),transparent_60%)]"></div>

    <div class="relative w-full max-w-md">
        <div class="mb-8 text-center">
            <svg class="mx-auto mb-4 h-12 w-12 text-gold-600" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                <path d="M9 33V24a15 15 0 0 1 30 0v9" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" fill="none"/>
                <path d="M20 5.5h8l-1.6 5.6h-4.8L20 5.5Z" fill="currentColor"/>
                <path d="M5 38.5h38" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                <path d="M10 43.5h28" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" opacity="0.5"/>
            </svg>
            <h1 class="text-xl font-bold tracking-wide">CRESTHAVEN BANK</h1>
            <p class="mt-1 text-xs tracking-[0.3em] text-mist-500 uppercase">Administrator Console</p>
        </div>

        <div class="rounded-2xl border border-line/70 bg-night-850/80 p-8 backdrop-blur">
            @if($errors->any())
                <div class="mb-5 rounded-lg border border-red-400/30 bg-red-400/10 px-4 py-3 text-sm text-red-300">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-mist-300">Admin email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory placeholder-mist-500/50 outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-mist-300">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required
                               class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 pr-11 text-ivory placeholder-mist-500/50 outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                        <button type="button" data-pw-toggle="#password" aria-label="Show password"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-mist-500 transition hover:text-ivory">
                            <i class="fas fa-eye pw-icon-show"></i>
                            <i class="fas fa-eye-slash pw-icon-hide hidden"></i>
                        </button>
                    </div>
                </div>
                <label class="flex items-center gap-2 text-sm text-mist-500">
                    <input type="checkbox" name="remember" class="rounded border-line bg-night-900 text-gold-600 focus:ring-gold-400/30">
                    Remember me
                </label>
                <button type="submit" class="w-full rounded-lg bg-gold-400 py-3 font-semibold text-gold-ink transition hover:bg-gold-500">Enter Console</button>
            </form>

            <p class="mt-6 text-center text-sm text-mist-500">
                <a href="{{ route('home') }}" class="text-mist-500 hover:text-gold-600">&larr; Back to site</a>
            </p>
        </div>
    </div>
</body>
</html>
