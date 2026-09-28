<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalBalance = User::where('role', 'user')->sum('balance');
        $totalTransactions = Transaction::count();
        
        $recentTransactions = Transaction::with(['user', 'targetUser'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalBalance', 'totalTransactions', 'recentTransactions'
        ));
    }
}
