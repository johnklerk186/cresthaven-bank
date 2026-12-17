@extends('layouts.admin')

@section('title', 'New Member · Admin')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-6">
        <h1 class="text-2xl font-bold">New Member Account</h1>
        <p class="mt-1 text-sm text-mist-500">Create a member and optionally set an opening balance.</p>
    </div>

    <div class="rounded-2xl border border-line/70 bg-night-850/80 p-8">
        @if($errors->any())
            <div class="mb-5 rounded-lg border border-red-400/30 bg-red-400/10 px-4 py-3 text-sm text-red-300">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
            @csrf
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-mist-300">Full name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-mist-300">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="phone" class="mb-1.5 block text-sm font-medium text-mist-300">Phone <span class="text-mist-500/60">(optional)</span></label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}"
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
                <div>
                    <label for="status" class="mb-1.5 block text-sm font-medium text-mist-300">Status</label>
                    <select id="status" name="status" class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none focus:border-gold-400/60">
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-mist-300">Password</label>
                    <input id="password" name="password" type="password" required
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-mist-300">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
            </div>
            <div>
                <label for="opening_balance" class="mb-1.5 block text-sm font-medium text-mist-300">Opening balance (USD) <span class="text-mist-500/60">(optional)</span></label>
                <input id="opening_balance" name="opening_balance" type="number" step="0.01" min="0" value="{{ old('opening_balance') }}" placeholder="0.00"
                       class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                <p class="mt-1.5 text-xs text-mist-500">If set, a deposit transaction is recorded and the member is emailed a confirmation.</p>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.users.index') }}" class="flex-1 rounded-lg border border-line py-3 text-center text-sm font-medium text-mist-300 transition hover:text-ivory">Cancel</a>
                <button type="submit" class="flex-1 rounded-lg bg-gold-400 py-3 font-semibold text-gold-ink transition hover:bg-gold-500">Create Member</button>
            </div>
        </form>
    </div>
</div>
@endsection
