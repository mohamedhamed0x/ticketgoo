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
        Schema::table('events', function (Blueprint $table) {
            $table->index(['league_id']);
            $table->index(['date']);
            $table->index(['stadium_id']);
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->index(['event_id']);
            $table->index(['is_sold_out']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index(['user_id']);
            $table->index(['status']);
            $table->index(['pay_status']);
        });

        Schema::table('promo_codes', function (Blueprint $table) {
            $table->index(['code']);
        });
        
        Schema::table('leagues', function (Blueprint $table) {
            $table->index(['game_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex(['league_id']);
            $table->dropIndex(['date']);
            $table->dropIndex(['stadium_id']);
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->dropIndex(['event_id']);
            $table->dropIndex(['is_sold_out']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['pay_status']);
        });

        Schema::table('promo_codes', function (Blueprint $table) {
            $table->dropIndex(['code']);
        });
        
        Schema::table('leagues', function (Blueprint $table) {
            $table->dropIndex(['game_type_id']);
        });
    }
};
