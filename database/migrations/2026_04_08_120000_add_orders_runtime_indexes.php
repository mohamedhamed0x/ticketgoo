<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->index(['created_at'], 'orders_created_at_idx');
            $table->index(['status', 'created_at'], 'orders_status_created_at_idx');
            $table->index(['pay_status', 'created_at'], 'orders_pay_status_created_at_idx');
            $table->index(['event_id', 'created_at'], 'orders_event_created_at_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_created_at_idx');
            $table->dropIndex('orders_status_created_at_idx');
            $table->dropIndex('orders_pay_status_created_at_idx');
            $table->dropIndex('orders_event_created_at_idx');
        });
    }
};
