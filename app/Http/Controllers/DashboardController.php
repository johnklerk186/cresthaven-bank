<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the member dashboard.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'total_deposited' => (float) $user->transactions()
                ->where('type', 'deposit')
                ->where('status', 'completed')
                ->sum('amount'),
            'total_withdrawn' => (float) $user->transactions()
                ->where('type', 'withdrawal')
                ->where('status', 'completed')
                ->sum('amount'),
            'pending_count' => $user->transactions()->where('status', 'pending')->count(),
        ];

        $recentTransactions = $user->transactions()
            ->latest()
            ->limit(8)
            ->get();

        return view('dashboard', compact('user', 'stats', 'recentTransactions'));
    }
}
