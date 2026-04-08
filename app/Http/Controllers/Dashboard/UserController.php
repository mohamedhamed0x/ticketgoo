<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\UploadController;
use App\Http\Controllers\Controller;

use App\Http\Requests\Dashboard\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
#[Middleware('auth:admin')]

class UserController extends Controller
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
        $users = User::where(function($q)use($request){

            if ($request->has('text')  && $request->text != null  && $request->text != ''){
                $q->where('name','like', '%'.$request->text.'%')->orWhere('email','like', '%'.$request->text.'%')->orWhere('phone','like', '%'.$request->text.'%');
            }

        })->paginate(10);
        return view('dashboard.users.index', compact('users'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $user=new User();

        return view('dashboard.users.create',compact('user'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(UserRequest $request)
    {
        $request->validate([
            'phone' => ['regex:/^\+\d{6,15}$/'],
        ]);

        $requests=$request->all();
        if ($request->hasFile('image')) {
            $requests['image'] = UploadController::uploadImage($request);
            $request->files->remove('image');
        }

        $requests['password']=Hash::make($request->password);
        User::create($requests);
        toast(__('Added successfully'),'success');
        return redirect(route('dashboard.users.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {

        $user = User::findOrFail($id);

        return view('dashboard.users.show',compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {

        $user = User::findOrFail($id);

        return view('dashboard.users.edit',compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update($id,UserRequest $request)
    {

        $requests=$request->all();
        if ($request->hasFile('image')) {
            $requests['image'] = UploadController::uploadImage($request);
            $request->files->remove('image');
        }
        if(!is_null($request->password)){
            $requests['password']=Hash::make($request->password);
        }else{
            unset($requests['password']);
        }
        $user = User::find($id);
        $user->fill($requests)->save();
        toast(__('Edited successfully'),'success');
        return redirect(route('dashboard.users.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy($id)
    {
        $user= User::findOrFail($id);
        $user->delete();
        toast(__('Deleted successfully'),'success');
        return redirect(route('dashboard.users.index'));
    }

}


