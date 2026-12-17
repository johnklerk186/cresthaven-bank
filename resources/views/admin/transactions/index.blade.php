@extends('layouts.admin')

@section('title', 'Transactions · Admin')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h1 class="text-2xl font-bold">All Transactions</h1>
        <p class="mt-1 text-sm text-mist-500">{{ $transactions->total() }} transaction(s)</p>
    </div>
    @if($transactions->where('status', 'pending')->isNotEmpty())
        <a href="{{ route('admin.transactions.index', ['status' => 'pending']) }}" class="inline-flex items-center gap-2 rounded-full bg-amber-400/15 px-4 py-2 text-sm font-semibold text-amber-300 transition hover:bg-amber-400/25">
            <span class="h-2 w-2 animate-pulse rounded-full bg-amber-400"></span>
            {{ $transactions->where('status', 'pending')->count() }} awaiting review
        </a>
    @endif
</div>

<div class="mb-6">
    <form method="GET" action="{{ route('admin.transactions.index') }}" class="flex flex-wrap gap-2">
        <select name="status" class="rounded-lg border border-line bg-night-900 px-3 py-2.5 text-sm text-ivory outline-none focus:border-gold-400/60">
            <option value="">All statuses</option>
            <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
        <select name="type" class="rounded-lg border border-line bg-night-900 px-3 py-2.5 text-sm text-ivory outline-none focus:border-gold-400/60">
            <option value="">All types</option>
            <option value="deposit" {{ $type === 'deposit' ? 'selected' : '' }}>Deposits</option>
            <option value="withdrawal" {{ $type === 'withdrawal' ? 'selected' : '' }}>Withdrawals</option>
        </select>
        <button type="submit" class="rounded-lg border border-line px-4 py-2.5 text-sm text-mist-300 transition hover:text-ivory">Filter</button>
    </form>
</div>

<div class="overflow-hidden rounded-2xl border border-line/70 bg-night-850/70">
    <div class="overflow-x-auto">
        <table class="w-full whitespace-nowrap text-sm">
            <thead>
                <tr class="border-b border-line/60 text-left text-xs tracking-wider text-mist-500 uppercase">
                    <th class="px-6 py-3 font-medium">Member</th>
                    <th class="px-6 py-3 font-medium">Type</th>
                    <th class="px-6 py-3 font-medium">Method</th>
                    <th class="px-6 py-3 font-medium">Amount</th>
                    <th class="px-6 py-3 font-medium">Before → After</th>
                    <th class="px-6 py-3 font-medium">Status</th>
                    <th class="px-6 py-3 font-medium">By</th>
                    <th class="px-6 py-3 font-medium">Reference</th>
                    <th class="px-6 py-3 font-medium">Date</th>
                    <th class="px-6 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line/40">
                @forelse($transactions as $tx)
                    <tr class="transition hover:bg-night-800/50 {{ $tx->isPending() ? 'bg-amber-400/[0.06]' : '' }}">
                        <td class="px-6 py-3.5">
                            <a href="{{ route('admin.users.show', $tx->user) }}" class="flex items-center gap-2.5">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-gold-400 to-gold-500 text-[10px] font-bold text-white">{{ strtoupper(collect(explode(' ', trim($tx->user->name)))->map(fn ($w) => substr($w, 0, 1))->filter()->take(2)->implode('')) }}</span>
                                <span class="min-w-0">
                                    <span class="block truncate font-medium text-ivory hover:text-gold-600">{{ $tx->user->name }}</span>
                                    <span class="block truncate text-xs text-mist-500">{{ $tx->user->email }}</span>
                                </span>
                            </a>
                        </td>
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
                        <td class="px-6 py-3.5 text-xs text-mist-500">{{ $tx->admin?->name ?? ($tx->isPending() ? 'Member' : 'System') }}</td>
                        <td class="px-6 py-3.5 font-mono text-xs text-mist-500">{{ $tx->reference }}</td>
                        <td class="whitespace-nowrap px-6 py-3.5 text-mist-500">{{ $tx->created_at->format('M j, Y H:i') }}</td>
                        <td class="px-6 py-3.5">
                            @if($tx->isPending())
                                <div class="flex gap-1.5">
                                    <form method="POST" action="{{ route('admin.transactions.approve', $tx) }}">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-md bg-emerald-400/15 px-2.5 py-1 text-xs font-medium text-emerald-300 transition hover:bg-emerald-400/25"><i class="fas fa-check text-[10px]"></i>Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.transactions.reject', $tx) }}" onsubmit="return confirm('Reject transaction {{ $tx->reference }}? The member will see it as rejected.');">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-md bg-red-400/15 px-2.5 py-1 text-xs font-medium text-red-300 transition hover:bg-red-400/25"><i class="fas fa-xmark text-[10px]"></i>Reject</button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="px-6 py-10 text-center text-mist-500">No transactions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
        <div class="border-t border-line/60 px-6 py-4">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection
