@extends('layouts.admin')
@section('title', 'Kompetensi — Digista Admin')

@section('admin_content')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-[#0F2C5C]">Kompetensi</h1>
        <p class="text-slate-500 text-sm mt-1">Kelola 4 dimensi kompetensi: LD, LK, CT, DPS</p>
    </div>
    <a href="{{ route('admin.competencies.create') }}"
       class="px-4 py-2 bg-[#0F2C5C] text-white text-sm rounded-xl hover:bg-[#0a1f42] transition">
        + Tambah Kompetensi
    </a>
</div>

<div class="mt-8 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-slate-600">Kode</th>
                <th class="px-6 py-3 text-left font-semibold text-slate-600">Nama</th>
                <th class="px-6 py-3 text-right font-semibold text-slate-600">Soal</th>
                <th class="px-6 py-3 text-right font-semibold text-slate-600">Pilihan Jawaban</th>
                <th class="px-6 py-3 text-right font-semibold text-slate-600">Program Studi</th>
                <th class="px-6 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($competencies as $c)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                        {{ $c->code }}
                    </span>
                </td>
                <td class="px-6 py-4 font-medium text-slate-800">{{ $c->name }}</td>
                <td class="px-6 py-4 text-right text-slate-600">{{ $c->questions_count }}</td>
                <td class="px-6 py-4 text-right text-slate-600">{{ $c->answer_options_count }}</td>
                <td class="px-6 py-4 text-right text-slate-600">{{ $c->program_weights_count }}</td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.competencies.edit', $c) }}"
                           class="inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-[#0F2C5C] text-white hover:bg-[#0a1f42] transition">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.competencies.destroy', $c) }}"
                              onsubmit="return confirm('Hapus kompetensi {{ $c->code }}?')">
                            @csrf @method('DELETE')
                            <button class="inline-block w-16 py-1.5 text-xs text-center rounded-lg bg-rose-600 text-white hover:bg-rose-700 transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                    Belum ada kompetensi. <a href="{{ route('admin.competencies.create') }}" class="text-[#0F2C5C] underline">Tambah sekarang</a>.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection