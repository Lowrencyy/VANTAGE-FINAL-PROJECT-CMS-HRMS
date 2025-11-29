<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminUserController;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\TaskController;


// Public welcome page (pwede mo palitan ng landing page mo)
Route::get('/', function () {
    return view('landing.login'); // or 'landing' kung meron kang landing.blade.php
});

// Main dashboard – naka-role based
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Profile management (any logged in user)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// AUTH ROLE MIDDLEWARE FOR GIVING TASK


Route::middleware(['auth', 'role:ADMIN,EXECUTIVES,PROJECT_MANAGER'])->group(function () {
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
});
// ADMIN-ONLY ROUTES
Route::middleware(['auth', 'role:' . User::ROLE_ADMIN])->group(function () {

    // Admin Dashboard (same view as role-based, optional direct URL)
    Route::get('/admin/dashboard', function () {
        return view('dashboards.admin');
    })->name('admin.dashboard');

    // Admin Creates Users
    Route::post('/admin/users', [AdminUserController::class, 'store'])
        ->name('admin.users.store');
});

// Auth routes (login, logout, forgot password, etc.)
require __DIR__.'/auth.php';
