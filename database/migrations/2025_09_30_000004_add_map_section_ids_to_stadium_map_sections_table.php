<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('stadium_map_sections', function (Blueprint $table) {
            $table->json('map_section_ids')->nullable()->after('svg_path');
        });
    }

    public function down()
    {
        Schema::table('stadium_map_sections', function (Blueprint $table) {
            $table->dropColumn('map_section_ids');
        });
    }
};
