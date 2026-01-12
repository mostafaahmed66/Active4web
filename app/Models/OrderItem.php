<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domain\Order\Enums\OrderItemStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id',
        'store_id',
        'product_name',
        'status',
    ];

    protected $casts = [
        'status' => OrderItemStatus::class,
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }


    public function accept(): void
    {
        $this->update(['status' => OrderItemStatus::ACCEPTED]);
    }

    public function reject(): void
    {
        $this->update(['status' => OrderItemStatus::REJECTED]);
    }

    public function isAccepted(): bool
    {
        return $this->status === OrderItemStatus::ACCEPTED;
    }

    public function isRejected(): bool
    {
        return $this->status === OrderItemStatus::REJECTED;
    }
}
