<?php

namespace App\Http\Requests\Alumni;

use App\Models\Profile;
use Illuminate\Foundation\Http\FormRequest;

class StoreKuesionerRequest extends FormRequest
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
            'gender' => ['required', 'in:L,P'],
            'id_jurusan' => ['required', 'integer', 'exists:tb_jurusan,id_jurusan'],
            'id_angkatan' => ['required', 'integer', 'exists:tb_angkatan,id_angkatan'],
            'nisn' => Profile::nisnRules($profileId),
            'no_hp' => ['required', 'string', 'max:20'],
            'status' => ['required', 'in:bekerja,kuliah,wirausaha,magang,belum'],
            'update_mode' => ['nullable', 'in:replace,parallel'],
            'status_display' => ['nullable', 'in:Aktif,Nonaktif'],
            'tantangan_lulus' => ['nullable', 'string'],
            'feedback' => ['required', 'string'],
            'kesesuaian_jurusan' => ['nullable', 'integer', 'min:1', 'max:5'],

            // Bekerja
            'id_perusahaan' => ['required_if:status,bekerja', 'nullable', 'integer', 'exists:tb_perusahaan,id_perusahaan'],
            'jabatan' => ['required_if:status,bekerja', 'nullable', 'string', 'max:100'],
            'alamat_perusahaan' => ['nullable', 'string', 'max:200'],
            'status_pekerjaan' => ['required_if:status,bekerja', 'nullable', 'string', 'max:50'],
            'pendapatan' => ['nullable', 'string'],
            'tahun_mulai' => ['nullable', 'string', 'max:10'],
            'tahun_selesai' => ['nullable', 'string', 'max:10'],

            // Kuliah
            'kampus' => ['required_if:status,kuliah', 'nullable', 'string', 'max:150'],
            'alamat_kampus' => ['required_if:status,kuliah', 'nullable', 'string', 'max:200'],
            'fakultas' => ['nullable', 'string', 'max:100'],
            'prodi' => ['required_if:status,kuliah', 'nullable', 'string', 'max:100'],
            'ipk' => ['nullable', 'numeric', 'min:0', 'max:4'],
            'tanggal_masuk' => ['nullable', 'date'],
            'tanggal_lulus' => ['nullable', 'date'],

            // Wirausaha
            'jenis_usaha' => ['required_if:status,wirausaha', 'nullable', 'string', 'max:150'],
            'lokasi_usaha' => ['required_if:status,wirausaha', 'nullable', 'string', 'max:200'],
            'lama_usaha' => ['nullable', 'string', 'max:50'],
            'lapangan_kerja' => ['nullable', 'in:Ya,Tidak'],
            'motivasi' => ['required_if:status,wirausaha', 'nullable', 'string', 'max:100'],

            // Magang
            'id_tempat_magang' => ['required_if:status,magang', 'nullable'],
            'tempat_magang_baru' => ['required_if:id_tempat_magang,lainnya', 'nullable', 'string', 'max:150'],
            'lokasi_magang_baru' => ['required_if:id_tempat_magang,lainnya', 'nullable', 'string', 'max:200'],
            'durasi_magang' => ['required_if:status,magang', 'nullable', 'integer', 'min:1'],
            'lokasi_magang' => ['nullable', 'string', 'max:200'],
            'manfaat_magang' => ['nullable', 'string', 'max:100'],
            'pelajaran_magang' => ['nullable', 'string', 'max:100'],

            // Belum
            'aktivitas_saat_ini' => ['required_if:status,belum', 'nullable', 'string'],
            'rencana_ke_depan' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return Profile::nisnMessages();
    }
}
