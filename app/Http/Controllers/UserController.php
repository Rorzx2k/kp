<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('user.index', compact('users'));
    }

    public function create()
    {
        $roles = ['admin','apoteker', 'kasir'];
        return view('user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $name = $request->name;
        $email = $request->email;
        $password = $request->password;
        $role = $request->role;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'password' => 'required|string|max:255',
            'role' => 'required|in:admin,apoteker,kasir',
        ]);

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => $role,
        ]);

        return redirect()->route('users.index')->with('success', 'Data Pegawai Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = ['admin','apoteker','kasir'];
        return view('user.edit', compact('user','roles'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'password' => 'required|string|max:255',
            'role' => 'required|in:admin,apoteker,kasir',
        ]);

        $user = User::findOrFail($id);
        $user->update($validated);
        
        return redirect()->route('users.index')->with('success', 'Data Pegawai Berhasil Diperbarui');
    }
}
