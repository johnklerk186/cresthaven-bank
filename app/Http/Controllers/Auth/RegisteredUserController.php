<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeMail;
use App\Models\User;
use App\Support\Currency;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Account products a new member can open during sign-up.
     *
     * @return array<string, array{label: string, product: string, rate: string, description: string}>
     */
    private function accountTypes(): array
    {
        return [
            'savings' => [
                'label' => __('Savings Account'),
                'product' => __('Smart Saver'),
                'rate' => '3.50% '.__('p.a.'),
                'description' => __('Build your emergency fund and personal savings.'),
            ],
            'current' => [
                'label' => __('Current Account'),
                'product' => __('Premier Current'),
                'rate' => __('Zero').' '.__('monthly fees'),
                'description' => __('Daily transactions, business operations, and payments.'),
            ],
            'fixed_deposit' => [
                'label' => __('Fixed Deposit'),
                'product' => __('Growth Deposit'),
                'rate' => '5.75% '.__('p.a.'),
                'description' => __('Guaranteed returns on locked-in terms.'),
            ],
        ];
    }

    /**
     * Show the registration form.
     */
    public function create(): View
    {
        return view('auth.register', [
            'accountTypes' => $this->accountTypes(),
            'locales' => config('fund.locales', ['en' => 'English']),
            'currencies' => Currency::supported(),
        ]);
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['required', 'date', 'before:-18 years'],
            'country' => ['required', 'string', 'max:100'],
            'account_type' => ['required', Rule::in(array_keys($this->accountTypes()))],
            'locale' => ['nullable', Rule::in(array_keys(config('fund.locales', [])))],
            'currency' => ['nullable', Rule::in(Currency::codes())],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'date_of_birth' => $validated['date_of_birth'],
            'country' => $validated['country'],
            'account_type' => $validated['account_type'],
            'locale' => $validated['locale'] ?? $request->session()->get('locale'),
            'currency' => $validated['currency'] ?? $request->session()->get('currency'),
            'password' => Hash::make($validated['password']),
            'balance' => 0,
            'status' => User::STATUS_ACTIVE,
        ]);

        event(new Registered($user));

        Mail::to($user->email)->send(new WelcomeMail($user));

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
