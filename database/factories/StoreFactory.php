<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class StoreFactory extends Factory
{
    protected $model = Store::class;

    public function definition(): array
    {
       $shopkeeper = User::where('type', 'shopkeeper')->first();

Store::create([
    'user_id' => $shopkeeper->id,
    'name' => 'Ali Store',
        ]);
    }
}
