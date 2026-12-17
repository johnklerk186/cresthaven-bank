@extends('layouts.admin')

@section('title', 'Edit '.$user->name.' · Admin')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Edit Member</h1>
        <p class="mt-1 text-sm text-mist-500">{{ $user->email }}</p>
    </div>

    <div class="rounded-2xl border border-line/70 bg-night-850/80 p-8">
        @if($errors->any())
            <div class="mb-5 rounded-lg border border-red-400/30 bg-red-400/10 px-4 py-3 text-sm text-red-300">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
            @csrf
            @method('PUT')
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-mist-300">Full name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-mist-300">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="phone" class="mb-1.5 block text-sm font-medium text-mist-300">Phone</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}"
                           class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
                </div>
                <div>
                    <label for="status" class="mb-1.5 block text-sm font-medium text-mist-300">Status</label>
                    <select id="status" name="status" class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none focus:border-gold-400/60">
                        <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="suspended" {{ old('status', $user->status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-mist-300">New password <span class="text-mist-500/60">(leave blank to keep current)</span></label>
                <input id="password" name="password" type="password"
                       class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
            </div>
            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-mist-300">Confirm new password</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                       class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.users.show', $user) }}" class="flex-1 rounded-lg border border-line py-3 text-center text-sm font-medium text-mist-300 transition hover:text-ivory">Cancel</a>
                <button type="submit" class="flex-1 rounded-lg bg-gold-400 py-3 font-semibold text-gold-ink transition hover:bg-gold-500">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection
