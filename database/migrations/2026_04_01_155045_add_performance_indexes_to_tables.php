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
            $table->index(['league_id', 'full_date'], 'events_league_full_date_idx');
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->index(['event_id', 'is_sold_out'], 'tickets_event_sold_out_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex('events_league_full_date_idx');
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->dropIndex('tickets_event_sold_out_idx');
        });
    }
};
