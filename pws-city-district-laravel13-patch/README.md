# REST API Wilayah — City & District

**Mata kuliah:** Pemrograman Web Service  
**Nama:** Muh. Wisnu Ali Akbar  
**NIM:** 24010110098  
**Kelas:** B  
**Provinsi tugas:** Kalimantan Timur — kode Kemendagri 64

## Penjelasan kode

Baca [PENJELASAN-KODE.md](PENJELASAN-KODE.md) untuk penjelasan setiap file PHP, route, migration, seeder, test, Postman, dan alur request. Komentar berbahasa Indonesia juga tersedia langsung di source PHP.

## Deskripsi

Project ini merupakan patch REST API wilayah untuk project Laravel 13 praktikum yang sudah memiliki modul Province. Relasi data: **Province → City → District**. Patch mencakup model, migration, seeder, Form Request, API Resource, controller, route tambahan, feature test, dan koleksi Postman.

## Perhitungan provinsi

Dua digit terakhir NIM = 98. Formula tugas: `(98 mod 38) + 1 = 22 + 1 = 23`. Nomor 23 pada daftar tugas adalah Kalimantan Timur, kode wilayah Kemendagri 64.

## Data awal

- 64.01 — Kabupaten Paser
- 64.71 — Kota Balikpapan
- 64.72 — Kota Samarinda
- 64.74 — Kota Bontang

DistrictSeeder menambahkan dua kecamatan untuk setiap City. Pastikan ProvinceSeeder membuat Province dengan `code = KALTIM`, karena CitySeeder mencari kode tersebut.

## Endpoint

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/cities` | Daftar City, pagination 10 |
| GET | `/api/provinces/{province}/cities` | City berdasarkan Province |
| GET | `/api/cities/{city}` | Detail City + Province |
| POST | `/api/cities` | Membuat City |
| PUT/PATCH | `/api/cities/{city}` | Memperbarui City |
| DELETE | `/api/cities/{city}` | Soft delete; 409 jika masih memiliki District |
| GET | `/api/districts` | Daftar District, pagination 10 |
| GET | `/api/cities/{city}/districts` | District berdasarkan City |
| GET | `/api/districts/{district}` | Detail District + City |
| POST | `/api/districts` | Membuat District |
| PUT/PATCH | `/api/districts/{district}` | Memperbarui District |
| DELETE | `/api/districts/{district}` | Soft delete |

## Integrasi

Gabungkan `routes/api-additions.php` ke `routes/api.php`, panggil CitySeeder dan DistrictSeeder setelah ProvinceSeeder, tambahkan relasi `Province::cities()`, serta proteksi delete Province sesuai [PROVINCE-INTEGRATION.md](PROVINCE-INTEGRATION.md). Jangan menimpa konfigurasi praktikum yang sudah ada.

## Pengujian

Jalankan migration, seeder, route:list, feature test, dan Postman pada project utama. Jangan gunakan `migrate:fresh` jika database berisi data penting. Sintaks PHP patch sudah diperiksa menggunakan `php -l`; integrasi database dan feature test Laravel belum dapat diklaim lulus tanpa project utama.
