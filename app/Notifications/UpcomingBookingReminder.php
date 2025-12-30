<?php

namespace App\Notifications;

use App\Models\ParkingRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UpcomingBookingReminder extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public ParkingRequest $parkingRequest
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $hoursUntil = now()->diffInHours($this->parkingRequest->start_datetime);

        return (new MailMessage)
            ->subject('Reminder: Your Booking Starts in ' . $hoursUntil . ' Hour(s)')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('This is a reminder that your parking booking is coming up soon.')
            ->line('**Parking:** ' . $this->parkingRequest->parking->title)
            ->line('**Address:** ' . $this->parkingRequest->parking->full_address)
            ->line('**Start Time:** ' . $this->parkingRequest->start_datetime->format('M d, Y H:i'))
            ->line('**Car Type:** ' . ucfirst($this->parkingRequest->car_type))
            ->action('View Booking', url('/bookings/' . $this->parkingRequest->id))
            ->line('See you soon!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'booking_reminder',
            'parking_request_id' => $this->parkingRequest->id,
            'parking_title' => $this->parkingRequest->parking->title,
            'parking_address' => $this->parkingRequest->parking->full_address,
            'start_datetime' => $this->parkingRequest->start_datetime,
            'hours_until' => now()->diffInHours($this->parkingRequest->start_datetime),
        ];
    }
}
