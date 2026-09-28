<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiPay - Masuk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="min-h-screen flex" style="background:linear-gradient(135deg,#1e3a8a 0%,#1e40af 50%,#0f172a 100%)">
    <div class="hidden lg:flex flex-1 flex-col justify-center items-center text-white p-12">
        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mb-6">
            <span class="text-blue-800 font-black text-3xl">D</span>
        </div>
        <h1 class="text-4xl font-black mb-4">DigiPay</h1>
        <p class="text-blue-200 text-lg text-center max-w-xs">Dompet digital yang aman dan mudah untuk semua kebutuhanmu</p>
        <div class="mt-12 space-y-3 w-full max-w-xs">
            @foreach(['💰 Top Up Saldo Instan','📤 Transfer Antar Pengguna','🧾 Bayar Tagihan PLN & BPJS','📋 Riwayat Transaksi Lengkap'] as $f)
            <div class="flex items-center gap-3 bg-white/10 rounded-xl px-4 py-3 text-sm">{{ $f }}</div>
            @endforeach
        </div>
    </div>

    <div class="flex-1 flex items-center justify-center p-6">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8">
            <div class="text-center mb-8">
                <div class="lg:hidden w-12 h-12 bg-blue-800 rounded-xl flex items-center justify-center mx-auto mb-3">
                    <span class="text-white font-black text-xl">D</span>
                </div>
                <h2 class="text-2xl font-black text-slate-800">Selamat Datang!</h2>
                <p class="text-slate-500 mt-1">Masuk ke akun DigiPay kamu</p>
            </div>

            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm">
                    @foreach($errors->all() as $e)<p>⚠️ {{ $e }}</p>@endforeach
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="nama@email.com">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                    <input type="password" name="password" required
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="••••••••">
                </div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 accent-blue-600">
                    <span class="text-sm text-slate-600">Ingat saya</span>
                </label>
                <button type="submit"
                        class="w-full bg-blue-800 hover:bg-blue-900 text-white font-bold py-3.5 rounded-xl transition text-lg shadow-lg">
                    Masuk →
                </button>
            </form>

            <p class="text-center text-slate-500 text-sm mt-6">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-blue-700 font-semibold hover:underline">Daftar sekarang</a>
            </p>
        </div>
    </div>
</body>
</html>
