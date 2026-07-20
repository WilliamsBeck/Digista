@extends('layouts.app')

@section('title', 'Lembar Funssessment — UTP')

@section('content')
<div class="min-h-screen bg-slate-200 flex flex-col relative overflow-x-hidden pb-24 md:pb-28" id="quiz-app">
    {{-- Header --}}
    <nav class="bg-[#0F2C5C] text-white px-4 py-3 flex items-center justify-between shadow-md z-40 sticky top-0">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/ukrida-logo.png') }}" alt="UKRIDA" class="h-8 md:h-10 object-contain">
            <span class="font-bold tracking-widest hidden md:inline text-lg">UKRIDA</span>
        </div>
        
        <div class="flex flex-col items-center flex-1">
            <span class="text-[10px] md:text-xs font-medium mb-1" id="progress-text">Soal 1 dari {{ count($questions) }}</span>
            <div class="w-24 md:w-48 h-1.5 bg-white/20 rounded-full overflow-hidden">
                <div class="h-full bg-amber-400 transition-all duration-300" id="progress-bar-fill" style="width: 0%"></div>
            </div>
        </div>

        <div class="flex items-center gap-2 bg-amber-400 text-[#0F2C5C] px-3 py-1.5 md:px-4 md:py-2 rounded-lg font-bold shadow-sm shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            <span id="timer-display" class="text-sm md:text-base">--:--</span>
        </div>
    </nav>

    {{-- Main Container --}}
    <div class="flex-1 w-full max-w-5xl mx-auto p-4 md:p-6 flex flex-col relative z-10">
        
        {{-- Question Area --}}
        <div class="flex-1 flex flex-col">
            @foreach($questions as $index => $q)
                <div id="question-card-{{ $index }}" class="question-card flex-col flex-1 {{ $index === 0 ? 'flex' : 'hidden' }}">
                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden flex-1 flex flex-col mb-4">
                        {{-- Top Green Header --}}
                        <div class="bg-[#edf6e8] px-4 py-2 border-b border-[#dcebd4]">
                            <h3 class="text-[#4caf50] font-bold text-xs md:text-sm">Soal {{ $index + 1 }}/{{ count($questions) }}</h3>
                        </div>
                        
                        <div class="p-4 md:p-5 flex-1 flex flex-col">
                            {{-- Question Text --}}
                            <h2 class="text-sm md:text-base font-bold text-[#0F2C5C] mb-3 leading-relaxed">
                                {!! nl2br(e($q->question_text)) !!}
                            </h2>

                            {{-- Question Media --}}
                            @if($q->media_type !== 'none' && $q->media_url)
                                <div class="mb-1 rounded-lg overflow-hidden bg-slate-100 border border-slate-200 max-w-2xl mx-auto flex items-center justify-center shrink-0">
                                    @if($q->media_type === 'image')
                                        <img src="{{ $q->media_url }}" alt="Media" class="max-h-44 w-full object-contain cursor-zoom-in hover:opacity-90 transition-opacity" onclick="openImageZoomModal('{{ $q->media_url }}')" title="Klik untuk memperbesar">
                                    @elseif($q->media_type === 'video')
                                        <video controls class="max-h-44 w-full object-contain">
                                            <source src="{{ $q->media_url }}" type="video/mp4">
                                        </video>
                                    @endif
                                </div>
                                @if($q->media_type === 'image')
                                    <p class="text-center text-[10px] text-slate-400 mb-3 flex items-center justify-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" /></svg>
                                        Klik gambar untuk memperbesar
                                    </p>
                                @endif
                            @endif

                            {{-- Options --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @php $letters = ['A', 'B', 'C', 'D', 'E']; @endphp
                                @foreach($q->answerOptions as $optIndex => $opt)
                                    @php 
                                        $isChosen = ($savedAnswers[$q->id] ?? null) == $opt->id;
                                        $letter = $letters[$optIndex] ?? ($optIndex + 1);
                                    @endphp
                                    <button onclick="selectAnswer({{ $q->id }}, {{ $opt->id }}, '{{ $letter }}')"
                                            id="option-card-{{ $opt->id }}"
                                            class="option-card relative p-4 rounded-xl border-2 transition-all duration-200 flex flex-col items-center justify-center text-center min-h-[80px] cursor-pointer
                                            {{ $isChosen ? 'border-[#0F2C5C] bg-[#0F2C5C] text-white shadow-md' : 'border-slate-100 bg-white hover:border-[#0F2C5C] text-slate-700' }}">
                                        
                                        <div id="option-badge-{{ $opt->id }}" 
                                              class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm mb-2 transition-colors
                                              {{ $isChosen ? 'bg-amber-400 text-[#0F2C5C]' : 'bg-slate-100 text-slate-400' }}">
                                            {{ $letter }}
                                        </div>
                                        
                                        <span class="text-sm font-medium leading-snug">{{ $opt->option_text }}</span>

                                        @if($opt->media_type !== 'none' && $opt->media_url)
                                            <div class="mt-2 rounded-lg overflow-hidden bg-white/10" onclick="event.stopPropagation();">
                                                @if($opt->media_type === 'image')
                                                    <img src="{{ $opt->media_url }}" class="max-h-28 w-full object-contain cursor-zoom-in hover:opacity-90 transition-opacity" onclick="openImageZoomModal('{{ $opt->media_url }}')" title="Klik untuk memperbesar">
                                                @endif
                                            </div>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Bottom Actions --}}
            <div class="fixed bottom-0 left-0 right-0 z-40 bg-white border-t border-slate-200 shadow-[0_-4px_15px_-3px_rgba(0,0,0,0.05)] px-4 md:px-6 pt-3 md:pt-4" style="padding-bottom: calc(0.75rem + env(safe-area-inset-bottom));">
                <div class="max-w-5xl mx-auto flex items-center justify-between">
                    <button id="prev-btn" onclick="prevQuestion()" class="text-slate-400 hover:text-slate-600 font-medium text-sm px-4 py-2 transition-colors disabled:opacity-0 cursor-pointer">
                        &lt; Kembali
                    </button>
                    
                    <button id="next-btn" onclick="nextQuestion()" class="bg-amber-400 hover:bg-amber-500 text-[#0F2C5C] px-8 py-2.5 rounded-lg font-bold text-sm shadow-sm transition-colors cursor-pointer">
                        {{ count($questions) > 1 ? 'Next >' : 'Submit' }}
                    </button>

                    <button id="flag-btn" onclick="toggleFlag()" class="border border-slate-200 hover:bg-slate-50 text-slate-500 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                        <span class="hidden sm:inline">Tandai</span>
                    </button>
                </div>
            </div>
        </div>

    </div>

    {{-- Right Toggle Tab for Sidebar --}}
    <button onclick="openNavSidebar()" class="fixed right-0 top-1/2 -translate-y-1/2 bg-[#0F2C5C] text-white py-6 px-1.5 rounded-l-xl shadow-lg z-30 hover:bg-[#0a1f42] transition-colors flex flex-col items-center justify-center gap-2 cursor-pointer">
        <span class="[writing-mode:vertical-lr] rotate-180 text-xs font-semibold tracking-widest">Navigasi Soal</span>
    </button>

    {{-- Sidebar Drawer Overlay --}}
    <div id="nav-sidebar-overlay" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[60] hidden transition-opacity opacity-0" onclick="closeNavSidebar()"></div>

    {{-- Sidebar Drawer --}}
    <div id="nav-sidebar" class="fixed top-0 right-0 h-full w-[320px] bg-white z-[70] shadow-2xl transform translate-x-full transition-transform duration-300 ease-out flex flex-col">
        <div class="bg-[#0F2C5C] text-white p-4 flex items-center justify-between">
            <h3 class="font-semibold">Navigasi Soal</h3>
            <button onclick="closeNavSidebar()" class="text-white/70 hover:text-white transition-colors flex items-center justify-center p-1 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        
        <div class="p-4 border-b border-slate-100 grid grid-cols-3 gap-2">
            <div class="text-center border border-slate-100 rounded-lg py-2 shadow-sm">
                <div class="text-emerald-500 font-bold text-lg" id="count-terjawab">0</div>
                <div class="text-[10px] text-slate-400 font-medium mt-1">TERJAWAB</div>
            </div>
            <div class="text-center border border-slate-100 rounded-lg py-2 shadow-sm">
                <div class="text-slate-600 font-bold text-lg" id="count-belum">{{ count($questions) }}</div>
                <div class="text-[10px] text-slate-400 font-medium mt-1">BELUM</div>
            </div>
            <div class="text-center border border-amber-300 rounded-lg py-2 shadow-sm bg-amber-50">
                <div class="text-amber-500 font-bold text-lg" id="count-ditandai">0</div>
                <div class="text-[10px] text-amber-600 font-medium mt-1">DITANDAI</div>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-4">
            <div class="grid grid-cols-5 gap-2.5">
                @foreach($questions as $index => $q)
                    @php $isAns = isset($savedAnswers[$q->id]); @endphp
                    <button onclick="goToQuestion({{ $index }})"
                            id="nav-btn-{{ $q->id }}"
                            class="aspect-square rounded border text-sm font-semibold flex items-center justify-center transition-all cursor-pointer
                            {{ $isAns ? 'bg-emerald-500 border-emerald-500 text-white' : 'bg-white border-slate-200 text-slate-500 hover:border-slate-300' }}">
                        {{ $index + 1 }}
                    </button>
                @endforeach
            </div>
        </div>
        
        <div class="p-4 border-t border-slate-100 flex items-center justify-center gap-4 text-xs text-slate-500">
            <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-[#0F2C5C]"></span> Saat ini</div>
            <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-500"></span> Terjawab</div>
            <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-amber-400"></span> Ditandai</div>
            <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded border border-slate-200 bg-white"></span> Belum</div>
        </div>
    </div>

    {{-- Confirm Modal --}}
    <div id="confirm-modal" class="fixed inset-0 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden" style="z-index: 9998;">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl flex flex-col gap-4 transform scale-95 opacity-0 transition-all duration-300" id="confirm-modal-box">
            <div class="text-center">
                <h3 class="font-bold text-xl text-[#0F2C5C]">Kumpulkan Jawaban?</h3>
                <p class="text-sm text-slate-500 mt-2">Pastikan semua soal telah terjawab. Anda tidak dapat mengubah jawaban setelah ini.</p>
            </div>
            <div class="flex gap-3 mt-4">
                <button onclick="closeConfirmModal()" class="flex-1 py-2.5 border border-slate-200 rounded-lg text-sm font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer">Batal</button>
                <button onclick="submitQuiz()" class="flex-1 py-2.5 bg-[#0F2C5C] hover:bg-[#0a1f42] text-white rounded-lg text-sm font-semibold transition cursor-pointer">Ya, Kumpulkan</button>
            </div>
        </div>
    </div>
</div>

{{-- Image Zoom Modal --}}
<div id="image-zoom-modal" class="fixed inset-0 flex items-center justify-center p-6 bg-slate-900/90 backdrop-blur-sm hidden" style="z-index: 9999;" onclick="closeImageZoomModal()">
    <div class="flex flex-col items-end gap-2" onclick="event.stopPropagation()">
        {{-- X button above and to the right of the image --}}
        <button onclick="closeImageZoomModal()"
            style="z-index: 10000; background-color: #1e293b; border: 1px solid #475569; cursor: pointer;"
            class="flex items-center gap-2 text-white px-3 py-1.5 rounded-lg text-sm font-semibold shadow-lg self-end transition-all duration-200"
            onmouseover="this.style.backgroundColor='#334155'" onmouseout="this.style.backgroundColor='#1e293b'">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            Tutup
        </button>
        <img id="zoomed-image" src="" alt="Zoomed Media" class="max-h-[85vh] max-w-[90vw] object-contain rounded-xl transform scale-95 opacity-0 transition-all duration-300 shadow-2xl">
    </div>
</div>

<script>
    const questions = @json($questions);
    const savedAnswers = @json($savedAnswers ?? []);
    let currentIndex = 0;
    let remainingSeconds = Math.floor({{ $remainingSeconds }});
    const sessionToken = "{{ csrf_token() }}";
    
    // Track flagged and answered
    const flaggedQuestions = new Set();
    const answeredQuestions = new Set();
    
    // Initialize answered
    Object.keys(savedAnswers).forEach(qId => answeredQuestions.add(parseInt(qId)));

    function startTimer() {
        const timerDisplay = document.getElementById('timer-display');
        const interval = setInterval(() => {
            if (remainingSeconds <= 0) {
                clearInterval(interval);
                timerDisplay.innerText = "00:00";
                alert('Waktu Anda telah habis! Sistem akan mengirim jawaban secara otomatis.');
                submitQuiz();
                return;
            }
            remainingSeconds--;
            const m = Math.floor(remainingSeconds / 60).toString().padStart(2, '0');
            const s = Math.floor(remainingSeconds % 60).toString().padStart(2, '0');
            timerDisplay.innerText = `${m}:${s}`;
        }, 1000);
    }
    
    function updateProgress() {
        const text = document.getElementById('progress-text');
        const bar = document.getElementById('progress-bar-fill');
        text.innerText = `Soal ${currentIndex + 1} dari ${questions.length}`;
        const pct = ((currentIndex + 1) / questions.length) * 100;
        bar.style.width = `${pct}%`;
    }

    function updateSidebarStats() {
        document.getElementById('count-terjawab').innerText = answeredQuestions.size;
        document.getElementById('count-belum').innerText = questions.length - answeredQuestions.size;
        document.getElementById('count-ditandai').innerText = flaggedQuestions.size;
    }

    function updateNavGridStyling() {
        questions.forEach((q, idx) => {
            const btn = document.getElementById(`nav-btn-${q.id}`);
            if (!btn) return;
            
            // Base reset
            btn.className = "aspect-square rounded border text-sm font-semibold flex items-center justify-center transition-all cursor-pointer";
            
            if (idx === currentIndex) {
                btn.classList.add('bg-[#0F2C5C]', 'border-[#0F2C5C]', 'text-white');
            } else if (answeredQuestions.has(q.id)) {
                btn.classList.add('bg-emerald-500', 'border-emerald-500', 'text-white', 'hover:bg-emerald-600');
            } else {
                btn.classList.add('bg-white', 'border-slate-200', 'text-slate-500', 'hover:bg-slate-100', 'hover:border-slate-300');
            }

            // Flag style overlay — full amber background
            if (flaggedQuestions.has(q.id)) {
                if (idx !== currentIndex) {
                    btn.classList.remove(
                        'bg-white', 'bg-emerald-500', 'hover:bg-emerald-600',
                        'border-slate-200', 'border-emerald-500',
                        'text-slate-500', 'text-white',
                        'hover:bg-slate-100', 'hover:border-slate-300'
                    );
                    btn.classList.add('bg-amber-400', 'border-amber-400', 'text-white', 'hover:bg-amber-500');
                }
            }
        });
    }
    
    function goToQuestion(index) {
        if (index < 0 || index >= questions.length) return;
        
        document.getElementById(`question-card-${currentIndex}`).classList.remove('flex');
        document.getElementById(`question-card-${currentIndex}`).classList.add('hidden');
        
        currentIndex = index;
        
        document.getElementById(`question-card-${currentIndex}`).classList.remove('hidden');
        document.getElementById(`question-card-${currentIndex}`).classList.add('flex');
        
        document.getElementById('prev-btn').disabled = currentIndex === 0;
        document.getElementById('next-btn').innerText = currentIndex === questions.length - 1 ? 'Submit' : 'Next >';
        
        // Update flag button state
        const qId = questions[currentIndex].id;
        const flagBtn = document.getElementById('flag-btn');
        if (flaggedQuestions.has(qId)) {
            flagBtn.classList.add('bg-amber-50', 'text-amber-600', 'border-amber-300');
            flagBtn.classList.remove('text-slate-500', 'border-slate-200');
        } else {
            flagBtn.classList.remove('bg-amber-50', 'text-amber-600', 'border-amber-300');
            flagBtn.classList.add('text-slate-500', 'border-slate-200');
        }

        updateProgress();
        updateNavGridStyling();
        
        // Close sidebar on mobile/desktop when selecting
        if(window.innerWidth < 1024) {
            closeNavSidebar();
        }
    }
    
    function prevQuestion() { goToQuestion(currentIndex - 1); }
    function nextQuestion() {
        if (currentIndex === questions.length - 1) confirmSubmit();
        else goToQuestion(currentIndex + 1);
    }

    function toggleFlag() {
        const qId = questions[currentIndex].id;
        if (flaggedQuestions.has(qId)) flaggedQuestions.delete(qId);
        else flaggedQuestions.add(qId);
        
        goToQuestion(currentIndex); // refresh state
        updateSidebarStats();
    }
    
    function selectAnswer(questionId, optionId, letter) {
        const questionObj = questions.find(q => q.id === questionId);
        if (!questionObj) return;

        // Visual update
        questionObj.answer_options.forEach(opt => {
            const card = document.getElementById(`option-card-${opt.id}`);
            const badge = document.getElementById(`option-badge-${opt.id}`);
            
            if (opt.id === optionId) {
                card.className = "option-card relative p-4 rounded-xl border-2 transition-all duration-200 flex flex-col items-center justify-center text-center min-h-[80px] cursor-pointer border-[#0F2C5C] bg-[#0F2C5C] text-white shadow-md";
                badge.className = "w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm mb-2 transition-colors bg-amber-400 text-[#0F2C5C]";
            } else {
                card.className = "option-card relative p-4 rounded-xl border-2 transition-all duration-200 flex flex-col items-center justify-center text-center min-h-[80px] cursor-pointer border-slate-100 bg-white hover:border-[#0F2C5C] text-slate-700";
                badge.className = "w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm mb-2 transition-colors bg-slate-100 text-slate-400";
            }
        });

        answeredQuestions.add(questionId);
        updateSidebarStats();
        updateNavGridStyling();

        // AJAX
        fetch("{{ route('student.assessment.save-answer') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': sessionToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ question_id: questionId, answer_option_id: optionId })
        }).then(async (res) => {
            if (res.ok) return;
            const data = await res.json().catch(() => ({}));
            alert(data.message || 'Jawaban gagal disimpan.');
            if (data.redirect) window.location.href = data.redirect;
        }).catch(() => {
            alert('Gagal menyimpan. Periksa koneksi internet Anda.');
        });
    }

    function confirmSubmit() {
        const modal = document.getElementById('confirm-modal');
        const box = document.getElementById('confirm-modal-box');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            box.classList.remove('scale-95', 'opacity-0');
        }, 10);
    }

    function closeConfirmModal() {
        const modal = document.getElementById('confirm-modal');
        const box = document.getElementById('confirm-modal-box');
        box.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { modal.classList.add('hidden'); }, 300);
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

    function openNavSidebar() {
        const sidebar = document.getElementById('nav-sidebar');
        const overlay = document.getElementById('nav-sidebar-overlay');
        overlay.classList.remove('hidden');
        setTimeout(() => overlay.classList.remove('opacity-0'), 10);
        sidebar.classList.remove('translate-x-full');
    }

    function closeNavSidebar() {
        const sidebar = document.getElementById('nav-sidebar');
        const overlay = document.getElementById('nav-sidebar-overlay');
        sidebar.classList.add('translate-x-full');
        overlay.classList.add('opacity-0');
        setTimeout(() => overlay.classList.add('hidden'), 300);
    }

    function openImageZoomModal(imgSrc) {
        const modal = document.getElementById('image-zoom-modal');
        const img = document.getElementById('zoomed-image');
        img.src = imgSrc;
        modal.classList.remove('hidden');
        setTimeout(() => {
            img.classList.remove('scale-95', 'opacity-0');
        }, 10);
    }

    function closeImageZoomModal() {
        const modal = document.getElementById('image-zoom-modal');
        const img = document.getElementById('zoomed-image');
        img.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    document.addEventListener('DOMContentLoaded', () => {
        startTimer();
        goToQuestion(0);
        updateSidebarStats();
    });
</script>
@endsection
