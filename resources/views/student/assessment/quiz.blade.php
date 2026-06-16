@extends('layouts.app')

@section('title', 'Lembar Funssestment — UTP')

@section('content')
<div class="min-h-screen bg-slate-50 flex flex-col justify-between" id="quiz-app">
    {{-- Header --}}
    <nav class="bg-[#0F2C5C] text-white px-3 md:px-6 py-3 md:py-4 shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 md:gap-3 min-w-0">
                <img src="https://upload.wikimedia.org/wikipedia/id/8/87/Ukrida_logobaru.png" alt="UTP Logo" class="h-7 md:h-8 object-contain bg-white rounded-full p-1 shrink-0">
                <div class="flex flex-col md:flex-row md:items-center md:gap-3 min-w-0">
                    <span class="font-bold tracking-wider text-amber-400 text-xs md:text-base truncate">UTP FUNSSESTMENT</span>
                    <span class="text-white/40 hidden md:inline">|</span>
                    <span class="text-[10px] md:text-sm opacity-90 truncate max-w-[110px] sm:max-w-[200px] md:max-w-xs">{{ $assestment->title }}</span>
                </div>
            </div>
            <div class="flex items-center gap-2 md:gap-4 shrink-0">
                <div class="flex items-center gap-1 md:gap-2 bg-white/10 px-3 md:px-4 py-1.5 md:py-2 rounded-full border border-white/10">
                    <span class="text-[10px] md:text-xs text-amber-300 font-semibold uppercase tracking-wider hidden md:inline">Sisa Waktu:</span>
                    <span class="font-mono font-bold text-xs md:text-sm tracking-widest text-amber-400" id="timer-display">--:--:--</span>
                </div>
                <button onclick="confirmSubmit()"
                        class="px-3 md:px-5 py-1.5 md:py-2 bg-amber-400 hover:bg-amber-300 text-[#0F2C5C] font-semibold text-xs md:text-sm rounded-full transition shadow-md hover:shadow-lg whitespace-nowrap">
                    <span class="hidden md:inline">Selesai & Kirim</span>
                    <span class="md:hidden">Kirim</span>
                </button>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    {{-- Mobile Sidebar Overlay --}}
    <div id="nav-sidebar-overlay" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[60] hidden lg:hidden" onclick="closeNavSidebar()"></div>

    {{-- Mobile Sidebar Drawer --}}
    <div id="nav-sidebar" class="fixed top-0 left-0 h-full w-[280px] bg-white z-[70] shadow-2xl transform -translate-x-full transition-transform duration-300 ease-in-out lg:hidden">
        <div class="flex items-center justify-between p-5 border-b border-slate-100">
            <h3 class="font-semibold text-slate-800 text-sm">Navigasi Soal</h3>
            <button onclick="closeNavSidebar()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-5 overflow-y-auto" style="max-height: calc(100vh - 130px)">
            <div class="grid grid-cols-5 gap-2" id="navigator-grid-mobile">
                @foreach($questions as $index => $q)
                    <button onclick="goToQuestion({{ $index }}); closeNavSidebar();"
                            id="nav-btn-mobile-{{ $q->id }}"
                            class="aspect-square rounded-xl text-sm font-semibold flex items-center justify-center border transition
                            {{ isset($savedAnswers[$q->id]) ? 'bg-emerald-500 border-emerald-500 text-white shadow-sm' : 'bg-slate-50 border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                        {{ $index + 1 }}
                    </button>
                @endforeach
            </div>
            <div class="mt-6 pt-6 border-t border-slate-100 space-y-2.5 text-xs text-slate-500">
                <div class="flex items-center gap-2">
                    <span class="w-3.5 h-3.5 rounded bg-emerald-500"></span>
                    <span>Sudah dijawab</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3.5 h-3.5 rounded border border-slate-200 bg-slate-50"></span>
                    <span>Belum dijawab</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Mobile Floating Toggle Button --}}
    <button id="nav-toggle-btn" onclick="openNavSidebar()"
            class="fixed bottom-6 left-4 z-[55] w-12 h-12 bg-[#0F2C5C] text-white rounded-full shadow-lg hover:shadow-xl flex items-center justify-center transition-all duration-200 hover:scale-105 active:scale-95 lg:hidden">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
    </button>

    <main class="max-w-7xl mx-auto w-full px-4 md:px-6 py-6 md:py-8 flex-1 grid grid-cols-1 lg:grid-cols-4 gap-6 md:gap-8">
        {{-- Left side: Stepper / Question Navigator (Desktop Only) --}}
        <div class="hidden lg:block lg:col-span-1 bg-white rounded-3xl border border-slate-200 p-6 shadow-sm self-start sticky top-24">
            <h3 class="font-semibold text-slate-800 text-sm mb-4">Navigasi Soal</h3>
            <div class="grid grid-cols-5 gap-2" id="navigator-grid">
                @foreach($questions as $index => $q)
                    <button onclick="goToQuestion({{ $index }})"
                            id="nav-btn-{{ $q->id }}"
                            class="aspect-square rounded-xl text-sm font-semibold flex items-center justify-center border transition
                            {{ isset($savedAnswers[$q->id]) ? 'bg-emerald-500 border-emerald-500 text-white shadow-sm' : 'bg-slate-50 border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                        {{ $index + 1 }}
                    </button>
                @endforeach
            </div>
            <div class="mt-6 pt-6 border-t border-slate-100 space-y-2.5 text-xs text-slate-500">
                <div class="flex items-center gap-2">
                    <span class="w-3.5 h-3.5 rounded bg-emerald-500"></span>
                    <span>Sudah dijawab</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3.5 h-3.5 rounded border border-slate-200 bg-slate-50"></span>
                    <span>Belum dijawab</span>
                </div>
            </div>
        </div>

        {{-- Center: Question Details --}}
        <div class="lg:col-span-3 flex flex-col gap-6">
            @foreach($questions as $index => $q)
                <div id="question-card-{{ $index }}" 
                     class="question-card bg-white rounded-3xl border border-slate-200 p-6 md:p-8 shadow-sm flex flex-col gap-6 transition-all duration-300 {{ $index === 0 ? '' : 'hidden' }}">
                    
                    {{-- Question Header --}}
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <span class="text-xs font-bold text-[#0F2C5C] bg-amber-100 px-3 py-1 rounded-full uppercase tracking-wider">
                            Pertanyaan {{ $index + 1 }} dari {{ count($questions) }}
                        </span>
                        <div class="flex items-center gap-1.5 text-xs text-slate-400">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span id="save-status-{{ $q->id }}">
                                {{ isset($savedAnswers[$q->id]) ? 'Jawaban tersimpan' : 'Belum dijawab' }}
                            </span>
                        </div>
                    </div>

                    {{-- Question Text --}}
                    @if($q->question_text)
                        <h2 class="text-lg md:text-xl font-semibold text-slate-800 leading-relaxed">
                            {!! nl2br(e($q->question_text)) !!}
                        </h2>
                    @endif

                    {{-- Question Media --}}
                    @if($q->media_type !== 'none' && $q->media_url)
                        <div class="rounded-2xl overflow-hidden bg-slate-900 shadow-inner max-w-2xl mx-auto w-full aspect-video flex items-center justify-center border border-slate-200">
                            @if($q->media_type === 'image')
                                <img src="{{ $q->media_url }}" alt="Media Soal {{ $index + 1 }}" class="max-h-full max-w-full object-contain hover:scale-[1.02] transition-transform duration-300">
                            @elseif($q->media_type === 'video')
                                <video controls class="w-full h-full object-contain">
                                    <source src="{{ $q->media_url }}" type="video/mp4">
                                    Browser Anda tidak mendukung player video.
                                </video>
                            @endif
                        </div>
                    @endif

                    {{-- Answer Options --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                        @foreach($q->answerOptions as $opt)
                            @php 
                                $isChosen = ($savedAnswers[$q->id] ?? null) == $opt->id;
                            @endphp
                            <button onclick="selectAnswer({{ $q->id }}, {{ $opt->id }}, '{{ $opt->option_label }}')"
                                    id="option-card-{{ $opt->id }}"
                                    class="option-card flex flex-col gap-4 text-left p-5 rounded-2xl border transition-all duration-200 hover:shadow-md active:scale-[0.99] group
                                    {{ $isChosen ? 'border-[#0F2C5C] bg-[#0F2C5C]/5 shadow-sm ring-1 ring-[#0F2C5C]' : 'border-slate-200 bg-white hover:border-slate-300' }}">
                                
                                <div class="flex items-start gap-4">
                                    <span id="option-badge-{{ $opt->id }}" 
                                          class="shrink-0 w-8 h-8 rounded-full text-sm font-bold flex items-center justify-center border transition-all duration-200
                                          {{ $isChosen ? 'bg-[#0F2C5C] text-white border-[#0F2C5C]' : 'bg-slate-50 text-slate-500 border-slate-200 group-hover:bg-[#0F2C5C] group-hover:text-white group-hover:border-[#0F2C5C]' }}">
                                        {{ $opt->option_label }}
                                    </span>
                                    
                                    <div class="flex-1 min-w-0">
                                        @if($opt->option_text)
                                            <p class="text-slate-700 text-sm font-medium leading-relaxed group-hover:text-slate-900 transition-colors">
                                                {{ $opt->option_text }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                {{-- Option Media --}}
                                @if($opt->media_type !== 'none' && $opt->media_url)
                                    <div class="rounded-xl overflow-hidden bg-slate-100 border border-slate-200 max-w-full aspect-video flex items-center justify-center">
                                        @if($opt->media_type === 'image')
                                            <img src="{{ $opt->media_url }}" alt="Opsi {{ $opt->option_label }}" class="max-h-full max-w-full object-contain">
                                        @elseif($opt->media_type === 'video')
                                            <video controls class="w-full h-full object-contain" onclick="event.stopPropagation()">
                                                <source src="{{ $opt->media_url }}" type="video/mp4">
                                            </video>
                                        @endif
                                    </div>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach

            {{-- Navigation Buttons --}}
            <div class="flex items-center justify-between mt-2">
                <button id="prev-btn" onclick="prevQuestion()"
                        class="px-6 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-600 hover:bg-slate-50 font-medium text-sm transition shadow-sm disabled:opacity-40 disabled:cursor-not-allowed">
                    ← Kembali
                </button>
                <button id="next-btn" onclick="nextQuestion()"
                        class="px-6 py-2.5 bg-[#0F2C5C] text-white rounded-xl hover:bg-[#0a1f42] font-medium text-sm transition shadow-sm">
                    Lanjut →
                </button>
            </div>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-slate-200 py-4 text-center text-xs text-slate-400 mt-8">
        UTP &copy; 2026. Data jawaban disimpan otomatis secara berkala.
    </footer>

    {{-- Confirm Modal --}}
    <div id="confirm-modal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 flex flex-col gap-5 transform scale-95 opacity-0 transition-all duration-300" id="confirm-modal-box">
            <div class="text-4xl text-center">🏆</div>
            <div class="text-center">
                <h3 class="font-bold text-lg text-slate-800">Selesaikan Funssestment?</h3>
                <p class="text-sm text-slate-500 mt-2">
                    Pastikan Anda telah menjawab semua soal. Setelah dikirim, jawaban tidak dapat diubah kembali dan rekomendasi program studi akan langsung dihitung.
                </p>
            </div>
            <div class="flex gap-3 mt-2">
                <button onclick="closeConfirmModal()" 
                        class="flex-1 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button onclick="submitQuiz()" 
                        class="flex-1 py-2.5 bg-[#0F2C5C] hover:bg-[#0a1f42] text-white rounded-xl text-sm font-semibold transition">
                    Ya, Kirim Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const questions = @json($questions);
    let currentIndex = 0;
    let remainingSeconds = {{ $remainingSeconds }};
    const sessionToken = "{{ csrf_token() }}";
    
    // Timer Logic
    function startTimer() {
        const timerDisplay = document.getElementById('timer-display');
        
        const interval = setInterval(() => {
            if (remainingSeconds <= 0) {
                clearInterval(interval);
                timerDisplay.innerText = "Habis";
                autoSubmitQuiz();
                return;
            }
            
            remainingSeconds--;
            
            const minutesLeft = Math.ceil(remainingSeconds / 60);
            timerDisplay.innerText = minutesLeft + ' Menit';
        }, 1000);
    }
    
    // Navigation Logic
    function goToQuestion(index) {
        if (index < 0 || index >= questions.length) return;
        
        // Hide active card
        document.getElementById(`question-card-${currentIndex}`).classList.add('hidden');
        
        // Update index
        currentIndex = index;
        
        // Show new card
        document.getElementById(`question-card-${currentIndex}`).classList.remove('hidden');
        
        // Update button states
        document.getElementById('prev-btn').disabled = currentIndex === 0;
        document.getElementById('next-btn').innerText = currentIndex === questions.length - 1 ? 'Selesai ✓' : 'Lanjut →';
    }
    
    function prevQuestion() {
        goToQuestion(currentIndex - 1);
    }
    
    function nextQuestion() {
        if (currentIndex === questions.length - 1) {
            confirmSubmit();
        } else {
            goToQuestion(currentIndex + 1);
        }
    }
    
    // Answer Selection & Auto-save via AJAX
    function selectAnswer(questionId, optionId, optionLabel) {
        // Find question card options and update styling locally
        const questionObj = questions.find(q => q.id === questionId);
        if (!questionObj) return;

        questionObj.answer_options.forEach(opt => {
            const card = document.getElementById(`option-card-${opt.id}`);
            const badge = document.getElementById(`option-badge-${opt.id}`);
            
            if (opt.id === optionId) {
                card.classList.remove('border-slate-200', 'bg-white', 'hover:border-slate-300');
                card.classList.add('border-[#0F2C5C]', 'bg-[#0F2C5C]/5', 'ring-1', 'ring-[#0F2C5C]');
                badge.classList.remove('bg-slate-50', 'text-slate-500', 'border-slate-200');
                badge.classList.add('bg-[#0F2C5C]', 'text-white', 'border-[#0F2C5C]');
            } else {
                card.classList.remove('border-[#0F2C5C]', 'bg-[#0F2C5C]/5', 'ring-1', 'ring-[#0F2C5C]');
                card.classList.add('border-slate-200', 'bg-white', 'hover:border-slate-300');
                badge.classList.remove('bg-[#0F2C5C]', 'text-white', 'border-[#0F2C5C]');
                badge.classList.add('bg-slate-50', 'text-slate-500', 'border-slate-200');
            }
        });

        // Set status to saving
        const statusText = document.getElementById(`save-status-${questionId}`);
        statusText.innerText = "Menyimpan...";
        statusText.classList.remove('text-emerald-500');
        statusText.classList.add('text-amber-500');

        // Make AJAX post
        fetch("{{ route('student.assessment.save-answer') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': sessionToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                question_id: questionId,
                answer_option_id: optionId
            })
        })
        .then(response => {
            if (!response.ok) throw new Error('Network response error');
            return response.json();
        })
        .then(data => {
            // Update status text
            statusText.innerText = "Jawaban tersimpan";
            statusText.classList.remove('text-amber-500');
            statusText.classList.add('text-emerald-500');

            // Update navigator grid button background (desktop + mobile)
            const navBtn = document.getElementById(`nav-btn-${questionId}`);
            const navBtnMobile = document.getElementById(`nav-btn-mobile-${questionId}`);
            const answeredClass = "aspect-square rounded-xl text-sm font-semibold flex items-center justify-center border transition bg-emerald-500 border-emerald-500 text-white shadow-sm";
            if (navBtn) navBtn.className = answeredClass;
            if (navBtnMobile) navBtnMobile.className = answeredClass;
        })
        .catch(error => {
            statusText.innerText = "Gagal menyimpan jawaban";
            statusText.classList.remove('text-amber-500');
            statusText.classList.add('text-rose-500');
            alert('Gagal mengirim jawaban ke server. Harap periksa jaringan internet Anda.');
        });
    }

    // Modal & Submit
    function confirmSubmit() {
        const modal = document.getElementById('confirm-modal');
        const box = document.getElementById('confirm-modal-box');
        
        modal.classList.remove('hidden');
        setTimeout(() => {
            box.classList.remove('scale-95', 'opacity-0');
            box.classList.add('scale-100', 'opacity-100');
        }, 50);
    }

    function closeConfirmModal() {
        const modal = document.getElementById('confirm-modal');
        const box = document.getElementById('confirm-modal-box');
        
        box.classList.remove('scale-100', 'opacity-100');
        box.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    function submitQuiz() {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = "{{ route('student.assessment.submit') }}";
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = sessionToken;
        form.appendChild(csrfInput);
        
        document.body.appendChild(form);
        form.submit();
    }

    function autoSubmitQuiz() {
        alert('Waktu Anda telah habis! Sistem akan mengirim jawaban secara otomatis.');
        submitQuiz();
    }

    // Sidebar Navigation (Mobile)
    function openNavSidebar() {
        const sidebar = document.getElementById('nav-sidebar');
        const overlay = document.getElementById('nav-sidebar-overlay');
        sidebar.classList.remove('-translate-x-full');
        sidebar.classList.add('translate-x-0');
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeNavSidebar() {
        const sidebar = document.getElementById('nav-sidebar');
        const overlay = document.getElementById('nav-sidebar-overlay');
        sidebar.classList.remove('translate-x-0');
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
        document.body.style.overflow = '';
    }

    // Initialize Page
    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('prev-btn').disabled = true;
        startTimer();
    });
</script>

<style>
    .question-card.hidden {
        display: none !important;
    }
</style>
@endsection
