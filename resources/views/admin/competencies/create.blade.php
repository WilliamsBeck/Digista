@extends('layouts.admin')
@section('title', 'Tambah Kompetensi — Digista Admin')

@section('admin_content')
<div class="flex items-center gap-3 mb-8">
    <a href="{{ route('admin.competencies.index') }}" class="text-slate-400 hover:text-slate-600 transition">
        ← Kompetensi
    </a>
    <span class="text-slate-300">/</span>
    <span class="text-slate-600 font-medium">Tambah</span>
</div>

<div class="max-w-lg">
    <h1 class="text-2xl font-bold text-[#0F2C5C]">Tambah Kompetensi</h1>
    <p class="text-slate-500 text-sm mt-1">Kode harus unik (contoh: LD, LK, CT, DPS).</p>

    <form method="POST" action="{{ route('admin.competencies.store') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Kode <span class="text-rose-500">*</span></label>
            <input type="text" name="code" value="{{ old('code') }}" maxlength="10" required
                   placeholder="Contoh: LD"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30 focus:border-[#0F2C5C] @error('code') border-rose-400 @enderror">
            @error('code') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Kompetensi <span class="text-rose-500">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" maxlength="100" required
                   placeholder="Contoh: Literasi Digital"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30 focus:border-[#0F2C5C] @error('name') border-rose-400 @enderror">
            @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                    class="px-5 py-2.5 bg-[#0F2C5C] text-white text-sm font-medium rounded-xl hover:bg-[#0a1f42] transition">
                Simpan
            </button>
            <a href="{{ route('admin.competencies.index') }}"
               class="px-5 py-2.5 text-sm text-slate-600 rounded-xl border border-slate-200 hover:bg-slate-50 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection