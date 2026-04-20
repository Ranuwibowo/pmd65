<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\view\View;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request,)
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

        if ($user->mahasiswa->exists()) {
            return redirect('/')
                ->with('error', 'anda Sudah terdaftar menjadi mahasiswa!');
        }

        if ($user->role === 'admin') {
            return redirect()->intended('admin/dashboard')
                ->with('success', 'Selamat datang Admin!');
        }

        if ($user->role === 'user') {
            return redirect()->intended('users/mahasiswa')
                ->with('success', 'Login Berhasil!');
        }
        // Default jika role tidak terdefinisi
        return redirect('/');
    }

    return back()->withInput()
        ->with('error', 'Invalid credentials. Please try again.');
    }


        public function login_ujian(Request $request)
    {
        $request->validate([
            'no_ujian' => 'required|string',
            'password' => 'required|string',
        ]);

        $mahasiswa = Mahasiswa::where('no_ujian', $request->input('no_ujian'))->first();

        if (! $mahasiswa) {
            return back()->withInput()->with('error', 'Nomor ujian tidak ditemukan.');
        }

        $user = $mahasiswa->users;

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return back()->withInput()->with('error', 'Kredensial tidak valid. Silakan coba lagi.');
        }


        Auth::login($user);
        $request->session()->regenerate();
        session(['auth_ujian_session' => true]);


        session(['auth_ujian_session' => true]);
        return redirect()->route('users.ujian')
            ->with('success', 'Login Berhasil!');
    }

    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect('/')
            ->with('success', 'Logged out successfully.');
    }
}
