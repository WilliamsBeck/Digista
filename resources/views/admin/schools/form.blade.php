@extends('layouts.admin')
@section('title', ($school->exists ? 'Edit' : 'Tambah') . ' Sekolah — Digista Admin')

@section('admin_content')
@php
    $isEdit = $school->exists;
    $action = $isEdit ? route('admin.schools.update', $school) : route('admin.schools.store');
    $selProv = old('province_id', $school->district?->regency?->province_id);
    $selReg  = old('regency_id', $school->district?->regency_id);
    $selDis  = old('district_id', $school->district_id);
@endphp

<div class="mb-6">
    <a href="{{ route('admin.schools.index') }}"
       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:border-slate-400 transition">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Kembali
    </a>
    <h1 class="text-2xl font-bold text-[#0F2C5C] mt-2">{{ $isEdit ? 'Edit' : 'Tambah' }} Sekolah</h1>
    @if ($isEdit)
        <p class="text-sm text-slate-500 mt-1">{{ $school->name }}</p>
    @endif
</div>

<div class="grid grid-cols-1 {{ $isEdit ? 'xl:grid-cols-2' : '' }} gap-6 items-start">
{{-- ── Kolom kiri: data sekolah ── --}}
<form action="{{ $action }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
        <span class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422A12.083 12.083 0 0121 13.5c0 2.485-4.03 4.5-9 4.5s-9-2.015-9-4.5c0-.98.31-1.9.84-2.922L12 14z"/></svg>
        </span>
        <div>
            <h2 class="font-semibold text-[#0F2C5C]">Data Sekolah</h2>
            <p class="text-xs text-slate-400">Identitas & lokasi sekolah</p>
        </div>
    </div>
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Sekolah <span class="text-rose-500">*</span></label>
            <input type="text" name="name" required value="{{ old('name', $school->name) }}"
                   class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#0F2C5C]">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Provinsi <span class="text-rose-500">*</span></label>
            <select id="province" required
                    class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#0F2C5C]">
                <option value="">-- Pilih Provinsi --</option>
                @foreach ($provinces as $p)
                    <option value="{{ $p->id }}" @selected($selProv == $p->id)>{{ $p->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kabupaten/Kota <span class="text-rose-500">*</span></label>
            <select id="regency" required
                    class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#0F2C5C]">
                <option value="">-- Pilih Kab/Kota --</option>
                @foreach ($regencies as $r)
                    <option value="{{ $r->id }}" @selected($selReg == $r->id)>{{ $r->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Kecamatan <span class="text-rose-500">*</span></label>
            <select name="district_id" id="district" required
                    class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#0F2C5C]">
                <option value="">-- Pilih Kecamatan --</option>
                @foreach ($districts as $d)
                    <option value="{{ $d->id }}" @selected($selDis == $d->id)>{{ $d->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
            <textarea name="address" rows="3"
                      class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#0F2C5C]">{{ old('address', $school->address) }}</textarea>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button class="px-6 py-2 rounded-full bg-amber-400 hover:bg-amber-500 text-[#0F2C5C] font-semibold">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}
        </button>
        <a href="{{ route('admin.schools.index') }}" class="px-6 py-2 rounded-full border border-slate-300 text-slate-700 hover:bg-slate-50">Batal</a>
    </div>
</form>

@if ($isEdit)
    {{-- ── Kolom kanan: tambahan percobaan tes ── --}}
    <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <div class="flex-1">
                    <h2 class="font-semibold text-[#0F2C5C]">Tambahan Percobaan Tes</h2>
                    <p class="text-xs text-slate-400">Berlaku untuk semua siswa sekolah ini, di atas batas global</p>
                </div>
            </div>

            {{-- Status berjalan --}}
            @if ($school->activeExtraAttempts() > 0)
                <div class="flex items-center justify-between gap-3 rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 mb-5">
                    <div class="flex items-center gap-2.5">
                        <span class="relative flex w-2 h-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full w-2 h-2 bg-amber-500"></span>
                        </span>
                        <p class="text-sm text-amber-900">
                            <strong>+{{ $school->extra_attempts }} percobaan</strong> sedang aktif
                        </p>
                    </div>
                    <span class="text-xs text-amber-700 whitespace-nowrap">
                        {{ $school->extra_attempts_until ? 's.d. '.$school->extra_attempts_until->translatedFormat('d M Y') : 'tanpa batas waktu' }}
                    </span>
                </div>
            @elseif ($school->extra_attempts > 0)
                <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 mb-5">
                    <p class="text-sm text-rose-700">Tambahan sebelumnya <strong>sudah berakhir</strong> pada {{ $school->extra_attempts_until->translatedFormat('d M Y') }}.</p>
                </div>
            @else
                <div class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-3 mb-5">
                    <p class="text-sm text-slate-500">Tidak ada tambahan percobaan aktif — siswa mengikuti batas global.</p>
                </div>
            @endif

            {{-- Form --}}
            <form action="{{ route('admin.schools.extra-attempts', $school) }}" method="POST" class="space-y-4">
                @csrf @method('PATCH')
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah Tambahan</label>
                        <input type="number" name="extra_attempts" min="0" max="50" value="{{ $school->extra_attempts }}"
                               class="w-full px-4 py-2 rounded-xl border border-slate-300 text-center focus:outline-none focus:border-[#0F2C5C]">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Berlaku Sampai</label>
                        <input type="date" name="valid_until" value="{{ $school->extra_attempts_until?->format('Y-m-d') }}"
                               min="{{ now()->format('Y-m-d') }}"
                               class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#0F2C5C]">
                    </div>
                </div>
                <button class="w-full px-5 py-2.5 rounded-xl bg-[#0F2C5C] hover:bg-[#0a1f42] text-white text-sm font-semibold transition">
                    Terapkan Tambahan
                </button>
                <ul class="text-xs text-slate-400 space-y-1 list-disc list-inside">
                    <li>Isi tanggal agar tambahan <strong>berakhir otomatis</strong> setelah event — tidak perlu reset manual.</li>
                    <li>Kosongkan tanggal = berlaku terus sampai dicabut.</li>
                    <li>Isi <strong>0</strong> untuk mencabut tambahan sekarang.</li>
                </ul>
            </form>
        </div>

        {{-- Riwayat --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center gap-3 mb-4">
                <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <div>
                    <h2 class="font-semibold text-[#0F2C5C]">Riwayat Tambahan Percobaan</h2>
                    <p class="text-xs text-slate-400">Jejak perubahan beserta admin yang melakukannya</p>
                </div>
            </div>

            @if ($bonusHistory->isEmpty())
                <p class="text-sm text-slate-400 italic py-2">Belum pernah ada tambahan percobaan untuk sekolah ini.</p>
            @else
                <ol class="relative border-l border-slate-200 ml-1.5 space-y-4">
                    @foreach ($bonusHistory as $h)
                        <li class="pl-5 relative">
                            <span class="absolute -left-[5px] top-1.5 w-2.5 h-2.5 rounded-full {{ $h->extra_attempts > 0 ? 'bg-amber-400' : 'bg-slate-300' }}"></span>
                            <div class="flex flex-wrap items-baseline justify-between gap-x-3">
                                <p class="text-sm text-slate-700">
                                    @if ($h->extra_attempts > 0)
                                        Tambahan <strong class="text-amber-700">+{{ $h->extra_attempts }} percobaan</strong>
                                        {{ $h->valid_until ? 'sampai '.$h->valid_until->translatedFormat('d M Y') : 'tanpa batas waktu' }}
                                    @else
                                        <strong class="text-slate-600">Tambahan dicabut</strong>
                                    @endif
                                </p>
                                <span class="text-xs text-slate-400 whitespace-nowrap">{{ $h->created_at->translatedFormat('d M Y · H:i') }}</span>
                            </div>
                            <p class="text-xs text-slate-400 mt-0.5">oleh {{ $h->admin->name ?? 'admin (terhapus)' }}</p>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </div>
@endif
</div>{{-- /grid --}}

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.min.css">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<style>
    .ts-control {
        border-radius: 0.75rem !important;
        border-color: rgb(203 213 225) !important;
        padding: 0.45rem 1rem !important;
        min-height: 42px;
    }
    .ts-wrapper.focus .ts-control { border-color: #0F2C5C !important; box-shadow: none !important; }
    .ts-dropdown { border-radius: 0.75rem; border-color: rgb(203 213 225); }
    .ts-dropdown .active { background: #0F2C5C; color: white; }
</style>
<script>
(function () {
    const provEl = document.getElementById('province');
    const regEl  = document.getElementById('regency');
    const disEl  = document.getElementById('district');
    const urlReg = "{{ url('admin/api/regencies') }}";
    const urlDis = "{{ url('admin/api/districts') }}";

    const tsOpts = {
        create: false,
        allowEmptyOption: true,
        maxOptions: 1000,
        placeholder: '-- Ketik untuk cari --',
    };

    const provTS = new TomSelect(provEl, tsOpts);
    const regTS  = new TomSelect(regEl, tsOpts);
    const disTS  = new TomSelect(disEl, tsOpts);

    async function fetchJSON(url) {
        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
        return res.ok ? res.json() : [];
    }
    function repopulate(ts, items) {
        ts.clear(true);
        ts.clearOptions();
        items.forEach(i => ts.addOption({ value: i.id, text: i.name }));
        ts.refreshOptions(false);
    }

    provTS.on('change', async (value) => {
        repopulate(regTS, []);
        repopulate(disTS, []);
        if (!value) return;
        repopulate(regTS, await fetchJSON(`${urlReg}/${value}`));
    });

    regTS.on('change', async (value) => {
        repopulate(disTS, []);
        if (!value) return;
        repopulate(disTS, await fetchJSON(`${urlDis}/${value}`));
    });
})();
</script>
@endsection
