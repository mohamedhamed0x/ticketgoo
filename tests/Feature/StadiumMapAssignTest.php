<?php

use App\Models\Admin;
use App\Models\Stadium;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

it('assigns existing stadium map', function () {
    Storage::fake('public');
    File::ensureDirectoryExists(public_path('stadiums/lft'));
    File::put(public_path('stadiums/lft/existing.svg'), '<svg></svg>');

    $admin = Admin::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
    ]);

    config(['app.key' => Str::random(32)]);

    $stadium = Stadium::create([
        'name' => ['en' => 'Sample Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $this->actingAs($admin, 'admin');

    $response = $this->post(route('dashboard.stadiums.map.assign.store'), [
        'stadium_id' => $stadium->id,
        'map' => 'existing.svg',
        'provider' => 'lft',
    ]);

    $response->assertRedirect(route('dashboard.stadiums.map.assign.index'));

    $filename = Str::slug($stadium->name) . '.svg';
    Storage::disk('public')->assertExists('stadiums/' . $filename);
    $this->assertDatabaseHas('stadium_maps', [
        'stadium_id' => $stadium->id,
        'svg_url' => 'storage/stadiums/' . $filename,
    ]);
    $this->assertFileDoesNotExist(public_path('stadiums/lft/existing.svg'));
});

it('replaces current map when stadium already has one', function () {
    Storage::fake('public');
    File::ensureDirectoryExists(public_path('stadiums/lft'));
    File::put(public_path('stadiums/lft/new.svg'), '<svg>new</svg>');

    $admin = Admin::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
    ]);

    config(['app.key' => Str::random(32)]);

    $stadium = Stadium::create([
        'name' => ['en' => 'Sample Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $filename = Str::slug($stadium->name) . '.svg';
    Storage::disk('public')->put('stadiums/' . $filename, 'old');
    $stadium->map()->create(['svg_url' => 'storage/stadiums/' . $filename]);

    $this->actingAs($admin, 'admin');

    $response = $this->post(route('dashboard.stadiums.map.assign.store'), [
        'stadium_id' => $stadium->id,
        'map' => 'new.svg',
        'provider' => 'lft',
    ]);

    $response->assertRedirect(route('dashboard.stadiums.map.assign.index'));
    $this->assertSame('<svg>new</svg>', Storage::disk('public')->get('stadiums/' . $filename));
    $this->assertFileDoesNotExist(public_path('stadiums/lft/new.svg'));
});
it('displays file name under each map', function () {
    File::ensureDirectoryExists(public_path('stadiums/lft'));
    File::put(public_path('stadiums/lft/sample.svg'), '<svg></svg>');

    $admin = Admin::create([
        'name' => 'Admin',
        'email' => 'admin2@example.com',
        'password' => Hash::make('password'),
    ]);

    $this->actingAs($admin, 'admin');

    $response = $this->get(route('dashboard.stadiums.map.assign.index'));
    $response->assertStatus(200);
    $response->assertSee('sample.svg');

    File::delete(public_path('stadiums/lft/sample.svg'));
});

