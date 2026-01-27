<?php

namespace App\Http\Controllers;
use Illuminate\view\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

if (Auth::attempt($credentials)) {
        $request->session()->regenerate(); // Keamanan tambahan untuk session

        // Logika pengalihan berdasarkan role
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->intended('dashboard')
                ->with('success', 'Selamat datang Admin!');
        } 
        
        if ($user->role === 'user') {
            return redirect()->intended('user') // Ganti sesuai route halaman user kamu
                ->with('success', 'Login Berhasil!');
        }

        // Default jika role tidak terdefinisi
        return redirect('/');
    }

    return back()->withInput()
        ->with('error', 'Invalid credentials. Please try again.');
    }

    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect('/')
            ->with('success', 'Logged out successfully.');
    }
}
