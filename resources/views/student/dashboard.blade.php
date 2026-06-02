@extends('layouts.app')

@section('title', 'Riwayat Asesmen — DSAP')

@section('content')
<div class="min-h-screen">
    <nav class="bg-[#0F2C5C] text-white">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-amber-400 flex items-center justify-center font-bold text-[#0F2C5C]">D</div>
                <span class="font-bold">DSAP</span>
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

    <main class="max-w-5xl mx-auto px-6 py-10">
        @if (session('status'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 text-emerald-700 text-sm">{{ session('status') }}</div>
        @endif

        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#0F2C5C]">Riwayat Asesmen Saya</h1>
                <p class="text-sm text-slate-500 mt-1">Halo, {{ Auth::user()->name }} 👋 — {{ Auth::user()->school }}</p>
            </div>
            <button disabled
                class="px-5 py-2.5 rounded-full bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] font-semibold transition disabled:opacity-60 disabled:cursor-not-allowed">
                Mulai Tes Baru →
            </button>
        </div>

        <div class="mt-8 bg-white border border-slate-200 rounded-2xl p-10 text-center">
            <div class="text-5xl mb-3">📝</div>
            <h2 class="font-semibold text-[#0F2C5C]">Belum ada riwayat asesmen</h2>
            <p class="text-sm text-slate-500 mt-2 max-w-md mx-auto">
                Modul asesmen akan tersedia di sprint berikutnya. Saat ini akunmu sudah aktif dan siap.
            </p>
        </div>

        <div class="mt-6 bg-slate-100 rounded-2xl p-6">
            <h3 class="font-semibold text-[#0F2C5C] text-sm mb-2">Profil Kamu</h3>
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Sekolah</dt><dd class="font-medium">{{ Auth::user()->school }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Kelas</dt><dd class="font-medium">{{ Auth::user()->class_level ? 'Kelas ' . Auth::user()->class_level : '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Kota</dt><dd class="font-medium">{{ Auth::user()->city }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Minat Jurusan</dt><dd class="font-medium">{{ ['SI'=>'Sistem Informasi','TI'=>'Teknik Informatika','unsure'=>'Belum Tahu'][Auth::user()->interest] ?? '—' }}</dd></div>
            </dl>
        </div>
    </main>
</div>
@endsection
