@extends('layouts.admin')
@section('title', 'Dashboard Admin — DSAP')

@section('admin_content')
<h1 class="text-2xl font-bold text-[#0F2C5C]">Dashboard Admin</h1>
<p class="text-slate-500 text-sm mt-1">Selamat datang, {{ Auth::user()->name }}.</p>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <p class="text-sm text-slate-500">Total Siswa Terdaftar</p>
        <p class="text-3xl font-bold text-[#0F2C5C] mt-2">{{ $studentCount }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <p class="text-sm text-slate-500">Asesmen Selesai</p>
        <p class="text-3xl font-bold text-[#0F2C5C] mt-2">{{ $assessmentCompleted }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col justify-center items-start relative">
        <p class="text-sm text-slate-500 mb-1">Leads Belum Follow-Up</p>
        <div class="flex items-end gap-3 mb-3">
            <p class="text-3xl font-bold text-[#0F2C5C] leading-none">{{ $leadsCount }}</p>
            <p class="text-xs text-slate-400 mb-1">siswa</p>
        </div>
        <a href="{{ route('admin.students.index') }}" class="px-4 py-2 bg-[#0F2C5C] text-white text-sm rounded-xl hover:bg-[#0a1f42] transition w-full text-center">
            Lihat Data Siswa
        </a>
    </div>
</div>

<!-- Chart Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col">
        <h2 class="text-lg font-bold text-[#0F2C5C] mb-4">Distribusi Rekomendasi Jurusan</h2>
        <div class="relative flex-1 flex items-center justify-center min-h-[250px]">
            <canvas id="recommendationChart"></canvas>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col">
        <h2 class="text-lg font-bold text-[#0F2C5C] mb-4">Rata-rata Skor Kemampuan</h2>
        <div class="relative flex-1 flex items-center justify-center min-h-[250px]">
            <canvas id="radarChart"></canvas>
        </div>
    </div>
</div>

<div class="mt-4 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <h2 class="text-lg font-bold text-[#0F2C5C] mb-4">Tren Penyelesaian Asesmen (14 Hari Terakhir)</h2>
    <div class="relative h-64 w-full">
        <canvas id="trendChart"></canvas>
    </div>
</div>

<div class="mt-8 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-lg font-bold text-[#0F2C5C]">Pendaftar Terbaru</h2>
        <a href="{{ route('admin.students.index') }}" class="text-sm text-[#0F2C5C] hover:underline">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3">Nama</th>
                    <th class="hidden md:table-cell px-6 py-3">Email / WA</th>
                    <th class="hidden md:table-cell px-6 py-3">Sekolah</th>
                    <th class="hidden md:table-cell px-6 py-3">Minat</th>
                    <th class="hidden md:table-cell px-6 py-3">Waktu Daftar</th>
                    <th class="md:hidden px-6 py-3 text-right">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentStudents as $student)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4">
                        <div class="font-medium text-slate-800">{{ $student->name }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            Kelas {{ $student->class_level ?? '-' }} &bull; {{ $student->major ?? '-' }}
                        </div>
                    </td>
                    <td class="hidden md:table-cell px-6 py-4">
                        <div class="text-slate-800">{{ $student->email }}</div>
                        @if($student->whatsapp)
                            @php
                                $wa = preg_replace('/[^0-9]/', '', $student->whatsapp);
                                if (str_starts_with($wa, '08')) {
                                    $wa = '62' . substr($wa, 1);
                                }
                            @endphp
                            <a href="https://wa.me/{{ $wa }}" target="_blank" class="text-xs text-emerald-600 hover:underline">
                                {{ $student->whatsapp }}
                            </a>
                        @else
                            <div class="text-xs text-slate-500">-</div>
                        @endif
                    </td>
                    <td class="hidden md:table-cell px-6 py-4 text-slate-600">
                        {{ $student->schoolRecord ? $student->schoolRecord->name : ($student->school ?? '-') }}
                    </td>
                    <td class="hidden md:table-cell px-6 py-4 text-slate-600">
                        {{ $student->interest ?? '-' }}
                    </td>
                    <td class="hidden md:table-cell px-6 py-4 text-slate-500">
                        {{ $student->created_at->diffForHumans() }}
                    </td>
                    <td class="md:hidden px-6 py-4 text-right text-xs text-slate-500 whitespace-nowrap">
                        {{ $student->created_at->diffForHumans(null, true) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada data siswa terdaftar.</td>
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
        const primaryColor = '#0F2C5C';
        const accentColor = '#fbbf24'; // amber-400
        const emeraldColor = '#10b981';
        const slateColor = '#94a3b8';

        // 1. Recommendation Pie Chart
        const recCtx = document.getElementById('recommendationChart').getContext('2d');
        const recDataRaw = @json($recommendationStats);
        const recLabels = recDataRaw.map(r => r.label);
        const recData = recDataRaw.map(r => r.total);
        
        new Chart(recCtx, {
            type: 'doughnut',
            data: {
                labels: recLabels,
                datasets: [{
                    data: recData,
                    backgroundColor: [primaryColor, accentColor, emeraldColor, slateColor],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // 2. Radar Chart
        const radarCtx = document.getElementById('radarChart').getContext('2d');
        const radarStats = @json($radarStats);
        
        new Chart(radarCtx, {
            type: 'radar',
            data: {
                labels: ['Literasi Digital', 'Logika', 'Comp. Thinking', 'Problem Solving'],
                datasets: [{
                    label: 'Skor Rata-rata',
                    data: radarStats,
                    backgroundColor: 'rgba(251, 191, 36, 0.3)', // amber-400 with opacity
                    borderColor: '#f59e0b', // amber-500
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
                        min: 0,
                        max: 100,
                        ticks: { stepSize: 25, display: false }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });

        // 3. Line Chart for Daily Trend
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        const trendDataRaw = @json($dailyTrend);
        const trendLabels = trendDataRaw.map(d => d.label);
        const trendData = trendDataRaw.map(d => d.total);

        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: trendLabels,
                datasets: [{
                    label: 'Asesmen Selesai',
                    data: trendData,
                    borderColor: primaryColor,
                    backgroundColor: 'rgba(15, 44, 92, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: primaryColor,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
@endpush
