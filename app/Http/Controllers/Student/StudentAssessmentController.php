<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Question;
use App\Models\AnswerOption;
use App\Models\StudentSession;
use App\Models\StudentAnswer;
use App\Models\SessionRecommendation;
use App\Models\StudyProgram;
use App\Models\Competency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StudentAssessmentController extends Controller
{
    // Asesmen yang sedang dibuka untuk siswa
    private function activeAssessment(): ?Assessment
    {
        return Assessment::where('is_active', true)->first();
    }

    // Sesi yang sedang berjalan milik siswa (riwayat sesi lama tidak disentuh)
    private function runningSession(int $assessmentId, int $userId): ?StudentSession
    {
        return StudentSession::where('assessment_id', $assessmentId)
            ->where('user_id', $userId)
            ->whereIn('status', ['in_progress', 'pending'])
            ->latest('id')
            ->first();
    }

    // Deadline dicek server-side di setiap aksi, bukan hanya saat halaman quiz dibuka
    private function sessionExpired(StudentSession $session): bool
    {
        if (!$session->started_at) return false;
        $duration = ($session->assessment->duration_minutes ?? 0) * 60;
        return $session->started_at->diffInSeconds(Carbon::now()) > $duration;
    }

    // Jumlah percobaan yang sudah terpakai (sesi yang selesai/kadaluarsa)
    public static function attemptsUsed(int $assessmentId, int $userId): int
    {
        return StudentSession::where('assessment_id', $assessmentId)
            ->where('user_id', $userId)
            ->whereIn('status', ['submitted', 'expired'])
            ->count();
    }

    // Batas efektif = batas global + bonus sekolah yang sedang berlaku (kadaluarsa otomatis 0)
    public static function effectiveMaxAttempts(Assessment $assessment, $user): int
    {
        return $assessment->max_attempts + ($user->schoolRecord?->activeExtraAttempts() ?? 0);
    }

    // 1. Mulai Asesmen Baru atau Lanjutkan Asesmen Aktif
    public function start()
    {
        $user = auth()->user();
        $assessment = $this->activeAssessment();

        if (!$assessment) {
            return redirect()->route('student.dashboard')->with('error', 'Tidak ada asesmen aktif saat ini.');
        }

        // Transaksi + lock mencegah double-click membuat dua sesi paralel.
        // Sesi lama yang sudah submitted/expired TIDAK dihapus — riwayat hasil tetap tersimpan.
        $quotaExceeded = false;
        $maxAttempts = self::effectiveMaxAttempts($assessment, $user);

        DB::transaction(function () use ($assessment, $user, $maxAttempts, &$quotaExceeded) {
            $session = StudentSession::where('assessment_id', $assessment->id)
                ->where('user_id', $user->id)
                ->whereIn('status', ['in_progress', 'pending'])
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$session) {
                // Batas percobaan: global (master setting) + bonus sekolah
                if (self::attemptsUsed($assessment->id, $user->id) >= $maxAttempts) {
                    $quotaExceeded = true;
                    return;
                }

                StudentSession::create([
                    'assessment_id' => $assessment->id,
                    'user_id' => $user->id,
                    'status' => 'in_progress',
                    'started_at' => Carbon::now(),
                ]);
            } elseif ($session->status === 'pending') {
                $session->update([
                    'status' => 'in_progress',
                    'started_at' => Carbon::now(),
                ]);
            }
        });

        if ($quotaExceeded) {
            return redirect()->route('student.dashboard')
                ->with('error', "Batas percobaan tes ({$maxAttempts}x) sudah tercapai. Hubungi panitia jika kamu merasa perlu mengulang.");
        }

        return redirect()->route('student.assessment.quiz');
    }

    // 2. Halaman Lembar Ujian (Quiz Page)
    public function quiz()
    {
        $user = auth()->user();
        $assessment = $this->activeAssessment();

        if (!$assessment) {
            return redirect()->route('student.dashboard')->with('error', 'Tidak ada asesmen aktif.');
        }

        $session = $this->runningSession($assessment->id, $user->id);

        if (!$session) {
            return redirect()->route('student.dashboard');
        }

        // Hitung sisa waktu dalam detik
        $durationSeconds = $assessment->duration_minutes * 60;
        // Carbon 3: diff bertanda — arah harus started_at → now agar elapsed positif
        $elapsedSeconds = $session->started_at->diffInSeconds(Carbon::now());
        $remainingSeconds = max(0, $durationSeconds - $elapsedSeconds);

        if ($remainingSeconds <= 0) {
            return $this->autoSubmit($session);
        }

        // Ambil semua soal beserta pilihan jawaban.
        // Soal dengan <2 pilihan tidak layak diujikan — dikecualikan agar konsisten dengan penilaian.
        $questions = Question::where('assessment_id', $assessment->id)
            ->where('is_active', true)
            ->has('answerOptions', '>=', 2)
            ->with(['answerOptions' => function ($query) {
                $query->orderBy('option_label');
            }])
            ->orderBy('order_number')
            ->get();

        // Ambil jawaban yang sudah disimpan oleh siswa
        $savedAnswers = StudentAnswer::where('session_id', $session->id)
            ->pluck('answer_option_id', 'question_id')
            ->toArray();

        return view('student.assessment.quiz', compact('assessment', 'session', 'questions', 'savedAnswers', 'remainingSeconds'));
    }

    // 3. Simpan Jawaban via AJAX (Auto-save)
    public function saveAnswer(Request $request)
    {
        $request->validate([
            'question_id' => 'required|integer|exists:questions,id',
            'answer_option_id' => 'required|integer|exists:answer_options,id',
        ]);

        $user = auth()->user();
        $session = StudentSession::where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->latest('id')
            ->first();

        if (!$session) {
            return response()->json(['message' => 'Sesi ujian tidak aktif.'], 403);
        }

        // Waktu habis → tutup sesi, tolak jawaban baru
        if ($this->sessionExpired($session)) {
            $this->processSubmission($session, 'expired');
            return response()->json(['message' => 'Waktu ujian telah habis.', 'redirect' => route('student.dashboard')], 403);
        }

        $option = AnswerOption::findOrFail($request->answer_option_id);

        // Pastikan pilihan jawaban cocok dengan soal
        if ($option->question_id != $request->question_id) {
            return response()->json(['message' => 'Pilihan jawaban tidak valid untuk soal ini.'], 400);
        }

        $validQuestion = \App\Models\Question::where('id', $request->question_id)
            ->where('assessment_id', $session->assessment_id)
            ->exists();

        if (!$validQuestion) {
            return response()->json(['message' => 'Soal tidak valid untuk sesi ujian ini.'], 403);
        }

        // Simpan atau update jawaban siswa (Snapshot data kompetensi dan bobot di tabel pivot)
        $studentAnswer = StudentAnswer::updateOrCreate(
            [
                'session_id' => $session->id,
                'question_id' => $request->question_id,
            ],
            [
                'answer_option_id' => $option->id,
                'answered_at' => Carbon::now(),
            ]
        );

        // Sync competencies snapshot
        $syncData = [];
        foreach ($option->competencies as $comp) {
            $syncData[$comp->id] = ['weight_snapshot' => $comp->pivot->weight];
        }
        $studentAnswer->competenciesSnapshot()->sync($syncData);

        return response()->json(['status' => 'success', 'message' => 'Jawaban berhasil disimpan.']);
    }

    // 4. Submit Ujian & Hitung Rekomendasi Jurusan
    public function submit(Request $request)
    {
        $user = auth()->user();
        $session = StudentSession::where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->latest('id')
            ->first();

        if (!$session) {
            return redirect()->route('student.dashboard');
        }

        // Submit setelah deadline dicatat sebagai expired (jawaban tetap dinilai)
        return $this->processSubmission($session, $this->sessionExpired($session) ? 'expired' : 'submitted');
    }

    // Helper untuk auto-submit jika waktu habis
    private function autoSubmit(StudentSession $session)
    {
        return $this->processSubmission($session, 'expired');
    }

    /**
     * Hitung interest_score per program studi (0-100).
     *
     * Aturan:
     *   - user.interest = kode program ('SI', 'TI', dst) → cocok → 100
     *   - user.interest = 'unsure' atau null → netral → 50 (tidak menguntungkan/merugikan program manapun)
     *   - selain itu → 0
     */
    private function interestScoreFor(?string $userInterest, string $programCode): float
    {
        if (!$userInterest || $userInterest === 'unsure') return 50.0;
        return strcasecmp($userInterest, $programCode) === 0 ? 100.0 : 0.0;
    }

    // Helper untuk memproses hasil submit dan menghitung rekomendasi
    private function processSubmission(StudentSession $session, $status)
    {
        DB::beginTransaction();
        try {
            $user = $session->user ?? auth()->user();
            $userInterest = $user->interest ?? null;

            // Filter sama dengan halaman quiz: soal <2 pilihan tidak ikut dinilai
            $questions = Question::where('assessment_id', $session->assessment_id)
                ->where('is_active', true)
                ->has('answerOptions', '>=', 2)
                ->with('answerOptions.competencies')
                ->get();

            $competencyCodes = ['LD', 'LK', 'CT', 'DPS'];
            $maxWeights = ['LD' => 0.0, 'LK' => 0.0, 'CT' => 0.0, 'DPS' => 0.0];

            // 1. Hitung total bobot maksimum yang bisa didapatkan untuk masing-masing kompetensi
            foreach ($questions as $q) {
                $qMax = ['LD' => 0.0, 'LK' => 0.0, 'CT' => 0.0, 'DPS' => 0.0];
                foreach ($q->answerOptions as $opt) {
                    foreach ($opt->competencies as $comp) {
                        if (in_array($comp->code, $competencyCodes)) {
                            if ($comp->pivot->weight > $qMax[$comp->code]) {
                                $qMax[$comp->code] = (float) $comp->pivot->weight;
                            }
                        }
                    }
                }
                foreach ($competencyCodes as $code) {
                    $maxWeights[$code] += $qMax[$code];
                }
            }

            // 2. Hitung total bobot yang dicapai oleh siswa
            $answers = StudentAnswer::where('session_id', $session->id)->with('competenciesSnapshot')->get();
            $studentWeights = ['LD' => 0.0, 'LK' => 0.0, 'CT' => 0.0, 'DPS' => 0.0];

            foreach ($answers as $ans) {
                foreach ($ans->competenciesSnapshot as $comp) {
                    if (in_array($comp->code, $competencyCodes)) {
                        $studentWeights[$comp->code] += (float) $comp->pivot->weight_snapshot;
                    }
                }
            }

            // 3. Normalisasi skor kompetensi (0 - 100)
            $scores = [];
            foreach ($competencyCodes as $code) {
                $maxW = $maxWeights[$code];
                $studentW = $studentWeights[$code];
                $scores[$code] = $maxW > 0 ? round(($studentW / $maxW) * 100, 2) : 0.00;
            }

            // 4. Hitung Rekomendasi Program Studi
            $studyPrograms = StudyProgram::where('is_active', true)
                ->with('programWeights.competency')
                ->get();

            $recommendations = [];
            foreach ($studyPrograms as $prog) {
                $compScore = 0.0;
                foreach ($prog->programWeights as $pw) {
                    $code = $pw->competency->code;
                    if (isset($scores[$code])) {
                        $compScore += $scores[$code] * (float) $pw->weight;
                    }
                }

                // Interest score per program (0/50/100 berdasar pilihan siswa saat register)
                $progInterest = $this->interestScoreFor($userInterest, $prog->code);

                // Final = Competency × 0.70 + Interest × 0.30
                $finalScore = ($compScore * 0.70) + ($progInterest * 0.30);

                // Label klasifikasi kesesuaian
                if ($finalScore >= 85) {
                    $label = 'sangat_direkomendasikan';
                } elseif ($finalScore >= 70) {
                    $label = 'direkomendasikan';
                } elseif ($finalScore >= 55) {
                    $label = 'cukup_sesuai';
                } else {
                    $label = 'perlu_eksplorasi';
                }

                $recommendations[] = [
                    'study_program_id' => $prog->id,
                    'competency_score' => round($compScore, 2),
                    'interest_score'   => round($progInterest, 2),
                    'final_score'      => round($finalScore, 2),
                    'label'            => $label,
                ];
            }

            // Urutkan final_score desc; seri dipecah dengan competency_score agar rank deterministik
            usort($recommendations, function ($a, $b) {
                return [$b['final_score'], $b['competency_score']] <=> [$a['final_score'], $a['competency_score']];
            });

            // Hapus rekomendasi lama jika ada (untuk keamanan re-run)
            SessionRecommendation::where('session_id', $session->id)->delete();

            // Simpan rekomendasi baru dengan rank
            foreach ($recommendations as $index => $rec) {
                SessionRecommendation::create([
                    'session_id' => $session->id,
                    'study_program_id' => $rec['study_program_id'],
                    'competency_score' => $rec['competency_score'],
                    'interest_score' => $rec['interest_score'],
                    'final_score' => $rec['final_score'],
                    'rank' => $index + 1,
                    'label' => $rec['label'],
                ]);
            }

            // Sesi: final_score = skor program peringkat 1.
            // interest_score sesi dibiarkan null — kolom itu untuk kuesioner minat personal
            // (belum ada); interest per program tersimpan di session_recommendations.
            $topFinal = $recommendations[0]['final_score'] ?? 0.0;

            $session->update([
                'status'       => $status,
                'submitted_at' => Carbon::now(),
                'score_ld'     => $scores['LD'],
                'score_lk'     => $scores['LK'],
                'score_ct'     => $scores['CT'],
                'score_dps'    => $scores['DPS'],
                'final_score'  => $topFinal,
            ]);

            DB::commit();

            if (request()->wantsJson()) {
                return response()->json(['status' => 'success', 'redirect' => route('student.dashboard')]);
            }
            return redirect()->route('student.dashboard')->with('status', 'Asesmen berhasil diselesaikan!');

        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Student Assessment Submit Error: ' . $e->getMessage(), ['user_id' => auth()->id() ?? 'unknown']);
            if (request()->wantsJson()) {
                return response()->json(['message' => 'Terjadi kesalahan sistem saat memproses hasil tes. Silakan hubungi admin.'], 500);
            }
            return redirect()->route('student.dashboard')->with('error', 'Gagal memproses hasil tes karena kesalahan sistem.');
        }
    }
}
