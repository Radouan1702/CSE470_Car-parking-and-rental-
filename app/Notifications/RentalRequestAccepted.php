<?php

namespace App\Notifications;

use App\Models\RentalRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RentalRequestAccepted extends Notification
{
    use Queueable;

    protected $rentalRequest;

    public function __construct(RentalRequest $rentalRequest)
    {
        $this->rentalRequest = $rentalRequest;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Rental Request Accepted')
            ->line('Great news! Your rental request has been accepted.')
            ->line('Vehicle: ' . $this->rentalRequest->vehicle->title)
            ->line('Duration: ' . $this->rentalRequest->start_datetime->format('M d, Y H:i') . ' - ' . $this->rentalRequest->end_datetime->format('M d, Y H:i'))
            ->line('Estimated Fare: ৳' . number_format((float) $this->rentalRequest->estimated_fare, 2))
            ->action('View Details', route('rentals.show', $this->rentalRequest))
            ->line('Thank you for choosing our service!');
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'rental_accepted',
            'rental_request_id' => $this->rentalRequest->id,
            'vehicle_title' => $this->rentalRequest->vehicle->title,
            'message' => 'Your rental request has been accepted',
        ];
    }
}
