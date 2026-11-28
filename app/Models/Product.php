<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'name',
        'description',
        'price',
        'image_path',
        'in_stock',
    ];

    protected $casts = [
        'price'    => 'decimal:2',
        'in_stock' => 'boolean',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn() => $this->image_path ? asset('storage/' . $this->image_path) : null);
    }
}
