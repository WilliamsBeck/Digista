<?php

use App\Http\Controllers\Admin\AnswerOptionController;
use App\Http\Controllers\Admin\CompetencyController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DistrictController;
use App\Http\Controllers\Admin\ProvinceController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\RegencyController;
use App\Http\Controllers\Admin\RegionController;
use App\Http\Controllers\Admin\SchoolController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SchoolSearchController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\StudentAssessmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', fn() => view('tentang-kami'))->name('tentang-kami');
Route::get('/kebijakan-privasi', fn() => view('kebijakan-privasi'))->name('kebijakan-privasi');

// Bantuan & Kontak — arahkan ke WhatsApp admisi
// Ganti nomor di bawah dengan nomor WhatsApp admisi yang sebenarnya
Route::get('/bantuan', function () {
    $nomorWA  = config('app.admisi_whatsapp', '6281234567890'); // ← ganti di sini atau di .env
    $pesan    = urlencode('Halo, saya ingin bertanya mengenai Funssessment UTP.');
    return redirect("https://wa.me/{$nomorWA}?text={$pesan}");
})->name('bantuan');

Route::get('/kontak', function () {
    $nomorWA  = config('app.admisi_whatsapp', '6281234567890'); // ← ganti di sini atau di .env
    $pesan    = urlencode('Halo, saya ingin menghubungi tim UTP UKRIDA.');
    return redirect("https://wa.me/{$nomorWA}?text={$pesan}");
})->name('kontak');

Route::get('/api/schools/search', SchoolSearchController::class)
    ->middleware('throttle:20,1,schools_search')
    ->name('api.schools.search');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1,login');

    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:5,5,register');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // ── Wilayah, Sekolah & Siswa ──────────────────────────────────────────
        Route::get('/students', [\App\Http\Controllers\Admin\StudentController::class, 'index'])->name('students.index');
        Route::patch('/students/{student}/toggle-follow-up', [\App\Http\Controllers\Admin\StudentController::class, 'toggleFollowUp'])->name('students.toggle-follow-up');

        Route::get('/schools/template', [SchoolController::class, 'template'])->name('schools.template');
        Route::post('/schools/import', [SchoolController::class, 'import'])->name('schools.import');
        Route::patch('/schools/{school}/extra-attempts', [SchoolController::class, 'updateExtraAttempts'])->name('schools.extra-attempts');
        Route::patch('/schools/{school}/toggle-active', [SchoolController::class, 'toggleActive'])->name('schools.toggle-active');
        Route::post('/schools/{id}/restore', [SchoolController::class, 'restore'])->name('schools.restore');
        Route::delete('/schools/{id}/force-delete', [SchoolController::class, 'forceDelete'])->name('schools.force-delete');
        Route::resource('schools', SchoolController::class)->except(['show']);

        Route::get('/regions', [RegionController::class, 'index'])->name('regions.index');
        Route::post('/regions/import', [RegionController::class, 'import'])->name('regions.import');

        Route::resource('regions/provinces', ProvinceController::class)
            ->except(['create', 'show', 'edit'])
            ->names('regions.provinces')
            ->parameters(['provinces' => 'province']);
        Route::resource('regions/regencies', RegencyController::class)
            ->except(['create', 'show', 'edit'])
            ->names('regions.regencies')
            ->parameters(['regencies' => 'regency']);
        Route::resource('regions/districts', DistrictController::class)
            ->except(['create', 'show', 'edit'])
            ->names('regions.districts')
            ->parameters(['districts' => 'district']);

        Route::get('/api/regencies/{province}', [RegionController::class, 'regencies'])->name('api.regencies');
        Route::get('/api/districts/{regency}', [RegionController::class, 'districts'])->name('api.districts');

        // ── Bank Soal ─────────────────────────────────────────────────────────

        // Kompetensi (LD / LK / CT / DPS)
        Route::resource('competencies', CompetencyController::class);

        // Soal — tambahkan route reorder sebelum resource supaya tidak tertimpa {question}
        Route::get('questions/template', [QuestionController::class, 'template'])->name('questions.template');
        Route::post('questions/import', [QuestionController::class, 'import'])->name('questions.import');
        Route::post('assestments/{assestment}/questions/reorder', [QuestionController::class, 'reorder'])
            ->name('questions.reorder');
        Route::patch('questions/{question}/toggle-active', [QuestionController::class, 'toggleActive'])
            ->name('questions.toggle-active');
        Route::resource('questions', QuestionController::class);

        // Pilihan jawaban (nested, shallow): edit/update/destroy tidak butuh prefix questions/{question}
        Route::resource('questions.answer-options', AnswerOptionController::class)
            ->except(['index', 'show'])
            ->shallow();

        // ── Pengaturan Tes (master: durasi, batas percobaan, aktif/nonaktif) ──
        Route::get('/settings/assessment', [\App\Http\Controllers\Admin\AssessmentSettingController::class, 'edit'])->name('settings.assessment');
        Route::put('/settings/assessment', [\App\Http\Controllers\Admin\AssessmentSettingController::class, 'update'])->name('settings.assessment.update');
    });

    Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/assessment/certificate', [StudentDashboardController::class, 'downloadCertificate'])->name('assessment.certificate');
        
        // Asesmen Siswa
        Route::post('/assessment/start', [StudentAssessmentController::class, 'start'])->name('assessment.start');
        Route::get('/assessment/quiz', [StudentAssessmentController::class, 'quiz'])->name('assessment.quiz');
        Route::post('/assessment/save-answer', [StudentAssessmentController::class, 'saveAnswer'])
            ->middleware('throttle:180,1,save_answer')
            ->name('assessment.save-answer');
        Route::post('/assessment/submit', [StudentAssessmentController::class, 'submit'])
            ->middleware('throttle:5,5,submit')
            ->name('assessment.submit');
    });
});