<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CameraController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;

Route::get('/', [CameraController::class, 'home'])->name('home');

Route::controller(AuthController::class)->group(function(){
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login');
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register');
    Route::get('/logout', 'logout');
    Route::post('/logout', 'logout')->name('logout');
});

Route::middleware('auth')->group(function () {
    Route::get('/cameras/{camera}', [CameraController::class, 'show'])->name('cameras.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::middleware(['auth', 'can:customer-actions'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'customerDashboard'])->name('dashboard');
    Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
    Route::post('/rentals/{rental}/payment', [PaymentController::class, 'upload'])->name('payments.upload');
});

Route::middleware(['auth', 'can:manage-admin-dashboard'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::post('/rentals/{rental}/return', [RentalController::class, 'returnCamera'])->name('admin.rentals.return');
});

Route::middleware(['auth', 'can:staff-dashboard'])->prefix('staff')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'staffDashboard'])->name('staff.dashboard');
    Route::post('/rentals/{rental}/return', [RentalController::class, 'returnCamera'])->name('staff.rentals.return');
});

Route::middleware(['auth', 'can:manage-items'])->prefix('admin')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('cameras', CameraController::class);
});

Route::middleware(['auth', 'can:manage-payments'])->prefix('admin')->group(function () {
    Route::post('/payments/{payment}/verify', [PaymentController::class, 'verify'])->name('admin.payments.verify');
});

