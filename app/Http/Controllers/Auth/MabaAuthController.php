<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\MabaLoginRequest;
use App\Enums\UserRole;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MabaAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('maba-login');
    }
    public function OshowLoginForm()
    {
        return view('O-maba-login');
    }

    public function login(MabaLoginRequest $request)
    {
        $credentials = $request->validated();
        $credentials['email'] = trim($credentials['email']);

        $user = User::whereRaw('TRIM(email) = ?', [$credentials['email']])->first();

        if (!$user || $user->role !== UserRole::MABA->value) {
            return back()->withInput()->with('error', 'Kredensial maba tidak valid.');
        }

        if (!Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            return back()->withInput()->with('error', 'Kredensial maba tidak valid.');
        }

        $mahasiswa = Mahasiswa::where('user_id', $user->id)->first();

        if (!$mahasiswa || !$mahasiswa->nim) {
            Auth::logout();
            return back()->withInput()->with('error', 'Akun belum terdaftar sebagai mahasiswa baru dengan NIM.');
        }

        if (!empty($credentials['nim']) && $credentials['nim'] !== $mahasiswa->nim) {
            Auth::logout();
            return back()->withInput()->with('error', 'NIM tidak cocok dengan akun ini.');
        }

        $request->session()->regenerate();

        return redirect()->route('users.mahasiswa')->with('success', 'Login maba berhasil.');
    }

    public function dashboard()
    {
        $user = Auth::user();

        if ($user->role !== UserRole::MABA->value) {
            return redirect()->route('maba.login')->with('error', 'Silakan login menggunakan akun MABA.');
        }

        return view('maba', ['user' => $user]);
    }
}
