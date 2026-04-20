<?php

namespace App\Enums;

enum RegistrationStatus: string
{
    case BELUM_DIKERJAKAN = 'belum_dikerjakan';
    case SEDANG_DIKERJAKAN = 'sedang_dikerjakan';
    case LOLOS = 'lolos';
    case TIDAK_LOLOS = 'tidak_lolos';
}
