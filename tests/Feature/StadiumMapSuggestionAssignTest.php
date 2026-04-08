<?php
use App\Models\{Admin, Stadium};
use Illuminate\Support\Facades\{File, Hash, Storage};
use Illuminate\Support\Str;

it('suggests existing maps and assigns selected one', function () {
    Storage::fake('public');
    File::ensureDirectoryExists(public_path('stadiums/ytn'));
    File::put(public_path('stadiums/ytn/SAMPLE-STADIUM.svg'), '<svg></svg>');

    $admin = Admin::create([
        'name' => 'Admin',
        'email' => 'admin3@example.com',
        'password' => Hash::make('password'),
    ]);

    config(['app.key' => Str::random(32)]);

    $stadium = Stadium::create([
        'name' => ['en' => 'Sample Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $this->actingAs($admin, 'admin');

    $response = $this->get(route('dashboard.stadiums.map.edit', $stadium));
    $response->assertStatus(200);
    $response->assertSee('SAMPLE-STADIUM.svg');

    $response = $this->post(route('dashboard.stadiums.map.store', $stadium), [
        'existing_map' => 'stadiums/ytn/SAMPLE-STADIUM.svg',
    ]);

    $response->assertRedirect(route('dashboard.stadiums.map.edit', $stadium));

    $filename = Str::slug($stadium->name) . '.svg';
    Storage::disk('public')->assertExists('stadiums/' . $filename);
    $this->assertDatabaseHas('stadium_maps', [
        'stadium_id' => $stadium->id,
        'svg_url' => 'storage/stadiums/' . $filename,
    ]);

    File::delete(public_path('stadiums/ytn/SAMPLE-STADIUM.svg'));
});
