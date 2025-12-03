<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class LoginController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        $user = User::where('email', $credentials['email'])->first();

        if($user && Hash::check($credentials['password'], $user->password)){
            Auth::login($user);

            if($user->role === 'apoteker'){
                return view('apoteker.dashboard');
            }else if($user->role === 'kasir'){
                return view('pegawai.dashboard');
            }else if($user->role === 'admin'){
                return view('apoteker.dashboard');
            }
        }
        return back()->withErrors(['email' => 'Email atau Password salah']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
