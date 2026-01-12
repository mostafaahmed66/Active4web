<?php

namespace App\Infrastructure\Persistence\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;
use App\Models\Store;

class StoreOrderMail extends Mailable
{
    use Queueable, SerializesModels;
public function __construct(
    public Order $order,
    public Store $store,
    public $items
) {}


   public function build()
{
    return $this->subject("New Order #{$this->order->id}")
        ->view('emails.store_order')
        ->with([
            'order' => $this->order,
            'store' => $this->store,
            'items' => $this->items,
        ]);
}

}
