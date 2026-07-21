@extends('layouts.admin')
@section('title', 'Kecamatan — Digista Admin')

@section('admin_content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <a href="{{ route('admin.regions.index') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:border-slate-400 transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Wilayah
        </a>
        <h1 class="text-2xl font-bold text-[#0F2C5C] mt-2">Kecamatan</h1>
    </div>
    <button type="button" onclick="document.getElementById('addForm').classList.toggle('hidden')"
            class="px-3 py-2 bg-[#0F2C5C] text-white text-xs rounded-xl hover:bg-[#0a1f42] transition font-semibold whitespace-nowrap">+ Tambah Kecamatan</button>
</div>

<form id="addForm" action="{{ route('admin.regions.districts.store') }}" method="POST"
      class="hidden mb-6 bg-white rounded-2xl shadow-sm border border-slate-200 p-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
    @csrf
    <div class="relative" data-select-wrapper>
        <select id="addProvince" required onchange="this.blur()" class="w-full px-4 py-2 pr-10 appearance-none rounded-xl border border-slate-300 focus:outline-none focus:border-[#0F2C5C] focus:ring-1 focus:ring-[#0F2C5C] bg-white cursor-pointer transition-all">
            <option value="">-- Pilih Provinsi dulu --</option>
            @foreach ($provinces as $p) <option value="{{ $p->id }}">{{ $p->name }}</option> @endforeach
        </select>
        <div data-select-arrow class="pointer-events-none absolute inset-y-0 right-0 flex items-center justify-center w-10 text-slate-500" style="transition: transform 0.25s ease;">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </div>
    </div>
    <div class="relative" data-select-wrapper>
        <select name="regency_id" id="addRegency" required onchange="this.blur()" class="w-full px-4 py-2 pr-10 appearance-none rounded-xl border border-slate-300 focus:outline-none focus:border-[#0F2C5C] focus:ring-1 focus:ring-[#0F2C5C] bg-white cursor-pointer transition-all">
            <option value="">-- Pilih Kab/Kota --</option>
        </select>
        <div data-select-arrow class="pointer-events-none absolute inset-y-0 right-0 flex items-center justify-center w-10 text-slate-500" style="transition: transform 0.25s ease;">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </div>
    </div>
    <input type="text" name="name" required placeholder="Nama Kecamatan"
           class="sm:col-span-2 px-4 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#0F2C5C]">
    <button class="sm:col-span-2 px-5 py-2 rounded-full bg-amber-400 hover:bg-amber-500 text-[#0F2C5C] font-semibold">Simpan</button>
</form>

<form method="GET" class="mb-4 flex flex-col sm:flex-row gap-2">
    <div class="relative w-full sm:w-auto" data-select-wrapper>
        <select name="province_id" onchange="this.form.submit()" class="w-full px-4 py-2 pr-10 appearance-none rounded-full border border-slate-300 focus:outline-none focus:border-[#0F2C5C] focus:ring-1 focus:ring-[#0F2C5C] bg-white cursor-pointer transition-all text-sm">
            <option value="">Semua Provinsi</option>
            @foreach ($provinces as $p) <option value="{{ $p->id }}" @selected($provinceId == $p->id)>{{ $p->name }}</option> @endforeach
        </select>
        <div data-select-arrow class="pointer-events-none absolute inset-y-0 right-0 flex items-center justify-center w-10 text-slate-500" style="transition: transform 0.25s ease;">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </div>
    </div>
    @if ($provinceId)
        <div class="relative w-full sm:w-auto" data-select-wrapper>
            <select name="regency_id" onchange="this.form.submit()" class="w-full px-4 py-2 pr-10 appearance-none rounded-full border border-slate-300 focus:outline-none focus:border-[#0F2C5C] focus:ring-1 focus:ring-[#0F2C5C] bg-white cursor-pointer transition-all text-sm">
                <option value="">Semua Kab/Kota</option>
                @foreach ($regencies as $r) <option value="{{ $r->id }}" @selected($regencyId == $r->id)>{{ $r->name }}</option> @endforeach
            </select>
            <div data-select-arrow class="pointer-events-none absolute inset-y-0 right-0 flex items-center justify-center w-10 text-slate-500" style="transition: transform 0.25s ease;">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </div>
        </div>
    @endif
    <input type="text" name="q" value="{{ $q }}" placeholder="Cari kecamatan..."
           class="w-full px-4 py-2 rounded-full border border-slate-300 focus:outline-none focus:border-[#0F2C5C] text-sm">
</form>

{{-- Desktop table --}}
<div class="hidden md:block bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 text-left">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Kab/Kota</th>
                <th class="px-4 py-3">Provinsi</th>
                <th class="px-4 py-3">Jml Sekolah</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($districts as $d)
                <tr class="hover:bg-slate-50/50">
                    <td class="px-4 py-3">
                        <form action="{{ route('admin.regions.districts.update', $d) }}" method="POST" data-edit-form>
                            @csrf @method('PUT')
                            <input type="hidden" name="regency_id" value="{{ $d->regency_id }}">
                            <span class="font-medium text-slate-900" data-name>{{ $d->name }}</span>
                            <input type="text" name="name" value="{{ $d->name }}" class="hidden w-full px-3 py-1 rounded-lg border border-slate-300 text-sm" data-input>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-slate-700">{{ $d->regency->name }}</td>
                    <td class="px-4 py-3 text-slate-700">{{ $d->regency->province->name }}</td>
                    <td class="px-4 py-3 text-slate-700">{{ $d->schools_count }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" class="inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-[#0F2C5C] text-white hover:bg-[#0a1f42] transition" data-edit-btn>Edit</button>
                            <button type="button" class="hidden inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition" data-save-btn>Simpan</button>
                            <button type="button" class="hidden inline-block w-16 py-1.5 text-xs text-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 transition" data-cancel-btn>Batal</button>
                            <form action="{{ route('admin.regions.districts.destroy', $d) }}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Hapus {{ $d->name }}? Akan menghapus semua sekolah di dalamnya.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-rose-600 text-white hover:bg-rose-700 transition">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Mobile card list --}}
<div class="md:hidden space-y-3">
    @forelse ($districts as $d)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="font-semibold text-slate-900 text-sm">{{ $d->name }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $d->regency->name }} · {{ $d->regency->province->name }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $d->schools_count }} Sekolah</p>
                </div>
                <div class="flex flex-wrap items-center justify-end gap-2 shrink-0">
                    <form action="{{ route('admin.regions.districts.destroy', $d) }}" method="POST" class="inline-block"
                          onsubmit="return confirm('Hapus {{ $d->name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-rose-600 text-white hover:bg-rose-700 transition">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-center text-slate-500 py-10">Tidak ada data.</p>
    @endforelse
