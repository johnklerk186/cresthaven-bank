@extends('layouts.site')

@section('title', __('New Request').' · '.config('app.name'))

@section('content')
<div class="mx-auto max-w-2xl px-4 py-10 sm:px-6">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold tracking-tight">{{ __('Deposit Request') }}</h1>
        <p class="mt-1 text-sm text-mist-500">{{ __('Submit a deposit request — our team will review and process it.') }}</p>
    </div>

    <div class="rounded-3xl border border-line/70 bg-white p-8 shadow-sm">
        <div class="mb-6 flex items-center justify-between gap-3 rounded-2xl bg-gradient-to-r from-coal-800 to-coal-900 px-5 py-4 text-white">
            <span class="text-sm text-coal-mist">{{ __('Current balance') }} ({{ \App\Support\Currency::current() }})</span>
            <span class="min-w-0 break-words text-right text-2xl font-extrabold tracking-tight">{{ money(auth()->user()->balance) }}</span>
        </div>

        <div class="alert alert-warning" style="margin-bottom: 20px;">
            <i class="fas fa-circle-info"></i> {{ __('Your request is reviewed by our team before it posts to your balance. Nothing is charged or transferred automatically.') }}
        </div>

        <div class="mb-7 rounded-2xl border border-line bg-night-850/70 p-5">
            <div class="mb-3 text-xs font-bold tracking-wider text-mist-500 uppercase">{{ __('How it works') }}</div>
            <div class="grid gap-3 sm:grid-cols-3">
                @foreach([
                    ['1', __('Submit'), __('Pick an amount and payment method, then send the request.')],
                    ['2', __('Review'), __('Our team approves or declines it.')],
                    ['3', __('Update'), __('Approved deposits update your balance right away.')],
                ] as [$num, $step, $desc])
                    <div class="flex items-start gap-3">
                        <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-gold-400 to-gold-500 text-xs font-bold text-gold-ink">{{ $num }}</span>
                        <div>
                            <div class="text-sm font-semibold text-ivory">{{ $step }}</div>
                            <div class="text-xs text-mist-500">{{ $desc }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div><i class="fas fa-circle-exclamation"></i> {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('transactions.store') }}" class="space-y-6">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-semibold text-ivory">{{ __('Request type') }}</label>
                <input type="hidden" name="type" value="deposit">
                <div class="grid grid-cols-1 gap-3">
                    <span class="flex items-center justify-center gap-2 rounded-2xl border border-emerald-400/60 bg-emerald-400/10 px-4 py-3.5 text-sm font-semibold text-emerald-300 shadow-sm"><i class="fas fa-arrow-down text-xs"></i> {{ __('Deposit') }}</span>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ivory">{{ __('Payment method') }}</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="bank_transfer" class="peer sr-only" {{ old('payment_method', 'bank_transfer') === 'bank_transfer' ? 'checked' : '' }}>
                        <span class="flex items-center justify-center gap-2 rounded-2xl border border-line px-4 py-3.5 text-sm font-semibold text-mist-300 transition peer-checked:border-gold-400/60 peer-checked:bg-gold-400/10 peer-checked:text-gold-600 peer-checked:shadow-sm"><i class="fas fa-building-columns text-xs"></i> {{ __('Bank Transfer') }}</span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="pix" class="peer sr-only" {{ old('payment_method') === 'pix' ? 'checked' : '' }}>
                        <span class="flex items-center justify-center gap-2 rounded-2xl border border-line px-4 py-3.5 text-sm font-semibold text-mist-300 transition peer-checked:border-sky-400/60 peer-checked:bg-sky-400/10 peer-checked:text-sky-300 peer-checked:shadow-sm"><i class="fas fa-bolt text-xs"></i> PIX <span class="text-[10px] font-normal text-mist-500">({{ __('Brazil') }})</span></span>
                    </label>
                </div>
                @if(old('payment_method') === 'pix' || request('payment_method') === 'pix')
                    <div class="mt-3 rounded-xl border border-sky-400/30 bg-sky-400/5 px-4 py-3 text-xs text-mist-500">
                        <strong class="text-ivory">{{ __('PIX details') }}:</strong>
                        {{ setting('pix_holder_name') ?: config('fund.pix.holder_name') }} ·
                        {{ setting('pix_key') ?: config('fund.pix.key') }} ·
                        {{ setting('pix_bank') ?: config('fund.pix.bank') }}
                    </div>
                @endif
            </div>

            <div>
                <label for="amount" class="mb-1.5 block text-sm font-semibold text-ivory">{{ __('Amount') }} ({{ \App\Support\Currency::current() }})</label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-mist-500">{{ \App\Support\Currency::symbol() }}</span>
                    <input id="amount" name="amount" type="number" step="0.01" min="1" value="{{ old('amount') }}" required placeholder="0.00"
                           class="w-full rounded-xl border border-line bg-white py-2.5 pl-8 pr-4 text-ivory placeholder-mist-500/50 outline-none transition focus:border-gold-400 focus:ring-4 focus:ring-gold-400/15">
                </div>
                <p class="mt-1.5 text-xs text-mist-500">{{ __('Amounts are converted at the current display rate. Your ledger is kept in USD.') }}</p>
            </div>

            <div>
                <label for="note" class="mb-1.5 block text-sm font-semibold text-ivory">{{ __('Note') }} <span class="font-normal text-mist-500">({{ __('optional') }})</span></label>
                <textarea id="note" name="note" rows="3" placeholder="{{ __('Add a note for the fund administrator...') }}"
                          class="w-full rounded-xl border border-line bg-white px-4 py-2.5 text-ivory placeholder-mist-500/50 outline-none transition focus:border-gold-400 focus:ring-4 focus:ring-gold-400/15">{{ old('note') }}</textarea>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('dashboard') }}" class="flex-1 rounded-full border border-line py-3 text-center text-sm font-semibold text-mist-300 transition hover:border-gold-400/50 hover:text-ivory">{{ __('Cancel') }}</a>
                <button type="submit" class="flex-1 rounded-full bg-gradient-to-r from-gold-400 to-gold-500 py-3 font-semibold text-gold-ink shadow-lg shadow-blue-500/20 transition hover:brightness-110">{{ __('Submit Request') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
