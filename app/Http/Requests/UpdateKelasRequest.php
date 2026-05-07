<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_kelas' => 'required|string|max:20',
            'wali_kelas' => 'nullable|string|max:100',
            'tahun_ajaran' => 'required|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.max' => 'Nama kelas maksimal 20 karakter.',
            'tahun_ajaran.required' => 'Tahun ajaran wajib diisi.',
        ];
    }
}
