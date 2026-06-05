@extends('layouts.admin')
@section('title', ($school->exists ? 'Edit' : 'Tambah') . ' Sekolah — DSAP Admin')

@section('admin_content')
@php
    $isEdit = $school->exists;
    $action = $isEdit ? route('admin.schools.update', $school) : route('admin.schools.store');
    $selProv = old('province_id', $school->district?->regency?->province_id);
    $selReg  = old('regency_id', $school->district?->regency_id);
    $selDis  = old('district_id', $school->district_id);
@endphp

<div class="mb-6">
    <a href="{{ route('admin.schools.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← Kembali</a>
    <h1 class="text-2xl font-bold text-[#0F2C5C] mt-1">{{ $isEdit ? 'Edit' : 'Tambah' }} Sekolah</h1>
</div>

<form action="{{ $action }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 max-w-3xl">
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
