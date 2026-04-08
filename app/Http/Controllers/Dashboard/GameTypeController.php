<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UploadController;
use App\Http\Requests\Dashboard\GameTypeRequest;
use App\Models\GameType;
use App\Models\League;
use Illuminate\Http\Request;
#[Middleware('auth:admin')]
class GameTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $gameTypes = GameType::paginate(10);
        return view('dashboard.game-types.index', compact('gameTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $gameType = new GameType();
        $leagues = League::all();
        return view('dashboard.game-types.create', compact('gameType', 'leagues'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GameTypeRequest $request)
    {
        $requests = $request->all();
        if ($request->hasFile('thumbnail')) {
            $requests['thumbnail'] = UploadController::uploadImage($request, 'thumbnail');
            $request->files->remove('thumbnail');
        }
        if ($request->hasFile('image')) {
            $requests['image'] = UploadController::uploadImage($request);
            $request->files->remove('image');
        }
        if ($request->hasFile('video')) {
            $requests['video'] = UploadController::uploadMedia($request, 'video');
            $request->files->remove('video');
        }
        $gameType = GameType::create($requests);
        toast(__('Added successfully'),'success');
        return redirect(route('dashboard.game-types.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $gameType = GameType::findOrFail($id);
        return view('dashboard.game-types.show', compact('gameType'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $gameType = GameType::findOrFail($id);
        $leagues = League::all();
        return view('dashboard.game-types.edit', compact('gameType', 'leagues'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, GameTypeRequest $request)
    {
        $requests = $request->all();
        if ($request->hasFile('thumbnail')) {
            $requests['thumbnail'] = UploadController::uploadImage($request, 'thumbnail');
            $request->files->remove('thumbnail');
        }
        if ($request->hasFile('image')) {
            $requests['image'] = UploadController::uploadImage($request);
            $request->files->remove('image');
        }
        if ($request->hasFile('video')) {
            $requests['video'] = UploadController::uploadMedia($request, 'video');
            $request->files->remove('video');
        }
        $gameType = GameType::findOrFail($id);
        $gameType->fill($requests)->save();
        toast(__('Edited successfully'),'success');
        return redirect(route('dashboard.game-types.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $gameType = GameType::findOrFail($id);
        $gameType->delete();
        toast(__('Deleted successfully'),'success');
        return redirect(route('dashboard.game-types.index'));
    }
}

