@extends('layouts.admin')
@section('title', 'Edit Kompetensi — Digista Admin')

@section('admin_content')
<div class="flex items-center gap-3 mb-8">
    <a href="{{ route('admin.competencies.index') }}" class="text-slate-400 hover:text-slate-600 transition">
        ← Kompetensi
    </a>
    <span class="text-slate-300">/</span>
    <span class="text-slate-600 font-medium">Edit {{ $competency->code }}</span>
</div>

<div class="max-w-lg">
    <h1 class="text-2xl font-bold text-[#0F2C5C]">Edit Kompetensi</h1>

    <form method="POST" action="{{ route('admin.competencies.update', $competency) }}" class="mt-8 space-y-5">
        @csrf @method('PUT')

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Kode <span class="text-rose-500">*</span></label>
            <input type="text" name="code" value="{{ old('code', $competency->code) }}" maxlength="10" required
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30 focus:border-[#0F2C5C] @error('code') border-rose-400 @enderror">
            @error('code') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Kompetensi <span class="text-rose-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $competency->name) }}" maxlength="100" required
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30 focus:border-[#0F2C5C] @error('name') border-rose-400 @enderror">
            @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                    class="px-5 py-2.5 bg-[#0F2C5C] text-white text-sm font-medium rounded-xl hover:bg-[#0a1f42] transition">
                Perbarui
            </button>
            <a href="{{ route('admin.competencies.index') }}"
               class="px-5 py-2.5 text-sm text-slate-600 rounded-xl border border-slate-200 hover:bg-slate-50 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection