<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Option;

return new class extends Migration
{
    public function up(): void
    {
        Option::firstOrCreate(
            ['key' => 'flash_sale_header_show'],
            ['value' => '1', 'type' => 'boolean', 'group' => 'flash_sale']
        );

        Option::firstOrCreate(
            ['key' => 'flash_sale_header_text'],
            ['value' => 'Flash Sale on Premier League Tickets', 'type' => 'text', 'group' => 'flash_sale']
        );

        Option::firstOrCreate(
            ['key' => 'flash_sale_header_url'],
            ['value' => '#', 'type' => 'url', 'group' => 'flash_sale']
        );
    }

    public function down(): void
    {
        Option::whereIn('key', [
            'flash_sale_header_show',
            'flash_sale_header_text',
            'flash_sale_header_url',
        ])->delete();
    }
};

