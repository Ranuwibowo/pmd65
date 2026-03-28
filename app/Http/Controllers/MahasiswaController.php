<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MahasiswaController extends Controller
{
    public function storeFrom(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'asal_sekolah' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'nomor_hp' => 'required|string|max:12',
            'alamat' => 'required|string|max:255',
            'jurusan' => 'required|in:Informatika,Sistem Informasi,Teknologi Informasi,Teknik Komputer',
        ]);
        //masukin data bedasarkan useri_id
        $validated['user_id'] = Auth::user()->id;
        // buat nomor ujian Unique
        $validated['no_ujian'] = Mahasiswa::generateNoUjian();
        // Simpan ke database
        $mahasiswa = Mahasiswa::create($validated);

        // Setelah data disimpan, pastikan user login ulang menggunakan No. Ujian + password
        $noUjian = $mahasiswa->no_ujian;

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('users.ujian.login')
            ->with('success', 'Data berhasil disimpan. Silakan login untuk mengerjakan ujian.')
            ->with('no_ujian', $noUjian);
    }

    public function stepper()
    {
        // STEP 1
        $step1 = Mahasiswa::where('user_id', Auth::user()->id)->first();
        // STEP 2
        $step2 = null;
        // Menampilkan no_ujian
        $noUjian = $step1 ? $step1->no_ujian : "data lu belum punya kocak";
        // Menentukan status tiap langkah
        $status = [
            'step1_completed' => !is_null($step1),
            'step2_completed' => !is_null($step2)
        ];
        return view('users.mahasiswa', compact('status','noUjian'));
    }
}
