@extends('layouts.admin')
@section('title', 'Bank Soal — DSAP Admin')

@section('admin_content')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-[#0F2C5C]">Bank Soal</h1>
        <p class="text-slate-500 text-sm mt-1">Total {{ $questions->total() }} soal tersimpan</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.competencies.index') }}"
           class="px-4 py-2 text-sm rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition">
            Kelola Kompetensi
        </a>
        <button onclick="document.getElementById('importModal').classList.remove('hidden')"
                class="px-4 py-2 text-sm rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
            Import Soal
        </button>
        <a href="{{ route('admin.questions.create') }}"
           class="px-4 py-2 bg-[#0F2C5C] text-white text-sm rounded-xl hover:bg-[#0a1f42] transition">
            + Tambah Soal
        </a>
    </div>
</div>

{{-- Filter by assestment --}}
<form method="GET" action="{{ route('admin.questions.index') }}" class="mt-6 flex items-center gap-3">
    <select name="assestment_id" onchange="this.form.submit()"
            class="px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30">
        <option value="">Semua Asesmen</option>
        @foreach ($assestments as $a)
            <option value="{{ $a->id }}" {{ request('assestment_id') == $a->id ? 'selected' : '' }}>
                {{ $a->title }}
            </option>
        @endforeach
    </select>
    @if (request('assestment_id'))
        <a href="{{ route('admin.questions.index') }}" class="text-sm text-slate-400 hover:text-slate-600">Reset</a>
    @endif
</form>

<div class="mt-4 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-slate-600 w-10">#</th>
                <th class="px-6 py-3 text-left font-semibold text-slate-600">Pertanyaan</th>
                <th class="px-6 py-3 text-left font-semibold text-slate-600">Asesmen</th>
                <th class="px-6 py-3 text-center font-semibold text-slate-600">Pilihan</th>
                <th class="px-6 py-3 text-center font-semibold text-slate-600">Media</th>
                <th class="px-6 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($questions as $q)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4 text-slate-400">{{ $q->order_number }}</td>
                <td class="px-6 py-4 max-w-xs">
                    <p class="text-slate-800 font-medium line-clamp-2">{{ $q->question_text }}</p>
                </td>
                <td class="px-6 py-4 text-slate-500">{{ $q->assestment->title }}</td>
                <td class="px-6 py-4 text-center">
                    @if ($q->answer_options_count === 4)
                        <span class="text-emerald-600 font-semibold">4/4 ✓</span>
                    @else
                        <span class="text-rose-500 font-semibold">{{ $q->answer_options_count }}/4</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-center">
                    @if ($q->media_type !== 'none')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-slate-100 text-slate-600 capitalize">
                            {{ $q->media_type }}
                        </span>
                    @else
                        <span class="text-slate-300">—</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.questions.show', $q) }}"
                           class="px-3 py-1 text-xs rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 transition">
                            Detail
                        </a>
                        <a href="{{ route('admin.questions.edit', $q) }}"
                           class="px-3 py-1 text-xs rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 transition">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.questions.destroy', $q) }}"
                              onsubmit="return confirm('Hapus soal ini?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1 text-xs rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                    Belum ada soal. <a href="{{ route('admin.questions.create') }}" class="text-[#0F2C5C] underline">Tambah sekarang</a>.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($questions->hasPages())
    <div class="mt-4">{{ $questions->links() }}</div>
@endif

{{-- Import Modal --}}
<div id="importModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="document.getElementById('importModal').classList.add('hidden')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-[#0F2C5C]">Import Soal via Excel</h3>
            <button onclick="document.getElementById('importModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="mb-5 text-sm text-slate-500">
            Pastikan format file Excel sesuai dengan template yang disediakan.
            <a href="{{ route('admin.questions.template') }}" class="text-[#0F2C5C] underline font-medium block mt-1">
                ↓ Download Template Excel
            </a>
        </div>

        <form action="{{ route('admin.questions.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Asesmen <span class="text-rose-500">*</span></label>
                <select name="assestment_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30">
                    <option value="">Pilih Asesmen Tujuan...</option>
                    @foreach ($assestments as $a)
                        <option value="{{ $a->id }}">{{ $a->title }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">File Excel (.xlsx/.csv) <span class="text-rose-500">*</span></label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                       class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30">
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')"
                        class="px-4 py-2 text-sm text-slate-600 rounded-xl border border-slate-200 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-[#0F2C5C] text-white text-sm rounded-xl hover:bg-[#0a1f42] transition">
                    Upload & Import
                </button>
            </div>
        </form>
    </div>
</div>
@endsection