<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransferController extends Controller
{
    public function index()
    {
        return view('transfer.index');
    }

    public function findUser(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'string'],
        ]);

        $target = User::where('phone', $request->phone)
            ->where('id', '!=', Auth::id())
            ->first(['id', 'name', 'phone']);

        if (!$target) {
            return response()->json(['error' => 'Pengguna tidak ditemukan'], 404);
        }

        return response()->json($target);
    }

    public function store(Request $request)
    {
        $request->validate([
            'target_phone' => ['required', 'string'],
            'amount'       => ['required', 'integer', 'min:1000', 'max:10000000'],
            'description'  => ['nullable', 'string', 'max:100'],
        ]);

        $sender = Auth::user();
        $target = User::where('phone', $request->target_phone)
            ->where('id', '!=', $sender->id)
            ->firstOrFail();

        if ($sender->balance < $request->amount) {
            return back()->withErrors(['amount' => 'Saldo tidak mencukupi.'])->withInput();
        }

        $ref = Transaction::generateRef();

        DB::transaction(function () use ($sender, $target, $request, $ref) {
            $sender->decrement('balance', $request->amount);
            $target->increment('balance', $request->amount);

            $desc = $request->description ?: 'Transfer ke ' . $target->name;

            Transaction::create([
                'user_id'          => $sender->id,
                'type'             => 'transfer_out',
                'amount'           => $request->amount,
                'description'      => $desc,
                'target_user_id'   => $target->id,
                'reference_number' => $ref . '_OUT',
                'status'           => 'success',
            ]);

            Transaction::create([
                'user_id'          => $target->id,
                'type'             => 'transfer_in',
                'amount'           => $request->amount,
                'description'      => 'Transfer dari ' . $sender->name,
                'target_user_id'   => $sender->id,
                'reference_number' => $ref . '_IN',
                'status'           => 'success',
            ]);
        });

        \Illuminate\Support\Facades\Cache::forget("user_{$sender->id}_dashboard_stats");
        \Illuminate\Support\Facades\Cache::forget("user_{$target->id}_dashboard_stats");

        return redirect()->route('dashboard')
            ->with('success', 'Transfer Rp ' . number_format($request->amount, 0, ',', '.') . ' ke ' . $target->name . ' berhasil');
    }
}
