<?php

namespace App\Notifications;

use App\Models\ParkingRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewBookingRequest extends Notification implements ShouldQueue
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
        $user = $this->parkingRequest->user;

        return (new MailMessage)
            ->subject('New Parking Booking Request')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('You have received a new booking request for your parking space.')
            ->line('**Parking:** ' . $parking->title)
            ->line('**Customer:** ' . $user->name)
            ->line('**Car Type:** ' . ucfirst($this->parkingRequest->car_type))
            ->line('**Duration:** ' . $this->parkingRequest->start_datetime->format('M d, Y H:i') . ' - ' . $this->parkingRequest->end_datetime->format('M d, Y H:i'))
            ->line('**Total Fare:** TK ' . number_format($this->parkingRequest->total_fare, 2))
            ->action('View Request', route('parking.requests', $parking->id))
            ->line('Please review and respond to this request.');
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
            'customer_name' => $this->parkingRequest->user->name,
            'car_type' => $this->parkingRequest->car_type,
            'start_datetime' => $this->parkingRequest->start_datetime,
            'end_datetime' => $this->parkingRequest->end_datetime,
            'total_fare' => $this->parkingRequest->total_fare,
        ];
    }
}
