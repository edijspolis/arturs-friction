<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ClassDateController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RegistrationController::class, 'index'])->name('register');
Route::post('/', [RegistrationController::class, 'store'])->middleware('throttle:10,1')->name('register.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'show'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', fn () => redirect()->route('admin.registrations.index'));

        Route::get('registrations/export', [AdminRegistrationController::class, 'export'])->name('registrations.export');
        Route::resource('registrations', AdminRegistrationController::class)->only(['index', 'edit', 'update', 'destroy']);

        Route::post('dates/generate', [ClassDateController::class, 'generate'])->name('dates.generate');
        Route::patch('dates/{date}/toggle', [ClassDateController::class, 'toggle'])->name('dates.toggle');
        Route::resource('dates', ClassDateController::class)->except(['show']);
    });
});
