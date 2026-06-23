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

        $recentStudents = User::where('role', 'student')
            ->with(['schoolRecord'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $leadsCount = User::where('role', 'student')
            ->where('is_followed_up', false)
            ->count();

        return view('admin.dashboard', compact('studentCount', 'assessmentCompleted', 'recentStudents', 'leadsCount'));
    }
}
