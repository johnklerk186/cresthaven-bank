@extends('layouts.admin')

@section('title', $user->name.' · Admin')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 lg:flex-row lg:items-start">
    <div>
        <div class="flex items-center gap-3">
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-gold-400 to-gold-500 text-sm font-bold text-white">{{ strtoupper(collect(explode(' ', trim($user->name)))->map(fn ($w) => substr($w, 0, 1))->filter()->take(2)->implode('')) }}</span>
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                    <x-status-badge :status="$user->status" class="px-3 py-1" />
                </div>
            </div>
        </div>
        <p class="mt-1 break-words text-sm text-mist-500">{{ $user->email }}{{ $user->phone ? ' · '.$user->phone : '' }} · Member since {{ $user->created_at->format('M j, Y') }}</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.users.edit', $user) }}" class="rounded-lg border border-line px-4 py-2 text-sm text-mist-300 transition hover:text-ivory">Edit</a>
        <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}">
            @csrf
            <button type="submit" class="rounded-lg border px-4 py-2 text-sm transition {{ $user->isActive() ? 'border-red-400/40 text-red-300 hover:bg-red-400/10' : 'border-emerald-400/40 text-emerald-300 hover:bg-emerald-400/10' }}">
                {{ $user->isActive() ? 'Suspend' : 'Activate' }}
            </button>
        </form>
        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this member account and all their data? This cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-lg border border-red-400/40 px-4 py-2 text-sm text-red-300 transition hover:bg-red-400/10">Delete</button>
        </form>
    </div>
</div>

<div class="mb-8 grid gap-4 sm:grid-cols-3">
    <div class="rounded-2xl border border-gold-400/30 bg-gradient-to-br from-night-800 to-night-850 p-6">
        <div class="text-xs font-medium tracking-wider text-mist-500 uppercase">Current Balance</div>
        <div class="mt-2 break-words text-3xl font-bold text-gold-600">{{ money($user->balance, 'USD') }}</div>
    </div>
    <div class="rounded-2xl border border-line/70 bg-night-850/70 p-6">
        <div class="text-xs font-medium tracking-wider text-mist-500 uppercase">Total Deposited</div>
        <div class="mt-2 break-words text-2xl font-bold text-emerald-400">{{ money($user->total_deposits ?? 0, 'USD') }}</div>
    </div>
    <div class="rounded-2xl border border-line/70 bg-night-850/70 p-6">
        <div class="text-xs font-medium tracking-wider text-mist-500 uppercase">Total Withdrawn</div>
        <div class="mt-2 break-words text-2xl font-bold text-red-400">{{ money($user->total_withdrawals ?? 0, 'USD') }}</div>
    </div>
</div>

