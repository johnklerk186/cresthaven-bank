<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BalanceChangedMail;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * List all member accounts.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, [User::STATUS_ACTIVE, User::STATUS_SUSPENDED], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->withSum([
                'transactions as total_deposits' => fn ($q) => $q
                    ->where('type', Transaction::TYPE_DEPOSIT)
                    ->where('status', Transaction::STATUS_COMPLETED),
            ], 'amount')
            ->withSum([
                'transactions as total_withdrawals' => fn ($q) => $q
                    ->where('type', Transaction::TYPE_WITHDRAWAL)
                    ->where('status', Transaction::STATUS_COMPLETED),
            ], 'amount')
            ->withCount([
                'transactions as pending_count' => fn ($q) => $q->where('status', Transaction::STATUS_PENDING),
            ])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'status'));
    }

    /**
     * Show the create member form.
     */
    public function create(): View
    {
        return view('admin.users.create');
    }

    /**
     * Store a new member account.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'status' => ['required', 'in:active,suspended'],
            'opening_balance' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'balance' => 0,
            'status' => $validated['status'],
        ]);

        $openingBalance = (float) ($validated['opening_balance'] ?? 0);

        if ($openingBalance > 0) {
            $transaction = Transaction::recordCompleted(
                $user,
                Transaction::TYPE_DEPOSIT,
                (string) $validated['opening_balance'],
                $request->user('admin')->id,
                'Opening balance set by administrator',
            );

            Mail::to($user->email)->send(new BalanceChangedMail($user, $transaction));
        }

        return redirect()->route('admin.users.show', $user)
            ->with('status', 'Member account created successfully.');
    }

    /**
     * Show a member account detail page.
     */
    public function show(User $user): View
    {
        $user->loadSum([
            'transactions as total_deposits' => fn ($q) => $q
                ->where('type', Transaction::TYPE_DEPOSIT)
                ->where('status', Transaction::STATUS_COMPLETED),
        ], 'amount');

        $user->loadSum([
            'transactions as total_withdrawals' => fn ($q) => $q
                ->where('type', Transaction::TYPE_WITHDRAWAL)
                ->where('status', Transaction::STATUS_COMPLETED),
        ], 'amount');

        $transactions = $user->transactions()->with('admin')->latest()->paginate(10);
        $emailLogs = $user->emailLogs()->latest()->limit(10)->get();

        return view('admin.users.show', compact('user', 'transactions', 'emailLogs'));
    }

    /**
     * Show the edit member form.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update a member account.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class.','.$user->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:active,suspended'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'status' => $validated['status'],
        ]);

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.users.show', $user)
            ->with('status', 'Member account updated successfully.');
    }

    /**
     * Delete a member account.
     */
    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('status', 'Member account deleted.');
    }

    /**
     * Deposit to or withdraw from a member's balance.
     */
    public function adjustBalance(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:deposit,withdrawal'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999'],
            'payment_method' => ['nullable', 'in:bank_transfer,pix'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $transaction = Transaction::recordCompleted(
            $user,
            $validated['type'],
            (string) $validated['amount'],
            $request->user('admin')->id,
            $validated['note'] ?? null,
            paymentMethod: $validated['payment_method'] ?? Transaction::PAYMENT_BANK_TRANSFER,
        );

        Mail::to($user->email)->send(new BalanceChangedMail($user->fresh(), $transaction));

        return back()->with('status', ucfirst($validated['type']).' of $'.number_format((float) $validated['amount'], 2).' applied to '.$user->name.'.');
    }

    /**
     * Toggle a member's active / suspended status.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        $user->status = $user->isSuspended() ? User::STATUS_ACTIVE : User::STATUS_SUSPENDED;
        $user->save();

        return back()->with('status', $user->name.' is now '.($user->isActive() ? 'active' : 'suspended').'.');
    }
}
