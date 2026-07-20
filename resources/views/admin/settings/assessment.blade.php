@extends('layouts.admin')
@section('title', 'Pengaturan Tes — Admin')

@section('admin_content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-[#0F2C5C]">Pengaturan Tes</h1>
    <p class="text-slate-500 text-sm mt-1">Pengaturan master — perubahan di sini berlaku untuk <strong>semua siswa</strong>.</p>
</div>

<form action="{{ route('admin.settings.assessment.update') }}" method="POST"
      class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 max-w-2xl space-y-5">
    @csrf @method('PUT')

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul Asesmen</label>
        <input type="text" name="title" required value="{{ old('title', $assessment->title) }}"
               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Durasi (menit)</label>
            <input type="number" name="duration_minutes" required min="5" max="480"
                   value="{{ old('duration_minutes', $assessment->duration_minutes) }}"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Batas Percobaan per Siswa</label>
            <input type="number" name="max_attempts" required min="1" max="100"
                   value="{{ old('max_attempts', $assessment->max_attempts) }}"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30">
            <p class="text-xs text-slate-400 mt-1.5">
                Naikkan angka ini bila ada kunjungan sekolah atau siswa perlu mengulang — jatah baru langsung berlaku untuk semua siswa tanpa mengubah data per siswa.
            </p>
        </div>
    </div>

    <label class="flex items-center gap-3 cursor-pointer">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $assessment->is_active))
               class="w-4 h-4 rounded border-slate-300 text-[#0F2C5C] focus:ring-[#0F2C5C]/30">
        <span class="text-sm text-slate-700">Asesmen aktif (siswa bisa mengerjakan)</span>
    </label>

    <div class="pt-2">
        <button class="px-6 py-2.5 bg-[#0F2C5C] text-white text-sm rounded-xl hover:bg-[#0a1f42] transition font-semibold">
            Simpan Pengaturan
        </button>
    </div>
</form>
@endsection
