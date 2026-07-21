@extends('layouts.admin')
@section('title', 'Tambah Pilihan Jawaban — Digista Admin')

@section('admin_content')
<div class="flex items-center gap-3 mb-8">
    <a href="{{ route('admin.questions.index') }}" class="text-slate-400 hover:text-slate-600 transition">← Bank Soal</a>
    <span class="text-slate-300">/</span>
    <a href="{{ route('admin.questions.show', $question) }}" class="text-slate-400 hover:text-slate-600 transition">
        Soal #{{ $question->order_number }}
    </a>
    <span class="text-slate-300">/</span>
    <span class="text-slate-600 font-medium">Tambah Pilihan</span>
</div>

{{-- Konteks soal --}}
<div class="max-w-2xl bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 mb-8">
    <p class="text-xs text-slate-400 mb-1">Soal</p>
    <p class="text-sm text-slate-700 font-medium">{{ $question->question_text }}</p>
    <div class="flex items-center gap-3 mt-2 text-xs text-slate-400">
        <span>Sudah ada: <strong class="text-slate-600">{{ $question->answerOptions->count() }}/4</strong></span>
    </div>
</div>

<div class="max-w-2xl">
    <h1 class="text-2xl font-bold text-[#0F2C5C]">Edit Pilihan Jawaban</h1>
    <p class="text-slate-500 text-sm mt-1">
        Mengubah Pilihan Jawaban label: <strong class="text-[#0F2C5C]">{{ $answerOption->option_label }}</strong>
    </p>

    <form method="POST" action="{{ route('admin.answer-options.update', $answerOption) }}" enctype="multipart/form-data" class="mt-8 space-y-5">
        @csrf @method('PUT')

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Label Pilihan <span class="text-rose-500">*</span></label>
                <input type="text" name="option_label" value="{{ old('option_label', $answerOption->option_label) }}" readonly required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-slate-100 text-slate-500 cursor-not-allowed">
                @error('option_label') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>
        
        <div id="competency_wrapper" class="space-y-4 bg-slate-50 border border-slate-200 rounded-2xl p-5">
            <div class="flex items-center justify-between mb-2">
                <div>
                    <h3 class="text-sm font-medium text-slate-700">Kompetensi yang Diboost <span class="text-rose-500">*</span></h3>
                    <p class="text-xs text-slate-500 mt-0.5">Satu pilihan jawaban dapat memberikan skor ke banyak kompetensi.</p>
                </div>
                <button type="button" onclick="addCompetency()" class="px-3 py-1.5 bg-white border border-slate-200 text-xs text-[#0F2C5C] font-medium rounded-lg shadow-sm hover:bg-slate-50 transition">
                    + Tambah Kompetensi
                </button>
            </div>
            
            <div id="competency_list" class="space-y-3">
                @php
                    $oldComps = old('competencies');
                    $oldWeights = old('weights');
                    
                    if (!$oldComps) {
                        $oldComps = [];
                        $oldWeights = [];
                        foreach($answerOption->competencies as $comp) {
                            $oldComps[] = $comp->id;
                            $oldWeights[] = $comp->pivot->weight;
                        }
                    }
                    if (empty($oldComps)) {
                        $oldComps = [''];
                        $oldWeights = ['1.0'];
                    }
                @endphp
                @foreach($oldComps as $index => $oldComp)
                <div class="flex gap-3 items-start competency-row">
                    <div class="flex-1">
                        <select name="competencies[]" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30">
                            <option value="">Pilih kompetensi…</option>
                            @foreach ($competencies as $c)
                                <option value="{{ $c->id }}" {{ $oldComp == $c->id ? 'selected' : '' }}>{{ $c->code }} — {{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('competencies.'.$index) <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="w-32">
                        <input type="number" name="weights[]" value="{{ $oldWeights[$index] ?? '1.0' }}" min="0" step="0.1" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30" placeholder="Bobot">
                        @error('weights.'.$index) <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="button" onclick="removeCompetency(this)" class="mt-2.5 p-1 text-slate-400 hover:text-rose-500 transition remove-btn {{ count($oldComps) > 1 ? '' : 'hidden' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Teks Pilihan <span class="font-normal text-slate-400">(opsional jika berupa media)</span></label>
            <textarea name="option_text" rows="3"
                      placeholder="Tulis teks pilihan jawaban…"
                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30 resize-none @error('option_text') border-rose-400 @enderror">{{ old('option_text', $answerOption->option_text) }}</textarea>
            @error('option_text') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tipe Media</label>
                <select name="media_type" id="media_type" onchange="toggleMediaFields()"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30">
                    <option value="none" {{ old('media_type', $answerOption->media_type ?? 'none') === 'none' ? 'selected' : '' }}>None</option>
                    <option value="image" {{ old('media_type', $answerOption->media_type ?? 'none') === 'image' ? 'selected' : '' }}>Image</option>
                    <option value="video" {{ old('media_type', $answerOption->media_type ?? 'none') === 'video' ? 'selected' : '' }}>Video</option>
                </select>
            </div>
        </div>

        <div id="media_wrapper" class="{{ old('media_type', $answerOption->media_type ?? 'none') === 'none' ? 'hidden' : '' }} space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Unggah Berkas Media Baru</label>
                    <input type="file" name="media_file" id="media_file" onchange="analyzeVideoDuration(this)"
                           class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-medium file:bg-[#0F2C5C] file:text-white hover:file:bg-[#0a1f42] hover:file:cursor-pointer">
                    <p class="text-xs text-slate-400 mt-1">Kosongkan jika tidak ingin mengubah file media yang sudah ada.</p>
                    @error('media_file') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Atau Masukkan URL Media</label>
                    <input type="url" name="media_url" value="{{ old('media_url', $answerOption->media_url) }}"
                           placeholder="https://…"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30">
                    @error('media_url') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div id="duration_wrapper" class="{{ old('media_type', $answerOption->media_type ?? 'none') === 'video' ? '' : 'hidden' }}">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Durasi Video (detik)</label>
                <input type="number" name="media_duration_seconds" id="media_duration_seconds" value="{{ old('media_duration_seconds', $answerOption->media_duration_seconds) }}"
                       placeholder="Contoh: 120" min="1" max="300"
                       class="w-full md:w-1/2 px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30">
                <p class="text-xs text-slate-400 mt-1">Maksimal 5 menit (300 detik). Sistem akan mendeteksi durasi file video secara otomatis saat diunggah.</p>
                @error('media_duration_seconds') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                    class="px-5 py-2.5 bg-[#0F2C5C] text-white text-sm font-medium rounded-xl hover:bg-[#0a1f42] transition">
                Perbarui Pilihan
            </button>
            <a href="{{ route('admin.questions.show', $question) }}"
               class="px-5 py-2.5 text-sm text-slate-600 rounded-xl border border-slate-200 hover:bg-slate-50 transition">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
function toggleMediaFields() {
    const type = document.getElementById('media_type').value;
    const wrapper = document.getElementById('media_wrapper');
    const durationWrapper = document.getElementById('duration_wrapper');
    const fileInput = document.getElementById('media_file');
    
    if (type === 'none') {
        wrapper.classList.add('hidden');
    } else {
        wrapper.classList.remove('hidden');
    }

    if (type === 'video') {
        durationWrapper.classList.remove('hidden');
        fileInput.accept = 'video/*';
    } else if (type === 'image') {
        durationWrapper.classList.add('hidden');
        fileInput.accept = 'image/*';
        document.getElementById('media_duration_seconds').value = '';
    }
}

function analyzeVideoDuration(input) {
    const type = document.getElementById('media_type').value;
    if (type !== 'video') return;

    const file = input.files[0];
    if (file && file.type.startsWith('video/')) {
        const video = document.createElement('video');
        video.preload = 'metadata';
        video.onloadedmetadata = function() {
            window.URL.revokeObjectURL(video.src);
            const duration = Math.round(video.duration);
            document.getElementById('media_duration_seconds').value = duration;
            if (duration > 300) {
                alert('Peringatan: Durasi video (' + duration + ' detik) melebihi batas maksimal 5 menit (300 detik)! File tidak dapat digunakan.');
                input.value = '';
                document.getElementById('media_duration_seconds').value = '';
            }
        };
        video.src = URL.createObjectURL(file);
    }
}

function addCompetency() {
    const list = document.getElementById('competency_list');
    const firstRow = list.querySelector('.competency-row');
    const newRow = firstRow.cloneNode(true);
    
    // Reset values
    newRow.querySelector('select').value = '';
    newRow.querySelector('input[type="number"]').value = '1.0';
    
    // Remove error messages in cloned node
    const errorMsgs = newRow.querySelectorAll('p.text-rose-600');
    errorMsgs.forEach(msg => msg.remove());
    
    list.appendChild(newRow);
    updateRemoveButtons();
}

function removeCompetency(btn) {
    const list = document.getElementById('competency_list');
    if (list.querySelectorAll('.competency-row').length > 1) {
        btn.closest('.competency-row').remove();
    }
    updateRemoveButtons();
}

function updateRemoveButtons() {
    const list = document.getElementById('competency_list');
    const rows = list.querySelectorAll('.competency-row');
    const btns = list.querySelectorAll('.remove-btn');
    
    btns.forEach(btn => {
        if (rows.length > 1) {
            btn.classList.remove('hidden');
        } else {
            btn.classList.add('hidden');
        }
    });
}

// Jalankan saat load pertama kali
document.addEventListener('DOMContentLoaded', function() {
    toggleMediaFields();
    updateRemoveButtons();
});
</script>
@endsection