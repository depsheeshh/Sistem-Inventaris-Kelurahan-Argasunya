<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->latest()->get();
        $roles = Role::orderBy('name')->get();
        return view('users.index', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'nama'     => 'required|string|max:100',
            'password' => 'required|min:6',
            'role'     => 'required|exists:roles,name',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Upload foto jika ada
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('users', 'public');
        }

        $user = User::create([
            'username' => $request->username,
            'nama'     => $request->nama,
            'password' => $request->password,
            'foto'     => $fotoPath,
        ]);

        // Assign role sesuai pilihan
        $user->assignRole($request->role);

        return redirect('/users')->with('success', 'User berhasil dibuat dengan role ' . $request->role);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'nama'     => 'required|string|max:100',
            'password' => 'nullable|min:6',
            'role'     => 'required|exists:roles,name',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Upload foto baru jika ada
        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }
            $user->foto = $request->file('foto')->store('users', 'public');
        }

        $user->username = $request->username;
        $user->nama     = $request->nama;
        if ($request->filled('password')) {
            $user->password = $request->password;
        }
        $user->save();

        // Update role
        $user->syncRoles([$request->role]);

        return redirect('/users')->with('success', 'User berhasil diupdate');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Hapus foto jika ada
        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->delete();

        return redirect('/users')->with('success', 'User berhasil dihapus');
    }
}
