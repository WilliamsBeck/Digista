<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use Illuminate\Http\Request;

/**
 * Pengaturan master asesmen — berlaku global untuk semua siswa.
 * Termasuk batas percobaan (max_attempts) yang bisa dinaikkan admin
 * saat ada kunjungan sekolah / siswa perlu mengulang tes.
 */
class AssessmentSettingController extends Controller
{
    public function edit()
    {
        $assessment = Assessment::firstOrCreate(
            ['id' => 1],
            ['title' => 'Asesmen Kompetensi Digital Digista', 'duration_minutes' => 60, 'is_active' => true]
        );

        return view('admin.settings.assessment', compact('assessment'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:480'],
            'max_attempts'     => ['required', 'integer', 'min:1', 'max:100'],
            'is_active'        => ['nullable', 'boolean'],
        ], [
            'max_attempts.min' => 'Batas percobaan minimal 1 kali.',
            'duration_minutes.min' => 'Durasi minimal 5 menit.',
        ]);

        $assessment = Assessment::firstOrCreate(
            ['id' => 1],
            ['title' => 'Asesmen Kompetensi Digital Digista', 'duration_minutes' => 60, 'is_active' => true]
        );

        $assessment->update([
            'title'            => $data['title'],
            'duration_minutes' => $data['duration_minutes'],
            'max_attempts'     => $data['max_attempts'],
            'is_active'        => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.settings.assessment')
            ->with('success', "Pengaturan tersimpan. Batas percobaan sekarang {$data['max_attempts']}x — berlaku untuk semua siswa.");
    }
}
