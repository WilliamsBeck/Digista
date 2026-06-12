<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $assestment = \App\Models\Assestment::first();

        // Check if there is a session for this user and assessment
        $session = null;
        if ($assestment) {
            $session = \App\Models\StudentSession::where('assestment_id', $assestment->id)
                ->where('user_id', $user->id)
                ->first();
        }

        // If submitted, get recommendations
        $recommendations = [];
        if ($session && in_array($session->status, ['submitted', 'expired'])) {
            $recommendations = \App\Models\SessionRecommendation::with('studyProgram')
                ->where('session_id', $session->id)
                ->orderBy('rank')
                ->get();
        }

        return view('student.dashboard', compact('assestment', 'session', 'recommendations'));
    }
}
