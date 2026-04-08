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
        if (!Schema::hasColumn('leagues', 'game_type_id')) {
            Schema::table('leagues', function (Blueprint $table) {
                // Provide a default game type for existing league records
                $table->foreignId('game_type_id')
                    ->default(1)
                    ->constrained('game_types');
            });
        }
    }

    /**
     * Reverse the migrations.
    */
    public function down(): void
    {
        if (Schema::hasColumn('leagues', 'game_type_id')) {
            Schema::table('leagues', function (Blueprint $table) {
                $table->dropConstrainedForeignId('game_type_id');
            });
        }
    }
};
