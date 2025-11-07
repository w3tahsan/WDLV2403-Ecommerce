<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    function role_manager()
    {
        $permissions = Permission::all();
        $roles = Role::all();
        $users = User::all();
        return view('backend.role.role', [
            'permissions' => $permissions,
            'roles' => $roles,
            'users' => $users,
        ]);
    }
    function create_permission(Request $request)
    {
        Permission::create(['name' => $request->permission_name]);
        return back()->with('permission', 'New Permission Added');
    }
    function create_role(Request $request)
    {
        $role = Role::create(['name' => $request->role_name]);
        $role->givePermissionTo($request->permission);
        return back()->with('role', 'New role Created');
    }

    function assign_role(Request $request)
    {
        $user = User::find($request->user_id);
        $user->assignRole($request->role);
        return back();
    }

    function remove_role($id)
    {
        DB::table('model_has_roles')->where('model_id', $id)->delete();
        return back();
    }
}
