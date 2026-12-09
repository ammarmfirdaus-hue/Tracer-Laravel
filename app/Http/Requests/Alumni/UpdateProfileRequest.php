<?php

namespace App\Http\Requests\Alumni;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:L,P'],
            'id_jurusan' => ['required', 'integer', 'exists:tb_jurusan,id_jurusan'],
            'id_angkatan' => ['required', 'integer', 'exists:tb_angkatan,id_angkatan'],
            'nisn' => ['required', 'string', 'max:20'],
            'no_hp' => ['required', 'string', 'max:20'],
        ];
    }
}
