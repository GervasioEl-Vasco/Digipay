<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiPay - Dompet Digital Terpercaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-primary-900 via-primary-800 to-blue-900 min-h-screen text-white"
      style="--tw-gradient-from:#1e3a8a;--tw-gradient-via:#1e40af;--tw-gradient-to:#1e3a8a;background:linear-gradient(135deg,#1e3a8a,#1e40af,#1e3a8a)">

    <nav class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center">
                <span class="text-blue-800 font-black text-lg">D</span>
            </div>
            <span class="font-bold text-xl">DigiPay</span>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('login') }}" class="px-4 py-2 text-blue-200 hover:text-white transition font-medium">Masuk</a>
            <a href="{{ route('register') }}" class="px-5 py-2 bg-white text-blue-800 rounded-xl font-semibold hover:bg-blue-50 transition">Daftar</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-6 py-16 text-center">
        <div class="inline-block px-4 py-2 bg-white/10 rounded-full text-sm font-medium mb-6 backdrop-blur">
            🚀 Dompet Digital Modern &amp; Aman
        </div>
        <h1 class="text-5xl lg:text-6xl font-black mb-6 leading-tight">
            Kelola Keuanganmu<br>
            <span class="text-transparent bg-clip-text" style="background:linear-gradient(90deg,#60a5fa,#34d399)">Lebih Mudah</span>
        </h1>
        <p class="text-xl text-blue-200 mb-10 max-w-xl mx-auto">
            Top up, transfer, dan bayar tagihan kapan saja. Transaksi cepat, aman, dan terpercaya.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-blue-800 rounded-2xl font-bold text-lg hover:bg-blue-50 transition shadow-2xl">
                Mulai Sekarang — Gratis
            </a>
            <a href="{{ route('login') }}" class="px-8 py-4 bg-white/10 border border-white/20 rounded-2xl font-bold text-lg hover:bg-white/20 transition backdrop-blur">
                Sudah Punya Akun?
            </a>
        </div>

        <div class="mt-20 grid grid-cols-1 sm:grid-cols-3 gap-6 text-left">
            @foreach([['💰','Top Up Instan','Tambah saldo kapan saja dengan cepat'],['📤','Transfer Mudah','Kirim uang ke siapa saja dalam detik'],['🧾','Bayar Tagihan','PLN, BPJS, Pulsa, dan lainnya']] as $f)
            <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-6">
                <div class="text-4xl mb-3">{{ $f[0] }}</div>
                <h3 class="font-bold text-lg mb-1">{{ $f[1] }}</h3>
                <p class="text-blue-200 text-sm">{{ $f[2] }}</p>
            </div>
            @endforeach
        </div>
    </main>
</body>
</html>
