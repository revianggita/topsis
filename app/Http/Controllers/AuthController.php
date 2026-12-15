<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = DB::table('USERS')
            ->where('USERNAME', $request->username)
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session([
                'id_user' => $user->id_user,
                'nama' => $user->nama,
                'username' => $user->username,
            ]);

            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Username atau password salah.');
    }

    public function logout()
    {
        session()->flush();

        return redirect()->route('login');
    }
}
