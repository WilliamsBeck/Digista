<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $assessment = \App\Models\Assessment::where('is_active', true)->first();

        $session = null;
        $attemptsUsed = 0;
        $attemptsLeft = 0;
        $maxAttempts  = 0;
        if ($assessment) {
            $session = \App\Models\StudentSession::where('assessment_id', $assessment->id)
                ->where('user_id', $user->id)
                ->latest()
                ->first();

            $attemptsUsed = \App\Http\Controllers\Student\StudentAssessmentController::attemptsUsed($assessment->id, $user->id);
            $maxAttempts  = \App\Http\Controllers\Student\StudentAssessmentController::effectiveMaxAttempts($assessment, $user);
            $attemptsLeft = max(0, $maxAttempts - $attemptsUsed);
        }

        // Jika belum ada sesi atau sesi belum selesai, tampilkan halaman landing dashboard
        if (!$session || !in_array($session->status, ['submitted', 'expired'])) {
            return view('student.dashboard', compact('assessment', 'session', 'attemptsUsed', 'attemptsLeft', 'maxAttempts'));
        }

        // Sudah selesai — ambil rekomendasi (hanya SI & TI)
        $recommendations = \App\Models\SessionRecommendation::with('studyProgram')
            ->where('session_id', $session->id)
            ->whereHas('studyProgram', fn($q) => $q->whereIn('code', ['SI', 'TI']))
            ->orderBy('rank')
            ->get();

        return view('student.result', compact('assessment', 'session', 'recommendations', 'user', 'attemptsUsed', 'attemptsLeft'));
    }

    public function downloadCertificate()
    {
        $user = auth()->user();
        $assessment = \App\Models\Assessment::where('is_active', true)->first();

        if (!$assessment) {
            return redirect()->route('student.dashboard')->with('error', 'Asesmen belum tersedia.');
        }

        $session = \App\Models\StudentSession::where('assessment_id', $assessment->id)
            ->where('user_id', $user->id)
            ->whereIn('status', ['submitted', 'expired'])
            ->latest()
            ->first();

        if (!$session) {
            return redirect()->route('student.dashboard')->with('error', 'Tidak ada hasil tes yang bisa diunduh.');
        }

        $recommendations = \App\Models\SessionRecommendation::with('studyProgram')
            ->where('session_id', $session->id)
            ->whereHas('studyProgram', fn($q) => $q->whereIn('code', ['SI', 'TI']))
            ->orderBy('rank')
            ->get();

        $pdf = Pdf::loadView('student.certificate', compact('session', 'recommendations', 'user'))
            ->setPaper([0, 0, 595.28, 421.89], 'landscape'); // A4 landscape

        $filename = 'Digista-Sertifikat-' . str_replace(' ', '-', $user->name) . '-' . date('dmY') . '.pdf';
        return $pdf->download($filename);
    }
}
