<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UploadController;
use App\Http\Requests\Dashboard\StadiumRequest;
use App\Models\Stadium;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StadiumController extends Controller
{
    public function index(Request $request)
    {
        $stadiums = Stadium::query();

        if ($request->has('text') && $request->text != null && $request->text != '') {
            $stadiums->whereRaw('LOWER(name) LIKE ?', ['%' . Str::lower($request->text) . '%']);
        }

        if ($request->has('city') && $request->city != null && $request->city != '') {
            $stadiums->whereRaw('LOWER(city) LIKE ?', ['%' . Str::lower($request->city) . '%']);
        }

        if ($request->has('city') && $request->city != null && $request->city != '') {
            $stadiums->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->has('has_map') && $request->has_map !== null && $request->has_map !== '') {
            if ($request->has_map == '1') {
                $stadiums->whereHas('map');
            } elseif ($request->has_map == '0') {
                $stadiums->doesntHave('map');
            }
        }

        $stadiums = $stadiums->paginate(10);

        return view('dashboard.stadiums.index', compact('stadiums'));
    }

    public function create()
    {
        $stadium = new Stadium();
        return view('dashboard.stadiums.create', compact('stadium'));
    }

    public function store(StadiumRequest $request)
    {
        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = UploadController::uploadImage($request);
            $request->files->remove('image');
        }
        if ($request->hasFile('map_image')) {
            $data['map_image'] = UploadController::uploadImage($request, 'map_image');
            $request->files->remove('map_image');
        }
        Stadium::create($data);
        toast(__('Added successfully'), 'success');
        return redirect(route('dashboard.stadiums.index'));
    }

    public function edit($id)
    {
        $stadium = Stadium::findOrFail($id);
        return view('dashboard.stadiums.edit', compact('stadium'));
    }

    public function update($id, StadiumRequest $request)
    {
        $stadium = Stadium::findOrFail($id);
        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = UploadController::uploadImage($request);
            $request->files->remove('image');
        }
        if ($request->hasFile('map_image')) {
            $data['map_image'] = UploadController::uploadImage($request, 'map_image');
            $request->files->remove('map_image');
        }
        $stadium->fill($data)->save();
        toast(__('Edited successfully'), 'success');
        return redirect(route('dashboard.stadiums.index'));
    }

    public function destroy($id)
    {
        $stadium = Stadium::findOrFail($id);
        if ($stadium->football_ticket_net_id != null) {
            toast(__('Can not delete stadium from 3rd party'), 'danger');
            return redirect(route('dashboard.stadiums.index'));
        }
        if ($stadium->events()->count() > 0) {
            toast(__('Can not delete stadium has events'), 'danger');
            return redirect(route('dashboard.stadiums.index'));
        }
        $stadium->delete();
        toast(__('Deleted successfully'), 'success');
        return redirect(route('dashboard.stadiums.index'));
    }
}

