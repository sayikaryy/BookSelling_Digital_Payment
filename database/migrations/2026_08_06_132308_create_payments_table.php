<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->char('payment_uuid', 36)->unique();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('gateway_name', 50);
            $table->string('transaction_reference', 100)->unique();
            $table->string('external_reference', 255)->nullable();
            $table->enum('payment_method', ['qr_code', 'credit_card', 'bank_transfer', 'wallet']);
            $table->char('currency', 3)->default('USD');
            $table->decimal('amount', 12, 4);
            $table->enum('status', [
                'initiated', 'qr_rendered', 'pending', 'authorized', 'captured', 'failed', 'expired'
            ])->default('initiated');
            $table->longText('qr_payload')->nullable();
            $table->json('raw_request_payload')->nullable();
            $table->timestamp('expires_at', 3)->nullable();
            $table->timestamp('captured_at', 3)->nullable();
            $table->timestamp('created_at', 3)->nullable()->useCurrent();
            $table->timestamp('updated_at', 3)->nullable()->useCurrent()->useCurrentOnUpdate();

            $table->index(['order_id', 'status'], 'payments_order_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
