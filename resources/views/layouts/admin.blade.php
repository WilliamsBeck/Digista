@extends('layouts.app')

@section('content')
<div class="min-h-screen">
    <nav class="bg-[#0F2C5C] text-white">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-amber-400 flex items-center justify-center font-bold text-[#0F2C5C]">D</div>
                    <span class="font-bold">DSAP · Admin</span>
                </a>
                <div class="hidden md:flex items-center gap-1 text-sm">
                    @php $r = request()->route()?->getName(); @endphp
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-3 py-1.5 rounded-full {{ $r === 'admin.dashboard' ? 'bg-white/15' : 'hover:bg-white/10' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.schools.index') }}"
                       class="px-3 py-1.5 rounded-full {{ str_starts_with($r ?? '', 'admin.schools') ? 'bg-white/15' : 'hover:bg-white/10' }}">
                        Sekolah
                    </a>
                    <a href="{{ route('admin.regions.index') }}"
                       class="px-3 py-1.5 rounded-full {{ str_starts_with($r ?? '', 'admin.regions') ? 'bg-white/15' : 'hover:bg-white/10' }}">
                        Wilayah
                    </a>
                    {{-- Bank Soal: aktif untuk questions, answer-options, dan competencies --}}
                    <a href="{{ route('admin.questions.index') }}"
                       class="px-3 py-1.5 rounded-full {{ (str_starts_with($r ?? '', 'admin.questions') || str_starts_with($r ?? '', 'admin.answer-options') || str_starts_with($r ?? '', 'admin.competencies')) ? 'bg-white/15' : 'hover:bg-white/10' }}">
                        Bank Soal
                    </a>
                </div>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <span class="opacity-80 hidden sm:inline">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="px-4 py-1.5 rounded-full border border-white/30 hover:bg-white/10 transition">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">
        @if (session('status'))
            @php $s = session('status'); @endphp
            <div class="mb-6 bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-3 text-sm text-emerald-900">
                {{ is_array($s) ? $s['message'] : $s }}
                @if (is_array($s) && !empty($s['errors']))
                    <details class="mt-2">
                        <summary class="cursor-pointer text-emerald-800 font-medium">Lihat {{ count($s['errors']) }} catatan</summary>
                        <ul class="mt-2 list-disc list-inside text-emerald-800/90 text-xs space-y-0.5">
                            @foreach ($s['errors'] as $e) <li>{{ $e }}</li> @endforeach
                        </ul>
                    </details>
                @endif
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 bg-rose-50 border border-rose-200 rounded-xl px-4 py-3 text-sm text-rose-900">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
        @endif

        @yield('admin_content')
    </main>
</div>
@endsection