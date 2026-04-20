<?php

namespace App\Services;

use App\Enums\RegistrationStatus;
use App\Models\HasilUjian;

class ExamResultService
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

    public function hasExamResult(HasilUjian $result): bool
    {
        return $result->status === 'selesai' && $result->nilai_akhir !== null;
    }
}
