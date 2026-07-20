@extends('layouts.app')
@section('title', 'Kebijakan Privasi — UTP')

@section('content')
<div class="min-h-screen bg-[#f0f4f8]">

    {{-- Navbar (identik dengan landing) --}}
    <nav class="bg-[#0F2C5C] text-white border-b border-white/20">
        <div class="max-w-6xl mx-auto px-4 md:px-6 py-3 md:py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 md:gap-3 shrink-0">
                <img src="{{ asset('images/ukrida-logo.png') }}" alt="Logo UTP" class="w-10 h-10 md:w-14 md:h-14 object-contain">
                <span class="font-bold tracking-wide text-sm md:text-base">UTP</span>
            </a>
            <a href="{{ route('home') }}" class="px-3 py-1.5 md:px-5 md:py-2 rounded-full border border-white/40 hover:bg-white/10 text-xs md:text-sm font-medium transition whitespace-nowrap">
                ← Beranda
            </a>
        </div>
    </nav>

    {{-- Hero strip --}}
    <div class="text-black pt-10 pb-16">
        <div class="max-w-3xl mx-auto px-6 text-center">
            <span class="inline-block px-3 py-1 rounded-full bg-amber-400 text-[#0F2C5C] text-xs font-bold uppercase tracking-widest mb-4">Legal</span>
            <h1 class="text-3xl md:text-4xl font-extrabold leading-tight mb-3">Kebijakan Privasi</h1>
            <p class="text-black/60 text-sm">Terakhir diperbarui: 21 Juli 2026</p>
        </div>
    </div>

    {{-- Content --}}
    <main class="max-w-3xl mx-auto px-6 -mt-8 pb-16 space-y-4">

        @foreach ([
            [
                '1. Pendahuluan',
                'Ukrida Tech Pulse (<strong>"UTP"</strong> atau <strong>"Funssessment"</strong>) adalah platform asesmen kompetensi digital yang dikembangkan oleh Universitas Kristen Krida Wacana (<strong>"UKRIDA"</strong>). Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi pribadi Anda saat menggunakan layanan kami.',
                null
            ],
            [
                '2. Data yang Kami Kumpulkan',
                'Saat mendaftar dan menggunakan Funssessment, kami mengumpulkan data berikut:',
                ['Nama lengkap', 'Alamat email', 'Nomor WhatsApp', 'Nama sekolah, kelas, dan jurusan', 'Minat program studi', 'Jawaban dan hasil asesmen kompetensi digital']
            ],
            [
                '3. Penggunaan Data',
                'Data yang dikumpulkan digunakan untuk:',
                ['Menampilkan hasil dan rekomendasi asesmen', 'Mengeluarkan sertifikat digital hasil Funssessment', 'Keperluan riset dan pengembangan program studi UKRIDA', 'Komunikasi tindak lanjut oleh tim admisi UKRIDA', 'Meningkatkan kualitas soal dan platform Funssessment']
            ],
            [
                '4. Perlindungan Data',
                'Kami berkomitmen menjaga keamanan data Anda. Data disimpan pada server yang terlindungi dan tidak akan dijual, diperdagangkan, atau disebarluaskan kepada pihak ketiga di luar UKRIDA tanpa persetujuan eksplisit dari Anda, kecuali diwajibkan hukum.',
                null
            ],
            [
                '5. Hak Pengguna',
                'Anda memiliki hak untuk:',
                ['Mengakses data pribadi yang kami simpan', 'Meminta koreksi atas data yang tidak akurat', 'Meminta penghapusan akun dan data pribadi Anda']
            ],
            [
                '6. Cookie',
                'Platform ini menggunakan cookie sesi untuk keperluan autentikasi dan keamanan. Kami tidak menggunakan cookie pelacak pihak ketiga untuk iklan.',
                null
            ],
            [
                '7. Perubahan Kebijakan',
                'UKRIDA berhak memperbarui Kebijakan Privasi ini sewaktu-waktu. Perubahan signifikan akan diinformasikan melalui platform atau email terdaftar. Penggunaan layanan setelah perubahan diterbitkan dianggap sebagai persetujuan atas kebijakan baru.',
                null
            ],
        ] as [$title, $body, $list])
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 md:p-6">
            <h2 class="text-sm font-bold text-[#0F2C5C] mb-2">{{ $title }}</h2>
            <p class="text-sm text-slate-600 leading-relaxed">{!! $body !!}</p>
            @if($list)
            <ul class="mt-2 space-y-1">
                @foreach($list as $item)
                <li class="flex items-start gap-2 text-sm text-slate-600">
                    <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-amber-400 shrink-0"></span>
                    {{ $item }}
                </li>
                @endforeach
            </ul>
            @endif
        </div>
        @endforeach

        {{-- Hubungi Kami --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 md:p-6">
            <h2 class="text-sm font-bold text-[#0F2C5C] mb-2">8. Hubungi Kami</h2>
            <p class="text-sm text-slate-600 leading-relaxed mb-3">
                Jika Anda memiliki pertanyaan mengenai kebijakan privasi ini, silakan hubungi kami melalui:
            </p>
            <div class="rounded-xl bg-slate-50 border border-slate-100 px-4 py-3 space-y-1 text-sm">
                <p class="font-semibold text-slate-800">Universitas Kristen Krida Wacana (UKRIDA)</p>
                <p class="text-slate-500">Jl. Tanjung Duren Raya No.4, Jakarta Barat 11470</p>
                <a href="https://www.ukrida.ac.id" target="_blank"
                   class="inline-block text-[#0F2C5C] font-medium hover:underline">
                    www.ukrida.ac.id →
                </a>
            </div>
        </div>

    </main>

    {{-- Footer --}}
    <footer class="bg-[#0a1a35] text-slate-300">
        <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col md:flex-row md:items-center justify-between gap-4 text-xs">
            <div>
                <div class="font-bold text-white">UTP</div>
                <div class="text-slate-500 mt-1">Ukrida Tech Pulse by UKRIDA</div>
            </div>
            <nav class="flex flex-wrap gap-5">
                <a href="{{ route('tentang-kami') }}" class="hover:text-amber-400 transition">Tentang Kami</a>
                <a href="{{ route('kebijakan-privasi') }}" class="text-amber-400">Kebijakan Privasi</a>
                <a href="{{ route('bantuan') }}" class="hover:text-amber-400 transition">Bantuan</a>
                <a href="{{ route('kontak') }}" class="hover:text-amber-400 transition">Kontak</a>
            </nav>
            <div class="text-slate-500">© {{ date('Y') }} UKRIDA. All rights reserved.</div>
        </div>
    </footer>
</div>
@endsection
