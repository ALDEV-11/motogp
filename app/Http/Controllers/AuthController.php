<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLogin()
    {
        if (Session::has('user_id')) {
            return redirect()->route('dashboard');
        }
        return view('222.auth.login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Email atau password salah'])->withInput();
        }

        Session::put('user_id', $user->id);
        Session::put('user_name', $user->name);
        Session::put('user_email', $user->email);
        Session::put('user_role', $user->role);

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }

        return redirect()->route('user.dashboard');
    }

    /**
     * Tampilkan halaman register
     */
    public function showRegister()
    {
        if (Session::has('user_id')) {
            return redirect()->route('dashboard');
        }
        return view('222.auth.register');
    }

    /**
     * Proses register user baru
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        return redirect()->route('auth.showLogin')->with('success', 'Registrasi berhasil! Silakan masuk ke akun Anda.');
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        Session::flush();
        return redirect()->route('auth.showLogin')->with('success', 'Logout berhasil');
    }

    /**
     * Dashboard redirect (untuk routing yang generic)
     */
    public function dashboard()
    {
        if (!Session::has('user_id')) {
            return redirect()->route('auth.showLogin');
        }

        $role = Session::get('user_role');

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }

        return redirect()->route('user.dashboard');
    }
}
