<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class createPermissions extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::table('permissions')->insert(['name' => 'show users','group'=>'users','guard_name'=>'admin']);
        DB::table('permissions')->insert(['name' => 'add users','group'=>'users','guard_name'=>'admin']);
        DB::table('permissions')->insert(['name' => 'edit users','group'=>'users','guard_name'=>'admin']);
        DB::table('permissions')->insert(['name' => 'delete users','group'=>'users','guard_name'=>'admin']);

        DB::table('permissions')->insert(['name' => 'show admins','group'=>'admins','guard_name'=>'admin']);
        DB::table('permissions')->insert(['name' => 'add admins','group'=>'admins','guard_name'=>'admin']);
        DB::table('permissions')->insert(['name' => 'edit admins','group'=>'admins','guard_name'=>'admin']);
        DB::table('permissions')->insert(['name' => 'delete admins','group'=>'admins','guard_name'=>'admin']);

        DB::table('permissions')->insert(['name' => 'show roles','group'=>'roles','guard_name'=>'admin']);
        DB::table('permissions')->insert(['name' => 'add roles','group'=>'roles','guard_name'=>'admin']);
        DB::table('permissions')->insert(['name' => 'edit roles','group'=>'roles','guard_name'=>'admin']);
        DB::table('permissions')->insert(['name' => 'delete roles','group'=>'roles','guard_name'=>'admin']);
    }
}
