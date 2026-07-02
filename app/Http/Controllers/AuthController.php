<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = DB::table('user_admin')
            ->where('username', $request->username)
            ->first();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Username tidak ditemukan!');
        }

        if (!Hash::check($request->password, $user->password)) {
            return redirect()->route('login')
                ->with('error', 'Password salah!');
        }

        Session::put('user', $user);
        Session::put('nama_admin', $user->nama_admin);

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('login');
    }
}