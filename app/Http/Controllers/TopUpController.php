<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TopUpController extends Controller
{
    public function index()
    {
        return view('topup.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => ['required', 'integer', 'min:10000', 'max:10000000'],
        ]);

        $user = Auth::user();

        DB::transaction(function () use ($user, $request) {
            $user->increment('balance', $request->amount);

            Transaction::create([
                'user_id'          => $user->id,
                'type'             => 'topup',
                'amount'           => $request->amount,
                'description'      => 'Top Up Saldo DigiPay',
                'reference_number' => Transaction::generateRef(),
                'status'           => 'success',
            ]);
        });

        \Illuminate\Support\Facades\Cache::forget("user_{$user->id}_dashboard_stats");

        return redirect()->route('dashboard')
            ->with('success', 'Top Up Rp ' . number_format($request->amount, 0, ',', '.') . ' berhasil');
    }
}
