<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $now = now();
        DB::table('pages')->insert([
            [
                'title' => 'Tickets Refund',
                'content' => json_encode(['en' => 'Find out how to request refunds for your ticket purchases and the conditions that apply.']),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Terms and Conditions',
                'content' => json_encode(['en' => 'The terms and conditions for using Ticket Go services.']),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Privacy Policy',
                'content' => json_encode(['en' => 'How Ticket Go collects, uses, and protects your personal data.']),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Payments Options',
                'content' => json_encode(['en' => 'Accepted payment methods and related information for ticket purchases.']),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'About Ticket Go',
                'content' => json_encode(['en' => 'Learn more about Ticket Go, our mission, and our team.']),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('pages')
            ->whereIn('title', [
                'Tickets Refund',
                'Terms and Conditions',
                'Privacy Policy',
                'Payments Options',
                'About Ticket Go',
            ])
            ->delete();
    }
};
