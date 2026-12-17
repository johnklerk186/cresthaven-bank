<?php

namespace App\Http\Controllers;

use App\Support\Currency;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\Rule;

class LocaleController extends Controller
{
    /**
     * Update the visitor's language and currency preferences.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', Rule::in(array_keys(config('fund.locales', ['en' => 'English'])))],
            'currency' => ['required', Rule::in(Currency::codes())],
        ]);

        $request->session()->put('locale', $validated['locale']);
        $request->session()->put('currency', $validated['currency']);

        $user = $request->user();

        if ($user) {
            $user->forceFill([
                'locale' => $validated['locale'],
                'currency' => $validated['currency'],
            ])->save();
        }

        App::setLocale($validated['locale']);

        return back();
    }
}
