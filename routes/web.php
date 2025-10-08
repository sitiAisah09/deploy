<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\KaryawanController;



// ==============================
// Halaman Utama
// ==============================
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// ==============================
// Auth Routes (Login, Logout, Register)
// ==============================
// Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
// Route::post('/register', [RegisteredUserController::class, 'store']);

// ==============================
// Routes Untuk User Yang Sudah Login
// ==============================
Route::middleware(['auth'])->group(function () {

    // Dashboard Umum (akan redirect ke dashboard sesuai role di controller)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen User
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::resource('users', UserController::class);

    // Edit Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifikasi
    Route::get('/notifications', function () {
        $notifications = Auth::user()->notifications()->latest()->get();
        return view('notifications.index', compact('notifications'));
    })->name('notifications.index');

});

// ==============================
// Dashboard Berdasarkan Role
// ==============================

// Admin
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    // Dashboard universal sudah ditangani di route utama
       // Kelola Email Karyawan
    Route::get('/kelola-email-karyawan', [KaryawanController::class, 'index'])->name('email.karyawan');
    Route::get('/kelola-email-karyawan/create', [KaryawanController::class, 'create'])->name('email.create');
    Route::post('/kelola-email-karyawan', [KaryawanController::class, 'store'])->name('email.store');
    Route::get('/kelola-email-karyawan/{karyawan}', [KaryawanController::class, 'show'])->name('email.show');
    Route::get('/kelola-email-karyawan/{karyawan}/edit', [KaryawanController::class, 'edit'])->name('email.edit');
    Route::put('/kelola-email-karyawan/{karyawan}', [KaryawanController::class, 'update'])->name('email.update');
    Route::delete('/kelola-email-karyawan/{karyawan}', [KaryawanController::class, 'destroy'])->name('email.destroy');

});

// Karyawan
Route::get('/profile/karyawan', [ProfileController::class, 'karyawan'])
     ->name('profile.karyawan');
Route::middleware(['auth', 'verified', 'role:karyawan'])->group(function () {
});
    // Dashboard universal sudah ditangani di route utama

    // Kelola Data Pribadi
    Route::get('/kelola-data-pribadi', [App\Http\Controllers\KaryawanDataPribadiController::class, 'index'])->name('karyawan.data-pribadi');
    Route::post('/kelola-data-pribadi', [App\Http\Controllers\KaryawanDataPribadiController::class, 'store'])->name('karyawan.data-pribadi.store');


// Activity Log
Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity.log');

//Settings

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
});

//Route::get('/settings', function () {
    // Ganti dengan controller jika ada, misal SettingsController@index
    //return view('settings');
//})->name('settings');


// ==============================
// History Routes
// ==============================

// ==============================
// Auth Scaffolding (Kalau pakai Breeze/Jetstream)
// ==============================
require __DIR__.'/auth.php';