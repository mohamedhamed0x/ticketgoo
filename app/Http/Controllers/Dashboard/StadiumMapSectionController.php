<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Stadium;
use App\Models\StadiumMapSection;
use App\Models\Ticket;
use Illuminate\Http\Request;

class StadiumMapSectionController extends Controller
{
    public function store(Request $request, Stadium $stadium)
    {
        $map = $stadium->map;
        if (! $map) {
            toast(__('Stadium map not found'), 'danger');
            return redirect()->route('dashboard.stadiums.map.edit', $stadium);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'svg_path' => 'nullable|string',
            'map_section_ids' => 'nullable|array',
            'map_section_ids.*' => 'string',
        ]);

        $map->sections()->create($data);

        toast(__('Added successfully'), 'success');
        return redirect()->route('dashboard.stadiums.map.edit', $stadium);
    }

    public function update(Request $request, Stadium $stadium, StadiumMapSection $section)
    {
        $map = $stadium->map;
        if (! $map || $section->stadium_map_id !== $map->id) {
            abort(404);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'map_section_ids' => 'nullable|array',
            'map_section_ids.*' => 'string',
        ]);

        $section->update($data);

        toast(__('Updated successfully'), 'success');
        return redirect()->route('dashboard.stadiums.map.edit', $stadium);
    }

    public function destroy(Stadium $stadium, StadiumMapSection $section)
    {
        $map = $stadium->map;
        if (! $map || $section->stadium_map_id !== $map->id) {
            abort(404);
        }

        Ticket::where('stadium_map_section_id', $section->id)
            ->update(['stadium_map_section_id' => null]);

        $section->delete();

        toast(__('Deleted successfully'), 'success');
        return redirect()->route('dashboard.stadiums.map.edit', $stadium);
    }
}

