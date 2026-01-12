<?php

namespace App\Domain\Order\Enums;

enum OrderItemStatus: string
{
    case PENDING  = 'pending';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';

    public function isAnswered(): bool
    {
        return $this !== self::PENDING;
    }
}
