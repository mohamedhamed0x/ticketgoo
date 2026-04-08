<?php

use App\Models\Admin;
use App\Models\Stadium;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

it('uploads stadium map', function () {
    Storage::fake('public');

    $admin = Admin::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
    ]);

    config(['app.key' => Str::random(32)]);

    $stadium = Stadium::create([
        'name' => ['en' => 'Test Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $this->actingAs($admin, 'admin');

    $file = UploadedFile::fake()->create('map.svg', 10, 'image/svg+xml');

    $response = $this->post(route('dashboard.stadiums.map.store', $stadium), [
        'map' => $file,
    ]);

    $response->assertRedirect(route('dashboard.stadiums.map.edit', $stadium));

    $filename = Str::slug($stadium->name) . '.svg';
    Storage::disk('public')->assertExists('stadiums/' . $filename);
    $this->assertDatabaseHas('stadium_maps', [
        'stadium_id' => $stadium->id,
        'svg_url' => 'storage/stadiums/' . $filename,
    ]);
});

