<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->restrictOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('entry_type', ['debit_charge', 'platform_fee', 'chargeback']);
            $table->decimal('amount', 12, 4);
            $table->char('currency', 3)->default('USD');
            $table->string('description', 255);
            $table->timestamp('created_at', 3)->nullable()->useCurrent();

            $table->index('order_id', 'ledger_order_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_ledger_entries');
    }
};
