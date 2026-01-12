<?php

namespace App\Application\Order\UseCases;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Domain\Order\Enums\OrderStatus;
use App\Domain\Order\Enums\OrderItemStatus;
use App\Infrastructure\Persistence\Mail\StoreOrderMail;
use App\Domain\Order\Repositories\OrderRepositoryInterface;
use App\Domain\Store\Repositories\StoreRepositoryInterface;

class CreateOrderUseCase
{
    public function __construct(
        private OrderRepositoryInterface $orders,
        private StoreRepositoryInterface $stores
    ) {}

    public function execute(int $userId, array $items): Order
    {
        return DB::transaction(function () use ($userId, $items) {

            $order = $this->orders->save(Order::make([
                'user_id' => $userId,
                'status'  => OrderStatus::PENDING,
            ]));

            $groupedByStore = collect($items)->groupBy('store_id');

            foreach ($groupedByStore as $storeId => $storeItems) {

    $store = $this->stores->findById($storeId);

    $createdItems = collect();

    foreach ($storeItems as $item) {
        $orderItem = OrderItem::create([
            'order_id'     => $order->id,
            'store_id'     => $storeId,
            'product_name' => $item['product_name'],
            'status'       => OrderItemStatus::PENDING,
        ]);

        $createdItems->push($orderItem);
    }

    Mail::to($store->user->email)
        ->send(new StoreOrderMail($order, $store, $createdItems));
}

            return $order;
        });
    }
}
