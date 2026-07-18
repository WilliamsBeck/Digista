@extends('layouts.admin')
@section('title', 'Data Sekolah — DSAP Admin')

@section('admin_content')
<div class="flex flex-wrap items-start justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-[#0F2C5C]">Data Sekolah</h1>
        <p class="text-slate-500 text-sm mt-1">Kelola daftar sekolah untuk dropdown pendaftaran siswa.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.schools.template') }}" class="px-3 py-2 text-xs rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition whitespace-nowrap">
            ⬇ Template
        </a>
        <button type="button" onclick="document.getElementById('importForm').classList.toggle('hidden')"
                class="px-3 py-2 text-xs rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition whitespace-nowrap flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
            Import
        </button>
        <a href="{{ route('admin.schools.create') }}" class="px-3 py-2 bg-[#0F2C5C] text-white text-xs rounded-xl hover:bg-[#0a1f42] transition font-semibold whitespace-nowrap">
            + Tambah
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
           class="w-full px-4 py-2 rounded-full border border-slate-300 focus:outline-none focus:border-[#0F2C5C] text-sm">
</form>

{{-- Desktop table --}}
<div class="hidden md:block bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 text-left">
            <tr>
                <th class="px-4 py-3">Nama Sekolah</th>
                <th class="px-4 py-3">Kecamatan</th>
                <th class="px-4 py-3">Kab/Kota</th>
                <th class="px-4 py-3">Provinsi</th>
                <th class="px-4 py-3 text-center" title="Tambahan percobaan tes untuk siswa sekolah ini (di atas batas global) — kelola lewat Edit">Tambahan Tes</th>
                <th class="px-4 py-3"></th>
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
                    <td class="px-4 py-3 text-center">
                        @if ($s->activeExtraAttempts() > 0)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200"
                                  title="Tambahan percobaan aktif — kelola di halaman Edit">
                                +{{ $s->extra_attempts }}{{ $s->extra_attempts_until ? ' s.d. '.$s->extra_attempts_until->translatedFormat('d M') : '' }}
                            </span>
                        @else
                            <span class="text-slate-300">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.schools.edit', $s) }}" class="inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-[#0F2C5C] text-white hover:bg-[#0a1f42] transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.schools.destroy', $s) }}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Hapus sekolah ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-rose-600 text-white hover:bg-rose-700 transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada data sekolah.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Mobile card list --}}
<div class="md:hidden space-y-3">
    @forelse ($schools as $s)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
            <p class="font-semibold text-slate-900 text-sm">{{ $s->name }}</p>
            @if ($s->address)
                <p class="text-xs text-slate-500 mt-0.5">{{ $s->address }}</p>
            @endif
            <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-600">
                @if($s->district)
                    <span>📍 {{ $s->district->name }}</span>
                    <span>{{ $s->district->regency->name ?? '' }}</span>
                    <span>{{ $s->district->regency->province->name ?? '' }}</span>
                @endif
            </div>
            @if ($s->activeExtraAttempts() > 0)
                <p class="mt-2">
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                        Tambahan +{{ $s->extra_attempts }}{{ $s->extra_attempts_until ? ' s.d. '.$s->extra_attempts_until->translatedFormat('d M Y') : '' }}
                    </span>
                </p>
            @endif
            <div class="mt-3 flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
                <a href="{{ route('admin.schools.edit', $s) }}" class="inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-[#0F2C5C] text-white hover:bg-[#0a1f42] transition">
                    Edit
                </a>
                <form action="{{ route('admin.schools.destroy', $s) }}" method="POST" class="inline-block"
                      onsubmit="return confirm('Hapus sekolah ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-rose-600 text-white hover:bg-rose-700 transition">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-center text-slate-500 py-10">Belum ada data sekolah.</p>
    @endforelse
</div>

<div class="mt-4">{{ $schools->links() }}</div>
@endsection
