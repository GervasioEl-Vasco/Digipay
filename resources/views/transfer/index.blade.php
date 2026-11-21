@extends('layouts.app')
@section('title', 'Transfer')
@section('content')

<div class="max-w-lg mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Transfer Saldo</h1>
        <p class="text-slate-500">Kirim saldo ke pengguna DigiPay lainnya</p>
    </div>

    <div class="bg-blue-600 text-white rounded-lg p-5 mb-6 shadow-sm">
        <p class="text-blue-100 text-sm">Saldo Anda</p>
        <p class="text-3xl font-bold">{{ Auth::user()->balance_formatted }}</p>
    </div>

    <div class="bg-white rounded-lg border border-slate-200 p-6">
        {{-- Step 1: Cari penerima --}}
        <div id="step-1">
            <p class="font-semibold text-slate-700 mb-4">1. Masukkan No. HP Penerima</p>
            <div class="flex gap-2 mb-3">
                <input type="text" id="search-phone"
                       class="flex-1 border border-slate-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                       placeholder="08xxxxxxxxxx">
                <button onclick="cariUser()"
                        class="px-5 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
                    Cari
                </button>
            </div>
            <div id="user-result" class="hidden"></div>
        </div>

        {{-- Step 2: Form Transfer --}}
        <form id="transfer-form" action="{{ route('transfer.store') }}" method="POST" class="hidden mt-5 border-t border-slate-200 pt-5">
            @csrf
            <input type="hidden" name="target_phone" id="target-phone">

            <div id="user-card" class="flex items-center gap-3 p-4 bg-blue-50 border border-blue-200 rounded-lg mb-5">
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nominal Transfer</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 font-medium">Rp</span>
                        <input type="number" name="amount" min="1000" max="10000000" required
                               class="w-full border border-slate-200 rounded-lg pl-10 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                               placeholder="Minimal Rp 1.000">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Catatan (opsional)</label>
                    <input type="text" name="description" maxlength="100"
                           class="w-full border border-slate-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                           placeholder="Contoh: Bayar makan siang">
                </div>
                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                    Kirim Sekarang
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
async function cariUser() {
    const phone = document.getElementById('search-phone').value.trim();
    const resultDiv = document.getElementById('user-result');
    const formDiv = document.getElementById('transfer-form');

    if (!phone) { alert('Masukkan nomor HP dulu!'); return; }

    resultDiv.classList.remove('hidden');
    resultDiv.innerHTML = '<p class="text-slate-400 text-sm">Mencari...</p>';

    try {
        const res = await fetch('{{ route("transfer.find-user") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ phone })
        });

        if (!res.ok) {
            resultDiv.innerHTML = '<p class="text-red-500 text-sm font-medium">Pengguna tidak ditemukan. Periksa nomor HP.</p>';
            formDiv.classList.add('hidden');
            return;
        }

        const user = await res.json();
        resultDiv.innerHTML = `<p class="text-green-600 text-sm font-medium">Pengguna ditemukan!</p>`;
        document.getElementById('target-phone').value = phone;
        document.getElementById('user-card').innerHTML = `
            <div class="w-10 h-10 bg-blue-200 rounded-full flex items-center justify-center font-bold text-blue-800 text-lg">
                ${user.name.charAt(0).toUpperCase()}
            </div>
            <div>
                <p class="font-semibold text-slate-800">${user.name}</p>
                <p class="text-slate-500 text-sm">${user.phone}</p>
            </div>
        `;
        formDiv.classList.remove('hidden');
    } catch (e) {
        resultDiv.innerHTML = '<p class="text-red-500 text-sm">Terjadi kesalahan. Coba lagi.</p>';
    }
}

document.getElementById('search-phone').addEventListener('keypress', (e) => {
    if (e.key === 'Enter') { e.preventDefault(); cariUser(); }
});
</script>
@endpush
@endsection
