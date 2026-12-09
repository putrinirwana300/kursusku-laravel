<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController; 
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\UserController; 
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\AuditLogController;

// --- RUTE LOGIN & PROFIL ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
});

// --- RUTE PENDAFTARAN PUBLIK ---
Route::get('/daftar-kursus', [PublicRegistrationController::class, 'create'])->name('public.register');
Route::post('/daftar-kursus', [PublicRegistrationController::class, 'store'])->name('public.register.store');

// --- RUTE HOME (Publik) ---
Route::get('/', [HomeController::class, 'index'])->name('home');

// --- RUTE DASHBOARD (ADMIN & OPERATOR) ---
Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    // PERBAIKAN: Memanggil HomeController@dashboard, bukan AuthController
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
});

// --- RUTE COURSES ---
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
});

Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
});

// --- RUTE ENROLLMENTS (ADMIN) ---
Route::get('admin/enrollments/export-csv', [EnrollmentController::class, 'exportCsv'])->name('admin.enrollments.export-csv');
Route::get('admin/enrollments/export-pdf', [EnrollmentController::class, 'exportPdf'])->name('admin.enrollments.export-pdf');

Route::resource('admin/enrollments', EnrollmentController::class)
    ->only(['index', 'create', 'store'])
    ->names([
        'index' => 'admin.enrollments.index',
        'create' => 'admin.enrollments.create',
        'store' => 'admin.enrollments.store',
    ]);

// --- RUTE KELOLA AKUN & AUDIT LOG (HANYA ADMIN) ---
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('admin/users', UserController::class)->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'destroy' => 'admin.users.destroy',
    ]);

    Route::get('admin/activity-logs', [AuditLogController::class, 'index'])->name('admin.activity-logs.index');
});

// --- RUTE DATA PESERTA (ADMIN & OPERATOR) ---
Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    Route::resource('admin/participants', ParticipantController::class)->names([
        'index' => 'admin.participants.index',
        'create' => 'admin.participants.create',
        'store' => 'admin.participants.store',
        'edit' => 'admin.participants.edit',
        'update' => 'admin.participants.update',
        'destroy' => 'admin.participants.destroy',
    ]);

    Route::get('admin/participants/{participant}', [ParticipantController::class, 'show'])->name('admin.participants.show');
});