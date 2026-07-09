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
            @if ($question->media_type !== 'none')
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-slate-100 text-slate-600 capitalize">
                    {{ $question->media_type }}
                </span>
            @endif
            {{-- Status badge --}}
            @if ($question->is_active)
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs bg-emerald-50 text-emerald-700 font-medium border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                </span>
            @else
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs bg-slate-100 text-slate-500 font-medium border border-slate-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Nonaktif
                </span>
            @endif
        </div>
        <h1 class="text-xl font-bold text-[#0F2C5C] max-w-2xl leading-snug">{{ $question->question_text }}</h1>
    </div>
    <div class="shrink-0 ml-6 flex items-center gap-3">
        {{-- Toggle switch --}}
        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-500">Aktifkan soal</span>
            <button type="button"
                    id="toggle-btn"
                    onclick="toggleActive({{ $question->id }}, this)"
                    data-active="{{ $question->is_active ? 'true' : 'false' }}"
                    title="{{ $question->is_active ? 'Klik untuk nonaktifkan' : 'Klik untuk aktifkan' }}"
                    class="group relative inline-flex items-center cursor-pointer">
                <span class="toggle-track relative inline-block w-12 h-6 rounded-full transition-colors duration-300 ease-in-out
                             {{ $question->is_active ? 'bg-emerald-500' : 'bg-slate-300' }}">
                    <span class="toggle-thumb absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-transform duration-300 ease-in-out
                                 {{ $question->is_active ? 'translate-x-6' : 'translate-x-0' }}">
                    </span>
                </span>
            </button>
        </div>
        <a href="{{ route('admin.questions.edit', $question) }}"
           class="px-4 py-2 text-sm rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition">
            Edit Soal
        </a>
        <form action="{{ route('admin.questions.destroy', $question) }}" method="POST" class="inline-block"
              onsubmit="return confirm('Apakah Anda yakin ingin menghapus soal ini secara permanen? Data jawaban siswa untuk soal ini akan ikut dihapus, namun skor akhir mereka tidak akan berubah.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 text-sm rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 hover:border-rose-300 transition">
                Hapus
            </button>
        </form>
    </div>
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
                    <span class="flex gap-1.5 flex-wrap">
                        @foreach($opt->competencies as $comp)
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                {{ $comp->code }}: {{ (float) $comp->pivot->weight }}
                            </span>
                        @endforeach
                    </span>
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

{{-- Toast notification --}}
<div id="toast" class="fixed bottom-6 right-6 z-50 hidden">
    <div id="toast-inner" class="flex items-center gap-3 px-5 py-3 rounded-2xl shadow-lg text-sm font-medium text-white">
        <svg id="toast-icon" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"></svg>
        <span id="toast-msg"></span>
    </div>
</div>

<script>
const TOGGLE_URL_BASE = '{{ url("admin/questions") }}';
const CSRF_TOKEN      = '{{ csrf_token() }}';

async function toggleActive(questionId, btnEl) {
    const track    = btnEl.querySelector('.toggle-track');
    const thumb    = btnEl.querySelector('.toggle-thumb');
    const isActive = btnEl.dataset.active === 'true';
    const newActive = !isActive;

    // Optimistic UI
    applyToggleUI(track, thumb, btnEl, newActive);

    // Update badge in header
    const badge = document.querySelector('[data-status-badge]');

    try {
        const res = await fetch(`${TOGGLE_URL_BASE}/${questionId}/toggle-active`, {
            method : 'PATCH',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept'      : 'application/json',
                'Content-Type': 'application/json',
            },
        });

        if (!res.ok) throw new Error('Gagal');

        const data = await res.json();
        showToast(data.message, true);
        btnEl.title = data.is_active ? 'Klik untuk nonaktifkan' : 'Klik untuk aktifkan';

        // Reload page after short delay to update status badge properly
        setTimeout(() => location.reload(), 1200);
    } catch (e) {
        applyToggleUI(track, thumb, btnEl, isActive);
        showToast('Terjadi kesalahan. Coba lagi.', false);
    }
}

function applyToggleUI(track, thumb, btn, active) {
    btn.dataset.active = active ? 'true' : 'false';
    if (active) {
        track.classList.remove('bg-slate-300');
        track.classList.add('bg-emerald-500');
        thumb.classList.remove('translate-x-0');
        thumb.classList.add('translate-x-6');
    } else {
        track.classList.remove('bg-emerald-500');
        track.classList.add('bg-slate-300');
        thumb.classList.remove('translate-x-6');
        thumb.classList.add('translate-x-0');
    }
}

function showToast(message, success) {
    const toast  = document.getElementById('toast');
    const inner  = document.getElementById('toast-inner');
    const iconEl = document.getElementById('toast-icon');
    const msgEl  = document.getElementById('toast-msg');

    inner.className = `flex items-center gap-3 px-5 py-3 rounded-2xl shadow-lg text-sm font-medium text-white ${success ? 'bg-emerald-600' : 'bg-rose-600'}`;

    if (success) {
        iconEl.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>';
    } else {
        iconEl.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>';
    }

    msgEl.textContent = message;
    toast.classList.remove('hidden');
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => toast.classList.add('hidden'), 3000);
}
</script>
@endsection