<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = ['new', 'packed', 'shipped', 'delivered', 'cancelled'];

    protected $fillable = [
        'public_id',
        'store_id',
        'customer_name',
        'customer_phone',
        'customer_address',
        'notes',
        'total',
        'status',
        'payment_status',
        'payment_method',
    ];

    protected $casts = [
        'total' => 'decimal:2',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}