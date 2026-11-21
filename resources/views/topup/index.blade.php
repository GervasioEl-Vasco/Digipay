@extends('layouts.app')
@section('title', 'Top Up')
@section('content')

<div class="max-w-lg mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Top Up Saldo</h1>
        <p class="text-slate-500">Tambah saldo DigiPay sekarang</p>
    </div>

    {{-- Saldo Sekarang --}}
    <div class="bg-blue-600 text-white rounded-lg p-5 mb-6 shadow-sm">
        <p class="text-blue-100 text-sm">Saldo Saat Ini</p>
        <p class="text-3xl font-bold">{{ Auth::user()->balance_formatted }}</p>
    </div>

    <form action="{{ route('topup.store') }}" method="POST" class="bg-white rounded-lg border border-slate-200 p-6">
        @csrf
        <p class="font-semibold text-slate-700 mb-4">Pilih Nominal</p>

        <div class="grid grid-cols-3 gap-3 mb-5">
            @foreach([10000, 20000, 50000, 100000, 200000, 500000] as $nominal)
            <label class="cursor-pointer">
                <input type="radio" name="preset_amount" value="{{ $nominal }}" class="sr-only peer" onclick="document.getElementById('amount-input').value = {{ $nominal }}">
                <div class="border-2 border-slate-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 rounded-lg p-3 text-center text-sm font-semibold transition-all hover:border-blue-300">
                    Rp {{ number_format($nominal, 0, ',', '.') }}
                </div>
            </label>
            @endforeach
        </div>

        <div class="mb-5">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Atau masukkan nominal lain</label>
            <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 font-medium">Rp</span>
                <input type="number" id="amount-input" name="amount" min="10000" max="10000000" step="1000" required
                       class="w-full border border-slate-200 rounded-lg pl-10 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                       placeholder="Minimal Rp 10.000">
            </div>
        </div>

        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
            Top Up Sekarang
        </button>
    </form>
</div>

@endsection
