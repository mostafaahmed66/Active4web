<?php

namespace App\Domain\Order\Services;

use App\Models\Order;
use App\Domain\Order\Enums\OrderStatus;
use App\Domain\Order\Enums\OrderItemStatus;
use Illuminate\Support\Facades\Mail;
use App\Infrastructure\Persistence\Mail\OrderReadyMail;
use App\Infrastructure\Persistence\Mail\OrderPartialMail;

class OrderStatusResolver
{
    public function resolve(Order $order): void
    {
        if ($order->status->isFinal()) {
            return;
        }

        $items = $order->items;

        if ($items->contains(fn ($item) => $item->status === OrderItemStatus::PENDING)) {
            return;
        }

        if ($items->every(fn ($item) => $item->status === OrderItemStatus::ACCEPTED)) {
            $order->markReady();

            Mail::to($order->user->email)
                ->send(new OrderReadyMail($order));

            return;
        }

        $order->markPartial();

        Mail::to($order->user->email)
            ->send(new OrderPartialMail($order));
    }
}
