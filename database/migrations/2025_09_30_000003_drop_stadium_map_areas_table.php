<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasColumn('stadium_map_sections', 'stadium_map_area_id')) {
            Schema::table('stadium_map_sections', function (Blueprint $table) {
                $table->dropConstrainedForeignId('stadium_map_area_id');
            });
        }

        if (Schema::hasColumn('tickets', 'stadium_map_area_id')) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->dropConstrainedForeignId('stadium_map_area_id');
            });
        }

        Schema::dropIfExists('stadium_map_areas');
    }

    public function down(): void
    {
        Schema::create('stadium_map_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stadium_map_id')->constrained('stadium_maps')->onDelete('cascade');
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('stadium_map_sections', function (Blueprint $table) {
            $table->foreignId('stadium_map_area_id')->nullable()->constrained('stadium_map_areas')->nullOnDelete();
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('stadium_map_area_id')->nullable()->constrained('stadium_map_areas')->nullOnDelete();
        });
    }
};
