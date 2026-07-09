<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AccessPointController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LogController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login',          [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',         [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Root redirect
Route::get('/', fn () => redirect()->route('dashboard'));

// Authenticated routes
Route::middleware(['auth', 'check.role'])->group(function () {

    // Dashboard
    Route::get('/dashboard',         [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/status',        [DashboardController::class, 'apiStatus'])->name('api.status');

    // Access Points (super_admin only for create/edit/delete)
    Route::get('/access-points',                [AccessPointController::class, 'index'])->name('access-points.index');

    Route::middleware('check.role:super_admin')->group(function () {
        Route::get('/access-points/create',              [AccessPointController::class, 'create'])->name('access-points.create');
        Route::post('/access-points',                    [AccessPointController::class, 'store'])->name('access-points.store');
        Route::get('/access-points/{accessPoint}/edit',  [AccessPointController::class, 'edit'])->name('access-points.edit');
        Route::put('/access-points/{accessPoint}',       [AccessPointController::class, 'update'])->name('access-points.update');
        Route::delete('/access-points/{accessPoint}',    [AccessPointController::class, 'destroy'])->name('access-points.destroy');
        Route::post('/access-points/{accessPoint}/toggle', [AccessPointController::class, 'toggleActive'])->name('access-points.toggle');
        Route::post('/access-points/{accessPoint}/poll',   [AccessPointController::class, 'poll'])->name('access-points.poll');
    });

    Route::get('/access-points/{accessPoint}',  [AccessPointController::class, 'show'])->name('access-points.show');

    Route::middleware('check.role:super_admin')->group(function () {

        // Admin management (super_admin only)
        Route::get('/admins',                [AdminController::class, 'index'])->name('admins.index');
        Route::get('/admins/create',         [AdminController::class, 'create'])->name('admins.create');
        Route::post('/admins',               [AdminController::class, 'store'])->name('admins.store');
        Route::get('/admins/{admin}/edit',   [AdminController::class, 'edit'])->name('admins.edit');
        Route::put('/admins/{admin}',        [AdminController::class, 'update'])->name('admins.update');
        Route::delete('/admins/{admin}',     [AdminController::class, 'destroy'])->name('admins.destroy');
        Route::post('/admins/{admin}/toggle',[AdminController::class, 'toggleActive'])->name('admins.toggle');

        // Logs
        Route::get('/logs',          [LogController::class, 'index'])->name('logs.index');
        Route::delete('/logs/clear', [LogController::class, 'clear'])->name('logs.clear');
    });
});
