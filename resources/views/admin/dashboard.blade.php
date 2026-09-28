@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-black text-slate-800">Admin Dashboard</h1>
    <p class="text-slate-500">Ringkasan Sistem DigiPay</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center gap-4">
        <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-2xl">
            👥
        </div>
        <div>
            <p class="text-slate-500 text-sm font-medium mb-1">Total Pengguna</p>
            <p class="text-2xl font-bold text-slate-800">{{ number_format($totalUsers, 0, ',', '.') }}</p>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center gap-4">
        <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center text-green-600 text-2xl">
            💰
        </div>
        <div>
            <p class="text-slate-500 text-sm font-medium mb-1">Total Saldo Pengguna</p>
            <p class="text-2xl font-bold text-slate-800">Rp {{ number_format($totalBalance, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center gap-4">
        <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 text-2xl">
            🔄
        </div>
        <div>
            <p class="text-slate-500 text-sm font-medium mb-1">Total Transaksi</p>
            <p class="text-2xl font-bold text-slate-800">{{ number_format($totalTransactions, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-5 border-b border-slate-100">
        <h3 class="font-bold text-slate-800">10 Transaksi Terakhir (Semua User)</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-sm border-b border-slate-100">
                    <th class="py-3 px-4 font-semibold">Waktu</th>
                    <th class="py-3 px-4 font-semibold">Pengguna</th>
                    <th class="py-3 px-4 font-semibold">Jenis</th>
                    <th class="py-3 px-4 font-semibold">Nominal</th>
                    <th class="py-3 px-4 font-semibold">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $trx)
                <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                    <td class="py-3 px-4 text-sm text-slate-600">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                    <td class="py-3 px-4">
                        <p class="text-sm font-medium text-slate-800">{{ $trx->user->name }}</p>
                        <p class="text-xs text-slate-400">{{ $trx->user->email }}</p>
                    </td>
                    <td class="py-3 px-4">
                        <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                            {{ $trx->type_icon }} {{ $trx->type_label }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-sm font-bold text-slate-700">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                    <td class="py-3 px-4">
                        <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-700 font-medium">{{ $trx->status }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 text-center text-slate-400 font-medium">Belum ada transaksi di sistem.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
