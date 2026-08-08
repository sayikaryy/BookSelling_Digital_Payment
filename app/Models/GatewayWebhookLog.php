<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GatewayWebhookLog extends Model
{
    use HasFactory;

    protected $table = 'gateway_webhooks_log';

    public $timestamps = false;

    protected $fillable = [
        'gateway_name', 'event_type', 'idempotency_event_id',
        'http_headers', 'payload', 'processing_status',
        'error_message', 'processed_at', 'created_at',
    ];

    protected $casts = [
        'http_headers' => 'array',
        'payload' => 'array',
        'processed_at' => 'datetime',
    ];
}
