@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('content')

<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Riwayat Transaksi</h1>
        <p class="text-slate-500">Semua aktivitas transaksi</p>
    </div>

    {{-- Filter --}}
    <div class="flex gap-2 mb-5 overflow-x-auto pb-1">
        @foreach(['' => 'Semua', 'topup' => 'Top Up', 'transfer_out' => 'Transfer Keluar', 'transfer_in' => 'Transfer Masuk', 'payment' => 'Pembayaran'] as $val => $label)
        <a href="{{ route('history', $val ? ['type' => $val] : []) }}"
           class="flex-shrink-0 px-4 py-2 rounded-full text-sm font-medium transition
                  {{ request('type') === $val || (request('type') === null && $val === '') ? 'bg-blue-600 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:border-blue-300' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    {{-- Transactions --}}
    <div class="bg-white rounded-lg border border-slate-200">
        @forelse($transactions as $trx)
        <div class="flex items-center gap-4 p-4 border-b border-slate-100 last:border-0">
            <div class="w-11 h-11 bg-slate-100 rounded-full flex items-center justify-center flex-shrink-0">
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
                <p class="font-medium text-slate-800 truncate">{{ $trx->type_label }}</p>
                <p class="text-xs text-slate-400 truncate">{{ $trx->description }}</p>
                <p class="text-xs text-slate-300 mt-0.5">{{ $trx->created_at->format('d M Y, H:i') }}</p>
            </div>
            <div class="text-right flex-shrink-0">
                <p class="font-bold {{ in_array($trx->type, ['topup','transfer_in']) ? 'text-green-600' : 'text-red-500' }}">
                    {{ in_array($trx->type, ['topup','transfer_in']) ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                </p>
                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">{{ $trx->status }}</span>
            </div>
        </div>
        @empty
        <div class="p-12 text-center text-slate-400">
            <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <p class="font-medium text-slate-500">Belum ada transaksi</p>
            <p class="text-sm">Mulai bertransaksi sekarang</p>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($transactions->hasPages())
    <div class="mt-5 flex justify-center">
        {{ $transactions->links() }}
    </div>
    @endif
</div>

@endsection
