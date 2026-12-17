@extends('layouts.admin')

@section('title', 'Admin Dashboard · Cresthaven Bank')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold">Fund Overview</h1>
    <p class="mt-1 text-sm text-mist-500">{{ now()->format('l, F j, Y') }}</p>
</div>

<div class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([
        ['label' => 'Total Members', 'value' => number_format($stats['total_users']), 'sub' => $stats['active_users'].' active · '.$stats['suspended_users'].' suspended', 'color' => 'text-ivory', 'icon' => 'fa-users', 'iconClasses' => 'bg-gold-400/10 text-gold-600'],
        ['label' => 'Funds Held', 'value' => money($stats['total_balance'], 'USD'), 'sub' => 'Across all member balances', 'color' => 'text-gold-600', 'icon' => 'fa-vault', 'iconClasses' => 'bg-emerald-400/10 text-emerald-600'],
        ['label' => 'Pending Requests', 'value' => number_format($stats['pending_transactions']), 'sub' => 'Awaiting review', 'color' => 'text-amber-700', 'icon' => 'fa-hourglass-half', 'iconClasses' => 'bg-amber-400/15 text-amber-600', 'href' => route('admin.transactions.index', ['status' => 'pending'])],
        ["label" => "Today's Volume", 'value' => money($stats['deposited_today'] + $stats['withdrawn_today'], 'USD'), 'sub' => '+'.money($stats['deposited_today'], 'USD').' in · '.money($stats['withdrawn_today'], 'USD').' out', 'color' => 'text-emerald-700', 'icon' => 'fa-chart-line', 'iconClasses' => 'bg-sky-400/10 text-sky-700'],
    ] as $card)
        <div class="rounded-2xl border border-line/70 bg-night-850/70 p-5 {{ isset($card['href']) ? 'transition hover:border-gold-400/50 hover:shadow-md' : '' }}">
            <div class="flex items-start justify-between gap-3">
                <div class="text-xs font-medium tracking-wider text-mist-500 uppercase">{{ $card['label'] }}</div>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $card['iconClasses'] }}"><i class="fas {{ $card['icon'] }}"></i></span>
            </div>
            @if(isset($card['href']))
                <a href="{{ $card['href'] }}" class="mt-2 block break-words text-2xl font-bold {{ $card['color'] }} hover:text-gold-500">{{ $card['value'] }}</a>
            @else
                <div class="mt-2 break-words text-2xl font-bold {{ $card['color'] }}">{{ $card['value'] }}</div>
            @endif
            <div class="mt-1 text-xs text-mist-500">{{ $card['sub'] }}</div>
        </div>
    @endforeach
</div>

<div class="grid gap-6 xl:grid-cols-3">
    <div class="rounded-2xl border border-line/70 bg-night-850/70 xl:col-span-2">
        <div class="flex items-center justify-between border-b border-line/70 px-6 py-4">
            <h2 class="font-semibold">Latest Transactions</h2>
            <a href="{{ route('admin.transactions.index') }}" class="text-sm text-gold-600 hover:text-gold-600">View all</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-sm">
                <thead>
                    <tr class="border-b border-line/60 text-left text-xs tracking-wider text-mist-500 uppercase">
                        <th class="px-6 py-3 font-medium">Member</th>
                        <th class="px-6 py-3 font-medium">Type</th>
                        <th class="px-6 py-3 font-medium">Amount</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line/40">
                    @forelse($recentTransactions as $tx)
                        <tr class="transition hover:bg-night-800/50">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-gold-400 to-gold-500 text-[10px] font-bold text-white">{{ strtoupper(collect(explode(' ', trim($tx->user->name)))->map(fn ($w) => substr($w, 0, 1))->filter()->take(2)->implode('')) }}</span>
                                    <div class="min-w-0">
                                        <div class="truncate font-medium">{{ $tx->user->name }}</div>
                                        <div class="truncate text-xs text-mist-500">{{ $tx->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3.5">
                                <x-type-badge :type="$tx->type" />
                            </td>
                            <td class="px-6 py-3.5 font-medium {{ $tx->isDeposit() ? 'text-emerald-400' : 'text-red-400' }}">
                                {{ $tx->isDeposit() ? '+' : '-' }}{{ money($tx->amount, 'USD') }}
                            </td>
                            <td class="px-6 py-3.5">
                                <x-status-badge :status="$tx->status" />
                            </td>
                            <td class="px-6 py-3.5 text-mist-500">{{ $tx->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-mist-500">No transactions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-2xl border border-line/70 bg-night-850/70">
            <div class="flex items-center justify-between border-b border-line/70 px-6 py-4">
                <h2 class="font-semibold">Newest Members</h2>
                <a href="{{ route('admin.users.index') }}" class="text-sm text-gold-600 hover:text-gold-600">View all</a>
            </div>
            <ul class="divide-y divide-line/40">
                @forelse($recentUsers as $member)
                    <li>
                        <a href="{{ route('admin.users.show', $member) }}" class="flex items-center justify-between gap-3 px-6 py-3 transition hover:bg-night-800/50">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-gold-400 to-gold-500 text-[11px] font-bold text-white">{{ strtoupper(collect(explode(' ', trim($member->name)))->map(fn ($w) => substr($w, 0, 1))->filter()->take(2)->implode('')) }}</span>
                                <div class="min-w-0">
                                    <div class="truncate text-sm font-medium">{{ $member->name }}</div>
                                    <div class="truncate text-xs text-mist-500">{{ $member->email }}</div>
                                </div>
                            </div>
                            <div class="shrink-0 text-right">
                                <div class="text-sm font-semibold text-gold-600">{{ money($member->balance, 'USD') }}</div>
                                <div class="text-[10px] uppercase tracking-wider {{ $member->isActive() ? 'text-emerald-400' : 'text-red-400' }}">{{ $member->status }}</div>
                            </div>
                        </a>
                    </li>
                @empty
                    <li class="px-6 py-8 text-center text-sm text-mist-500">No members yet.</li>
                @endforelse
            </ul>
        </div>

        <div class="rounded-2xl border border-line/70 bg-night-850/70 p-6">
            <h2 class="mb-3 font-semibold">Quick Actions</h2>
            <div class="grid gap-2">
                <a href="{{ route('admin.users.create') }}" class="rounded-lg border border-line px-4 py-2.5 text-center text-sm text-mist-300 transition hover:border-gold-400/50 hover:text-gold-600">+ Add Member</a>
                <a href="{{ route('admin.emails.compose') }}" class="rounded-lg border border-line px-4 py-2.5 text-center text-sm text-mist-300 transition hover:border-gold-400/50 hover:text-gold-600">Compose Email</a>
                <a href="{{ route('admin.templates.create') }}" class="rounded-lg border border-line px-4 py-2.5 text-center text-sm text-mist-300 transition hover:border-gold-400/50 hover:text-gold-600">New Template</a>
            </div>
        </div>
    </div>
</div>
@endsection
