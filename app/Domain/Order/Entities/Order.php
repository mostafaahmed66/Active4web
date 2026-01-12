<?php

namespace App\Domain\Order\Entities;

use App\Domain\Order\Enums\OrderStatus;
use App\Domain\Order\Entities\OrderItem;

class Order
{
    public function __construct(
        public int $id,
        public int $userId,
        public OrderStatus $status,
        public array $items = [] 
    ) {}

    public function addItem(OrderItem $item): void
    {
        $this->items[] = $item;
    }

    public function markAsPending(): void
    {
        $this->status = OrderStatus::PENDING;
    }

    public function markAsCompleted(): void
    {
        $this->status = OrderStatus::COMPLETED;
    }
}
