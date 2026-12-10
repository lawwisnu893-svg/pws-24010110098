<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Menentukan struktur JSON yang dikirim untuk data City.
class CityResource extends JsonResource
{
    // Mengubah model City menjadi array respons API.
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id, // Primary key pada tabel cities.
            'province_id' => $this->province_id, // Foreign key menuju Province.
            'code' => $this->code, // Kode wilayah kabupaten/kota.
            'name' => $this->name, // Nama kabupaten/kota.
            // Relasi Province disertakan hanya jika sudah dimuat oleh controller.
            'province' => new ProvinceResource($this->whenLoaded('province')),
            'created_at' => $this->created_at, // Waktu record dibuat.
            'updated_at' => $this->updated_at, // Waktu record terakhir diperbarui.
        ];
    }
}
