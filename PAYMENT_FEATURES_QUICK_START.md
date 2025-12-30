# Quick Start Guide - Payment & Platform Features

## Feature Access URLs

### For Regular Users

**Payment Methods Management**
```
GET /payment-methods              - View all payment methods
GET /payment-methods/create       - Add new payment method
POST /payment-methods             - Save payment method
POST /payment-methods/{id}/set-primary - Set as default
```

**Booking History**
```
GET /booking-history              - View all bookings
GET /booking-history/{booking}    - View booking details
POST /booking-history/{booking}/cancel - Cancel booking
POST /booking-history/{booking}/complete - Mark complete
```

**Ratings & Reviews**
```
GET /ratings                      - View ratings given
GET /ratings/booking/{booking}/create - Leave rating
POST /ratings/booking/{booking}   - Submit rating
POST /ratings/{rating}/mark-helpful - Mark as helpful
POST /ratings/{rating}/flag       - Report inappropriate rating
```

**Notifications**
```
GET /notifications                - View all notifications
GET /notifications/{notification} - View notification details
POST /notifications/{id}/read     - Mark as read
POST /notifications/mark-all-read - Mark all as read
POST /notifications/{id}/delete   - Delete notification
```

### For Providers

**Earnings Dashboard**
```
GET /earnings/dashboard           - Main earnings dashboard
GET /earnings/transactions        - View transaction history
GET /earnings/report              - Analytics & reports
GET /earnings/payouts             - View payout requests
POST /earnings/payouts/request    - Request new payout
```

---

## Database Tables Overview

### payment_methods
Stores user payment information for bookings and transactions.

**Key Fields:**
- `type` - 'credit_card', 'debit_card', 'mobile_banking', 'bank_transfer', 'wallet'
- `is_primary` - Default payment method flag
- `is_active` - Active/Inactive status
- `last_used_at` - Timestamp of last use

**Usage:**
```php
// Get user's payment methods
$methods = auth()->user()->paymentMethods;

// Get primary method
$primary = auth()->user()->primaryPaymentMethod();

// Set as primary
$method->setAsPrimary();

// Check if expired (cards only)
if ($method->isExpired()) { ... }
```

### transactions
Records all financial transactions between users and providers.

**Key Fields:**
- `transaction_id` - Unique transaction identifier
- `type` - 'booking', 'refund', 'adjustment', 'cancellation'
- `status` - 'pending', 'processing', 'completed', 'failed', 'refunded', 'cancelled'
- `amount` - Total amount charged
- `platform_fee` - System commission taken
- `provider_amount` - Amount paid to provider
- `payment_gateway` - 'stripe', 'paypal', etc.

**Usage:**
```php
// Create transaction
Transaction::create([
    'transaction_id' => 'TXN-' . uniqid(),
    'user_id' => $user->id,
    'provider_id' => $provider->id,
    'booking_id' => $booking->id,
    'amount' => $booking->total_fare,
    'provider_amount' => $booking->total_fare * 0.9,
    'platform_fee' => $booking->total_fare * 0.1,
    'status' => 'pending'
]);

// Mark as completed
$transaction->markAsCompleted();

// Process refund
$transaction->processRefund($refund_amount);
```

### ratings
User reviews and ratings for both providers and other users.

**Key Fields:**
- `reviewer_id` - User leaving the rating
- `reviewee_id` - User receiving the rating
- `booking_id` - Associated booking
- `type` - 'provider' or 'user'
- `overall_rating` - 1-5 decimal value
- `is_helpful` - Community helpful flag
- `is_flagged` - Inappropriate content flag

**Usage:**
```php
// Create rating
$rating = Rating::create([
    'reviewer_id' => auth()->id(),
    'reviewee_id' => $target_user_id,
    'booking_id' => $booking->id,
    'type' => 'provider',
    'overall_rating' => 4.5,
    'review_text' => 'Great service!',
    'communication' => 5,
    'punctuality' => 4
]);

// Get user's received ratings
$ratings = $user->ratingsReceived();

// Get average rating
$average = $user->ratingsReceived()->avg('overall_rating');
```

### payouts
Provider payment requests and payout history.

**Key Fields:**
- `payout_id` - Unique payout identifier
- `provider_id` - Provider requesting payout
- `amount` - Payout amount
- `status` - 'pending', 'approved', 'processing', 'completed', 'failed', 'cancelled'
- `payout_method` - 'bank_transfer', 'wallet', 'check'
- `requested_at`, `approved_at`, `processed_at`, `completed_at` - Timeline

