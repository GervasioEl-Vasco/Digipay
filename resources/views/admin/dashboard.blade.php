@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Admin Dashboard</h1>
    <p class="text-slate-500">Ringkasan Sistem DigiPay</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg p-6 border border-slate-200 flex items-center gap-4">
        <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
        </div>
        <div>
            <p class="text-slate-500 text-sm font-medium mb-1">Total Pengguna</p>
            <p class="text-2xl font-bold text-slate-800">{{ number_format($totalUsers, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg p-6 border border-slate-200 flex items-center gap-4">
        <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
            <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <div>
            <p class="text-slate-500 text-sm font-medium mb-1">Total Saldo Pengguna</p>
            <p class="text-2xl font-bold text-slate-800">Rp {{ number_format($totalBalance, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg p-6 border border-slate-200 flex items-center gap-4">
        <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center">
            <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
        </div>
        <div>
            <p class="text-slate-500 text-sm font-medium mb-1">Total Transaksi</p>
            <p class="text-2xl font-bold text-slate-800">{{ number_format($totalTransactions, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
    <div class="p-5 border-b border-slate-200">
        <h3 class="font-semibold text-slate-800">10 Transaksi Terakhir (Semua User)</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-sm border-b border-slate-200">
                    <th class="py-3 px-4 font-medium">Waktu</th>
                    <th class="py-3 px-4 font-medium">Pengguna</th>
                    <th class="py-3 px-4 font-medium">Jenis</th>
                    <th class="py-3 px-4 font-medium">Nominal</th>
                    <th class="py-3 px-4 font-medium">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $trx)
                <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                    <td class="py-3 px-4 text-sm text-slate-600">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                    <td class="py-3 px-4">
                        <p class="text-sm font-medium text-slate-800">{{ $trx->user->name }}</p>
                        <p class="text-xs text-slate-400">{{ $trx->user->email }}</p>
                    </td>
                    <td class="py-3 px-4">
                        <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                            {{ $trx->type_label }}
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
