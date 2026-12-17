@extends('layouts.site')

@section('title', __('Transactions').' · '.config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight">{{ __('Transaction History') }}</h1>
            <p class="mt-1 text-sm text-mist-500">{{ __('Every movement on your Cresthaven Bank ledger') }}</p>
        </div>
        <a href="{{ route('transactions.create') }}" class="rounded-full bg-gradient-to-r from-gold-400 to-gold-500 px-5 py-2.5 text-sm font-semibold text-gold-ink shadow-lg shadow-blue-500/20 transition hover:brightness-110">{{ __('New Request') }}</a>
    </div>

    <div class="mb-4 flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-mist-500">
        <span class="font-semibold text-ivory">{{ __('Status guide:') }}</span>
        <span class="rounded-full bg-amber-400/10 px-2.5 py-1 font-semibold text-amber-300">{{ __('Pending') }}</span><span>{{ __('awaiting admin review') }}</span>
        <span class="rounded-full bg-emerald-400/10 px-2.5 py-1 font-semibold text-emerald-300">{{ __('Completed') }}</span><span>{{ __('applied to your balance') }}</span>
        <span class="rounded-full bg-red-400/10 px-2.5 py-1 font-semibold text-red-300">{{ __('Rejected') }}</span><span>{{ __('declined by admin') }}</span>
    </div>

    <div class="overflow-hidden rounded-2xl border border-line/70 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-sm">
                <thead>
                    <tr class="border-b border-line/60 bg-night-850/60 text-left text-xs tracking-wider text-mist-500 uppercase">
                        <th class="px-6 py-3 font-semibold">{{ __('Date') }}</th>
                        <th class="px-6 py-3 font-semibold">{{ __('Type') }}</th>
                        <th class="px-6 py-3 font-semibold">{{ __('Method') }}</th>
                        <th class="px-6 py-3 font-semibold">{{ __('Amount') }}</th>
                        <th class="px-6 py-3 font-semibold">{{ __('Before') }}</th>
                        <th class="px-6 py-3 font-semibold">{{ __('After') }}</th>
                        <th class="px-6 py-3 font-semibold">{{ __('Status') }}</th>
                        <th class="px-6 py-3 font-semibold">{{ __('Reference') }}</th>
                        <th class="px-6 py-3 font-semibold">{{ __('Note') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line/50">
                    @forelse($transactions as $tx)
                        <tr class="transition hover:bg-night-850/60">
                            <td class="whitespace-nowrap px-6 py-3.5 text-mist-300">{{ $tx->created_at->format('M j, Y H:i') }}</td>
                            <td class="px-6 py-3.5">
                                <x-type-badge :type="$tx->type" />
                            </td>
                            <td class="px-6 py-3.5">
                                <x-method-badge :method="$tx->payment_method" />
                            </td>
                            <td class="px-6 py-3.5 font-semibold {{ $tx->isDeposit() ? 'text-emerald-400' : 'text-red-400' }}">
                                {{ $tx->isDeposit() ? '+' : '-' }}{{ money($tx->amount) }}
                            </td>
                            <td class="px-6 py-3.5 text-mist-300">{{ $tx->isCompleted() ? money($tx->balance_before) : 'N/A' }}</td>
                            <td class="px-6 py-3.5 text-mist-300">{{ $tx->isCompleted() ? money($tx->balance_after) : 'N/A' }}</td>
                            <td class="px-6 py-3.5">
                                <x-status-badge :status="$tx->status" />
                            </td>
                            <td class="px-6 py-3.5 font-mono text-xs text-mist-500">{{ $tx->reference }}</td>
                            <td class="max-w-[200px] truncate px-6 py-3.5 text-mist-500" title="{{ $tx->note }}">{{ $tx->note ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-14 text-center">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-night-800 text-mist-500"><i class="fas fa-receipt"></i></div>
                                <div class="font-medium text-ivory">{{ __('No transactions found.') }}</div>
                                <div class="mt-1 text-sm text-mist-500">{{ __('Your deposit requests will appear here.') }}</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
            <div class="border-t border-line/60 bg-night-850/40 px-6 py-4">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
