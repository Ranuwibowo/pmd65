<?php

namespace App\Services;

use App\Models\Mahasiswa;

class NimGeneratorService
{
    public function generate(): string
    {
        $year = date('Y');
        $prefix = "MABA{$year}";
        $sequence = Mahasiswa::where('nim', 'like', "$prefix-%")->count() + 1;

        return sprintf('%s-%04d', $prefix, $sequence);
    }
}
