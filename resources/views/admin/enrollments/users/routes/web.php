use App\Http\Controllers\UserController; // Tambahkan di paling atas bersama 'use' lainnya

// ... kode rute Anda yang lain ...

// Rute untuk Kelola Akun (HANYA ADMIN)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('admin/users', UserController::class)->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'destroy' => 'admin.users.destroy',
    ]);
});