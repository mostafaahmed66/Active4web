<?php

namespace App\Domain\Order\Entities;

use App\Domain\Order\Enums\OrderItemStatus;

class OrderItem
{
    public function __construct(
        public int $id,
        public int $storeId,
        public string $productName,
        public OrderItemStatus $status = OrderItemStatus::PENDING
    ) {}

    public function accept(): void
    {
        $this->status = OrderItemStatus::ACCEPTED;
    }

    public function reject(): void
    {
        $this->status = OrderItemStatus::REJECTED;
    }
}
