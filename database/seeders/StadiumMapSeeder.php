<?php

namespace Database\Seeders;

use App\Models\Stadium;
use App\Models\StadiumMap;
use Illuminate\Database\Seeder;

class StadiumMapSeeder extends Seeder
{
    public function run(): void
    {
        $maps = [
            385 => 'stadiums/anfield-road.svg',
            505 => 'stadiums/emirates-stadium.svg',
            416 => 'stadiums/old-trafford.svg',
            413 => 'stadiums/stamford-bridge.svg',
            484 => 'stadiums/tottenha-hotspur-stadium.svg',
        ];

        foreach ($maps as $stadiumId => $svg) {
            // Ensure the stadium exists
            Stadium::firstOrCreate(
                ['id' => $stadiumId],
                [
                    'name' => [
                        'en' => 'Stadium ' . $stadiumId,
                        'ar' => 'استاد ' . $stadiumId,
                    ],
                    'city' => [
                        'en' => 'Unknown City',
                        'ar' => 'مدينة غير معروفة',
                    ],
                    'country' => [
                        'en' => 'Sample Country',
                        'ar' => 'دولة تجريبية',
                    ],
                    'image' => 'website-assets/assets/images/stadium-icon.png',
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );

            // Seed the stadium_maps table
            StadiumMap::updateOrCreate(
                ['stadium_id' => $stadiumId],
                ['svg_url' => $svg]
            );
        }
    }
}
