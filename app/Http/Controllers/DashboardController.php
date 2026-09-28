<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $recentTransactions = Transaction::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $totalTopup    = Transaction::where('user_id', $user->id)->where('type', 'topup')->sum('amount');
        $totalTransferOut = Transaction::where('user_id', $user->id)->where('type', 'transfer_out')->sum('amount');
        $totalPayment  = Transaction::where('user_id', $user->id)->where('type', 'payment')->sum('amount');

        return view('dashboard', compact('user', 'recentTransactions', 'totalTopup', 'totalTransferOut', 'totalPayment'));
    }
}
