<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Show the site settings page.
     */
    public function edit(): View
    {
        return view('admin.settings');
    }

    /**
     * Update public site settings (support details and PIX payment info).
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'support_phone' => ['nullable', 'string', 'max:50'],
            'support_email' => ['nullable', 'email', 'max:255'],
            'support_address' => ['nullable', 'string', 'max:255'],
            'support_hours' => ['nullable', 'string', 'max:255'],
            'pix_key' => ['nullable', 'string', 'max:255'],
            'pix_key_type' => ['nullable', 'string', 'max:50'],
            'pix_holder_name' => ['nullable', 'string', 'max:255'],
            'pix_bank' => ['nullable', 'string', 'max:255'],
            'pix_branch' => ['nullable', 'string', 'max:50'],
            'pix_account' => ['nullable', 'string', 'max:50'],
        ]);

        foreach ($validated as $field => $value) {
            Setting::set($field, $value);
        }

        return redirect()->route('admin.settings.edit')
            ->with('status', 'Site settings saved.');
    }

    /**
     * Update the signed in admin's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password:admin'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $admin = $request->user('admin');
        $admin->password = $validated['password'];
        $admin->save();

        return redirect()->route('admin.settings.edit')
            ->with('status', 'Password updated.');
    }
}
