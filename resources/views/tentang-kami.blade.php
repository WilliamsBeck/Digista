@extends('layouts.app')
@section('title', 'Tentang Kami — Digista')

@section('content')
<div class="min-h-screen bg-[#f0f4f8]">

    {{-- Navbar (identik dengan landing) --}}
    <nav class="bg-[#0F2C5C] text-white border-b border-white/20">
        <div class="max-w-6xl mx-auto px-4 md:px-6 py-3 md:py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 md:gap-3 shrink-0">
                <img src="{{ asset('images/ukrida-logo.png') }}" alt="Logo Digista" class="w-10 h-10 md:w-14 md:h-14 object-contain">
                <span class="font-bold tracking-wide text-sm md:text-base">Digista</span>
            </a>
            <a href="{{ route('home') }}" class="px-3 py-1.5 md:px-5 md:py-2 rounded-full border border-white/40 hover:bg-white/10 text-xs md:text-sm font-medium transition whitespace-nowrap">
                ← Beranda
            </a>
        </div>
    </nav>

    {{-- Hero strip --}}
    <div class="text-black pt-10 pb-16">
        <div class="max-w-3xl mx-auto px-6 text-center">
            <span class="inline-block px-3 py-1 rounded-full bg-amber-400 text-[#0F2C5C] text-xs font-bold uppercase tracking-widest mb-4">Tentang Kami</span>
            <h1 class="text-3xl md:text-4xl font-extrabold leading-tight mb-3">Digital Skill Assessment</h1>
            <p class="text-black/70 text-sm md:text-base leading-relaxed">
                Platform asesmen digital yang membantu siswa SMA/SMK mengenali
                potensi kompetensi digitalnya dan menemukan jurusan yang tepat.
            </p>
        </div>
    </div>

    {{-- Cards --}}
    <main class="max-w-3xl mx-auto px-6 -mt-8 pb-16 space-y-5">

        {{-- Apa itu Digista --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8">
            <div class="text-2xl mb-3">🎮</div>
            <h2 class="text-lg font-bold text-[#0F2C5C] mb-2">Apa itu Digista?</h2>
            <p class="text-slate-600 text-sm leading-relaxed">
                <strong>Digista</strong> (Digital Skill Assessment) adalah asesmen kompetensi digital interaktif yang dikembangkan oleh
                <strong>Universitas Kristen Krida Wacana (UKRIDA)</strong>. Melalui skenario berbasis dunia nyata,
                Digista mengukur 4 dimensi kompetensi digital siswa secara akurat, menyenangkan, dan gratis.
            </p>
        </div>

        {{-- Misi --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8">
            <h2 class="text-lg font-bold text-[#0F2C5C] mb-4">Misi Kami</h2>
            <div class="grid md:grid-cols-3 gap-4">
                @foreach ([
                    ['🎯', 'Mengenali Potensi', 'Membantu setiap siswa memahami kemampuan digitalnya melalui asesmen yang valid dan terstandar.'],
                    ['🗺️', 'Panduan Jurusan', 'Memberikan rekomendasi program studi yang relevan berdasarkan profil kompetensi digital siswa.'],
                    ['🚀', 'Akses Gratis', 'Seluruh proses asesmen dapat diakses secara gratis tanpa pendaftaran berbayar.'],
                ] as [$icon, $title, $desc])
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                    <div class="text-2xl mb-2">{{ $icon }}</div>
                    <p class="font-semibold text-[#0F2C5C] text-sm mb-1">{{ $title }}</p>
                    <p class="text-xs text-slate-500 leading-relaxed">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- 4 Kompetensi --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8">
            <h2 class="text-lg font-bold text-[#0F2C5C] mb-4">4 Dimensi Kompetensi yang Diukur</h2>
            <div class="space-y-3">
                @foreach ([
                    ['LD',  'Literasi Digital',         'Kemampuan memahami, mengevaluasi, dan menggunakan informasi digital secara kritis dan etis.'],
                    ['LK',  'Logika Komputasi',          'Kemampuan berpikir sistematis, memecah masalah, dan merancang solusi berbasis logika.'],
                    ['CT',  'Computational Thinking',    'Kemampuan mengidentifikasi pola, abstraksi, dan algoritma dalam menyelesaikan masalah.'],
                    ['DPS', 'Design & Problem Solving',  'Kemampuan merancang solusi kreatif dan inovatif menggunakan pendekatan desain.'],
                ] as [$code, $name, $desc])
                <div class="flex items-start gap-4 rounded-xl border border-slate-100 bg-slate-50 px-4 py-3">
                    <span class="shrink-0 w-9 h-9 rounded-full bg-[#0F2C5C] text-white text-xs font-bold flex items-center justify-center">{{ $code }}</span>
                    <div>
                        <p class="font-semibold text-slate-800 text-sm">{{ $name }}</p>
                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $desc }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Dikembangkan oleh --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8 text-center">
            <div class="text-2xl mb-3">🎓</div>
            <h2 class="text-lg font-bold text-[#0F2C5C] mb-1">Dikembangkan oleh UKRIDA</h2>
            <p class="text-sm text-slate-500 mb-3">Universitas Kristen Krida Wacana</p>
            <p class="text-sm text-slate-600">Jl. Tanjung Duren Raya No.4, Jakarta Barat 11470</p>
            <a href="https://www.ukrida.ac.id" target="_blank"
               class="inline-block mt-2 text-sm text-[#0F2C5C] font-medium hover:underline">
                www.ukrida.ac.id →
            </a>
        </div>

        {{-- CTA --}}
        <div class="text-center pt-2">
            <a href="{{ route('register') }}"
               class="inline-block px-8 py-3.5 rounded-full bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] font-bold text-sm transition shadow-lg shadow-amber-200">
                🚀 Mulai Digista Sekarang →
            </a>
        </div>

    </main>

    {{-- Footer --}}
    <footer class="bg-[#0a1a35] text-slate-300">
        <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col md:flex-row md:items-center justify-between gap-4 text-xs">
            <div>
                <div class="font-bold text-white">Digista</div>
                <div class="text-slate-500 mt-1">Digital Skill Assessment by UKRIDA</div>
            </div>
            <nav class="flex flex-wrap gap-5">
                <a href="{{ route('tentang-kami') }}" class="text-amber-400">Tentang Kami</a>
                <a href="{{ route('kebijakan-privasi') }}" class="hover:text-amber-400 transition">Kebijakan Privasi</a>
                <a href="{{ route('bantuan') }}" class="hover:text-amber-400 transition">Bantuan</a>
                <a href="{{ route('kontak') }}" class="hover:text-amber-400 transition">Kontak</a>
            </nav>
            <div class="text-slate-500">© {{ date('Y') }} UKRIDA. All rights reserved.</div>
        </div>
    </footer>
</div>
@endsection
