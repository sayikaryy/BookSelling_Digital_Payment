<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->char('order_uuid', 36)->unique();
            $table->string('order_number', 100)->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->char('currency', 3)->default('USD');
            $table->decimal('subtotal_amount', 12, 4);
            $table->decimal('tax_amount', 12, 4)->default(0.0000);
            $table->decimal('discount_amount', 12, 4)->default(0.0000);
            $table->decimal('total_amount', 12, 4);
            $table->enum('status', [
                'draft', 'pending_payment', 'paid', 'processing', 'completed', 'cancelled', 'failed'
            ])->default('draft');
            $table->json('shipping_address_json');
            $table->string('idempotency_key', 255)->nullable();
            $table->timestamp('created_at', 3)->nullable()->useCurrent();
            $table->timestamp('updated_at', 3)->nullable()->useCurrent()->useCurrentOnUpdate();

            $table->unique(['user_id', 'idempotency_key'], 'orders_idempotency_unique');
            $table->index(['user_id', 'status'], 'orders_user_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
