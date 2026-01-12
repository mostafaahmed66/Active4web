<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\OrderItem;
use App\Models\Order;
use App\Models\Store;
use App\Domain\Order\Enums\OrderItemStatus;

class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'store_id' => Store::factory(),
            'product_name' => $this->faker->word(),
            'status' => OrderItemStatus::PENDING,
        ];
    }
}
