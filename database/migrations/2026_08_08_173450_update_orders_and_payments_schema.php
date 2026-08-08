<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE orders MODIFY COLUMN status VARCHAR(50) DEFAULT 'pending'");
        DB::statement("ALTER TABLE payments MODIFY COLUMN payment_method VARCHAR(50) DEFAULT 'aba_khqr'");
        DB::statement("ALTER TABLE payments MODIFY COLUMN status VARCHAR(50) DEFAULT 'pending'");

        if (!Schema::hasColumn('payments', 'payment_date')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->timestamp('payment_date')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('payments', 'payment_date')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropColumn('payment_date');
            });
        }
    }
};
