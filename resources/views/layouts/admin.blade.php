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
        ['route' => 'admin.dashboard',        'label' => 'Dashboard', 'icon' => '🏠', 'match' => fn($n) => $n === 'admin.dashboard'],
        ['route' => 'admin.students.index',   'label' => 'Data Siswa', 'icon' => '👥', 'match' => fn($n) => str_starts_with($n ?? '', 'admin.students')],
        ['route' => 'admin.schools.index',    'label' => 'Sekolah',   'icon' => '🏫', 'match' => fn($n) => str_starts_with($n ?? '', 'admin.schools')],
        ['route' => 'admin.regions.index',    'label' => 'Wilayah',   'icon' => '🗺️',  'match' => fn($n) => str_starts_with($n ?? '', 'admin.regions')],
        ['route' => 'admin.questions.index',  'label' => 'Bank Soal', 'icon' => '📝', 'match' => fn($n) => str_starts_with($n ?? '', 'admin.questions') || str_starts_with($n ?? '', 'admin.answer-options') || str_starts_with($n ?? '', 'admin.competencies')],
        ['route' => 'admin.settings.assessment', 'label' => 'Pengaturan Tes', 'icon' => '⚙️', 'match' => fn($n) => str_starts_with($n ?? '', 'admin.settings')],
    ];
@endphp

<div class="min-h-screen flex">
    {{-- Sidebar --}}
    <aside id="sidebar"
           class="fixed lg:sticky lg:translate-x-0 top-0 left-0 z-40 w-64 h-screen bg-[#0F2C5C] text-white flex flex-col transition-transform duration-200 -translate-x-full">
        <a href="{{ route('admin.dashboard') }}" class="px-5 py-5 border-b border-white/10 flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-amber-400 flex items-center justify-center font-bold text-[#0F2C5C]">U</div>
            <div>
                <p class="font-bold leading-tight">UTP</p>
                <p class="text-xs text-white/60 leading-tight">Admin Panel</p>
            </div>
        </a>

        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            @foreach ($navItems as $item)
                @php $active = $item['match']($r); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ $active ? 'bg-white/15 font-semibold' : 'hover:bg-white/10 text-white/85' }}">
                    <span class="text-base">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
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
            <span class="font-bold">UTP · Admin</span>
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
