@extends('layouts.admin')
@section('title', 'Dashboard Admin — Digista')

@section('admin_content')
<style>
    @keyframes dashRise {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .dash-rise { animation: dashRise .55s cubic-bezier(.22,.8,.36,1) both; }
    .dash-num  { font-variant-numeric: tabular-nums; letter-spacing: -0.02em; }
</style>

{{-- ═══ Hero ═══ --}}
<section class="dash-rise relative overflow-hidden rounded-3xl bg-[#0F2C5C] text-white">
    {{-- ornamen: cincin + titik + glow amber --}}
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute -top-24 -right-16 w-96 h-96 rounded-full border-[28px] border-white/5"></div>
        <div class="absolute top-10 right-40 w-40 h-40 rounded-full border-[14px] border-amber-400/20"></div>
        <div class="absolute -bottom-32 -left-20 w-80 h-80 rounded-full bg-gradient-to-tr from-amber-400/15 to-transparent blur-2xl"></div>
        <svg class="absolute bottom-6 right-8 w-32 h-32 text-white/10" fill="currentColor" viewBox="0 0 100 100">
            @for ($i = 0; $i < 5; $i++)
                @for ($j = 0; $j < 5; $j++)
                    <circle cx="{{ 10 + $i * 20 }}" cy="{{ 10 + $j * 20 }}" r="2.2"/>
                @endfor
            @endfor
        </svg>
    </div>

    <div class="relative px-7 py-8 lg:px-10 lg:py-10">
        <p class="text-[11px] font-semibold tracking-[0.22em] uppercase text-amber-300/90">Digista · Panel Administrasi</p>
        <div class="mt-2 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl lg:text-[28px] font-bold leading-tight">Selamat datang, {{ Auth::user()->name }}</h1>
                <p class="text-sm text-white/60 mt-1.5">{{ now()->translatedFormat('l, d F Y') }} — ringkasan aktivitas Digista hari ini.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.settings.assessment') }}"
                   class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-sm font-medium transition">
                    ⚙ Pengaturan Tes
                </a>
                <a href="{{ route('admin.questions.index') }}"
                   class="px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] text-sm font-semibold transition">
                    Kelola Bank Soal
                </a>
            </div>
        </div>
    </div>
    {{-- ruang untuk stat bar yang menindih --}}
    <div class="h-12"></div>
</section>

{{-- ═══ Stat bar menindih hero ═══ --}}
@php
    $stats = [
        ['label' => 'Total Siswa',        'value' => $studentCount,        'icon' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4z', 'tint' => 'text-blue-600 bg-blue-50'],
        ['label' => 'Asesmen Selesai',    'value' => $assessmentCompleted, 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'tint' => 'text-emerald-600 bg-emerald-50'],
        ['label' => 'Sedang Mengerjakan', 'value' => $activeNow,           'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'tint' => 'text-amber-600 bg-amber-50'],
        ['label' => 'Sekolah Terdaftar',  'value' => $schoolCount,         'icon' => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422A12.083 12.083 0 0121 13.5c0 2.485-4.03 4.5-9 4.5s-9-2.015-9-4.5c0-.98.31-1.9.84-2.922L12 14z', 'tint' => 'text-violet-600 bg-violet-50'],
        ['label' => 'Soal Aktif',         'value' => $questionCount,       'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4', 'tint' => 'text-rose-600 bg-rose-50'],
    ];
@endphp
<div class="dash-rise relative z-10 -mt-14 mx-4 lg:mx-8 mb-8" style="animation-delay:.08s">
    <div class="bg-white rounded-2xl shadow-lg shadow-slate-200/70 border border-slate-200 grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 divide-x divide-y md:divide-y-0 divide-slate-100 overflow-hidden">
        @foreach ($stats as $s)
            <div class="px-5 py-5 group hover:bg-slate-50/70 transition-colors">
                <div class="flex items-center gap-2.5 mb-2.5">
                    <span class="w-8 h-8 rounded-lg flex items-center justify-center {{ $s['tint'] }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $s['icon'] }}"/></svg>
                    </span>
                    <span class="text-xs font-medium text-slate-500">{{ $s['label'] }}</span>
                </div>
                <p class="dash-num text-[28px] font-bold text-[#0F2C5C] leading-none">{{ number_format($s['value'], 0, ',', '.') }}</p>
            </div>
        @endforeach
    </div>
</div>

{{-- ═══ Action banner leads (muncul hanya bila ada) ═══ --}}
@if ($leadsCount > 0)
    <div class="dash-rise mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50/60 px-5 py-4" style="animation-delay:.16s">
        <div class="flex items-center gap-3">
            <span class="relative flex w-2.5 h-2.5">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full w-2.5 h-2.5 bg-amber-500"></span>
            </span>
            <p class="text-sm text-amber-900">
                <strong>{{ number_format($leadsCount, 0, ',', '.') }} siswa</strong> belum di-follow-up oleh tim admisi.
            </p>
        </div>
        <a href="{{ route('admin.students.index') }}"
           class="px-4 py-2 rounded-xl bg-[#0F2C5C] text-white text-xs font-semibold hover:bg-[#0a1f42] transition">
            Follow-Up Sekarang →
        </a>
    </div>
@endif

{{-- ═══ Charts ═══ --}}
<div class="grid grid-cols-1 lg:grid-cols-5 gap-5 mb-5">
    <div class="dash-rise lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col" style="animation-delay:.22s">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-slate-400">Hasil Asesmen</p>
        <h2 class="font-semibold text-[#0F2C5C] mt-0.5">Distribusi Rekomendasi Jurusan</h2>
        <div class="relative flex-1 flex items-center justify-center min-h-[260px] mt-4">
            @if ($recommendationStats->sum('total') > 0)
                <canvas id="recommendationChart"></canvas>
            @else
                <div class="text-center px-6">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-300 mb-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                    </div>
                    <p class="text-sm font-medium text-slate-500">Belum ada hasil asesmen</p>
                    <p class="text-xs text-slate-400 mt-1">Grafik terisi otomatis begitu siswa pertama menyelesaikan tes.</p>
                </div>
            @endif
        </div>
    </div>

    <div class="dash-rise lg:col-span-3 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col" style="animation-delay:.28s">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-slate-400">Kompetensi</p>
                <h2 class="font-semibold text-[#0F2C5C] mt-0.5">Rata-rata Skor Kemampuan</h2>
            </div>
            <span class="text-[11px] px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 font-medium">skala 0–100</span>
        </div>
        <div class="relative flex-1 flex items-center justify-center min-h-[260px] mt-4">
            @if (array_sum($radarStats) > 0)
                <canvas id="radarChart"></canvas>
            @else
                <div class="text-center px-6">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-300 mb-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <p class="text-sm font-medium text-slate-500">Belum ada skor untuk dianalisis</p>
                    <p class="text-xs text-slate-400 mt-1">Radar 4 kompetensi (LD · LK · CT · DPS) muncul setelah ada asesmen selesai.</p>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ═══ Tren ═══ --}}
<div class="dash-rise bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-5" style="animation-delay:.34s">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-slate-400">Aktivitas</p>
            <h2 class="font-semibold text-[#0F2C5C] mt-0.5">Tren Penyelesaian Asesmen <span class="font-normal text-slate-400 text-sm">· 14 hari terakhir</span></h2>
        </div>
        <span class="dash-num text-xs px-3 py-1.5 rounded-full bg-[#0F2C5C] text-white font-semibold">
            {{ number_format(collect($dailyTrend)->sum('total'), 0, ',', '.') }} asesmen
        </span>
    </div>
    <div class="relative h-64 w-full mt-5">
        <canvas id="trendChart"></canvas>
    </div>
</div>

{{-- ═══ Pendaftar terbaru ═══ --}}
<div class="dash-rise bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden" style="animation-delay:.4s">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <div>
            <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-slate-400">Admisi</p>
            <h2 class="font-semibold text-[#0F2C5C] mt-0.5">Pendaftar Terbaru</h2>
        </div>
        <a href="{{ route('admin.students.index') }}"
           class="text-xs font-semibold text-[#0F2C5C] px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
            Lihat Semua →
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-slate-400 text-[11px] uppercase tracking-wider border-b border-slate-100">
                <tr>
                    <th class="px-6 py-3 font-semibold">Nama</th>
                    <th class="hidden md:table-cell px-6 py-3 font-semibold">Kontak</th>
                    <th class="hidden md:table-cell px-6 py-3 font-semibold">Sekolah</th>
                    <th class="hidden md:table-cell px-6 py-3 font-semibold">Minat</th>
                    <th class="px-6 py-3 font-semibold text-right">Daftar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($recentStudents as $student)
                <tr class="hover:bg-slate-50/70 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#0F2C5C] to-[#2a4d8f] flex items-center justify-center text-amber-300 text-sm font-bold shrink-0">
                                {{ strtoupper(mb_substr($student->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="font-medium text-slate-800 truncate">{{ $student->name }}</div>
                                <div class="text-xs text-slate-400">Kelas {{ $student->class_level ?? '-' }} · {{ $student->major ?? '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="hidden md:table-cell px-6 py-4">
                        <div class="text-slate-600">{{ $student->email }}</div>
                        @if($student->whatsapp)
                            @php
                                $wa = preg_replace('/[^0-9]/', '', $student->whatsapp);
                                if (str_starts_with($wa, '08')) {
                                    $wa = '62' . substr($wa, 1);
                                }
                            @endphp
                            <a href="https://wa.me/{{ $wa }}" target="_blank" class="inline-flex items-center gap-1 text-xs text-emerald-600 hover:underline mt-0.5">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                                {{ $student->whatsapp }}
                            </a>
                        @else
                            <div class="text-xs text-slate-300 mt-0.5">—</div>
                        @endif
                    </td>
                    <td class="hidden md:table-cell px-6 py-4 text-slate-600">
                        {{ $student->schoolRecord ? $student->schoolRecord->name : ($student->school ?? '—') }}
                    </td>
                    <td class="hidden md:table-cell px-6 py-4">
                        @if ($student->interest && $student->interest !== 'unsure')
                            <span class="inline-flex px-2.5 py-1 rounded-lg text-xs font-semibold bg-blue-50 text-blue-700">{{ $student->interest }}</span>
                        @else
                            <span class="inline-flex px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 text-slate-500">Belum tahu</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right text-xs text-slate-400 whitespace-nowrap">
                        {{ $student->created_at->diffForHumans() }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <p class="text-sm font-medium text-slate-400">Belum ada siswa terdaftar</p>
                        <p class="text-xs text-slate-300 mt-1">Pendaftar baru akan muncul di sini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;

        const navy = '#0F2C5C';
        const amber = '#fbbf24';
        const emerald = '#10b981';
        const slate = '#94a3b8';

        // 1. Doughnut rekomendasi
        const recCtx = document.getElementById('recommendationChart');
        if (recCtx) {
            const raw = @json($recommendationStats);
            new Chart(recCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: raw.map(r => r.label),
                    datasets: [{
                        data: raw.map(r => r.total),
                        backgroundColor: [navy, amber, emerald, slate],
                        borderWidth: 3,
                        borderColor: '#ffffff',
                        hoverOffset: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', padding: 16, font: { size: 12 } } }
                    }
                }
            });
        }

        // 2. Radar kompetensi
        const radarCtx = document.getElementById('radarChart');
        if (radarCtx) {
            new Chart(radarCtx.getContext('2d'), {
                type: 'radar',
                data: {
                    labels: ['Literasi Digital', 'Logika', 'Comp. Thinking', 'Problem Solving'],
                    datasets: [{
                        data: @json($radarStats),
                        backgroundColor: 'rgba(251, 191, 36, 0.22)',
                        borderColor: '#f59e0b',
                        borderWidth: 2,
                        pointBackgroundColor: '#f59e0b',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: '#f59e0b'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        r: {
                            min: 0, max: 100,
                            ticks: { stepSize: 25, display: false },
                            grid: { color: '#e2e8f0' },
                            angleLines: { color: '#e2e8f0' },
                            pointLabels: { font: { size: 12, weight: 500 }, color: '#475569' }
                        }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        }

        // 3. Tren garis
        const trendCtx = document.getElementById('trendChart');
        if (trendCtx) {
            const c = trendCtx.getContext('2d');
            const grad = c.createLinearGradient(0, 0, 0, 260);
            grad.addColorStop(0, 'rgba(15, 44, 92, 0.16)');
            grad.addColorStop(1, 'rgba(15, 44, 92, 0)');
            const raw = @json($dailyTrend);
            new Chart(c, {
                type: 'line',
                data: {
                    labels: raw.map(d => d.label),
                    datasets: [{
                        label: 'Asesmen Selesai',
                        data: raw.map(d => d.total),
                        borderColor: navy,
                        backgroundColor: grad,
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: true,
                        pointBackgroundColor: amber,
                        pointBorderColor: amber,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, color: '#94a3b8', font: { size: 11 } }, grid: { color: '#f1f5f9' }, border: { display: false } },
                        x: { ticks: { color: '#94a3b8', font: { size: 11 } }, grid: { display: false }, border: { display: false } }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        }
    });
</script>
@endpush
