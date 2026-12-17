@extends('layouts.site')

@section('title', __('Cresthaven Bank').' · '.__('Modern Digital Banking'))

@section('content')
{{-- ============ HERO ============ --}}
<section class="hero" data-slideshow>
    <div class="hero-slides">
        @foreach([
            ['images/hero/hero-1.jpg', __('City skyline at dusk')],
            ['images/hero/hero-2.jpg', __('Modern glass towers')],
            ['images/hero/hero-3.jpg', __('Aerial view of the city')],
        ] as $i => [$src, $alt])
            <div class="hero-slide {{ $i === 0 ? 'is-active' : '' }}" data-slide>
                <img src="{{ asset($src) }}" alt="{{ $alt }}" @if($i === 0) fetchpriority="high" @else loading="lazy" @endif>
            </div>
        @endforeach
    </div>

    <div class="site-container">
        <div class="hero-inner">
        <div class="hero-content">
            <span class="eyebrow">{{ config('app.name') }}</span>
            <h1>{{ __('Banking that feels') }}<br><span class="accent">{{ __('effortless.') }}</span></h1>
            <p class="hero-sub">{{ __('A modern digital bank — accounts, payments, and insights designed to be clear, fast, and genuinely simple.') }}</p>
            <div class="hero-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn"><i class="fas fa-gauge-high"></i> {{ __('Open My Dashboard') }}</a>
                @else
                    <a href="{{ route('register') }}" class="btn"><i class="fas fa-user-plus"></i> {{ __('Open an Account') }}</a>
                @endauth
                <a href="#accounts" class="btn btn-ghost">{{ __('Explore Accounts') }}</a>
            </div>
        </div>

        <div class="hero-visual" aria-hidden="true">
            <div class="hero-chip hero-chip-1"><span class="hero-chip-dot"></span> {{ __('Deposit request approved') }}</div>
            <div class="hero-card hero-card-main">
                <div class="hero-card-label">{{ __('Total balance') }}</div>
                <div class="hero-card-amount">{{ money(24580.50) }}</div>
                <span class="hero-card-delta"><i class="fas fa-arrow-trend-up" style="font-size:0.7rem;"></i> +2.4% {{ __('this month') }}</span>
                <svg class="hero-spark" viewBox="0 0 320 84" preserveAspectRatio="none" fill="none">
                    <defs>
                        <linearGradient id="heroSparkFill" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#e8c96e" stop-opacity="0.35"/>
                            <stop offset="100%" stop-color="#e8c96e" stop-opacity="0"/>
                        </linearGradient>
                        <linearGradient id="heroSparkLine" x1="0" y1="0" x2="1" y2="0">
                            <stop offset="0%" stop-color="#7db4ff"/>
                            <stop offset="100%" stop-color="#e8c96e"/>
                        </linearGradient>
                    </defs>
                    <path d="M0 62 C30 58 45 66 70 52 C95 38 110 46 135 36 C160 26 180 34 205 24 C230 14 250 22 275 12 C295 5 310 10 320 6 L320 84 L0 84 Z" fill="url(#heroSparkFill)"/>
                    <path d="M0 62 C30 58 45 66 70 52 C95 38 110 46 135 36 C160 26 180 34 205 24 C230 14 250 22 275 12 C295 5 310 10 320 6" stroke="url(#heroSparkLine)" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
                <div>
                    <div class="hero-tx-row">
                        <div>
                            <div class="hero-tx-name">{{ __('Salary Credit') }}</div>
                            <div class="hero-tx-sub">{{ __('Today · 09:42') }}</div>
                        </div>
                        <div class="hero-tx-amt" style="color:#6ee7b7;">+{{ money(4200) }}</div>
                    </div>
                    <div class="hero-tx-row">
                        <div>
                            <div class="hero-tx-name">{{ __('Fund Dividend') }}</div>
                            <div class="hero-tx-sub">{{ __('Yesterday') }}</div>
                        </div>
                        <div class="hero-tx-amt" style="color:#6ee7b7;">+{{ money(312.75) }}</div>
                    </div>
                    <div class="hero-tx-row">
                        <div>
                            <div class="hero-tx-name">{{ __('Card Purchase') }}</div>
                            <div class="hero-tx-sub">{{ __('Yesterday') }}</div>
                        </div>
                        <div class="hero-tx-amt" style="color:#fca5a5;">−{{ money(64.99) }}</div>
                    </div>
                </div>
            </div>
            <div class="hero-chip hero-chip-2"><i class="fas fa-bolt"></i> {{ __('PIX transfer · instant') }}</div>
        </div>
        </div>
    </div>

    <div class="hero-dots" role="group" aria-label="{{ __('Slideshow controls') }}">
        @foreach([1, 2, 3] as $i)
            <button type="button" class="hero-dot {{ $i === 1 ? 'is-active' : '' }}" data-dot aria-label="{{ __('Slide') }} {{ $i }}"></button>
        @endforeach
    </div>
