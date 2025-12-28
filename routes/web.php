<?php

use App\Http\Controllers\ParkingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProviderController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Public Parking Browse (no auth required)
Route::get('/parking/browse', [ParkingController::class, 'browse'])->name('parking.browse');

Route::get('/dashboard', function () {
    $user = Auth::user();
    
    // Redirect to role-specific dashboard
    if ($user->role && $user->role->name === 'provider' && $user->provider) {
        return redirect()->route('provider.dashboard');
    } elseif ($user->role && $user->role->name === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    
    // Default user dashboard
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Booking Routes (for users)
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/', [\App\Http\Controllers\BookingController::class, 'index'])->name('index');
        Route::get('/{parking}/create', [\App\Http\Controllers\BookingController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\BookingController::class, 'store'])->name('store');
        Route::get('/{booking}', [\App\Http\Controllers\BookingController::class, 'show'])->name('show');
        Route::post('/{booking}/cancel', [\App\Http\Controllers\BookingController::class, 'cancel'])->name('cancel');
    });

    // Provider Routes
    Route::prefix('provider')->name('provider.')->group(function () {
        Route::get('/', [ProviderController::class, 'index'])->name('index');
        Route::get('/create', [ProviderController::class, 'create'])->name('create');
        Route::post('/', [ProviderController::class, 'store'])->name('store');
        Route::patch('/', [ProviderController::class, 'update'])->name('update');
        Route::delete('/', [ProviderController::class, 'destroy'])->name('destroy');
        
        // Provider Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Provider\DashboardController::class, 'index'])
            ->middleware('role:provider')
            ->name('dashboard');
    });

    // Parking Management Routes
    Route::prefix('parking')->name('parking.')->middleware('role:provider')->group(function () {
        Route::get('/', [ParkingController::class, 'index'])->name('index');
        Route::get('/create', [ParkingController::class, 'create'])->name('create');
        Route::post('/', [ParkingController::class, 'store'])->name('store');
        
        // Request Management - All requests for provider (MUST be before /{parking} routes)
        Route::get('/requests/all', [ParkingController::class, 'allRequests'])->name('requests.all');
        
        // Show route for providers (must be inside middleware group)
        Route::get('/{parking}/show', [ParkingController::class, 'show'])->name('show');
        Route::get('/{parking}/edit', [ParkingController::class, 'edit'])->name('edit');
        Route::patch('/{parking}', [ParkingController::class, 'update'])->name('update');
        Route::delete('/{parking}', [ParkingController::class, 'destroy'])->name('destroy');
        
        // Availability Management
        Route::get('/{parking}/availability', [ParkingController::class, 'availability'])->name('availability');
        Route::post('/{parking}/availability', [ParkingController::class, 'storeAvailability'])->name('availability.store');
        Route::delete('/{parking}/availability/{availability}', [ParkingController::class, 'deleteAvailability'])->name('availability.delete');
        
        // Request Management - Specific parking
        Route::get('/{parking}/requests', [ParkingController::class, 'requests'])->name('requests');
        Route::post('/{parking}/requests/{request}/accept', [ParkingController::class, 'acceptRequest'])->name('requests.accept');
        Route::post('/{parking}/requests/{request}/reject', [ParkingController::class, 'rejectRequest'])->name('requests.reject');
    });

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        // Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Admin\ParkingAdminController::class, 'dashboard'])->name('dashboard');
        
        // Provider Management
        Route::get('/providers', [ProviderController::class, 'adminIndex'])->name('providers.index');
        Route::post('/providers/{provider}/approve', [ProviderController::class, 'approve'])->name('providers.approve');
        Route::post('/providers/{provider}/reject', [ProviderController::class, 'reject'])->name('providers.reject');
        
        // Parking Management
        Route::get('/parking', [\App\Http\Controllers\Admin\ParkingAdminController::class, 'index'])->name('parking.index');
        Route::get('/parking/requests', [\App\Http\Controllers\Admin\ParkingAdminController::class, 'requests'])->name('parking.requests');
    });
});

// Public parking detail view (must be after all specific routes)
Route::get('/parking/{parking}', [ParkingController::class, 'show'])
    ->where('parking', '[0-9]+')
    ->name('parking.public.show');

require __DIR__.'/auth.php';

