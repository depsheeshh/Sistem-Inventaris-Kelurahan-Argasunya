<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        return view('roles.index', compact('roles','permissions'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:roles,name']);
        Role::create(['name' => $request->name]);
        return redirect('/roles')->with('success','Role berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $request->validate(['name' => 'required|unique:roles,name,'.$role->id]);
        $role->update(['name' => $request->name]);
        return redirect('/roles')->with('success','Role berhasil diperbarui');
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        if (in_array($role->name, ['Admin', 'Petugas', 'Lurah'])) {
            return back()->with('error', 'Role bawaan sistem (' . $role->name . ') tidak dapat dihapus.');
        }

        $role->delete();
        return redirect('/roles')->with('success', 'Role berhasil dihapus');
    }

    public function assignPermissions(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $role->syncPermissions($request->permissions ?? []);
        return redirect('/roles')->with('success','Permissions berhasil diupdate untuk role '.$role->name);
    }
}
