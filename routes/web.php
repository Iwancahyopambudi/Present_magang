<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthWebController;

/* USER CONTROLLERS */
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\AttendanceWebController;
use App\Http\Controllers\Web\WorkController;
use App\Http\Controllers\Web\DokumenController;
use App\Http\Controllers\Web\SertifikatController;

/* ADMIN CONTROLLERS */
use App\Http\Controllers\Web\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Web\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Web\Admin\WorkController as AdminWorkController;
use App\Http\Controllers\Web\Admin\DokumenController as AdminDokumenController;
use App\Http\Controllers\Web\Admin\SertifikatController as AdminSertifikatController;
use App\Http\Controllers\Web\Admin\UserController as AdminUserController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::view('/', 'welcome')->name('home');

/*
|--------------------------------------------------------------------------
| AUTH (Protected From Brute Force)
|--------------------------------------------------------------------------
*/
Route::controller(AuthWebController::class)->group(function () {
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register')->middleware('throttle:register')->name('register.store');
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->middleware('throttle:login')->name('login.process');
    Route::post('/logout', 'logout')->middleware('auth')->name('logout');
});

/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/profile', [DashboardController::class, 'profile'])->name('dashboard.profile');
    Route::post('/dashboard/profile/update', [DashboardController::class, 'updateProfile'])->name('dashboard.profile.update');

    Route::controller(AttendanceWebController::class)->group(function () {
        Route::get('/attendance', 'index')->name('attendance.index');
        Route::post('/attendance/check-in', 'checkIn')->name('attendance.checkin');
        Route::post('/attendance/check-out', 'checkOut')->name('attendance.checkout');
    });

    Route::resource('work', WorkController::class)->only(['index', 'store']);

    Route::get('/sertifikat', [SertifikatController::class, 'index'])->name('sertifikat.index');
    Route::get('sertifikat/{sertifikat}/preview', [SertifikatController::class, 'preview'])->name('sertifikat.preview');
    Route::get('sertifikat/{sertifikat}/download', [SertifikatController::class, 'download'])->name('sertifikat.download');

    Route::get('/dokumen', [DokumenController::class, 'index'])->name('dokumen.index');
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Attendance Management
        Route::get('/attendance', [AdminAttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/attendance/export', [AdminAttendanceController::class, 'export'])->name('attendance.export');

        // Work Management (Laporan Kerja)
        Route::resource('work', AdminWorkController::class);
        // Route ini yang bikin tombol 'View Document' tidak mendownload otomatis
        Route::get('work/{work}/view',
            [AdminWorkController::class, 'viewFile'])
            ->name('work.view');
        // Sertifikat Management
        Route::resource('sertifikat', AdminSertifikatController::class);

        // Dokumen Management
        Route::resource('dokumen', AdminDokumenController::class)->only(['index', 'show', 'destroy']);
        Route::get('dokumen/{dokumen}/preview', [AdminDokumenController::class, 'preview'])->name('dokumen.preview');
        Route::get('dokumen/{dokumen}/download', [AdminDokumenController::class, 'download'])->name('dokumen.download');

        // User Management
        Route::resource('user', AdminUserController::class);
});