<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\UploadController;
use App\Http\Controllers\Controller;
use Illuminate\Routing\Middleware\Authorize;
use App\Http\Requests\Dashboard\AdminRequest;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


#[Middleware('auth:admin')]

class AdminController extends Controller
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
        $admins = Admin::where(function($q)use($request){

            if ($request->has('text')  && $request->text != null  && $request->text != ''){
                $q->where('name','like', '%'.$request->text.'%')->orWhere('email','like', '%'.$request->text.'%')->orWhere('phone','like', '%'.$request->text.'%');
            }
        })->paginate(10);
        return view('dashboard.admins.index', compact('admins'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $admin=new Admin();

        return view('dashboard.admins.create',compact('admin'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(AdminRequest $request)
    {
        $requests=$request->except('role');
        if ($request->hasFile('image')) {
            $requests['image'] = UploadController::uploadImage($request);
            $request->files->remove('image');
        }

        $requests['password']=Hash::make($request->password);
        $admin = Admin::create($requests);
        $admin->syncRoles($request->role);

        toast(__('Added successfully'),'success');
        return redirect(route('dashboard.admins.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {

        $admin = Admin::findOrFail($id);

        return view('dashboard.admins.show',compact('admin'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {

        $admin = Admin::findOrFail($id);

        return view('dashboard.admins.edit',compact('admin'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update($id,AdminRequest $request)
    {

        $requests=$request->except('role');
        if ($request->hasFile('image')) {
            $requests['image'] = UploadController::uploadImage($request);
            $request->files->remove('image');
        }
        if(!is_null($request->password)){
            $requests['password']=Hash::make($request->password);
        }else{
            unset($requests['password']);
        }
        $admin = Admin::find($id);
        $admin->fill($requests)->save();
        $admin->syncRoles($request->role);

        toast(__('Edited successfully'),'success');
        return redirect(route('dashboard.admins.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy($id)
    {
        if ($id == Auth::id()){
            toast(__('Can not delete yourself'),'danger');
            return back();
        }
        $admin= Admin::findOrFail($id);
        $admin->delete();
        toast(__('Deleted successfully'),'success');
        return redirect(route('dashboard.admins.index'));
    }


}


