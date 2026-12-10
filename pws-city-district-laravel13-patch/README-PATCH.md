# Patch Tugas Pemrograman Web Service — City & District

**Target:** Laravel 13, database praktikum yang sudah ada  
**Provinsi tugas:** Kalimantan Timur (kode wilayah 64)  
**NIM:** 24010110098

Paket ini adalah patch source untuk digabungkan ke project Laravel praktikum Pertemuan 9–10 yang sudah memiliki modul Province. Ini bukan project Laravel lengkap. Jangan menimpa implementasi Province, `bootstrap/app.php`, atau route yang sudah berjalan.

## Penjelasan kode

Baca [PENJELASAN-KODE.md](PENJELASAN-KODE.md) untuk penjelasan fungsi setiap file, alur request, method controller, model, Form Request, Resource, migration, seeder, route, feature test, dan Postman. Komentar berbahasa Indonesia juga ditambahkan langsung pada source PHP.

## Struktur patch

- `app/Models/`: model City dan District beserta relasi.
- `app/Http/Requests/`: validasi input City dan District.
- `app/Http/Resources/`: format response JSON.
- `app/Http/Controllers/Api/`: logika endpoint REST.
- `database/migrations/`: struktur tabel City dan District.
- `database/seeders/`: data awal City dan District.
- `routes/api-additions.php`: route tambahan untuk digabung ke routes/api.php.
- `tests/Feature/`: skenario feature test API.
- `postman/`: koleksi request pengujian manual.
- `PROVINCE-INTEGRATION.md`: penyesuaian modul Province yang diperlukan.

## Langkah integrasi

1. Pastikan endpoint Province pada project Laravel 13 praktikum masih berfungsi.
2. Salin file patch ke direktori project dengan struktur yang sama.
3. Gabungkan import dan route dari `routes/api-additions.php` ke `routes/api.php`.
4. Gabungkan CitySeeder dan DistrictSeeder ke DatabaseSeeder setelah ProvinceSeeder.
5. Tambahkan relasi `cities()` pada model Province.
6. Pastikan ProvinceSeeder membuat Province dengan kode `KALTIM`, atau sesuaikan lookup CitySeeder dengan kode yang benar-benar tersimpan.
7. Terapkan proteksi penghapusan Province sesuai `PROVINCE-INTEGRATION.md`.
8. Pertahankan konfigurasi JSON 404 dari praktikum.

## Catatan penting

- `province_id` dan `city_id` adalah ID primary key database, bukan kode wilayah.
- Jalankan migration dan seeder setelah memeriksa konfigurasi database.
- Hindari `migrate:fresh` jika database berisi data penting.
- Sintaks file PHP patch telah diperiksa dengan `php -l`; pengujian integrasi tetap perlu dilakukan pada project utama.
