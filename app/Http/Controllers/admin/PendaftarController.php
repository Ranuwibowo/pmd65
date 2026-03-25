<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PendaftarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::latest()->where('role','user')->get();
        return view('admin.pendaftar.index',compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pendaftar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|min:5|max:255|unique:users,username',
            'email' => 'required|max:20|email|unique:users,email',
            'nomor_hp' => 'required|min:11|max:13',
            'password' => 'required|confirmed',
            'role' => '|in:user',
        ]);

        $user = User::create([
            'username' => $request->input('username'),
            'email' => $request->input('email'),
            'nomor_hp' => $request->input('nomor_hp'),
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect()->route('admin.pendaftar.index')
            ->with('success', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.pendaftar.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view ('admin.pendaftar.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id) // Ubah User $user menjadi $id
{
    $request->validate([
        'username' => "required|max:25|unique:users,username,{$id}",
        'email'    => "required|max:20|email|unique:users,email,{$id}",
        'nomor_hp' => "required|min:11|max:13",
    ]);

    $user = User::findOrFail($id);
    $user->update($request->only('username', 'email', 'nomor_hp'));

    return redirect()->route('admin.pendaftar.index')->with('success', 'Data berhasil diperbarui!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.pendaftar.index')->with('success', 'Data berhasil dihapus!');
    }
}
