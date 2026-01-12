<?php

namespace App\Infrastructure\Persistence\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;

class OrderReadyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function build()
    {
        $items = $this->order->items;

        return $this->subject("Your Order #{$this->order->id} is Ready")
                    ->view('emails.order_ready')
                    ->with([
                        'order' => $this->order,
                        'items' => $items,
                    ]);
    }
}
