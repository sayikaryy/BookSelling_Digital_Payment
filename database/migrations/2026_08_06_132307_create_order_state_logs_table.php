<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_state_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('from_status', 50)->nullable();
            $table->string('to_status', 50);
            $table->unsignedBigInteger('changed_by_user_id')->nullable();
            $table->string('reason', 255)->nullable();
            $table->timestamp('created_at', 3)->nullable()->useCurrent();

            $table->index('order_id', 'order_state_logs_order_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_state_logs');
    }
};
