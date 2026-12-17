@extends('layouts.site')

@section('title', __('Contact Us').' · '.config('app.name'))

@section('content')
<section class="page-hero" style="background-image: url('{{ asset('images/hero/hero-1.jpg') }}');">
    <div class="site-container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">{{ __('Home') }}</a><span>/</span><span>{{ __('Contact Us') }}</span>
        </nav>
        <h1>{{ __('We Are Here to Help') }}</h1>
        <p style="color: rgba(255,255,255,0.8); max-width: 620px; margin-top: 10px;">
            {{ __('Questions about your account, our products, or anything else. Our member support team answers every message personally.') }}
        </p>
    </div>
</section>

<section class="section">
    <div class="site-container">
        @if(session('status'))
            <div class="alert alert-success" style="max-width: 880px; margin: 0 auto 24px;"><i class="fas fa-circle-check"></i> {{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error" style="max-width: 880px; margin: 0 auto 24px;">
                @foreach($errors->all() as $error)
                    <div><i class="fas fa-circle-exclamation"></i> {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="lgrid grid-2" style="align-items: start;">
            <div>
                @foreach([
                    ['Visit Us', setting('support_address') ?: setting('support_hours'), setting('support_address') ? setting('support_hours') : null],
                    ['Call Us', setting('support_phone'), __('24/7 member support line')],
                    ['Email Us', setting('support_email'), __('We reply within one business day')],
                ] as [$title, $line1, $line2])
                    @continue(blank($line1))
                    <div class="card service-card" style="margin-bottom: 16px;">
                        <h3>{{ $title }}</h3>
                        <p style="margin-bottom: 4px;">{{ $line1 }}</p>
                        @if($line2)
                            <p style="font-size: 0.8rem;">{{ $line2 }}</p>
                        @endif
                    </div>
                @endforeach
                <div class="card" style="background: var(--bg-dark); border-color: var(--bg-dark);">
                    <h3 style="color: #fff;">{{ __('Existing member?') }}</h3>
                    <p style="color: rgba(255,255,255,0.65); font-size: 0.85rem;">{{ __('For account specific help, sign in and use the secure member messaging channel for the fastest resolution.') }}</p>
                    <a href="{{ route('login') }}" class="card-link" style="color: var(--secondary);">{{ __('Sign in to dashboard') }} <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="card">
                <h2 style="margin-bottom: 20px;">{{ __('Send Us a Message') }}</h2>
                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    <div class="lgrid grid-2" style="gap: 18px;">
                        <div>
                            <label for="name" class="field-label">{{ __('Full name') }}</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required class="input-field">
                        </div>
                        <div>
                            <label for="email" class="field-label">{{ __('Email address') }}</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="input-field">
                        </div>
                    </div>
                    <div style="margin-top: 18px;">
                        <label for="subject" class="field-label">{{ __('Subject') }}</label>
                        <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required placeholder="{{ __('How can we help?') }}" class="input-field">
                    </div>
                    <div style="margin-top: 18px;">
                        <label for="message" class="field-label">{{ __('Message') }}</label>
                        <textarea id="message" name="message" rows="6" required placeholder="{{ __('Tell us how we can help...') }}" class="input-field">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn" style="margin-top: 24px;"><i class="fas fa-paper-plane"></i> {{ __('Send Message') }}</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
