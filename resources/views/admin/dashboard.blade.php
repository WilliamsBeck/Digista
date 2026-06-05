@extends('layouts.admin')
@section('title', 'Dashboard Admin — DSAP')

@section('admin_content')
<h1 class="text-2xl font-bold text-[#0F2C5C]">Dashboard Admin</h1>
<p class="text-slate-500 text-sm mt-1">Selamat datang, {{ Auth::user()->name }}.</p>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <p class="text-sm text-slate-500">Total Siswa Terdaftar</p>
        <p class="text-3xl font-bold text-[#0F2C5C] mt-2">{{ $studentCount }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <p class="text-sm text-slate-500">Asesmen Selesai</p>
        <p class="text-3xl font-bold text-slate-300 mt-2">—</p>
        <p class="text-xs text-slate-400 mt-1">Tersedia di sprint berikutnya</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <p class="text-sm text-slate-500">Leads Follow-Up</p>
        <p class="text-3xl font-bold text-slate-300 mt-2">—</p>
        <p class="text-xs text-slate-400 mt-1">Tersedia di sprint berikutnya</p>
    </div>
</div>

<div class="mt-8 bg-amber-50 border border-amber-200 rounded-2xl p-6">
    <p class="text-sm text-amber-900">
        🚧 <strong>Sprint 2:</strong> CRUD data sekolah & master wilayah sudah aktif. Buka menu <strong>Sekolah</strong> untuk mengelola atau bulk import.
    </p>
</div>
@endsection
