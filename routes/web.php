<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [AuthController::class, 'landing'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin (Pembina) routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/students', [AdminController::class, 'students'])->name('students');
    Route::delete('/students/{user}', [AdminController::class, 'deleteStudent'])->name('students.delete');

    Route::get('/schedules', [AdminController::class, 'schedules'])->name('schedules');
    Route::post('/schedules', [AdminController::class, 'storeSchedule'])->name('schedules.store');
    Route::delete('/schedules/{schedule}', [AdminController::class, 'deleteSchedule'])->name('schedules.delete');

    Route::get('/schedules/{schedule}/attendance', [AdminController::class, 'attendance'])->name('attendance');
    Route::post('/schedules/{schedule}/attendance', [AdminController::class, 'saveAttendance'])->name('attendance.save');

    Route::get('/materials', [AdminController::class, 'materials'])->name('materials');
    Route::post('/materials', [AdminController::class, 'storeMaterial'])->name('materials.store');
    Route::post('/materials/{material}/approve', [AdminController::class, 'approveMaterial'])->name('materials.approve');
    Route::delete('/materials/{material}', [AdminController::class, 'deleteMaterial'])->name('materials.delete');

    Route::get('/assignments', [AdminController::class, 'assignments'])->name('assignments');
    Route::post('/assignments', [AdminController::class, 'storeAssignment'])->name('assignments.store');
    Route::post('/submissions/{submission}/grade', [AdminController::class, 'gradeSubmission'])->name('submissions.grade');

    Route::get('/announcements', [AdminController::class, 'announcements'])->name('announcements');
    Route::post('/announcements', [AdminController::class, 'storeAnnouncement'])->name('announcements.store');
    Route::delete('/announcements/{announcement}', [AdminController::class, 'deleteAnnouncement'])->name('announcements.delete');

    Route::get('/games', [AdminController::class, 'games'])->name('games');
    Route::post('/games', [AdminController::class, 'storeGameQuestion'])->name('games.store');
    Route::delete('/games/{question}', [AdminController::class, 'deleteGameQuestion'])->name('games.delete');
});

// Student (Siswa) routes
Route::prefix('student')->name('student.')->middleware(['auth', 'role:student'])->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/schedules', [StudentController::class, 'schedules'])->name('schedules');
    Route::get('/materials', [StudentController::class, 'materials'])->name('materials');
    Route::post('/materials', [StudentController::class, 'submitMaterial'])->name('materials.submit');
    Route::get('/assignments', [StudentController::class, 'assignments'])->name('assignments');
    Route::post('/assignments/{assignment}/submit', [StudentController::class, 'submitAssignment'])->name('assignments.submit');
    Route::get('/games', [StudentController::class, 'games'])->name('games');
    Route::post('/games', [StudentController::class, 'submitGame'])->name('games.submit');
});
