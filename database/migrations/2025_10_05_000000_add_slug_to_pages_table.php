<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('id');
        });

        $pages = DB::table('pages')->select('id', 'title')->get();
        foreach ($pages as $page) {
            DB::table('pages')
                ->where('id', $page->id)
                ->update(['slug' => Str::slug($page->title)]);
        }
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
