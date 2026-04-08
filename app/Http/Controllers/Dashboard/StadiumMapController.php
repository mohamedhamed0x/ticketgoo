<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\{Stadium, Ticket};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StadiumMapController extends Controller
{
    public function assignIndex()
    {

        $lftPath = public_path('stadiums/lft');
        $lftMaps = File::exists($lftPath)
            ? collect(File::files($lftPath))
                ->filter(fn ($file) => Str::endsWith(Str::lower($file->getFilename()), '.svg'))
                ->map(fn ($file) => $file->getFilename())
                ->values()
            : collect();

        $ytnPath = public_path('stadiums/ytn');
        $ytnMaps = File::exists($ytnPath)
            ? collect(File::files($ytnPath))
                ->filter(fn ($file) => Str::endsWith(Str::lower($file->getFilename()), '.svg'))
                ->map(fn ($file) => $file->getFilename())
                ->values()
            : collect();

        $newPath = public_path('stadiums/new');
        $newMaps = File::exists($newPath)
            ? collect(File::files($newPath))
                ->filter(fn ($file) => Str::endsWith(Str::lower($file->getFilename()), '.svg'))
                ->map(fn ($file) => $file->getFilename())
                ->values()
            : collect();

        $stadiums = Stadium::with('map')->get();

        return view('dashboard.stadiums.assign-map', compact('lftMaps', 'ytnMaps', 'newMaps', 'stadiums'));
    }

    public function assignStore(Request $request)
    {
        $request->validate([
            'stadium_id' => ['required', 'exists:stadiums,id'],
            'map' => ['required', 'string'],
            'provider' => ['required', 'in:lft,ytn,new'],
        ]);

        $stadium = Stadium::findOrFail($request->stadium_id);
        $file = $request->map;
        $sourcePath = public_path('stadiums/' . $request->provider . '/' . $file);

        if (! File::exists($sourcePath)) {
            return back()->withErrors(['map' => __('Map file not found.')]);
        }

        $filename = Str::slug($stadium->name) . '.svg';
        $destinationPath = 'stadiums/' . $filename;

        Storage::disk('public')->put($destinationPath, File::get($sourcePath));
        File::delete($sourcePath);

        $existingMap = $stadium->map;

        if ($existingMap) {
            $sectionIds = $existingMap->sections()->pluck('id');

            if ($sectionIds->isNotEmpty()) {
                Ticket::whereIn('stadium_map_section_id', $sectionIds)
                    ->update(['stadium_map_section_id' => null]);

                $existingMap->sections()->delete();
            }
        }

        $map = $stadium->map()->updateOrCreate([], [
            'svg_url' => 'storage/' . $destinationPath,
        ]);

        $tickets = Ticket::whereHas('event', fn ($q) => $q->where('stadium_id', $stadium->id))
            ->whereNotNull('description')
            ->where('description', '!=', '')
            ->whereNull('stadium_map_section_id')
            ->with('event')
            ->get();

        $sections = $map->sections()->get();

        foreach ($tickets as $ticket) {
            $description = trim($ticket->description);

            $match = $sections->first(function ($section) use ($description) {
                return Str::lower($section->name) === Str::lower($description);
            });

            if (! $match) {
                $match = $map->sections()->create(['name' => $description]);
                $sections->push($match);
            }

            $ticket->stadium_map_section_id = $match->id;
            $ticket->save();
        }

        toast(__('Map assigned successfully.'), 'success');

        return redirect()->route('dashboard.stadiums.map.assign.index');
    }
    public function edit(Stadium $stadium)
    {
        $map = $stadium->map;
        $sections = $map?->sections()->get() ?? collect();

        $suggestedMaps = collect();

        if (! $map) {
            $words = Str::of($stadium->name)->slug()->explode('-')->filter();
            $dirs = [public_path('stadiums/lft'), public_path('stadiums/ytn')];

            $suggestedMaps = collect($dirs)
                ->filter(fn ($dir) => File::exists($dir))
                ->flatMap(fn ($dir) => File::files($dir))
                ->filter(fn ($file) => Str::endsWith(Str::lower($file->getFilename()), '.svg'))
                ->map(fn ($file) => [
                    'path' => Str::after($file->getPathname(), public_path() . '/'),
                    'filename' => $file->getFilename(),
                ])
                ->filter(function ($file) use ($words) {
                    $name = Str::lower(Str::before($file['filename'], '.svg'));
                    foreach ($words as $word) {
                        if (Str::contains($name, $word)) {
                            return true;
                        }
                    }
                    return false;
                })
                ->values();
        }

        return view('dashboard.stadiums.map', compact('stadium', 'sections', 'suggestedMaps'));
    }

    public function store(Request $request, Stadium $stadium)
    {
        $request->validate([
            'map' => ['required_without:existing_map', 'nullable', 'file', 'mimetypes:image/svg+xml'],
            'existing_map' => ['required_without:map', 'nullable', 'string'],
        ]);

        $filename = Str::slug($stadium->name) . '.svg';

        if ($request->hasFile('map')) {
            $path = $request->file('map')->storeAs('stadiums', $filename, 'public');
        } else {
            $existing = $request->input('existing_map');
            $sourcePath = public_path($existing);

            if (! File::exists($sourcePath)) {
                return back()->withErrors(['existing_map' => __('Map file not found.')]);
            }

            $destinationPath = 'stadiums/' . $filename;
            Storage::disk('public')->put($destinationPath, File::get($sourcePath));
            $path = $destinationPath;
        }

        $map = $stadium->map()->create([
            'svg_url' => 'storage/' . $path,
        ]);

        $tickets = Ticket::whereHas('event', fn ($q) => $q->where('stadium_id', $stadium->id))
            ->whereNotNull('description')
            ->where('description', '!=', '')
            ->whereNull('stadium_map_section_id')
            ->with('event')
            ->get();

        $sections = $map->sections;

        foreach ($tickets as $ticket) {
            $description = trim($ticket->description);

            $match = $sections->first(function ($section) use ($description) {
                return Str::lower($section->name) === Str::lower($description);
            });

            if (!$match) {
                $match = $map->sections()->create(['name' => $description]);
                $sections->push($match);
            }

            $ticket->stadium_map_section_id = $match->id;
            $ticket->save();
        }

        return redirect()->route('dashboard.stadiums.map.edit', $stadium)
            ->with('success', __('Map uploaded successfully.'));
    }

    public function destroy(Stadium $stadium)
    {
        $map = $stadium->map;

        if (! $map) {
            toast(__('Stadium map not found'), 'danger');
            return redirect()->route('dashboard.stadiums.map.edit', $stadium);
        }

        $sectionIds = $map->sections()->pluck('id');

        if ($sectionIds->isNotEmpty()) {
            Ticket::whereIn('stadium_map_section_id', $sectionIds)
                ->update(['stadium_map_section_id' => null]);

            $map->sections()->delete();
        }

        if ($map->svg_url) {
            $path = Str::after($map->svg_url, 'storage/');
            Storage::disk('public')->delete($path);
        }

        $map->delete();

        toast(__('Map deleted successfully.'), 'success');
        return redirect()->route('dashboard.stadiums.map.edit', $stadium);
    }
}
