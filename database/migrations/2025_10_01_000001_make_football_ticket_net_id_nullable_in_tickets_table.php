<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('tickets', 'football_ticket_net_id')) {
            if (Schema::getConnection()->getDriverName() === 'sqlite') {
                return;
            }

            DB::statement('ALTER TABLE tickets MODIFY football_ticket_net_id VARCHAR(255) NULL');
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tickets', 'football_ticket_net_id')) {
            if (Schema::getConnection()->getDriverName() === 'sqlite') {
                return;
            }

            DB::statement('ALTER TABLE tickets MODIFY football_ticket_net_id VARCHAR(255) NOT NULL');
        }
    }
};