</section>

{{-- ============ WELCOME ============ --}}
<section class="section" id="about">
    <div class="site-container">
        <div class="lgrid grid-2" style="align-items: center; gap: 60px;">
            <div class="reveal-left" style="position: relative;">
                <img src="{{ asset('images/why-us.jpg') }}" alt="{{ __('Our professional banking team') }}" style="width: 100%; height: 460px; object-fit: cover; border-radius: var(--radius); box-shadow: 0 24px 60px rgba(10,27,61,0.18);" width="1200" height="900" loading="lazy">
                <div style="position: absolute; bottom: -24px; right: -24px; background: linear-gradient(135deg, #2563eb, #8f6d1f); color: #fff; padding: 22px 28px; border-radius: 18px; max-width: 240px; box-shadow: 0 18px 44px rgba(10,27,61,0.3);">
                    <div style="font-weight: 800; font-size: 2rem; line-height: 1;">25+</div>
                    <div style="font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.1em; margin-top: 6px;">{{ __('Years of experience') }}</div>
                </div>
            </div>
            <div class="reveal-right">
                <span class="eyebrow">{{ __('About Us') }}</span>
                <h2>{{ __('Depositors here are owners.') }}</h2>
                <span class="accent-bar"></span>
                <p style="margin-bottom: 14px;">{{ __('Since 1999 we have run on a simple idea: depositors are owners. Profits return to members as better rates and lower fees, and every decision is made with the people who bank here.') }}</p>
                <p style="margin-bottom: 24px;">{{ __('From everyday accounts to business banking and long term savings, our team supports your financial journey at every step, in person and online.') }}</p>
                <a href="{{ route('about') }}" class="btn">{{ __('Read More') }} <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- ============ STATS ============ --}}
<section class="section-sm" style="padding-top: 0;">
    <div class="site-container">
        <div class="stats-row">
            <div class="stat reveal-zoom">
                <div class="stat-num" data-target="25" data-suffix="+">0</div>
                <div class="stat-label">{{ __('Years in banking') }}</div>
            </div>
            <div class="stat reveal-zoom">
                <div class="stat-num" data-target="2" data-suffix="M+">0</div>
                <div class="stat-label">{{ __('Members worldwide') }}</div>
            </div>
            <div class="stat reveal-zoom">
                <div class="stat-num" data-target="150" data-suffix="+">0</div>
                <div class="stat-label">{{ __('Branch offices') }}</div>
            </div>
            <div class="stat reveal-zoom">
                <div class="stat-num" data-target="24/7">0</div>
                <div class="stat-label">{{ __('Member support') }}</div>
            </div>
        </div>
        </div>
</section>

