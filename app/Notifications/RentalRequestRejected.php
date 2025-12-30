<?php

namespace App\Notifications;

use App\Models\RentalRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RentalRequestRejected extends Notification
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
            ->subject('Rental Request Update')
            ->line('Unfortunately, your rental request has been declined.')
            ->line('Vehicle: ' . $this->rentalRequest->vehicle->title)
            ->line('Provider Notes: ' . ($this->rentalRequest->provider_notes ?? 'No additional notes provided'))
            ->action('Browse Other Vehicles', route('vehicles.browse'))
            ->line('Thank you for your interest!');
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'rental_rejected',
            'rental_request_id' => $this->rentalRequest->id,
            'vehicle_title' => $this->rentalRequest->vehicle->title,
            'message' => 'Your rental request has been declined',
        ];
    }
}
