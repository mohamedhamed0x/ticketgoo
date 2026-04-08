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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('first_name', 100)->nullable()->after('phone');
            $table->string('last_name', 100)->nullable()->after('first_name');
            $table->string('address', 255)->nullable()->after('last_name');
            $table->string('postcode', 20)->nullable()->after('address');
            $table->string('city', 100)->nullable()->after('postcode');
            $table->string('country', 2)->nullable()->after('city');
            $table->string('address_type', 20)->default('personal')->after('country');
            $table->boolean('subscribe_newsletter')->default(false)->after('address_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'address',
                'postcode',
                'city',
                'country',
                'address_type',
                'subscribe_newsletter',
            ]);
        });
    }
};
