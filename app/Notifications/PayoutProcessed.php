<?php

namespace App\Notifications;

use App\Models\PayoutRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PayoutProcessed extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public PayoutRequest $payoutRequest
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $status = $this->payoutRequest->status;
        $subject = $status === 'approved' ? 'Payout Approved' : 'Payout Request Update';

        $message = (new MailMessage)
            ->subject($subject)
            ->greeting('Hello ' . $notifiable->name . '!');

        if ($status === 'approved') {
            $message->line('Your payout request has been approved!')
                ->line('**Amount:** $' . number_format((float) $this->payoutRequest->amount, 2))
                ->line('**Status:** Approved')
                ->line('The funds will be transferred to your account within 3-5 business days.');
        } else {
            $message->line('Your payout request status has been updated.')
                ->line('**Amount:** $' . number_format((float) $this->payoutRequest->amount, 2))
                ->line('**Status:** ' . ucfirst($status));
            
            if ($this->payoutRequest->notes) {
                $message->line('**Note:** ' . $this->payoutRequest->notes);
            }
        }

        return $message->action('View Earnings', url('/provider/earnings'))
            ->line('Thank you for partnering with CarPR!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'payout_processed',
            'payout_request_id' => $this->payoutRequest->id,
            'amount' => $this->payoutRequest->amount,
            'status' => $this->payoutRequest->status,
            'notes' => $this->payoutRequest->notes,
        ];
    }
}
