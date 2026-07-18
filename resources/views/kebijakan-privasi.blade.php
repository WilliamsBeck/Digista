@extends('layouts.app')
@section('title', 'Kebijakan Privasi — UTP')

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
            <p class="text-amber-400 text-sm font-semibold uppercase tracking-widest mb-3">Legal</p>
            <h1 class="text-3xl md:text-4xl font-bold leading-tight mb-4">Kebijakan Privasi</h1>
            <p class="text-white/60 text-sm">Terakhir diperbarui: {{ \Carbon\Carbon::parse('2025-01-01')->translatedFormat('d F Y') }}</p>
        </div>
    </section>

    {{-- Content --}}
    <main class="max-w-3xl mx-auto px-6 py-12">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 space-y-8 text-slate-700 text-sm leading-relaxed">

            <section>
                <h2 class="text-base font-bold text-[#0F2C5C] mb-2">1. Pendahuluan</h2>
                <p>
                    Ukrida Tech Pulse (<strong>"UTP"</strong> atau <strong>"Funssessment"</strong>) adalah platform asesmen kompetensi digital
                    yang dikembangkan oleh Universitas Kristen Krida Wacana (<strong>"UKRIDA"</strong>). Kebijakan Privasi ini menjelaskan
                    bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi pribadi Anda saat menggunakan layanan kami.
                </p>
            </section>

            <section>
                <h2 class="text-base font-bold text-[#0F2C5C] mb-2">2. Data yang Kami Kumpulkan</h2>
                <p class="mb-3">Saat mendaftar dan menggunakan Funssessment, kami mengumpulkan data berikut:</p>
                <ul class="list-disc list-inside space-y-1.5 text-slate-600">
                    <li>Nama lengkap</li>
                    <li>Alamat email</li>
                    <li>Nomor WhatsApp</li>
                    <li>Nama sekolah, kelas, dan jurusan</li>
                    <li>Minat program studi (Sistem Informasi / Teknik Informatika / Belum Tahu)</li>
                    <li>Jawaban dan hasil asesmen kompetensi digital</li>
                </ul>
            </section>

            <section>
                <h2 class="text-base font-bold text-[#0F2C5C] mb-2">3. Penggunaan Data</h2>
                <p class="mb-3">Data yang dikumpulkan digunakan untuk:</p>
                <ul class="list-disc list-inside space-y-1.5 text-slate-600">
                    <li>Menampilkan hasil dan rekomendasi asesmen kepada peserta</li>
                    <li>Mengeluarkan sertifikat digital hasil Funssessment</li>
                    <li>Keperluan riset dan pengembangan program studi UKRIDA</li>
                    <li>Komunikasi tindak lanjut oleh tim admisi UKRIDA (jika diperlukan)</li>
                    <li>Meningkatkan kualitas soal dan platform Funssessment</li>
                </ul>
            </section>

            <section>
                <h2 class="text-base font-bold text-[#0F2C5C] mb-2">4. Perlindungan Data</h2>
                <p>
                    Kami berkomitmen untuk menjaga keamanan data Anda. Data disimpan pada server yang terlindungi
                    dan tidak akan dijual, diperdagangkan, atau disebarluaskan kepada pihak ketiga di luar UKRIDA
                    tanpa persetujuan eksplisit dari Anda, kecuali diwajibkan oleh hukum yang berlaku.
                </p>
            </section>

            <section>
                <h2 class="text-base font-bold text-[#0F2C5C] mb-2">5. Hak Pengguna</h2>
                <p class="mb-3">Anda memiliki hak untuk:</p>
                <ul class="list-disc list-inside space-y-1.5 text-slate-600">
                    <li>Mengakses data pribadi yang kami simpan tentang Anda</li>
                    <li>Meminta koreksi atas data yang tidak akurat</li>
                    <li>Meminta penghapusan akun dan data pribadi Anda</li>
                </ul>
                <p class="mt-3">
                    Untuk mengajukan permintaan tersebut, silakan hubungi kami melalui halaman
                    <a href="{{ route('kontak') }}" class="text-[#0F2C5C] underline font-medium">Kontak</a>.
                </p>
            </section>

            <section>
                <h2 class="text-base font-bold text-[#0F2C5C] mb-2">6. Cookie</h2>
                <p>
                    Platform ini menggunakan cookie sesi untuk keperluan autentikasi dan keamanan.
                    Kami tidak menggunakan cookie pelacak pihak ketiga untuk iklan.
                </p>
            </section>

            <section>
                <h2 class="text-base font-bold text-[#0F2C5C] mb-2">7. Perubahan Kebijakan</h2>
                <p>
                    UKRIDA berhak memperbarui Kebijakan Privasi ini sewaktu-waktu. Perubahan yang signifikan
                    akan diinformasikan melalui platform atau email yang terdaftar. Penggunaan layanan setelah
                    perubahan diterbitkan dianggap sebagai persetujuan atas kebijakan yang baru.
                </p>
            </section>

            <section>
                <h2 class="text-base font-bold text-[#0F2C5C] mb-2">8. Hubungi Kami</h2>
                <p>
                    Jika Anda memiliki pertanyaan mengenai kebijakan privasi ini, silakan hubungi kami melalui:
                </p>
                <div class="mt-3 bg-slate-50 rounded-xl border border-slate-200 px-5 py-4 space-y-1">
                    <p><strong>Universitas Kristen Krida Wacana (UKRIDA)</strong></p>
                    <p class="text-slate-500">Jl. Tanjung Duren Raya No.4, Jakarta Barat 11470</p>
                    <p class="text-slate-500">
                        Website: <a href="https://www.ukrida.ac.id" target="_blank" class="text-[#0F2C5C] underline">www.ukrida.ac.id</a>
                    </p>
                </div>
            </section>

        </div>
    </main>

    {{-- Footer --}}
    <footer class="bg-[#0a1a35] text-slate-300 mt-12">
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
