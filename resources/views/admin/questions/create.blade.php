@extends('layouts.admin')
@section('title', 'Tambah Soal — DSAP Admin')

@section('admin_content')
<div class="flex items-center gap-3 mb-8">
    <a href="{{ route('admin.questions.index') }}" class="text-slate-400 hover:text-slate-600 transition">← Bank Soal</a>
    <span class="text-slate-300">/</span>
    <span class="text-slate-600 font-medium">Tambah Soal</span>
</div>

<div class="max-w-2xl">
    <h1 class="text-2xl font-bold text-[#0F2C5C]">Tambah Soal</h1>
    <p class="text-slate-500 text-sm mt-1">Setelah menyimpan, kamu akan diarahkan untuk menambah 4 pilihan jawaban (A/B/C/D).</p>

    <form method="POST" action="{{ route('admin.questions.store') }}" enctype="multipart/form-data" class="mt-8 space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Asesmen <span class="text-rose-500">*</span></label>
            <select name="assestment_id" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30 focus:border-[#0F2C5C] @error('assestment_id') border-rose-400 @enderror">
                <option value="">Pilih asesmen…</option>
                @foreach ($assestments as $a)
                    <option value="{{ $a->id }}" {{ old('assestment_id', $assestments->first()?->id) == $a->id ? 'selected' : '' }}>
                        {{ $a->title }}
                    </option>
                @endforeach
            </select>
            @error('assestment_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Teks Pertanyaan <span class="font-normal text-slate-400">(opsional jika berupa media)</span></label>
            <textarea name="question_text" rows="4"
                      placeholder="Tulis pertanyaan di sini…"
                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30 focus:border-[#0F2C5C] resize-none @error('question_text') border-rose-400 @enderror">{{ old('question_text') }}</textarea>
            @error('question_text') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tipe Media</label>
                <select name="media_type" id="media_type" onchange="toggleMediaFields()"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30">
                    @foreach ($mediaTypes as $type)
                        <option value="{{ $type }}" {{ old('media_type', 'none') === $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="media_wrapper" class="{{ old('media_type', 'none') === 'none' ? 'hidden' : '' }} space-y-3 col-span-2">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Unggah Berkas Media</label>
                        <input type="file" name="media_file" id="media_file" onchange="analyzeVideoDuration(this)"
                               class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-medium file:bg-[#0F2C5C] file:text-white hover:file:bg-[#0a1f42] hover:file:cursor-pointer">
                        @error('media_file') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Atau Masukkan URL Media</label>
                        <input type="url" name="media_url" value="{{ old('media_url') }}"
                               placeholder="https://…"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30 focus:border-[#0F2C5C] @error('media_url') border-rose-400 @enderror">
                        @error('media_url') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div id="duration_wrapper" class="{{ old('media_type') === 'video' ? '' : 'hidden' }}">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Durasi Video (detik)</label>
                    <input type="number" name="media_duration_seconds" id="media_duration_seconds" value="{{ old('media_duration_seconds') }}"
                           placeholder="Contoh: 120" min="1" max="300"
                           class="w-full md:w-1/2 px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F2C5C]/30 focus:border-[#0F2C5C] @error('media_duration_seconds') border-rose-400 @enderror">
                    <p class="text-xs text-slate-400 mt-1">Maksimal 5 menit (300 detik). Sistem akan mendeteksi durasi file video secara otomatis saat diunggah.</p>
                    @error('media_duration_seconds') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                    class="px-5 py-2.5 bg-[#0F2C5C] text-white text-sm font-medium rounded-xl hover:bg-[#0a1f42] transition">
                Simpan & Lanjut ke Pilihan Jawaban →
            </button>
            <a href="{{ route('admin.questions.index') }}"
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

// Jalankan saat load pertama kali
document.addEventListener('DOMContentLoaded', function() {
    toggleMediaFields();
});
</script>
@endsection