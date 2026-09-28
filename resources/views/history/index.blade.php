@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('content')

<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-black text-slate-800">Riwayat Transaksi</h1>
        <p class="text-slate-500">Semua aktivitas transaksimu</p>
    </div>

    {{-- Filter --}}
    <div class="flex gap-2 mb-5 overflow-x-auto pb-1">
        @foreach(['' => 'Semua', 'topup' => 'Top Up', 'transfer_out' => 'Transfer Keluar', 'transfer_in' => 'Transfer Masuk', 'payment' => 'Pembayaran'] as $val => $label)
        <a href="{{ route('history', $val ? ['type' => $val] : []) }}"
           class="flex-shrink-0 px-4 py-2 rounded-full text-sm font-medium transition
                  {{ request('type') === $val || (request('type') === null && $val === '') ? 'bg-blue-800 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:border-blue-300' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    {{-- Transactions --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100">
        @forelse($transactions as $trx)
        <div class="flex items-center gap-4 p-4 border-b border-slate-50 last:border-0">
            <div class="w-11 h-11 bg-slate-100 rounded-full flex items-center justify-center text-xl flex-shrink-0">
                {{ $trx->type_icon }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-slate-800 truncate">{{ $trx->type_label }}</p>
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
            <p class="text-5xl mb-3">📭</p>
            <p class="font-bold">Belum ada transaksi</p>
            <p class="text-sm">Mulai bertransaksi sekarang!</p>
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
