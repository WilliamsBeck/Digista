@extends('layouts.app')

@section('title', 'Login — Digista')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="inline-block flex flex-col items-center">
                <img src="{{ asset('images/ukrida-logo.png') }}" alt="Digista Logo" class="w-14 h-14 object-contain bg-white rounded-full p-1 mb-2 border border-slate-200">
                <div class="text-2xl font-bold text-[#0F2C5C]">Digista</div>
            </a>
            <h1 class="text-xl font-bold mt-2">Masuk ke Akunmu</h1>
            <p class="text-sm text-slate-500 mt-1">Login sebagai siswa atau admin</p>
        </div>

        @if (session('status'))
            <div class="mb-4 p-3 rounded-lg bg-emerald-50 text-emerald-700 text-sm">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-[#0F2C5C] mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100"
                    placeholder="email@gmail.com">
                @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-[#0F2C5C] mb-1">Password <span class="text-red-500">*</span></label>
                <input type="password" name="password" id="password" required
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100"
                    placeholder="••••••••">
                @error('password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                Ingat saya
            </label>

            <button type="submit"
                class="w-full py-3 bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] font-semibold rounded-lg transition cursor-pointer">
                Masuk →
            </button>

            <p class="text-center text-sm text-slate-600">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-[#0F2C5C] font-semibold hover:underline">Daftar di sini</a>
            </p>

            <p class="text-center mt-3">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:border-slate-400 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Kembali ke Beranda
                </a>
            </p>
        </form>
    </div>
</div>
@endsection
