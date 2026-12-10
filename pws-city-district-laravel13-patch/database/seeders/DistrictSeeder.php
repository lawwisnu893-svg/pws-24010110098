<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

// Menambahkan delapan contoh kecamatan, dua kecamatan untuk setiap City.
class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        // city_code digunakan untuk mencari City induk; code merupakan kode District itu sendiri.
        $rows = [
            ['city_code' => '64.01', 'code' => '64.01.01', 'name' => 'Batu Sopang'],
            ['city_code' => '64.01', 'code' => '64.01.02', 'name' => 'Tanjung Harapan'],

            ['city_code' => '64.71', 'code' => '64.71.01', 'name' => 'Balikpapan Timur'],
            ['city_code' => '64.71', 'code' => '64.71.02', 'name' => 'Balikpapan Barat'],

            ['city_code' => '64.72', 'code' => '64.72.01', 'name' => 'Palaran'],
            ['city_code' => '64.72', 'code' => '64.72.02', 'name' => 'Samarinda Seberang'],

            ['city_code' => '64.74', 'code' => '64.74.01', 'name' => 'Bontang Utara'],
            ['city_code' => '64.74', 'code' => '64.74.02', 'name' => 'Bontang Selatan'],
        ];

        // Proses setiap kecamatan dan hubungkan dengan City induknya.
        foreach ($rows as $row) {
            $city = City::query()
                ->where('code', $row['city_code']) // Cari City menggunakan kode wilayah.
                ->firstOrFail(); // Hentikan proses jika City induk tidak ditemukan.

            District::updateOrCreate(
                ['code' => $row['code']], // Kode unik dipakai sebagai identitas record.
                ['city_id' => $city->id, 'name' => $row['name']] // Simpan relasi City dan nama kecamatan.
            );
        }
    }
}
