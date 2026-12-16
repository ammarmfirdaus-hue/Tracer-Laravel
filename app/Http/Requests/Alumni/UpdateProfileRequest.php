<?php

namespace App\Http\Requests\Alumni;

use App\Models\Profile;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nisn' => Profile::normalizeNisn($this->input('nisn')),
        ]);
    }

    public function rules(): array
    {
        $profileId = Profile::where('id_login', $this->user()?->id_login)->value('id_profile');

        return [
            'nama' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:L,P'],
            'id_jurusan' => ['required', 'integer', 'exists:tb_jurusan,id_jurusan'],
            'id_angkatan' => ['required', 'integer', 'exists:tb_angkatan,id_angkatan'],
            'nisn' => Profile::nisnRules($profileId),
            'no_hp' => ['required', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return Profile::nisnMessages();
    }
}
