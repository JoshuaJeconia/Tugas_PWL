<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->has('user')) {
            return redirect('/dashboard')->with('info', 'Anda sudah login!');
        }
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan!');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah!');
        }

        session(['user' => $user]);

        return redirect('/dashboard')->with('success', 'Login berhasil!');
    }

    public function logout()
    {
        session()->forget('user');
        return redirect('/')->with('success', 'Logout berhasil!');
    }

    // Dashboard
    public function dashboard()
    {
        return view('dashboard');
    }
}
