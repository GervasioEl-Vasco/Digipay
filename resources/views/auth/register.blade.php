<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiPay - Daftar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="min-h-screen flex items-center justify-center p-6" style="background:linear-gradient(135deg,#1e3a8a,#1e40af,#0f172a)">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8">
        <div class="text-center mb-8">
            <div class="w-12 h-12 bg-blue-800 rounded-xl flex items-center justify-center mx-auto mb-3">
                <span class="text-white font-black text-xl">D</span>
            </div>
            <h2 class="text-2xl font-black text-slate-800">Buat Akun Baru</h2>
            <p class="text-slate-500 mt-1">Daftar dan dapatkan saldo gratis Rp 100.000!</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm">
                @foreach($errors->all() as $e)<p>⚠️ {{ $e }}</p>@endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                       placeholder="John Doe">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                       placeholder="nama@email.com">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nomor HP</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                       placeholder="08xxxxxxxxxx">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                <input type="password" name="password" required minlength="6"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                       placeholder="Minimal 6 karakter">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                       placeholder="Ulangi password">
            </div>
            <button type="submit"
                    class="w-full bg-blue-800 hover:bg-blue-900 text-white font-bold py-3.5 rounded-xl transition text-lg shadow-lg mt-2">
                Daftar Sekarang →
            </button>
        </form>

        <p class="text-center text-slate-500 text-sm mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-700 font-semibold hover:underline">Masuk</a>
        </p>
    </div>
</body>
</html>
