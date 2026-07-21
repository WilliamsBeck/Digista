@extends('layouts.admin')
@section('title', 'Data Sekolah — Digista Admin')

@section('admin_content')
<div class="flex flex-wrap items-start justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-[#0F2C5C]">Data Sekolah</h1>
        <p class="text-slate-500 text-sm mt-1">Kelola daftar sekolah untuk dropdown pendaftaran siswa.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.schools.template') }}" class="px-3 py-2 text-xs rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition whitespace-nowrap">
            ⬇ Template
        </a>
        <button type="button" onclick="document.getElementById('importForm').classList.toggle('hidden')"
                class="px-3 py-2 text-xs rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition whitespace-nowrap flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
            Import
        </button>
        <a href="{{ route('admin.schools.create') }}" class="px-3 py-2 bg-[#0F2C5C] text-white text-xs rounded-xl hover:bg-[#0a1f42] transition font-semibold whitespace-nowrap">
            + Tambah
        </a>
    </div>
</div>

<form id="importForm" action="{{ route('admin.schools.import') }}" method="POST" enctype="multipart/form-data"
      class="hidden mb-6 bg-white rounded-2xl shadow-sm border border-slate-200 p-5 flex flex-col sm:flex-row gap-3">
    @csrf
    <input type="file" name="file" required accept=".xlsx,.xls,.csv"
           class="block w-full text-sm file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-[#0F2C5C] file:text-white file:font-medium hover:file:bg-[#0F2C5C]/90">
    <button class="px-5 py-2 rounded-full bg-amber-400 hover:bg-amber-500 text-[#0F2C5C] font-semibold whitespace-nowrap">Import</button>
</form>

{{-- Flash messages --}}
@if (session('status'))
    <div class="mb-4 flex items-center gap-2 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ session('status')['message'] }}
    </div>
@endif
@if (session('error'))
    <div class="mb-4 flex items-center gap-2 px-4 py-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-sm">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        {{ session('error') }}
    </div>
@endif

