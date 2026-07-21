@extends('layouts.app')

@section('title', 'Dashboard — Digista')

@section('content')
<div class="min-h-screen bg-[#f0f4f8]">
    <nav class="bg-[#0F2C5C] text-white">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/ukrida-logo.png') }}" alt="Digista" class="w-9 h-9 object-contain">
                <span class="font-bold">Digista</span>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <span class="opacity-70">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="px-4 py-1.5 rounded-full border border-white/30 hover:bg-white/10 transition cursor-pointer">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-2xl mx-auto px-6 py-16 text-center">
        @if (session('status'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 text-emerald-700 text-sm">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-50 text-red-700 text-sm">{{ session('error') }}</div>
        @endif

        <div class="text-6xl mb-6">🎮</div>
        <h1 class="text-3xl font-extrabold text-[#0F2C5C] mb-3">Halo, {{ Auth::user()->name }}!</h1>
        <p class="text-slate-500 mb-2">{{ Auth::user()->school }} · Kelas {{ Auth::user()->class_level }}</p>
        <p class="text-slate-400 text-sm mb-10">Siap untuk menemukan jurusan yang tepat buatmu?</p>

        @if ($assessment)
            @if (!$session || in_array($session->status, ['submitted', 'expired']))
                @if ($attemptsLeft > 0)
                    <form action="{{ route('student.assessment.start') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="px-8 py-3.5 rounded-full bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] font-bold text-lg transition shadow-lg shadow-amber-200 cursor-pointer">
                            🚀 Mulai Digista →
                        </button>
                    </form>
                    <p class="text-xs text-slate-400 mt-4">Estimasi waktu: {{ $assessment->duration_minutes }} menit · Sisa kesempatan: {{ $attemptsLeft }}x</p>
                @else
                    <div class="inline-block px-8 py-3.5 rounded-full bg-slate-200 text-slate-500 font-bold text-lg cursor-not-allowed">
                        Batas Percobaan Tercapai
                    </div>
                    <p class="text-xs text-slate-400 mt-4">Kamu sudah menyelesaikan tes {{ $attemptsUsed }}x dan jatah percobaanmu telah habis. Hubungi panitia jika perlu mengulang.</p>
                @endif
            @elseif ($session->status === 'in_progress' || $session->status === 'pending')
                <a href="{{ route('student.assessment.quiz') }}"
                   class="px-8 py-3.5 rounded-full bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] font-bold text-lg transition shadow-lg shadow-amber-200">
                    ⏩ Lanjutkan Tes →
                </a>
            @endif
        @else
            <button disabled
                class="px-8 py-3.5 rounded-full bg-slate-200 text-slate-500 font-bold text-lg cursor-not-allowed">
                Tes Belum Tersedia
            </button>
            <p class="text-xs text-slate-400 mt-4">Modul asesmen akan segera tersedia.</p>
        @endif

        <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-4 text-left">
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="text-2xl mb-2">🧩</div>
                <div class="font-semibold text-[#0F2C5C] text-sm">Fun & Interaktif</div>
                <div class="text-xs text-slate-500 mt-1">Bukan tes biasa! Dirancang agar kamu enjoy mengerjakan soal-soalnya.</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="text-2xl mb-2">📊</div>
                <div class="font-semibold text-[#0F2C5C] text-sm">Hasil Instan</div>
                <div class="text-xs text-slate-500 mt-1">Langsung lihat profil kompetensi digitalmu secara real-time.</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="text-2xl mb-2">🎓</div>
                <div class="font-semibold text-[#0F2C5C] text-sm">Rekomendasi Jurusan</div>
                <div class="text-xs text-slate-500 mt-1">Dapatkan rekomendasi jurusan SI atau TI yang paling cocok denganmu.</div>
            </div>
        </div>
    </main>
</div>
@endsection
