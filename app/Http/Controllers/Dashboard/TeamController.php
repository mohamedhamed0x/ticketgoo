<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UploadController;
use App\Http\Requests\Dashboard\TeamRequest;
use App\Models\Event;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

#[Middleware('auth:admin')]
class TeamController extends Controller
{
    public function index(Request $request)
    {
        $teams = Team::where(function ($q) use ($request) {
            if ($request->has('text') && $request->text != null && $request->text != '') {
                $q->where('name', 'like', '%' . $request->text . '%');
            }
        })->paginate(10);

        return view('dashboard.teams.index', compact('teams'));
    }

    public function create()
    {
        $team = new Team();
        return view('dashboard.teams.create', compact('team'));
    }

    public function store(TeamRequest $request)
    {
        $requests = $request->all();
        $requests['is_popular'] = $request->boolean('is_popular');
        if ($request->hasFile('image')) {
            $requests['image'] = UploadController::uploadImage($request);
            $request->files->remove('image');
        }
        Team::create($requests);

        toast(__('Added successfully'), 'success');
        return redirect(route('dashboard.teams.index'));
    }

    public function show($id)
    {
        $team = Team::findOrFail($id);
        return view('dashboard.teams.show', compact('team'));
    }

    public function edit($id)
    {
        $team = Team::findOrFail($id);
        return view('dashboard.teams.edit', compact('team'));
    }

    public function update($id, TeamRequest $request)
    {
        $requests = $request->all();
        $requests['is_popular'] = $request->boolean('is_popular');
        if ($request->hasFile('image')) {
            $requests['image'] = UploadController::uploadImage($request);
            $request->files->remove('image');
        }
        $team = Team::findOrFail($id);
        $team->fill($requests)->save();

        toast(__('Edited successfully'), 'success');
        return redirect(route('dashboard.teams.index'));
    }

    public function destroy($id)
    {
        $team = Team::findOrFail($id);
        if ($team->football_ticket_net_id != null) {
            toast(__('Can not delete team from 3rd party'), 'danger');
            return redirect(route('dashboard.teams.index'));
        }
        if (Event::where('team1_id', $team->id)->orWhere('team2_id', $team->id)->count() > 0) {
            toast(__('Can not delete team has events'), 'danger');
            return redirect(route('dashboard.teams.index'));
        }
        $team->delete();
        toast(__('Deleted successfully'), 'success');
        return redirect(route('dashboard.teams.index'));
    }
}
