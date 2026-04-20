<?php

namespace App\Services;

use App\Enums\VerificationStatus;
use App\Models\Mahasiswa;
use App\Models\StudentVerification;

class VerificationService
{
    public function approve(StudentVerification $verification): string
    {
        $verification->status = VerificationStatus::APPROVED->value;
        $verification->approved_at = now();
        $verification->save();

        $user = $verification->user;
        $mahasiswa = Mahasiswa::firstOrCreate(
            ['user_id' => $user->id],
            ['no_ujian' => Mahasiswa::generateNoUjian()]
        );

        $nim = $this->generateNim();
        $mahasiswa->nim = $nim;
        $mahasiswa->save();

        $user->role = 'maba';
        $user->save();

        return $nim;
    }

    public function reject(StudentVerification $verification): void
    {
        $verification->status = VerificationStatus::REJECTED->value;
        $verification->save();
    }

    private function generateNim(): string
    {
        $year = date('Y');
        $prefix = "MABA{$year}";
        $sequence = Mahasiswa::where('nim', 'like', "$prefix-%")->count() + 1;

        return sprintf('%s-%04d', $prefix, $sequence);
    }
}
