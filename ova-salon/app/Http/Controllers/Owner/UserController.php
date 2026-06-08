<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        logActivity('Owner membuka halaman manajemen user');

        $users = User::all();
        return view('owner.users', compact('users'));
    }

    public function store(Request $request)
    {
        // VALIDASI
        $request->validate([

            'name' => 'required',

            // EMAIL TIDAK BOLEH SAMA
            'email' => 'required|email|unique:users,email',

            // PASSWORD MINIMAL 8 KARAKTER
            'password' => 'required|min:8',

            'role' => 'required'

        ], [

            'email.unique' => 'Email sudah digunakan',

            'password.min' => 'Password minimal 8 karakter'

        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password)
        ]);

        logActivity('Owner menambah user: ' . $request->name);

        return redirect()->back()->with('success','User berhasil ditambahkan');
    }

    public function update(Request $request, User $user)
    {
        $user->update([
            'role' => $request->role
        ]);

        logActivity('Owner mengubah role user: ' . $user->name);

        return redirect()->back()->with('success','Role user berhasil diubah');
    }

    public function destroy(User $user)
    {
        $user->delete();

        logActivity('Owner menghapus user: ' . $user->name);

        return redirect()->back()->with('success','User berhasil dihapus');
    }
}