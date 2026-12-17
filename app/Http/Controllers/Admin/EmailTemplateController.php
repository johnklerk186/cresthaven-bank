<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailTemplateController extends Controller
{
    /**
     * List all email templates.
     */
    public function index(): View
    {
        $templates = EmailTemplate::withCount('emailLogs')->latest()->paginate(15);

        return view('admin.templates.index', compact('templates'));
    }

    /**
     * Show the create template form.
     */
    public function create(): View
    {
        return view('admin.templates.create');
    }

    /**
     * Store a new email template.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTemplate($request);

        EmailTemplate::create($validated);

        return redirect()->route('admin.templates.index')
            ->with('status', 'Email template created.');
    }

    /**
     * Show the edit template form.
     */
    public function edit(EmailTemplate $template): View
    {
        return view('admin.templates.edit', ['template' => $template]);
    }

    /**
     * Update an email template.
     */
    public function update(Request $request, EmailTemplate $template): RedirectResponse
    {
        $validated = $this->validateTemplate($request);

        $template->update($validated);

        return redirect()->route('admin.templates.index')
            ->with('status', 'Email template updated.');
    }

    /**
     * Delete an email template.
     */
    public function destroy(EmailTemplate $template): RedirectResponse
    {
        $template->delete();

        return redirect()->route('admin.templates.index')
            ->with('status', 'Email template deleted.');
    }

    /**
     * @return array{name: string, subject: string, body: string, is_active: bool}
     */
    private function validateTemplate(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
