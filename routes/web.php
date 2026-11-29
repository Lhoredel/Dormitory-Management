<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AllocationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BedController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\UserController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/', fn () => redirect()->route(auth()->user()->role === 'resident' ? 'resident.portal' : 'dashboard'));
    Route::get('/resident-portal', fn () => view('resident.portal'))->middleware('role:resident')->name('resident.portal');
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('rooms', RoomController::class);
        Route::resource('residents', ResidentController::class);
        Route::resource('beds', BedController::class);
        Route::resource('reservations', ReservationController::class);
        Route::resource('allocations', AllocationController::class);
        Route::resource('payments', PaymentController::class);
        Route::resource('expenses', ExpenseController::class);
        Route::resource('maintenance', MaintenanceController::class);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});
