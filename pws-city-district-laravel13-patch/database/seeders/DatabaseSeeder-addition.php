<?php

// Gabungkan potongan ini ke dalam method DatabaseSeeder::run() yang sudah ada.
// Urutan pemanggilan dari induk ke anak diperlukan agar foreign key sudah tersedia.
$this->call([
    ProvinceSeeder::class, // Membuat Province terlebih dahulu.
    CitySeeder::class, // Membuat City yang membutuhkan province_id.
    DistrictSeeder::class, // Membuat District yang membutuhkan city_id.
]);
