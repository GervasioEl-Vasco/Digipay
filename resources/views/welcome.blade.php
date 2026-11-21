<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiPay - Dompet Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 min-h-screen">

    <nav class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                <span class="text-white font-bold text-lg">D</span>
            </div>
            <span class="font-bold text-xl text-slate-800">DigiPay</span>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('login') }}" class="px-4 py-2 text-slate-600 hover:text-slate-900 transition font-medium">Masuk</a>
            <a href="{{ route('register') }}" class="px-5 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">Daftar</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-6 py-20 text-center">
        <h1 class="text-4xl lg:text-5xl font-bold mb-6 text-slate-900 leading-tight">
            Dompet Digital untuk<br>
            <span class="text-blue-600">Transaksi Harian</span>
        </h1>
        <p class="text-lg text-slate-600 mb-10 max-w-xl mx-auto">
            Top up saldo, transfer ke teman, dan bayar tagihan dengan mudah.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}" class="px-8 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
                Buat Akun
            </a>
            <a href="{{ route('login') }}" class="px-8 py-3 bg-white text-slate-700 border border-slate-300 rounded-lg font-semibold hover:bg-slate-50 transition">
                Masuk
            </a>
        </div>

        <div class="mt-20 grid grid-cols-1 sm:grid-cols-3 gap-6 text-left">
            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
                <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-lg mb-2 text-slate-900">Top Up Saldo</h3>
                <p class="text-slate-600 text-sm">Tambah saldo kapan saja</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
                <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-lg mb-2 text-slate-900">Transfer</h3>
                <p class="text-slate-600 text-sm">Kirim uang ke pengguna lain</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
                <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-lg mb-2 text-slate-900">Bayar Tagihan</h3>
                <p class="text-slate-600 text-sm">PLN, BPJS, dan lainnya</p>
            </div>
        </div>
    </main>
</body>
</html>
