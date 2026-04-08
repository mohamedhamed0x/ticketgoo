<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('events') && ! Schema::hasColumn('events', 'is_hot')) {
            Schema::table('events', function (Blueprint $table) {
                $table->boolean('is_hot')->default(false)->after('is_popular');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('events') && Schema::hasColumn('events', 'is_hot')) {
            Schema::table('events', function (Blueprint $table) {
                $table->dropColumn('is_hot');
            });
        }
    }
};
