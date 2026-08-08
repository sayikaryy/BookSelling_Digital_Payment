<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_uuid', 'order_id', 'gateway_name', 'transaction_reference',
        'external_reference', 'payment_method', 'currency', 'amount', 'status',
        'payment_date', 'qr_payload', 'raw_request_payload', 'expires_at', 'captured_at',
        'created_at', 'updated_at'
    ];

    protected $casts = [
        'amount' => 'decimal:4',
        'raw_request_payload' => 'array',
        'expires_at' => 'datetime',
        'captured_at' => 'datetime',
        'payment_date' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Payment $payment) {
            if (empty($payment->payment_uuid)) {
                $payment->payment_uuid = (string) Str::uuid();
            }
            if (empty($payment->transaction_reference)) {
                $payment->transaction_reference = 'TRX-' . strtoupper(Str::random(10));
            }
            if (empty($payment->payment_date) && in_array($payment->status, ['successful', 'captured'])) {
                $payment->payment_date = now();
            }
        });
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(PaymentLedgerEntry::class);
    }

    public function getMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'aba_khqr', 'qr_code' => 'ABA KHQR',
            'credit_card' => 'Credit Card',
            'cash_on_delivery', 'cod' => 'Cash on Delivery',
            'bank_transfer' => 'Bank Transfer',
            'wallet' => 'Digital Wallet',
            default => str_replace('_', ' ', strtoupper($this->payment_method)),
        };
    }

    public function getMethodBadgeAttribute(): array
    {
        return match ($this->payment_method) {
            'aba_khqr', 'qr_code' => ['label' => 'ABA KHQR', 'bg' => 'bg-red-50 text-red-700 border-red-200', 'icon' => 'qr_code'],
            'credit_card' => ['label' => 'Credit Card', 'bg' => 'bg-indigo-50 text-indigo-700 border-indigo-200', 'icon' => 'credit_card'],
            'cash_on_delivery', 'cod' => ['label' => 'Cash on Delivery', 'bg' => 'bg-slate-100 text-slate-700 border-slate-200', 'icon' => 'truck'],
            default => ['label' => $this->method_label, 'bg' => 'bg-gray-100 text-gray-700 border-gray-200', 'icon' => 'cash'],
        };
    }

    public function getNormalizedStatusAttribute(): string
    {
        if (in_array($this->status, ['successful', 'captured', 'authorized'])) {
            return 'successful';
        }
        if (in_array($this->status, ['failed', 'expired'])) {
            return 'failed';
        }
        return 'pending';
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->normalized_status) {
            'successful' => [
                'label' => 'Successful',
                'bg' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'dot' => 'bg-emerald-500',
                'hex' => '#10b981',
            ],
            'pending' => [
                'label' => 'Pending',
                'bg' => 'bg-amber-100 text-amber-800 border-amber-200',
                'dot' => 'bg-amber-500',
                'hex' => '#f59e0b',
            ],
            'failed' => [
                'label' => 'Failed',
                'bg' => 'bg-rose-100 text-rose-800 border-rose-200',
                'dot' => 'bg-rose-500',
                'hex' => '#ef4444',
            ],
            default => [
                'label' => ucfirst($this->status),
                'bg' => 'bg-gray-100 text-gray-800 border-gray-200',
                'dot' => 'bg-gray-500',
                'hex' => '#6b7280',
            ],
        };
    }
}
