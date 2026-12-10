<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Menentukan bentuk objek District pada respons JSON API.
class DistrictResource extends JsonResource
{
    // Mengubah model District menjadi array respons yang konsisten.
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id, // Primary key pada tabel districts.
            'city_id' => $this->city_id, // Foreign key menuju City.
            'code' => $this->code, // Kode wilayah kecamatan.
            'name' => $this->name, // Nama kecamatan.
            // Relasi City ditampilkan jika controller sudah memuatnya.
            'city' => new CityResource($this->whenLoaded('city')),
            'created_at' => $this->created_at, // Waktu record dibuat.
            'updated_at' => $this->updated_at, // Waktu record terakhir diperbarui.
        ];
    }
}
