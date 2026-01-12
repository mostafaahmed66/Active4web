<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Application\Order\UseCases\CreateOrderUseCase;

class CreateOrderController extends Controller
{
    public function __construct(private CreateOrderUseCase $useCase) {}

    public function __invoke(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.store_id' => 'required|exists:stores,id',
            'items.*.product_name' => 'required|string|max:255',
        ]);

        $order = $this->useCase->execute(
            $request->user()->id,
            $request->input('items')
        );

        return response()->json([
            'message' => 'Order created successfully',
            'order_id' => $order->id
        ], 201);
    }
}
