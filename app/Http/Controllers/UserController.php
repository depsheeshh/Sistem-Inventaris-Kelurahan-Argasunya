<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->get();
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
            'role'     => 'required',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Upload foto jika ada
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('users', 'public');
        }

        $user = User::create([
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'foto'     => $fotoPath,
        ]);

        // Assign role sesuai pilihan
        $user->assignRole($request->role);

        return redirect('/users')->with('success','User berhasil dibuat dengan role '.$request->role);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'username' => 'required|unique:users,username,'.$user->id,
            'role'     => 'required',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Upload foto baru jika ada
        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }
            $user->foto = $request->file('foto')->store('users', 'public');
        }

        $user->username = $request->username;
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        $user->save();

        // Update role
        $user->syncRoles([$request->role]);

        return redirect('/users')->with('success','User berhasil diupdate');
    }
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Hapus foto jika ada
        if ($user->foto) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($user->foto);
        }

        $user->delete();

        return redirect('/users')->with('success','User berhasil dihapus');
    }

}
