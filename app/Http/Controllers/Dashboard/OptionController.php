<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;

use Appstract\Options\Option;
use Illuminate\Http\Request;

class OptionController extends Controller
{
    #[Middleware('auth:adminaa')]


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index(Request $request)
    {

        $options = \App\Models\Option::where(function ($q) use($request){
            if ($request->has('group')){
                $q->where('group',$request->group);
            }
        })->get();

        return view('dashboard.system-options.index',compact('options'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $option = Option::findOrFail($id);

        return view('dashboard.system-options.edit',compact('option'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update()
    {
        option([request()->key => request()->value]);
        toast(__('Edited successfully'),'success');
        //return redirect()->back();
        return redirect(route('dashboard.system-options.index'));
    }

}