</div>

<div class="mt-4">{{ $districts->links() }}</div>

<script>
// Desktop inline edit
document.querySelectorAll('tr').forEach(tr => {
    const form = tr.querySelector('[data-edit-form]');
    if (!form) return;
    const span = tr.querySelector('[data-name]');
    const input = tr.querySelector('[data-input]');
    const editBtn = tr.querySelector('[data-edit-btn]');
    const saveBtn = tr.querySelector('[data-save-btn]');
    const cancelBtn = tr.querySelector('[data-cancel-btn]');
    editBtn.addEventListener('click', () => {
        span.classList.add('hidden'); input.classList.remove('hidden'); input.focus();
        editBtn.classList.add('hidden'); saveBtn.classList.remove('hidden'); cancelBtn.classList.remove('hidden');
    });
    cancelBtn.addEventListener('click', () => {
        input.value = span.textContent.trim();
        span.classList.remove('hidden'); input.classList.add('hidden');
        editBtn.classList.remove('hidden'); saveBtn.classList.add('hidden'); cancelBtn.classList.add('hidden');
    });
    saveBtn.addEventListener('click', () => form.submit());
});

// Cascade prov→reg pada form tambah
(function () {
    const prov = document.getElementById('addProvince');
    const reg  = document.getElementById('addRegency');
    if (!prov || !reg) return;
    prov.addEventListener('change', async () => {
        reg.innerHTML = '<option value="">-- Pilih Kab/Kota --</option>';
        if (!prov.value) return;
        const res = await fetch(`{{ url('admin/api/regencies') }}/${prov.value}`, { headers: { 'Accept': 'application/json' } });
        if (!res.ok) return;
        const items = await res.json();
        items.forEach(i => {
            const opt = document.createElement('option');
            opt.value = i.id; opt.textContent = i.name;
            reg.appendChild(opt);
        });
    });
})();
</script>
@endsection
