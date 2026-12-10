<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Menangani validasi input untuk endpoint District.
class DistrictRequest extends FormRequest
{
    // Mengizinkan request; kebijakan otorisasi dapat ditambahkan sesuai kebutuhan.
    public function authorize(): bool
    {
        return true;
    }

    // Mengembalikan aturan validasi untuk field District.
    public function rules(): array
    {
        // PUT wajib lengkap, sedangkan PATCH boleh mengirim sebagian field.
        $required = $this->isMethod('patch') ? 'sometimes|required' : 'required';

        return [
            'city_id' => [
                $required,
                'integer', // ID City harus berupa bilangan bulat.
                // City harus ada dan belum di-soft-delete.
                Rule::exists('cities', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                $required,
                'string',
                'max:10', // Kode kecamatan maksimal 10 karakter.
                // Menjaga kode unik, dengan mengecualikan record yang sedang diedit.
                Rule::unique('districts', 'code')->ignore($this->route('district')),
            ],
            'name' => [$required, 'string', 'max:100'], // Nama wajib berupa teks maksimal 100 karakter.
        ];
    }
}
