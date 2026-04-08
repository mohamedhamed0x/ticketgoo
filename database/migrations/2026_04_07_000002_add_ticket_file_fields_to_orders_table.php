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
        if (! Schema::hasColumn('orders', 'ticket_file_path')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('ticket_file_path')->nullable()->after('status_note');
                $table->string('ticket_file_name')->nullable()->after('ticket_file_path');
                $table->timestamp('ticket_uploaded_at')->nullable()->after('ticket_file_name');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $columnsToDrop = [];

            if (Schema::hasColumn('orders', 'ticket_uploaded_at')) {
                $columnsToDrop[] = 'ticket_uploaded_at';
            }

            if (Schema::hasColumn('orders', 'ticket_file_name')) {
                $columnsToDrop[] = 'ticket_file_name';
            }

            if (Schema::hasColumn('orders', 'ticket_file_path')) {
                $columnsToDrop[] = 'ticket_file_path';
            }

            if ($columnsToDrop !== []) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
