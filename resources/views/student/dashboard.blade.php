@extends('layouts.app')

@section('title', 'Riwayat Funssestment — UTP')

@section('content')
<div class="min-h-screen">
    <nav class="bg-[#0F2C5C] text-white">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="https://upload.wikimedia.org/wikipedia/id/8/87/Ukrida_logobaru.png" alt="UTP Logo" class="w-9 h-9 object-contain bg-white rounded-full p-1">
                <span class="font-bold">UTP</span>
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
                <h1 class="text-2xl font-bold text-[#0F2C5C]">Riwayat Funssestment Saya</h1>
                <p class="text-sm text-slate-500 mt-1">Halo, {{ Auth::user()->name }} 👋 — {{ Auth::user()->school }}</p>
            </div>
            
            @if ($assestment)
                @if (!$session || in_array($session->status, ['submitted', 'expired']))
                    <form action="{{ route('student.assessment.start') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="px-5 py-2.5 rounded-full bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] font-semibold transition">
                            Mulai Tes Baru →
                        </button>
                    </form>
                @elseif ($session->status === 'in_progress' || $session->status === 'pending')
                    <a href="{{ route('student.assessment.quiz') }}"
                        class="px-5 py-2.5 rounded-full bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] font-semibold transition">
                        Lanjutkan Tes →
                    </a>
                @endif
            @else
                <button disabled
                    class="px-5 py-2.5 rounded-full bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] font-semibold transition disabled:opacity-60 disabled:cursor-not-allowed">
                    Mulai Tes Baru →
                </button>
            @endif
        </div>

        @if (!$session || !in_array($session->status, ['submitted', 'expired']))
            <div class="mt-8 bg-white border border-slate-200 rounded-2xl p-10 text-center">
                <div class="text-5xl mb-3">📝</div>
                <h2 class="font-semibold text-[#0F2C5C]">Belum ada riwayat funssestment</h2>
                <p class="text-sm text-slate-500 mt-2 max-w-md mx-auto">
                    {{ $assestment ? 'Kamu belum pernah mengerjakan funssestment. Klik tombol "Mulai Tes Baru" di atas untuk memulai.' : 'Modul funssestment akan tersedia di sprint berikutnya. Saat ini akunmu sudah aktif dan siap.' }}
                </p>
            </div>
        @else
            <div class="mt-8 bg-white border border-slate-200 rounded-2xl p-6">
                <h3 class="font-semibold text-[#0F2C5C] text-lg mb-4">Hasil Funssestment Terakhir</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                        <div class="text-sm text-slate-500 mb-1">Skor Akhir</div>
                        <div class="text-2xl font-bold text-[#0F2C5C]">{{ $session->final_score }}</div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                        <div class="text-sm text-slate-500 mb-1">Waktu Selesai</div>
                        <div class="text-lg font-medium text-[#0F2C5C]">{{ \Carbon\Carbon::parse($session->submitted_at)->format('d M Y, H:i') }}</div>
                    </div>
                </div>

                @if(count($recommendations) > 0)
                    <h4 class="font-medium text-[#0F2C5C] mb-3">Rekomendasi Jurusan:</h4>
                    <div class="space-y-3">
                        @foreach($recommendations as $rec)
                            <div class="flex items-center justify-between p-3 border border-slate-200 rounded-xl {{ $loop->first ? 'bg-amber-50 border-amber-200' : '' }}">
                                <div>
                                    <div class="font-medium text-[#0F2C5C]">{{ $rec->studyProgram->name }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Skor Kecocokan: {{ $rec->final_score }}</div>
                                </div>
                                <div class="text-sm px-3 py-1 rounded-full {{ $rec->label == 'sangat_direkomendasikan' ? 'bg-emerald-100 text-emerald-700' : ($rec->label == 'direkomendasikan' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-700') }}">
                                    {{ str_replace('_', ' ', Str::title($rec->label)) }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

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
