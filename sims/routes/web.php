<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Manager\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// All routes inside this group require the user to be logged in
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Manager Routes
    Route::middleware(['can:access-manager'])->group(function () {
        Route::get('/manager/dashboard', function () {
            return view('manager.dashboard');
        })->name('manager.dashboard');
        
        Route::post('/manager/staff', [StaffController::class, 'store'])->name('manager.staff.store');
    });

    // Barista Routes
    Route::middleware(['can:access-barista'])->group(function () {
        Route::get('/barista/dashboard', function () {
            return view('barista.dashboard');
        })->name('barista.dashboard');
    });

    // Cashier Routes
    Route::middleware(['can:access-cashier'])->group(function () {
        Route::get('/cashier/dashboard', function () {
            return view('cashier.dashboard');
        })->name('cashier.dashboard');
    });

    // Default Profile Routes (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'delete'])->name('profile.destroy');
});

require __DIR__.'/auth.php';