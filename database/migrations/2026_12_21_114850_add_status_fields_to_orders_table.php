<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_status', 20)->default('pending')->after('balance');
            $table->string('status', 20)->default('completed')->after('payment_status');
            $table->timestamp('cancelled_at')->nullable()->after('status');
            $table->index(['payment_status', 'status']);
        });

        DB::table('orders')
            ->whereNotNull('amount_paid')
            ->update(['payment_status' => 'paid']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['payment_status', 'status']);
            $table->dropColumn(['payment_status', 'status', 'cancelled_at']);
        });
    }
};
