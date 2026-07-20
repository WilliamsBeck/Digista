@extends('layouts.app')

@section('title', 'UTP — Pemetaan Kemampuan Digital Siswa SMA')

@push('head')
<style>
    html { scroll-behavior: smooth; }
</style>
@endpush

@section('content')
<div class="min-h-screen flex flex-col bg-white">
    {{-- Top nav --}}
    <nav class="bg-[#0F2C5C] text-white">
        <div class="max-w-6xl mx-auto px-4 md:px-6 py-3 md:py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 md:gap-3 shrink-0">
                <img src="{{ asset('images/ukrida-logo.png') }}" alt="Logo Ukrida" class="w-10 h-10 md:w-14 md:h-14 object-contain">
                <span class="font-bold tracking-wide text-sm md:text-base">UTP</span>
            </a>
            <div class="flex items-center gap-2 md:gap-3">
                @auth
                    <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}"
                       class="px-4 py-1.5 md:px-5 md:py-2 rounded-full bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] text-xs md:text-sm font-semibold transition whitespace-nowrap">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs md:text-sm hover:underline whitespace-nowrap">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-1.5 md:px-5 md:py-2 rounded-full border border-white/40 hover:bg-white/10 text-xs md:text-sm font-medium transition whitespace-nowrap">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-3 py-1.5 md:px-5 md:py-2 rounded-full bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] text-xs md:text-sm font-semibold transition whitespace-nowrap">
                        Mulai Funssessment
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero Carousel --}}
    <section class="bg-white">
        <div class="max-w-6xl mx-auto px-6 pt-8">
            <div class="relative" id="hero-carousel">
              <div class="relative rounded-2xl overflow-hidden">
                <div class="flex transition-transform duration-500 ease-out" id="hero-track">

                    {{-- Slide 1: Hero gambar UKRIDA --}}
                    <div class="w-full shrink-0 min-h-[460px] md:min-h-[500px] flex items-end relative"
                         style="background: linear-gradient(rgba(15,44,92,0.45), rgba(15,44,92,0.65)), url('https://ukrida.ac.id/images/campus//ukrida_65f3f755df5565.29255214.jpg') center/cover;">
                        <div class="relative pl-16 pr-8 md:pl-20 md:pr-12 py-8 md:py-12 text-white max-w-2xl">
                            <span class="inline-block px-3 py-1 rounded-full bg-amber-400 text-[#0F2C5C] text-xs font-semibold mb-4">Temukan Jurusanmu</span>
                            <h1 class="text-3xl md:text-4xl font-bold leading-tight mb-3">
                                Kenali Potensi Digitalmu<br>Bersama UKRIDA
                            </h1>
                            <p class="text-white/90 mb-6 text-sm md:text-base">
                                Ikuti Funssessment, ketahui profil kemampuan digitalmu,<br>dan dapatkan rekomendasi.
                            </p>
                            <a href="{{ route('register') }}" class="inline-block px-5 py-2.5 rounded-full bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] font-semibold text-sm transition">
                                Mulai Funssessment
                            </a>
                        </div>
                    </div>

                    {{-- Slide 2: Seberapa Siap + Radar + Stats --}}
                    <div class="w-full shrink-0 min-h-[460px] md:min-h-[500px] bg-[#0F2C5C] text-white relative flex flex-col">
                        <div class="flex-1 pl-16 pr-16 md:pl-20 md:pr-20 pt-10 md:pt-14 pb-6 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                            <div>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400 text-[#0F2C5C] text-xs font-semibold mb-4">
                                    ★ Temukan Jurusanmu
                                </span>
                                <h1 class="text-3xl md:text-4xl font-bold leading-tight mb-3">
                                    Seberapa Siap Kamu di<br>Era Digital?
                                </h1>
                                <p class="text-white/80 text-sm md:text-base mb-6 leading-relaxed">
                                    Ikuti Funssessment, ketahui profil kemampuan digitalmu, dan dapatkan rekomendasi — Sistem Informasi atau Teknik Informatika UKRIDA.
                                </p>
                                <div class="flex flex-wrap gap-3">
                                    <a href="{{ route('register') }}" class="inline-block px-5 py-2.5 rounded-full bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] font-semibold text-sm transition">
                                        Mulai Funssessment Gratis →
                                    </a>
                                    <a href="#cara-kerja" class="inline-block px-5 py-2.5 rounded-full border border-white/50 hover:bg-white/10 font-semibold text-sm transition">
                                        Pelajari Lebih Lanjut
                                    </a>
                                </div>
                            </div>

                            {{-- Radar chart preview --}}
                            <div class="flex justify-center md:justify-end">
                                <div class="bg-white rounded-2xl p-6 shadow-2xl w-full max-w-xs">
                                    <svg viewBox="-70 -10 420 300" class="w-full overflow-visible">
                                        @foreach ([1, 0.75, 0.5, 0.25] as $r)
                                            <polygon points="160,{{ 40 + 100*(1-$r) }} {{ 160 + 110*$r }},140 160,{{ 240 - 100*(1-$r) }} {{ 160 - 110*$r }},140"
                                                fill="none" stroke="#e2e8f0" stroke-width="1"/>
                                        @endforeach
                                        <line x1="160" y1="40" x2="160" y2="240" stroke="#e2e8f0"/>
                                        <line x1="50" y1="140" x2="270" y2="140" stroke="#e2e8f0"/>
                                        <polygon points="160,70 240,140 160,220 80,140"
                                            fill="#fbbf24" fill-opacity="0.30" stroke="#f59e0b" stroke-width="2"/>
                                        <circle cx="160" cy="70" r="4" fill="#f59e0b"/>
                                        <circle cx="240" cy="140" r="4" fill="#f59e0b"/>
                                        <circle cx="160" cy="220" r="4" fill="#f59e0b"/>
                                        <circle cx="80" cy="140" r="4" fill="#f59e0b"/>
                                        <text x="160" y="24" text-anchor="middle" font-size="13" font-weight="600" fill="#0F2C5C">Literasi Digital</text>
                                        <text font-size="13" font-weight="600" fill="#0F2C5C" text-anchor="start">
                                            <tspan x="285" y="135">Logika</tspan>
                                            <tspan x="285" y="153">Komputasi</tspan>
                                        </text>
                                        <text x="160" y="268" text-anchor="middle" font-size="13" font-weight="600" fill="#0F2C5C">Comp. Thinking</text>
                                        <text font-size="13" font-weight="600" fill="#0F2C5C" text-anchor="end">
                                            <tspan x="35" y="135">Digital</tspan>
                                            <tspan x="35" y="153">Problem Solving</tspan>
                                        </text>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Stats bar --}}
                        <div class="bg-[#0a1a35] px-8 md:px-12 py-5 mt-auto">
                            <div class="grid grid-cols-4 gap-4">
                                @foreach ([
                                    ['500+', 'Siswa'],
                                    ['4', 'Kategori'],
                                    ['2', 'Jurusan'],
                                    ['100%', 'Gratis'],
                                ] as $stat)
                                    <div class="text-center">
                                        <div class="text-2xl md:text-3xl font-bold text-amber-400">{{ $stat[0] }}</div>
                                        <div class="text-[10px] md:text-xs text-white/70 mt-1">{{ $stat[1] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Dots --}}
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-10" id="hero-dots">
                    <button type="button" data-hero-go="0" class="h-2 rounded-full bg-amber-400 w-6 transition-all cursor-pointer"></button>
                    <button type="button" data-hero-go="1" class="h-2 rounded-full bg-white/50 w-2 transition-all cursor-pointer"></button>
                </div>
              </div>

              {{-- Arrows (di dalam banner, sisi kiri & kanan) --}}
              <button type="button" data-hero-prev
                  class="absolute left-3 md:left-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/85 backdrop-blur hover:bg-white text-[#0F2C5C] flex items-center justify-center shadow-md hover:shadow-lg transition z-20 cursor-pointer">
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
              </button>
              <button type="button" data-hero-next
                  class="absolute right-3 md:right-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/85 backdrop-blur hover:bg-white text-[#0F2C5C] flex items-center justify-center shadow-md hover:shadow-lg transition z-20 cursor-pointer">
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
              </button>
            </div>
        </div>

        <script>
            (() => {
                const track = document.getElementById('hero-track');
                const dots = document.querySelectorAll('#hero-dots [data-hero-go]');
                const total = 2;
                let idx = 0, timer;
                const go = i => {
                    idx = (i + total) % total;
                    track.style.transform = `translateX(-${idx * 100}%)`;
                    dots.forEach((d, j) => {
                        d.className = `h-2 rounded-full transition-all ${j === idx ? 'bg-amber-400 w-6' : 'bg-white/50 w-2'}`;
                    });
                };
                const auto = () => { clearInterval(timer); timer = setInterval(() => go(idx + 1), 6000); };
                document.querySelector('[data-hero-prev]').addEventListener('click', () => { go(idx - 1); auto(); });
                document.querySelector('[data-hero-next]').addEventListener('click', () => { go(idx + 1); auto(); });
                dots.forEach(d => d.addEventListener('click', () => { go(+d.dataset.heroGo); auto(); }));

                // Touch swipe
                let sx = 0;
                track.addEventListener('touchstart', e => { sx = e.touches[0].clientX; }, { passive: true });
                track.addEventListener('touchend', e => {
                    const dx = e.changedTouches[0].clientX - sx;
                    if (Math.abs(dx) > 50) { go(idx + (dx < 0 ? 1 : -1)); auto(); }
                }, { passive: true });

                auto();
            })();
        </script>
    </section>

    {{-- Kenapa --}}
    <section class="bg-white">
        <div class="max-w-6xl mx-auto px-6 py-12">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl md:text-2xl font-bold text-[#0F2C5C]">Kenapa Pemetaan Digital Penting?</h2>
                <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-full border border-slate-300 hover:border-amber-400 text-xs font-medium text-[#0F2C5C] transition">Daftar sekarang</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                @foreach ([
                    ['🧭', 'Belajar Lebih Terarah', 'Dari ratusan pilihan jurusan, profil kemampuan digitalmu jadi penunjuk arah yang jelas.'],
                    ['🎯', 'Pilihan Lebih Yakin', 'Tidak lagi ragu memilih SI atau TI — rekomendasi disusun dari skor kompetensi pribadimu.'],
                    ['💼', 'Siap Hadapi Dunia Nyata', 'Kemampuan digital adalah bekal utama untuk berkarier di era industri 4.0.'],
                    ['🎓', 'Langkah Awal Di UKRIDA', 'Puluhan tahun UKRIDA mendampingi mahasiswa dengan kurikulum berkualitas dan relevan.'],
                ] as $card)
                    <div class="bg-white border border-slate-200 rounded-xl p-5">
                        <div class="text-2xl mb-2">{{ $card[0] }}</div>
                        <h3 class="font-semibold mb-1 text-sm text-[#0F2C5C]">{{ $card[1] }}</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">{{ $card[2] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Rekomendasi Jurusan --}}
    <section class="bg-white py-14">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-2xl md:text-3xl font-bold text-center text-[#0F2C5C]">Kamu Akan Mendapat Rekomendasi Jurusan</h2>
            <div class="w-14 h-1 bg-amber-400 mx-auto mt-2 mb-10 rounded-full"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ([
                    [
                        'tag' => 'Sistem Informasi',
                        'tagBg' => 'bg-blue-100 text-blue-700',
                        'title' => 'Sistem Informasi (SI)',
                        'desc' => 'Fokus pada pemanfaatan teknologi untuk mendukung proses bisnis dan pengambilan keputusan organisasi.',
                        'careers' => ['Business Analyst', 'UI/UX Designer', 'Product Manager'],
                    ],
                    [
                        'tag' => 'Teknik Informatika',
                        'tagBg' => 'bg-amber-100 text-amber-700',
                        'title' => 'Teknik Informatika (TI)',
                        'desc' => 'Fokus pada pengembangan software, algoritma, dan infrastruktur teknologi informasi.',
                        'careers' => ['Software Engineer', 'Data Scientist', 'AI/ML Engineer'],
                    ],
                ] as $rec)
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-5">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-semibold mb-2 {{ $rec['tagBg'] }}">{{ $rec['tag'] }}</span>
                        <h3 class="text-base font-bold text-[#0F2C5C] mb-2">{{ $rec['title'] }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">{{ $rec['desc'] }}</p>
                        <ul class="space-y-1.5">
                            @foreach ($rec['careers'] as $career)
                                <li class="flex items-center gap-2 text-xs text-slate-700">
                                    <span class="text-amber-500">›</span>
                                    {{ $career }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cara Kerja --}}
    <section class="bg-slate-50 py-14" id="cara-kerja">
        <div class="max-w-5xl mx-auto px-6">
            <h2 class="text-2xl md:text-3xl font-bold text-center text-[#0F2C5C]">Bagaimana Cara Kerjanya?</h2>
            <div class="w-14 h-1 bg-amber-400 mx-auto mt-2 mb-10 rounded-full"></div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-4 relative">
                <div class="hidden md:block absolute top-7 left-[12.5%] right-[12.5%] h-0.5 bg-slate-200 z-0"></div>

                @foreach ([
                    ['1', 'Daftar', 'Isi data diri singkat', 'bg-amber-400 text-[#0F2C5C]'],
                    ['2', 'Funssessment', 'Mengerjakan challenge yang diberikan', 'bg-blue-500 text-white'],
                    ['3', 'Lihat Hasil', 'Radar profil digitalmu', 'bg-blue-500 text-white'],
                    ['4', 'Rekomendasi', 'SI atau TI cocoknya?', 'bg-amber-400 text-[#0F2C5C]'],
                ] as $step)
                    <div class="relative flex flex-col items-center text-center">
                        <div class="w-14 h-14 rounded-full {{ $step[3] }} flex items-center justify-center font-bold text-xl relative z-10 shadow-md">
                            {{ $step[0] }}
                        </div>
                        <h3 class="font-semibold text-[#0F2C5C] mt-4 text-sm">{{ $step[1] }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $step[2] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4 Kategori --}}
    <section class="bg-white py-14">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-2xl md:text-3xl font-bold text-center text-[#0F2C5C]">4 Kategori yang Diukur</h2>
            <div class="w-14 h-1 bg-amber-400 mx-auto mt-2 mb-10 rounded-full"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ([
                    ['📚', 'Literasi Digital', 'Kemampuan memahami, mengevaluasi, dan menggunakan informasi digital secara efektif dan etis.', 'bg-blue-50'],
                    ['🧠', 'Logika Komputasi', 'Kemampuan berpikir logis dan sistematis dalam menyelesaikan masalah berbasis aturan.', 'bg-emerald-50'],
                    ['💡', 'Computational Thinking', 'Kemampuan memecah masalah kompleks menjadi langkah-langkah sistematis yang dapat diselesaikan.', 'bg-amber-50'],
                    ['🧩', 'Digital Problem Solving', 'Kemampuan menggunakan teknologi digital untuk menyelesaikan masalah.', 'bg-rose-50'],
                ] as $cat)
                    <div class="border border-slate-200 rounded-xl p-5">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-lg {{ $cat[3] }} flex items-center justify-center text-xl shrink-0">{{ $cat[0] }}</div>
                            <div>
                                <h3 class="font-semibold text-[#0F2C5C] text-sm mb-1">{{ $cat[1] }}</h3>
                                <p class="text-xs text-slate-600 leading-relaxed">{{ $cat[2] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Program Studi Unggulan --}}
    <section class="bg-slate-50 py-14">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex items-end justify-between mb-4">
                <div>
                    <h2 class="text-xl md:text-2xl font-bold text-[#0F2C5C]">Program Studi Unggulan UKRIDA</h2>
                    <p class="text-xs text-slate-500 mt-1">Asesmen kami fokus merekomendasikan jurusan teknologi yang sesuai dengan profilmu.</p>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                @foreach ([
                    ['SISTEM INFORMASI', 'Cek Jurusan', 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=70', true, 'https://ukrida.ac.id/studyprogram/is/42/program-studi-sistem-informasi'],
                    ['INFORMATIKA', 'Cek Jurusan', 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=600&q=70', true, 'https://ukrida.ac.id/studyprogram/it/41/program-studi-informatika'],
                    ['MANAJEMEN', 'Cek Jurusan', 'https://images.unsplash.com/photo-1664575602276-acd073f104c1?auto=format&fit=crop&w=600&q=70', false, 'https://ukrida.ac.id/studyprogram/mn/31/program-studi-manajemen'],
                    ['PSIKOLOGI', 'Cek Jurusan', 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=600&q=70', false, 'https://ukrida.ac.id/studyprogram/ps/50/program-studi-psikologi'],
                    ['KEDOKTERAN', 'Cek Jurusan', 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=600&q=70', false, 'https://ukrida.ac.id/studyprogram/bm/10/program-studi-pendidikan-dokter'],
                ] as $prog)
                    <a href="{{ $prog[4] ?? '#' }}" target="_blank" class="relative aspect-[3/4] rounded-xl overflow-hidden group cursor-pointer block">
                        <img src="{{ $prog[2] }}" alt="{{ $prog[0] }}" class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-3 left-3 right-3 text-white">
                            <p class="font-bold text-xs tracking-wide leading-tight">{{ $prog[0] }}</p>
                            @if ($prog[1])
                                <p class="text-[10px] opacity-90 mt-0.5">{{ $prog[1] }}</p>
                            @endif
                        </div>
                        @if ($prog[3])
                            <span class="absolute top-3 left-3 px-2 py-0.5 rounded-full bg-amber-400 text-[#0F2C5C] text-[9px] font-bold">DIREKOMENDASIKAN</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-[#0F2C5C] text-white">
        <div class="max-w-4xl mx-auto px-6 py-14 text-center">
            <h2 class="text-2xl md:text-3xl font-bold mb-2">Siap Menemukan Potensi Digitalmu?</h2>
            <p class="text-white/70 text-sm mb-6">Gratis · Hasil langsung</p>
            <a href="{{ route('register') }}" class="inline-block px-6 py-3 rounded-full bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] font-semibold text-sm transition">
                Mulai Funssessment Sekarang →
            </a>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-[#0a1a35] text-slate-300">
        <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col md:flex-row md:items-center justify-between gap-4 text-xs">
            <div>
                <div class="font-bold text-white">UTP</div>
                <div class="text-slate-500 mt-1">Ukrida Tech Pulse by UKRIDA</div>
            </div>
            <nav class="flex flex-wrap gap-5">
                <a href="{{ route('tentang-kami') }}" class="hover:text-amber-400 transition">Tentang Kami</a>
                <a href="{{ route('kebijakan-privasi') }}" class="hover:text-amber-400 transition">Kebijakan Privasi</a>
                <a href="https://wa.me/6281280961970?text={{ urlencode('Halo Kak, saya ingin bertanya mengenai Funssessment UTP. Boleh dibantu?') }}"
                target="_blank"
                class="hover:text-amber-400 transition">
                    Bantuan
                </a>
                <a href="https://wa.me/6281280961970?"
                target="_blank"
                class="hover:text-amber-400 transition">
                    Kontak
                </a>
            </nav>
            <div class="text-slate-500">© {{ date('Y') }} UKRIDA. All rights reserved.</div>
        </div>
    </footer>
</div>
@endsection

@push('scripts')
<script>
    // Smooth scroll for all anchor links with navbar offset
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href').slice(1);
            if (!targetId) return;
            const target = document.getElementById(targetId);
            if (!target) return;
            e.preventDefault();
            const navbarHeight = document.querySelector('nav')?.offsetHeight ?? 70;
            const top = target.getBoundingClientRect().top + window.scrollY - navbarHeight - 16;
            window.scrollTo({ top, behavior: 'smooth' });
        });
    });
</script>
@endpush
