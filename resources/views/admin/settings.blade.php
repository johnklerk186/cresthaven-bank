@extends('layouts.admin')

@section('title', 'Settings · '.config('app.name'))

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold">Settings</h1>
        <p class="mt-1 text-sm text-mist-500">Manage public site details and your admin password.</p>
    </div>

    {{-- Support details --}}
    <div class="rounded-2xl border border-line/70 bg-night-850/80 p-6 sm:p-8">
        <h2 class="font-semibold">Support details</h2>
        <p class="mt-1 text-sm text-mist-500">Shown on the contact page, site header, and footer. Leave a field empty to hide it from the site.</p>

        <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="support_phone" class="mb-1.5 block text-sm font-medium text-mist-300">Support phone</label>
                    <input id="support_phone" name="support_phone" type="text" value="{{ old('support_phone', setting('support_phone')) }}" placeholder="Not shown on the site"
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition placeholder-mist-500/50 focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
                <div>
                    <label for="support_email" class="mb-1.5 block text-sm font-medium text-mist-300">Support email</label>
                    <input id="support_email" name="support_email" type="email" value="{{ old('support_email', setting('support_email')) }}" placeholder="Not shown on the site"
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition placeholder-mist-500/50 focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
            </div>

            <div>
                <label for="support_address" class="mb-1.5 block text-sm font-medium text-mist-300">Address</label>
                <input id="support_address" name="support_address" type="text" value="{{ old('support_address', setting('support_address')) }}" placeholder="Not shown on the site"
                       class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition placeholder-mist-500/50 focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
            </div>

            <div>
                <label for="support_hours" class="mb-1.5 block text-sm font-medium text-mist-300">Support hours</label>
                <input id="support_hours" name="support_hours" type="text" value="{{ old('support_hours', setting('support_hours')) }}" placeholder="Not shown on the site"
                       class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition placeholder-mist-500/50 focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
            </div>

            <button type="submit" class="rounded-lg bg-gold-400 px-8 py-3 font-semibold text-gold-ink transition hover:bg-gold-500">Save support details</button>
        </form>
    </div>

    {{-- PIX payment details --}}
    <div class="rounded-2xl border border-line/70 bg-night-850/80 p-6 sm:p-8">
        <h2 class="font-semibold">PIX payment details</h2>
        <p class="mt-1 text-sm text-mist-500">Shown to members when they choose PIX on the deposit request form.</p>

        <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="pix_key" class="mb-1.5 block text-sm font-medium text-mist-300">PIX key</label>
                    <input id="pix_key" name="pix_key" type="text" value="{{ old('pix_key', setting('pix_key')) }}" placeholder="{{ config('fund.pix.key') }}"
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 font-mono text-sm text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
                <div>
                    <label for="pix_key_type" class="mb-1.5 block text-sm font-medium text-mist-300">Key type</label>
                    <input id="pix_key_type" name="pix_key_type" type="text" value="{{ old('pix_key_type', setting('pix_key_type')) }}" placeholder="{{ config('fund.pix.key_type') }}"
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
            </div>

            <div>
                <label for="pix_holder_name" class="mb-1.5 block text-sm font-medium text-mist-300">Account holder name</label>
                <input id="pix_holder_name" name="pix_holder_name" type="text" value="{{ old('pix_holder_name', setting('pix_holder_name')) }}" placeholder="{{ config('fund.pix.holder_name') }}"
                       class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
            </div>

            <div>
                <label for="pix_bank" class="mb-1.5 block text-sm font-medium text-mist-300">Bank</label>
                <input id="pix_bank" name="pix_bank" type="text" value="{{ old('pix_bank', setting('pix_bank')) }}" placeholder="{{ config('fund.pix.bank') }}"
                       class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="pix_branch" class="mb-1.5 block text-sm font-medium text-mist-300">Branch</label>
                    <input id="pix_branch" name="pix_branch" type="text" value="{{ old('pix_branch', setting('pix_branch')) }}" placeholder="{{ config('fund.pix.branch') }}"
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
                <div>
                    <label for="pix_account" class="mb-1.5 block text-sm font-medium text-mist-300">Account</label>
                    <input id="pix_account" name="pix_account" type="text" value="{{ old('pix_account', setting('pix_account')) }}" placeholder="{{ config('fund.pix.account') }}"
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
            </div>

            <button type="submit" class="rounded-lg bg-gold-400 px-8 py-3 font-semibold text-gold-ink transition hover:bg-gold-500">Save PIX details</button>
        </form>
    </div>

    {{-- Password --}}
    <div class="rounded-2xl border border-line/70 bg-night-850/80 p-6 sm:p-8">
        <h2 class="font-semibold">Change password</h2>
        <p class="mt-1 text-sm text-mist-500">Update the password for {{ auth('admin')->user()->email }}.</p>

        <form method="POST" action="{{ route('admin.settings.password.update') }}" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="mb-1.5 block text-sm font-medium text-mist-300">Current password</label>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                       class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-mist-300">New password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-mist-300">Confirm new password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
            </div>

            <button type="submit" class="rounded-lg bg-gold-400 px-8 py-3 font-semibold text-gold-ink transition hover:bg-gold-500">Update password</button>
        </form>
    </div>
</div>
@endsection
