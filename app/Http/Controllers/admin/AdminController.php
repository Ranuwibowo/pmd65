<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Enums\VerificationStatus;
use App\Models\Mahasiswa;
use App\Models\Soal;
use App\Models\StudentVerification;
use App\Models\User;
use App\Services\VerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\view\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use PHPUnit\Metadata\UsesNamespace;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $allUsers = User::with('mahasiswa')->where('role', 'user')->get();
        $Tuser = User::where('role', 'user')->count('id');
        $Tisidata = Mahasiswa::count();
        $Tsoal = Soal::count();
        $Tverif = Mahasiswa::count();


        return view('admin.dashboard', compact('Tuser', 'Tisidata', 'Tsoal', 'allUsers'));
    }

    public function verifications(): View
    {
        $verifications = StudentVerification::pending()
            ->with(['user', 'user.mahasiswa'])
            ->latest()
            ->get();

        return view('admin.verifications.index', compact('verifications'));
    }

    public function showVerification(int $id): View
    {
        $verification = StudentVerification::with(['user', 'user.mahasiswa'])->findOrFail($id);

        return view('admin.verifications.show', compact('verification'));
    }

    public function approveVerification(VerificationService $verificationService, int $id): RedirectResponse
    {
        $verification = StudentVerification::with('user')->findOrFail($id);
        $nim = $verificationService->approve($verification);

        return redirect()->route('admin.verifications.index')
            ->with('success', "Verifikasi disetujui. NIM: {$nim}");
    }

    public function rejectVerification(int $id, VerificationService $verificationService): RedirectResponse
    {
        $verification = StudentVerification::findOrFail($id);
        $verificationService->reject($verification);

        return redirect()->route('admin.verifications.index')
            ->with('success', 'Verifikasi ditolak. Data tidak lagi tampil dalam daftar pending.');
    }
}
