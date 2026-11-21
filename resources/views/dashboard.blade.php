@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

{{-- Saldo Card --}}
<div class="bg-blue-600 text-white rounded-xl p-6 mb-6 shadow-sm">
    <p class="text-blue-100 text-sm font-medium mb-1">Saldo Anda</p>
    <p class="text-3xl font-bold mb-4">{{ $user->balance_formatted }}</p>
    <div class="flex items-center gap-3">
        <div class="flex items-center gap-2 bg-white/15 rounded-lg px-3 py-1.5 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            <span class="font-medium">{{ $user->name }}</span>
        </div>
        <div class="flex items-center gap-2 bg-white/15 rounded-lg px-3 py-1.5 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
            <span>{{ $user->phone ?? 'Belum diisi' }}</span>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="grid grid-cols-4 gap-3 mb-6">
    <a href="{{ route('topup') }}"
       class="flex flex-col items-center gap-2 p-4 bg-white border border-slate-200 rounded-lg hover:border-blue-300 transition text-center">
        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span class="text-xs font-semibold text-slate-700">Top Up</span>
    </a>
    <a href="{{ route('transfer') }}"
       class="flex flex-col items-center gap-2 p-4 bg-white border border-slate-200 rounded-lg hover:border-blue-300 transition text-center">
        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
        <span class="text-xs font-semibold text-slate-700">Transfer</span>
    </a>
    <a href="{{ route('payment') }}"
       class="flex flex-col items-center gap-2 p-4 bg-white border border-slate-200 rounded-lg hover:border-blue-300 transition text-center">
        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        <span class="text-xs font-semibold text-slate-700">Tagihan</span>
    </a>
    <a href="{{ route('history') }}"
       class="flex flex-col items-center gap-2 p-4 bg-white border border-slate-200 rounded-lg hover:border-blue-300 transition text-center">
        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span class="text-xs font-semibold text-slate-700">Riwayat</span>
    </a>
</div>

{{-- Stats --}}
<div class="grid grid-cols-3 gap-3 mb-6">
    <div class="bg-white rounded-lg p-4 border border-slate-200">
        <p class="text-xs text-slate-500 mb-1">Total Top Up</p>
        <p class="font-bold text-slate-800 text-sm">Rp {{ number_format($totalTopup, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-lg p-4 border border-slate-200">
        <p class="text-xs text-slate-500 mb-1">Total Transfer</p>
        <p class="font-bold text-slate-800 text-sm">Rp {{ number_format($totalTransferOut, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-lg p-4 border border-slate-200">
        <p class="text-xs text-slate-500 mb-1">Total Bayar</p>
        <p class="font-bold text-slate-800 text-sm">Rp {{ number_format($totalPayment, 0, ',', '.') }}</p>
    </div>
</div>

{{-- Recent Transactions --}}
<div class="bg-white rounded-lg border border-slate-200">
    <div class="flex items-center justify-between p-5 border-b border-slate-200">
        <h3 class="font-semibold text-slate-800">Transaksi Terbaru</h3>
        <a href="{{ route('history') }}" class="text-blue-600 text-sm font-medium hover:underline">Lihat semua</a>
    </div>
    @forelse($recentTransactions as $trx)
        <div class="flex items-center gap-4 p-4 border-b border-slate-100 last:border-0">
            <div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center flex-shrink-0">
                @if($trx->type === 'topup')
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                @elseif($trx->type === 'transfer_in')
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                @elseif($trx->type === 'transfer_out')
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                @else
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-medium text-slate-800 text-sm truncate">{{ $trx->type_label }}</p>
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
            <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <p class="font-medium text-slate-500">Belum ada transaksi</p>
            <p class="text-sm">Mulai dengan Top Up atau Transfer</p>
        </div>
    @endforelse
</div>

@endsection
