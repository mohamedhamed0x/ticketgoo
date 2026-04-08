<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('stadium_maps', function (Blueprint $table) {
            $table->string('svg_url')->nullable()->after('stadium_id');
            $table->dropColumn('svg');
        });
    }

    public function down(): void
    {
        Schema::table('stadium_maps', function (Blueprint $table) {
            $table->longText('svg')->nullable()->after('stadium_id');
            $table->dropColumn('svg_url');
        });
    }
};
