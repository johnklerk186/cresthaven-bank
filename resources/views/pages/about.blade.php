@extends('layouts.site')

@section('title', __('About Us').' · '.config('app.name'))

@section('content')
<section class="page-hero" style="background-image: url('{{ asset('images/about.jpg') }}');">
    <div class="site-container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">{{ __('Home') }}</a><span>/</span><span>{{ __('About Us') }}</span>
        </nav>
        <h1>{{ __('A Fund Built on Trust') }}</h1>
        <p style="color: rgba(255,255,255,0.8); max-width: 620px; margin-top: 10px;">
            {{ __('Member owned banking with transparent rates, real human support, and a ledger you can verify.') }}
        </p>
    </div>
</section>

<section class="section-sm section-alt">
    <div class="site-container">
        <div class="stats-row">
            @foreach([
                ['25+', __('Years of Service')],
                ['2M+', __('Members Worldwide')],
                ['150+', __('Branch Offices')],
                ['24/7', __('Member Support')],
            ] as [$num, $label])
                <div class="stat reveal-zoom">
                    <div class="stat-num" style="font-size: 2rem;">{{ $num }}</div>
                    <div class="stat-label">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="site-container">
        <div class="lgrid grid-2" style="align-items: center; gap: 60px;">
            <div class="reveal-left">
                <span class="eyebrow">{{ __('Our Story') }}</span>
                <h2>{{ __('From a private fund to a member institution') }}</h2>
                <span class="accent-bar"></span>
                <p style="margin-bottom: 16px;">
                    {{ __('What began as a small member-owned fund has grown into one of the most trusted member owned financial institutions. From our first branch office to today\'s digital platform, one thing has never changed: every decision we make starts with the question, does this serve our members?') }}
                </p>
                <p style="margin-bottom: 16px;">
                    {{ __('Our founders believed that ordinary people deserved the same financial tools as the wealthy: honest rates, clear fees, real human support, and a ledger they could verify themselves. That belief still guides every product we launch and every policy we write.') }}
                </p>
                <p>
                    {{ __('Today, Cresthaven Bank serves millions of members across 150 branch offices and a full suite of digital banking tools, but we remain, at heart, a community institution where your money works for you.') }}
                </p>
            </div>
            <div class="reveal-right" style="position: relative;">
                <img src="{{ asset('images/why-us.jpg') }}" alt="{{ __('Cresthaven Bank team at work') }}" style="width: 100%; height: 480px; object-fit: cover;" width="1000" height="1200" loading="lazy">
                <div style="position: absolute; bottom: -20px; right: -20px; background: var(--primary); color: #fff; padding: 18px 22px;">
                    <i class="fas fa-users" style="font-size: 1.4rem;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="site-container">
        <div class="section-head">
            <span class="eyebrow">{{ __('What We Stand For') }}</span>
            <h2>{{ __('Our values, in practice') }}</h2>
            <span class="accent-bar"></span>
        </div>
        <div class="lgrid grid-2">
            @foreach([
                ['Integrity First', __('Every rate, fee, and transaction is disclosed in plain language. If we cannot explain it simply, we do not offer it.')],
                ['Members Before Profit', __('As a member owned fund, our surplus returns to members, through better rates, lower fees, and stronger protection.')],
                ['Security Is Not Negotiable', __('Bank grade encryption, fraud monitoring, and independent audits protect every account, every day.')],
                ['Innovation With Care', __('We adopt new technology aggressively, but never at the expense of the trust our members place in us.')],
            ] as [$title, $desc])
                <div class="card service-card">
                    <h3>{{ $title }}</h3>
                    <p>{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="site-container">
        <div class="section-head">
            <span class="eyebrow">{{ __('Leadership') }}</span>
            <h2>{{ __('Leadership you can trust') }}</h2>
            <span class="accent-bar"></span>
            <p class="lead">{{ __('Decades of combined experience in banking, risk management, and community finance.') }}</p>
        </div>
        <div class="lgrid grid-3">
            @foreach([
                ['Alexander Kane', 'Chief Executive Officer', __('25 years in retail and institutional banking. Led the fund\'s digital transformation and international expansion.'), 'images/team/alexander.jpg'],
                ['Sarah Whitfield', 'Chief Financial Officer', __('Former central bank economist. Architect of the fund\'s reserve and liquidity framework.'), 'images/team/sarah.jpg'],
                ['Marcus Reid', 'Head of Member Services', __('Built the 24/7 support operation serving millions of members across three continents.'), 'images/team/marcus.jpg'],
            ] as [$name, $role, $bio, $image])
                <div class="card" style="text-align: center;">
                    <img src="{{ asset($image) }}" alt="{{ $name }}" style="height: 96px; width: 96px; border-radius: 9999px; object-fit: cover; margin: 0 auto 16px; border: 3px solid var(--primary-bright);" width="96" height="96" loading="lazy">
                    <h3>{{ $name }}</h3>
                    <div style="font-size: 0.7rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--primary); margin: 4px 0 12px;">{{ $role }}</div>
                    <p>{{ $bio }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

@section('cta-strip')
<div class="cta-strip">
    <div class="site-container cta-strip-inner">
        <div>
            <h2>{{ __('Join Cresthaven Bank') }}</h2>
            <p>{{ __('Open your account in minutes and become part of a community that puts members first.') }}</p>
        </div>
        <a href="{{ route('register') }}" class="btn btn-light">{{ __('Open an Account') }}</a>
    </div>
</div>
@endsection
