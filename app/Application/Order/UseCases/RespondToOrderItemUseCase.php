<?php

namespace App\Application\Order\UseCases;

use App\Domain\Order\Repositories\OrderRepositoryInterface;
use App\Domain\Order\Services\OrderStatusResolver;
use App\Domain\Order\Enums\OrderItemStatus;
use Illuminate\Auth\Access\AuthorizationException;

class RespondToOrderItemUseCase
{
    public function __construct(
        private OrderStatusResolver $resolver,
        private OrderRepositoryInterface $orders
    ) {}

    public function execute(array $responses, int $storeId): array
    {
        foreach ($responses as $response) {

            $orderItem = $this->orders->findOrderItemById($response['order_item_id']);

            if (!$orderItem) {
                return [
                    'success' => false,
                    'message' => "Order item not found",
                    'code' => 404
                ];
            }

            if ($orderItem->store_id !== $storeId) {
                return [
                    'success' => false,
                    'message' => "Not allowed to respond to this order item",
                    'code' => 403
                ];
            }

            $orderItem->status = $response['decision'] === 'accepted'
                ? OrderItemStatus::ACCEPTED
                : OrderItemStatus::REJECTED;

            $orderItem->save();

            if ($orderItem->order) {
                $this->resolver->resolve($orderItem->order);
            }
        }

        return [
            'success' => true,
            'message' => 'Responses processed successfully',
            'code' => 200
        ];
    }
}

