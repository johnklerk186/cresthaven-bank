<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BalanceChangedMail;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * List all transactions across members.
     */
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $type = $request->string('type')->toString();

        $transactions = Transaction::with(['user', 'admin'])
            ->when(in_array($status, [Transaction::STATUS_PENDING, Transaction::STATUS_COMPLETED, Transaction::STATUS_REJECTED], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when(in_array($type, [Transaction::TYPE_DEPOSIT, Transaction::TYPE_WITHDRAWAL], true), function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.transactions.index', compact('transactions', 'status', 'type'));
    }

    /**
     * Approve a pending transaction and apply it to the member's balance.
     */
    public function approve(Request $request, Transaction $transaction): RedirectResponse
    {
        $transaction->loadMissing('user');

        $completed = $transaction->complete($request->user('admin')->id);

        Mail::to($completed->user->email)->send(new BalanceChangedMail($completed->user, $completed));

        return back()->with('status', 'Transaction '.$completed->reference.' approved and balance updated.');
    }

    /**
     * Reject a pending transaction.
     */
    public function reject(Transaction $transaction): RedirectResponse
    {
        $transaction->reject();

        return back()->with('status', 'Transaction '.$transaction->reference.' rejected.');
    }
}
