@extends('layouts.admin')
@section('title', 'Data Siswa — Digista Admin')

@section('admin_content')
<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-[#0F2C5C]">Data Siswa</h1>
        <p class="text-slate-500 text-sm mt-1">Total {{ $students->total() }} siswa terdaftar</p>
    </div>
</div>

<div class="mt-6 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3 font-semibold text-slate-600">Nama Lengkap</th>
                    <th class="hidden md:table-cell px-6 py-3 font-semibold text-slate-600">Kontak</th>
                    <th class="hidden md:table-cell px-6 py-3 font-semibold text-slate-600">Asal Sekolah</th>
                    <th class="hidden md:table-cell px-6 py-3 font-semibold text-slate-600">Minat & Rekomendasi</th>
                    <th class="hidden md:table-cell px-6 py-3 font-semibold text-slate-600 text-center">Tgl Daftar</th>
                    <th class="hidden md:table-cell px-6 py-3 font-semibold text-slate-600 text-center">Status Follow-up</th>
                    <th class="md:hidden px-6 py-3 font-semibold text-slate-600 text-right"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($students as $student)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4">
                        <div class="font-medium text-slate-800">{{ $student->name }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            Kelas {{ $student->class_level ?? '-' }} &bull; {{ $student->major ?? '-' }}
                        </div>
                    </td>
                    <td class="hidden md:table-cell px-6 py-4">
                        <div class="text-slate-800">{{ $student->email }}</div>
                        @if($student->whatsapp)
                            @php
                                $wa = preg_replace('/[^0-9]/', '', $student->whatsapp);
                                // Jika dimulai dengan 08, ubah menjadi 628
                                if (str_starts_with($wa, '08')) {
                                    $wa = '62' . substr($wa, 1);
                                }
                            @endphp
                            <a href="https://wa.me/{{ $wa }}" target="_blank" class="text-xs text-emerald-600 hover:underline inline-flex items-center gap-1 mt-0.5">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.385 0 0 5.385 0 12.031c0 2.12.553 4.19 1.602 6.012L0 24l6.126-1.564A11.967 11.967 0 0012.031 24c6.646 0 12.03-5.385 12.03-12.031S18.677 0 12.031 0zm6.545 17.27c-.28.784-1.611 1.488-2.227 1.542-.616.054-1.393.18-3.923-.872-3.033-1.262-5.006-4.354-5.163-4.564-.157-.21-1.23-1.637-1.23-3.123 0-1.486.772-2.217 1.05-2.502.28-.285.607-.357.81-.357.202 0 .405 0 .584.009.187.009.435-.07.662.484.234.563.81 1.97.882 2.115.071.144.119.314.024.505-.095.191-.144.306-.285.474-.144.167-.3.376-.43.504-.142.14-.294.296-.128.583.166.287.74 1.222 1.587 1.982.99.888 1.91 1.17 2.196 1.312.286.142.453.118.62-.07.167-.189.718-.838.913-1.125.195-.287.39-.239.646-.143.257.095 1.618.763 1.895.902.277.14.462.21.53.327.067.117.067.683-.213 1.467z"/></svg>
                                {{ $student->whatsapp }}
                            </a>
                        @else
                            <div class="text-xs text-slate-400 mt-0.5">WA: -</div>
                        @endif
                    </td>
                    <td class="hidden md:table-cell px-6 py-4">
                        @if($student->schoolRecord)
                            <div class="text-slate-800 font-medium">{{ $student->schoolRecord->name }}</div>
                            <div class="text-xs text-slate-500">{{ $student->schoolRecord->city }}</div>
                        @else
                            <div class="text-slate-800">{{ $student->school ?? '-' }}</div>
                            <div class="text-xs text-slate-500">{{ $student->school_city ?? '-' }}</div>
                        @endif
                    </td>
                    <td class="hidden md:table-cell px-6 py-4">
                        <div class="text-sm text-slate-800">
                            <span class="text-xs text-slate-500">Minat:</span> {{ $student->interest ?? '-' }}
                        </div>
                        @if($student->latestSession && $student->latestSession->topRecommendation)
                            <div class="text-sm text-emerald-600 mt-0.5 font-medium flex items-center gap-1">
                                <span class="text-xs text-emerald-600/70">Hasil:</span> {{ $student->latestSession->topRecommendation->studyProgram->name }}
                            </div>
                        @endif
                    </td>
                    <td class="hidden md:table-cell px-6 py-4 text-center text-slate-500">
                        <div class="text-sm">{{ $student->created_at->format('d M Y') }}</div>
                        <div class="text-xs">{{ $student->created_at->format('H:i') }}</div>
                    </td>
                    <td class="hidden md:table-cell px-6 py-4 text-center">
                        <button type="button"
                                onclick="toggleFollowUp({{ $student->id }}, this)"
                                class="group relative inline-flex items-center cursor-pointer"
                                title="{{ $student->is_followed_up ? 'Tandai belum follow-up' : 'Tandai sudah follow-up' }}">
                            <span class="toggle-track relative inline-block w-10 h-5 rounded-full transition-colors duration-300 ease-in-out
                                         {{ $student->is_followed_up ? 'bg-emerald-500' : 'bg-slate-300' }}">
                                <span class="toggle-thumb absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow-sm transition-transform duration-300 ease-in-out
                                             {{ $student->is_followed_up ? 'translate-x-5' : 'translate-x-0' }}">
                                </span>
                            </span>
                        </button>
                        <div class="text-[10px] mt-1 {{ $student->is_followed_up ? 'text-emerald-600 font-medium' : 'text-slate-400' }}">
                            {{ $student->is_followed_up ? 'Sudah' : 'Belum' }}
                        </div>
                    </td>
                    <td class="md:hidden px-6 py-4 text-right">
                        <button type="button" onclick="toggleDetail({{ $student->id }})" class="text-xs font-semibold text-[#0F2C5C] bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg transition">Detail</button>
                    </td>
                </tr>
                <tr id="detail-{{ $student->id }}" class="hidden md:hidden bg-slate-50/80 border-t border-slate-100">
                    <td colspan="2" class="px-6 py-4">
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Kontak</p>
                                <p class="text-sm text-slate-800">{{ $student->email }}</p>
                                @if($student->whatsapp)
                                    <a href="https://wa.me/{{ $wa ?? '' }}" target="_blank" class="text-sm text-emerald-600 hover:underline inline-flex items-center gap-1 mt-0.5">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.385 0 0 5.385 0 12.031c0 2.12.553 4.19 1.602 6.012L0 24l6.126-1.564A11.967 11.967 0 0012.031 24c6.646 0 12.03-5.385 12.03-12.031S18.677 0 12.031 0zm6.545 17.27c-.28.784-1.611 1.488-2.227 1.542-.616.054-1.393.18-3.923-.872-3.033-1.262-5.006-4.354-5.163-4.564-.157-.21-1.23-1.637-1.23-3.123 0-1.486.772-2.217 1.05-2.502.28-.285.607-.357.81-.357.202 0 .405 0 .584.009.187.009.435-.07.662.484.234.563.81 1.97.882 2.115.071.144.119.314.024.505-.095.191-.144.306-.285.474-.144.167-.3.376-.43.504-.142.14-.294.296-.128.583.166.287.74 1.222 1.587 1.982.99.888 1.91 1.17 2.196 1.312.286.142.453.118.62-.07.167-.189.718-.838.913-1.125.195-.287.39-.239.646-.143.257.095 1.618.763 1.895.902.277.14.462.21.53.327.067.117.067.683-.213 1.467z"/></svg>
                                        {{ $student->whatsapp }}
                                    </a>
                                @endif
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Sekolah & Minat</p>
                                <p class="text-sm text-slate-800">{{ $student->schoolRecord ? $student->schoolRecord->name : ($student->school ?? '-') }}</p>
                                <p class="text-xs text-slate-500 mt-1">Minat Awal: {{ $student->interest ?? '-' }}</p>
                                @if($student->latestSession && $student->latestSession->topRecommendation)
                                    <p class="text-xs text-emerald-600 mt-0.5 font-medium">Hasil Asesmen: {{ $student->latestSession->topRecommendation->studyProgram->name }}</p>
                                @endif
                            </div>
                            <div class="flex items-center justify-between bg-white px-4 py-3 rounded-xl border border-slate-200">
                                <div>
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Status Follow-up</p>
                                    <p class="text-sm font-medium mt-0.5 status-label {{ $student->is_followed_up ? 'text-emerald-600' : 'text-slate-500' }}">
                                        {{ $student->is_followed_up ? 'Sudah Dihubungi' : 'Belum Dihubungi' }}
                                    </p>
                                </div>
                                <button type="button"
                                        onclick="toggleFollowUp({{ $student->id }}, this)"
                                        class="group relative inline-flex items-center cursor-pointer"
                                        title="Ubah status">
                                    <span class="toggle-track relative inline-block w-10 h-5 rounded-full transition-colors duration-300 ease-in-out
                                                 {{ $student->is_followed_up ? 'bg-emerald-500' : 'bg-slate-300' }}">
                                        <span class="toggle-thumb absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow-sm transition-transform duration-300 ease-in-out
                                                     {{ $student->is_followed_up ? 'translate-x-5' : 'translate-x-0' }}">
                                        </span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                        Belum ada data siswa.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($students->hasPages())
    <div class="mt-4">{{ $students->links() }}</div>
@endif

<script>
function toggleDetail(id) {
    const detailRow = document.getElementById('detail-' + id);
    if (detailRow.classList.contains('hidden')) {
        detailRow.classList.remove('hidden');
    } else {
        detailRow.classList.add('hidden');
    }
}

function toggleFollowUp(studentId, btn) {
    const track = btn.querySelector('.toggle-track');
    const thumb = btn.querySelector('.toggle-thumb');
    const label = btn.nextElementSibling;
    const isCurrentlyActive = track.classList.contains('bg-emerald-500');

    // Optimistic UI update
    if (isCurrentlyActive) {
        track.classList.replace('bg-emerald-500', 'bg-slate-300');
        thumb.classList.replace('translate-x-5', 'translate-x-0');
        label.textContent = 'Belum';
        label.className = 'text-[10px] mt-1 text-slate-400';
    } else {
        track.classList.replace('bg-slate-300', 'bg-emerald-500');
        thumb.classList.replace('translate-x-0', 'translate-x-5');
        label.textContent = 'Sudah';
        label.className = 'text-[10px] mt-1 text-emerald-600 font-medium';
    }

    fetch(`/admin/students/${studentId}/toggle-follow-up`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            alert('Gagal mengubah status: ' + data.message);
            location.reload();
        }
    })
    .catch(err => {
        console.error(err);
        alert('Terjadi kesalahan jaringan.');
        location.reload();
    });
}
</script>
@endsection
