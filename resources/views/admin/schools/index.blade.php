@extends('layouts.admin')
@section('title', 'Data Sekolah — DSAP Admin')

@section('admin_content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-[#0F2C5C]">Data Sekolah</h1>
        <p class="text-slate-500 text-sm mt-1">Kelola daftar sekolah untuk dropdown pendaftaran siswa.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.schools.template') }}" class="px-4 py-2 rounded-full border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-medium">
            ⬇ Download Template
        </a>
        <button type="button" onclick="document.getElementById('importForm').classList.toggle('hidden')"
                class="px-4 py-2 rounded-full border border-[#0F2C5C] text-[#0F2C5C] hover:bg-[#0F2C5C]/5 text-sm font-medium">
            ⬆ Bulk Import
        </button>
        <a href="{{ route('admin.schools.create') }}" class="px-4 py-2 rounded-full bg-amber-400 hover:bg-amber-500 text-[#0F2C5C] text-sm font-semibold">
            + Tambah Sekolah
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

<form method="GET" class="mb-4">
    <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau alamat sekolah..."
           class="w-full sm:w-96 px-4 py-2 rounded-full border border-slate-300 focus:outline-none focus:border-[#0F2C5C] text-sm">
</form>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 text-left">
            <tr>
                <th class="px-4 py-3">Nama Sekolah</th>
                <th class="px-4 py-3">Kecamatan</th>
                <th class="px-4 py-3">Kab/Kota</th>
                <th class="px-4 py-3">Provinsi</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($schools as $s)
                <tr class="hover:bg-slate-50/50">
                    <td class="px-4 py-3">
                        <p class="font-medium text-slate-900">{{ $s->name }}</p>
                        @if ($s->address)
                            <p class="text-xs text-slate-500 mt-0.5">{{ $s->address }}</p>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-slate-700">{{ $s->district->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-slate-700">{{ $s->district->regency->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-slate-700">{{ $s->district->regency->province->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="{{ route('admin.schools.edit', $s) }}" class="text-[#0F2C5C] hover:underline mr-3">Edit</a>
                        <form action="{{ route('admin.schools.destroy', $s) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus sekolah ini?')">
                            @csrf @method('DELETE')
                            <button class="text-rose-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-10 text-center text-slate-500">Belum ada data sekolah.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $schools->links() }}</div>
@endsection
