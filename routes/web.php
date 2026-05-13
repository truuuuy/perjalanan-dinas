<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\TravelRequestController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| Guest Routes (hanya untuk pengunjung yang belum login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Auth Routes (hanya untuk user yang sudah login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Pegawai & Admin: pengajuan perdin
    Route::middleware('role:pegawai,admin')->group(function () {
        Route::get('/travel', [TravelRequestController::class, 'index'])->name('travel.index');
        Route::get('/travel/create', [TravelRequestController::class, 'create'])->name('travel.create');
        Route::post('/travel', [TravelRequestController::class, 'store'])->name('travel.store');
    });

    // SDM & Admin: approval
    Route::middleware('role:sdm,admin')->group(function () {
        Route::get('/approval', [ApprovalController::class, 'index'])->name('approval.index');
        Route::post('/approval/{id}/approve', [ApprovalController::class, 'approve'])->name('approval.approve');
        Route::post('/approval/{id}/reject', [ApprovalController::class, 'reject'])->name('approval.reject');
    });

    // Admin: manajemen role user
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::put('/admin/users/{user}/role', [UserController::class, 'updateRole'])->name('admin.users.updateRole');
    });
});

// Redirect root ke halaman login
Route::get('/', function () {
    return redirect('/login');
});