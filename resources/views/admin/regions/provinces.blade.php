@extends('layouts.admin')
@section('title', 'Provinsi — DSAP Admin')

@section('admin_content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <a href="{{ route('admin.regions.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← Kembali ke Wilayah</a>
        <h1 class="text-2xl font-bold text-[#0F2C5C] mt-1">Provinsi</h1>
    </div>
    <button type="button" onclick="document.getElementById('addForm').classList.toggle('hidden')"
            class="px-4 py-2 rounded-full bg-amber-400 hover:bg-amber-500 text-[#0F2C5C] text-sm font-semibold">+ Tambah Provinsi</button>
</div>

<form id="addForm" action="{{ route('admin.regions.provinces.store') }}" method="POST"
      class="hidden mb-6 bg-white rounded-2xl shadow-sm border border-slate-200 p-5 flex flex-col sm:flex-row gap-3">
    @csrf
    <input type="text" name="name" required placeholder="Nama provinsi"
           class="flex-1 px-4 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#0F2C5C]">
    <button class="px-5 py-2 rounded-full bg-amber-400 hover:bg-amber-500 text-[#0F2C5C] font-semibold">Simpan</button>
</form>

<form method="GET" class="mb-4">
    <input type="text" name="q" value="{{ $q }}" placeholder="Cari provinsi..."
           class="w-full sm:w-96 px-4 py-2 rounded-full border border-slate-300 focus:outline-none focus:border-[#0F2C5C] text-sm">
</form>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 text-left">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Jumlah Kab/Kota</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($provinces as $p)
                <tr class="hover:bg-slate-50/50">
                    <td class="px-4 py-3">
                        <form action="{{ route('admin.regions.provinces.update', $p) }}" method="POST" class="flex gap-2 items-center" data-edit-form>
                            @csrf @method('PUT')
                            <span class="font-medium text-slate-900" data-name>{{ $p->name }}</span>
                            <input type="text" name="name" value="{{ $p->name }}" class="hidden flex-1 px-3 py-1 rounded-lg border border-slate-300 text-sm" data-input>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-slate-700">{{ $p->regencies_count }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <button type="button" class="text-[#0F2C5C] hover:underline mr-3" data-edit-btn>Edit</button>
                        <button type="button" class="hidden text-emerald-700 hover:underline mr-3" data-save-btn>Simpan</button>
                        <button type="button" class="hidden text-slate-500 hover:underline mr-3" data-cancel-btn>Batal</button>
                        <form action="{{ route('admin.regions.provinces.destroy', $p) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus provinsi {{ $p->name }}? Ini akan menghapus semua kab/kota, kecamatan, dan sekolah di dalamnya.')">
                            @csrf @method('DELETE')
                            <button class="text-rose-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-4 py-10 text-center text-slate-500">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $provinces->links() }}</div>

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
