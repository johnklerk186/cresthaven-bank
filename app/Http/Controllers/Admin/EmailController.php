<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\CustomFundMail;
use App\Models\EmailLog;
use App\Models\EmailTemplate;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class EmailController extends Controller
{
    /**
     * Show the compose custom email form.
     */
    public function compose(Request $request): View
    {
        $templates = EmailTemplate::where('is_active', true)->latest()->get();
        $users = User::orderBy('name')->get(['id', 'name', 'email']);
        $preview = null;

        if ($request->filled('template_id')) {
            $template = $templates->firstWhere('id', (int) $request->input('template_id'));

            if ($template) {
                $previewUser = $request->filled('user_id')
                    ? User::find($request->integer('user_id'))
                    : $users->first();

                $preview = [
                    'subject' => $template->renderSubject($this->variablesFor($previewUser)),
                    'body' => $template->renderBody($this->variablesFor($previewUser)),
                ];
            }
        }

        return view('admin.emails.compose', compact('templates', 'users', 'preview'));
    }

    /**
     * Send a custom email to one member or all active members.
     */
    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email_template_id' => ['required', 'exists:email_templates,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'audience' => ['required', 'in:user,all'],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        $template = EmailTemplate::findOrFail($validated['email_template_id']);

        $recipients = $validated['audience'] === 'all'
            ? User::where('status', User::STATUS_ACTIVE)->get()
            : User::whereKey($validated['user_id'])->get();

        if ($recipients->isEmpty()) {
            return back()->withErrors(['audience' => 'No recipients matched the selected audience.'])->withInput();
        }

        $sent = 0;
        $failed = 0;

        foreach ($recipients as $recipient) {
            $variables = $this->variablesFor($recipient);
            $subject = $this->renderString($validated['subject'], $variables);
            $body = $this->renderString($validated['body'], $variables);

            try {
                Mail::to($recipient->email)->send(new CustomFundMail($subject, $body));

                EmailLog::create([
                    'user_id' => $recipient->id,
                    'email_template_id' => $template->id,
                    'recipient' => $recipient->email,
                    'subject' => $subject,
                    'body' => $body,
                ]);

                $sent++;
            } catch (\Throwable $e) {
                $failed++;
                report($e);
            }
        }

        $message = "Email sent to {$sent} recipient(s).".($failed > 0 ? " {$failed} failed." : '');

        return redirect()->route('admin.emails.logs')->with('status', $message);
    }

    /**
     * List sent custom emails.
     */
    public function logs(): View
    {
        $logs = EmailLog::with(['user', 'emailTemplate'])
            ->latest()
            ->paginate(20);

        return view('admin.emails.logs', compact('logs'));
    }

    /**
     * @return array<string, string>
     */
    private function variablesFor(?User $user): array
    {
        return [
            'name' => $user?->name ?? 'Member',
            'email' => $user?->email ?? '',
            'balance' => $user ? number_format((float) $user->balance, 2) : '0.00',
            'phone' => $user?->phone ?? '',
            'fund_name' => config('app.name'),
            'date' => now()->format('F j, Y'),
        ];
    }

    /**
     * @param  array<string, string>  $variables
     */
    private function renderString(string $content, array $variables): string
    {
        foreach ($variables as $key => $value) {
            $content = str_replace('{{'.$key.'}}', $value, $content);
        }

        return $content;
    }
}
