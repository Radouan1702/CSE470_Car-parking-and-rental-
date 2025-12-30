# Feature #21: Notification System

## Overview
A comprehensive notification system that sends real-time email and database notifications for key events in the CarPR platform. Users receive timely updates about bookings, payments, and other important activities.

## Features Implemented

### 1. Email Notifications
- **Delivery Method**: Laravel Mail with queue support
- **Configuration**: `.env` mail settings (SMTP, Mailgun, etc.)
- **Queue Processing**: All notifications implement `ShouldQueue` for async delivery

### 2. Database Notifications
- **Storage**: Laravel's built-in `notifications` table
- **Real-time Updates**: Notifications stored immediately for instant viewing
- **Unread Tracking**: Automatic tracking of read/unread status

### 3. Notification Types

#### For Customers
1. **Booking Accepted** (Existing)
   - Triggered: When provider accepts booking request
   - Content: Confirmation with parking details, dates, pricing
   - Channels: Email + Database

2. **Booking Rejected** (Existing)
   - Triggered: When provider rejects booking request
   - Content: Rejection notice with optional reason
   - Channels: Email + Database

3. **Booking Completed** (New)
   - Triggered: When provider completes booking and charges payment
   - Content: Receipt with payment details, amount, status
   - Channels: Email + Database (Queued)

4. **Upcoming Booking Reminder** (New)
   - Triggered: Hourly scheduler checks bookings starting within 1 hour
   - Content: Reminder with parking address, start time, car details
   - Channels: Email + Database (Queued)

#### For Providers
1. **New Booking Request** (Existing)
   - Triggered: When customer creates new booking
   - Content: Booking details, customer info, requested dates
   - Channels: Email + Database

2. **Payout Processed** (New)
   - Triggered: When admin approves/rejects payout request
   - Content: Payout status, amount, notes
   - Channels: Email + Database (Queued)

### 4. Notification Management UI

#### Notification List Page
- **URL**: `/notifications`
- **Features**:
  - Displays all notifications with pagination (20 per page)
  - Shows unread count in header
  - Visual distinction for unread notifications (highlighted background)
  - Color-coded icons based on notification type
  - Mark individual notification as read
  - Mark all notifications as read
  - Delete individual notifications
  - Shows timestamps with human-readable format (e.g., "2 hours ago")

#### Navbar Notification Bell
- **Location**: Top navigation bar (next to user menu)
- **Features**:
  - Bell icon with unread count badge
  - Badge shows "9+" for 10+ unread notifications
  - Direct link to notifications page
  - Badge styled with red background for visibility

### 5. Scheduler Configuration

#### Upcoming Booking Reminders
- **Command**: `reminders:send-upcoming-bookings`
- **Schedule**: Runs hourly
- **Logic**:
  - Finds bookings with status 'accepted' or 'active'
  - Filters bookings starting between now and 1 hour from now
  - Checks if reminder already sent (prevents duplicates)
  - Sends notification to booking user
  - Logs results to console

#### Running the Scheduler
Laravel scheduler requires a cron entry or Windows Task Scheduler:

**Windows (Task Scheduler)**:
```
Program: C:\xampp\php\php.exe
Arguments: D:\470 project\CSE470_Car-parking-and-rental--main\CSE470_Car-parking-and-rental--main\artisan schedule:run
Start in: D:\470 project\CSE470_Car-parking-and-rental--main\CSE470_Car-parking-and-rental--main
Trigger: Every 1 minute
```

**Linux (Crontab)**:
```bash
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

**Manual Testing**:
```bash
php artisan reminders:send-upcoming-bookings
```

## File Structure

### Notification Classes
- `app/Notifications/BookingAccepted.php` ✅ (Existing)
- `app/Notifications/BookingRejected.php` ✅ (Existing)
- `app/Notifications/NewBookingRequest.php` ✅ (Existing)
- `app/Notifications/BookingCompletedNotification.php` ✅ (New)
- `app/Notifications/UpcomingBookingReminder.php` ✅ (New)
- `app/Notifications/PayoutProcessed.php` ✅ (New)

### Controllers
- `app/Http/Controllers/NotificationController.php` ✅
  - `index()` - Display notification list
  - `markAsRead($id)` - Mark single notification as read
  - `markAllAsRead()` - Mark all user's notifications as read
  - `destroy($id)` - Delete single notification

### Views
- `resources/views/notifications/index.blade.php` ✅
  - Notification list with filtering
  - Read/unread styling
  - Action buttons

### Routes
```php
Route::prefix('notifications')->name('notifications.')->middleware('auth')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('read');
    Route::post('/read-all', [NotificationController::class, 'markAllAsRead'])->name('read-all');
    Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');
});
```

### Commands
- `app/Console/Commands/SendUpcomingBookingReminders.php` ✅
- `routes/console.php` - Scheduler configuration ✅

### Layout Updates
- `resources/views/layouts/carbook.blade.php` - Notification bell added ✅

## Database Schema

### Notifications Table (Built-in Laravel)
```sql
CREATE TABLE notifications (
    id CHAR(36) PRIMARY KEY,
    type VARCHAR(255) NOT NULL,
    notifiable_type VARCHAR(255) NOT NULL,
    notifiable_id BIGINT UNSIGNED NOT NULL,
    data TEXT NOT NULL, -- JSON
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX(notifiable_type, notifiable_id)
);
```

## Integration Points

### Booking Flow
1. **Customer Creates Booking** → NewBookingRequest to provider ✅
2. **Provider Accepts** → BookingAccepted to customer ✅
3. **Provider Rejects** → BookingRejected to customer ✅
4. **Provider Completes & Charges** → BookingCompletedNotification to customer ✅
5. **1 Hour Before Start** → UpcomingBookingReminder to customer ✅

### Payout Flow
1. **Admin Approves/Rejects Payout** → PayoutProcessed to provider ⚠️
   - *Note: Admin payout management UI not yet implemented*
   - *Notification class is ready for integration*

## Testing Guide

### 1. Test Booking Completed Notification
```bash
# Scenario: Provider completes a booking
1. Login as provider
2. Go to "Booking Requests" → View accepted booking
3. Click "Complete & Charge" button
4. Check customer's email for receipt
5. Login as customer → Click notification bell → See "Booking Completed" notification
```

### 2. Test Upcoming Booking Reminder
```bash
# Manual test
php artisan reminders:send-upcoming-bookings