**Usage:**
```php
// Request payout
$payout = Payout::create([
    'payout_id' => 'PAYOUT-' . time(),
    'provider_id' => $provider->id,
    'user_id' => auth()->id(),
    'amount' => $request->amount,
    'payout_method' => 'bank_transfer',
    'bank_name' => $request->bank_name,
    'account_number' => $request->account_number,
    'requested_at' => now()
]);

// Admin approves
$payout->approve('Approved for processing');

// Mark as processing
$payout->process();

// Mark as completed
$payout->complete();
```

### notifications
In-app, email, and push notifications system.

**Key Fields:**
- `notification_id` - Unique identifier
- `type` - 'booking_accepted', 'payment_completed', 'payout_approved', 'rating_received', etc.
- `priority` - 'low', 'normal', 'high', 'urgent'
- `is_read` - Read status
- `send_email`, `send_push`, `send_sms` - Delivery channel flags
- `action_url` - Where to navigate on click
- `icon` - Font Awesome icon class
- `color` - Bootstrap color class

**Usage:**
```php
// Create notification
Notification::createNotification(
    $user->id,
    'payment_completed',
    'Payment Successful!',
    'Your payment of $50 has been processed.',
    [
        'icon' => 'fas fa-check-circle',
        'color' => 'success',
        'action_url' => route('transactions.show', $transaction),
        'action_label' => 'View Receipt'
    ]
);

// Get unread count
$unread = auth()->user()->unreadNotifications()->count();

// Mark as read
$notification->markAsRead();

// Get user's notifications
$notifications = auth()->user()->notifications()->paginate(20);
```

---

## Key Features at a Glance

### Payment Methods
- ✅ Save credit/debit cards
- ✅ Mobile banking (bKash, Nagad, Rocket)
- ✅ Bank transfer details
- ✅ Set primary payment method
- ✅ Activate/deactivate methods
- ✅ Track last used time

### Booking History
- ✅ View all bookings
- ✅ Filter by status (upcoming, completed, cancelled)
- ✅ Search bookings
- ✅ Cancel bookings (before check-in)
- ✅ Mark as completed
- ✅ Leave ratings after completion

### Dual Ratings
- ✅ Users rate providers/spaces
- ✅ Providers rate users
- ✅ Detailed rating criteria
- ✅ Review text with tags
- ✅ Mark helpful ratings
- ✅ Flag inappropriate content
- ✅ Average rating calculation

### Transaction Processing
- ✅ Secure payment recording
- ✅ Automatic platform fee calculation
- ✅ Separate user/provider amounts
- ✅ Refund processing
- ✅ Payment gateway integration ready
- ✅ Transaction history tracking

### Provider Earnings
- ✅ Dashboard with key metrics
- ✅ Total earned tracking
- ✅ Pending balance calculation
- ✅ Monthly earnings view
- ✅ Average rating display
- ✅ Payout request management
- ✅ Transaction analytics
- ✅ Earnings reports

### Notifications
- ✅ In-app notifications
- ✅ Email notifications ready
- ✅ Push notifications ready
- ✅ SMS ready (optional)
- ✅ Priority levels
- ✅ Read/unread tracking
- ✅ Quick action buttons
- ✅ Notification preferences

---

## Common Development Tasks

### Add New Notification Type
```php
// In NotificationController or Listener:
Notification::createNotification(
    $user_id,
    'new_type',  // Unique type name
    'Title Here',
    'Message here',
    [
        'icon' => 'fas fa-icon-name',
        'color' => 'primary', // Bootstrap color
        'action_url' => route('some.route'),
        'action_label' => 'Click Here'
    ]
);
```

### Calculate Provider Earnings
```php
$provider = auth()->user()->provider;

$total = Transaction::where('provider_id', $provider->id)
    ->where('status', 'completed')
    ->sum('provider_amount');

$monthly = Transaction::where('provider_id', $provider->id)
    ->where('status', 'completed')
    ->whereMonth('completed_at', now()->month)
    ->sum('provider_amount');

$pending = Transaction::where('provider_id', $provider->id)
    ->where('status', 'completed')
    ->sum('provider_amount')
    ->minus(
        Payout::where('provider_id', $provider->id)
            ->whereIn('status', ['completed', 'approved', 'processing'])
            ->sum('amount')
    );
```

