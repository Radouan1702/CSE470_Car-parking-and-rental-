<?php

use App\Http\Controllers\ParkingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\RentalRequestController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Test route for debugging
Route::get('/test-auth', function () {
    if (Auth::check()) {
        $user = Auth::user();
        $allRoles = \App\Models\Role::all()->pluck('name', 'id');
        return response()->json([
            'authenticated' => true,
            'user_id' => $user->id,
            'email' => $user->email,
            'role_id' => $user->role_id,
            'role_object' => $user->role,
            'role_name' => $user->role ? $user->role->name : null,
            'has_provider' => $user->provider ? true : false,
            'provider_object' => $user->provider,
            'provider_status' => $user->provider ? $user->provider->verification_status : null,
            'all_roles_in_db' => $allRoles,
        ]);
    }
    return response()->json(['authenticated' => false]);
});

// Test parking create without middleware
Route::get('/test-parking-create', [ParkingController::class, 'create'])->middleware('auth');

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Public Parking Browse (no auth required)
Route::get('/parking/browse', [ParkingController::class, 'browse'])->name('parking.browse');

// Public Vehicle Browse (no auth required)
Route::get('/vehicles/browse', [VehicleController::class, 'browse'])->name('vehicles.browse');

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
        Route::post('/{booking}/pay', [\App\Http\Controllers\BookingController::class, 'makePayment'])->name('pay');
    });

    // Rating Routes
    Route::prefix('ratings')->name('ratings.')->group(function () {
        Route::get('/{bookingId}/{bookingType}/create', [RatingController::class, 'create'])->name('create');
        Route::post('/{bookingId}/{bookingType}', [RatingController::class, 'store'])->name('store');
        Route::get('/user/{userId}', [RatingController::class, 'userRatings'])->name('user-ratings');
        Route::get('/{rating}/edit', [RatingController::class, 'edit'])->name('edit');
        Route::patch('/{rating}', [RatingController::class, 'update'])->name('update');
        Route::delete('/{rating}', [RatingController::class, 'destroy'])->name('destroy');
    });

    // Notification Routes
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [\App\Http\Controllers\NotificationController::class, 'index'])->name('index');
        Route::post('/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('read');
        Route::post('/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('read-all');
        Route::delete('/{id}', [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('destroy');
    });

    // Payment Methods Routes
    Route::resource('payment-methods', \App\Http\Controllers\PaymentMethodController::class);
    Route::patch('/payment-methods/{paymentMethod}/set-default', [\App\Http\Controllers\PaymentMethodController::class, 'setDefault'])
        ->name('payment-methods.set-default');

    // Rental Request Routes (for users)
    Route::prefix('rentals')->name('rentals.')->group(function () {
        Route::get('/', [RentalRequestController::class, 'index'])->name('index');
        Route::get('/{vehicle}/create', [RentalRequestController::class, 'create'])->name('create');
        Route::post('/{vehicle}', [RentalRequestController::class, 'store'])->name('store');
        Route::get('/{rental}', [RentalRequestController::class, 'show'])->name('show');
        Route::post('/{rental}/cancel', [RentalRequestController::class, 'cancel'])->name('cancel');
        Route::post('/{rental}/complete', [RentalRequestController::class, 'complete'])->name('complete');
        
        // AJAX fare calculation
        Route::post('/{vehicle}/calculate-fare', [RentalRequestController::class, 'calculateFare'])->name('calculate-fare');
    });

    // Messaging Routes
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [MessageController::class, 'index'])->name('index');
        Route::get('/{conversation}', [MessageController::class, 'show'])->name('show');
        Route::post('/start', [MessageController::class, 'start'])->name('start');
        Route::post('/{conversation}/send', [MessageController::class, 'send'])->name('send');
        Route::delete('/{conversation}', [MessageController::class, 'destroy'])->name('destroy');
        
        // AJAX endpoints
        Route::get('/unread-count', [MessageController::class, 'unreadCount'])->name('unread-count');
        Route::get('/{conversation}/load-more', [MessageController::class, 'loadMessages'])->name('load-more');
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

        // Provider Bookings and Ratings (for rating customers)
        Route::middleware('role:provider')->group(function () {
            Route::get('/bookings', [RatingController::class, 'providerBookings'])->name('bookings.index');
            Route::get('/ratings/{bookingId}/{bookingType}/create', [RatingController::class, 'providerCreate'])->name('ratings.create');
            Route::post('/ratings/{bookingId}/{bookingType}', [RatingController::class, 'providerStore'])->name('ratings.store');
            
            // Provider Earnings
            Route::get('/earnings', [\App\Http\Controllers\Provider\EarningsController::class, 'index'])->name('earnings.index');
            Route::get('/earnings/payout', [\App\Http\Controllers\Provider\EarningsController::class, 'create'])->name('earnings.payout');
            Route::post('/earnings/payout', [\App\Http\Controllers\Provider\EarningsController::class, 'store'])->name('earnings.store');
        });
    });

    // Vehicle Management Routes (Provider)
    Route::prefix('vehicles')->name('vehicles.')->middleware('role:provider')->group(function () {
        Route::get('/', [VehicleController::class, 'index'])->name('index');
        Route::get('/create', [VehicleController::class, 'create'])->name('create');
        Route::post('/', [VehicleController::class, 'store'])->name('store');
        Route::get('/{vehicle}', [VehicleController::class, 'show'])->name('show');
        Route::get('/{vehicle}/edit', [VehicleController::class, 'edit'])->name('edit');
        Route::patch('/{vehicle}', [VehicleController::class, 'update'])->name('update');
        Route::delete('/{vehicle}', [VehicleController::class, 'destroy'])->name('destroy');
        
        // Availability Management
        Route::get('/{vehicle}/availability', [VehicleController::class, 'manageAvailability'])->name('availability');
        Route::post('/{vehicle}/availability', [VehicleController::class, 'manageAvailability'])->name('availability.store');
    });

    // Rental Request Management (Provider)
    Route::prefix('provider/rental-requests')->name('provider.rental-requests.')->middleware('role:provider')->group(function () {
        Route::get('/', [RentalRequestController::class, 'providerIndex'])->name('index');
        Route::post('/{rental}/accept', [RentalRequestController::class, 'accept'])->name('accept');
        Route::post('/{rental}/reject', [RentalRequestController::class, 'reject'])->name('reject');
    });

    // Parking Management Routes
    Route::prefix('parking')->name('parking.')->middleware('role:provider')->group(function () {
        Route::get('/', [ParkingController::class, 'index'])->name('index');
        Route::get('/create', [ParkingController::class, 'create'])->name('create');
        Route::post('/', [ParkingController::class, 'store'])->name('store');
        
        // Request Management - All requests for provider (MUST be before /{parking} routes)
        Route::get('/requests/all', [ParkingController::class, 'allRequests'])->name('requests.all');
        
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
        Route::post('/{parking}/requests/{request}/complete', [ParkingController::class, 'completeRequest'])->name('requests.complete');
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

// Public detail routes (MUST be at the end to avoid conflicting with specific routes)
Route::get('/parking/{parking}', [ParkingController::class, 'show'])->name('parking.public.show');
Route::get('/parking/{parking}/request', function($parking) {
    return redirect()->route('bookings.create', $parking);
})->middleware('auth')->name('parking.request');
Route::get('/vehicles/{vehicle}', [VehicleController::class, 'publicShow'])->name('vehicles.public.show');

require __DIR__.'/auth.php';

