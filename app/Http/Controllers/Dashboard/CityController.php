<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\UploadController;
use App\Http\Controllers\Controller;

use App\Http\Requests\CityRequest;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
#[Middleware('auth:admin')]

class CityController extends Controller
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
        $cities = City::where(function($q)use($request){

            if ($request->has('text')  && $request->text != null  && $request->text != ''){
                $q->where('name','like', '%'.$request->text.'%');
            }
        })->paginate(10);
        return view('dashboard.cities.index', compact('cities'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $city=new City();

        return view('dashboard.cities.create',compact('city'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(CityRequest $request)
    {
        $requests=$request->all();


        $city = City::create($requests);
        toast(__('Added successfully'),'success');
        return redirect(route('dashboard.cities.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {

        $city = City::findOrFail($id);

        return view('dashboard.cities.show',compact('city'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {

        $city = City::findOrFail($id);

        return view('dashboard.cities.edit',compact('city'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update($id,CityRequest $request)
    {

        $requests=$request->except('role');


        $city = City::find($id);
        $city->fill($requests)->save();
        toast(__('Edited successfully'),'success');
        return redirect(route('dashboard.cities.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy($id)
    {
        $city= City::findOrFail($id);

        if ($city->units->count > 0){
            toast(__('Can not delete Unit type, Already has units'),'danger');
            return back();
        }
        $city->delete();
        toast(__('Deleted successfully'),'success');
        return redirect(route('dashboard.cities.index'));
    }


}


