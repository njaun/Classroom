<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated
Route::middleware('auth')->group(function () {
    Route::get('/',          [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile',          [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile',         [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar',  [ProfileController::class, 'updateAvatar'])->name('profile.avatar');

    // Classes
    Route::get('/classes/create',   [ClassroomController::class, 'create'])->name('classes.create');
    Route::post('/classes',         [ClassroomController::class, 'store'])->name('classes.store');
    Route::get('/classes/join',     [ClassroomController::class, 'joinForm'])->name('classes.join');
    Route::post('/classes/join',    [ClassroomController::class, 'join'])->name('classes.join.post');
    Route::get('/classes/{classroom}',      [ClassroomController::class, 'show'])->name('classes.show');
    Route::get('/classes/{classroom}/qr',   [ClassroomController::class, 'qrCode'])->name('classes.qr');

    // Assignments
    Route::get('/classes/{classroom}/assignments/create',                   [AssignmentController::class, 'create'])->name('assignments.create');
    Route::post('/classes/{classroom}/assignments',                         [AssignmentController::class, 'store'])->name('assignments.store');
    Route::get('/classes/{classroom}/assignments/{assignment}',             [AssignmentController::class, 'show'])->name('assignments.show');
    Route::post('/classes/{classroom}/assignments/{assignment}/submit',     [AssignmentController::class, 'submit'])->name('assignments.submit');
    Route::post('/classes/{classroom}/assignments/{assignment}/comment',    [AssignmentController::class, 'comment'])->name('assignments.comment');
    Route::post('/classes/{classroom}/assignments/{assignment}/submissions/{submission}/grade', [AssignmentController::class, 'grade'])->name('assignments.grade');

    // Admin
    Route::get('/admin',                    [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::put('/admin/users/{user}',       [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/admin/users/{user}',    [AdminController::class, 'deleteUser'])->name('admin.users.delete');
});
