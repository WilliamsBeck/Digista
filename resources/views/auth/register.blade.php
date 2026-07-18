@extends('layouts.app')

@section('title', 'Daftar & Mulai Funssessment — UTP')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-xl bg-white rounded-2xl shadow-lg p-8">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-block flex flex-col items-center">
                <img src="{{ asset('images/ukrida-logo.png') }}" alt="UTP Logo" class="w-14 h-14 object-contain bg-white rounded-full p-1 mb-2 border border-slate-200">
                <div class="text-2xl font-bold text-[#0F2C5C]">UTP</div>
            </a>
            <h1 class="text-xl font-bold mt-2">Daftar Akun Baru</h1>
            <p class="text-sm text-slate-500 mt-1">Lengkapi data untuk memulai funssessment</p>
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
                <input type="text" id="schoolInput" autocomplete="off"
                    value="{{ old('school') }}"
                    placeholder="Ketik nama sekolahmu…"
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
                <input type="hidden" name="school_id" id="schoolId" value="{{ old('school_id') }}">
                <div id="schoolSuggest" class="hidden absolute z-20 left-0 right-0 mt-1 bg-white border border-slate-200 rounded-lg shadow-lg max-h-64 overflow-y-auto"></div>
                <p id="schoolHint" class="text-xs text-slate-400 mt-1">Ketik 2 huruf lalu pilih dari saran. Hanya sekolah yang terdaftar yang bisa dipilih.</p>
                @error('school_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    @php
                        $oldClass = old('class_level');
                        $classLabels = ['10' => 'Kelas 10', '11' => 'Kelas 11', '12' => 'Kelas 12'];
                    @endphp
                    <label class="block text-sm font-semibold text-[#0F2C5C] mb-1">Kelas <span class="text-red-500">*</span></label>
                    <div class="relative" id="classDD">
                        <button type="button" id="classTrigger"
                            class="w-full flex items-center justify-between text-left px-3 py-2.5 border border-slate-300 rounded-lg bg-white focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 cursor-pointer">
                            <span id="classLabel" class="{{ $oldClass ? 'text-slate-900' : 'text-slate-400' }} text-sm">{{ $oldClass ? $classLabels[$oldClass] : 'Pilih kelas' }}</span>
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div id="classPanel" class="hidden absolute z-30 left-0 right-0 mt-1 bg-white border border-slate-200 rounded-lg shadow-lg overflow-hidden">
                            @foreach ($classLabels as $val => $text)
                                <div class="class-opt px-3 py-2 text-sm hover:bg-amber-50 cursor-pointer" data-value="{{ $val }}">{{ $text }}</div>
                            @endforeach
                        </div>
                    </div>
                    <input type="hidden" name="class_level" id="classValue" value="{{ $oldClass }}">
                    @error('class_level')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    @php
                        $majorGroups = [
                            'SMA / MA' => ['MIPA (IPA)', 'IPS', 'Bahasa dan Budaya', 'Keagamaan'],
                            'SMK — Teknologi & Rekayasa' => ['Teknik Otomotif', 'Teknik Mesin', 'Teknik Elektronika', 'Teknik Ketenagalistrikan', 'Teknik Pemesinan', 'Teknik Konstruksi & Properti', 'Teknik Geomatika & Geospasial'],
                            'SMK — Teknologi Informasi & Komunikasi' => ['Rekayasa Perangkat Lunak (RPL)', 'Teknik Komputer & Jaringan (TKJ)', 'Multimedia', 'Animasi', 'Sistem Informatika, Jaringan & Aplikasi (SIJA)'],
                            'SMK — Kesehatan & Pekerjaan Sosial' => ['Asisten Keperawatan', 'Farmasi', 'Analis Kesehatan', 'Pekerjaan Sosial'],
                            'SMK — Bisnis & Manajemen' => ['Akuntansi & Keuangan Lembaga (AKL)', 'Otomatisasi & Tata Kelola Perkantoran (OTKP)', 'Bisnis Daring & Pemasaran (BDP)', 'Manajemen Logistik'],
                            'SMK — Pariwisata' => ['Perhotelan', 'Usaha Perjalanan Wisata (UPW)', 'Kuliner / Tata Boga', 'Tata Busana', 'Tata Kecantikan'],
                            'SMK — Agribisnis & Agroteknologi' => ['Agribisnis Tanaman', 'Agribisnis Ternak', 'Agribisnis Pengolahan Hasil Pertanian', 'Kehutanan'],
                            'SMK — Kemaritiman' => ['Nautika Kapal Niaga', 'Teknika Kapal Niaga', 'Perikanan'],
                            'SMK — Seni & Industri Kreatif' => ['Desain Komunikasi Visual (DKV)', 'Seni Musik', 'Seni Tari', 'Seni Rupa', 'Broadcasting & Perfilman'],
                        ];
                        $allMajors = collect($majorGroups)->flatten()->all();
                        $oldMajor = old('major');
                        $isOther = $oldMajor && !in_array($oldMajor, $allMajors);
                    @endphp
                    <label class="block text-sm font-semibold text-[#0F2C5C] mb-1">Jurusan <span class="text-red-500">*</span></label>
                    <div class="relative" id="majorDD">
                        <button type="button" id="majorTrigger"
                            class="w-full flex items-center justify-between text-left px-3 py-2.5 border border-slate-300 rounded-lg bg-white focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 cursor-pointer">
                            <span id="majorLabel" class="text-slate-400 text-sm">{{ $oldMajor ?: 'Pilih jurusan' }}</span>
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div id="majorPanel" class="hidden absolute z-30 left-0 right-0 mt-1 bg-white border border-slate-200 rounded-lg shadow-lg max-h-64 overflow-y-auto">
                            @foreach ($majorGroups as $group => $items)
                                <div class="px-3 py-1.5 text-xs font-semibold text-slate-500 bg-slate-50 sticky top-0">{{ $group }}</div>
                                @foreach ($items as $m)
                                    <div class="major-opt px-3 py-2 text-sm hover:bg-amber-50 cursor-pointer" data-value="{{ $m }}">{{ $m }}</div>
                                @endforeach
                            @endforeach
                            <div class="major-opt px-3 py-2 text-sm hover:bg-amber-50 cursor-pointer border-t border-slate-200 italic text-slate-600" data-value="__other">Lainnya…</div>
                        </div>
                    </div>
                    <input type="hidden" name="major" id="majorValue" value="{{ $oldMajor }}">
                    <input type="text" id="majorOther" placeholder="Ketik jurusan kamu"
                        value="{{ $isOther ? $oldMajor : '' }}"
                        class="{{ $isOther ? '' : 'hidden' }} w-full mt-2 px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
                    @error('major')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#0F2C5C] mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    placeholder="email@gmail.com"
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
                @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#0F2C5C] mb-1">No. WhatsApp <span class="text-red-500">*</span></label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" required
                    placeholder="08xx"
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
                @error('whatsapp')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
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
                class="w-full py-3 bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] font-semibold rounded-lg transition mt-2 cursor-pointer">
                Daftar & Mulai Funssessment →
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
// Custom dropdown Kelas
(function () {
    const dd     = document.getElementById('classDD');
    const trig   = document.getElementById('classTrigger');
    const panel  = document.getElementById('classPanel');
    const label  = document.getElementById('classLabel');
    const hidden = document.getElementById('classValue');
    if (!dd) return;

    trig.addEventListener('click', () => panel.classList.toggle('hidden'));
    document.addEventListener('click', e => { if (!dd.contains(e.target)) panel.classList.add('hidden'); });

    panel.querySelectorAll('.class-opt').forEach(el => {
        el.addEventListener('click', () => {
            hidden.value = el.dataset.value;
            label.textContent = el.textContent.trim();
            label.className = 'text-slate-900 text-sm';
            panel.classList.add('hidden');
        });
    });
})();

// Custom dropdown Jurusan (selalu buka ke bawah)
(function () {
    const dd      = document.getElementById('majorDD');
    const trig    = document.getElementById('majorTrigger');
    const panel   = document.getElementById('majorPanel');
    const label   = document.getElementById('majorLabel');
    const hidden  = document.getElementById('majorValue');
    const other   = document.getElementById('majorOther');
    if (!dd) return;

    function open()  { panel.classList.remove('hidden'); }
    function close() { panel.classList.add('hidden'); }

    function setValue(val, displayText) {
        if (val === '__other') {
            label.textContent = 'Lainnya…';
            label.className = 'text-slate-900 text-sm';
            other.classList.remove('hidden');
            other.focus();
            hidden.value = other.value || '';
        } else {
            label.textContent = displayText || val;
            label.className = 'text-slate-900 text-sm';
            other.classList.add('hidden');
            other.value = '';
            hidden.value = val;
        }
    }

    trig.addEventListener('click', () => panel.classList.contains('hidden') ? open() : close());
    document.addEventListener('click', e => { if (!dd.contains(e.target)) close(); });

    panel.querySelectorAll('.major-opt').forEach(el => {
        el.addEventListener('click', () => {
            setValue(el.dataset.value, el.textContent.trim());
            close();
        });
    });

    other.addEventListener('input', () => { hidden.value = other.value; });

    // Init dari old()
    @if ($oldMajor && !$isOther)
        label.textContent = @json($oldMajor);
        label.className = 'text-slate-900 text-sm';
    @elseif ($isOther)
        label.textContent = 'Lainnya…';
        label.className = 'text-slate-900 text-sm';
    @endif
})();

(function () {
    const input    = document.getElementById('schoolInput');
    const hidden   = document.getElementById('schoolId');
    const box      = document.getElementById('schoolSuggest');
    const hint     = document.getElementById('schoolHint');
    const form     = input.closest('form');
    const url      = "{{ route('api.schools.search') }}";
    let timer, lastQuery = '';

    function setStatus(ok) {
        if (ok) {
            input.classList.remove('border-rose-400'); input.classList.add('border-emerald-400');
            hint.textContent = '✓ Sekolah terpilih.';
            hint.className = 'text-xs text-emerald-600 mt-1';
        } else {
            input.classList.remove('border-emerald-400');
            hint.textContent = 'Ketik 2 huruf lalu pilih dari saran. Hanya sekolah terdaftar yang bisa dipilih.';
            hint.className = 'text-xs text-slate-400 mt-1';
        }
    }
    function hide() { box.classList.add('hidden'); }
    function show(items) {
        if (!items.length) { box.innerHTML = '<div class="px-3 py-2 text-sm text-slate-500">Tidak ada sekolah cocok.</div>'; box.classList.remove('hidden'); return; }
        box.innerHTML = items.map(i =>
            `<div class="suggest-item px-3 py-2 text-sm hover:bg-amber-50 cursor-pointer border-b border-slate-100 last:border-0" data-id="${i.id}" data-name="${i.name.replace(/"/g,'&quot;')}">
                <div class="font-medium text-slate-800">${i.name}</div>
                ${i.meta ? `<div class="text-xs text-slate-500">${i.meta}</div>` : ''}
            </div>`
        ).join('');
        box.classList.remove('hidden');
        box.querySelectorAll('.suggest-item').forEach(el => {
            el.addEventListener('mousedown', e => {
                e.preventDefault();
                input.value = el.dataset.name;
                hidden.value = el.dataset.id;
                setStatus(true);
                hide();
            });
        });
    }

    input.addEventListener('input', () => {
        hidden.value = ''; // reset link saat user ngetik
        setStatus(false);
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

    form.addEventListener('submit', e => {
        if (!hidden.value) {
            e.preventDefault();
            input.classList.add('border-rose-400');
            hint.textContent = '⚠ Pilih sekolah dari daftar saran terlebih dulu.';
            hint.className = 'text-xs text-rose-600 mt-1';
            input.focus();
        }
    });

    // Inisialisasi: kalau ada old('school_id') dari validasi sebelumnya
    if (hidden.value) setStatus(true);
})();
</script>
@endsection
