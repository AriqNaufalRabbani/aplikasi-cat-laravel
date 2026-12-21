<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Participant CAT Exam & Certificates
    Route::get('/exam/history', [ExamController::class, 'history'])->name('exam.history');
    Route::get('/exam/result/{attempt}', [ExamController::class, 'result'])->name('exam.result');
    Route::get('/exam/{module}', [ExamController::class, 'start'])->name('exam.start');
    Route::post('/exam/{attempt}/save', [ExamController::class, 'saveAnswer'])->name('exam.save');
    Route::post('/exam/{attempt}/submit', [ExamController::class, 'submit'])->name('exam.submit');

    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{attempt}', [CertificateController::class, 'show'])->name('certificates.show');

    // Admin & IT Routes
    Route::middleware('role:Admin,IT')->prefix('admin')->name('admin.')->group(function () {
        // Master Modul & Bank Soal
        Route::get('/modules', [ModuleController::class, 'index'])->name('modules.index');
        Route::post('/modules', [ModuleController::class, 'store'])->name('modules.store');
        Route::put('/modules/{module}', [ModuleController::class, 'update'])->name('modules.update');
        Route::delete('/modules/{module}', [ModuleController::class, 'destroy'])->name('modules.destroy');
        Route::get('/modules/{module}/questions', [ModuleController::class, 'questions'])->name('modules.questions');
        Route::post('/modules/{module}/questions', [ModuleController::class, 'saveQuestions'])->name('modules.questions.save');

        // Master Kategori
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Manajemen User
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Rekap Hasil Ujian & Export
        Route::get('/results', [ResultController::class, 'index'])->name('results.index');
        Route::get('/results/export', [ResultController::class, 'export'])->name('results.export');
        Route::get('/results/{attempt}', [ResultController::class, 'show'])->name('results.show');
        Route::delete('/results/{attempt}', [ResultController::class, 'destroy'])->name('results.destroy');
    });
});
