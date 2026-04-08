<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;


class RoleController extends Controller
//    implements HasMiddleware
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {


        $roles = Role::all();

        return view('dashboard.roles.index',compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $role=new Role();
        $permissions = Permission::pluck('name', 'id');

        return view('dashboard.roles.create',compact('role','permissions'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
//        return $request->permissions;
        $requests=$request->except('permissions');
        $role = Role::create($requests);
        $role->syncPermissions($request->permissions);

        toast(__('Added successfully'),'success');
        return redirect(route('dashboard.roles.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        abort('404');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $role = Role::findOrFail($id);
        $permissions = Permission::pluck('name', 'id');

        return view('dashboard.roles.edit',compact('role','permissions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $requests=$request->except('permissions');

        $role = Role::find($id);
         $role->fill($requests)->save();
        $role->syncPermissions($request->permissions);


        toast(__('Edited successfully'),'success');
        return redirect(route('dashboard.roles.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $role= Role::findOrFail($id);
        $role->delete();
        toast(__('Deleted successfully'),'success');
        return redirect(route('dashboard.roles.index'));
    }

//    public static function middleware(): array
//    {
//        return [
//            ['middleware' => 'auth:admin'],
//            ['middleware' => 'can:show roles', 'only' => ['index', 'show']],
//            ['middleware' => 'can:add roles', 'only' => ['create', 'store']],
//            ['middleware' => 'can:edit roles', 'only' => ['edit', 'update']],
//            ['middleware' => 'can:delete roles', 'only' => ['destroy']],
//        ];
//    }
}
