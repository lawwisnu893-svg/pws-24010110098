<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Memusatkan otorisasi dan aturan validasi untuk input City.
class CityRequest extends FormRequest
{
    // Mengizinkan request; aturan akses tambahan dapat diterapkan di sini.
    public function authorize(): bool
    {
        return true;
    }

    // Menentukan validasi untuk setiap field yang dikirim klien.
    public function rules(): array
    {
        // PUT meminta semua field; PATCH hanya mewajibkan field yang dikirim.
        $required = $this->isMethod('patch') ? 'sometimes|required' : 'required';

        return [
            'province_id' => [
                $required,
                'integer', // ID Province harus berupa bilangan bulat.
                // Province harus ada dan belum di-soft-delete.
                Rule::exists('provinces', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                $required,
                'string',
                'max:10', // Kode wilayah maksimal 10 karakter.
                // Kode harus unik; City yang sedang diedit tidak dihitung sebagai duplikat.
                Rule::unique('cities', 'code')->ignore($this->route('city')),
            ],
            'name' => [$required, 'string', 'max:100'], // Nama wajib berupa teks maksimal 100 karakter.
        ];
    }
}
