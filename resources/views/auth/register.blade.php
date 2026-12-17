@extends('layouts.site')

@section('title', __('Become a Member').' · '.config('app.name'))

@section('content')
@php
    $currentLocale = old('locale', session('locale', config('fund.default_locale', 'en')));
    $currentCurrency = old('currency', session('currency', config('fund.default_currency', 'USD')));
    $countries = ['United States', 'Brazil', 'Mexico', 'Spain', 'Portugal', 'United Kingdom', 'Canada', 'Germany', 'France', 'Argentina', 'Colombia', 'Chile', 'Other'];
@endphp
<section style="min-height: calc(100svh - 160px); display: flex;">
    {{-- Brand panel --}}
    <div class="hidden lg:flex lg:w-[42%] flex-col justify-between p-12 relative overflow-hidden" style="background: linear-gradient(160deg, #0a1b3d 0%, #10275a 55%, #16336b 100%); color: #fff;">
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
            <span class="eyebrow" style="color: var(--accent-bright);">{{ __('Membership') }}</span>
            <h1 style="color:#fff; font-size: 2.2rem; font-weight: 800; letter-spacing: -0.03em; line-height: 1.12; margin: 14px 0 16px;">{{ __('Open your account in minutes.') }}</h1>
            <p style="color: rgba(255,255,255,0.75); font-size: 0.98rem; max-width: 400px;">{{ __('Pick an account type, set your preferences, and start banking right away.') }}</p>
            <ul style="list-style:none; padding:0; margin-top: 28px; display:flex; flex-direction:column; gap:14px;">
                @foreach([
                    __('Three account types to choose from'),
                    __('Multi-language and multi-currency support'),
                    __('Bank-grade security on every account'),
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
    <div class="flex-1 flex items-start justify-center px-5 py-12" style="background: var(--bg);">
        <div style="width: 100%; max-width: 720px;">
            <div class="lg:hidden" style="text-align:center; margin-bottom: 24px;">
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
                    <h2 style="font-size: 1.6rem; font-weight: 800; letter-spacing: -0.02em;">{{ __('Create your account') }}</h2>
                    <p style="margin-top: 6px; font-size: 0.9rem;">{{ __('Join Cresthaven Bank — it takes about a minute') }}</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-error">
                        @foreach($errors->all() as $error)
                            <div><i class="fas fa-circle-exclamation"></i> {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <div class="lgrid grid-2" style="gap: 18px;">
                        <div>
                            <label for="name" class="field-label">{{ __('Full name') }}</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="input-field" placeholder="Jane Doe">
                        </div>
                        <div>
                            <label for="email" class="field-label">{{ __('Email address') }}</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="input-field" placeholder="you@example.com">
                        </div>
                    </div>

                    <div class="lgrid grid-2" style="gap: 18px; margin-top: 18px;">
                        <div>
                            <label for="phone" class="field-label">{{ __('Phone') }} <span style="color: var(--text-light); font-weight: 400;">({{ __('optional') }})</span></label>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" class="input-field" placeholder="+1 555 000 0000">
                        </div>
                        <div>
                            <label for="date_of_birth" class="field-label">{{ __('Date of birth') }}</label>
                            <input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth') }}" max="{{ now()->subYears(18)->toDateString() }}" required class="input-field">
                            @error('date_of_birth')<p style="margin-top: 6px; font-size: 0.75rem; color: #b91c1c;">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div style="margin-top: 18px;">
                        <label for="country" class="field-label">{{ __('Country of residence') }}</label>
                        <select id="country" name="country" required class="input-field">
                            <option value="" disabled {{ old('country') ? '' : 'selected' }}>{{ __('Select your country') }}</option>
                            @foreach($countries as $country)
                                <option value="{{ $country }}" {{ old('country') === $country ? 'selected' : '' }}>{{ __($country) }}</option>
                            @endforeach
                        </select>
                        @error('country')<p style="margin-top: 6px; font-size: 0.75rem; color: #b91c1c;">{{ $message }}</p>@enderror
                    </div>

                    <div style="margin-top: 24px;">
                        <span class="field-label">{{ __('Account type') }}</span>
                        <div class="lgrid grid-3" style="gap: 14px;">
                            @foreach($accountTypes as $value => $type)
                                <label class="choice-card">
                                    <input type="radio" name="account_type" value="{{ $value }}" {{ old('account_type') === $value ? 'checked' : '' }} required>
                                    <div class="choice-box">
                                        <span class="choice-tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
                                        <div style="font-size: 0.85rem; font-weight: 700; color: var(--text); padding-right: 26px;">{{ $type['label'] }}</div>
                                        <div style="font-size: 0.72rem; font-weight: 700; color: var(--primary); margin-top: 4px;">{{ $type['product'] }} · {{ $type['rate'] }}</div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 8px; line-height: 1.5;">{{ $type['description'] }}</div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('account_type')<p style="margin-top: 6px; font-size: 0.75rem; color: #b91c1c;">{{ $message }}</p>@enderror
                    </div>

                    <div class="lgrid grid-2" style="gap: 18px; margin-top: 18px;">
                        <div>
                            <label for="locale" class="field-label">{{ __('Preferred language') }}</label>
                            <select id="locale" name="locale" class="input-field">
                                @foreach($locales as $code => $label)
                                    <option value="{{ $code }}" {{ $currentLocale === $code ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="currency" class="field-label">{{ __('Preferred currency') }}</label>
                            <select id="currency" name="currency" class="input-field">
                                @foreach($currencies as $code => $currency)
                                    <option value="{{ $code }}" {{ $currentCurrency === $code ? 'selected' : '' }}>{{ $currency['label'] }} ({{ $code }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="lgrid grid-2" style="gap: 18px; margin-top: 18px;">
                        <div>
                            <label for="password" class="field-label">{{ __('Password') }}</label>
                            <div style="position: relative;">
                                <input id="password" name="password" type="password" required class="input-field" style="padding-right: 48px;" placeholder="••••••••">
                                <button type="button" data-pw-toggle="#password" aria-label="{{ __('Show password') }}" style="position:absolute; right:8px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--text-light); cursor:pointer; padding:8px; font-size:0.95rem;">
                                    <i class="fas fa-eye pw-icon-show"></i>
                                    <i class="fas fa-eye-slash pw-icon-hide hidden"></i>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label for="password_confirmation" class="field-label">{{ __('Confirm password') }}</label>
                            <div style="position: relative;">
                                <input id="password_confirmation" name="password_confirmation" type="password" required class="input-field" style="padding-right: 48px;" placeholder="••••••••">
                                <button type="button" data-pw-toggle="#password_confirmation" aria-label="{{ __('Show password') }}" style="position:absolute; right:8px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--text-light); cursor:pointer; padding:8px; font-size:0.95rem;">
                                    <i class="fas fa-eye pw-icon-show"></i>
                                    <i class="fas fa-eye-slash pw-icon-hide hidden"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn" style="width: 100%; margin-top: 28px;"><i class="fas fa-user-plus"></i> {{ __('Open Account') }}</button>
                </form>

                <p style="text-align: center; font-size: 0.85rem; color: var(--text-muted); margin-top: 24px;">
                    {{ __('Already a member?') }}
                    <a href="{{ route('login') }}" style="font-weight: 600;">{{ __('Sign in') }}</a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
