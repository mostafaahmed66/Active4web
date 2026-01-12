<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Order\CreateOrderController;
use App\Http\Controllers\Store\RespondToOrderItemController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function() {
    Route::middleware('role:shopkeeper')->post('/store/order-items/respond', [RespondToOrderItemController::class, '__invoke']);
    Route::middleware('role:customer')->post('/orders', CreateOrderController::class);
    Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

});
