<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'order_id', 'product_id', 'product_sku_snapshot', 'product_name_snapshot',
        'unit_price', 'quantity', 'total_price', 'created_at',
    ];

    protected $casts = [
        'unit_price' => 'decimal:4',
        'quantity' => 'integer',
        'total_price' => 'decimal:4',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
