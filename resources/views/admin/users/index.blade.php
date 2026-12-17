@extends('layouts.admin')

@section('title', 'Members · Admin')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h1 class="text-2xl font-bold">Members</h1>
        <p class="mt-1 text-sm text-mist-500">{{ $users->total() }} account(s) total</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="rounded-lg bg-gold-400 px-4 py-2.5 text-sm font-semibold text-gold-ink transition hover:bg-gold-500">+ New Member</a>
</div>

<div class="mb-6 flex flex-col gap-3 sm:flex-row">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-1 flex-col gap-2 sm:flex-row">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search name or email..."
               class="flex-1 rounded-lg border border-line bg-night-900 px-4 py-2.5 text-sm text-ivory placeholder-mist-500/50 outline-none transition focus:border-gold-400/60">
        <select name="status" class="rounded-lg border border-line bg-night-900 px-3 py-2.5 text-sm text-ivory outline-none focus:border-gold-400/60">
            <option value="">All statuses</option>
            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
            <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>Suspended</option>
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
                    <th class="px-6 py-3 font-medium">Balance</th>
                    <th class="px-6 py-3 font-medium">Deposits</th>
                    <th class="px-6 py-3 font-medium">Withdrawals</th>
                    <th class="px-6 py-3 font-medium">Pending</th>
                    <th class="px-6 py-3 font-medium">Status</th>
                    <th class="px-6 py-3 font-medium">Joined</th>
                    <th class="px-6 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line/40">
                @forelse($users as $member)
                    <tr class="transition hover:bg-night-800/50">
                        <td class="px-6 py-3.5">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-gold-400 to-gold-500 text-xs font-bold text-white">{{ strtoupper(collect(explode(' ', trim($member->name)))->map(fn ($w) => substr($w, 0, 1))->filter()->take(2)->implode('')) }}</span>
                                <div class="min-w-0">
                                    <div class="truncate font-medium">{{ $member->name }}</div>
                                    <div class="truncate text-xs text-mist-500">{{ $member->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3.5 font-semibold text-gold-600">{{ money($member->balance, 'USD') }}</td>
                        <td class="px-6 py-3.5 text-emerald-400">{{ money($member->total_deposits ?? 0, 'USD') }}</td>
                        <td class="px-6 py-3.5 text-red-400">{{ money($member->total_withdrawals ?? 0, 'USD') }}</td>
                        <td class="px-6 py-3.5">
                            @if(($member->pending_count ?? 0) > 0)
                                <span class="rounded-full bg-amber-400/10 px-2.5 py-1 text-xs font-medium text-amber-300">{{ $member->pending_count }}</span>
                            @else
                                <span class="text-mist-500">0</span>
                            @endif
                        </td>
                        <td class="px-6 py-3.5">
                            <x-status-badge :status="$member->status" />
                        </td>
                        <td class="px-6 py-3.5 text-mist-500">{{ $member->created_at->format('M j, Y') }}</td>
                        <td class="px-6 py-3.5 text-right">
                            <a href="{{ route('admin.users.show', $member) }}" class="text-sm font-medium text-gold-600 hover:text-gold-600">Manage</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-10 text-center text-mist-500">No members found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="border-t border-line/60 px-6 py-4">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