### Create Rating After Booking
```php
// In controller or scheduled job:
$booking = Booking::find($booking_id);

// Check if completed
if ($booking->is_completed && !$booking->user_rating_id) {
    Rating::create([
        'reviewer_id' => auth()->id(),
        'reviewee_id' => $target_user->id,
        'booking_id' => $booking->id,
        'type' => 'provider',
        'overall_rating' => 4,
        'review_text' => 'Great experience!',
        'communication' => 5
    ]);
    
    // Send notification
    Notification::notifyRatingReceived($rating);
}
```

### Process Payment
```php
// After payment gateway confirmation:
$transaction = Transaction::find($transaction_id);
$transaction->markAsCompleted();

// Send notification to user
Notification::notifyPaymentCompleted($transaction);

// Can now create payout for provider
```

---

## API Endpoints Summary

```
GET    /payment-methods
GET    /payment-methods/create
POST   /payment-methods
GET    /payment-methods/{id}
GET    /payment-methods/{id}/edit
PUT    /payment-methods/{id}
POST   /payment-methods/{id}/set-primary
POST   /payment-methods/{id}/activate
POST   /payment-methods/{id}/deactivate
DELETE /payment-methods/{id}

GET    /booking-history
GET    /booking-history/{id}
POST   /booking-history/{id}/cancel
POST   /booking-history/{id}/complete

GET    /ratings
GET    /ratings/{id}
GET    /ratings/booking/{id}/create
POST   /ratings/booking/{id}
GET    /ratings/{id}/edit
PUT    /ratings/{id}
DELETE /ratings/{id}
POST   /ratings/{id}/mark-helpful
POST   /ratings/{id}/flag

GET    /earnings/dashboard (provider only)
GET    /earnings/transactions (provider only)
GET    /earnings/report (provider only)
GET    /earnings/payouts (provider only)
POST   /earnings/payouts/request (provider only)
GET    /earnings/payouts/{id} (provider only)

GET    /notifications
POST   /notifications/{id}/read
POST   /notifications/mark-all-read
GET    /notifications/{id}
POST   /notifications/{id}/delete
POST   /notifications/clear-all
GET    /notifications/preferences
POST   /notifications/preferences
GET    /notifications/unread-count (AJAX)
GET    /notifications/recent (AJAX)
```

---

## Status Codes Reference

**Payment Methods:**
- `active` - Payment method is active
- `inactive` - Payment method is deactivated

**Bookings:**
- `upcoming` - Future booking
- `completed` - Completed booking
- `cancelled` - Cancelled booking
- `ongoing` - Currently active booking

**Ratings:**
- `1-5 stars` - Overall rating score
- `flagged` - Flagged for review
- `helpful` - Marked as helpful

**Transactions:**
- `pending` - Awaiting payment
- `processing` - Being processed
- `completed` - Successfully completed
- `failed` - Payment failed
- `refunded` - Refund issued
- `cancelled` - Cancelled

**Payouts:**
- `pending` - Awaiting review
- `approved` - Approved for processing
- `processing` - Currently processing
- `completed` - Successfully paid
- `failed` - Payment failed
- `cancelled` - Cancelled

**Notifications:**
- `low` - Low priority
- `normal` - Standard priority
- `high` - High priority
- `urgent` - Critical/urgent

---

## Testing Checklist

- [ ] Add payment method (credit card)
- [ ] Set payment method as primary
- [ ] View booking history
- [ ] Filter bookings by status
- [ ] Leave rating for completed booking
- [ ] View received ratings (if provider)
- [ ] Mark rating as helpful
- [ ] View notifications
- [ ] Mark notification as read
- [ ] View earnings dashboard (if provider)
- [ ] Request payout (if provider)
- [ ] Approve payout (if admin)

---

## Troubleshooting

**Q: Notifications not showing?**
A: Check that user is authenticated and notification user_id matches logged-in user.

**Q: Can't leave rating?**
A: Booking must be marked `is_completed = true` first.

**Q: Payout amount exceeds available balance?**
A: Check pending balance calculation includes only completed transactions minus approved payouts.

**Q: Payment method fields showing error?**
A: Ensure field validation matches payment method type in create view.

**Q: Missing ratings permission?**
A: Both users involved (reviewer and reviewee) must exist in database.

---

**For more details, see:** `PAYMENT_FEATURES_DOCUMENTATION.md`

