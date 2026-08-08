<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gateway_webhooks_log', function (Blueprint $table) {
            $table->id();
            $table->string('gateway_name', 50);
            $table->string('event_type', 100);
            $table->string('idempotency_event_id', 255);
            $table->json('http_headers');
            $table->json('payload');
            $table->enum('processing_status', ['unprocessed', 'processed', 'failed', 'ignored'])->default('unprocessed');
            $table->text('error_message')->nullable();
            $table->timestamp('processed_at', 3)->nullable();
            $table->timestamp('created_at', 3)->nullable()->useCurrent();

            $table->unique(['gateway_name', 'idempotency_event_id'], 'webhooks_event_id_unique');
            $table->index('processing_status', 'webhooks_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gateway_webhooks_log');
    }
};
