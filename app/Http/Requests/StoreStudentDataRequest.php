<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'asal_sekolah' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date'],
            'nomor_hp' => ['required', 'string', 'max:15'],
            'alamat' => ['required', 'string', 'max:500'],
            'jurusan' => ['required', 'in:Informatika,Sistem Informasi,Teknologi Informasi,Teknik Komputer'],
        ];
    }
}
