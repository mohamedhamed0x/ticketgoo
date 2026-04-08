<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UploadController;
use App\Http\Requests\Dashboard\LeagueRequest;
use App\Models\GameType;
use App\Models\League;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
#[Middleware('auth:admin')]

class LeagueController extends Controller
{

    /**
     * Create a new controller instance.
     *
     * @return void
     */


    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {

        $leagues = League::where(function($q)use($request){

            if ($request->has('text')  && $request->text != null  && $request->text != ''){
                $q->where('name','like', '%'.$request->text.'%');
            }
        })->paginate(10);

        return view('dashboard.leagues.index', compact('leagues'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $league = new League();
        $gameTypes = GameType::pluck('name', 'id');
        return view('dashboard.leagues.create', compact('league', 'gameTypes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(LeagueRequest $request)
    {

        $requests = $request->all();
        $requests['is_popular'] = $request->boolean('is_popular');
        if ($request->hasFile('image')) {
            $requests['image'] = UploadController::uploadImage($request);
            $request->files->remove('image');
        }
        $league = League::create($requests);

        toast(__('Added successfully'),'success');
        return redirect(route('dashboard.leagues.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {

        $league = League::findOrFail($id);

        return view('dashboard.leagues.show',compact('league'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $league = League::findOrFail($id);
        $gameTypes = GameType::pluck('name', 'id');
        return view('dashboard.leagues.edit', compact('league', 'gameTypes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update($id, LeagueRequest $request)
    {

        $requests=$request->all();
        $requests['is_popular'] = $request->boolean('is_popular');
        if ($request->hasFile('image')) {
            $requests['image'] = UploadController::uploadImage($request);
            $request->files->remove('image');
        }
        $league = League::findOrFail($id);
        $league->fill($requests)->save();
        toast(__('Edited successfully'),'success');
        return redirect(route('dashboard.leagues.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {

        $league= League::findOrFail($id);
        if ($league->football_ticket_net_id != null) {
            toast(__('Can not delete league from 3rd party'),'danger');
            return redirect(route('dashboard.leagues.index'));
        }
        if ($league->events->count() > 0 ) {
            toast(__('Can not delete league has events'),'danger');
            return redirect(route('dashboard.leagues.index'));
        }


        $league->delete();
        toast(__('Deleted successfully'),'success');
        return redirect(route('dashboard.leagues.index'));
    }

}
