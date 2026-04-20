<?php

namespace App\Services;

use App\Enums\RegistrationStatus;
use App\Enums\VerificationStatus;
use App\Models\HasilUjian;
use App\Models\Mahasiswa;
use App\Models\StudentVerification;
use App\Models\User;

class StatusService
{
    public function determineRegistrationStatus(?HasilUjian $result): RegistrationStatus
    {
        if (!$result) {
            return RegistrationStatus::BELUM_DIKERJAKAN;
        }

        if ($result->status !== 'selesai') {
            if ($result->nilai_pu !== null || $result->nilai_pk !== null || $result->nilai_lbing !== null) {
                return RegistrationStatus::SEDANG_DIKERJAKAN;
            }

            return RegistrationStatus::BELUM_DIKERJAKAN;
        }

        if ($result->nilai_akhir === null) {
            return RegistrationStatus::SEDANG_DIKERJAKAN;
        }

        return $result->nilai_akhir >= 10
            ? RegistrationStatus::LOLOS
            : RegistrationStatus::TIDAK_LOLOS;
    }

    public function buildStepper(User $user, RegistrationStatus $registrationStatus, ?StudentVerification $verification): array
    {
        $hasPersonalData = (bool) $user->mahasiswa;
        $step1Complete = $hasPersonalData;
        $step2Active = $step1Complete;
        $step2Complete = in_array($registrationStatus, [RegistrationStatus::LOLOS, RegistrationStatus::TIDAK_LOLOS], true);
        $step3Active = $registrationStatus === RegistrationStatus::LOLOS;
        $step3Complete = $verification && $verification->status === VerificationStatus::APPROVED->value;

        return [
            [
                'title' => 'Data Diri / Ujian',
                'description' => 'Isi data diri dan mulai ujian.',
                'state' => $step1Complete ? 'completed' : 'current',
                'url' => route('users.registration.personal-data'),
                'disabled' => false,
            ],
            [
                'title' => 'Hasil Ujian',
                'description' => 'Lihat nilai dan status pendaftaran.',
                'state' => $step2Complete ? 'completed' : ($step2Active ? 'current' : 'disabled'),
                'url' => $step2Active ? route('users.registration.result') : '#',
                'disabled' => !$step2Active,
            ],
            [
                'title' => 'Verifikasi Data',
                'description' => 'Unggah dokumen untuk verifikasi.',
                'state' => $step3Complete ? 'completed' : ($step3Active ? 'current' : 'disabled'),
                'url' => $step3Active ? route('users.registration.verification') : '#',
                'disabled' => !$step3Active,
            ],
        ];
    }
}
