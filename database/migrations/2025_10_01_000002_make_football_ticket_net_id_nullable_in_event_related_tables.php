<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        foreach (['events', 'stadiums', 'leagues', 'teams'] as $table) {
            if (Schema::hasColumn($table, 'football_ticket_net_id')) {
                DB::statement("ALTER TABLE {$table} MODIFY football_ticket_net_id VARCHAR(255) NULL");
            }
        }
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        foreach (['events', 'stadiums', 'leagues', 'teams'] as $table) {
            if (Schema::hasColumn($table, 'football_ticket_net_id')) {
                DB::statement("ALTER TABLE {$table} MODIFY football_ticket_net_id VARCHAR(255) NOT NULL");
            }
        }
    }
};
