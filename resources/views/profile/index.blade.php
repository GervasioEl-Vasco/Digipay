@extends('layouts.app')
@section('title', 'Profil')
@section('content')

<div class="max-w-lg mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-black text-slate-800">Profil Saya</h1>
        <p class="text-slate-500">Kelola informasi akun kamu</p>
    </div>

    {{-- Avatar Card --}}
    <div class="bg-gradient-to-r from-blue-800 to-blue-600 text-white rounded-2xl p-6 mb-6 shadow-lg text-center">
        <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3 text-4xl font-black">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <p class="text-xl font-bold">{{ $user->name }}</p>
        <p class="text-blue-200 text-sm">{{ $user->email }}</p>
        <div class="mt-3 inline-block bg-white/20 rounded-full px-4 py-1 text-sm font-medium">
            Saldo: {{ $user->balance_formatted }}
        </div>
    </div>

    {{-- Edit Form --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <h3 class="font-bold text-slate-800 mb-5">Edit Informasi</h3>
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nomor HP</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                <input type="email" value="{{ $user->email }}" disabled
                       class="w-full border border-slate-100 bg-slate-50 rounded-xl px-4 py-3 text-slate-400 cursor-not-allowed">
                <p class="text-xs text-slate-400 mt-1">Email tidak dapat diubah</p>
            </div>
            <button type="submit"
                    class="w-full bg-blue-800 hover:bg-blue-900 text-white font-bold py-3.5 rounded-xl transition shadow-lg">
                Simpan Perubahan
            </button>
        </form>
    </div>

    {{-- Logout --}}
    <div class="mt-4">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-600 font-bold py-3.5 rounded-xl transition border border-red-200">
                🚪 Keluar dari Akun
            </button>
        </form>
    </div>
</div>

@endsection
