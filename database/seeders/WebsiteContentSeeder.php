<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Event;
use App\Models\GameType;
use App\Models\League;
use App\Models\News;
use App\Models\Page;
use App\Models\Stadium;
use App\Models\Team;
use App\Models\Ticket;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class WebsiteContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $admin = Admin::query()->firstOrCreate(
                ['email' => 'admin@example.com'],
                [
                    'name' => 'Super Admin',
                    'password' => Hash::make('password'),
                ]
            );

            app(PermissionRegistrar::class)->forgetCachedPermissions();

            $permissionNames = [
                ['name' => 'show users', 'group' => 'users'],
                ['name' => 'add users', 'group' => 'users'],
                ['name' => 'edit users', 'group' => 'users'],
                ['name' => 'delete users', 'group' => 'users'],
                ['name' => 'show admins', 'group' => 'admins'],
                ['name' => 'add admins', 'group' => 'admins'],
                ['name' => 'edit admins', 'group' => 'admins'],
                ['name' => 'delete admins', 'group' => 'admins'],
                ['name' => 'show roles', 'group' => 'roles'],
                ['name' => 'add roles', 'group' => 'roles'],
                ['name' => 'edit roles', 'group' => 'roles'],
                ['name' => 'delete roles', 'group' => 'roles'],
            ];

            foreach ($permissionNames as $permissionData) {
                Permission::query()->firstOrCreate(
                    [
                        'name' => $permissionData['name'],
                        'guard_name' => 'admin',
                    ],
                    [
                        'group' => $permissionData['group'],
                    ]
                );
            }

            $superAdminRole = Role::query()->firstOrCreate([
                'name' => 'Super Admin',
                'guard_name' => 'admin',
            ]);

            $superAdminRole->syncPermissions(
                Permission::query()->where('guard_name', 'admin')->pluck('name')->all()
            );

            if (!$admin->hasRole($superAdminRole->name)) {
                $admin->assignRole($superAdminRole);
            }

            $gameTypes = [
                [
                    'name' => ['en' => 'Football', 'ar' => 'كرة القدم'],
                    'type' => '1v1',
                    'main_text' => ['en' => 'Feel every match moment', 'ar' => 'عش كل لحظة في المباراة'],
                    'sub_text' => ['en' => 'Premium tickets for top competitions', 'ar' => 'تذاكر مميزة لأهم البطولات'],
                    'thumbnail' => 'website-assets/assets/images/ball.png',
                    'image' => 'website-assets/assets/images/banner.png',
                    'video' => null,
                ],
                [
                    'name' => ['en' => 'Basketball', 'ar' => 'كرة السلة'],
                    'type' => '1v1',
                    'main_text' => ['en' => 'Fast pace, top atmosphere', 'ar' => 'سرعة وإثارة وأجواء رائعة'],
                    'sub_text' => ['en' => 'Courtside and premium experiences', 'ar' => 'مقاعد قريبة وتجارب مميزة'],
                    'thumbnail' => 'website-assets/assets/images/ball.png',
                    'image' => 'website-assets/assets/images/banner.png',
                    'video' => null,
                ],
                [
                    'name' => ['en' => 'Racing', 'ar' => 'السباقات'],
                    'type' => 'group',
                    'main_text' => ['en' => 'High-speed weekends', 'ar' => 'عطلات مليئة بالسرعة'],
                    'sub_text' => ['en' => 'Grandstand and VIP ticketing', 'ar' => 'تذاكر مدرجات وVIP'],
                    'thumbnail' => 'website-assets/assets/images/race-icon.png',
                    'image' => 'website-assets/assets/images/banner.png',
                    'video' => null,
                ],
            ];

            $gameTypeByEnName = [];
            foreach ($gameTypes as $payload) {
                $englishName = $payload['name']['en'];
                $gameType = GameType::query()->firstOrNew(['name->en' => $englishName]);
                $gameType->name = $payload['name'];
                $gameType->type = $payload['type'];
                $gameType->main_text = $payload['main_text'];
                $gameType->sub_text = $payload['sub_text'];
                $gameType->thumbnail = $payload['thumbnail'];
                $gameType->image = $payload['image'];
                $gameType->video = $payload['video'];
                $gameType->save();
                $gameTypeByEnName[$englishName] = $gameType;
            }

            $leaguesPayload = [
                ['game' => 'Football', 'name' => ['en' => 'Premier League', 'ar' => 'الدوري الإنجليزي'], 'nice_name' => ['en' => 'EPL', 'ar' => 'EPL'], 'image' => 'website-assets/assets/images/logo.png', 'is_popular' => true],
                ['game' => 'Football', 'name' => ['en' => 'La Liga', 'ar' => 'لا ليجا'], 'nice_name' => ['en' => 'La Liga', 'ar' => 'لا ليجا'], 'image' => 'website-assets/assets/images/logo.png', 'is_popular' => true],
                ['game' => 'Football', 'name' => ['en' => 'UEFA Champions League', 'ar' => 'دوري أبطال أوروبا'], 'nice_name' => ['en' => 'UCL', 'ar' => 'UCL'], 'image' => 'website-assets/assets/images/logo.png', 'is_popular' => true],
                ['game' => 'Basketball', 'name' => ['en' => 'NBA', 'ar' => 'NBA'], 'nice_name' => ['en' => 'National Basketball Association', 'ar' => 'الرابطة الوطنية لكرة السلة'], 'image' => 'website-assets/assets/images/logo.png', 'is_popular' => true],
                ['game' => 'Racing', 'name' => ['en' => 'Formula 1', 'ar' => 'فورمولا 1'], 'nice_name' => ['en' => 'F1', 'ar' => 'F1'], 'image' => 'website-assets/assets/images/logo.png', 'is_popular' => true],
            ];

            $leagueByEnName = [];
            foreach ($leaguesPayload as $payload) {
                $gameType = $gameTypeByEnName[$payload['game']] ?? null;
                if (!$gameType) {
                    continue;
                }

                $league = League::query()->firstOrNew(['name->en' => $payload['name']['en']]);
                $league->name = $payload['name'];
                $league->nice_name = $payload['nice_name'];
                $league->image = $payload['image'];
                $league->is_popular = $payload['is_popular'];
                $league->game_type_id = $gameType->id;
                $league->save();

                $leagueByEnName[$payload['name']['en']] = $league;
            }

            $footballLeagueIds = collect([
                $leagueByEnName['Premier League']->id ?? null,
                $leagueByEnName['La Liga']->id ?? null,
                $leagueByEnName['UEFA Champions League']->id ?? null,
            ])->filter()->values()->all();

            if (isset($gameTypeByEnName['Football'])) {
                $gameTypeByEnName['Football']->home_league_ids = $footballLeagueIds;
                $gameTypeByEnName['Football']->save();
            }

            $teamsPayload = [
                ['name' => ['en' => 'Arsenal', 'ar' => 'أرسنال'], 'nice_name' => ['en' => 'ARS', 'ar' => 'ARS'], 'image' => 'website-assets/assets/images/logo.png', 'is_popular' => true],
                ['name' => ['en' => 'Manchester United', 'ar' => 'مانشستر يونايتد'], 'nice_name' => ['en' => 'MUN', 'ar' => 'MUN'], 'image' => 'website-assets/assets/images/logo.png', 'is_popular' => true],
                ['name' => ['en' => 'Barcelona', 'ar' => 'برشلونة'], 'nice_name' => ['en' => 'BAR', 'ar' => 'BAR'], 'image' => 'website-assets/assets/images/logo.png', 'is_popular' => true],
                ['name' => ['en' => 'Real Madrid', 'ar' => 'ريال مدريد'], 'nice_name' => ['en' => 'RMA', 'ar' => 'RMA'], 'image' => 'website-assets/assets/images/logo.png', 'is_popular' => true],
                ['name' => ['en' => 'Lakers', 'ar' => 'ليكرز'], 'nice_name' => ['en' => 'LAK', 'ar' => 'LAK'], 'image' => 'website-assets/assets/images/logo.png', 'is_popular' => true],
                ['name' => ['en' => 'Warriors', 'ar' => 'ووريورز'], 'nice_name' => ['en' => 'GSW', 'ar' => 'GSW'], 'image' => 'website-assets/assets/images/logo.png', 'is_popular' => true],
                ['name' => ['en' => 'TBD', 'ar' => 'قريبا'], 'nice_name' => ['en' => 'TBD', 'ar' => 'TBD'], 'image' => 'website-assets/assets/images/logo.png', 'is_popular' => false],
            ];

            $teamByEnName = [];
            foreach ($teamsPayload as $payload) {
                $team = Team::query()->firstOrNew(['name->en' => $payload['name']['en']]);
                $team->name = $payload['name'];
                $team->nice_name = $payload['nice_name'];
                $team->image = $payload['image'];
                $team->is_popular = $payload['is_popular'];
                $team->save();
                $teamByEnName[$payload['name']['en']] = $team;
            }

            $stadiumsPayload = [
                ['name' => ['en' => 'Emirates Stadium', 'ar' => 'استاد الإمارات'], 'city' => ['en' => 'London', 'ar' => 'لندن'], 'country' => ['en' => 'United Kingdom', 'ar' => 'المملكة المتحدة'], 'image' => 'website-assets/assets/images/stadium-icon.png', 'map_image' => null],
                ['name' => ['en' => 'Camp Nou', 'ar' => 'كامب نو'], 'city' => ['en' => 'Barcelona', 'ar' => 'برشلونة'], 'country' => ['en' => 'Spain', 'ar' => 'إسبانيا'], 'image' => 'website-assets/assets/images/stadium-icon.png', 'map_image' => null],
                ['name' => ['en' => 'Crypto.com Arena', 'ar' => 'كريبتو أرينا'], 'city' => ['en' => 'Los Angeles', 'ar' => 'لوس أنجلوس'], 'country' => ['en' => 'USA', 'ar' => 'أمريكا'], 'image' => 'website-assets/assets/images/stadium-icon.png', 'map_image' => null],
            ];

            $stadiumByEnName = [];
            foreach ($stadiumsPayload as $payload) {
                $stadium = Stadium::query()->firstOrNew(['name->en' => $payload['name']['en']]);
                $stadium->name = $payload['name'];
                $stadium->city = $payload['city'];
                $stadium->country = $payload['country'];
                $stadium->image = $payload['image'];
                $stadium->map_image = $payload['map_image'];
                $stadium->save();
                $stadiumByEnName[$payload['name']['en']] = $stadium;
            }

            $eventBlueprints = [
                ['league' => 'Premier League', 'team1' => 'Arsenal', 'team2' => 'Manchester United', 'stadium' => 'Emirates Stadium', 'days' => 3, 'popular' => true],
                ['league' => 'La Liga', 'team1' => 'Barcelona', 'team2' => 'Real Madrid', 'stadium' => 'Camp Nou', 'days' => 5, 'popular' => true],
                ['league' => 'UEFA Champions League', 'team1' => 'Arsenal', 'team2' => 'Real Madrid', 'stadium' => 'Emirates Stadium', 'days' => 9, 'popular' => true],
                ['league' => 'Premier League', 'team1' => 'Manchester United', 'team2' => 'Arsenal', 'stadium' => 'Emirates Stadium', 'days' => 12, 'popular' => true],
                ['league' => 'La Liga', 'team1' => 'Real Madrid', 'team2' => 'Barcelona', 'stadium' => 'Camp Nou', 'days' => 14, 'popular' => true],
                ['league' => 'NBA', 'team1' => 'Lakers', 'team2' => 'Warriors', 'stadium' => 'Crypto.com Arena', 'days' => 6, 'popular' => true],
                ['league' => 'Formula 1', 'team1' => null, 'team2' => null, 'stadium' => 'Emirates Stadium', 'days' => 18, 'popular' => true],
            ];

            $extraEventTemplates = [
                ['league' => 'Premier League', 'team1' => 'Arsenal', 'team2' => 'Manchester United', 'stadium' => 'Emirates Stadium', 'popular' => true],
                ['league' => 'La Liga', 'team1' => 'Barcelona', 'team2' => 'Real Madrid', 'stadium' => 'Camp Nou', 'popular' => true],
                ['league' => 'NBA', 'team1' => 'Lakers', 'team2' => 'Warriors', 'stadium' => 'Crypto.com Arena', 'popular' => true],
                ['league' => 'Formula 1', 'team1' => null, 'team2' => null, 'stadium' => 'Emirates Stadium', 'popular' => true],
            ];

            for ($i = 0; $i < 14; $i++) {
                $template = $extraEventTemplates[$i % count($extraEventTemplates)];
                $template['days'] = 20 + $i;
                $eventBlueprints[] = $template;
            }

            foreach ($eventBlueprints as $index => $blueprint) {
                $league = $leagueByEnName[$blueprint['league']] ?? null;
                $stadium = $stadiumByEnName[$blueprint['stadium']] ?? null;

                if (!$league || !$stadium) {
                    continue;
                }

                $team1 = $blueprint['team1'] ? ($teamByEnName[$blueprint['team1']] ?? null) : null;
                $team2 = $blueprint['team2'] ? ($teamByEnName[$blueprint['team2']] ?? null) : null;

                $eventDate = Carbon::now()->addDays($blueprint['days'])->setHour(20)->setMinute(0)->setSecond(0);
                $eventName = ($team1 && $team2)
                    ? ($team1->getTranslation('name', 'en') . ' vs ' . $team2->getTranslation('name', 'en'))
                    : ($league->getTranslation('name', 'en') . ' Grand Event');

                $event = Event::query()->updateOrCreate(
                    [
                        'league_id' => $league->id,
                        'stadium_id' => $stadium->id,
                        'date' => $eventDate->toDateString(),
                    ],
                    [
                        'tenant_id' => null,
                        'name' => ['en' => $eventName, 'ar' => $eventName],
                        'date' => $eventDate->toDateString(),
                        'full_date' => $eventDate->toIso8601String(),
                        'link' => '#',
                        'currency_code' => 'USD',
                        'team1_id' => $team1?->id,
                        'team2_id' => $team2?->id,
                        'terms_and_conditions' => [
                            'en' => 'Tickets are non-refundable after confirmation.',
                            'ar' => 'التذاكر غير قابلة للاسترداد بعد التأكيد.',
                        ],
                        'about_event' => [
                            'en' => 'Premium live sports experience with verified tickets.',
                            'ar' => 'تجربة رياضية مميزة بتذاكر موثقة.',
                        ],
                        'is_popular' => $blueprint['popular'],
                    ]
                );

                $ticketRows = [
                    ['type' => 'Mobile Ticket', 'price' => 110 + ($index * 5), 'custom' => null, 'sold_out' => false],
                    ['type' => 'Electronic Ticket', 'price' => 160 + ($index * 5), 'custom' => 149 + ($index * 5), 'sold_out' => false],
                    ['type' => 'Physical Ticket', 'price' => 220 + ($index * 5), 'custom' => null, 'sold_out' => ($index % 3 === 0)],
                ];

                foreach ($ticketRows as $rowIndex => $ticketRow) {
                    Ticket::query()->updateOrCreate(
                        [
                            'football_ticket_net_id' => 'tg-ticket-' . $event->id . '-' . ($rowIndex + 1),
                        ],
                        [
                            'tenant_id' => null,
                            'event_id' => $event->id,
                            'price' => $ticketRow['price'],
                            'currency_code' => 'USD',
                            'fee' => 10.00,
                            'max_tickets' => 8,
                            'is_singles' => true,
                            'is_sold_out' => $ticketRow['sold_out'],
                            'type' => $ticketRow['type'],
                            'split_type' => 'Pairs Guaranteed',
                            'link' => '#',
                            'description' => $ticketRow['type'] . ' for ' . $eventName,
                            'category' => ['en' => 'Standard', 'ar' => 'عادي'],
                            'fee_for_quantities' => [
                                ['qty' => 1, 'fee' => 10],
                                ['qty' => 2, 'fee' => 18],
                            ],
                            'custom_price' => $ticketRow['custom'],
                            'stadium_map_section_id' => null,
                            'color' => '#00FF66',
                        ]
                    );
                }
            }

            $newsItems = [
                ['title' => 'The Future of Stadium Tech', 'description' => 'How smart stadiums are reshaping fan experiences.', 'minutes' => 5],
                ['title' => 'Top 10 Matchday Experiences in Europe', 'description' => 'A curated list of unforgettable game-day destinations.', 'minutes' => 4],
                ['title' => 'Why Premium Seats Sell Out Faster', 'description' => 'Demand trends and what they mean for buyers.', 'minutes' => 6],
                ['title' => 'Ticket Security Best Practices', 'description' => 'How to avoid fraud and buy safely online.', 'minutes' => 3],
                ['title' => 'Inside the Rise of Dynamic Pricing', 'description' => 'Pricing models across sports and entertainment.', 'minutes' => 7],
                ['title' => 'Weekend Fixtures You Shouldn\'t Miss', 'description' => 'Our editorial picks for this week\'s top clashes.', 'minutes' => 4],
                ['title' => 'Fan Guide: Planning the Perfect Away Day', 'description' => 'Travel smart with booking and venue tips for away fixtures.', 'minutes' => 5],
                ['title' => 'How Clubs Manage Ticket Allocation', 'description' => 'Behind the scenes of seat inventory and release windows.', 'minutes' => 6],
                ['title' => 'Best Stadium Foods This Season', 'description' => 'A quick tour of iconic food picks across top venues.', 'minutes' => 3],
                ['title' => 'Early Access Alerts You Should Enable', 'description' => 'Settings that help you catch tickets before public release.', 'minutes' => 4],
                ['title' => 'VIP vs Standard: What Changes?', 'description' => 'Comparing access, view quality, and hospitality perks.', 'minutes' => 5],
                ['title' => 'Midweek Fixtures with Big Value', 'description' => 'Great atmosphere and better pricing opportunities midweek.', 'minutes' => 4],
            ];

            foreach ($newsItems as $i => $newsItem) {
                $news = News::query()
                    ->where('title', $newsItem['title'])
                    ->orWhere('title', 'like', '%"' . $newsItem['title'] . '"%')
                    ->first();

                if (!$news) {
                    $news = new News();
                }

                $news->title = ['en' => $newsItem['title'], 'ar' => $newsItem['title']];
                $news->description = ['en' => $newsItem['description'], 'ar' => $newsItem['description']];
                $news->image = 'website-assets/assets/images/banner.png';
                $news->reading_time = $newsItem['minutes'];
                $news->admin_id = $admin->id;
                $news->save();
            }

            $pages = [
                [
                    'title' => 'Terms and Conditions',
                    'content' => ['en' => 'Terms and conditions content.', 'ar' => 'محتوى الشروط والأحكام.'],
                ],
                [
                    'title' => 'Privacy Policy',
                    'content' => ['en' => 'Privacy policy content.', 'ar' => 'محتوى سياسة الخصوصية.'],
                ],
                [
                    'title' => 'Tickets Refund',
                    'content' => ['en' => 'Refund policy content.', 'ar' => 'محتوى سياسة الاسترجاع.'],
                ],
                [
                    'title' => 'Payments Options',
                    'content' => ['en' => 'Payment options content.', 'ar' => 'محتوى خيارات الدفع.'],
                ],
                [
                    'title' => 'About Ticket Go',
                    'content' => ['en' => 'About Ticket Goo content.', 'ar' => 'محتوى عن Ticket Goo.'],
                ],
            ];

            foreach ($pages as $pageData) {
                Page::query()->updateOrCreate(
                    ['slug' => Str::slug($pageData['title'])],
                    [
                        'title' => $pageData['title'],
                        'content' => $pageData['content'],
                    ]
                );
            }
        });
    }
}
