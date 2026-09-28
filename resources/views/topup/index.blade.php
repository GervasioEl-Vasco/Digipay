@extends('layouts.app')
@section('title', 'Top Up')
@section('content')

<div class="max-w-lg mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-black text-slate-800">Top Up Saldo</h1>
        <p class="text-slate-500">Tambah saldo DigiPay kamu sekarang</p>
    </div>

    {{-- Saldo Sekarang --}}
    <div class="bg-gradient-to-r from-blue-800 to-blue-600 text-white rounded-2xl p-5 mb-6 shadow-lg">
        <p class="text-blue-200 text-sm">Saldo Saat Ini</p>
        <p class="text-3xl font-black">{{ Auth::user()->balance_formatted }}</p>
    </div>

    <form action="{{ route('topup.store') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        @csrf
        <p class="font-semibold text-slate-700 mb-4">Pilih Nominal</p>

        <div class="grid grid-cols-3 gap-3 mb-5">
            @foreach([10000, 20000, 50000, 100000, 200000, 500000] as $nominal)
            <label class="cursor-pointer">
                <input type="radio" name="amount" value="{{ $nominal }}" class="sr-only peer" required>
                <div class="border-2 border-slate-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 rounded-xl p-3 text-center text-sm font-semibold transition-all hover:border-blue-300">
                    Rp {{ number_format($nominal, 0, ',', '.') }}
                </div>
            </label>
            @endforeach
        </div>

        <div class="mb-5">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Atau masukkan nominal lain</label>
            <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 font-medium">Rp</span>
                <input type="number" name="amount" min="10000" max="10000000" step="1000"
                       class="w-full border border-slate-200 rounded-xl pl-10 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                       placeholder="Minimal Rp 10.000">
            </div>
        </div>

        <button type="submit"
                class="w-full bg-blue-800 hover:bg-blue-900 text-white font-bold py-4 rounded-xl transition text-lg shadow-lg">
            💰 Top Up Sekarang
        </button>
    </form>
</div>

@endsection
