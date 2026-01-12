<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Models\Order;
use App\Models\OrderItem;
use App\Domain\Order\Repositories\OrderRepositoryInterface;

class OrderRepository implements OrderRepositoryInterface
{
    public function save(Order $order): Order
    {
        $order->save();
        return $order;
    }

    public function findById(int $id): ?Order
    {
        return Order::with('items')->find($id);
    }

    public function all(): iterable
    {
        return Order::all();
    }
    public function findOrderItemById(int $id): ?OrderItem
    {
        return OrderItem::find($id);
    }
    public function findItemsByStoreAndOrder(int $storeId, int $orderId)
{
    return OrderItem::where('store_id', $storeId)
                    ->where('order_id', $orderId)
                    ->get();
}

}
