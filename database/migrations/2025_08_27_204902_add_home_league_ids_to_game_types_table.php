<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('game_types', function (Blueprint $table) {
            $table->json('home_league_ids')->nullable()->after('sub_text');
        });
    }

    public function down(): void
    {
        Schema::table('game_types', function (Blueprint $table) {
            $table->dropColumn('home_league_ids');
        });
    }
};
