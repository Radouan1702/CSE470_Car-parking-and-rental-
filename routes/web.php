<?php

use App\Http\Controllers\ParkingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\RentalRequestController;
use App\Http\Controllers\ConversationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Public Parking Browse (no auth required)
Route::get('/parking/browse', [ParkingController::class, 'browse'])->name('parking.browse');
// Public Car Rental Browse (Module 9)
Route::get('/rentals/browse', [VehicleController::class, 'browse'])
    ->name('rentals.browse');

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
        
        // User Management
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('index');
            Route::get('/{user}', [\App\Http\Controllers\Admin\UserManagementController::class, 'show'])->name('show');
            Route::post('/{user}/verify', [\App\Http\Controllers\Admin\UserManagementController::class, 'verify'])->name('verify');
            Route::post('/{user}/suspend', [\App\Http\Controllers\Admin\UserManagementController::class, 'suspend'])->name('suspend');
            Route::post('/{user}/unsuspend', [\App\Http\Controllers\Admin\UserManagementController::class, 'unsuspend'])->name('unsuspend');
            Route::delete('/{user}', [\App\Http\Controllers\Admin\UserManagementController::class, 'destroy'])->name('destroy');
        });

        // Listing Management
        Route::prefix('listings')->name('listings.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\ListingManagementController::class, 'index'])->name('index');
            Route::get('/{listing}', [\App\Http\Controllers\Admin\ListingManagementController::class, 'show'])->name('show');
            Route::post('/{listing}/approve', [\App\Http\Controllers\Admin\ListingManagementController::class, 'approve'])->name('approve');
            Route::post('/{listing}/reject', [\App\Http\Controllers\Admin\ListingManagementController::class, 'reject'])->name('reject');
            Route::post('/{listing}/mark-review', [\App\Http\Controllers\Admin\ListingManagementController::class, 'markUnderReview'])->name('mark-review');
            Route::delete('/{listing}', [\App\Http\Controllers\Admin\ListingManagementController::class, 'destroy'])->name('destroy');
        });

        // Vehicle Management
        Route::prefix('vehicles')->name('vehicles.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\ListingManagementController::class, 'vehicleIndex'])->name('index');
            Route::get('/{vehicle}', [\App\Http\Controllers\Admin\ListingManagementController::class, 'vehicleShow'])->name('show');
            Route::post('/{vehicle}/approve', [\App\Http\Controllers\Admin\ListingManagementController::class, 'vehicleApprove'])->name('approve');
            Route::post('/{vehicle}/reject', [\App\Http\Controllers\Admin\ListingManagementController::class, 'vehicleReject'])->name('reject');
        });

        // Dispute Resolution
        Route::prefix('disputes')->name('disputes.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\DisputeResolutionController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\DisputeResolutionController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\DisputeResolutionController::class, 'store'])->name('store');
            Route::get('/{dispute}', [\App\Http\Controllers\Admin\DisputeResolutionController::class, 'show'])->name('show');
            Route::post('/{dispute}/mark-review', [\App\Http\Controllers\Admin\DisputeResolutionController::class, 'markUnderReview'])->name('mark-review');
            Route::post('/{dispute}/resolve-refund', [\App\Http\Controllers\Admin\DisputeResolutionController::class, 'resolveWithRefund'])->name('resolve-refund');
            Route::post('/{dispute}/resolve-compensation', [\App\Http\Controllers\Admin\DisputeResolutionController::class, 'resolveWithCompensation'])->name('resolve-compensation');
            Route::post('/{dispute}/resolve-no-action', [\App\Http\Controllers\Admin\DisputeResolutionController::class, 'resolveWithNoAction'])->name('resolve-no-action');
            Route::post('/{dispute}/close', [\App\Http\Controllers\Admin\DisputeResolutionController::class, 'close'])->name('close');
        });

        // Platform Fee Management
        Route::prefix('platform-fees')->name('platform-fees.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\PlatformFeeController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\PlatformFeeController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\PlatformFeeController::class, 'store'])->name('store');
            Route::get('/{platformFee}', [\App\Http\Controllers\Admin\PlatformFeeController::class, 'show'])->name('show');
            Route::get('/{platformFee}/edit', [\App\Http\Controllers\Admin\PlatformFeeController::class, 'edit'])->name('edit');
            Route::patch('/{platformFee}', [\App\Http\Controllers\Admin\PlatformFeeController::class, 'update'])->name('update');
            Route::post('/{platformFee}/activate', [\App\Http\Controllers\Admin\PlatformFeeController::class, 'activate'])->name('activate');
            Route::post('/{platformFee}/deactivate', [\App\Http\Controllers\Admin\PlatformFeeController::class, 'deactivate'])->name('deactivate');
            Route::delete('/{platformFee}', [\App\Http\Controllers\Admin\PlatformFeeController::class, 'destroy'])->name('destroy');
        });

        // Provider Management
        Route::get('/providers', [ProviderController::class, 'adminIndex'])->name('providers.index');
        Route::post('/providers/{provider}/approve', [ProviderController::class, 'approve'])->name('providers.approve');
        Route::post('/providers/{provider}/reject', [ProviderController::class, 'reject'])->name('providers.reject');
        
        // Parking Management
        Route::get('/parking', [\App\Http\Controllers\Admin\ParkingAdminController::class, 'index'])->name('parking.index');
        Route::get('/parking/requests', [\App\Http\Controllers\Admin\ParkingAdminController::class, 'requests'])->name('parking.requests');
    });

    // Vehicle create/store routes
    Route::get('/vehicle/create', [VehicleController::class, 'create'])->name('vehicle.create');
    Route::post('/vehicle/store', [VehicleController::class, 'store'])->name('vehicle.store');

    // Rental Request Routes
    Route::get('/rental-requests', [RentalRequestController::class, 'index'])->name('rental.index');
    Route::post('/rental-request', [RentalRequestController::class, 'store'])->name('rental.store');
    Route::post('/rental-request/{id}', [RentalRequestController::class, 'update'])->name('rental.update');

    // Payment Methods Routes
    Route::prefix('payment-methods')->name('payment-methods.')->group(function () {
        Route::get('/', [\App\Http\Controllers\PaymentMethodController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\PaymentMethodController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\PaymentMethodController::class, 'store'])->name('store');
        Route::get('/{paymentMethod}', [\App\Http\Controllers\PaymentMethodController::class, 'show'])->name('show');
        Route::get('/{paymentMethod}/edit', [\App\Http\Controllers\PaymentMethodController::class, 'edit'])->name('edit');
        Route::put('/{paymentMethod}', [\App\Http\Controllers\PaymentMethodController::class, 'update'])->name('update');
        Route::post('/{paymentMethod}/set-primary', [\App\Http\Controllers\PaymentMethodController::class, 'setPrimary'])->name('set-primary');
        Route::post('/{paymentMethod}/deactivate', [\App\Http\Controllers\PaymentMethodController::class, 'deactivate'])->name('deactivate');
        Route::post('/{paymentMethod}/activate', [\App\Http\Controllers\PaymentMethodController::class, 'activate'])->name('activate');
        Route::delete('/{paymentMethod}', [\App\Http\Controllers\PaymentMethodController::class, 'destroy'])->name('destroy');
    });

    // Booking History Routes
    Route::prefix('booking-history')->name('booking-history.')->group(function () {
        Route::get('/', [\App\Http\Controllers\BookingHistoryController::class, 'index'])->name('index');
        Route::get('/{booking}', [\App\Http\Controllers\BookingHistoryController::class, 'show'])->name('show');
        Route::post('/{booking}/cancel', [\App\Http\Controllers\BookingHistoryController::class, 'cancel'])->name('cancel');
        Route::post('/{booking}/complete', [\App\Http\Controllers\BookingHistoryController::class, 'complete'])->name('complete');
    });

    // Ratings Routes
    Route::prefix('ratings')->name('ratings.')->group(function () {
        Route::get('/', [\App\Http\Controllers\RatingController::class, 'index'])->name('index');
        Route::get('/{rating}', [\App\Http\Controllers\RatingController::class, 'show'])->name('show');
        Route::get('/booking/{booking}/create', [\App\Http\Controllers\RatingController::class, 'create'])->name('create');
        Route::post('/booking/{booking}', [\App\Http\Controllers\RatingController::class, 'store'])->name('store');
        Route::get('/{rating}/edit', [\App\Http\Controllers\RatingController::class, 'edit'])->name('edit');
        Route::put('/{rating}', [\App\Http\Controllers\RatingController::class, 'update'])->name('update');
        Route::post('/{rating}/mark-helpful', [\App\Http\Controllers\RatingController::class, 'markHelpful'])->name('mark-helpful');
        Route::post('/{rating}/flag', [\App\Http\Controllers\RatingController::class, 'flag'])->name('flag');
        Route::delete('/{rating}', [\App\Http\Controllers\RatingController::class, 'destroy'])->name('destroy');
    });

    // Provider Earnings Routes
    Route::prefix('earnings')->name('earnings.')->middleware('role:provider')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\ProviderEarningsController::class, 'dashboard'])->name('dashboard');
        Route::get('/transactions', [\App\Http\Controllers\ProviderEarningsController::class, 'transactions'])->name('transactions');
        Route::get('/report', [\App\Http\Controllers\ProviderEarningsController::class, 'report'])->name('report');

        // Payout Routes
        Route::prefix('payouts')->name('payouts.')->group(function () {
            Route::get('/', [\App\Http\Controllers\ProviderEarningsController::class, 'payouts'])->name('index');
            Route::get('/{payout}', [\App\Http\Controllers\ProviderEarningsController::class, 'showPayout'])->name('show');
            Route::post('/request', [\App\Http\Controllers\ProviderEarningsController::class, 'requestPayout'])->name('request');
        });
    });

    // Notifications Routes
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [\App\Http\Controllers\NotificationController::class, 'index'])->name('index');
        Route::get('/unread-count', [\App\Http\Controllers\NotificationController::class, 'unreadCount'])->name('unread-count');
        Route::get('/recent', [\App\Http\Controllers\NotificationController::class, 'recent'])->name('recent');
        Route::post('/{notification}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('mark-read');
        Route::post('/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::post('/{notification}/unread', [\App\Http\Controllers\NotificationController::class, 'markAsUnread'])->name('mark-unread');
        Route::get('/{notification}', [\App\Http\Controllers\NotificationController::class, 'show'])->name('show');
        Route::post('/{notification}/delete', [\App\Http\Controllers\NotificationController::class, 'delete'])->name('delete');
        Route::post('/clear-all', [\App\Http\Controllers\NotificationController::class, 'deleteAll'])->name('delete-all');
        Route::get('/preferences', [\App\Http\Controllers\NotificationController::class, 'preferences'])->name('preferences');
        Route::post('/preferences', [\App\Http\Controllers\NotificationController::class, 'updatePreferences'])->name('update-preferences');
    });

    // In-app Messaging (Feature #14)
    Route::prefix('conversations')->name('conversations.')->group(function () {
        Route::get('/', [ConversationController::class, 'index'])->name('index');
        Route::get('/{conversation}', [ConversationController::class, 'show'])->name('show');
        Route::post('/{conversation}/messages', [ConversationController::class, 'sendMessage'])->name('messages.store');
    });

});

// Public Parking Details (MUST be after /parking/create and other specific routes to avoid shadowing)
Route::get('/parking/{parking}', [ParkingController::class, 'show'])->name('parking.show');

require __DIR__.'/auth.php';

