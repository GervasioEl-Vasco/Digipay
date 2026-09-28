@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

{{-- Saldo Card --}}
<div class="relative overflow-hidden rounded-3xl p-6 mb-6 text-white shadow-xl"
     style="background:linear-gradient(135deg,#1e40af,#1d4ed8,#2563eb)">
    <div class="absolute top-0 right-0 w-48 h-48 bg-white/5 rounded-full -translate-y-12 translate-x-12"></div>
    <div class="absolute bottom-0 left-0 w-32 h-32 bg-white/5 rounded-full translate-y-8 -translate-x-8"></div>
    <div class="relative z-10">
        <p class="text-blue-200 text-sm font-medium mb-1">Saldo Kamu</p>
        <p class="text-4xl font-black mb-4">{{ $user->balance_formatted }}</p>
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 bg-white/15 rounded-full px-3 py-1.5 text-sm">
                <span>👤</span>
                <span class="font-medium">{{ $user->name }}</span>
            </div>
            <div class="flex items-center gap-2 bg-white/15 rounded-full px-3 py-1.5 text-sm">
                <span>📱</span>
                <span>{{ $user->phone ?? 'Belum diisi' }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="grid grid-cols-4 gap-3 mb-6">
    @foreach([
        ['topup',    '💰', 'Top Up',   'bg-green-50 text-green-700'],
        ['transfer', '📤', 'Transfer', 'bg-blue-50 text-blue-700'],
        ['payment',  '🧾', 'Tagihan',  'bg-orange-50 text-orange-700'],
        ['history',  '📋', 'Riwayat',  'bg-purple-50 text-purple-700'],
    ] as [$route, $icon, $label, $cls])
    <a href="{{ route($route) }}"
       class="flex flex-col items-center gap-2 p-4 {{ $cls }} rounded-2xl card-hover text-center">
        <span class="text-2xl">{{ $icon }}</span>
        <span class="text-xs font-semibold">{{ $label }}</span>
    </a>
    @endforeach
</div>

{{-- Stats --}}
<div class="grid grid-cols-3 gap-3 mb-6">
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100">
        <p class="text-xs text-slate-500 mb-1">Total Top Up</p>
        <p class="font-bold text-slate-800 text-sm">Rp {{ number_format($totalTopup, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100">
        <p class="text-xs text-slate-500 mb-1">Total Transfer</p>
        <p class="font-bold text-slate-800 text-sm">Rp {{ number_format($totalTransferOut, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100">
        <p class="text-xs text-slate-500 mb-1">Total Bayar</p>
        <p class="font-bold text-slate-800 text-sm">Rp {{ number_format($totalPayment, 0, ',', '.') }}</p>
    </div>
</div>

{{-- Recent Transactions --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-100">
    <div class="flex items-center justify-between p-5 border-b border-slate-100">
        <h3 class="font-bold text-slate-800">Transaksi Terbaru</h3>
        <a href="{{ route('history') }}" class="text-blue-600 text-sm font-medium hover:underline">Lihat semua →</a>
    </div>
    @forelse($recentTransactions as $trx)
        <div class="flex items-center gap-4 p-4 border-b border-slate-50 last:border-0">
            <div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-lg flex-shrink-0">
                {{ $trx->type_icon }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-slate-800 text-sm truncate">{{ $trx->type_label }}</p>
                <p class="text-xs text-slate-400 truncate">{{ $trx->description }}</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-sm {{ in_array($trx->type, ['topup','transfer_in']) ? 'text-green-600' : 'text-red-500' }}">
                    {{ in_array($trx->type, ['topup','transfer_in']) ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-400">{{ $trx->created_at->diffForHumans() }}</p>
            </div>
        </div>
    @empty
        <div class="p-10 text-center text-slate-400">
            <p class="text-4xl mb-2">📭</p>
            <p class="font-medium">Belum ada transaksi</p>
            <p class="text-sm">Mulai dengan Top Up atau Transfer!</p>
        </div>
    @endforelse
</div>

@endsection
