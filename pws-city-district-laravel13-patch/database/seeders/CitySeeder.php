<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

// Mengisi data awal empat kabupaten/kota untuk provinsi Kalimantan Timur.
class CitySeeder extends Seeder
{
    public function run(): void
    {
        // Temukan Province dengan kode KALTIM; pastikan ProvinceSeeder dijalankan lebih dahulu.
        $province = Province::where('code', 'KALTIM')->firstOrFail();

        // Daftar City yang menjadi data awal tugas.
        $cities = [
            ['code' => '64.01', 'name' => 'Kabupaten Paser'],
            ['code' => '64.71', 'name' => 'Kota Balikpapan'],
            ['code' => '64.72', 'name' => 'Kota Samarinda'],
            ['code' => '64.74', 'name' => 'Kota Bontang'],
        ];

        // Simpan setiap baris. updateOrCreate membuat seeder aman dijalankan ulang tanpa duplikasi.
        foreach ($cities as $data) {
            City::updateOrCreate(
                ['code' => $data['code']], // Kolom pencarian record yang sudah ada.
                ['province_id' => $province->id, 'name' => $data['name']] // Nilai yang dibuat atau diperbarui.
            );
        }
    }
}
