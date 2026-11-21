<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index()
    {
        $bills = Bill::where('is_active', true)->get()->groupBy('category');
        return view('payment.index', compact('bills'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bill_id' => ['required', 'exists:bills,id'],
        ]);

        $user = Auth::user();
        $bill = Bill::findOrFail($request->bill_id);

        if ($user->balance < $bill->amount) {
            return back()->withErrors(['bill_id' => 'Saldo tidak mencukupi untuk membayar tagihan ini.']);
        }

        DB::transaction(function () use ($user, $bill) {
            $user->decrement('balance', $bill->amount);

            Transaction::create([
                'user_id'          => $user->id,
                'type'             => 'payment',
                'amount'           => $bill->amount,
                'description'      => 'Bayar ' . $bill->category . ' - ' . $bill->name,
                'reference_number' => Transaction::generateRef(),
                'status'           => 'success',
            ]);
        });

        \Illuminate\Support\Facades\Cache::forget("user_{$user->id}_dashboard_stats");

        return redirect()->route('dashboard')
            ->with('success', 'Pembayaran ' . $bill->name . ' sebesar ' . $bill->amount_formatted . ' berhasil');
    }
}
