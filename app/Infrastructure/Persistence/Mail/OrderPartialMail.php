<?php

namespace App\Infrastructure\Persistence\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;

class OrderPartialMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function build()
    {
        $acceptedItems = $this->order->items->where('status', 'accepted');
        $rejectedItems = $this->order->items->where('status', 'rejected');

        return $this->subject("Your Order #{$this->order->id} is Partially Ready")
                    ->view('emails.order_partial')
                    ->with([
                        'order' => $this->order,
                        'acceptedItems' => $acceptedItems,
                        'rejectedItems' => $rejectedItems,
                    ]);
    }
}
