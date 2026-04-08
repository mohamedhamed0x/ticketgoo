<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Contact;
use App\Models\Event;
use App\Models\Faq;
use App\Models\GameType;
use App\Models\League;
use App\Models\Message;
use App\Models\News;
use App\Models\NewsComment;
use App\Models\Option;
use App\Models\Order;
use App\Models\OrderStatusNote;
use App\Models\OrderTicket;
use App\Models\Page;
use App\Models\PromoCode;
use App\Models\SiteSetting;
use App\Models\Stadium;
use App\Models\StadiumMap;
use App\Models\StadiumMapSection;
use App\Models\Team;
use App\Models\Tenant;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ModelCoverageSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = $this->ensureTenant();
        $tenantId = $tenant?->id;

        $admin = Admin::query()->first();
        if (!$admin) {
            $admin = Admin::query()->create([
                'name' => 'Content Admin',
                'email' => 'content-admin@example.com',
                'password' => Hash::make('password'),
            ]);
        }

        // Permission/role bootstrap if package tables are available.
        if (Schema::hasTable('permissions') && Schema::hasTable('roles')) {
            $permission = Permission::query()->firstOrCreate([
                'name' => 'view website content',
                'guard_name' => 'admin',
            ], [
                'group' => 'content',
            ]);

            $role = Role::query()->firstOrCreate([
                'name' => 'Content Manager',
                'guard_name' => 'admin',
            ]);

            if (!$role->hasPermissionTo($permission)) {
                $role->givePermissionTo($permission);
            }

            if (!$admin->hasRole($role->name)) {
                $admin->assignRole($role);
            }
        }

        $user = User::query()->first();
        if (!$user) {
            $userPayload = [
                'name' => 'Demo User',
                'email' => 'demo-user@example.com',
                'phone' => '+201000000001',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'terms_accepted' => true,
                'subscribe_to_newsletter' => false,
            ];

            if ($tenantId && Schema::hasColumn('users', 'tenant_id')) {
                $userPayload['tenant_id'] = $tenantId;
            }

            $user = User::query()->create($userPayload);
        }

        $gameType = GameType::query()->first();
        if (!$gameType) {
            $gameType = GameType::query()->create([
                'name' => ['en' => 'Football', 'ar' => 'Football'],
                'type' => '1v1',
                'main_text' => ['en' => 'Default game type', 'ar' => 'Default game type'],
                'sub_text' => ['en' => 'Seeded content', 'ar' => 'Seeded content'],
                'thumbnail' => 'website-assets/assets/images/ball.png',
                'image' => 'website-assets/assets/images/banner.png',
            ]);
        }

        $league = League::query()->first();
        if (!$league) {
            $league = League::query()->create([
                'name' => ['en' => 'Seed League', 'ar' => 'Seed League'],
                'nice_name' => ['en' => 'SEED', 'ar' => 'SEED'],
                'image' => 'website-assets/assets/images/logo.png',
                'is_popular' => true,
                'game_type_id' => $gameType->id,
            ]);
        }

        $team = Team::query()->first();
        if (!$team) {
            $team = Team::query()->create([
                'name' => ['en' => 'Seed Team', 'ar' => 'Seed Team'],
                'nice_name' => ['en' => 'STM', 'ar' => 'STM'],
                'image' => 'website-assets/assets/images/logo.png',
                'is_popular' => true,
            ]);
        }

        $stadium = Stadium::query()->first();
        if (!$stadium) {
            $stadium = Stadium::query()->create([
                'name' => ['en' => 'Seed Stadium', 'ar' => 'Seed Stadium'],
                'city' => ['en' => 'Seed City', 'ar' => 'Seed City'],
                'country' => ['en' => 'Seed Country', 'ar' => 'Seed Country'],
                'image' => 'website-assets/assets/images/stadium-icon.png',
            ]);
        }

        $event = Event::query()->first();
        if (!$event) {
            $eventPayload = [
                'name' => ['en' => 'Seed Team vs Seed Team', 'ar' => 'Seed Team vs Seed Team'],
                'date' => now()->addDays(7)->toDateString(),
                'full_date' => now()->addDays(7)->setHour(20)->setMinute(0)->toIso8601String(),
                'link' => '#',
                'currency_code' => 'USD',
                'stadium_id' => $stadium->id,
                'league_id' => $league->id,
                'team1_id' => $team->id,
                'team2_id' => $team->id,
                'terms_and_conditions' => ['en' => 'Seed terms', 'ar' => 'Seed terms'],
                'about_event' => ['en' => 'Seed event description', 'ar' => 'Seed event description'],
                'is_popular' => true,
            ];

            if ($tenantId && Schema::hasColumn('events', 'tenant_id')) {
                $eventPayload['tenant_id'] = $tenantId;
            }

            $event = Event::query()->create($eventPayload);
        }

        $ticket = Ticket::query()->first();
        if (!$ticket) {
            $ticketPayload = [
                'event_id' => $event->id,
                'football_ticket_net_id' => 'seed-ticket-1',
                'price' => 99.00,
                'currency_code' => 'USD',
                'fee' => 5.00,
                'max_tickets' => 10,
                'is_singles' => true,
                'is_sold_out' => false,
                'type' => 'Electronic Ticket',
                'split_type' => 'Pairs Guaranteed',
                'link' => '#',
                'description' => 'Seed ticket',
                'category' => ['en' => 'Standard', 'ar' => 'Standard'],
                'fee_for_quantities' => [['qty' => 1, 'fee' => 5]],
                'custom_price' => null,
                'color' => '#1D4ED8',
            ];

            if ($tenantId && Schema::hasColumn('tickets', 'tenant_id')) {
                $ticketPayload['tenant_id'] = $tenantId;
            }

            $ticket = Ticket::query()->create($ticketPayload);
        }

        $news = News::query()->first();
        if (!$news) {
            $news = News::query()->create([
                'title' => ['en' => 'Seed News', 'ar' => 'Seed News'],
                'description' => ['en' => 'Seed news description', 'ar' => 'Seed news description'],
                'image' => 'website-assets/assets/images/banner.png',
                'reading_time' => 3,
                'admin_id' => $admin->id,
            ]);
        }

        Page::query()->firstOrCreate(
            ['slug' => 'seed-page'],
            [
                'title' => 'Seed Page',
                'content' => ['en' => 'Seed page content', 'ar' => 'محتوى صفحة تجريبية'],
            ]
        );

        Faq::query()->firstOrCreate(
            ['question->en' => 'How do I buy tickets?'],
            [
                'question' => ['en' => 'How do I buy tickets?', 'ar' => 'How do I buy tickets?'],
                'answer' => ['en' => 'Choose event, then checkout.', 'ar' => 'Choose event, then checkout.'],
            ]
        );

        Contact::query()->firstOrCreate(
            ['email' => 'contact-seed@example.com'],
            [
                'name' => 'Seed Contact',
                'message' => 'Seed contact message',
            ]
        );

        Message::query()->firstOrCreate(
            ['title' => 'Seed Message'],
            [
                'user_id' => $user->id,
                'type' => Message::TYPE_FEEDBACK,
                'message' => 'Seed feedback message',
            ]
        );

        Option::query()->firstOrCreate(
            ['key' => 'seed_site_notice'],
            [
                'value' => 'Welcome to TicketGoo',
                'type' => 'text',
                'group' => 'general',
            ]
        );

        $promoPayload = [
            'code' => 'SEED10',
            'discount_type' => 'percent',
            'discount_amount' => 10,
            'starts_at' => now()->toDateString(),
            'ends_at' => now()->addMonth()->toDateString(),
            'game_type_id' => $gameType->id,
            'league_id' => $league->id,
            'team_id' => $team->id,
            'max_uses' => 100,
            'used' => 0,
        ];

        if ($tenantId && Schema::hasColumn('promo_codes', 'tenant_id')) {
            $promoPayload['tenant_id'] = $tenantId;
        }

        $promo = PromoCode::query()->firstOrCreate(
            ['code' => 'SEED10'],
            $promoPayload
        );

        $orderPayload = [
            'event_id' => $event->id,
            'user_id' => $user->id,
            'promo_code_id' => $promo->id,
            'status' => 'in_review',
            'pay_status' => 'unpaid',
            'status_note' => 'Seed order created',
            'total' => 99,
            'discount' => 10,
            'final_total' => 89,
            'email' => $user->email,
            'phone' => $user->phone,
            'is_gift' => false,
            'is_first_time' => true,
            'seating_preference' => true,
        ];

        if ($tenantId && Schema::hasColumn('orders', 'tenant_id')) {
            $orderPayload['tenant_id'] = $tenantId;
        }

        $order = Order::query()->firstOrCreate(
            ['event_id' => $event->id, 'user_id' => $user->id],
            $orderPayload
        );

        OrderTicket::query()->firstOrCreate(
            ['order_id' => $order->id, 'ticket_id' => $ticket->id],
            [
                'quantity' => 1,
                'unit_price' => 99,
                'total_price' => 99,
            ]
        );

        OrderStatusNote::query()->firstOrCreate(
            ['order_id' => $order->id, 'status' => 'in_review'],
            ['note' => 'Seed order status note']
        );

        NewsComment::query()->firstOrCreate(
            ['news_id' => $news->id, 'name' => 'Seed Visitor'],
            [
                'comment' => 'Great article!',
                'status' => 'approved',
            ]
        );

        $map = StadiumMap::query()->firstOrCreate(
            ['stadium_id' => $stadium->id],
            [
                'svg_url' => 'stadiums/seed-stadium.svg',
            ]
        );

        StadiumMapSection::query()->firstOrCreate(
            ['stadium_map_id' => $map->id, 'name' => 'Seed Section'],
            ['svg_path' => 'seed-section']
        );

        if ($tenantId && Schema::hasTable('site_settings')) {
            SiteSetting::query()->firstOrCreate(
                ['tenant_id' => $tenantId, 'key' => 'homepage.hero_title'],
                ['value' => 'Your Ultimate Ticket Hub']
            );
        }
    }

    private function ensureTenant(): ?Tenant
    {
        if (!Schema::hasTable('tenants')) {
            return null;
        }

        $tenant = Tenant::query()->first();

        if ($tenant) {
            return $tenant;
        }

        return Tenant::query()->create([
            'id' => (string) Str::uuid(),
            'data' => [
                'name' => 'Seed Tenant',
            ],
        ]);
    }
}
