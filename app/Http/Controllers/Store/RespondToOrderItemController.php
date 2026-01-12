<?php

namespace App\Http\Controllers\Store;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Application\Order\UseCases\RespondToOrderItemUseCase;

class RespondToOrderItemController extends Controller
{
    public function __construct(private RespondToOrderItemUseCase $useCase) {}

   public function __invoke(Request $request)
{
    $request->validate([
        'responses' => 'required|array',
        'responses.*.order_item_id' => 'required|integer|exists:order_items,id',
        'responses.*.decision' => 'required|in:accepted,rejected',
    ]);

    $store = $request->user()->store;

    if (!$store) {
        return response()->json([
            'message' => 'User has no store assigned'
        ], 403);
    }

    $result = $this->useCase->execute(
        $request->input('responses'),
        $store->id
    );

    return response()->json([
        'message' => $result['message']
    ], $result['code']);
}

}
