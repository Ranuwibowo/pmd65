<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RegistrationController extends Controller
{
    public function ShowFrom()
    {
        return view('auth.register');
    }

    public function procesFrom(Request $request): RedirectResponse
    {
        // validasi input
        $request->validate([
            'username' => 'required|min:3|max:255',
            'nama_lengkap' => 'required|min:3|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|max:255|confirmed',
        ]);

        $user = User::create([
            'username' => $request->input('username'),
            'nama_lengkap' => $request->input('nama_lengkap'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password'))
        ]);

        return redirect()->route('login')
            ->with('success', 'Registration successful. Please log in.');
    }
}