{{-- ============ SERVICES ============ --}}
<section class="section section-alt" id="services">
    <div class="site-container">
        <div class="section-head">
            <span class="eyebrow">{{ __('What We Offer') }}</span>
            <h2>{{ __('Accounts, loans, and wealth under one roof') }}</h2>
            <span class="accent-bar"></span>
            <p class="lead">{{ __('Personal banking, business accounts, mortgages, and investment products with one relationship manager who knows your name.') }}</p>
        </div>

        <div class="lgrid grid-3">
            @php $services = [
                ['icon' => 'fa-building-columns', 't' => __('Personal Banking'), 'd' => __('Current and savings accounts, cards, and payments built around how you spend.'), 'img' => 'images/about.jpg'],
                ['icon' => 'fa-briefcase', 't' => __('Business Banking'), 'd' => __('Corporate accounts, payroll, and merchant tools that keep a company moving.'), 'img' => 'images/hero/hero-1.jpg'],
                ['icon' => 'fa-house', 't' => __('Home Loans'), 'd' => __('Mortgages with rates and terms spelled out before you sign anything.'), 'img' => 'images/hero/hero-2.jpg'],
                ['icon' => 'fa-chart-line', 't' => __('Investments & Wealth'), 'd' => __('Fixed deposits, funds, and portfolio management for money that should grow.'), 'img' => 'images/news/rates.jpg'],
                ['icon' => 'fa-shield-halved', 't' => __('Insurance & Protection'), 'd' => __('Life, health, and property cover integrated with your banking relationship.'), 'img' => 'images/news/emergency-fund.jpg'],
                ['icon' => 'fa-mobile-screen-button', 't' => __('Digital Banking'), 'd' => __('Mobile app, instant transfers, and real time alerts. Bank from anywhere, any time.'), 'img' => 'images/news/transfers.jpg'],
            ]; @endphp
            @foreach($services as $s)
            <a href="{{ route('register') }}" class="image-card service-card" style="background-image: url('{{ asset($s['img']) }}');">
                <div class="icon-wrap"><i class="fas {{ $s['icon'] }}"></i></div>
                <h3>{{ $s['t'] }}</h3>
                <p>{{ $s['d'] }}</p>
                <span class="read-more">{{ __('Learn More') }} <i class="fas fa-arrow-right"></i></span>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ WHY US ============ --}}
<section class="section">
    <div class="site-container">
        <div class="lgrid grid-2" style="align-items: center; gap: 60px;">
            <div class="reveal-left">
                <span class="eyebrow">{{ __('Our Promise') }}</span>
                <h2>{{ __('Banking that puts members first.') }}</h2>
                <span class="accent-bar"></span>
                <p style="margin-bottom: 22px;">{{ __('We keep banking simple and honest. No hidden fees, no fine print surprises, and a real person on the other end of every call.') }}</p>
                <ul class="check-list">
                    <li><strong>{{ __('Bank grade security.') }}</strong> {{ __('Advanced encryption, two factor sign in, and fraud monitoring around the clock.') }}</li>
                    <li><strong>{{ __('People, not phone trees.') }}</strong> {{ __('A real human answers every call, day or night.') }}</li>
                    <li><strong>{{ __('Fully regulated.') }}</strong> {{ __('Licensed and audited quarterly by independent reviewers.') }}</li>
                    <li><strong>{{ __('Rates that stay honest.') }}</strong> {{ __('Industry leading returns with transparent fees and no surprises at year end.') }}</li>
                </ul>
                <a href="{{ route('about') }}" class="btn" style="margin-top: 26px;">{{ __('About the Fund') }} <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="reveal-right" style="position: relative;">
                <img src="{{ asset('images/about.jpg') }}" alt="{{ __('Inside our headquarters') }}" style="width: 100%; height: 520px; object-fit: cover; border-radius: var(--radius); box-shadow: 0 24px 60px rgba(10,27,61,0.18);" width="1000" height="1200" loading="lazy">
                <div style="position: absolute; top: -20px; left: -20px; width: 110px; height: 110px; border: 3px solid var(--primary-bright); border-radius: 16px; z-index: -1;"></div>
            </div>
        </div>
    </div>
</section>

{{-- ============ MEMBER BENEFITS (dark image) ============ --}}
<section class="section section-image" style="background-image: url('{{ asset('images/hero/hero-3.jpg') }}');">
    <div class="site-container">
        <div class="section-head">
            <span class="eyebrow">{{ __('Member Benefits') }}</span>
            <h2>{{ __('Banking that fits your life.') }}</h2>
            <span class="accent-bar"></span>
            <p class="lead">{{ __('Security, support, and returns designed around the way you actually bank.') }}</p>
        </div>

        <div class="lgrid grid-3">
            <div class="card service-card reveal-zoom">
                <div class="icon-wrap"><i class="fas fa-shield-halved"></i></div>
                <h3>{{ __('Security first') }}</h3>
                <p>{{ __('Bank grade encryption, two factor authentication, and round the clock fraud monitoring on every account.') }}</p>
                <a href="{{ route('about') }}" class="card-link">{{ __('Learn More') }} <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="card service-card reveal-zoom">
                <div class="icon-wrap"><i class="fas fa-headset"></i></div>
                <h3>{{ __('Real human support') }}</h3>
                <p>{{ __('Trained specialists answer day or night, with no phone trees and no scripted runaround.') }}</p>
                <a href="{{ route('contact') }}" class="card-link">{{ __('Contact Us') }} <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="card service-card reveal-zoom">
                <div class="icon-wrap"><i class="fas fa-percent"></i></div>
                <h3>{{ __('Rewards that grow') }}</h3>
                <p>{{ __('Competitive interest rates and member dividends paid out on your deposits, quarter after quarter.') }}</p>
                <a href="{{ route('register') }}" class="card-link">{{ __('Open an Account') }} <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- ============ ACCOUNTS ============ --}}
