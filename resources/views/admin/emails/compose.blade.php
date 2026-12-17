@extends('layouts.admin')

@section('title', 'Compose Email · Admin')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">Compose Email</h1>
    <p class="mt-1 text-sm text-mist-500">Send custom correspondence to a member or all active members.</p>
</div>

@if($errors->any())
    <div class="mb-6 rounded-xl border border-red-400/30 bg-red-400/10 px-4 py-3 text-sm text-red-300">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="grid gap-6 xl:grid-cols-5">
    {{-- Recipients --}}
    <div class="min-w-0 rounded-2xl border border-line/70 bg-night-850/80 p-6 xl:col-span-2">
        <h2 class="mb-4 font-semibold">Recipients</h2>

        <form method="GET" action="{{ route('admin.emails.compose') }}" class="space-y-4">
            <div>
                <label for="template_id" class="mb-1.5 block text-sm font-medium text-mist-300">Email template</label>
                <select id="template_id" name="template_id" class="w-full rounded-lg border border-line bg-night-900 px-3 py-2.5 text-sm text-ivory outline-none focus:border-gold-400/60">
                    <option value="">Select a template</option>
                    @foreach($templates as $template)
                        <option value="{{ $template->id }}" {{ (string) request('template_id') === (string) $template->id ? 'selected' : '' }}>{{ $template->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="user_id" class="mb-1.5 block text-sm font-medium text-mist-300">Preview as member <span class="text-mist-500/60">(optional)</span></label>
                <select id="user_id" name="user_id" class="w-full rounded-lg border border-line bg-night-900 px-3 py-2.5 text-sm text-ivory outline-none focus:border-gold-400/60">
                    <option value="">First member</option>
                    @foreach($users as $member)
                        <option value="{{ $member->id }}" {{ (string) request('user_id') === (string) $member->id ? 'selected' : '' }}>{{ $member->name }} ({{ $member->email }})</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="w-full rounded-lg border border-line py-2.5 text-sm font-medium text-mist-300 transition hover:border-gold-400/50 hover:text-gold-600">Load Template Preview</button>
        </form>

        <hr class="my-6 border-line/60">

        <h2 class="mb-3 font-semibold">Send to</h2>
        <div class="mb-4 space-y-2 text-xs text-mist-500">
            <div><code class="text-gold-600">@{{name}}</code> member name</div>
            <div><code class="text-gold-600">@{{email}}</code> member email</div>
            <div><code class="text-gold-600">@{{balance}}</code> current balance</div>
            <div><code class="text-gold-600">@{{phone}}</code> phone number</div>
            <div><code class="text-gold-600">@{{fund_name}}</code> fund name</div>
            <div><code class="text-gold-600">@{{date}}</code> today's date</div>
        </div>
    </div>

    {{-- Compose --}}
    <div class="min-w-0 rounded-2xl border border-line/70 bg-night-850/80 p-6 xl:col-span-3">
        <form method="POST" action="{{ route('admin.emails.send') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="email_template_id" value="{{ old('email_template_id', request('template_id')) }}">

            <div>
                <span class="mb-2 block text-sm font-medium text-mist-300">Audience</span>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="audience" value="user" class="peer sr-only" {{ old('audience', 'user') === 'user' ? 'checked' : '' }}>
                        <span class="block rounded-lg border border-line px-3 py-2.5 text-center text-sm font-medium text-mist-300 transition peer-checked:border-gold-400/60 peer-checked:bg-gold-400/10 peer-checked:text-gold-600">Single Member</span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="audience" value="all" class="peer sr-only" {{ old('audience') === 'all' ? 'checked' : '' }}>
                        <span class="block rounded-lg border border-line px-3 py-2.5 text-center text-sm font-medium text-mist-300 transition peer-checked:border-gold-400/60 peer-checked:bg-gold-400/10 peer-checked:text-gold-600">All Active Members</span>
                    </label>
                </div>
            </div>

            <div>
                <label for="user_id_send" class="mb-1.5 block text-sm font-medium text-mist-300">Recipient member</label>
                <select id="user_id_send" name="user_id" class="w-full rounded-lg border border-line bg-night-900 px-3 py-2.5 text-sm text-ivory outline-none focus:border-gold-400/60">
                    <option value="">Select member</option>
                    @foreach($users as $member)
                        <option value="{{ $member->id }}" {{ (string) old('user_id', request('user_id')) === (string) $member->id ? 'selected' : '' }}>{{ $member->name }} &lt;{{ $member->email }}&gt;</option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-mist-500">Ignored when sending to all active members.</p>
            </div>

            <div>
                <label for="subject" class="mb-1.5 block text-sm font-medium text-mist-300">Subject</label>
                <input id="subject" name="subject" type="text" value="{{ old('subject', $preview['subject'] ?? '') }}" required
                       class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
            </div>

            <div>
                <label for="body" class="mb-1.5 block text-sm font-medium text-mist-300">Body</label>
                <textarea id="body" name="body" rows="12" required
                          class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-sm text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">{{ old('body', $preview['body'] ?? '') }}</textarea>
            </div>

            @if($preview)
                <div class="rounded-xl border border-line/60 bg-night-900/60 p-4">
                    <div class="mb-2 text-xs font-medium tracking-wider text-mist-500 uppercase">Preview (as {{ $users->firstWhere('id', (int) request('user_id'))?->name ?? $users->first()?->name }})</div>
                    <div class="text-sm font-semibold text-gold-600">{{ $preview['subject'] }}</div>
                    <div class="whitespace-pre-line break-words text-sm text-mist-300">{{ $preview['body'] }}</div>
                </div>
            @endif

            <button type="submit" class="w-full rounded-lg bg-gold-400 py-3 font-semibold text-gold-ink transition hover:bg-gold-500">Send Email</button>
        </form>
    </div>
</div>
@endsection
