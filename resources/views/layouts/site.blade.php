<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#ffffff">
    <title>@yield('title', config('app.name'))</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    {!! \Illuminate\Support\Facades\Vite::fonts() !!}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $currentLocale = auth()->user()?->locale ?? session('locale') ?? config('fund.default_locale', 'en');
    $currentCurrency = \App\Support\Currency::current();
    $navItems = [
        [__('Home'), route('home'), 'home'],
        [__('Services'), route('home').'#services', 'home#services'],
        [__('Accounts'), route('home').'#accounts', 'home#accounts'],
        [__('Loans'), route('home').'#loans', 'home#loans'],
        [__('About'), route('about'), 'about'],
        [__('News'), route('news.index'), 'news.*'],
    ];
@endphp
<body class="site-body">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:text-coal-900 focus:outline-2 focus:outline-gold-500">{{ __('Skip to content') }}</a>

    <div class="topbar">
        <div class="topbar-inner">
            <div class="topbar-info">
                @if(setting('support_email'))
                    <span><i class="fas fa-envelope"></i> <a href="mailto:{{ setting('support_email') }}" style="color:inherit;text-decoration:none;">{{ setting('support_email') }}</a></span>
                @endif
                @if(setting('support_phone'))
                    <span><i class="fas fa-phone"></i> {{ setting('support_phone') }}</span>
                @endif
                @if(setting('support_hours'))
                    <span><i class="fas fa-clock"></i> {{ setting('support_hours') }}</span>
                @endif
            </div>
            <div class="topbar-right">
                @auth
                    <a href="{{ route('dashboard') }}"><i class="fas fa-user"></i> {{ __('Member Dashboard') }}</a>
                @else
                    <a href="{{ route('login') }}"><i class="fas fa-right-to-bracket"></i> {{ __('Member Sign In') }}</a>
                @endauth
            </div>
        </div>
    </div>

    <nav class="navbar">
        <div class="nav-container">
            <a href="{{ route('home') }}" class="logo">
                <svg class="logo-mark" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                    <path d="M9 33V24a15 15 0 0 1 30 0v9" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                    <path d="M20 5.5h8l-1.6 5.6h-4.8L20 5.5Z" fill="var(--accent)"/>
                    <path d="M5 38.5h38" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                    <path d="M10 43.5h28" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" opacity="0.5"/>
                </svg>
                <span class="logo-text">
                    <span class="logo-name">Cresthaven</span>
                    <span class="logo-tag">Bank</span>
                </span>
            </a>

            <button type="button" class="mobile-toggle" id="mobile-toggle" aria-label="{{ __('Menu') }}" aria-expanded="false" aria-controls="navLinks">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>

            <ul class="nav-links" id="navLinks">
                @foreach($navItems as [$label, $href, $pattern])
                    <li><a href="{{ $href }}" class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}">{{ $label }}</a></li>
                @endforeach
                @auth
                    <li><a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">{{ __('Transactions') }}</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link">{{ __('Sign out') }}</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">{{ __('Sign In') }}</a></li>
                @endauth
                <li class="prefs-menu">
                    <details>
                        <summary aria-label="{{ __('Language and currency') }}"><i class="fas fa-globe"></i></summary>
                        <div class="prefs-panel">
                            <form method="POST" action="{{ route('preferences.update') }}">
                                @csrf
                                <label for="pref-locale">{{ __('Language') }}</label>
                                <select id="pref-locale" name="locale" class="input-field" onchange="this.form.submit()">
                                    @foreach(config('fund.locales') as $code => $label)
                                        <option value="{{ $code }}" {{ $currentLocale === $code ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <label for="pref-currency" style="margin-top: 10px;">{{ __('Currency') }}</label>
                                <select id="pref-currency" name="currency" class="input-field" onchange="this.form.submit()">
                                    @foreach(\App\Support\Currency::supported() as $code => $currency)
                                        <option value="{{ $code }}" {{ $currentCurrency === $code ? 'selected' : '' }}>{{ $currency['label'] }} ({{ $code }})</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    </details>
                </li>
                <li><a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="nav-cta">{{ auth()->check() ? __('Dashboard') : __('Open an Account') }}</a></li>

                <li class="nav-prefs">
                    <form method="POST" action="{{ route('preferences.update') }}">
                        @csrf
                        <select name="locale" class="input-field" onchange="this.form.submit()" aria-label="{{ __('Language') }}">
                            @foreach(config('fund.locales') as $code => $label)
                                <option value="{{ $code }}" {{ $currentLocale === $code ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <select name="currency" class="input-field" onchange="this.form.submit()" aria-label="{{ __('Currency') }}">
                            @foreach(\App\Support\Currency::supported() as $code => $currency)
                                <option value="{{ $code }}" {{ $currentCurrency === $code ? 'selected' : '' }}>{{ $code }}</option>
                            @endforeach
                        </select>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <main id="main">
        @yield('content')
    </main>

    @yield('cta-strip')

    <footer class="footer">
        <div class="site-container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h4>{{ config('app.name') }}</h4>
                    <p>{{ __('Banking with confidence.') }} {{ __('Modern accounts, payments, and insights designed to be clear, fast, and genuinely simple.') }}</p>
                </div>
                <div>
                    <h4>{{ __('Quick Links') }}</h4>
                    <ul>
                        <li><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
                        <li><a href="{{ route('about') }}">{{ __('About Us') }}</a></li>
                        <li><a href="{{ route('news.index') }}">{{ __('News & Updates') }}</a></li>
                        <li><a href="{{ route('contact') }}">{{ __('Contact Us') }}</a></li>
                        <li><a href="{{ route('privacy') }}">{{ __('Privacy Policy') }}</a></li>
                        <li><a href="{{ route('terms') }}">{{ __('Terms of Service') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h4>{{ __('Our Services') }}</h4>
                    <ul>
                        <li><a href="{{ route('home') }}#services">{{ __('Personal Banking') }}</a></li>
                        <li><a href="{{ route('home') }}#services">{{ __('Business Banking') }}</a></li>
                        <li><a href="{{ route('home') }}#accounts">{{ __('Savings & Current Accounts') }}</a></li>
                        <li><a href="{{ route('home') }}#loans">{{ __('Loans & Financing') }}</a></li>
                        <li><a href="{{ route('register') }}">{{ __('Open an Account') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h4>{{ __('Contact Info') }}</h4>
                    @if(setting('support_email'))
                        <p class="contact-line"><i class="fas fa-envelope"></i> <a href="mailto:{{ setting('support_email') }}">{{ setting('support_email') }}</a></p>
                    @endif
                    @if(setting('support_phone'))
                        <p class="contact-line"><i class="fas fa-phone"></i> {{ setting('support_phone') }}</p>
                    @endif
                    @if(setting('support_address'))
                        <p class="contact-line"><i class="fas fa-location-dot"></i> {{ setting('support_address') }}</p>
                    @endif
                    @if(setting('support_hours'))
                        <p class="contact-line"><i class="fas fa-clock"></i> {{ setting('support_hours') }}</p>
                    @endif
                </div>
            </div>
            <div class="footer-bottom">
                &copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('All rights reserved.') }}
                <span style="margin-left:14px;opacity:0.7;">{{ __('Banking with confidence.') }}</span>
                <a href="{{ route('privacy') }}" style="margin-left:14px;">{{ __('Privacy Policy') }}</a>
                <a href="{{ route('terms') }}" style="margin-left:14px;">{{ __('Terms of Service') }}</a>
            </div>
        </div>
    </footer>

    <!-- Smartsupp Live Chat script -->
    <script type="text/javascript">
        var _smartsupp = _smartsupp || {};
        _smartsupp.key = 'a17a3405cdbeb7e7cb468ca68d39a13b34693c1e';
        window.smartsupp||(function(d) {
            var s,c,o=smartsupp=function(){ o._.push(arguments)};o._=[];
            s=d.getElementsByTagName('script')[0];c=d.createElement('script');
            c.type='text/javascript';c.charset='utf-8';c.async=true;
            c.src='https://www.smartsuppchat.com/loader.js?';s.parentNode.insertBefore(c,s);
        })(document);
    </script>
    <noscript>Powered by <a href="https://www.smartsupp.com" target="_blank">Smartsupp</a></noscript>
</body>
</html>
