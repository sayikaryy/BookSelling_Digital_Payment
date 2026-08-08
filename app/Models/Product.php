<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'sku',
        'title',
        'slug',
        'description',
        'author',
        'isbn',
        'format',
        'download_link',
        'image_url',
        'price_amount',
        'currency',
        'stock_physical',
        'stock_reserved',
        'is_active',
        'version',
    ];

    protected $appends = ['image_url_full', 'stock_status'];

    protected $casts = [
        'price_amount' => 'decimal:4',
        'stock_physical' => 'integer',
        'stock_reserved' => 'integer',
        'is_active' => 'boolean',
        'version' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getAvailableStockAttribute(): int
    {
        return max(0, (int) $this->stock_physical - (int) $this->stock_reserved);
    }

    public function getStockStatusAttribute(): string
    {
        $stock = $this->getAvailableStockAttribute();
        if ($stock <= 0) {
            return 'out_of_stock';
        }
        $threshold = (int) Setting::get('low_stock_threshold', 10);
        if ($stock <= $threshold) {
            return 'low_stock';
        }
        return 'in_stock';
    }

    public function getImageUrlFullAttribute(): ?string
    {
        if (!$this->image_url) {
            return null;
        }

        if (str_starts_with($this->image_url, 'http')) {
            return $this->image_url;
        }

        return asset('storage/' . $this->image_url);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(InventoryReservation::class);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock_physical', '>', (int) Setting::get('low_stock_threshold', 10));
    }

    public function scopeLowStock($query)
    {
        $threshold = (int) Setting::get('low_stock_threshold', 10);
        return $query->where('stock_physical', '>', 0)->where('stock_physical', '<=', $threshold);
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('stock_physical', '<=', 0);
    }
}