<section class="section" id="accounts">
    <div class="site-container">
        <div class="section-head">
            <span class="eyebrow">{{ __('Accounts') }}</span>
            <h2>{{ __('Accounts for every goal.') }}</h2>
            <span class="accent-bar"></span>
            <p class="lead">{{ __('Transparent fees, competitive rates, and online signup in under five minutes.') }}</p>
        </div>

        <div class="lgrid grid-3">
            @php $accounts = [
                ['type' => __('Savings'), 'name' => __('Smart Saver'), 'desc' => __('For building an emergency fund and long term savings.'), 'rate' => '3.50%', 'rateLabel' => __('annual interest'), 'popular' => false, 'features' => [__('No minimum balance'), __('Free debit card'), __('Online & mobile banking'), __('Up to 6 free withdrawals monthly')]],
                ['type' => __('Current'), 'name' => __('Premier Current'), 'desc' => __('For daily spending, business operations, and frequent payments.'), 'rate' => __('Zero'), 'rateLabel' => __('monthly fees'), 'popular' => true, 'features' => [__('Unlimited free transactions'), __('Premium metal debit card'), __('Overdraft protection'), __('Cheque book facility'), __('Dedicated relationship manager')]],
                ['type' => __('Fixed deposit'), 'name' => __('Growth Deposit'), 'desc' => __('Lock in higher returns with guaranteed fixed rate plans.'), 'rate' => '5.75%', 'rateLabel' => __('annual interest'), 'popular' => false, 'features' => [__('Terms from 30 days to 5 years'), __('Guaranteed fixed returns'), __('Auto renewal option'), __('Monthly interest payouts'), __('Deposits insured')]],
            ]; @endphp
            @foreach($accounts as $a)
            <div class="card" style="display: flex; flex-direction: column; {{ $a['popular'] ? 'border: 2px solid var(--primary); box-shadow: 0 18px 44px rgba(29,78,216,0.16);' : '' }}">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 8px;">
                    <span style="font-size: 0.68rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--primary);">{{ $a['type'] }}</span>
                    @if($a['popular'])
                        <span class="live-badge" style="font-size: 0.58rem; padding: 4px 10px;">{{ __('Most chosen') }}</span>
                    @endif
                </div>
                <h3>{{ $a['name'] }}</h3>
                <p>{{ $a['desc'] }}</p>
                <div style="display: flex; align-items: baseline; gap: 8px; margin: 14px 0 4px;">
                    <span style="font-weight: 800; font-size: 2.2rem; color: var(--primary); line-height: 1; letter-spacing: -0.03em;">{{ $a['rate'] }}</span>
                    <span style="font-size: 0.8rem; color: var(--text-light);">{{ $a['rateLabel'] }}</span>
                </div>
                <ul class="check-list" style="margin-top: 14px;">
                    @foreach($a['features'] as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('register') }}" class="btn" style="margin-top: auto; align-self: stretch; margin-top: 24px;">{{ __('Open') }} {{ $a['name'] }}</a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ LOANS ============ --}}
