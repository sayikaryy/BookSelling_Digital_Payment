<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_uuid', 'order_number', 'user_id', 'currency',
        'subtotal_amount', 'tax_amount', 'discount_amount', 'total_amount',
        'status', 'shipping_address_json', 'idempotency_key', 'created_at', 'updated_at'
    ];

    protected $casts = [
        'subtotal_amount' => 'decimal:4',
        'tax_amount' => 'decimal:4',
        'discount_amount' => 'decimal:4',
        'total_amount' => 'decimal:4',
        'shipping_address_json' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_uuid)) {
                $order->order_uuid = (string) Str::uuid();
            }
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . now()->format('Ymd') . '-' . rand(1000, 9999);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function stateLogs(): HasMany
    {
        return $this->hasMany(OrderStateLog::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(PaymentLedgerEntry::class);
    }

    public function logState(string $toStatus, ?int $changedByUserId = null, ?string $reason = null): void
    {
        $this->stateLogs()->create([
            'from_status' => $this->status,
            'to_status' => $toStatus,
            'changed_by_user_id' => $changedByUserId,
            'reason' => $reason,
        ]);
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'pending', 'pending_payment' => ['label' => 'Pending', 'bg' => 'bg-amber-100', 'text' => 'text-amber-800', 'dot' => 'bg-amber-500'],
            'confirmed' => ['label' => 'Confirmed', 'bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'dot' => 'bg-blue-500'],
            'processing' => ['label' => 'Processing', 'bg' => 'bg-purple-100', 'text' => 'text-purple-800', 'dot' => 'bg-purple-500'],
            'shipped' => ['label' => 'Shipped', 'bg' => 'bg-indigo-100', 'text' => 'text-indigo-800', 'dot' => 'bg-indigo-500'],
            'completed', 'paid' => ['label' => 'Completed', 'bg' => 'bg-emerald-100', 'text' => 'text-emerald-800', 'dot' => 'bg-emerald-500'],
            'cancelled', 'failed' => ['label' => 'Cancelled', 'bg' => 'bg-rose-100', 'text' => 'text-rose-800', 'dot' => 'bg-rose-500'],
            default => ['label' => ucfirst($this->status), 'bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'dot' => 'bg-gray-500'],
        };
    }
}
