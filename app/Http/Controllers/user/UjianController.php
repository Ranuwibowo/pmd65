<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\HasilUjian;
use App\Models\Soal;
use App\Models\SoalJawaban;
use App\Models\SoalKategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UjianController extends Controller
{
    public function index()
    {
        $kategoris = SoalKategori::where('is_active', true)->get();

        $hasil = HasilUjian::where('user_id', Auth::id())->first();
        $doneKategori = [];

        if ($hasil) {
            if ($hasil->nilai_pu != null) $doneKategori[] = 1;
            if ($hasil->nilai_pk != null) $doneKategori[] = 2;
            if ($hasil->nilai_lbing != null) $doneKategori[] = 3;
        }

        return view('users.ujian', compact('kategoris', 'doneKategori'));
    }

    public function start(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:soal_kategoris,id'
        ]);

        $kategori = SoalKategori::findOrFail($request->kategori_id);

        $hasil = HasilUjian::where('user_id', Auth::id())->first();
        if ($hasil && $this->isKategoriDone($hasil, $kategori->id)) {
            return redirect()->route('users.ujian')
                ->with('error', "Subtest '{$kategori->nama_kategori}' sudah pernah dikerjakan.");
        }

        $soals = $kategori->soals()->inRandomOrder()->get();

        // Simpan session untuk ujian
        session([
            'ujian_kategori_id' => $kategori->id,
            'ujian_soals' => $soals,
            'ujian_start_time' => now(),
            'ujian_durasi' => $kategori->durasi_menit
        ]);

        return view('users.ujian-kerjakan', compact('kategori', 'soals'));
    }

    public function submit(Request $request)
    {
        $kategoriId = session('ujian_kategori_id');
        $soals = session('ujian_soals');
        $startTime = session('ujian_start_time');
        $durasi = session('ujian_durasi');

        if (!$kategoriId || !$soals) {
            return redirect()->route('users.ujian')->with('error', 'Sesi ujian tidak valid.');
        }

        $kategori = SoalKategori::find($kategoriId);
        if (!$kategori) {
            return redirect()->route('users.ujian')->with('error', 'Kategori ujian tidak ditemukan.');
        }

        $hasil = HasilUjian::where('user_id', Auth::id())->first();
        if ($hasil && $this->isKategoriDone($hasil, $kategoriId)) {
            session()->forget(['ujian_kategori_id', 'ujian_soals', 'ujian_start_time', 'ujian_durasi']);
            return redirect()->route('users.ujian')
                ->with('error', "Subtest '{$kategori->nama_kategori}' sudah pernah dikerjakan.");
        }

        // Hitung skor
        $totalSoal = count($soals);
        $benar = 0;

        DB::transaction(function () use ($request, $soals, $kategoriId, &$benar) {
            foreach ($soals as $soal) {
                $jawabanUser = $request->input("soal_{$soal->id}");
                $isCorrect = $jawabanUser === $soal->jawaban_benar;

                SoalJawaban::create([
                    'user_id' => Auth::id(),
                    'soal_id' => $soal->id,
                    'soal_kategori_id' => $kategoriId,
                    'jawaban_user' => $jawabanUser,
                    'is_correct' => $isCorrect
                ]);

                if ($isCorrect) $benar++;
            }
        });

        $skor = ($benar / $totalSoal) * 100;

        // Simpan hasil ujian
        $hasil = HasilUjian::firstOrNew(['user_id' => Auth::id()]);
        $this->updateNilaiKategori($hasil, $kategoriId, $skor);
        $hasil->save();

        // Clear session
        session()->forget(['ujian_kategori_id', 'ujian_soals', 'ujian_start_time', 'ujian_durasi']);

        if ($this->hasCompletedAllCategories($hasil)) {
            return redirect()->route('users.mahasiswa')->with('success', "Selamat! Anda telah menyelesaikan ketiga subtest. Silakan cek halaman pendaftaran.");
        }

        return redirect()->route('users.ujian')->with('success', "Subtest '{$kategori->nama_kategori}' selesai.");
    }

    private function hasCompletedAllCategories(HasilUjian $hasil): bool
    {
        return $hasil->nilai_pu !== null && $hasil->nilai_pk !== null && $hasil->nilai_lbing !== null;
    }

    private function updateNilaiKategori(HasilUjian $hasil, $kategoriId, $skor)
    {
        // Asumsikan kategori 1=PU, 2=PK, 3=LBING berdasarkan ID
        if ($kategoriId == 1) {
            $hasil->nilai_pu = $skor;
        } elseif ($kategoriId == 2) {
            $hasil->nilai_pk = $skor;
        } elseif ($kategoriId == 3) {
            $hasil->nilai_lbing = $skor;
        }
        $hasil->status = 'selesai';

    }

    private function isKategoriDone(HasilUjian $hasil, $kategoriId)
    {
        if ($kategoriId == 1) {
            return $hasil->nilai_pu !== null;
        } elseif ($kategoriId == 2) {
            return $hasil->nilai_pk !== null;
        } elseif ($kategoriId == 3) {
            return $hasil->nilai_lbing !== null;
        }

        return false;
    }
}
