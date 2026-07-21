@extends('layouts.app')

@push('head')
<style>
    button, [type='button'], [type='reset'], [type='submit'], a, select, [data-select-wrapper] {
        cursor: pointer !important;
    }
</style>
@endpush

@section('content')
@php
    $r = request()->route()?->getName();
    $navItems = [
        ['route' => 'admin.dashboard',        'label' => 'Dashboard',
         'svg' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
         'match' => fn($n) => $n === 'admin.dashboard'],
        ['route' => 'admin.students.index',   'label' => 'Data Siswa',
         'svg' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm8-4a3 3 0 11-6 0 3 3 0 016 0z',
         'match' => fn($n) => str_starts_with($n ?? '', 'admin.students')],
        ['route' => 'admin.schools.index',    'label' => 'Sekolah',
         'svg' => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422A12.083 12.083 0 0121 13.5c0 2.485-4.03 4.5-9 4.5s-9-2.015-9-4.5c0-.98.31-1.9.84-2.922L12 14zm-6 4.5V13l6 3',
         'match' => fn($n) => str_starts_with($n ?? '', 'admin.schools')],
        ['route' => 'admin.regions.index',    'label' => 'Wilayah',
         'svg' => 'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7',
         'match' => fn($n) => str_starts_with($n ?? '', 'admin.regions')],
        ['route' => 'admin.questions.index',  'label' => 'Bank Soal',
         'svg' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
         'match' => fn($n) => str_starts_with($n ?? '', 'admin.questions') || str_starts_with($n ?? '', 'admin.answer-options') || str_starts_with($n ?? '', 'admin.competencies')],
        ['route' => 'admin.settings.assessment', 'label' => 'Pengaturan Tes',
         'svg' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
         'match' => fn($n) => str_starts_with($n ?? '', 'admin.settings')],
    ];
@endphp

<div class="min-h-screen flex">
    {{-- Sidebar --}}
    <aside id="sidebar"
           class="fixed lg:sticky lg:translate-x-0 top-0 left-0 z-40 w-64 h-screen bg-[#0F2C5C] text-white flex flex-col transition-transform duration-200 -translate-x-full">
        <a href="{{ route('admin.dashboard') }}" class="px-5 py-5 border-b border-white/10 flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-amber-400 flex items-center justify-center font-bold text-[#0F2C5C]">D</div>
            <div>
                <p class="font-bold leading-tight">Digista</p>
                <p class="text-xs text-white/60 leading-tight">Admin Panel</p>
            </div>
        </a>

        <nav class="flex-1 px-3 py-5 overflow-y-auto">
            <p class="px-3 mb-2 text-[10px] font-semibold tracking-[0.18em] uppercase text-white/35">Menu Utama</p>
            <div class="space-y-1.5">
                @foreach ($navItems as $item)
                    @php $active = $item['match']($r); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="relative flex items-center gap-3 px-3 py-3 rounded-xl text-sm transition-colors group
                              {{ $active ? 'bg-white/10 text-white font-semibold' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                        @if ($active)
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-amber-400"></span>
                        @endif
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $active ? 'text-amber-400' : 'text-white/40 group-hover:text-white/70' }} transition-colors"
                             fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['svg'] }}"/>
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </nav>

        <div class="px-3 py-4 border-t border-white/10">
            <div class="px-3 py-2 text-xs text-white/60">
                <p class="truncate font-medium text-white/80">{{ Auth::user()->name }}</p>
                <p class="truncate text-white/40">{{ Auth::user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-full bg-rose-500/10 border border-rose-500/20 text-rose-400 hover:bg-rose-500 hover:text-white text-sm font-semibold transition cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile overlay --}}
    <div id="sidebarOverlay" class="hidden fixed inset-0 bg-black/40 z-30 lg:hidden"></div>

    {{-- Main --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="lg:hidden sticky top-0 z-20 bg-[#0F2C5C] text-white border-b border-[#0a1f42] px-4 py-3 flex items-center gap-3 shadow-md">
            <button id="sidebarToggle" class="p-2 rounded-lg hover:bg-white/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <span class="font-bold">Digista · Admin</span>
        </header>

        <main class="flex-1 px-6 py-8 lg:px-10 lg:py-10 max-w-[1400px] w-full mx-auto">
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

            @if (session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-3 text-sm text-emerald-900">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-rose-50 border border-rose-200 rounded-xl px-4 py-3 text-sm text-rose-900">{{ session('error') }}</div>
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
</div>

<script>
(function () {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle  = document.getElementById('sidebarToggle');
    if (!sidebar || !toggle) return;
    const open  = () => { sidebar.classList.remove('-translate-x-full'); overlay.classList.remove('hidden'); };
    const close = () => { sidebar.classList.add('-translate-x-full'); overlay.classList.add('hidden'); };
    toggle.addEventListener('click', () => sidebar.classList.contains('-translate-x-full') ? open() : close());
    overlay.addEventListener('click', close);
})();

// Animated chevron for every custom select wrapper
(function () {
    function initSelectArrows() {
        document.querySelectorAll('[data-select-wrapper]').forEach(wrapper => {
            const sel   = wrapper.querySelector('select');
            const arrow = wrapper.querySelector('[data-select-arrow]');
            if (!sel || !arrow) return;

            let isOpen = false;

            // Toggle open on mousedown (before focus)
            sel.addEventListener('mousedown', () => {
                isOpen = !isOpen;
                arrow.style.transform = isOpen ? 'rotate(180deg)' : 'rotate(0deg)';
            });

            // Always close on blur
            sel.addEventListener('blur', () => {
                isOpen = false;
                arrow.style.transform = 'rotate(0deg)';
            });

            // Also close on change (selection made)
            sel.addEventListener('change', () => {
                isOpen = false;
                arrow.style.transform = 'rotate(0deg)';
            });
        });
    }
    document.addEventListener('DOMContentLoaded', initSelectArrows);
})();
</script>
@endsection
