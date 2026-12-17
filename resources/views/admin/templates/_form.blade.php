@if($errors->any())
    <div class="mb-5 rounded-lg border border-red-400/30 bg-red-400/10 px-4 py-3 text-sm text-red-300">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ $action }}" class="space-y-5">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="name" class="mb-1.5 block text-sm font-medium text-mist-300">Template name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $template?->name) }}" required placeholder="e.g. Monthly Statement"
               class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
    </div>

    <div>
        <label for="subject" class="mb-1.5 block text-sm font-medium text-mist-300">Email subject</label>
        <input id="subject" name="subject" type="text" value="{{ old('subject', $template?->subject) }}" required placeholder="e.g. Your @{{fund_name}} statement"
               class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">
    </div>

    <div>
        <label for="body" class="mb-1.5 block text-sm font-medium text-mist-300">Email body</label>
        <textarea id="body" name="body" rows="12" required
                  class="w-full rounded-lg border border-line bg-night-900 px-4 py-2.5 font-mono text-sm text-ivory outline-none transition focus:border-gold-400/60 focus:ring-2 focus:ring-gold-400/20">{{ old('body', $template?->body) }}</textarea>
        <p class="mt-1.5 text-xs text-mist-500">Plain text is fine, line breaks are preserved. Basic HTML is also supported.</p>
    </div>

    <label class="flex items-center gap-2.5 text-sm text-mist-300">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $template?->is_active ?? true) ? 'checked' : '' }}
               class="rounded border-line bg-night-900 text-gold-600 focus:ring-gold-400/30">
        Active (available when composing emails)
    </label>

    <div class="flex gap-3 pt-2">
        <a href="{{ route('admin.templates.index') }}" class="flex-1 rounded-lg border border-line py-3 text-center text-sm font-medium text-mist-300 transition hover:text-ivory">Cancel</a>
        <button type="submit" class="flex-1 rounded-lg bg-gold-400 py-3 font-semibold text-gold-ink transition hover:bg-gold-500">Save Template</button>
    </div>
</form>
