<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AllowanceController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicScannerController;
use App\Http\Controllers\QrTokenController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

// route / redirect to /login
Route::redirect('/', '/login');
// route /login to login view
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'store']);
// route /logout to logout action
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');
// ==========================================
// 1. GROUP ROUTE ADMIN
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');

    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Employee Management Routes
    Route::resource('employees', EmployeeController::class);
    // Position Management Routes
    Route::resource('positions', PositionController::class);
    // Division Management Routes
    Route::resource('divisions', DivisionController::class);
    // Holiday Management Routes
    Route::resource('holidays', HolidayController::class);
    Route::resource('leaves', LeaveRequestController::class);
    // Custom route for approval/rejection
    Route::put('leaves/{leave}/status', [LeaveRequestController::class, 'updateStatus'])->name('leaves.status');
    // Only needed Index, Show, and Destroy for admin log view
    Route::resource('attendances', AttendanceController::class)->only(['index', 'show', 'destroy']);
    Route::resource('allowances', AllowanceController::class);
    Route::post('allowances/{allowance}/assign', [AllowanceController::class, 'assignEmployee'])->name('allowances.assign');
    Route::delete('allowances/{allowance}/remove/{user}', [AllowanceController::class, 'removeEmployee'])->name('allowances.remove');
    Route::resource('payrolls', PayrollController::class)->except(['edit', 'update']);
    Route::put('payrolls/{payroll}/pay', [PayrollController::class, 'markAsPaid'])->name('payrolls.pay');
    Route::resource('activity-logs', ActivityLogController::class)->only(['index', 'show']);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
    Route::resource('qr-tokens', QrTokenController::class);
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings/update', [SettingController::class, 'update'])->name('settings.update');
    Route::get('/kiosk-scan', [PublicScannerController::class, 'index'])->name('kiosk.scan');
    Route::post('/kiosk-scan/process', [PublicScannerController::class, 'processScan'])->name('kiosk.process');
});

// ==========================================
// 2. GROUP ROUTE USER
// ==========================================
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UsersController::class, 'index'])->name('dashboard');
    Route::post('/generate-qr', [UsersController::class, 'generateQr'])->name('generate.qr');
    Route::get('/attendance', [UsersController::class, 'attendance'])->name('attendance');
    Route::get('/payslips', [UsersController::class, 'payslip'])->name('payslip');
    Route::post('/leaves', [LeaveRequestController::class, 'store'])->name('leaves.store');
    Route::get('/leaves', [UsersController::class, 'leaves'])->name('leaves.index');
    Route::get('/profile', [UsersController::class, 'profile'])->name('profile');
    Route::put('/profile/update', [UsersController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [UsersController::class, 'updatePassword'])->name('profile.password');
  Route::get('/my-payslips/{id}', [UsersController::class, 'show'])->name('payslip.show');
});
