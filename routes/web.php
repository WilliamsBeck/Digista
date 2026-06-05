<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DistrictController;
use App\Http\Controllers\Admin\ProvinceController;
use App\Http\Controllers\Admin\RegencyController;
use App\Http\Controllers\Admin\RegionController;
use App\Http\Controllers\Admin\SchoolController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SchoolSearchController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/api/schools/search', SchoolSearchController::class)->name('api.schools.search');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/schools/template', [SchoolController::class, 'template'])->name('schools.template');
        Route::post('/schools/import', [SchoolController::class, 'import'])->name('schools.import');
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
    });

    Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    });
});
