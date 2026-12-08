<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));
Route::middleware('guest')->group(function () {
    Route::get('/login',[AuthController::class,'showLogin'])->name('login');
    Route::post('/login',[AuthController::class,'login'])->name('login.store');
    Route::get('/register',[AuthController::class,'showRegister'])->name('register');
    Route::post('/register',[AuthController::class,'register'])->name('register.store');
});
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::middleware(['role:siswa','track.student'])->prefix('siswa')->name('student.')->group(function () {
        Route::get('/materi',[MaterialController::class,'index'])->name('materials');
        Route::get('/materi/{material}',[MaterialController::class,'show'])->name('materials.show');
        Route::get('/quiz',[QuizController::class,'index'])->name('quizzes');
        Route::get('/quiz/{quiz}',[QuizController::class,'show'])->name('quizzes.show');
        Route::post('/quiz/{quiz}',[QuizController::class,'submit'])->name('quizzes.submit');
        Route::get('/nilai',[StudentController::class,'results'])->name('results');
        Route::get('/prestasi',[StudentController::class,'achievements'])->name('achievements');
        Route::get('/feedback',[StudentController::class,'feedback'])->name('feedback');
        Route::get('/pengumuman',[StudentController::class,'announcements'])->name('announcements');
    });
    Route::middleware('role:guru')->prefix('guru')->name('teacher.')->group(function () {
        Route::get('/nilai',[TeacherController::class,'results'])->name('results');
        Route::get('/progres',[TeacherController::class,'progress'])->name('progress');
        Route::get('/materi',[MaterialController::class,'manage'])->name('materials');
        Route::post('/materi',[MaterialController::class,'store'])->name('materials.store');
        Route::delete('/materi/{material}',[MaterialController::class,'destroy'])->name('materials.destroy');
        Route::get('/quiz',[QuizController::class,'manage'])->name('quizzes');
        Route::post('/quiz',[QuizController::class,'store'])->name('quizzes.store');
        Route::post('/quiz/{quiz}/soal',[QuizController::class,'storeQuestion'])->name('questions.store');
        Route::delete('/quiz/{quiz}',[QuizController::class,'destroy'])->name('quizzes.destroy');
        Route::get('/feedback',[TeacherController::class,'feedbackIndex'])->name('feedback');
        Route::post('/feedback',[TeacherController::class,'feedbackStore'])->name('feedback.store');
        Route::post('/pengumuman',[TeacherController::class,'announcementsStore'])->name('announcements.store');
        Route::get('/admin',[TeacherController::class,'admin'])->name('admin');
    });
});
