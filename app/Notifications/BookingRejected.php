<?php

namespace App\Notifications;

use App\Models\ParkingRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingRejected extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public ParkingRequest $parkingRequest
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $parking = $this->parkingRequest->parking;

        return (new MailMessage)
            ->subject('Booking Request Declined')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Unfortunately, your parking booking request has been declined.')
            ->line('**Parking:** ' . $parking->title)
            ->line('**Requested Duration:** ' . $this->parkingRequest->start_datetime->format('M d, Y H:i') . ' - ' . $this->parkingRequest->end_datetime->format('M d, Y H:i'))
            ->line('Please try searching for alternative parking options.')
            ->action('Browse Parking', route('parking.browse'))
            ->line('Thank you for using CarPR!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'parking_request_id' => $this->parkingRequest->id,
            'parking_id' => $this->parkingRequest->parking_id,
            'parking_title' => $this->parkingRequest->parking->title,
            'status' => 'rejected',
            'start_datetime' => $this->parkingRequest->start_datetime,
            'end_datetime' => $this->parkingRequest->end_datetime,
        ];
    }
}