<section class="section section-dark" id="loans">
    <div class="site-container">
        <div class="section-head">
            <span class="eyebrow">{{ __('Lending') }}</span>
            <h2>{{ __('Loans with clear terms.') }}</h2>
            <span class="accent-bar"></span>
            <p class="lead">{{ __('Competitive rates, fast approvals, and repayment plans built around your income. Every fee is disclosed before you sign.') }}</p>
        </div>

        <div class="lgrid grid-4">
            @php $loans = [
                ['name' => __('Home Loan'), 'rate' => '6.25%', 'desc' => __('Mortgages with flexible repayment over up to 30 years.'), 'amount' => '$5M', 'amountLabel' => __('Max loan'), 'term' => '360', 'termLabel' => __('Months max'), 'approval' => '5', 'approvalLabel' => __('Days to approval')],
                ['name' => __('Car Loan'), 'rate' => '7.50%', 'desc' => __('Fast approval and plans that fit your monthly budget.'), 'amount' => '$120K', 'amountLabel' => __('Max loan'), 'term' => '84', 'termLabel' => __('Months max'), 'approval' => '24', 'approvalLabel' => __('Hours to approval')],
                ['name' => __('Personal Loan'), 'rate' => '8.99%', 'desc' => __('Medical, education, or travel costs. No collateral required.'), 'amount' => '$50K', 'amountLabel' => __('Max loan'), 'term' => '60', 'termLabel' => __('Months max'), 'approval' => '2', 'approvalLabel' => __('Hours to approval')],
                ['name' => __('Business Loan'), 'rate' => '9.50%', 'desc' => __('Working capital and equipment finance for growing companies.'), 'amount' => '$2M', 'amountLabel' => __('Max loan'), 'term' => '120', 'termLabel' => __('Months max'), 'approval' => '3', 'approvalLabel' => __('Days to approval')],
            ]; @endphp
            @foreach($loans as $l)
            <div class="card">
                <div style="display: flex; align-items: baseline; justify-content: space-between; gap: 10px; margin-bottom: 10px;">
                    <h3>{{ $l['name'] }}</h3>
                    <span style="font-weight: 800; color: var(--accent-bright); font-size: 0.95rem;">{{ $l['rate'] }} <span style="font-weight: 500; color: rgba(255,255,255,0.5); font-size: 0.72rem;">p.a.</span></span>
                </div>
                <p>{{ $l['desc'] }}</p>
                <dl style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; border-top: 1px solid rgba(255,255,255,0.12); padding-top: 14px; text-align: center; margin: 14px 0 0;">
                    <div><dd style="font-weight: 800; font-size: 1rem; color: #fff; margin: 0;">{{ $l['amount'] }}</dd><dt style="font-size: 0.6rem; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.55); margin: 2px 0 0;">{{ $l['amountLabel'] }}</dt></div>
                    <div><dd style="font-weight: 800; font-size: 1rem; color: #fff; margin: 0;">{{ $l['term'] }}</dd><dt style="font-size: 0.6rem; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.55); margin: 2px 0 0;">{{ $l['termLabel'] }}</dt></div>
                    <div><dd style="font-weight: 800; font-size: 1rem; color: #fff; margin: 0;">{{ $l['approval'] }}</dd><dt style="font-size: 0.6rem; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.55); margin: 2px 0 0;">{{ $l['approvalLabel'] }}</dt></div>
                </dl>
                <a href="{{ route('register') }}" class="card-link">{{ __('Apply now') }} <i class="fas fa-arrow-right"></i></a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ DIGITAL BANKING ============ --}}
