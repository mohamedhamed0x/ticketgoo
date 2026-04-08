<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('stadium_map_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stadium_map_id')->constrained('stadium_maps')->onDelete('cascade');
            $table->string('name');
            $table->text('svg_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stadium_map_sections');
    }
};
