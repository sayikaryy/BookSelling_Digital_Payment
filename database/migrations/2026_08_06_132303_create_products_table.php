<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 100)->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description')->nullable();
            $table->string('author')->nullable();
            $table->string('isbn', 50)->nullable();
            $table->string('format', 50)->default('eBook (PDF)');
            $table->string('download_link')->nullable();
            $table->decimal('price_amount', 12, 4);
            $table->char('currency', 3)->default('USD');
            $table->integer('stock_physical')->default(0);
            $table->integer('stock_reserved')->default(0);
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('version')->default(1);
            $table->timestamps();

            $table->index(['is_active', 'price_amount'], 'products_active_price_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
