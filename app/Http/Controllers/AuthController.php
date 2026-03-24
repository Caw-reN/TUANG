<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function processRegister(Request $request)  
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ],[
            'email.unique' => '> sys.error: Email sudah terdaftar di database.',
            'password.confirmed' => '> sys.error: Konfirmasi password tidak cocok.'
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        Auth::login($user);

        return redirect('/dashboard')->with('success', '> sys.success: Instance user baru berhasil dibuat.');
    }

    public function processLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $remember = $request->has('remember');

        if(Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect('/dashboard')->with('success', '> sys.login: Selamat datang kembali,' . Auth::user()->first_name);
        }
        return back()->with('error', 'Kredensial tidak ditemukan atau salah.')->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', '> sys.logout: Sesi berhasil diputus.');
    }
}
