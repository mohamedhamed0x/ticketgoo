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

        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['team1_id']);
            $table->dropForeign(['team2_id']);
        });

        $driver = DB::getDriverName();

        if ($driver !== 'sqlite') {
            DB::statement('ALTER TABLE events MODIFY team1_id BIGINT UNSIGNED NULL');
            DB::statement('ALTER TABLE events MODIFY team2_id BIGINT UNSIGNED NULL');
        }

        Schema::table('events', function (Blueprint $table) {
            $table->foreign('team1_id')->references('id')->on('teams');
            $table->foreign('team2_id')->references('id')->on('teams');
        });
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['team1_id']);
            $table->dropForeign(['team2_id']);
        });

        $driver = DB::getDriverName();

        if ($driver !== 'sqlite') {
            DB::statement('ALTER TABLE events MODIFY team1_id BIGINT UNSIGNED NOT NULL');
            DB::statement('ALTER TABLE events MODIFY team2_id BIGINT UNSIGNED NOT NULL');
        }

        Schema::table('events', function (Blueprint $table) {
            $table->foreign('team1_id')->references('id')->on('teams');
            $table->foreign('team2_id')->references('id')->on('teams');
        });
    }
};
