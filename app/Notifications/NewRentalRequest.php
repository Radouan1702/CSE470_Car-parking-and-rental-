<?php

namespace App\Notifications;

use App\Models\RentalRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewRentalRequest extends Notification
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
            ->subject('New Rental Request')
            ->line('You have received a new rental request for your vehicle.')
            ->line('Vehicle: ' . $this->rentalRequest->vehicle->title)
            ->line('Customer: ' . $this->rentalRequest->user->name)
            ->line('Duration: ' . $this->rentalRequest->start_datetime->format('M d, Y') . ' - ' . $this->rentalRequest->end_datetime->format('M d, Y'))
            ->line('Estimated Fare: ৳' . number_format((float) $this->rentalRequest->estimated_fare, 2))
            ->action('View Request', route('provider.rental-requests.index'))
            ->line('Thank you for using our platform!');
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'rental_request',
            'rental_request_id' => $this->rentalRequest->id,
            'vehicle_id' => $this->rentalRequest->vehicle_id,
            'user_name' => $this->rentalRequest->user->name,
            'message' => 'New rental request for ' . $this->rentalRequest->vehicle->title,
        ];
    }
}
