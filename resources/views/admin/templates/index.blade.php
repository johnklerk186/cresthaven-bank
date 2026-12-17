@extends('layouts.admin')

@section('title', 'Email Templates · Admin')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h1 class="text-2xl font-bold">Email Templates</h1>
        <p class="mt-1 text-sm text-mist-500">Reusable templates for member correspondence</p>
    </div>
    <a href="{{ route('admin.templates.create') }}" class="rounded-lg bg-gold-400 px-4 py-2.5 text-sm font-semibold text-gold-ink transition hover:bg-gold-500">+ New Template</a>
</div>

<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
    @forelse($templates as $template)
        <div class="flex flex-col rounded-2xl border border-line/70 bg-night-850/80 p-6">
            <div class="mb-2 flex items-start justify-between gap-3">
                <h2 class="font-semibold">{{ $template->name }}</h2>
                <span class="rounded-full px-2.5 py-1 text-[10px] font-medium uppercase tracking-wider {{ $template->is_active ? 'bg-emerald-400/10 text-emerald-300' : 'bg-night-700 text-mist-500' }}">{{ $template->is_active ? 'Active' : 'Inactive' }}</span>
            </div>
            <div class="mb-3 break-words text-sm text-gold-600">{{ $template->subject }}</div>
            <p class="mb-4 flex-1 text-xs leading-relaxed text-mist-500">{{ \Illuminate\Support\Str::limit(strip_tags($template->body), 120) }}</p>
            <div class="mb-4 text-[11px] text-mist-500">{{ $template->email_logs_count }} sent</div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.templates.edit', $template) }}" class="flex-1 rounded-lg border border-line px-3 py-2 text-center text-sm text-mist-300 transition hover:text-ivory">Edit</a>
                <a href="{{ route('admin.emails.compose') }}?template_id={{ $template->id }}" class="flex-1 rounded-lg bg-gold-400/90 px-3 py-2 text-center text-sm font-semibold text-gold-ink transition hover:bg-gold-500">Use</a>
                <form method="POST" action="{{ route('admin.templates.destroy', $template) }}" onsubmit="return confirm('Delete this template?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg border border-red-400/40 px-3 py-2 text-sm text-red-300 transition hover:bg-red-400/10">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-full rounded-2xl border border-line/70 bg-night-850/70 py-12 text-center text-mist-500">No templates yet. Create your first one.</div>
    @endforelse
</div>

@if($templates->hasPages())
    <div class="mt-6">{{ $templates->links() }}</div>
@endif
@endsection
