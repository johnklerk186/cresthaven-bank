@extends('layouts.site')

@section('title', __('Dashboard').' · '.config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    @if(session('status'))
        <div class="alert alert-success"><i class="fas fa-circle-check"></i> {{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div><i class="fas fa-circle-exclamation"></i> {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm text-mist-500">{{ __('Welcome back,') }}</p>
            <h1 class="text-3xl font-extrabold tracking-tight">{{ $user->name }}</h1>
            @php
                $accountNames = ['savings' => __('Smart Saver'), 'current' => __('Premier Current'), 'fixed_deposit' => __('Growth Deposit')];
            @endphp
            @if($user->account_type && isset($accountNames[$user->account_type]))
                <p class="mt-1 text-sm text-mist-500">{{ __('Account') }}: <span class="font-semibold text-gold-600">{{ $accountNames[$user->account_type] }}</span></p>
            @endif
        </div>
        <div class="flex gap-3">
            <a href="{{ route('transactions.index') }}" class="rounded-full border border-line bg-white px-5 py-2.5 text-sm font-semibold text-mist-300 transition hover:border-gold-400/60 hover:text-ivory">{{ __('History') }}</a>
            <a href="{{ route('transactions.create') }}" class="rounded-full bg-gradient-to-r from-gold-400 to-gold-500 px-5 py-2.5 text-sm font-semibold text-gold-ink shadow-lg shadow-blue-500/20 transition hover:brightness-110">{{ __('New Deposit Request') }}</a>
        </div>
    </div>

    @if($user->isSuspended())
        <div class="alert alert-warning"><i class="fas fa-triangle-exclamation"></i> {{ __('Your account is currently suspended. Please contact the fund administrators.') }}</div>
    @endif

    {{-- Balance hero card --}}
    <div class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-br from-coal-800 via-coal-900 to-coal-950 p-8 text-white shadow-xl shadow-navy-900/20 sm:p-10">
        <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-gold-400/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-16 h-56 w-56 rounded-full bg-emerald-400/10 blur-3xl"></div>
        <div class="relative">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-semibold tracking-[0.22em] text-coal-mist uppercase">{{ __('Available Balance') }} ({{ \App\Support\Currency::current() }})</span>
                    </div>
                    <div class="mt-3 break-words text-4xl font-extrabold tracking-tight text-white sm:text-5xl">{{ money($user->balance) }}</div>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('transactions.create') }}?type=deposit" class="rounded-full bg-white/10 px-5 py-2.5 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20">+ {{ __('Deposit') }}</a>
                </div>
            </div>
            <div class="mt-6 flex flex-wrap gap-3 text-sm">
                <span class="rounded-full bg-emerald-400/15 px-4 py-1.5 font-medium text-emerald-300">{{ __('Deposits') }}: {{ money($stats['total_deposited']) }}</span>
                <span class="rounded-full bg-red-400/15 px-4 py-1.5 font-medium text-red-300">{{ __('Withdrawn') }}: {{ money($stats['total_withdrawn']) }}</span>
                @if($stats['pending_count'] > 0)
                    <span class="rounded-full bg-amber-400/15 px-4 py-1.5 font-medium text-amber-300">{{ __(':count pending request(s)', ['count' => $stats['pending_count']]) }}</span>
                @endif
            </div>
            <div class="mt-6 overflow-hidden rounded-2xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur">
                <div class="mb-2 flex items-center justify-between text-xs">
                    <span class="font-semibold tracking-wider text-coal-mist uppercase">{{ __('Net flow · last 30 days') }}</span>
                    <span class="font-bold text-emerald-300">+{{ money($stats['total_deposited'] - $stats['total_withdrawn']) }}</span>
                </div>
                <svg viewBox="0 0 320 72" preserveAspectRatio="none" class="h-16 w-full" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="dashSparkFill" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#34d399" stop-opacity="0.3"/>
                            <stop offset="100%" stop-color="#34d399" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M0 52 C25 48 40 55 62 44 C85 33 100 42 125 34 C150 26 168 36 192 26 C216 16 238 26 262 16 C285 7 305 14 320 8 L320 72 L0 72 Z" fill="url(#dashSparkFill)"/>
                    <path d="M0 52 C25 48 40 55 62 44 C85 33 100 42 125 34 C150 26 168 36 192 26 C216 16 238 26 262 16 C285 7 305 14 320 8" stroke="#34d399" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <p class="mt-5 text-xs text-coal-mist">{{ __('Your balance updates as deposit requests are reviewed by our team.') }}</p>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="mb-8 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-line/70 bg-night-850/80 p-5">
            <div class="text-xs font-semibold tracking-wider text-mist-500 uppercase">{{ __('Total Deposited') }}</div>
            <div class="mt-2 break-words text-2xl font-extrabold text-emerald-400">{{ money($stats['total_deposited']) }}</div>
            <div class="mt-1 text-xs text-mist-500">{{ __('Completed deposits') }}</div>
        </div>
        <div class="rounded-2xl border border-line/70 bg-night-850/80 p-5">
            <div class="text-xs font-semibold tracking-wider text-mist-500 uppercase">{{ __('Total Withdrawn') }}</div>
            <div class="mt-2 break-words text-2xl font-extrabold text-red-400">{{ money($stats['total_withdrawn']) }}</div>
            <div class="mt-1 text-xs text-mist-500">{{ __('Completed withdrawals') }}</div>
        </div>
        <div class="rounded-2xl border border-line/70 bg-night-850/80 p-5">
            <div class="text-xs font-semibold tracking-wider text-mist-500 uppercase">{{ __('Pending Requests') }}</div>
            <div class="mt-2 text-2xl font-extrabold text-amber-400">{{ $stats['pending_count'] }}</div>
            <div class="mt-1 text-xs text-mist-500">{{ __('Awaiting admin review') }}</div>
        </div>
    </div>

    @if($stats['pending_count'] > 0)
        <div class="alert alert-warning" style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;">
            <span><i class="fas fa-hourglass-half"></i> <strong>{{ __(':count request(s) awaiting review', ['count' => $stats['pending_count']]) }}</strong> — {{ __('our team will review them shortly.') }}</span>
            <a href="{{ route('transactions.index') }}" class="font-semibold text-amber-700 underline">{{ __('View requests') }}</a>
        </div>
    @endif

    {{-- Recent transactions --}}
    <div class="overflow-hidden rounded-2xl border border-line/70 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-line/70 px-6 py-4">
            <h2 class="font-bold">{{ __('Recent Activity') }}</h2>
            <a href="{{ route('transactions.index') }}" class="text-sm font-semibold text-gold-600 hover:text-gold-500">{{ __('View all') }}</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-sm">
                <thead>
                    <tr class="border-b border-line/60 bg-night-850/60 text-left text-xs tracking-wider text-mist-500 uppercase">
                        <th class="px-6 py-3 font-semibold">{{ __('Date') }}</th>
                        <th class="px-6 py-3 font-semibold">{{ __('Type') }}</th>
                        <th class="px-6 py-3 font-semibold">{{ __('Amount') }}</th>
                        <th class="px-6 py-3 font-semibold">{{ __('Balance After') }}</th>
                        <th class="px-6 py-3 font-semibold">{{ __('Status') }}</th>
                        <th class="px-6 py-3 font-semibold">{{ __('Reference') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line/50">
                    @forelse($recentTransactions as $tx)
                        <tr class="transition hover:bg-night-850/60">
                            <td class="px-6 py-3.5 text-mist-300">{{ $tx->created_at->format('M j, Y H:i') }}</td>
                            <td class="px-6 py-3.5">
                                <x-type-badge :type="$tx->type" />
                            </td>
                            <td class="px-6 py-3.5 font-semibold {{ $tx->isDeposit() ? 'text-emerald-400' : 'text-red-400' }}">
                                {{ $tx->isDeposit() ? '+' : '-' }}{{ money($tx->amount) }}
                            </td>
                            <td class="px-6 py-3.5 text-mist-300">
                                {{ $tx->isCompleted() ? money($tx->balance_after) : 'N/A' }}
                            </td>
                            <td class="px-6 py-3.5">
                                <x-status-badge :status="$tx->status" />
                            </td>
                            <td class="px-6 py-3.5 font-mono text-xs text-mist-500">{{ $tx->reference }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-night-800 text-mist-500"><i class="fas fa-receipt"></i></div>
                                <div class="text-mist-500">{{ __('No transactions yet. Your activity will appear here.') }}</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
