<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RfidCardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\AttendanceSettingController;
use App\Http\Controllers\UserManagementController;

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

        // Manajemen Data Kelas
        Route::resource('classes', SchoolClassController::class)
        ->parameters(['classes' => 'schoolClass']);

        // Pengaturan Absensi
        Route::get('/attendance-settings',
        [AttendanceSettingController::class, 'edit'])
        ->name('attendance-settings.edit');

        Route::put('/attendance-settings',
        [AttendanceSettingController::class, 'update'])
        ->name('attendance-settings.update');

        // Manajemen Akun Guru dan Orang Tua
        Route::prefix('accounts/{role}')
            ->where(['role' => 'teacher|parent'])
            ->name('accounts.')
            ->controller(UserManagementController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');

                Route::get('/create', 'create')->name('create');

                Route::post('/', 'store')->name('store');

                Route::get('/{user}/edit', 'edit')->name('edit');

                Route::put('/{user}', 'update')->name('update');

                Route::delete('/{user}', 'destroy')->name('destroy');
            });
    });

});

require __DIR__.'/auth.php';
