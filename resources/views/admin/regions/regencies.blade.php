@extends('layouts.admin')
@section('title', 'Kabupaten/Kota — DSAP Admin')

@section('admin_content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <a href="{{ route('admin.regions.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← Kembali ke Wilayah</a>
        <h1 class="text-2xl font-bold text-[#0F2C5C] mt-1">Kabupaten/Kota</h1>
    </div>
    <button type="button" onclick="document.getElementById('addForm').classList.toggle('hidden')"
            class="px-4 py-2 rounded-full bg-amber-400 hover:bg-amber-500 text-[#0F2C5C] text-sm font-semibold">+ Tambah Kab/Kota</button>
</div>

<form id="addForm" action="{{ route('admin.regions.regencies.store') }}" method="POST"
      class="hidden mb-6 bg-white rounded-2xl shadow-sm border border-slate-200 p-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
    @csrf
    <select name="province_id" required class="px-4 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#0F2C5C]">
        <option value="">-- Pilih Provinsi --</option>
        @foreach ($provinces as $p) <option value="{{ $p->id }}">{{ $p->name }}</option> @endforeach
    </select>
    <input type="text" name="name" required placeholder="Nama Kab/Kota"
           class="px-4 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#0F2C5C]">
    <button class="sm:col-span-2 px-5 py-2 rounded-full bg-amber-400 hover:bg-amber-500 text-[#0F2C5C] font-semibold">Simpan</button>
</form>

<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <select name="province_id" onchange="this.form.submit()" class="px-4 py-2 rounded-full border border-slate-300 text-sm">
        <option value="">Semua Provinsi</option>
        @foreach ($provinces as $p)
            <option value="{{ $p->id }}" @selected($provinceId == $p->id)>{{ $p->name }}</option>
        @endforeach
    </select>
    <input type="text" name="q" value="{{ $q }}" placeholder="Cari kab/kota..."
           class="flex-1 min-w-[200px] px-4 py-2 rounded-full border border-slate-300 focus:outline-none focus:border-[#0F2C5C] text-sm">
</form>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 text-left">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Provinsi</th>
                <th class="px-4 py-3">Jml Kecamatan</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($regencies as $r)
                <tr class="hover:bg-slate-50/50">
                    <td class="px-4 py-3">
                        <form action="{{ route('admin.regions.regencies.update', $r) }}" method="POST" data-edit-form>
                            @csrf @method('PUT')
                            <input type="hidden" name="province_id" value="{{ $r->province_id }}">
                            <span class="font-medium text-slate-900" data-name>{{ $r->name }}</span>
                            <input type="text" name="name" value="{{ $r->name }}" class="hidden w-full px-3 py-1 rounded-lg border border-slate-300 text-sm" data-input>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-slate-700">{{ $r->province->name }}</td>
                    <td class="px-4 py-3 text-slate-700">{{ $r->districts_count }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <button type="button" class="text-[#0F2C5C] hover:underline mr-3" data-edit-btn>Edit</button>
                        <button type="button" class="hidden text-emerald-700 hover:underline mr-3" data-save-btn>Simpan</button>
                        <button type="button" class="hidden text-slate-500 hover:underline mr-3" data-cancel-btn>Batal</button>
                        <form action="{{ route('admin.regions.regencies.destroy', $r) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus {{ $r->name }}? Akan menghapus semua kecamatan & sekolah di dalamnya.')">
                            @csrf @method('DELETE')
                            <button class="text-rose-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $regencies->links() }}</div>

<script>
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
</script>
@endsection