<section class="section">
    <div class="site-container">
        <div class="lgrid grid-2" style="align-items: center; gap: 60px;">
            <div class="reveal-left">
                <span class="eyebrow">{{ __('Digital Banking') }}</span>
                <h2>{{ __('Banking that fits in your pocket.') }}</h2>
                <span class="accent-bar"></span>
                <p style="margin-bottom: 22px;">{{ __('The') }} {{ config('app.name') }} {{ __('app puts your whole account in your hand. Balances, transfers, bill pay, and loan applications, designed to be read at a glance.') }}</p>
                <ul class="check-list">
                    <li>{{ __('Instant transfers that land in seconds') }}</li>
                    <li>{{ __('Face ID and fingerprint sign in') }}</li>
                    <li>{{ __('Real time spending notifications') }}</li>
                    <li>{{ __('Bill pay and airtime top up') }}</li>
                    <li>{{ __('Virtual cards for online shopping') }}</li>
                </ul>
                <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 26px;">
                    <span class="btn btn-outline" style="cursor: default;"><i class="fab fa-apple" style="font-size: 1.2rem;"></i> {{ __('Download on the App Store') }}</span>
                    <span class="btn btn-outline" style="cursor: default;"><i class="fab fa-google-play" style="font-size: 1.2rem;"></i> {{ __('Get it on Google Play') }}</span>
                </div>
            </div>
            <div class="reveal-right" style="display: flex; justify-content: center;">
                <div style="position: relative; width: 280px; border-radius: 2.75rem; border: 1px solid var(--border); background: linear-gradient(160deg, #10275a, #0a1b3d); padding: 12px; box-shadow: 0 30px 70px rgba(10, 27, 61, 0.4);">
                    <div style="position: absolute; left: 50%; top: 14px; height: 22px; width: 96px; transform: translateX(-50%); border-radius: 9999px; background: #000;"></div>
                    <div style="overflow: hidden; border-radius: 2.2rem; background: #0d2247;">
                        <div style="background: linear-gradient(135deg, #16336b, #1f478f); padding: 44px 20px 24px;">
                            <div style="font-size: 0.72rem; color: rgba(255,255,255,0.6);">{{ __('Total Balance') }}</div>
                            <div style="font-size: 1.9rem; font-weight: 800; color: #fff; margin-top: 4px; letter-spacing: -0.02em;">{{ money(24580) }}</div>
                            <div style="display: flex; gap: 8px; margin-top: 14px;">
                                <span style="border-radius: 9999px; background: rgba(52, 211, 153, 0.16); padding: 4px 10px; font-size: 0.62rem; font-weight: 600; color: #6ee7b7;">+ {{ __('Deposit') }}</span>
                                <span style="border-radius: 9999px; background: rgba(255,255,255,0.1); padding: 4px 10px; font-size: 0.62rem; font-weight: 600; color: rgba(255,255,255,0.7);">{{ __('Transfer') }}</span>
                                <span style="border-radius: 9999px; background: rgba(255,255,255,0.1); padding: 4px 10px; font-size: 0.62rem; font-weight: 600; color: rgba(255,255,255,0.7);">{{ __('Transfer') }}</span>
                            </div>
                        </div>
                        <div style="padding: 14px 16px; display: flex; flex-direction: column; gap: 8px;">
                            @foreach([
                                [__('Salary Credit'), '+'.money(4200), '#6ee7b7'],
                                [__('Utility Bill'), '-'.money(186.40), '#fca5a5'],
                                [__('Fund Dividend'), '+'.money(312.75), '#6ee7b7'],
                                [__('Card Purchase'), '-'.money(64.99), '#fca5a5'],
                            ] as [$label, $amount, $color])
                                <div style="display: flex; align-items: center; justify-content: space-between; border-radius: 12px; background: rgba(255,255,255,0.05); padding: 10px 14px;">
                                    <div>
                                        <div style="font-size: 0.78rem; font-weight: 600; color: #fff;">{{ $label }}</div>
                                        <div style="font-size: 0.65rem; color: rgba(255,255,255,0.5);">{{ __('Today') }}</div>
                                    </div>
                                    <div style="font-size: 0.75rem; font-weight: 700; color: {{ $color }};">{{ $amount }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ TESTIMONIALS ============ --}}
<section class="section section-alt">
    <div class="site-container">
        <div class="section-head">
            <span class="eyebrow">{{ __('Testimonials') }}</span>
            <h2>{{ __('What members say.') }}</h2>
            <span class="accent-bar"></span>
            <p class="lead">{{ __('Real stories from members who bank with us.') }}</p>
        </div>

        <div class="lgrid grid-3">
            @foreach([
                ['The home loan process was remarkably smooth. Their team guided me at every step, and I had the keys to my dream home within three weeks of applying.', 'James Okafor', 'Software Engineer, New York', 'images/avatars/james.jpg'],
                ['I opened a fixed deposit for retirement savings and the rate beat every competitor I checked. The app makes it easy to watch it grow.', 'Linda Mensah', 'Entrepreneur, London', 'images/avatars/linda.jpg'],
                ['Running my business got easier the day I switched accounts. Payroll tools, zero transaction fees, and a manager who actually knows my name.', 'Michael Torres', 'Restaurant Owner, Miami', 'images/avatars/michael.jpg'],
            ] as [$quote, $name, $role, $avatar])
                <div class="card">
                    <p style="font-size: 1rem; color: var(--text); line-height: 1.6;">&ldquo;{{ __($quote) }}&rdquo;</p>
                    <div style="display: flex; align-items: center; gap: 12px; margin-top: 20px; border-top: 1px solid var(--border); padding-top: 16px;">
                        <img src="{{ asset($avatar) }}" alt="{{ $name }}" style="height: 44px; width: 44px; border-radius: 9999px; object-fit: cover;" width="44" height="44" loading="lazy">
                        <div>
                            <div style="font-size: 0.85rem; font-weight: 700; color: var(--text);">{{ $name }}</div>
                            <div style="font-size: 0.72rem; color: var(--text-light);">{{ $role }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FAQ ============ --}}