{{-- Filter Tabs --}}
<div class="flex flex-wrap items-center gap-2 mb-4">
    <a href="{{ route('admin.schools.index', ['filter' => 'all', 'q' => $q]) }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium transition
              {{ $filter === 'all' ? 'bg-[#0F2C5C] text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
        Semua
        <span class="inline-flex items-center justify-center min-w-[1.25rem] px-1.5 h-5 rounded-full text-xs
                     {{ $filter === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }}">
            {{ $countAll }}
        </span>
    </a>
    <a href="{{ route('admin.schools.index', ['filter' => 'active', 'q' => $q]) }}"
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
    <a href="{{ route('admin.schools.index', ['filter' => 'inactive', 'q' => $q]) }}"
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
    @if ($countTrashed > 0)
    <a href="{{ route('admin.schools.index', ['filter' => 'trashed', 'q' => $q]) }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium transition
              {{ $filter === 'trashed' ? 'bg-rose-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        Arsip
        <span class="inline-flex items-center justify-center min-w-[1.25rem] px-1.5 h-5 rounded-full text-xs
                     {{ $filter === 'trashed' ? 'bg-white/20 text-white' : 'bg-rose-50 text-rose-600' }}">
            {{ $countTrashed }}
        </span>
    </a>
    @endif
</div>

<form method="GET" class="mb-4">
    <input type="hidden" name="filter" value="{{ $filter }}">
    <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau alamat sekolah..."
           class="w-full px-4 py-2 rounded-full border border-slate-300 focus:outline-none focus:border-[#0F2C5C] text-sm">
</form>

{{-- Desktop table --}}
<div class="hidden md:block bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 text-left">
            <tr>
                <th class="px-4 py-3">Nama Sekolah</th>
                <th class="px-4 py-3">Kecamatan</th>
                <th class="px-4 py-3">Kab/Kota</th>
                <th class="px-4 py-3">Provinsi</th>
                <th class="px-4 py-3 text-center" title="Tambahan percobaan tes untuk siswa sekolah ini (di atas batas global) — kelola lewat Edit">Tambahan Tes</th>
                @if ($filter !== 'trashed')
                <th class="px-4 py-3 text-center">Status</th>
                @endif
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($schools as $s)
                <tr class="hover:bg-slate-50/50 transition {{ ! $s->is_active && $filter !== 'trashed' ? 'opacity-60' : '' }}" id="row-{{ $s->id }}">
                    <td class="px-4 py-3">
                        <p class="font-medium text-slate-900">{{ $s->name }}</p>
                        @if ($s->address)
                            <p class="text-xs text-slate-500 mt-0.5">{{ $s->address }}</p>
                        @endif
                        @if ($filter === 'trashed')
                            <span class="inline-flex items-center gap-1 mt-1 text-xs text-rose-400">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7"/></svg>
                                Diarsipkan {{ $s->deleted_at?->translatedFormat('d M Y') }}
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-slate-700">{{ $s->district->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-slate-700">{{ $s->district->regency->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-slate-700">{{ $s->district->regency->province->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-center">
                        @if ($s->activeExtraAttempts() > 0)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200"
                                  title="Tambahan percobaan aktif — kelola di halaman Edit">
                                +{{ $s->extra_attempts }}{{ $s->extra_attempts_until ? ' s.d. '.$s->extra_attempts_until->translatedFormat('d M') : '' }}
                            </span>
                        @else
                            <span class="text-slate-300">—</span>
                        @endif
                    </td>
                    @if ($filter !== 'trashed')
                    <td class="px-4 py-3 text-center">
                        <button type="button"
                                onclick="toggleActive({{ $s->id }}, this)"
                                data-active="{{ $s->is_active ? 'true' : 'false' }}"
                                title="{{ $s->is_active ? 'Klik untuk nonaktifkan' : 'Klik untuk aktifkan' }}"
                                class="group relative inline-flex items-center cursor-pointer">
                            <span class="toggle-track relative inline-block w-11 h-6 rounded-full transition-colors duration-300 ease-in-out
                                         {{ $s->is_active ? 'bg-emerald-500' : 'bg-slate-300' }}">
                                <span class="toggle-thumb absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-transform duration-300 ease-in-out
                                             {{ $s->is_active ? 'translate-x-5' : 'translate-x-0' }}">
                                </span>
                            </span>
                        </button>
                    </td>
                    @endif
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <div class="flex items-center justify-end gap-2">
                            @if ($filter === 'trashed')
                                {{-- Restore --}}
                                <form action="{{ route('admin.schools.restore', $s->id) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Pulihkan sekolah ini?')">
                                    @csrf
                                    <button type="submit" class="inline-block px-3 py-1.5 text-xs text-center rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition">
                                        Pulihkan
                                    </button>
                                </form>
                                {{-- Force Delete --}}
                                <form action="{{ route('admin.schools.force-delete', $s->id) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Hapus permanen sekolah ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="inline-block px-3 py-1.5 text-xs text-center rounded-lg bg-rose-600 text-white hover:bg-rose-700 transition">
                                        Hapus Permanen
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('admin.schools.edit', $s) }}" class="inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-[#0F2C5C] text-white hover:bg-[#0a1f42] transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.schools.destroy', $s) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Arsipkan sekolah ini? Sekolah akan dipindahkan ke arsip dan bisa dipulihkan kembali.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-rose-600 text-white hover:bg-rose-700 transition">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-10 text-center text-slate-500">
                        @if ($filter === 'trashed')
                            Tidak ada sekolah di arsip.
                        @elseif ($filter === 'inactive')
                            Tidak ada sekolah yang nonaktif.
                        @elseif ($filter === 'active')
                            Tidak ada sekolah aktif. <a href="{{ route('admin.schools.create') }}" class="text-[#0F2C5C] underline">Tambah sekarang</a>.
                        @else
                            Belum ada data sekolah.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Mobile card list --}}
<div class="md:hidden space-y-3">
    @forelse ($schools as $s)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 {{ ! $s->is_active && $filter !== 'trashed' ? 'opacity-70' : '' }}" id="card-{{ $s->id }}">
            <div class="flex items-start justify-between gap-2 mb-1">
                <p class="font-semibold text-slate-900 text-sm">{{ $s->name }}</p>
                @if ($filter !== 'trashed')
                <button type="button"
                        onclick="toggleActive({{ $s->id }}, this)"
                        data-active="{{ $s->is_active ? 'true' : 'false' }}"
                        class="group relative inline-flex items-center cursor-pointer shrink-0">
                    <span class="toggle-track relative inline-block w-9 h-5 rounded-full transition-colors duration-300 ease-in-out {{ $s->is_active ? 'bg-emerald-500' : 'bg-slate-300' }}">
                        <span class="toggle-thumb absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow-sm transition-transform duration-300 ease-in-out {{ $s->is_active ? 'translate-x-4' : 'translate-x-0' }}"></span>
                    </span>
                </button>
                @endif
            </div>
            @if ($s->address)
                <p class="text-xs text-slate-500 mt-0.5">{{ $s->address }}</p>
            @endif
            @if ($filter === 'trashed')
                <p class="text-xs text-rose-400 mt-1">🗑 Diarsipkan {{ $s->deleted_at?->translatedFormat('d M Y') }}</p>
            @endif
            <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-600">
                @if($s->district)
                    <span>📍 {{ $s->district->name }}</span>
                    <span>{{ $s->district->regency->name ?? '' }}</span>
                    <span>{{ $s->district->regency->province->name ?? '' }}</span>
                @endif
            </div>
            @if ($s->activeExtraAttempts() > 0)
                <p class="mt-2">
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                        Tambahan +{{ $s->extra_attempts }}{{ $s->extra_attempts_until ? ' s.d. '.$s->extra_attempts_until->translatedFormat('d M Y') : '' }}
                    </span>
                </p>
            @endif
            <div class="mt-3 flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
                @if ($filter === 'trashed')
                    <form action="{{ route('admin.schools.restore', $s->id) }}" method="POST" class="inline-block"
                          onsubmit="return confirm('Pulihkan sekolah ini?')">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 text-xs text-center rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition">
                            Pulihkan
                        </button>
                    </form>
                    <form action="{{ route('admin.schools.force-delete', $s->id) }}" method="POST" class="inline-block"
                          onsubmit="return confirm('Hapus permanen? Tidak dapat dibatalkan.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 text-xs text-center rounded-lg bg-rose-600 text-white hover:bg-rose-700 transition">
                            Hapus Permanen
                        </button>
                    </form>
                @else
                    <a href="{{ route('admin.schools.edit', $s) }}" class="inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-[#0F2C5C] text-white hover:bg-[#0a1f42] transition">
                        Edit
                    </a>
                    <form action="{{ route('admin.schools.destroy', $s) }}" method="POST" class="inline-block"
                          onsubmit="return confirm('Arsipkan sekolah ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-rose-600 text-white hover:bg-rose-700 transition">
                            Hapus
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <p class="text-center text-slate-500 py-10">
            @if ($filter === 'trashed') Tidak ada sekolah di arsip.
            @elseif ($filter === 'inactive') Tidak ada sekolah yang nonaktif.
            @else Belum ada data sekolah.
            @endif
        </p>
    @endforelse
</div>

<div class="mt-4">{{ $schools->links() }}</div>

{{-- Toast notification --}}
<div id="toast" class="fixed bottom-6 right-6 z-50 hidden">
    <div id="toast-inner" class="flex items-center gap-3 px-5 py-3 rounded-2xl shadow-lg text-sm font-medium text-white transition-all duration-300">
        <svg id="toast-icon" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"></svg>
        <span id="toast-msg"></span>
    </div>
</div>

<script>
const TOGGLE_URL_BASE = '{{ url("admin/schools") }}';
const CSRF_TOKEN      = '{{ csrf_token() }}';
const CURRENT_FILTER  = '{{ $filter }}';

async function toggleActive(schoolId, btnEl) {
    const row      = document.getElementById('row-' + schoolId);
    const card     = document.getElementById('card-' + schoolId);
    const track    = btnEl.querySelector('.toggle-track');
    const thumb    = btnEl.querySelector('.toggle-thumb');
    const isActive = btnEl.dataset.active === 'true';
    const newActive = !isActive;

    // Optimistic UI update
    applyToggleUI(track, thumb, btnEl, newActive);
    if (row)  row.classList.toggle('opacity-60', !newActive);
    if (card) card.classList.toggle('opacity-70', !newActive);

    try {
        const res = await fetch(`${TOGGLE_URL_BASE}/${schoolId}/toggle-active`, {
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

        // Jika sedang di tab filtered (active/inactive), baris tidak relevan lagi → hapus dari DOM
        const shouldRemove = (CURRENT_FILTER === 'active' && !data.is_active)
                          || (CURRENT_FILTER === 'inactive' && data.is_active);

        if (shouldRemove) {
            fadeRemove(row);
            fadeRemove(card);
        }

        // Update badge count di semua tab
        updateBadgeCounts(data.is_active ? 1 : -1);

    } catch (e) {
        // Revert on error
        applyToggleUI(track, thumb, btnEl, isActive);
        if (row)  row.classList.toggle('opacity-60', !isActive);
        if (card) card.classList.toggle('opacity-70', !isActive);
        showToast('Terjadi kesalahan. Coba lagi.', false);
    }
}

/** Fade-out kemudian hapus elemen dari DOM */
function fadeRemove(el) {
    if (!el) return;
    el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
    el.style.opacity    = '0';
    el.style.transform  = 'translateX(12px)';
    setTimeout(() => el.remove(), 420);
}

/** Update angka badge di tab Aktif dan Nonaktif.
 *  delta: +1 berarti baru diaktifkan, -1 berarti baru dinonaktifkan */
function updateBadgeCounts(delta) {
    const badges = document.querySelectorAll('[data-count-badge]');
    badges.forEach(b => {
        const type = b.dataset.countBadge; // 'active' | 'inactive' | 'all'
        const current = parseInt(b.textContent, 10);
        if (isNaN(current)) return;

        if (type === 'active')   b.textContent = Math.max(0, current + delta);
        if (type === 'inactive') b.textContent = Math.max(0, current - delta);
        // 'all' tidak berubah karena record masih ada di DB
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
