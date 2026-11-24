<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RfidCardController;
use App\Http\Controllers\DeviceController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('dashboard.admin'),
            'teacher' => redirect()->route('dashboard.teacher'),
            'parent' => redirect()->route('dashboard.parent'),
            default => abort(403),
        };
    })->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
    });

    Route::middleware('role:teacher')->group(function () {
        Route::get('/dashboard/guru', [DashboardController::class, 'teacher'])->name('dashboard.teacher');
    });

    Route::middleware('role:parent')->group(function () {
        Route::get('/dashboard/orang-tua', [DashboardController::class, 'parentDashboard'])->name('dashboard.parent');
    });

    Route::middleware('role:admin,teacher,parent')->group(function () {
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    });

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::resource('students', StudentController::class);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('rfid-cards', RfidCardController::class)
        ->except(['show']);

        Route::resource('devices', DeviceController::class)
        ->except(['show']);
    });

});

require __DIR__.'/auth.php';
