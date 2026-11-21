<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiPay - Masuk</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen flex bg-slate-50">
    <div class="hidden lg:flex flex-1 flex-col justify-center items-center bg-slate-900 text-white p-12">
        <div class="w-16 h-16 bg-blue-600 rounded-xl flex items-center justify-center mb-6">
            <span class="text-white font-bold text-3xl">D</span>
        </div>
        <h1 class="text-4xl font-bold mb-4">DigiPay</h1>
        <p class="text-slate-300 text-lg text-center max-w-xs">Dompet digital untuk kebutuhan transaksi harian</p>
        <div class="mt-12 space-y-3 w-full max-w-xs">
            <div class="flex items-center gap-3 bg-slate-800 rounded-lg px-4 py-3 text-sm">
                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Top Up Saldo
            </div>
            <div class="flex items-center gap-3 bg-slate-800 rounded-lg px-4 py-3 text-sm">
                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                Transfer Antar Pengguna
            </div>
            <div class="flex items-center gap-3 bg-slate-800 rounded-lg px-4 py-3 text-sm">
                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Bayar Tagihan
            </div>
        </div>
    </div>

    <div class="flex-1 flex items-center justify-center p-6">
        <div class="w-full max-w-md bg-white rounded-xl shadow-sm p-8 border border-slate-200">
            <div class="text-center mb-8">
                <div class="lg:hidden w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <span class="text-white font-bold text-xl">D</span>
                </div>
                <h2 class="text-2xl font-bold text-slate-800">Masuk</h2>
                <p class="text-slate-500 mt-1">Masuk ke akun DigiPay</p>
            </div>

            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-600 text-sm">
                    @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="nama@email.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                    <input type="password" name="password" required
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="••••••••">
                </div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 text-blue-600 rounded border-slate-300">
                    <span class="text-sm text-slate-600">Ingat saya</span>
                </label>
                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                    Masuk
                </button>
            </form>

            <p class="text-center text-slate-500 text-sm mt-6">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-blue-600 font-medium hover:underline">Daftar</a>
            </p>
        </div>
    </div>
</body>
</html>