<section class="section">
    <div class="site-container-narrow">
        <div class="section-head">
            <span class="eyebrow">{{ __('FAQ') }}</span>
            <h2>{{ __('Questions, answered.') }}</h2>
            <span class="accent-bar"></span>
            <p class="lead">{{ __('The essentials about banking with Cresthaven.') }}</p>
        </div>

        <div>
            @foreach([
                [__('How do I open an account?'), __('Click "Open an Account" and complete the short registration. Once your profile is verified by our team, your dashboard and account features become available right away.')],
                [__('How do deposits work?'), __('Submit a deposit request from your dashboard with the amount and payment method. Our team reviews every request before it posts to your balance, and you will see each status update in your transaction history.')],
                [__('Is my money safe with Cresthaven Bank?'), __('We use bank-grade encryption, two-factor sign-in, and continuous fraud monitoring. Full details are in our Privacy Policy and Terms of Service.')],
                [__('Which currencies and languages are supported?'), __('You can choose your preferred display currency and interface language from the globe menu in the header — English, Português, and Español are available at launch.')],
                [__('How do I contact support?'), __('Use the Contact page or the details in the footer. Our member support team responds to every message personally.')],
            ] as [$q, $a])
                <div class="accordion-item">
                    <button type="button" class="accordion-q">{{ $q }}</button>
                    <div class="accordion-a"><div>{{ $a }}</div></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ NEWS ============ --}}
<section class="section section-alt" id="news" style="padding-top: 60px;">
    <div class="site-container">
        <div class="section-head">
            <span class="eyebrow">{{ __('News & Insights') }}</span>
            <h2>{{ __('News and insights.') }}</h2>
            <span class="accent-bar"></span>
            <p class="lead">{{ __('The latest from the Fund, rates, products, and member stories.') }}</p>
        </div>

        <div class="lgrid grid-3">
            @foreach([
                ['fed-rate-decision-savings', __('Interest Rates'), 'May 2, 2026', __('Fed Rate Decision: What It Means for Your Savings Account'), __('The Federal Reserve held rates steady this quarter. Here\'s how that decision directly impacts the interest you earn on deposits.'), 'images/news/rates.jpg'],
                ['instant-cross-border-transfers', __('Digital Banking'), 'Apr 28, 2026', __('Introducing Instant Cross Border Transfers with Zero Fees'), __('Launching a new international transfer feature allowing customers to send money globally in seconds with no hidden charges.'), 'images/news/transfers.jpg'],
                ['emergency-fund-six-months', __('Financial Planning'), 'Apr 15, 2026', __('5 Steps to Build a Six Month Emergency Fund in 2026'), __('Financial advisors share actionable strategies for creating a robust safety net, no matter where you are in your savings journey.'), 'images/news/emergency-fund.jpg'],
            ] as [$slug, $category, $date, $title, $excerpt, $image])
                <a href="{{ route('news.show', $slug) }}" class="media-card">
                    <img src="{{ asset($image) }}" alt="{{ $title }}" loading="lazy" width="1200" height="750">
                    <div class="media-body">
                        <div class="media-meta"><span class="cat">{{ $category }}</span><time>{{ $date }}</time></div>
                        <h3>{{ $title }}</h3>
                        <p>{{ $excerpt }}</p>
                        <span class="card-link">{{ __('Read Article') }} <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
            @endforeach
        </div>

        <div style="text-align: center; margin-top: 40px;">
            <a href="{{ route('news.index') }}" class="btn btn-outline">{{ __('All Articles') }}</a>
        </div>
    </div>
</section>
@endsection

@section('cta-strip')
<div class="cta-strip">
    <div class="site-container cta-strip-inner">
        <div>
            <h2>{{ __('Ready when you are.') }}</h2>
            <p>{{ __('Open an account in minutes and experience banking that is clear, fast, and genuinely simple.') }}</p>
        </div>
        <div style="display: flex; gap: 14px; flex-wrap: wrap;">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-light">{{ __('Open My Dashboard') }}</a>
            @else
                <a href="{{ route('register') }}" class="btn btn-light">{{ __('Open an Account') }}</a>
                <a href="{{ route('login') }}" class="btn btn-ghost">{{ __('Member Sign In') }}</a>
            @endauth
        </div>
    </div>
</div>
@endsection
