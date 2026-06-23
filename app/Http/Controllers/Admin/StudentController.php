<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class StudentController extends Controller
{
    public function index()
    {
        $students = User::where('role', 'student')
            ->with(['schoolRecord', 'latestSession.topRecommendation.studyProgram'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.students.index', compact('students'));
    }

    public function toggleFollowUp(User $student)
    {
        // Pastikan hanya user student yang bisa di-toggle
        if ($student->role !== 'student') {
            return response()->json(['success' => false, 'message' => 'Invalid user role.'], 403);
        }

        $student->is_followed_up = !$student->is_followed_up;
        $student->save();

        return response()->json([
            'success' => true,
            'is_followed_up' => $student->is_followed_up,
            'message' => $student->is_followed_up ? 'Status diubah menjadi Sudah Follow Up' : 'Status diubah menjadi Belum Follow Up'
        ]);
    }
}
