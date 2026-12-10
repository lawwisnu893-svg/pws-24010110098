# REST API Wilayah — City & District

**Mata kuliah:** Pemrograman Web Service  
**Nama:** Muh. Wisnu Ali Akbar  
**NIM:** 24010110098  
**Kelas:** B  
**Stack target:** Laravel 13, PHP, MySQL, Eloquent ORM, Postman  
**Wilayah tugas:** Kalimantan Timur — kode Kemendagri 64

## Status dan ruang lingkup

Repository ini berisi patch implementasi untuk digabungkan ke project Laravel 13 praktikum Pertemuan 9–10 yang sudah memiliki modul Province. Paket patch bukan skeleton atau aplikasi Laravel lengkap; file inti seperti `artisan`, `composer.json`, `.env.example`, `bootstrap/app.php`, dan implementasi Province asli tidak disertakan agar konfigurasi praktikum tidak tertimpa.

Relasi data: **Province → City → District**. Fitur mencakup CRUD City dan District, endpoint relasi bertingkat, pagination, validasi Form Request, API Resource, Eloquent relationship, soft delete, seeder, Postman collection, dan feature test.

## Penentuan provinsi

Dua digit terakhir NIM = 98. Perhitungan formula tugas: `(98 mod 38) + 1 = 23`. Nomor 23 pada daftar tugas adalah Kalimantan Timur, kode wilayah 64.

## Struktur dan dokumentasi

Source code yang telah diberi komentar berbahasa Indonesia tersedia di folder [`pws-city-district-laravel13-patch/`](pws-city-district-laravel13-patch/).

**Mulai dari:**
- [`PENJELASAN-KODE.md`](pws-city-district-laravel13-patch/PENJELASAN-KODE.md) — penjelasan fungsi setiap file, alur request, controller, model, validasi, migration, seeder, route, resource, test, dan Postman.
- [`README.md`](pws-city-district-laravel13-patch/README.md) — gambaran proyek, endpoint, validasi, instalasi, dan pengujian.
- [`README-PATCH.md`](pws-city-district-laravel13-patch/README-PATCH.md) — cara menggabungkan patch ke project praktikum.
- [`PROVINCE-INTEGRATION.md`](pws-city-district-laravel13-patch/PROVINCE-INTEGRATION.md) — perubahan relasi dan seeder Province yang dibutuhkan.
- [`PWS-City-District.postman_collection.json`](pws-city-district-laravel13-patch/postman/PWS-City-District.postman_collection.json) — koleksi request Postman.

## Endpoint API

Semua endpoint memakai prefix `/api` dan header `Accept: application/json`.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/cities` | Daftar City dengan pagination |
| GET | `/api/provinces/{province}/cities` | City berdasarkan Province |
| GET | `/api/cities/{city}` | Detail City beserta Province |
| POST | `/api/cities` | Membuat City |
| PUT/PATCH | `/api/cities/{city}` | Memperbarui City |
| DELETE | `/api/cities/{city}` | Soft delete City; 409 jika masih memiliki District |
| GET | `/api/districts` | Daftar District dengan pagination |
| GET | `/api/cities/{city}/districts` | District berdasarkan City |
| GET | `/api/districts/{district}` | Detail District beserta City |
| POST | `/api/districts` | Membuat District |
| PUT/PATCH | `/api/districts/{district}` | Memperbarui District |
| DELETE | `/api/districts/{district}` | Soft delete District |

## Data seeder

City: 64.01 Kabupaten Paser, 64.71 Kota Balikpapan, 64.72 Kota Samarinda, dan 64.74 Kota Bontang. Seeder District menambahkan dua contoh kecamatan untuk setiap City.

CitySeeder mencari Province dengan `code = KALTIM`. Pastikan ProvinceSeeder pada project utama menyimpan kode tersebut atau sesuaikan lookup agar cocok dengan skema yang benar-benar digunakan. `province_id` dan `city_id` pada request adalah ID database, bukan kode administratif.

## Integrasi dan pengujian

1. Salin source patch ke project Laravel 13 praktikum.
2. Gabungkan `routes/api-additions.php` ke `routes/api.php`; jangan menimpa route Province.
3. Gabungkan pemanggilan CitySeeder dan DistrictSeeder ke `DatabaseSeeder` setelah ProvinceSeeder.
4. Tambahkan relasi `cities()` pada model Province dan proteksi penghapusan Province sesuai panduan integrasi.
5. Periksa `.env`, lalu jalankan `php artisan migrate`, `php artisan db:seed`, `php artisan route:list --path=api`, dan `php artisan test` pada project utama.

Jangan menjalankan `migrate:fresh` pada database yang berisi data penting. Paket ini belum dapat diklaim lulus integrasi atau test Laravel karena project utama Province dan database praktikum tidak disertakan. Sintaks file PHP patch sudah diperiksa dengan `php -l`; pengujian integrasi tetap harus dilakukan di project asli.

## Keamanan

Jangan commit `.env`, token, password, kredensial, database lokal, atau folder `vendor/`. Pastikan `.gitignore` tetap aktif.

---
**Author:** Muh. Wisnu Ali Akbar · **NIM:** 24010110098 · **Class:** B
