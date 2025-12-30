<?php

namespace App\Console\Commands;

use App\Models\ParkingRequest;
use App\Notifications\UpcomingBookingReminder;
use Illuminate\Console\Command;

class SendUpcomingBookingReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:send-upcoming-bookings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder notifications for bookings starting in the next hour';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for upcoming bookings...');

        // Find bookings starting in the next hour
        $upcomingBookings = ParkingRequest::whereIn('status', ['accepted', 'active'])
            ->whereBetween('start_datetime', [now(), now()->addHour()])
            ->with(['user', 'parking'])
            ->get();

        $sentCount = 0;

        foreach ($upcomingBookings as $booking) {
            // Check if reminder already sent
            $alreadySent = $booking->user->notifications()
                ->where('type', 'App\\Notifications\\UpcomingBookingReminder')
                ->whereJsonContains('data->parking_request_id', $booking->id)
                ->exists();

            if (!$alreadySent) {
                $booking->user->notify(new UpcomingBookingReminder($booking));
                $sentCount++;
                $this->info("Sent reminder for booking #{$booking->id} to {$booking->user->email}");
            }
        }

        $this->info("Total reminders sent: {$sentCount}");
        $this->info("Total upcoming bookings checked: {$upcomingBookings->count()}");

        return Command::SUCCESS;
    }
}
