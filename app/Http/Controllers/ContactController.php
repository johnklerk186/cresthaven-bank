<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Show the contact page.
     */
    public function create(): View
    {
        return view('pages.contact');
    }

    /**
     * Send a contact message to the fund administrators.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $recipients = Admin::query()->pluck('email');

        if ($recipients->isNotEmpty()) {
            Mail::to($recipients->all())->send(new ContactMessageMail(
                senderName: $validated['name'],
                senderEmail: $validated['email'],
                subjectLine: $validated['subject'],
                messageBody: $validated['message'],
            ));
        }

        return redirect()->route('contact')
            ->with('status', 'Thank you — your message has been sent to the fund team. We will get back to you shortly.');
    }
}
