<?php

namespace App\Models;

use App\Models\User;
use App\Domain\Order\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'status',
    ];

    protected $casts = [
        'status' => OrderStatus::class,
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
    public function user()
{
    return $this->belongsTo(User::class);
}


    public function markReady(): void
    {
        $this->update(['status' => OrderStatus::READY]);
    }

    public function markPartial(): void
    {
        $this->update(['status' => OrderStatus::PARTIAL]);
    }
}
