@extends('layouts.app')
@section('title', 'Tentang Kami — UTP')

@section('content')
<div class="min-h-screen bg-slate-50">

    {{-- Navbar --}}
    <header class="bg-[#0F2C5C] text-white">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="font-bold text-lg tracking-tight">UTP</a>
            <a href="{{ route('home') }}" class="text-sm text-white/70 hover:text-white transition">← Kembali ke Beranda</a>
        </div>
    </header>

    {{-- Hero --}}
    <section class="bg-[#0F2C5C] text-white pb-16 pt-12">
        <div class="max-w-3xl mx-auto px-6 text-center">
            <p class="text-amber-400 text-sm font-semibold uppercase tracking-widest mb-3">Tentang Kami</p>
            <h1 class="text-3xl md:text-4xl font-bold leading-tight mb-4">
                Ukrida Tech Pulse
            </h1>
            <p class="text-white/70 text-base md:text-lg leading-relaxed">
                Platform asesmen digital yang dirancang untuk membantu siswa SMA/SMK
                mengenali potensi kompetensi digitalnya dan menemukan jurusan yang tepat.
            </p>
        </div>
    </section>

    {{-- Content --}}
    <main class="max-w-3xl mx-auto px-6 py-12 space-y-12">

        {{-- Apa itu UTP --}}
        <section>
            <h2 class="text-xl font-bold text-[#0F2C5C] mb-3">Apa itu Funssessment?</h2>
            <p class="text-slate-600 leading-relaxed">
                <strong>Funssessment</strong> (Fun + Assessment) adalah asesmen kompetensi digital interaktif yang dikembangkan oleh
                <strong>Universitas Kristen Krida Wacana (UKRIDA)</strong>. Melalui serangkaian skenario berbasis dunia nyata,
                Funssessment mengukur 4 dimensi kompetensi digital siswa secara akurat, menyenangkan, dan gratis.
            </p>
        </section>

        {{-- Misi --}}
        <section>
            <h2 class="text-xl font-bold text-[#0F2C5C] mb-4">Misi Kami</h2>
            <div class="grid md:grid-cols-3 gap-4">
                @foreach ([
                    ['🎯', 'Mengenali Potensi', 'Membantu setiap siswa memahami sejauh mana kemampuan digitalnya melalui asesmen yang valid dan terstandar.'],
                    ['🗺️', 'Panduan Jurusan', 'Memberikan rekomendasi program studi yang relevan berdasarkan profil kompetensi digital siswa.'],
                    ['🚀', 'Akses Gratis', 'Seluruh proses asesmen dapat diakses secara gratis tanpa perlu pendaftaran berbayar.'],
                ] as [$icon, $title, $desc])
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <div class="text-3xl mb-3">{{ $icon }}</div>
                    <h3 class="font-semibold text-[#0F2C5C] mb-1">{{ $title }}</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </section>

        {{-- 4 Kompetensi --}}
        <section>
            <h2 class="text-xl font-bold text-[#0F2C5C] mb-4">4 Dimensi Kompetensi yang Diukur</h2>
            <div class="space-y-3">
                @foreach ([
                    ['LD',  'Literasi Digital',          'Kemampuan memahami, mengevaluasi, dan menggunakan informasi digital secara kritis dan etis.'],
                    ['LK',  'Logika Komputasi',           'Kemampuan berpikir sistematis, memecah masalah, dan merancang solusi berbasis logika.'],
                    ['CT',  'Computational Thinking',     'Kemampuan mengidentifikasi pola, abstraksi, dan algoritma dalam menyelesaikan masalah.'],
                    ['DPS', 'Design & Problem Solving',   'Kemampuan merancang solusi kreatif dan inovatif menggunakan pendekatan desain.'],
                ] as [$code, $name, $desc])
                <div class="flex items-start gap-4 bg-white rounded-xl border border-slate-200 px-5 py-4 shadow-sm">
                    <span class="shrink-0 w-10 h-10 rounded-full bg-[#0F2C5C] text-white text-xs font-bold flex items-center justify-center">{{ $code }}</span>
                    <div>
                        <p class="font-semibold text-slate-800">{{ $name }}</p>
                        <p class="text-sm text-slate-500 mt-0.5">{{ $desc }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        {{-- Dikembangkan oleh --}}
        <section class="bg-[#0F2C5C] text-white rounded-2xl p-8 text-center">
            <p class="text-white/60 text-sm mb-2">Dikembangkan oleh</p>
            <h2 class="text-xl font-bold mb-1">Universitas Kristen Krida Wacana</h2>
            <p class="text-white/60 text-sm">Jl. Tanjung Duren Raya No.4, Jakarta Barat 11470</p>
            <p class="text-white/60 text-sm mt-1">
                <a href="https://www.ukrida.ac.id" target="_blank" class="hover:text-amber-400 transition underline">www.ukrida.ac.id</a>
            </p>
        </section>

    </main>

    {{-- Footer --}}
    <footer class="bg-[#0a1a35] text-slate-300 mt-12">
        <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col md:flex-row md:items-center justify-between gap-4 text-xs">
            <div>
                <div class="font-bold text-white">UTP</div>
                <div class="text-slate-500 mt-1">Ukrida Tech Pulse by UKRIDA</div>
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
