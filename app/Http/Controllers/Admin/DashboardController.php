<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $studentCount = User::where('role', 'student')->count();

        $assessmentCompleted = \App\Models\StudentSession::whereIn('status', ['submitted', 'expired'])->count();

        $schoolCount   = \App\Models\School::count();
        $questionCount = \App\Models\Question::where('is_active', true)->count();
        $activeNow     = \App\Models\StudentSession::where('status', 'in_progress')->count();

        $recentStudents = User::where('role', 'student')
            ->with(['schoolRecord'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $leadsCount = User::where('role', 'student')
            ->where('is_followed_up', false)
            ->count();

        // Data for Pie Chart (Recommendations)
        $recommendationStats = \App\Models\SessionRecommendation::where('rank', 1)
            ->join('study_programs', 'session_recommendations.study_program_id', '=', 'study_programs.id')
            ->selectRaw('study_programs.name as label, count(*) as total')
            ->groupBy('study_programs.id', 'study_programs.name')
            ->get();

        // Data for Line Chart (Daily Trend - last 14 days)
        $startDate = now()->subDays(13)->startOfDay();
        $dailyAssessments = \App\Models\StudentSession::whereIn('status', ['submitted', 'expired'])
            ->where('submitted_at', '>=', $startDate)
            ->selectRaw('DATE(submitted_at) as date, count(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $dailyTrend = collect();
        for ($i = 0; $i < 14; $i++) {
            $dateStr = now()->subDays(13 - $i)->format('Y-m-d');
            $dailyTrend->push([
                'label' => now()->subDays(13 - $i)->format('d M'),
                'total' => $dailyAssessments->has($dateStr) ? $dailyAssessments[$dateStr]->total : 0,
            ]);
        }

        // Data for Radar Chart (Average Scores)
        $avgScores = \App\Models\StudentSession::whereIn('status', ['submitted', 'expired'])
            ->selectRaw('AVG(score_ld) as avg_ld, AVG(score_lk) as avg_lk, AVG(score_ct) as avg_ct, AVG(score_dps) as avg_dps')
            ->first();

        $radarStats = [
            round((float) ($avgScores->avg_ld ?? 0), 2),
            round((float) ($avgScores->avg_lk ?? 0), 2),
            round((float) ($avgScores->avg_ct ?? 0), 2),
            round((float) ($avgScores->avg_dps ?? 0), 2),
        ];

        return view('admin.dashboard', compact(
            'studentCount',
            'assessmentCompleted',
            'schoolCount',
            'questionCount',
            'activeNow',
            'recentStudents',
            'leadsCount',
            'recommendationStats',
            'dailyTrend',
            'radarStats'
        ));
    }
}
