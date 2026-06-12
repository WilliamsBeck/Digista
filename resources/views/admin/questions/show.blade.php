@extends('layouts.admin')
@section('title', 'Detail Soal — DSAP Admin')

@section('admin_content')
<div class="flex items-center gap-3 mb-8">
    <a href="{{ route('admin.questions.index') }}" class="text-slate-400 hover:text-slate-600 transition">← Bank Soal</a>
    <span class="text-slate-300">/</span>
    <span class="text-slate-600 font-medium">Soal #{{ $question->order_number }}</span>
</div>

<div class="flex items-start justify-between">
    <div>
        <div class="flex items-center gap-2 mb-2">
            <span class="text-sm text-slate-400">{{ $question->assestment->title }}</span>
            @if ($question->media_type !== 'none')
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-slate-100 text-slate-600 capitalize">
                    {{ $question->media_type }}
                </span>
            @endif
        </div>
        <h1 class="text-xl font-bold text-[#0F2C5C] max-w-2xl leading-snug">{{ $question->question_text }}</h1>
    </div>
    <a href="{{ route('admin.questions.edit', $question) }}"
       class="shrink-0 ml-6 px-4 py-2 text-sm rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition">
        Edit Soal
    </a>
</div>

@if ($question->media_url)
    <div class="mt-4">
        <a href="{{ $question->media_url }}" target="_blank"
           class="text-sm text-[#0F2C5C] underline">{{ $question->media_url }}</a>
    </div>
@endif

{{-- Pilihan Jawaban --}}
<div class="mt-10">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-lg font-semibold text-[#0F2C5C]">Pilihan Jawaban</h2>
            <p class="text-xs text-slate-400 mt-0.5">
                {{ $question->answerOptions->count() }}/4 pilihan —
                @if ($question->answerOptions->count() === 4)
                    <span class="text-emerald-600 font-medium">Lengkap ✓</span>
                @else
                    <span class="text-rose-500 font-medium">Belum lengkap</span>
                @endif
            </p>
        </div>
        @if ($question->answerOptions->count() < 4)
            <a href="{{ route('admin.questions.answer-options.create', $question) }}"
               class="px-4 py-2 bg-[#0F2C5C] text-white text-sm rounded-xl hover:bg-[#0a1f42] transition">
                + Tambah Pilihan
            </a>
        @endif
    </div>

    <div class="space-y-3">
        @forelse ($question->answerOptions as $opt)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 flex items-start gap-4">
            <span class="shrink-0 w-8 h-8 rounded-full bg-[#0F2C5C] text-white text-sm font-bold flex items-center justify-center">
                {{ $opt->option_label }}
            </span>
            <div class="flex-1 min-w-0">
                <p class="text-slate-800 text-sm">{{ $opt->option_text }}</p>
                <div class="flex items-center gap-3 mt-2 text-xs text-slate-400">
                    <span>Kompetensi: <strong class="text-amber-700">{{ $opt->competency->code }}</strong></span>
                    <span>Bobot: <strong class="text-slate-600">{{ $opt->weight }}</strong></span>
                    @if ($opt->media_url)
                        <a href="{{ $opt->media_url }}" target="_blank" class="text-[#0F2C5C] underline">Media</a>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('admin.answer-options.edit', $opt) }}"
                   class="px-3 py-1 text-xs rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 transition">
                    Edit
                </a>
                <form method="POST" action="{{ route('admin.answer-options.destroy', $opt) }}"
                      onsubmit="return confirm('Hapus pilihan {{ $opt->option_label }}?')">
                    @csrf @method('DELETE')
                    <button class="px-3 py-1 text-xs rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center text-slate-400 text-sm">
            Belum ada pilihan jawaban.
            <a href="{{ route('admin.questions.answer-options.create', $question) }}" class="text-[#0F2C5C] underline ml-1">Tambah sekarang</a>.
        </div>
        @endforelse
    </div>
</div>
@endsection