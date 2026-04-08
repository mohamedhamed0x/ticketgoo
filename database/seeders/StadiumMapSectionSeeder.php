<?php

namespace Database\Seeders;

use App\Models\StadiumMap;
use App\Models\StadiumMapSection;
use Illuminate\Database\Seeder;

class StadiumMapSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            385 => [
                ['name' => 'KOP GRANDSTAND', 'svg_path' => 'kop'],
                ['name' => 'Longside Central Lower Level', 'svg_path' => 'lcl'],
                ['name' => 'Longside Lower Level', 'svg_path' => 'longlow'],
                ['name' => 'Longside Central Upper Level', 'svg_path' => 'lcu'],
                ['name' => 'Longside Upper Level', 'svg_path' => 'longup'],
                ['name' => 'Shortside Lower Level', 'svg_path' => 'sl'],
                ['name' => 'Away Section', 'svg_path' => 'away'],
                ['name' => 'Vip Hospitality', 'svg_path' => 'vip'],
                ['name' => 'The Dugout', 'svg_path' => 'dug'],
                ['name' => 'Shortside Upper Level', 'svg_path' => 'su'],
            ],
            505 => [
                ['name' => 'North Bank', 'svg_path' => 'north-bank'],
                ['name' => 'Clock End', 'svg_path' => 'clock-end'],
                ['name' => 'East Stand', 'svg_path' => 'east-stand'],
                ['name' => 'West Stand', 'svg_path' => 'west-stand'],
            ],
            416 => [
                ['name' => 'Sir Alex Ferguson Stand', 'svg_path' => 'sir-alex-ferguson-stand'],
                ['name' => 'Sir Bobby Charlton Stand', 'svg_path' => 'sir-bobby-charlton-stand'],
                ['name' => 'Stretford End', 'svg_path' => 'stretford-end'],
                ['name' => 'East Stand', 'svg_path' => 'east-stand'],
            ],
            413 => [
                ['name' => 'Matthew Harding Stand', 'svg_path' => 'matthew-harding-stand'],
                ['name' => 'Shed End', 'svg_path' => 'shed-end'],
                ['name' => 'East Stand', 'svg_path' => 'east-stand'],
                ['name' => 'West Stand', 'svg_path' => 'west-stand'],
            ],
            484 => [
                ['name' => 'South Stand', 'svg_path' => 'south-stand'],
                ['name' => 'North Stand', 'svg_path' => 'north-stand'],
                ['name' => 'East Stand', 'svg_path' => 'east-stand'],
                ['name' => 'West Stand', 'svg_path' => 'west-stand'],
            ],
        ];

        foreach ($sections as $stadiumId => $stadiumSections) {
            $map = StadiumMap::where('stadium_id', $stadiumId)->first();

            if (! $map) {
                continue;
            }

            foreach ($stadiumSections as $section) {
                StadiumMapSection::updateOrCreate(
                    [
                        'stadium_map_id' => $map->id,
                        'name' => $section['name'],
                    ],
                    ['svg_path' => $section['svg_path']]
                );
            }
        }
    }
}
