<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDefaultValueToCityInStadiumsTable extends Migration
{
    public function up()
    {
        Schema::table('stadiums', function (Blueprint $table) {
            $table->string('city')->default('Unknown City')->change();
        });
    }

    public function down()
    {
        Schema::table('stadiums', function (Blueprint $table) {
            $table->string('city')->default(null)->change();
        });
    }
}