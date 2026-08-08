<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reservation_token', 100);
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('quantity');
            $table->enum('status', ['active', 'converted', 'expired', 'released'])->default('active');
            $table->timestamp('expires_at');
            $table->timestamps();

            $table->unique(['reservation_token', 'product_id'], 'inv_res_token_prod_unique');
            $table->index(['status', 'expires_at'], 'inv_res_status_expires_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_reservations');
    }
};
