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

            <div>
                <label class="block text-sm font-semibold text-[#0F2C5C] mb-1">Asal Sekolah <span class="text-red-500">*</span></label>
                <input type="text" name="school" value="{{ old('school') }}" required
                    placeholder="Contoh: SMAN 1 Jakarta"
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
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
                <label class="block text-sm font-semibold text-[#0F2C5C] mb-1">Kota / Kabupaten <span class="text-red-500">*</span></label>
                <input type="text" name="city" value="{{ old('city') }}" required
                    placeholder="Jakarta Selatan"
                    class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
                @error('city')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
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
@endsection
