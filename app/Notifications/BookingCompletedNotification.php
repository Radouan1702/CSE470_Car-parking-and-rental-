<?php

namespace App\Notifications;

use App\Models\ParkingRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingCompletedNotification extends Notification implements ShouldQueue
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
        return (new MailMessage)
            ->subject('Booking Completed & Payment Processed')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your parking booking has been completed.')
            ->line('**Parking:** ' . $this->parkingRequest->parking->title)
            ->line('**Total Amount:** $' . number_format((float) $this->parkingRequest->total_fare, 2))
            ->line('**Payment Status:** ' . ucfirst($this->parkingRequest->payment_status))
            ->action('View Receipt', url('/bookings/' . $this->parkingRequest->id))
            ->line('Thank you for using CarPR!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'booking_completed',
            'parking_request_id' => $this->parkingRequest->id,
            'parking_title' => $this->parkingRequest->parking->title,
            'total_fare' => $this->parkingRequest->total_fare,
            'payment_status' => $this->parkingRequest->payment_status,
        ];
    }
}
