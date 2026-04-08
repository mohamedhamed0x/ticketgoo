<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $name = (string) env('ADMIN_NAME', 'Super Admin');
        $email = (string) env('ADMIN_EMAIL', 'admin@example.com');
        $password = (string) env('ADMIN_PASSWORD', 'password');

        $admin = Admin::withTrashed()->firstOrNew([
            'email' => $email,
        ]);

        if ($admin->trashed()) {
            $admin->restore();
        }

        $admin->name = $name;
        $admin->password = Hash::make($password);
        $admin->email_verified_at = now();
        $admin->save();
    }
}