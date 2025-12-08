<?php

use App\Http\Controllers\ParkingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProviderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Provider Routes
    Route::prefix('provider')->name('provider.')->group(function () {
        Route::get('/', [ProviderController::class, 'index'])->name('index');
        Route::get('/create', [ProviderController::class, 'create'])->name('create');
        Route::post('/', [ProviderController::class, 'store'])->name('store');
        Route::patch('/', [ProviderController::class, 'update'])->name('update');
        Route::delete('/', [ProviderController::class, 'destroy'])->name('destroy');
    });

    // Parking Management Routes
    Route::prefix('parking')->name('parking.')->middleware('role:provider')->group(function () {
        Route::get('/', [ParkingController::class, 'index'])->name('index');
        Route::get('/create', [ParkingController::class, 'create'])->name('create');
        Route::post('/', [ParkingController::class, 'store'])->name('store');
        Route::get('/{parking}', [ParkingController::class, 'show'])->name('show');
        Route::get('/{parking}/edit', [ParkingController::class, 'edit'])->name('edit');
        Route::patch('/{parking}', [ParkingController::class, 'update'])->name('update');
        Route::delete('/{parking}', [ParkingController::class, 'destroy'])->name('destroy');
        
        // Availability Management
        Route::get('/{parking}/availability', [ParkingController::class, 'availability'])->name('availability');
        Route::post('/{parking}/availability', [ParkingController::class, 'storeAvailability'])->name('availability.store');
        Route::delete('/{parking}/availability/{availability}', [ParkingController::class, 'deleteAvailability'])->name('availability.delete');
        
        // Request Management
        Route::get('/{parking}/requests', [ParkingController::class, 'requests'])->name('requests');
        Route::post('/{parking}/requests/{request}/accept', [ParkingController::class, 'acceptRequest'])->name('requests.accept');
        Route::post('/{parking}/requests/{request}/reject', [ParkingController::class, 'rejectRequest'])->name('requests.reject');
    });

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/providers', [ProviderController::class, 'adminIndex'])->name('providers.index');
        Route::post('/providers/{provider}/approve', [ProviderController::class, 'approve'])->name('providers.approve');
        Route::post('/providers/{provider}/reject', [ProviderController::class, 'reject'])->name('providers.reject');
    });
});

require __DIR__.'/auth.php';

