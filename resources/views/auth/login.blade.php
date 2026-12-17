@extends('layouts.site')

@section('title', __('Sign In').' · '.config('app.name'))

@section('content')
<section style="min-height: calc(100svh - 160px); display: flex;">
    {{-- Brand panel --}}
    <div class="hidden lg:flex lg:w-[46%] flex-col justify-between p-12 relative overflow-hidden" style="background: linear-gradient(160deg, #0a1b3d 0%, #10275a 55%, #16336b 100%); color: #fff;">
        <div style="position:absolute;inset:0;background:radial-gradient(ellipse 70% 80% at 80% 15%, rgba(217, 180, 91,0.18), transparent 60%);"></div>
        <div style="position:relative;">
            <a href="{{ route('home') }}" class="logo" style="color:#fff;">
                <svg class="logo-mark" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                    <path d="M9 33V24a15 15 0 0 1 30 0v9" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                    <path d="M20 5.5h8l-1.6 5.6h-4.8L20 5.5Z" fill="var(--accent-bright)"/>
                    <path d="M5 38.5h38" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                    <path d="M10 43.5h28" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" opacity="0.5"/>
                </svg>
                <span class="logo-text">
                    <span class="logo-name" style="color:#fff;">Cresthaven</span>
                    <span class="logo-tag" style="color:var(--accent-bright);">Bank</span>
                </span>
            </a>
        </div>
        <div style="position:relative;">
            <span class="eyebrow" style="color: var(--accent-bright);">{{ __('Member Access') }}</span>
            <h1 style="color:#fff; font-size: 2.4rem; font-weight: 800; letter-spacing: -0.03em; line-height: 1.12; margin: 14px 0 16px;">{{ __('Welcome back to modern banking.') }}</h1>
            <p style="color: rgba(255,255,255,0.75); font-size: 0.98rem; max-width: 420px;">{{ __('Sign in to view your balance, track transactions, and manage your account.') }}</p>
            <ul style="list-style:none; padding:0; margin-top: 28px; display:flex; flex-direction:column; gap:14px;">
                @foreach([
                    __('Real-time balance and transaction history'),
                    __('Deposit requests reviewed by our team'),
                    __('Multi-language and multi-currency support'),
                ] as $point)
                    <li style="display:flex; gap:12px; align-items:flex-start; color: rgba(255,255,255,0.85); font-size:0.92rem;">
                        <span style="flex-shrink:0; width:22px; height:22px; border-radius:7px; background: linear-gradient(135deg,#2563eb,#8f6d1f); display:flex; align-items:center; justify-content:center; color:#fff; font-size:0.65rem;"><i class="fas fa-check"></i></span>
                        {{ $point }}
                    </li>
                @endforeach
            </ul>
        </div>
        <div style="position:relative; font-size: 0.78rem; color: rgba(255,255,255,0.45);">
            &copy; {{ date('Y') }} Cresthaven Bank · {{ __('Banking with confidence.') }}
        </div>
    </div>

    {{-- Form panel --}}
    <div class="flex-1 flex items-center justify-center px-5 py-12" style="background: var(--bg);">
        <div style="width: 100%; max-width: 440px;">
            <div class="lg:hidden" style="text-align:center; margin-bottom: 28px;">
                <a href="{{ route('home') }}" class="logo" style="justify-content:center;">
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
            </div>

            <div class="card" style="padding: 40px 36px; border-radius: 24px; box-shadow: 0 24px 60px rgba(10,27,61,0.1);">
                <div style="margin-bottom: 28px;">
                    <h2 style="font-size: 1.6rem; font-weight: 800; letter-spacing: -0.02em;">{{ __('Sign in to your account') }}</h2>
                    <p style="margin-top: 6px; font-size: 0.9rem;">{{ __('Access your Cresthaven Bank dashboard') }}</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-error">
                        @foreach($errors->all() as $error)
                            <div><i class="fas fa-circle-exclamation"></i> {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div style="margin-bottom: 18px;">
                        <label for="email" class="field-label">{{ __('Email address') }}</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="input-field" placeholder="you@example.com">
                    </div>
                    <div style="margin-bottom: 10px;">
                        <label for="password" class="field-label">{{ __('Password') }}</label>
                        <div style="position: relative;">
                            <input id="password" name="password" type="password" required class="input-field" style="padding-right: 48px;" placeholder="••••••••">
                            <button type="button" data-pw-toggle="#password" aria-label="{{ __('Show password') }}" style="position:absolute; right:8px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--text-light); cursor:pointer; padding:8px; font-size:0.95rem;">
                                <i class="fas fa-eye pw-icon-show"></i>
                                <i class="fas fa-eye-slash pw-icon-hide hidden"></i>
                            </button>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 22px;">
                        <label style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; color: var(--text-muted); cursor: pointer;">
                            <input type="checkbox" name="remember" style="accent-color: var(--primary); width: 15px; height: 15px;">
                            {{ __('Remember me') }}
                        </label>
                    </div>
                    <button type="submit" class="btn" style="width: 100%;"><i class="fas fa-right-to-bracket"></i> {{ __('Sign In') }}</button>
                </form>

                <p style="text-align: center; font-size: 0.85rem; color: var(--text-muted); margin-top: 24px;">
                    {{ __('Not a member yet?') }}
                    <a href="{{ route('register') }}" style="font-weight: 600;">{{ __('Open an account') }}</a>
                </p>
                <p style="text-align: center; font-size: 0.75rem; color: var(--text-light); margin-top: 12px;">
                    {{ __('Fund administrator?') }} <a href="{{ route('admin.login') }}" style="text-decoration: underline;">{{ __('Admin console') }}</a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
