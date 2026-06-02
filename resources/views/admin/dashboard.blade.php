@extends('layouts.app')

@section('title', 'Dashboard Admin — DSAP')

@section('content')
<div class="min-h-screen">
    <nav class="bg-[#0F2C5C] text-white">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-amber-400 flex items-center justify-center font-bold text-[#0F2C5C]">D</div>
                <span class="font-bold">DSAP · Admin</span>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <span class="opacity-80">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="px-4 py-1.5 rounded-full border border-white/30 hover:bg-white/10 transition">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">
        <h1 class="text-2xl font-bold text-[#0F2C5C]">Dashboard Admin</h1>
        <p class="text-slate-500 text-sm mt-1">Selamat datang, {{ Auth::user()->name }}.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <p class="text-sm text-slate-500">Total Siswa Terdaftar</p>
                <p class="text-3xl font-bold text-[#0F2C5C] mt-2">{{ $studentCount }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <p class="text-sm text-slate-500">Asesmen Selesai</p>
                <p class="text-3xl font-bold text-slate-300 mt-2">—</p>
                <p class="text-xs text-slate-400 mt-1">Tersedia di sprint berikutnya</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <p class="text-sm text-slate-500">Leads Follow-Up</p>
                <p class="text-3xl font-bold text-slate-300 mt-2">—</p>
                <p class="text-xs text-slate-400 mt-1">Tersedia di sprint berikutnya</p>
            </div>
        </div>

        <div class="mt-8 bg-amber-50 border border-amber-200 rounded-2xl p-6">
            <p class="text-sm text-amber-900">
                🚧 <strong>Sprint 1:</strong> Auth & landing page sudah aktif. Fitur asesmen, bank pertanyaan, leads CRM, dan statistik akan dibangun di sprint selanjutnya.
            </p>
        </div>
    </main>
</div>
@endsection