# Automated test - create booking starting in 30 minutes
1. Create booking with start_datetime = now()->addMinutes(30)
2. Wait for hourly scheduler OR run command manually
3. Check customer's email and notification bell
```

### 3. Test Notification List
```bash
# Scenario: View and manage notifications
1. Login as any user
2. Click notification bell icon
3. Verify unread count badge
4. Click bell → Navigate to /notifications
5. Test "Mark as Read" for individual notification
6. Test "Mark All as Read" button
7. Test delete notification
```

### 4. Test Email Delivery
```bash
# Configure .env for testing
MAIL_MAILER=log
# or
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password

# Check emails
storage/logs/laravel.log  # If using log driver
```

### 5. Database Verification
```sql
-- Check notifications table
SELECT * FROM notifications ORDER BY created_at DESC LIMIT 10;

-- Check unread notifications for user
SELECT COUNT(*) FROM notifications 
WHERE notifiable_id = 1 AND read_at IS NULL;

-- Check notification types
SELECT type, COUNT(*) FROM notifications 
GROUP BY type;
```

## Configuration

### Email Settings (.env)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@carpr.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Queue Settings (.env)
```env
QUEUE_CONNECTION=database
# or
QUEUE_CONNECTION=redis
```

### Running Queue Workers
```bash
# Start queue worker (processes queued notifications)
php artisan queue:work

# For development (auto-reload on code changes)
php artisan queue:work --timeout=60

# For production (supervisor recommended)
php artisan queue:work --tries=3 --timeout=60
```

## Troubleshooting

### Notifications Not Sending
1. **Check queue worker is running**
   ```bash
   php artisan queue:work
   ```

2. **Check failed jobs**
   ```bash
   php artisan queue:failed
   php artisan queue:retry all
   ```

3. **Check mail configuration**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

### Reminder Command Not Running
1. **Test command manually**
   ```bash
   php artisan reminders:send-upcoming-bookings
   ```

2. **Check scheduler is configured**
   - Windows: Task Scheduler running `schedule:run` every minute
   - Linux: Cron job configured

3. **Verify bookings exist**
   ```sql
   SELECT * FROM parking_requests 
   WHERE status IN ('accepted', 'active')
   AND start_datetime BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 1 HOUR);
   ```

### Unread Count Not Updating
1. **Clear cache**
   ```bash
   php artisan view:clear
   php artisan cache:clear
   ```

2. **Verify notifications table**
   ```sql
   SELECT * FROM notifications WHERE notifiable_id = [user_id] AND read_at IS NULL;
   ```

## Future Enhancements

### Phase 2 Features
1. **Real-time Push Notifications**
   - Install Laravel Echo + Pusher
   - Add broadcasting channel to notifications
   - Live navbar bell updates without refresh

2. **Admin Payout Management**
   - Create admin interface for payout approvals
   - Integrate PayoutProcessed notification

3. **Notification Preferences**
   - User settings to enable/disable notification types
   - Choose email vs database vs both

4. **SMS Notifications**
   - Add SMS channel via Twilio
   - Send critical notifications via text

5. **Notification Grouping**
   - Group similar notifications (e.g., "3 new bookings")
   - Collapse/expand notification threads

6. **Push to Mobile App**
   - FCM (Firebase Cloud Messaging) integration
   - Native mobile push notifications

## API Reference

### NotificationController Methods

#### `index()`
Returns paginated list of user's notifications
- **URL**: GET `/notifications`
- **Auth**: Required
- **Response**: View with `$notifications` (paginated) and `$unreadCount`

#### `markAsRead($id)`
Marks specific notification as read
- **URL**: POST `/notifications/{id}/read`
- **Auth**: Required
- **Validation**: Notification must belong to authenticated user
- **Response**: Redirect back with success message

#### `markAllAsRead()`
Marks all unread notifications as read
- **URL**: POST `/notifications/read-all`
- **Auth**: Required
- **Response**: Redirect back with success message

#### `destroy($id)`
Deletes specific notification
- **URL**: DELETE `/notifications/{id}`
- **Auth**: Required
- **Validation**: Notification must belong to authenticated user
- **Response**: Redirect back with success message

## Summary

Feature #21 provides a complete notification system with:
- ✅ 6 notification types covering all key events
- ✅ Email + Database dual-channel delivery
- ✅ Queue support for async processing
- ✅ Notification management UI with list/read/delete
- ✅ Navbar bell with unread count badge
- ✅ Automated hourly reminders for upcoming bookings
- ✅ Scheduler configuration for automated tasks
- ⚠️ Payout notification ready (awaiting admin UI)

The system is fully functional and ready for production use. Users receive timely updates via email and can manage notifications through the web interface. The scheduler ensures customers are reminded before their bookings start.
