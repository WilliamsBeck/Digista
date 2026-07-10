<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assestment;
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
    // 1. Mulai Asesmen Baru atau Lanjutkan Asesmen Aktif
    public function start()
    {
        $user = auth()->user();
        $assestment = Assestment::first();

        if (!$assestment) {
            return redirect()->route('student.dashboard')->with('error', 'Tidak ada asesmen aktif saat ini.');
        }

        // Cari sesi yang sudah ada
        $session = StudentSession::where('assestment_id', $assestment->id)
            ->where('user_id', $user->id)
            ->first();

        // Jika status sesi sudah submitted/expired dan user menekan "Mulai Tes Baru", hapus sesi lama untuk mulai dari awal
        if ($session && in_array($session->status, ['submitted', 'expired'])) {
            $session->delete();
            $session = null;
        }

        if (!$session) {
            // Buat sesi pengerjaan baru
            $session = StudentSession::create([
                'assestment_id' => $assestment->id,
                'user_id' => $user->id,
                'status' => 'in_progress',
                'started_at' => Carbon::now(),
            ]);
        } else {
            // Pastikan status in_progress jika load ulang (pending)
            if ($session->status === 'pending') {
                $session->update([
                    'status' => 'in_progress',
                    'started_at' => Carbon::now(),
                ]);
            }
        }

        return redirect()->route('student.assessment.quiz');
    }

    // 2. Halaman Lembar Ujian (Quiz Page)
    public function quiz()
    {
        $user = auth()->user();
        $assestment = Assestment::first();

        if (!$assestment) {
            return redirect()->route('student.dashboard')->with('error', 'Tidak ada asesmen aktif.');
        }

        $session = StudentSession::where('assestment_id', $assestment->id)
            ->where('user_id', $user->id)
            ->first();

        if (!$session || !in_array($session->status, ['in_progress', 'pending'])) {
            return redirect()->route('student.dashboard');
        }

        // Hitung sisa waktu dalam detik
        $durationSeconds = $assestment->duration_minutes * 60;
        $elapsedSeconds = Carbon::now()->diffInSeconds($session->started_at);
        $remainingSeconds = max(0, $durationSeconds - $elapsedSeconds);

        if ($remainingSeconds <= 0) {
            return $this->autoSubmit($session);
        }

        // Ambil semua soal beserta pilihan jawaban
        $questions = Question::where('assestment_id', $assestment->id)
            ->where('is_active', true)
            ->with(['answerOptions' => function ($query) {
                $query->orderBy('option_label');
            }])
            ->orderBy('order_number')
            ->get();

        // Ambil jawaban yang sudah disimpan oleh siswa
        $savedAnswers = StudentAnswer::where('session_id', $session->id)
            ->pluck('answer_option_id', 'question_id')
            ->toArray();

        return view('student.assessment.quiz', compact('assestment', 'session', 'questions', 'savedAnswers', 'remainingSeconds'));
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
            ->first();

        if (!$session) {
            return response()->json(['message' => 'Sesi ujian tidak aktif.'], 403);
        }

        $option = AnswerOption::findOrFail($request->answer_option_id);

        // Pastikan pilihan jawaban cocok dengan soal
        if ($option->question_id != $request->question_id) {
            return response()->json(['message' => 'Pilihan jawaban tidak valid untuk soal ini.'], 400);
        }

        $validQuestion = \App\Models\Question::where('id', $request->question_id)
            ->where('assestment_id', $session->assestment_id)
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
            ->first();

        if (!$session) {
            return redirect()->route('student.dashboard');
        }

        return $this->processSubmission($session, 'submitted');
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

            $questions = Question::where('assestment_id', $session->assestment_id)
                ->where('is_active', true)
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

            // Urutkan berdasarkan final_score descending
            usort($recommendations, function ($a, $b) {
                return $b['final_score'] <=> $a['final_score'];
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

            // Sesi: simpan final_score = final_score program studi peringkat 1 (paling cocok)
            $topFinal = $recommendations[0]['final_score'] ?? 0.0;
            $topInterest = $recommendations[0]['interest_score'] ?? null;

            // Update sesi pengerjaan
            $session->update([
                'status'         => $status,
                'submitted_at'   => Carbon::now(),
                'score_ld'       => $scores['LD'],
                'score_lk'       => $scores['LK'],
                'score_ct'       => $scores['CT'],
                'score_dps'      => $scores['DPS'],
                'interest_score' => $topInterest,
                'final_score'    => $topFinal,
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
