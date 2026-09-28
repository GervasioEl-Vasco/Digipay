@extends('layouts.app')
@section('title', 'Bayar Tagihan')
@section('content')

<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-black text-slate-800">Bayar Tagihan</h1>
        <p class="text-slate-500">Pilih tagihan yang ingin dibayar</p>
    </div>

    <div class="bg-gradient-to-r from-blue-800 to-blue-600 text-white rounded-2xl p-5 mb-6 shadow-lg">
        <p class="text-blue-200 text-sm">Saldo Kamu</p>
        <p class="text-3xl font-black">{{ Auth::user()->balance_formatted }}</p>
    </div>

    @foreach($bills as $category => $items)
    <div class="mb-6">
        <h3 class="font-bold text-slate-600 text-sm uppercase tracking-wider mb-3 px-1">
            {{ $items->first()->category_icon }} {{ $category }}
        </h3>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 divide-y divide-slate-50">
            @foreach($items as $bill)
            <form action="{{ route('payment.store') }}" method="POST"
                  onsubmit="return confirm('Bayar {{ $bill->name }} sebesar {{ $bill->amount_formatted }}?')">
                @csrf
                <input type="hidden" name="bill_id" value="{{ $bill->id }}">
                <div class="flex items-center gap-4 p-4">
                    <div class="w-10 h-10 bg-orange-50 rounded-full flex items-center justify-center text-xl flex-shrink-0">
                        {{ $bill->category_icon }}
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-slate-800">{{ $bill->name }}</p>
                        <p class="text-xs text-slate-400">No. Akun: {{ $bill->account_number }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-slate-800 mb-1">{{ $bill->amount_formatted }}</p>
                        <button type="submit"
                                class="text-xs bg-blue-800 text-white px-3 py-1.5 rounded-lg hover:bg-blue-900 transition font-medium">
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
    <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-slate-100">
        <p class="text-5xl mb-3">📭</p>
        <p class="font-bold text-slate-700">Belum Ada Tagihan</p>
        <p class="text-slate-400 text-sm">Data tagihan akan muncul di sini</p>
    </div>
    @endif
</div>

@endsection
