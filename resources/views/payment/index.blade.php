@extends('layouts.app')
@section('title', 'Bayar Tagihan')
@section('content')

<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Bayar Tagihan</h1>
        <p class="text-slate-500">Pilih tagihan yang ingin dibayar</p>
    </div>

    <div class="bg-blue-600 text-white rounded-lg p-5 mb-6 shadow-sm">
        <p class="text-blue-100 text-sm">Saldo Anda</p>
        <p class="text-3xl font-bold">{{ Auth::user()->balance_formatted }}</p>
    </div>

    @foreach($bills as $category => $items)
    <div class="mb-6">
        <h3 class="font-semibold text-slate-600 text-sm uppercase tracking-wider mb-3 px-1">
            {{ $category }}
        </h3>
        <div class="bg-white rounded-lg border border-slate-200 divide-y divide-slate-100">
            @foreach($items as $bill)
            <form action="{{ route('payment.store') }}" method="POST"
                  onsubmit="return confirm('Bayar {{ $bill->name }} sebesar {{ $bill->amount_formatted }}?')">
                @csrf
                <input type="hidden" name="bill_id" value="{{ $bill->id }}">
                <div class="flex items-center gap-4 p-4">
                    <div class="w-10 h-10 bg-orange-50 rounded-full flex items-center justify-center flex-shrink-0">
                        @if($bill->category_icon === 'pln')
                            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        @elseif($bill->category_icon === 'bpjs')
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        @elseif($bill->category_icon === 'pulsa')
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        @elseif($bill->category_icon === 'pdam')
                            <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                        @elseif($bill->category_icon === 'internet')
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                        @else
                            <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        @endif
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-slate-800">{{ $bill->name }}</p>
                        <p class="text-xs text-slate-400">No. Akun: {{ $bill->account_number }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-slate-800 mb-1">{{ $bill->amount_formatted }}</p>
                        <button type="submit"
                                class="text-xs bg-blue-600 text-white px-3 py-1.5 rounded hover:bg-blue-700 transition font-medium">
                            Bayar
                        </button>
                    </div>
                </div>
            </form>
            @endforeach
        </div>
    </div>
    @endforeach

    @if($bills->isEmpty())
    <div class="bg-white rounded-lg p-12 text-center border border-slate-200">
        <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        <p class="font-medium text-slate-500">Belum Ada Tagihan</p>
        <p class="text-slate-400 text-sm">Data tagihan akan muncul di sini</p>
    </div>
    @endif
</div>

@endsection
