<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AddCertificateController;
use App\Http\Controllers\VerifyController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\NotificationsController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('index');

// Guest only
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated pages
Route::middleware('auth')->group(function () {
    Route::get('/dashboard',        [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/add-certificate',  [AddCertificateController::class, 'index'])->name('add-certificate');
    Route::get('/verify',           [VerifyController::class, 'index'])->name('verify');
    Route::get('/users',            [UsersController::class, 'index'])->name('users');
    Route::get('/settings',         [SettingsController::class, 'index'])->name('settings');
    Route::get('/profile',          [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile',          [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Search & Notifications
    Route::get('/search',                    [SearchController::class, 'index'])->name('search');
    Route::get('/notifications',             [NotificationsController::class, 'index'])->name('notifications');
    Route::post('/notifications/read-all',   [NotificationsController::class, 'markAllRead'])->name('notifications.read-all');

    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');
});
