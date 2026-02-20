<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\ResponsController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

// Routes untuk dashboard dan settings
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Settings
    Route::get('settings/profile', [SettingsController::class, 'profile'])->name('settings.profile');
    Route::put('settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.updateProfile');
    
    Route::get('settings/change-password', [SettingsController::class, 'changePassword'])->name('settings.change-password');
    Route::put('settings/password', [SettingsController::class, 'updatePassword'])->name('settings.updatePassword');
    
    Route::get('settings/preferences', [SettingsController::class, 'preferences'])->name('settings.preferences');
    Route::put('settings/preferences', [SettingsController::class, 'updatePreferences'])->name('settings.updatePreferences');
    
    // Pengaduan routes
    Route::resource('pengaduan', PengaduanController::class);
    Route::patch('pengaduan/{pengaduan}/status', [PengaduanController::class, 'updateStatus'])->name('pengaduan.updateStatus');
    
    // Respons routes
    Route::post('pengaduan/{pengaduan}/respons', [ResponsController::class, 'store'])->name('respons.store');
    Route::delete('respons/{respons}', [ResponsController::class, 'destroy'])->name('respons.destroy');
});
