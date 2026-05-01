<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Redirection /home vers /dashboard
Route::get('/home', function () {
    return redirect('/dashboard');
});

// Authentification (Laravel UI)
Auth::routes();

// Routes protégées par authentification
Route::middleware(['auth'])->group(function () {
    
    // Dashboard principal (redirige selon le rôle)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 🔒 ROUTES ADMIN
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/course/create', [AdminController::class, 'createCourse'])->name('course.create');
        Route::post('/assign', [AdminController::class, 'assignStudent'])->name('assign');
        Route::post('/approve/{id}', [AdminController::class, 'approveTeacher'])->name('approve');
        Route::delete('/user/{id}', [AdminController::class, 'deleteUser'])->name('user.delete');
    });

    // 🔒 ROUTES ENSEIGNANT
    Route::middleware(['role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
        Route::post('/upload-cv', [TeacherController::class, 'uploadCv'])->name('upload-cv');
        Route::post('/add-grade', [TeacherController::class, 'addGrade'])->name('add-grade');
        Route::get('/grades/{courseId}', [TeacherController::class, 'getStudentsForCourse'])->name('grades');
    });

    // 🔹 ROUTES ABSENCES (À AJOUTER ICI) 🔹
    Route::middleware(['auth'])->prefix('absences')->name('absences.')->group(function () {
        Route::get('/request', [App\Http\Controllers\AbsenceController::class, 'create'])->name('request');
        Route::post('/request', [App\Http\Controllers\AbsenceController::class, 'store']);
        Route::get('/', [App\Http\Controllers\AbsenceController::class, 'index'])->name('index');
    });

    Route::middleware(['auth', 'role:admin'])->prefix('admin/absences')->name('admin.absences.')->group(function () {
        Route::get('/', [App\Http\Controllers\AbsenceController::class, 'adminIndex'])->name('index');
        Route::get('/history', [App\Http\Controllers\AbsenceController::class, 'adminHistory'])->name('history');
        Route::post('/{absence}/review', [App\Http\Controllers\AbsenceController::class, 'review'])->name('review');
    });
    
});