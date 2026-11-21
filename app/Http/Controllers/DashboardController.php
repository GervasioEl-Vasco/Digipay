<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;

        $recentTransactions = Transaction::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        // Optimasi Kinerja ISO 25010: Cache agregasi saldo & mutasi selama 60 detik
        $stats = Cache::remember("user_{$userId}_dashboard_stats", 60, function () use ($userId) {
            return [
                'topup'       => (float) Transaction::where('user_id', $userId)->where('type', 'topup')->sum('amount'),
                'transferOut' => (float) Transaction::where('user_id', $userId)->where('type', 'transfer_out')->sum('amount'),
                'payment'     => (float) Transaction::where('user_id', $userId)->where('type', 'payment')->sum('amount'),
            ];
        });

        $totalTopup       = $stats['topup'];
        $totalTransferOut = $stats['transferOut'];
        $totalPayment     = $stats['payment'];

        return view('dashboard', compact('user', 'recentTransactions', 'totalTopup', 'totalTransferOut', 'totalPayment'));
    }
}
