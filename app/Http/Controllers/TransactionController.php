<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Support\Currency;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Show the deposit / withdrawal request form.
     */
    public function create(Request $request): View
    {
        return view('transactions.create', ['user' => $request->user()]);
    }

    /**
     * Store a new pending deposit or withdrawal request.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:deposit,withdrawal'],
            'amount' => ['required', 'numeric', 'min:1', 'max:999999999'],
            'payment_method' => ['required', 'in:bank_transfer,pix'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $user = $request->user();

        // Members enter amounts in their display currency; the ledger is USD-based.
        $usdAmount = round((float) $validated['amount'] / Currency::rate(Currency::forUser($user)), 2);

        if ($validated['type'] === Transaction::TYPE_WITHDRAWAL
            && (float) $user->balance < $usdAmount) {
            return back()->withErrors([
                'amount' => __('Insufficient balance for this withdrawal request.'),
            ])->withInput();
        }

        Transaction::recordPending(
            $user,
            $validated['type'],
            (string) $usdAmount,
            $validated['note'] ?? null,
            $validated['payment_method'],
        );

        return redirect()->route('transactions.index')
            ->with('status', __(':type request submitted for review.', ['type' => __(ucfirst($validated['type']))]));
    }

    /**
     * Show the member's transaction history.
     */
    public function index(Request $request): View
    {
        $transactions = $request->user()
            ->transactions()
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('transactions.index', ['transactions' => $transactions]);
    }
}
