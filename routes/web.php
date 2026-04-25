<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TimeRecordController;
use App\Http\Controllers\HRController;
use App\Http\Middleware\IsHR;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [TimeRecordController::class, 'index'])->name('dashboard');
    Route::post('/time-records', [TimeRecordController::class, 'store'])->name('time-records.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // HR Routes
    Route::middleware([IsHR::class])->prefix('hr')->name('hr.')->group(function () {
        Route::get('/', [HRController::class, 'dashboard'])->name('dashboard');
        Route::get('/employees', [HRController::class, 'employees'])->name('employees');
        Route::get('/employees/create', [HRController::class, 'createEmployee'])->name('employees.create');
        Route::post('/employees', [HRController::class, 'storeEmployee'])->name('employees.store');
        Route::get('/records', [HRController::class, 'records'])->name('records');
    });
});

require __DIR__.'/auth.php';
