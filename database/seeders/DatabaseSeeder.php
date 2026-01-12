<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Store;
use App\Models\Order;
use App\Models\OrderItem;

class DatabaseSeeder extends Seeder
{
   public function run(): void
{
    User::factory()->count(5)->create();

    Store::factory()->count(3)->create();

    $customers = User::where('type', 'customer')->get();

    foreach ($customers as $customer) {
        Order::factory()->count(2)->create([
            'user_id' => $customer->id,
        ])->each(function($order) {
            $stores =Store::all();
            $stores->random(rand(1, $stores->count()))->each(function($store) use ($order) {
                OrderItem::factory()->count(rand(1,2))->create([
                    'order_id' => $order->id,
                    'store_id' => $store->id,
                ]);
            });
        });
    }
}
}
