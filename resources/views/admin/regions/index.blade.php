@extends('layouts.admin')
@section('title', 'Master Wilayah — Digista Admin')

@section('admin_content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-[#0F2C5C]">Master Wilayah</h1>
        <p class="text-slate-500 text-sm mt-1">Provinsi · Kabupaten/Kota · Kecamatan.</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <a href="{{ route('admin.regions.provinces.index') }}" class="group block bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover:border-[#0F2C5C] hover:shadow transition">
        <p class="text-sm text-slate-500">Provinsi</p>
        <p class="text-3xl font-bold text-[#0F2C5C] mt-2">{{ $provinceCount }}</p>
        <span class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-xl bg-[#0F2C5C] group-hover:bg-[#0a1f42] text-white text-xs font-semibold transition">
            Kelola
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </span>
    </a>
    <a href="{{ route('admin.regions.regencies.index') }}" class="group block bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover:border-[#0F2C5C] hover:shadow transition">
        <p class="text-sm text-slate-500">Kabupaten/Kota</p>
        <p class="text-3xl font-bold text-[#0F2C5C] mt-2">{{ $regencyCount }}</p>
        <span class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-xl bg-[#0F2C5C] group-hover:bg-[#0a1f42] text-white text-xs font-semibold transition">
            Kelola
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </span>
    </a>
    <a href="{{ route('admin.regions.districts.index') }}" class="group block bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover:border-[#0F2C5C] hover:shadow transition">
        <p class="text-sm text-slate-500">Kecamatan</p>
        <p class="text-3xl font-bold text-[#0F2C5C] mt-2">{{ $districtCount }}</p>
        <span class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-xl bg-[#0F2C5C] group-hover:bg-[#0a1f42] text-white text-xs font-semibold transition">
            Kelola
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </span>
    </a>
</div>

<div class="mt-8 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <h2 class="font-semibold text-[#0F2C5C]">Import Master Wilayah dari Excel</h2>
    <p class="text-sm text-slate-500 mt-1">
        Format kolom (heading di baris pertama):
        <code class="bg-slate-100 px-1.5 py-0.5 rounded">Propinsi</code>,
        <code class="bg-slate-100 px-1.5 py-0.5 rounded">Kabupaten/Kota</code>,
        <code class="bg-slate-100 px-1.5 py-0.5 rounded">Kecamatan</code>.
        Satu baris = satu kecamatan. (Kolom <em>Nama Sekolah</em> & <em>Alamat</em> jika ada akan diabaikan di sini — gunakan menu <strong>Sekolah → Bulk Import</strong> untuk sekaligus mengimpor sekolahnya.)
    </p>

    <form action="{{ route('admin.regions.import') }}" method="POST" enctype="multipart/form-data" class="mt-4 flex flex-col sm:flex-row gap-3">
        @csrf
        <input type="file" name="file" required accept=".xlsx,.xls,.csv"
               class="block w-full text-sm file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-[#0F2C5C] file:text-white file:font-medium hover:file:bg-[#0F2C5C]/90">
        <button class="px-5 py-2 rounded-full bg-amber-400 hover:bg-amber-500 text-[#0F2C5C] font-semibold whitespace-nowrap">
            Upload & Import
        </button>
    </form>
</div>
@endsection
