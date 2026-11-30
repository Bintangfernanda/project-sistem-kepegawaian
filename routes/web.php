<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {
    // Semua pengguna yang sudah login bisa logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Khusus admin dan HR
    Route::middleware('role:admin,hr')->group(function() {
        // Manajemen Akun - Khusus admin
        Route::middleware('role:admin')->group(function() {
            Route::resource('users', UserController::class)
                ->except(['show']);
        });
        
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        
        // Manajement pegawai
        Route::resource('employees', EmployeeController::class);

        // Manajemen penggajian
        Route::post('/payrolls/generate-batch', [PayrollController::class, 'generatebatch'])
            ->name('payrolls.generate-batch');

        Route::get('/payrolls/{payroll}/slip', [PayrollController::class, 'slip'])
            ->name('payrolls.slip');

        Route::resource('payrolls', PayrollController::class)
            ->except(['show']);

        // Laporan
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/print', [ReportController::class, 'print'])
            ->name('reports.print');

        Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])
            ->name('reports.export-csv');
        
        Route::get('/reports/export-employees-csv', [ReportController::class, 'exportEmployeesCsv'])
            ->name('reports.export-employees-csv');
    });
});