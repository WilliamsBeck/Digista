<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Assestment;
use App\Models\Competency;
use App\Models\StudyProgram;
use App\Models\ProgramWeight;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User
        User::updateOrCreate(
            ['email' => 'admin@dsap.test'],
            [
                'name' => 'Administrator DSAP',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        // 2. Default Assestment (sesi assestment cukup 1 total saja)
        $assestment = Assestment::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'Asesmen Kompetensi Digital DSAP',
                'duration_minutes' => 60,
                'is_active' => true,
            ]
        );

        // 3. Competencies
        $ld = Competency::updateOrCreate(['code' => 'LD'], ['name' => 'Literasi Digital']);
        $lk = Competency::updateOrCreate(['code' => 'LK'], ['name' => 'Logika & Kognitif']);
        $ct = Competency::updateOrCreate(['code' => 'CT'], ['name' => 'Computational Thinking']);
        $dps = Competency::updateOrCreate(['code' => 'DPS'], ['name' => 'Design & Problem Solving']);

        // 4. Study Programs
        $si = StudyProgram::updateOrCreate(['code' => 'SI'], ['name' => 'Sistem Informasi', 'description' => 'Fokus pada analisis kebutuhan bisnis dan perancangan sistem informasi.', 'is_active' => true, 'sort_order' => 1]);
        $ti = StudyProgram::updateOrCreate(['code' => 'TI'], ['name' => 'Teknik Informatika', 'description' => 'Fokus pada pemrograman, rekayasa perangkat lunak, dan jaringan komputer.', 'is_active' => true, 'sort_order' => 2]);
        $bd = StudyProgram::updateOrCreate(['code' => 'BD'], ['name' => 'Bisnis Digital', 'description' => 'Fokus pada pemasaran digital, e-commerce, dan analisis bisnis.', 'is_active' => true, 'sort_order' => 3]);
        $rpl = StudyProgram::updateOrCreate(['code' => 'RPL'], ['name' => 'Rekayasa Perangkat Lunak', 'description' => 'Fokus pada pengembangan aplikasi web, mobile, dan desktop.', 'is_active' => true, 'sort_order' => 4]);

        // 5. Program Weights (Total weight per study program = 1.0)
        $weights = [
            'SI' => ['LD' => 0.35, 'LK' => 0.20, 'CT' => 0.20, 'DPS' => 0.25],
            'TI' => ['LD' => 0.20, 'LK' => 0.25, 'CT' => 0.35, 'DPS' => 0.20],
            'BD' => ['LD' => 0.40, 'LK' => 0.20, 'CT' => 0.15, 'DPS' => 0.25],
            'RPL' => ['LD' => 0.20, 'LK' => 0.20, 'CT' => 0.40, 'DPS' => 0.20],
        ];

        $programs = ['SI' => $si, 'TI' => $ti, 'BD' => $bd, 'RPL' => $rpl];
        $competenciesMap = ['LD' => $ld, 'LK' => $lk, 'CT' => $ct, 'DPS' => $dps];

        foreach ($weights as $pCode => $compWeights) {
            $program = $programs[$pCode];
            foreach ($compWeights as $cCode => $wVal) {
                $comp = $competenciesMap[$cCode];
                ProgramWeight::updateOrCreate(
                    [
                        'study_program_id' => $program->id,
                        'competency_id' => $comp->id,
                    ],
                    [
                        'weight' => $wVal,
                    ]
                );
            }
        }
    }
}
