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

// --- RUTE LOGIN & PROFIL ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Lupa Password
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

// Halaman profil hanya bisa diakses jika sudah login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
});

// --- RUTE PENDAFTARAN PUBLIK ---
Route::get('/daftar-kursus', [PublicRegistrationController::class, 'create'])->name('public.register');
Route::post('/daftar-kursus', [PublicRegistrationController::class, 'store'])->name('public.register.store');

// --- RUTE ENROLLMENTS (ADMIN) ---
Route::resource('admin/enrollments', EnrollmentController::class)
    ->only(['index', 'create', 'store'])
    ->names([
        'index' => 'admin.enrollments.index',
        'create' => 'admin.enrollments.create',
        'store' => 'admin.enrollments.store',
    ]);

Route::get('/', [HomeController::class, 'index'])->name('home');

// --- RUTE COURSES (DENGAN ROLE) ---
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
});

// --- RUTE KELOLA AKUN (HANYA ADMIN) ---
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('admin/users', UserController::class)->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'destroy' => 'admin.users.destroy',
    ]);
});

// --- RUTE DATA PESERTA (ADMIN & OPERATOR) ---
Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    // Rute Resource (Index, Create, Store, Edit, Update, Destroy)
    Route::resource('admin/participants', ParticipantController::class)->names([
        'index' => 'admin.participants.index',
        'create' => 'admin.participants.create',
        'store' => 'admin.participants.store',
        'edit' => 'admin.participants.edit',
        'update' => 'admin.participants.update',
        'destroy' => 'admin.participants.destroy',
    ]);

    // TAMBAHKAN RUTE SHOW MANUAL DI SINI
    Route::get('admin/participants/{participant}', [ParticipantController::class, 'show'])->name('admin.participants.show');
});

// --- RUTE DUMMY BAWAAN ---
$coursesData = [
    1 => ['name' => 'Web Dasar', 'quota' => 30, 'registered' => 12],
    // ... (biarkan data dummy Anda di sini)
];