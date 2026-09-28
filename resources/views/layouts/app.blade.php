<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiPay - @yield('title', 'Dompet Digital')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50:'#eff6ff', 100:'#dbeafe', 500:'#3b82f6', 600:'#2563eb', 700:'#1d4ed8', 800:'#1e40af', 900:'#1e3a8a' },
                        accent:  { 400:'#34d399', 500:'#10b981', 600:'#059669' },
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass { backdrop-filter: blur(10px); background: rgba(255,255,255,0.85); }
        .card-hover { transition: all 0.2s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 min-h-screen">

    {{-- Sidebar Desktop --}}
    <aside class="hidden lg:flex flex-col fixed top-0 left-0 h-full w-64 bg-primary-800 text-white z-40">
        <div class="p-6 border-b border-primary-700">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center">
                    <span class="text-primary-800 font-black text-lg">D</span>
                </div>
                <div>
                    <p class="font-bold text-lg leading-none">DigiPay</p>
                    <p class="text-primary-300 text-xs">Dompet Digital</p>
                </div>
            </a>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-white text-primary-800 font-semibold' : 'text-primary-100 hover:bg-primary-700' }} transition-all">
                <span>🏠</span> Dashboard
            </a>
            <a href="{{ route('topup') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('topup*') ? 'bg-white text-primary-800 font-semibold' : 'text-primary-100 hover:bg-primary-700' }} transition-all">
                <span>💰</span> Top Up
            </a>
            <a href="{{ route('transfer') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('transfer*') ? 'bg-white text-primary-800 font-semibold' : 'text-primary-100 hover:bg-primary-700' }} transition-all">
                <span>📤</span> Transfer
            </a>
            <a href="{{ route('payment') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('payment*') ? 'bg-white text-primary-800 font-semibold' : 'text-primary-100 hover:bg-primary-700' }} transition-all">
                <span>🧾</span> Bayar Tagihan
            </a>
            <a href="{{ route('history') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('history*') ? 'bg-white text-primary-800 font-semibold' : 'text-primary-100 hover:bg-primary-700' }} transition-all">
                <span>📋</span> Riwayat
            </a>
        </nav>
        <div class="p-4 border-t border-primary-700">
            @if(auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-primary-900 text-white font-semibold' : 'text-primary-100 hover:bg-primary-700' }} transition-all mb-1 border border-primary-600">
                    <span>🛡️</span> Admin Panel
                </a>
            @endif
            <a href="{{ route('profile') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-primary-100 hover:bg-primary-700 transition-all mb-1">
                <span>👤</span> Profil
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-red-300 hover:bg-red-900/30 transition-all text-left">
                    <span>🚪</span> Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="lg:ml-64 min-h-screen flex flex-col">
        {{-- Top Navbar Mobile --}}
        <header class="lg:hidden sticky top-0 z-30 glass border-b border-slate-200 px-4 py-3 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 bg-primary-800 rounded-lg flex items-center justify-center">
                    <span class="text-white font-black text-sm">D</span>
                </div>
                <span class="font-bold text-primary-800">DigiPay</span>
            </a>
            <a href="{{ route('profile') }}" class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center text-sm">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </a>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 p-4 lg:p-8">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-accent-500 text-white rounded-xl flex items-center gap-3 shadow-lg">
                    <span class="text-xl">✅</span>
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 p-4 bg-red-500 text-white rounded-xl">
                    @foreach($errors->all() as $e)
                        <p class="flex items-center gap-2"><span>⚠️</span> {{ $e }}</p>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>

        {{-- Bottom Nav Mobile --}}
        <nav class="lg:hidden fixed bottom-0 left-0 right-0 glass border-t border-slate-200 z-30">
            <div class="flex items-center justify-around py-2">
                <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 px-3 py-1 {{ request()->routeIs('dashboard') ? 'text-primary-700' : 'text-slate-400' }}">
                    <span class="text-xl">🏠</span><span class="text-xs font-medium">Beranda</span>
                </a>
                <a href="{{ route('topup') }}" class="flex flex-col items-center gap-1 px-3 py-1 {{ request()->routeIs('topup*') ? 'text-primary-700' : 'text-slate-400' }}">
                    <span class="text-xl">💰</span><span class="text-xs font-medium">Top Up</span>
                </a>
                <a href="{{ route('transfer') }}" class="flex flex-col items-center gap-1 px-3 py-1 {{ request()->routeIs('transfer*') ? 'text-primary-700' : 'text-slate-400' }}">
                    <span class="text-xl">📤</span><span class="text-xs font-medium">Transfer</span>
                </a>
                <a href="{{ route('payment') }}" class="flex flex-col items-center gap-1 px-3 py-1 {{ request()->routeIs('payment*') ? 'text-primary-700' : 'text-slate-400' }}">
                    <span class="text-xl">🧾</span><span class="text-xs font-medium">Tagihan</span>
                </a>
                <a href="{{ route('history') }}" class="flex flex-col items-center gap-1 px-3 py-1 {{ request()->routeIs('history*') ? 'text-primary-700' : 'text-slate-400' }}">
                    <span class="text-xl">📋</span><span class="text-xs font-medium">Riwayat</span>
                </a>
            </div>
        </nav>
        <div class="h-16 lg:hidden"></div>
    </div>

    @stack('scripts')
</body>
</html>