<div class="grid gap-6 xl:grid-cols-3">
    {{-- Adjust balance --}}
    <div class="rounded-2xl border border-line/70 bg-night-850/80 p-6">
        <h2 class="mb-4 font-semibold">Adjust Balance</h2>
        <p class="mb-5 text-xs text-mist-500">Deposits and withdrawals are applied instantly and the member is emailed a confirmation.</p>

        @if($errors->any())
            <div class="mb-4 rounded-lg border border-red-400/30 bg-red-400/10 px-4 py-3 text-sm text-red-300">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.adjust-balance', $user) }}" class="space-y-4">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-medium text-mist-300">Action</label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="deposit" class="peer sr-only" checked>
                        <span class="block rounded-lg border border-line px-3 py-2.5 text-center text-sm font-medium text-mist-300 transition peer-checked:border-emerald-400/60 peer-checked:bg-emerald-400/10 peer-checked:text-emerald-300">Deposit</span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="withdrawal" class="peer sr-only">
                        <span class="block rounded-lg border border-line px-3 py-2.5 text-center text-sm font-medium text-mist-300 transition peer-checked:border-red-400/60 peer-checked:bg-red-400/10 peer-checked:text-red-300">Withdrawal</span>
                    </label>
                </div>
            </div>
            <div>
                <label for="amount" class="mb-1.5 block text-sm font-medium text-mist-300">Amount (USD)</label>
                <input id="amount" name="amount" type="number" step="0.01" min="0.01" required placeholder="0.00"
                       class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-mist-300">Payment method</label>
                <select name="payment_method"
                        class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-sm text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="pix">PIX (Brazil)</option>
                </select>
            </div>
            <div>
                <label for="note" class="mb-1.5 block text-sm font-medium text-mist-300">Note <span class="text-mist-500/60">(optional)</span></label>
                <input id="note" name="note" type="text" maxlength="500" placeholder="Reason for this adjustment..."
                       class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
            </div>
            <button type="submit" class="w-full rounded-lg bg-gold-400 py-3 font-semibold text-gold-ink transition hover:bg-gold-500">Apply to Account</button>
        </form>
    </div>

    {{-- Transactions --}}
    <div class="rounded-2xl border border-line/70 bg-night-850/70 xl:col-span-2">
        <div class="border-b border-line/70 px-6 py-4">
            <h2 class="font-semibold">Transaction History</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-sm">
                <thead>
                    <tr class="border-b border-line/60 text-left text-xs tracking-wider text-mist-500 uppercase">
                        <th class="px-6 py-3 font-medium">Date</th>
                        <th class="px-6 py-3 font-medium">Type</th>
                        <th class="px-6 py-3 font-medium">Method</th>
                        <th class="px-6 py-3 font-medium">Amount</th>
                        <th class="px-6 py-3 font-medium">Before → After</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium">Reference</th>
                        <th class="px-6 py-3 font-medium"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line/40">
                    @forelse($transactions as $tx)
                        <tr class="transition hover:bg-night-800/50 {{ $tx->isPending() ? 'bg-amber-400/[0.06]' : '' }}">
                            <td class="whitespace-nowrap px-6 py-3.5 text-mist-300">{{ $tx->created_at->format('M j, Y H:i') }}</td>
                            <td class="px-6 py-3.5">
                                <x-type-badge :type="$tx->type" />
                            </td>
                            <td class="px-6 py-3.5">
                                <x-method-badge :method="$tx->payment_method" />
                            </td>
                            <td class="px-6 py-3.5 font-medium {{ $tx->isDeposit() ? 'text-emerald-400' : 'text-red-400' }}">
                                {{ $tx->isDeposit() ? '+' : '-' }}{{ money($tx->amount, 'USD') }}
                            </td>
                            <td class="px-6 py-3.5 text-xs text-mist-500">
                                {{ $tx->isCompleted() ? money($tx->balance_before, 'USD').' → '.money($tx->balance_after, 'USD') : 'N/A' }}
                            </td>
                            <td class="px-6 py-3.5">
                                <x-status-badge :status="$tx->status" />
                                @if($tx->isPending())
                                    <span class="ml-1.5 rounded-full bg-amber-400/15 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-amber-300">Action needed</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 font-mono text-xs text-mist-500">{{ $tx->reference }}</td>
                            <td class="px-6 py-3.5">
                                @if($tx->isPending())
                                    <div class="flex gap-1.5">
                                        <form method="POST" action="{{ route('admin.transactions.approve', $tx) }}">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1 rounded-md bg-emerald-400/15 px-2.5 py-1 text-xs font-medium text-emerald-300 transition hover:bg-emerald-400/25"><i class="fas fa-check text-[10px]"></i>Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.transactions.reject', $tx) }}" onsubmit="return confirm('Reject transaction {{ $tx->reference }}?');">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1 rounded-md bg-red-400/15 px-2.5 py-1 text-xs font-medium text-red-300 transition hover:bg-red-400/25"><i class="fas fa-xmark text-[10px]"></i>Reject</button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-6 py-10 text-center text-mist-500">No transactions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
            <div class="border-t border-line/60 px-6 py-4">{{ $transactions->links() }}</div>
        @endif
    </div>
</div>

@if($emailLogs->isNotEmpty())
    <div class="mt-6 rounded-2xl border border-line/70 bg-night-850/70">
        <div class="border-b border-line/70 px-6 py-4">
            <h2 class="font-semibold">Recent Emails Sent</h2>
        </div>
        <ul class="divide-y divide-line/40 text-sm">
            @foreach($emailLogs as $log)
                <li class="flex items-center justify-between gap-3 px-6 py-3">
                    <div class="min-w-0">
                        <div class="truncate font-medium">{{ $log->subject }}</div>
                        <div class="truncate text-xs text-mist-500">{{ $log->created_at->diffForHumans() }}{{ $log->emailTemplate ? ' · via '.$log->emailTemplate->name : '' }}</div>
                    </div>
                    <div class="shrink-0 truncate text-xs text-mist-500">{{ $log->recipient }}</div>
                </li>
            @endforeach
        </ul>
    </div>
@endif
@endsection
