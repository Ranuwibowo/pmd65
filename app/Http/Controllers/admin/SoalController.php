<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Soal;
use App\Models\SoalKategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SoalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $kategoris = SoalKategori::withCount('soals')->get();
    $soals = Soal::with('kategori')->latest()->get();

        return view('admin.soal.index', compact('kategoris', 'soals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = SoalKategori::all();
        // Kirim variabel $kategoris ke folder admin/soal/create.blade.php
        return view('admin.soal.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request-> validate([
            'soal_kategori_id' => 'required|exists:soal_kategoris,id',
            'soal' => 'required|string',
            'jawaban_a' => 'required|string',
            'jawaban_b' => 'required|string',
            'jawaban_c' => 'required|string',
            'jawaban_d' => 'required|string',
            'jawaban_benar' => 'required|in:a,b,c,d',
        ]);

        Soal::create($validate);

        return redirect()-> route('admin.soal.index')->with('succes', 'Yey lu udah buat soal');
    }

    /**
     * Display the specified resource.
     */
    public function show(Soal $soal)
    {
        return view('admin.soal.show', compact('soal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Soal $soal)
    {
        $kategoris = Soalkategori::all();
        return view('admin.soal.edit', compact('soal','kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Soal $soal)
    {
        $validated = $request->validate([
        'soal_kategori_id' => 'required|exists:soal_kategoris,id',
        'soal' => 'required|string',
        'jawaban_a' => 'required|string',
        'jawaban_b' => 'required|string',
        'jawaban_c' => 'required|string',
        'jawaban_d' => 'required|string',
        'jawaban_benar' => 'required|in:a,b,c,d',
    ]);

    $soal->update($validated);

    // 3. Redirect kembali ke halaman index dengan pesan sukses
    return redirect()
        ->route('admin.soal.index')
        ->with('succes', 'Soal berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Soal $soal)
    {
        $soal->delete();
        return redirect()->route('admin.soal.index')->with('succes','dah ilang noh data nya');
    }
}
