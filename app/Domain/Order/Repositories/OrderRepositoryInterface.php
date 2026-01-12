<?php

namespace App\Domain\Order\Repositories;

use App\Models\Order;
use App\Models\OrderItem;

interface OrderRepositoryInterface
{
    public function save(Order $order): Order;

    public function findById(int $id): ?Order;

    public function all(): iterable;
     public function findOrderItemById(int $id): ?OrderItem;
    public function findItemsByStoreAndOrder(int $storeId, int $orderId);



}
