<?php

namespace App\Http\Controllers;

use App\Enums\RegistrationStatus;
use App\Enums\VerificationStatus;
use App\Http\Requests\StoreStudentDataRequest;
use App\Http\Requests\StoreVerificationRequest;
use App\Models\HasilUjian;
use App\Models\Mahasiswa;
use App\Models\StudentVerification;
use App\Services\ExamResultService;
use App\Services\NimGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    public function __construct(private ExamResultService $examResultService, private NimGeneratorService $nimGenerator)
    {
    }

    public function stepper()
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;
        $hasilUjian = HasilUjian::where('user_id', $user->id)->first();
        $registrationStatus = $this->examResultService->determineRegistrationStatus($hasilUjian);
        $verification = StudentVerification::where('user_id', $user->id)->first();

        return view('users.mahasiswa', [
            'mahasiswa' => $mahasiswa,
            'hasilUjian' => $hasilUjian,
            'registrationStatus' => $registrationStatus,
            'verification' => $verification,
        ]);
    }

    public function createPersonalData()
    {
        return view('users.registration.personal-data');
    }

    public function storePersonalData(StoreStudentDataRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = Auth::id();
        $validated['no_ujian'] = Mahasiswa::generateNoUjian();

        Mahasiswa::updateOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        return redirect()->route('users.registration.stepper')
            ->with('success', 'Data diri berhasil disimpan. Silakan lanjutkan ke ujian.');
    }

    public function showResult()
    {
        $hasilUjian = HasilUjian::where('user_id', Auth::id())->first();
        $registrationStatus = $this->examResultService->determineRegistrationStatus($hasilUjian);

        return view('users.registration.result', [
            'hasilUjian' => $hasilUjian,
            'registrationStatus' => $registrationStatus,
        ]);
    }

    public function showVerification()
    {
        $hasilUjian = HasilUjian::where('user_id', Auth::id())->first();
        $registrationStatus = $this->examResultService->determineRegistrationStatus($hasilUjian);

        if ($registrationStatus !== RegistrationStatus::LOLOS) {
            return redirect()->route('users.registration.stepper')
                ->with('error', 'Verifikasi hanya tersedia setelah Anda dinyatakan lolos.');
        }

        $verification = StudentVerification::firstOrNew(['user_id' => Auth::id()]);

        return view('users.registration.verification', compact('verification'));
    }

    public function storeVerification(StoreVerificationRequest $request): RedirectResponse
    {
        $hasilUjian = HasilUjian::where('user_id', Auth::id())->first();
        $registrationStatus = $this->examResultService->determineRegistrationStatus($hasilUjian);

        if ($registrationStatus !== RegistrationStatus::LOLOS) {
            return redirect()->route('users.registration.stepper')
                ->with('error', 'Verifikasi hanya tersedia setelah Anda dinyatakan lolos.');
        }

        $verification = StudentVerification::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'nik' => $request->input('nik'),
                'ijazah_path' => $request->file('ijazah')->store('verifications/ijazah', 'public'),
                'kk_path' => $request->file('kk')->store('verifications/kk', 'public'),
                'status' => VerificationStatus::PENDING->value,
            ]
        );

        return redirect()->route('users.registration.stepper')
            ->with('success', 'Data verifikasi berhasil terkirim dan menunggu persetujuan admin.');
    }
}
