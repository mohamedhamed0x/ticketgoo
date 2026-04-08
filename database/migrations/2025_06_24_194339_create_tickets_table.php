<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');

            $table->string('football_ticket_net_id')->unique();

            $table->decimal('price', 10, 2)->nullable(); // السعر من الـ API
            $table->string('currency_code', 10)->nullable();

            $table->decimal('fee', 10, 2)->nullable();

            $table->integer('max_tickets')->nullable();
            $table->boolean('is_singles')->default(false);
            $table->boolean('is_sold_out')->default(false);

            $table->string('type')->nullable(); // Electronic / Mobile Tickets
            $table->string('split_type')->nullable(); // Pairs Guaranteed

            $table->string('link')->nullable();

            $table->text('description')->nullable();
            $table->json('category')->nullable(); // كاتيجوري كـ JSON
            $table->json('fee_for_quantities')->nullable(); // رسوم حسب الكمية

            $table->decimal('custom_price', 10, 2)->nullable(); // السعر الخاص
            // لا يتم تغييره أبدًا في التحديثات
            // بدون is_custom_price عشان دايمًا ثابت

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tickets');
    }
};
