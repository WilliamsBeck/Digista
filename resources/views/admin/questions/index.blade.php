@extends('layouts.admin')
@section('title', 'Bank Soal — Digista Admin')

@section('admin_content')
<div class="flex flex-wrap items-start justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-[#0F2C5C]">Bank Soal</h1>
        <p class="text-slate-500 text-sm mt-1">Total {{ $countAll }} soal tersimpan</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.competencies.index') }}"
           class="px-3 py-2 text-xs rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition hidden sm:inline-flex">
            Kelola Kompetensi
        </a>
        <button onclick="document.getElementById('importModal').classList.remove('hidden')"
                class="px-3 py-2 text-xs rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
            Import Soal
        </button>
        <a href="{{ route('admin.questions.create') }}"
           class="px-3 py-2 bg-[#0F2C5C] text-white text-xs rounded-xl hover:bg-[#0a1f42] transition font-semibold">
            + Tambah Soal
        </a>
    </div>
</div>

{{-- Flash messages --}}
@if (session('success'))
    <div class="mt-4 flex items-center gap-2 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ session('success') }}
    </div>
@endif
@if (session('error'))
    <div class="mt-4 flex items-center gap-2 px-4 py-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-sm">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        {{ session('error') }}
    </div>
@endif

{{-- Filter Tabs --}}
<div class="mt-5 flex items-center gap-2">
    <a href="{{ route('admin.questions.index', ['filter' => 'all']) }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium transition
              {{ $filter === 'all' ? 'bg-[#0F2C5C] text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
        Semua
        <span class="inline-flex items-center justify-center min-w-[1.25rem] px-1.5 h-5 rounded-full text-xs
                     {{ $filter === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }}">
            {{ $countAll }}
        </span>
    </a>
    <a href="{{ route('admin.questions.index', ['filter' => 'active']) }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium transition
              {{ $filter === 'active' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
        <span class="w-1.5 h-1.5 rounded-full {{ $filter === 'active' ? 'bg-white' : 'bg-emerald-500' }}"></span>
        Aktif
        <span class="inline-flex items-center justify-center min-w-[1.25rem] px-1.5 h-5 rounded-full text-xs
                     {{ $filter === 'active' ? 'bg-white/20 text-white' : 'bg-emerald-50 text-emerald-600' }}"
              data-count-badge="active">
            {{ $countActive }}
        </span>
    </a>
    <a href="{{ route('admin.questions.index', ['filter' => 'inactive']) }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium transition
              {{ $filter === 'inactive' ? 'bg-slate-500 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
        <span class="w-1.5 h-1.5 rounded-full {{ $filter === 'inactive' ? 'bg-white' : 'bg-slate-400' }}"></span>
        Nonaktif
        <span class="inline-flex items-center justify-center min-w-[1.25rem] px-1.5 h-5 rounded-full text-xs
                     {{ $filter === 'inactive' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }}"
              data-count-badge="inactive">
            {{ $countInactive }}
        </span>
    </a>
</div>

<div class="mt-4 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    {{-- Desktop Table --}}
    <table class="hidden md:table w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-slate-600 w-10">#</th>
                <th class="px-6 py-3 text-left font-semibold text-slate-600">Pertanyaan</th>
                <th class="px-6 py-3 text-center font-semibold text-slate-600">Pilihan</th>
                <th class="px-6 py-3 text-center font-semibold text-slate-600">Media</th>
                <th class="px-6 py-3 text-center font-semibold text-slate-600">Status</th>
                <th class="px-6 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($questions as $q)
            <tr class="hover:bg-slate-50 transition {{ ! $q->is_active ? 'opacity-60' : '' }}" id="row-{{ $q->id }}">
                <td class="px-6 py-4 text-slate-400">{{ $q->order_number }}</td>
                <td class="px-6 py-4 max-w-xs">
                    <p class="text-slate-800 font-medium line-clamp-2">{{ $q->question_text }}</p>
                    @if (! $q->is_active)
                        <span class="inline-flex items-center gap-1 mt-1 text-xs text-slate-400">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            Soal nonaktif
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 text-center">
                    @if ($q->answer_options_count === 4)
                        <span class="text-emerald-600 font-semibold">4/4 ✓</span>
                    @elseif ($q->answer_options_count < 2)
                        <span class="text-rose-500 font-semibold" title="Soal dengan kurang dari 2 pilihan tidak ditampilkan ke siswa">{{ $q->answer_options_count }}/4 ⚠</span>
                    @else
                        <span class="text-rose-500 font-semibold">{{ $q->answer_options_count }}/4</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-center">
                    @if ($q->media_type !== 'none')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-slate-100 text-slate-600 capitalize">
                            {{ $q->media_type }}
                        </span>
                    @else
                        <span class="text-slate-300">—</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-center">
                    <button type="button"
                            onclick="toggleActive({{ $q->id }}, this)"
                            data-active="{{ $q->is_active ? 'true' : 'false' }}"
                            title="{{ $q->is_active ? 'Klik untuk nonaktifkan' : 'Klik untuk aktifkan' }}"
                            class="group relative inline-flex items-center cursor-pointer">
                        <span class="toggle-track relative inline-block w-11 h-6 rounded-full transition-colors duration-300 ease-in-out
                                     {{ $q->is_active ? 'bg-emerald-500' : 'bg-slate-300' }}">
                            <span class="toggle-thumb absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-transform duration-300 ease-in-out
                                         {{ $q->is_active ? 'translate-x-5' : 'translate-x-0' }}">
                            </span>
                        </span>
                    </button>
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.questions.show', $q) }}"
                           class="inline-block w-16 py-1.5 text-xs text-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 transition">
                            Detail
                        </a>
                        <a href="{{ route('admin.questions.edit', $q) }}"
                           class="inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-[#0F2C5C] text-white hover:bg-[#0a1f42] transition">
                            Edit
                        </a>
                        <form action="{{ route('admin.questions.destroy', $q) }}" method="POST" class="inline-block"
                              onsubmit="return confirm('Hapus soal ini secara permanen?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-rose-600 text-white hover:bg-rose-700 transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                    @if ($filter === 'inactive')
                        Tidak ada soal yang sedang dinonaktifkan.
                    @elseif ($filter === 'active')
                        Tidak ada soal aktif. <a href="{{ route('admin.questions.create') }}" class="text-[#0F2C5C] underline">Tambah sekarang</a>.
                    @else
                        Belum ada soal. <a href="{{ route('admin.questions.create') }}" class="text-[#0F2C5C] underline">Tambah sekarang</a>.
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Mobile Card List --}}
<div class="md:hidden mt-4 space-y-3">
    @forelse ($questions as $q)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 {{ ! $q->is_active ? 'opacity-70' : '' }}">
            <div class="flex items-start justify-between gap-2 mb-2">
                <span class="text-xs font-medium text-slate-400">#{{ $q->order_number }}</span>
                <div class="flex items-center gap-2">
                    @if ($q->media_type !== 'none')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] bg-slate-100 text-slate-600 capitalize">
                            {{ $q->media_type }}
                        </span>
                    @endif
                    {{-- Toggle Switch --}}
                    <button type="button"
                            onclick="toggleActive({{ $q->id }}, this)"
                            data-active="{{ $q->is_active ? 'true' : 'false' }}"
                            class="group relative inline-flex items-center cursor-pointer">
                        <span class="toggle-track relative inline-block w-9 h-5 rounded-full transition-colors duration-300 ease-in-out {{ $q->is_active ? 'bg-emerald-500' : 'bg-slate-300' }}">
                            <span class="toggle-thumb absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow-sm transition-transform duration-300 ease-in-out {{ $q->is_active ? 'translate-x-4' : 'translate-x-0' }}"></span>
                        </span>
                    </button>
                </div>
            </div>
            
            <p class="text-slate-800 font-medium text-sm line-clamp-3 mb-2">{{ $q->question_text }}</p>
            
            <div class="flex items-center justify-between text-xs mt-3 pt-3 border-t border-slate-100">
                <div class="flex items-center gap-1.5">
                    <span class="text-slate-500">Pilihan:</span>
                    @if ($q->answer_options_count === 4)
                        <span class="text-emerald-600 font-semibold">4/4 ✓</span>
                    @elseif ($q->answer_options_count < 2)
                        <span class="text-rose-500 font-semibold" title="Soal dengan kurang dari 2 pilihan tidak ditampilkan ke siswa">{{ $q->answer_options_count }}/4 ⚠</span>
                    @else
                        <span class="text-rose-500 font-semibold">{{ $q->answer_options_count }}/4</span>
                    @endif
                </div>
                
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.questions.show', $q) }}" class="text-[#0F2C5C] font-medium hover:underline">Detail</a>
                    <a href="{{ route('admin.questions.edit', $q) }}" class="text-[#0F2C5C] font-medium hover:underline">Edit</a>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 text-center text-slate-500 text-sm">
            @if ($filter === 'inactive')
                Tidak ada soal yang sedang dinonaktifkan.
            @elseif ($filter === 'active')
                Tidak ada soal aktif. <a href="{{ route('admin.questions.create') }}" class="text-[#0F2C5C] underline">Tambah sekarang</a>.
            @else
                Belum ada soal. <a href="{{ route('admin.questions.create') }}" class="text-[#0F2C5C] underline">Tambah sekarang</a>.
            @endif
        </div>
    @endforelse
</div>
@if ($questions->hasPages())
    <div class="mt-4">{{ $questions->links() }}</div>
@endif

{{-- Import Modal --}}
<div id="importModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="document.getElementById('importModal').classList.add('hidden')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-[#0F2C5C]">Import Soal via Excel</h3>
            <button onclick="document.getElementById('importModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="mb-5 text-sm text-slate-500">
            Pastikan format file Excel sesuai dengan template yang disediakan.
            <a href="{{ route('admin.questions.template') }}" class="text-[#0F2C5C] underline font-medium block mt-1">
                ↓ Download Template Excel
            </a>
        </div>

        <form action="{{ route('admin.questions.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">File Excel (.xlsx/.csv) <span class="text-rose-500">*</span></label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                       class="block w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-[#0F2C5C] file:text-white file:font-medium hover:file:bg-[#0F2C5C]/90 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30">
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')"
                        class="px-4 py-2 text-sm text-slate-600 rounded-xl border border-slate-200 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-[#0F2C5C] text-white text-sm rounded-xl hover:bg-[#0a1f42] transition">
                    Upload & Import
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Toast notification --}}
<div id="toast" class="fixed bottom-6 right-6 z-50 hidden">
    <div id="toast-inner" class="flex items-center gap-3 px-5 py-3 rounded-2xl shadow-lg text-sm font-medium text-white transition-all duration-300">
        <svg id="toast-icon" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"></svg>
        <span id="toast-msg"></span>
    </div>
</div>

<script>
const TOGGLE_URL_BASE = '{{ url("admin/questions") }}';
const CSRF_TOKEN      = '{{ csrf_token() }}';
const CURRENT_FILTER  = '{{ $filter }}';

async function toggleActive(questionId, btnEl) {
    const row      = document.getElementById('row-' + questionId);
    const track    = btnEl.querySelector('.toggle-track');
    const thumb    = btnEl.querySelector('.toggle-thumb');
    const isActive = btnEl.dataset.active === 'true';
    const newActive = !isActive;

    // Optimistic UI update
    applyToggleUI(track, thumb, btnEl, newActive);
    if (row) row.classList.toggle('opacity-60', !newActive);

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

        // Jika sedang di tab filtered, baris tidak relevan lagi → hapus dari DOM
        const shouldRemove = (CURRENT_FILTER === 'active'   && !data.is_active)
                          || (CURRENT_FILTER === 'inactive' &&  data.is_active);
        if (shouldRemove) fadeRemove(row);

        // Update angka badge di tab Aktif & Nonaktif
        updateBadgeCounts(data.is_active ? 1 : -1);

    } catch (e) {
        // Revert on error
        applyToggleUI(track, thumb, btnEl, isActive);
        if (row) row.classList.toggle('opacity-60', !isActive);
        showToast('Terjadi kesalahan. Coba lagi.', false);
    }
}

/** Fade-out lalu hapus elemen dari DOM */
function fadeRemove(el) {
    if (!el) return;
    el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
    el.style.opacity    = '0';
    el.style.transform  = 'translateX(12px)';
    setTimeout(() => el.remove(), 420);
}

/** Update angka badge tab Aktif/Nonaktif.
 *  delta +1 = baru diaktifkan, -1 = baru dinonaktifkan */
function updateBadgeCounts(delta) {
    document.querySelectorAll('[data-count-badge]').forEach(b => {
        const type    = b.dataset.countBadge;
        const current = parseInt(b.textContent, 10);
        if (isNaN(current)) return;
        if (type === 'active')   b.textContent = Math.max(0, current + delta);
        if (type === 'inactive') b.textContent = Math.max(0, current - delta);
    });
}

function applyToggleUI(track, thumb, btn, active) {
    btn.dataset.active = active ? 'true' : 'false';
    if (active) {
        track.classList.remove('bg-slate-300');
        track.classList.add('bg-emerald-500');
        thumb.classList.remove('translate-x-0');
        thumb.classList.add('translate-x-5');
    } else {
        track.classList.remove('bg-emerald-500');
        track.classList.add('bg-slate-300');
        thumb.classList.remove('translate-x-5');
        thumb.classList.add('translate-x-0');
    }
}

function showToast(message, success) {
    const toast  = document.getElementById('toast');
    const inner  = document.getElementById('toast-inner');
    const iconEl = document.getElementById('toast-icon');
    const msgEl  = document.getElementById('toast-msg');

    inner.className = `flex items-center gap-3 px-5 py-3 rounded-2xl shadow-lg text-sm font-medium text-white transition-all duration-300 ${success ? 'bg-emerald-600' : 'bg-rose-600'}`;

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