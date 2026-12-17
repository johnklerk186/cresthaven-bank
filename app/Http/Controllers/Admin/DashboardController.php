<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function index(): View
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('status', User::STATUS_ACTIVE)->count(),
            'suspended_users' => User::where('status', User::STATUS_SUSPENDED)->count(),
            'total_balance' => (float) User::sum('balance'),
            'pending_transactions' => Transaction::where('status', Transaction::STATUS_PENDING)->count(),
            'completed_today' => Transaction::where('status', Transaction::STATUS_COMPLETED)
                ->whereDate('created_at', today())
                ->count(),
            'deposited_today' => (float) Transaction::where('status', Transaction::STATUS_COMPLETED)
                ->where('type', Transaction::TYPE_DEPOSIT)
                ->whereDate('created_at', today())
                ->sum('amount'),
            'withdrawn_today' => (float) Transaction::where('status', Transaction::STATUS_COMPLETED)
                ->where('type', Transaction::TYPE_WITHDRAWAL)
                ->whereDate('created_at', today())
                ->sum('amount'),
        ];

        $recentTransactions = Transaction::with('user')
            ->latest()
            ->limit(10)
            ->get();

        $recentUsers = User::latest()->limit(6)->get();

        return view('admin.dashboard', compact('stats', 'recentTransactions', 'recentUsers'));
    }
}
