<?php

namespace App\Http\Controllers\Admin;

use App\Enums\VerificationStatus;
use App\Models\Mahasiswa;
use App\Notifications\StudentApprovedNotification;
use App\Http\Controllers\Controller;
use App\Models\StudentVerification;
use App\Services\NimGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;

class VerificationController extends Controller
{
    public function __construct(private NimGeneratorService $nimGenerator)
    {
    }

    public function index()
    {
        $verifications = StudentVerification::with('user')->latest()->get();
        return view('admin.verifications.index', compact('verifications'));
    }

    public function approve(int $id): RedirectResponse
    {
        $verification = StudentVerification::findOrFail($id);
        $verification->status = VerificationStatus::APPROVED->value;
        $verification->approved_at = now();
        $verification->save();

        $user = $verification->user;
        $nim = $this->nimGenerator->generate();

        Mahasiswa::updateOrCreate([
            'user_id' => $user->id,
        ], [
            'nim' => $nim,
        ]);

        $user->role = 'maba';
        $user->save();

        Notification::send($user, new StudentApprovedNotification($user, $nim));

        return redirect()->back()->with('success', 'Verifikasi disetujui dan NIM telah dibuat.');
    }

    public function reject(int $id): RedirectResponse
    {
        $verification = StudentVerification::findOrFail($id);
        $verification->status = VerificationStatus::REJECTED->value;
        $verification->save();

        return redirect()->back()->with('success', 'Verifikasi ditolak.');
    }
}
