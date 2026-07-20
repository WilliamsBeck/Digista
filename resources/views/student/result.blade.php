@extends('layouts.app')

@section('title', 'Hasil Funssessment — UTP')

@push('head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<style>
    body { font-family: 'Inter', sans-serif; background: #f0f4f8; }

    .hero-card {
        background: linear-gradient(135deg, #0F2C5C 0%, #1a4a8a 100%);
        border-radius: 20px;
        color: white;
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }
    .hero-card::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 200px; height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
    }
    .hero-card::after {
        content: '';
        position: absolute;
        bottom: -40px; right: 60px;
        width: 120px; height: 120px;
        border-radius: 50%;
        background: rgba(255,255,255,0.04);
    }

    .score-ring {
        width: 100px; height: 100px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.6rem; font-weight: 800;
        position: relative;
        border: 4px solid rgba(255,255,255,0.2);
    }
    .score-ring-inner {
        width: 88px; height: 88px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        flex-direction: column;
        background: rgba(255,255,255,0.1);
        border: 3px solid rgba(255,200,50,0.6);
    }

    .badge-pill {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 4px 14px; border-radius: 999px;
        font-size: 0.75rem; font-weight: 700; letter-spacing: 0.05em;
        text-transform: uppercase;
    }
    .badge-mahir { background: #f59e0b; color: #1a1a1a; }
    .badge-berkembang { background: #3b82f6; color: white; }
    .badge-dasar { background: #64748b; color: white; }

    .comp-bar {
        height: 6px; border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
    }
    .comp-bar-fill {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #0F2C5C, #3b82f6);
        transition: width 1s ease;
    }

    .recommendation-card {
        background: linear-gradient(135deg, #0F2C5C 0%, #1e3a6e 100%);
        border-radius: 16px;
        color: white;
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }
    .recommendation-card::before {
        content: '';
        position: absolute;
        top: -30px; right: -30px;
        width: 130px; height: 130px;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
    }

    .alt-rec-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        display: flex; align-items: center; justify-content: space-between;
        transition: box-shadow 0.2s;
    }
    .alt-rec-card:hover { box-shadow: 0 4px 15px rgba(0,0,0,0.07); }

    .cert-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.5rem;
    }

    .cert-preview {
        background: linear-gradient(135deg, #0F2C5C 0%, #1a4a8a 100%);
        border-radius: 12px;
        padding: 1.25rem;
        color: white;
        font-size: 0.8rem;
        margin-bottom: 1rem;
    }
    .cert-preview-title { font-weight: 700; font-size: 0.95rem; margin-bottom: 4px; }
    .cert-preview-sub { opacity: 0.7; font-size: 0.72rem; }

    .next-step-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.25rem;
        text-align: center;
        transition: all 0.2s;
        text-decoration: none;
        color: inherit;
    }
    .next-step-card:hover {
        border-color: #0F2C5C;
        box-shadow: 0 4px 14px rgba(15, 44, 92, 0.12);
        transform: translateY(-2px);
    }

    .radar-container {
        position: relative;
        height: 220px;
    }

    .explore-banner {
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        border-radius: 16px;
        color: white;
        padding: 1.75rem 2rem;
    }
</style>
@endpush

@section('content')
@php
    $displayedRecs = $recommendations->whereIn('studyProgram.code', ['SI', 'TI', 'IF']);
    $sumFinalScore = $displayedRecs->sum('final_score');
    if ($sumFinalScore <= 0) $sumFinalScore = 1; // Prevent division by zero

    $topRec = $recommendations->first();
    $isTopSIorTI = $topRec && in_array($topRec->studyProgram->code, ['SI', 'TI', 'IF']);
    $finalScore = $session->final_score ?? 0;

    // Badge berdasar skor
    if ($finalScore >= 75) { $badge = 'Mahir'; $badgeClass = 'badge-mahir'; }
    elseif ($finalScore >= 50) { $badge = 'Berkembang'; $badgeClass = 'badge-berkembang'; }
    else { $badge = 'Dasar'; $badgeClass = 'badge-dasar'; }

    // Nama kompetensi
    $compNames = [
        'LD'  => 'Literasi Digital',
        'LK'  => 'Logika Komputasi',
        'CT'  => 'Computational Thinking',
        'DPS' => 'Design & Problem Solving',
    ];
@endphp

<div class="min-h-screen">
    {{-- Navbar --}}
    <nav class="bg-[#0F2C5C] text-white">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/ukrida-logo.png') }}" alt="UTP" class="w-9 h-9 object-contain">
                <span class="font-bold">UTP</span>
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

    <main class="max-w-5xl mx-auto px-6 py-8">

        @if (session('status'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 text-emerald-700 text-sm">{{ session('status') }}</div>
        @endif

        {{-- HERO SCORE CARD --}}
        <div class="hero-card mb-6">
            <div class="flex flex-col md:flex-row md:items-center gap-6 relative z-10">
                <div class="flex items-center gap-5">
                    <div class="score-ring">
                        <div class="score-ring-inner">
                            <span class="text-[9px] opacity-80 font-bold uppercase tracking-wider mb-0.5 text-white/70">LEVEL</span>
                            <span class="text-[11px] sm:text-xs font-extrabold text-white uppercase text-center leading-tight px-1">{{ $badge }}</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-white text-lg font-bold mb-0.5">{{ Auth::user()->name }}</p>
                        <p class="text-white/60 text-xs mb-2">{{ Auth::user()->school }} · Kelas {{ Auth::user()->class_level }}</p>
                    </div>
                </div>
                <div class="md:ml-auto text-right text-sm text-white/50">
                    <div>Selesai: {{ \Carbon\Carbon::parse($session->submitted_at)->format('d M Y, H:i') }}</div>
                    <div class="mt-1">
                        @if (($attemptsLeft ?? 0) > 0)
                            <form action="{{ route('student.assessment.start') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="mt-2 px-4 py-1.5 rounded-full border border-white/30 hover:bg-white/10 transition text-xs text-white">
                                    Ulangi Tes → <span class="text-white/50">(sisa {{ $attemptsLeft }}x)</span>
                                </button>
                            </form>
                        @else
                            <span class="inline-block mt-2 px-4 py-1.5 rounded-full border border-white/15 text-xs text-white/40 cursor-not-allowed">
                                Batas percobaan tercapai
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-6">
            {{-- Radar Chart --}}
            <div class="md:col-span-2 bg-white rounded-2xl border border-slate-200 p-5">
                <h3 class="font-semibold text-[#0F2C5C] text-sm mb-4">Profil Kemampuan Digital</h3>
                <div class="radar-container">
                    <canvas id="radarChart"></canvas>
                </div>
            </div>

            {{-- Competency Breakdown --}}
            <div class="md:col-span-3 bg-white rounded-2xl border border-slate-200 p-5">
                <h3 class="font-semibold text-[#0F2C5C] text-sm mb-4">Detail Kompetensi</h3>
                <div class="space-y-4">
                    @foreach(['LD' => $session->score_ld, 'LK' => $session->score_lk, 'CT' => $session->score_ct, 'DPS' => $session->score_dps] as $code => $score)
                        @php 
                            $score = round($score ?? 0, 1); 
                            if ($score >= 75) { $lvl = 'Mahir'; $lvlCls = 'text-amber-600 bg-amber-50 border-amber-200'; }
                            elseif ($score >= 50) { $lvl = 'Berkembang'; $lvlCls = 'text-blue-600 bg-blue-50 border-blue-200'; }
                            else { $lvl = 'Dasar'; $lvlCls = 'text-slate-600 bg-slate-50 border-slate-200'; }
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1.5">
                                <span class="font-medium text-slate-700">{{ $compNames[$code] }}</span>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-[#0F2C5C]">{{ $score }}</span>
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded border {{ $lvlCls }}">{{ strtoupper($lvl) }}</span>
                                </div>
                            </div>
                            <div class="comp-bar">
                                <div class="comp-bar-fill" style="width: {{ $score }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- RECOMMENDATION --}}
        @if($isTopSIorTI)
            <div class="recommendation-card mb-6 relative z-10">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                    <div>
                        <p class="text-amber-400 font-bold text-xs uppercase tracking-widest mb-1">⭐ Rekomendasi Utama</p>
                        <h2 class="text-3xl font-extrabold text-white mb-1">{{ $topRec->studyProgram->name }}</h2>
                        <p class="text-white/60 text-sm">{{ $topRec->studyProgram->description }}</p>
                    </div>
                    <div class="text-left md:text-right">
                        <div class="text-white/50 text-xs mb-1">Persentase Kecocokan</div>
                        <div class="text-3xl font-extrabold text-amber-400">{{ round(($topRec->final_score / $sumFinalScore) * 100) }}%</div>
                    </div>
                </div>

                @if($recommendations->count() > 1)
                    <div class="mt-5 pt-4 border-t border-white/10">
                        <p class="text-white/50 text-xs mb-3 uppercase tracking-wider">Alternatif Lainnya</p>
                        <div class="space-y-2">
                            @foreach($recommendations->skip(1)->whereIn('studyProgram.code', ['SI', 'TI', 'IF']) as $altRec)
                                <div class="flex items-center justify-between bg-white/10 rounded-xl px-4 py-2.5">
                                    <span class="text-white font-medium text-sm">{{ $altRec->studyProgram->name }}</span>
                                    <span class="text-white/60 text-sm font-bold">{{ round(($altRec->final_score / $sumFinalScore) * 100) }}%</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @else
            {{-- Explore Banner — jika top bukan SI/TI --}}
            <div class="explore-banner mb-6">
                <p class="font-bold text-lg mb-1">🔍 Kamu masih perlu eksplorasi nih!</p>
                <p class="text-white/80 text-sm leading-relaxed">
                    Profil kompetensi kamu saat ini belum menunjukkan kecocokan yang kuat dengan Sistem Informasi atau Teknik Informatika. Jangan khawatir — ini bukan akhir! Kamu bisa memperkuat kemampuanmu dan mencoba lagi.
                </p>
                <div class="mt-4 flex gap-3 flex-wrap">
                    @foreach($recommendations->whereIn('studyProgram.code', ['SI', 'TI', 'IF']) as $rec)
                        <div class="bg-white/20 rounded-xl px-4 py-2 text-sm">
                            <span class="font-semibold">{{ $rec->studyProgram->name }}</span>
                            <span class="opacity-70 ml-2">{{ round(($rec->final_score / $sumFinalScore) * 100) }}%</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- CERTIFICATE + NEXT STEPS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            {{-- Certificate --}}
            <div class="cert-card">
                <h3 class="font-semibold text-[#0F2C5C] text-sm mb-3">Sertifikat Digitalmu</h3>
                <div class="cert-preview">
                    <div class="cert-preview-title">UTP — Ukrida Tech Pulse</div>
                    <div class="cert-preview-sub">Sertifikat ini diberikan kepada</div>
                    <div class="font-bold text-base mt-1">{{ Auth::user()->name }}</div>
                    <div class="cert-preview-sub mt-1">{{ Auth::user()->school }} · {{ $badge }}</div>
                </div>
                <a href="{{ route('student.assessment.certificate') }}" target="_blank"
                   class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-[#0F2C5C] text-white text-sm font-semibold hover:bg-[#1a4a8a] transition">
                    📄 Unduh Sertifikat PDF
                </a>
            </div>

            {{-- Next Steps --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <h3 class="font-semibold text-[#0F2C5C] text-sm mb-3">Apa Langkah Selanjutnya?</h3>
                <div class="space-y-2.5">
                    <a href="https://register.ukrida.ac.id/admisi/public" target="_blank"
                       class="next-step-card text-left block hover:shadow-md transition">
                        <div class="text-lg mb-1">🎓</div>
                        <div class="font-semibold text-[#0F2C5C] text-sm">Daftar ke UKRIDA</div>
                        <div class="text-xs text-slate-500 mt-0.5">Hubungi tim admission untuk info selengkapnya</div>
                    </a>

                    <a href="https://ukrida.ac.id/faculty/ftc/8/fakultas-teknologi-cerdas" target="_blank"
                       class="next-step-card text-left block hover:shadow-md transition">
                        <div class="text-lg mb-1">📚</div>
                        <div class="font-semibold text-[#0F2C5C] text-sm">Pelajari Jurusanmu</div>
                        <div class="text-xs text-slate-500 mt-0.5">Kenali kurikulum dan prospek karir jurusan pilihanmu</div>
                    </a>

                    <a href="https://wa.me/6281280961970?text={{ urlencode('Halo Kak, saya sudah mengikuti Funssessment UTP dan ingin bertanya mengenai pendaftaran UKRIDA') }}"
                       target="_blank"
                       class="next-step-card text-left block hover:shadow-md transition">
                        <div class="text-lg mb-1">💬</div>
                        <div class="font-semibold text-[#0F2C5C] text-sm">Tanya ke Admission</div>
                        <div class="text-xs text-slate-500 mt-0.5">Chat langsung dengan tim Admission UKRIDA</div>
                    </a>

                </div>
            </div>
        </div>

    </main>

    <footer class="text-center text-slate-400 text-xs py-6">
        © 2026 UKRIDA · Ukrida Tech Pulse (UTP)
    </footer>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('radarChart').getContext('2d');
    new Chart(ctx, {
        type: 'radar',
        data: {
            labels: ['Literasi Digital', ['Logika', 'Komputasi'], ['Computational', 'Thinking'], ['Design &', 'Problem Solving']],
            datasets: [{
                label: 'Kompetensi',
                data: [
                    {{ round($session->score_ld ?? 0, 1) }},
                    {{ round($session->score_lk ?? 0, 1) }},
                    {{ round($session->score_ct ?? 0, 1) }},
                    {{ round($session->score_dps ?? 0, 1) }},
                ],
                backgroundColor: 'rgba(15, 44, 92, 0.15)',
                borderColor: '#0F2C5C',
                borderWidth: 2,
                pointBackgroundColor: '#0F2C5C',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#f59e0b',
                pointBorderWidth: 2,
                pointRadius: 5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: { left: 15, right: 15, top: 15, bottom: 15 }
            },
            scales: {
                r: {
                    angleLines: { color: '#e2e8f0' },
                    grid: { color: '#e2e8f0' },
                    pointLabels: { font: { size: 10, family: 'Inter' }, color: '#475569' },
                    ticks: { display: false, stepSize: 25 },
                    min: 0, max: 100,
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
});
</script>
@endsection
