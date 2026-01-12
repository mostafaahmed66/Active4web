<?php

namespace App\Domain\Order\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case READY   = 'ready';
    case PARTIAL = 'partial';

    public function isFinal(): bool
    {
        return in_array($this, [
            self::READY,
            self::PARTIAL,
        ]);
    }
}
