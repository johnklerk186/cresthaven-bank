@extends('layouts.admin')

@section('title', 'Sent Emails · Admin')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h1 class="text-2xl font-bold">Sent Emails</h1>
        <p class="mt-1 text-sm text-mist-500">{{ $logs->total() }} email(s) delivered</p>
    </div>
    <a href="{{ route('admin.emails.compose') }}" class="rounded-lg bg-gold-400 px-4 py-2.5 text-sm font-semibold text-gold-ink transition hover:bg-gold-500">Compose Email</a>
</div>

<div class="overflow-hidden rounded-2xl border border-line/70 bg-night-850/70">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line/60 text-left text-xs tracking-wider text-mist-500 uppercase">
                    <th class="px-6 py-3 font-medium">Recipient</th>
                    <th class="px-6 py-3 font-medium">Subject</th>
                    <th class="px-6 py-3 font-medium">Template</th>
                    <th class="px-6 py-3 font-medium">Sent</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line/40">
                @forelse($logs as $log)
                    <tr class="align-top transition hover:bg-night-800/50">
                        <td class="px-6 py-3.5">
                            <div class="font-medium">{{ $log->user?->name ?? 'N/A' }}</div>
                            <div class="text-xs text-mist-500">{{ $log->recipient }}</div>
                        </td>
                        <td class="max-w-md px-6 py-3.5">
                            <div class="font-medium">{{ $log->subject }}</div>
                            <details class="mt-1">
                                <summary class="cursor-pointer text-xs text-gold-600 hover:text-gold-600">View body</summary>
                                <div class="mt-2 whitespace-pre-line rounded-lg bg-night-900 p-3 text-xs text-mist-300">{{ $log->body }}</div>
                            </details>
                        </td>
                        <td class="px-6 py-3.5 text-mist-500">{{ $log->emailTemplate?->name ?? 'N/A' }}</td>
                        <td class="whitespace-nowrap px-6 py-3.5 text-mist-500">{{ $log->created_at->format('M j, Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-10 text-center text-mist-500">No emails sent yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
        <div class="border-t border-line/60 px-6 py-4">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
