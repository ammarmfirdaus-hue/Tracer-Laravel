<?php

namespace App\Http\Requests\Auth;

use App\Models\Profile;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
        return [
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:tb_login,email'],
            'nisn' => Profile::nisnRules(),
            'password' => ['required', 'string', 'min:6'],
        ];
    }

    public function messages(): array
    {
        return array_merge([
            'email.unique' => 'Email sudah terdaftar. Silakan gunakan Email lain.',
            'password.min' => 'Password minimal 6 karakter.',
        ], Profile::nisnMessages());
    }
}
