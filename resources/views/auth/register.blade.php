@extends('layouts.app')

@section('title', 'Daftar & Mulai Asesmen — DSAP')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-xl bg-white rounded-2xl shadow-lg p-8">
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-[#0F2C5C]">DSAP</a>
            <h1 class="text-xl font-bold mt-2">Daftar & Mulai Asesmen</h1>
            <div class="flex justify-center gap-2 mt-3 flex-wrap">
                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-medium">Gratis</span>
                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-medium">Akun Pribadi</span>
                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-medium">Hasil langsung tampil</span>
            </div>
            <p class="text-xs text-slate-500 mt-3">Langkah 1 dari 1 — Data Diri</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-[#0F2C5C] mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    placeholder="Contoh: Budi Santoso"
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
                @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="relative">
                <label class="block text-sm font-semibold text-[#0F2C5C] mb-1">Asal Sekolah <span class="text-red-500">*</span></label>
                <input type="text" id="schoolInput" name="school" value="{{ old('school') }}" required autocomplete="off"
                    placeholder="Ketik nama sekolahmu…"
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
                <div id="schoolSuggest" class="hidden absolute z-20 left-0 right-0 mt-1 bg-white border border-slate-200 rounded-lg shadow-lg max-h-64 overflow-y-auto"></div>
                <p class="text-xs text-slate-400 mt-1">Pilih dari saran, atau ketik sendiri kalau tidak ada.</p>
                @error('school')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#0F2C5C] mb-1">Kelas</label>
                <select name="class_level"
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
                    <option value="">Pilih kelas</option>
                    <option value="10" @selected(old('class_level')==='10')>Kelas 10</option>
                    <option value="11" @selected(old('class_level')==='11')>Kelas 11</option>
                    <option value="12" @selected(old('class_level')==='12')>Kelas 12</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#0F2C5C] mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    placeholder="email@gmail.com"
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
                @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#0F2C5C] mb-1">No. WhatsApp <span class="text-slate-400 font-normal">(Opsional)</span></label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp') }}"
                    placeholder="08xx"
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#0F2C5C] mb-2">Minat Jurusan <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-3 gap-3">
                    @foreach ([
                        ['SI', '💼', 'Sistem Informasi'],
                        ['TI', '💻', 'Teknik Informatika'],
                        ['unsure', '🤔', 'Belum Tahu'],
                    ] as $opt)
                        <label class="cursor-pointer">
                            <input type="radio" name="interest" value="{{ $opt[0] }}"
                                @checked(old('interest')===$opt[0]) class="peer sr-only" required>
                            <div class="border-2 border-slate-200 rounded-xl p-4 text-center peer-checked:border-amber-400 peer-checked:bg-amber-50 hover:border-slate-300 transition">
                                <div class="text-2xl mb-1">{{ $opt[1] }}</div>
                                <p class="text-xs font-semibold text-[#0F2C5C] leading-tight">{{ $opt[2] }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('interest')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <hr class="border-slate-200">

            <div>
                <label class="block text-sm font-semibold text-[#0F2C5C] mb-1">Password <span class="text-red-500">*</span></label>
                <input type="password" name="password" required
                    placeholder="Minimal 8 karakter"
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
                @error('password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#0F2C5C] mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                <input type="password" name="password_confirmation" required
                    placeholder="Ulangi password"
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
            </div>

            <button type="submit"
                class="w-full py-3 bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] font-semibold rounded-lg transition">
                Daftar & Lanjut →
            </button>

            <p class="text-center text-xs text-slate-400">
                🔒 Data kamu aman dan hanya untuk keperluan edukasi UKRIDA.
            </p>

            <p class="text-center text-sm text-slate-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-[#0F2C5C] font-semibold hover:underline">Masuk di sini</a>
            </p>
        </form>
    </div>
</div>

<script>
(function () {
    const input = document.getElementById('schoolInput');
    const box   = document.getElementById('schoolSuggest');
    const url   = "{{ route('api.schools.search') }}";
    let timer, lastQuery = '';

    function hide() { box.classList.add('hidden'); }
    function show(items) {
        if (!items.length) { box.innerHTML = ''; hide(); return; }
        box.innerHTML = items.map(i =>
            `<div class="suggest-item px-3 py-2 text-sm hover:bg-amber-50 cursor-pointer border-b border-slate-100 last:border-0" data-name="${i.name.replace(/"/g,'&quot;')}">
                <div class="font-medium text-slate-800">${i.name}</div>
                ${i.meta ? `<div class="text-xs text-slate-500">${i.meta}</div>` : ''}
            </div>`
        ).join('');
        box.classList.remove('hidden');
        box.querySelectorAll('.suggest-item').forEach(el => {
            el.addEventListener('mousedown', e => {
                e.preventDefault();
                input.value = el.dataset.name;
                hide();
            });
        });
    }

    input.addEventListener('input', () => {
        const q = input.value.trim();
        clearTimeout(timer);
        if (q.length < 2) { hide(); return; }
        if (q === lastQuery) return;
        lastQuery = q;
        timer = setTimeout(() => {
            fetch(`${url}?q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(show)
                .catch(hide);
        }, 200);
    });

    input.addEventListener('blur', () => setTimeout(hide, 150));
    input.addEventListener('focus', () => { if (box.innerHTML) box.classList.remove('hidden'); });
})();
</script>
@endsection
