# REST API Wilayah — City & District

**Mata kuliah:** Pemrograman Web Service  
**Nama:** Muh. Wisnu Ali Akbar  
**NIM:** 24010110098  
**Kelas:** B  
**Stack:** Laravel 13, PHP, MySQL, Eloquent ORM, Postman  
**Wilayah tugas:** Kalimantan Timur — kode Kemendagri 64

## Status proyek

Repository ini berisi patch untuk digabungkan ke project Laravel 13 praktikum Pertemuan 9–10 yang sudah memiliki modul Province. Ini bukan aplikasi Laravel lengkap; file inti seperti `artisan`, `composer.json`, `.env.example`, `bootstrap/app.php`, dan implementasi Province asli tidak disertakan agar konfigurasi praktikum tidak tertimpa.

Relasi data: **Province → City → District**. Fitur meliputi CRUD City dan District, endpoint relasi bertingkat, pagination, Form Request, API Resource, Eloquent relationship, soft delete, seeder, Postman collection, dan feature test.

## Penentuan provinsi

Dua digit terakhir NIM = 98. Formula tugas: `(98 mod 38) + 1 = 23`. Nomor 23 pada daftar tugas adalah Kalimantan Timur, kode wilayah 64.

## Mulai membaca

- [Penjelasan setiap kode](pws-city-district-laravel13-patch/PENJELASAN-KODE.md) — fungsi file, method controller, model, validasi, migration, seeder, route, resource, test, dan alur request.
- [README patch](pws-city-district-laravel13-patch/README-PATCH.md) — cara mengintegrasikan file.
- [Panduan integrasi Province](pws-city-district-laravel13-patch/PROVINCE-INTEGRATION.md) — relasi, seeder, dan proteksi penghapusan Province.
- [Postman collection](pws-city-district-laravel13-patch/postman/PWS-City-District.postman_collection.json) — request pengujian API.

File PHP diberi komentar berbahasa Indonesia pada deklarasi class, method, validasi, query, relasi, dan operasi database. Koleksi Postman menggunakan deskripsi pada collection, variabel, dan request.

## Endpoint API

Semua endpoint memakai prefix `/api` dan header `Accept: application/json`.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/cities` | Daftar City dengan pagination |
| GET | `/api/provinces/{province}/cities` | City berdasarkan Province |
| GET | `/api/cities/{city}` | Detail City beserta Province |
| POST | `/api/cities` | Membuat City |
| PUT/PATCH | `/api/cities/{city}` | Memperbarui City |
| DELETE | `/api/cities/{city}` | Soft delete City; 409 jika masih punya District |
| GET | `/api/districts` | Daftar District dengan pagination |
| GET | `/api/cities/{city}/districts` | District berdasarkan City |
| GET | `/api/districts/{district}` | Detail District beserta City |
| POST | `/api/districts` | Membuat District |
| PUT/PATCH | `/api/districts/{district}` | Memperbarui District |
| DELETE | `/api/districts/{district}` | Soft delete District |

## Data seeder

City: 64.01 Kabupaten Paser, 64.71 Kota Balikpapan, 64.72 Kota Samarinda, dan 64.74 Kota Bontang. DistrictSeeder menambahkan dua contoh kecamatan untuk setiap City.

CitySeeder mencari Province dengan `code = KALTIM`. Pastikan ProvinceSeeder project utama menyimpan kode tersebut atau sesuaikan lookup dengan skema aktual. `province_id` dan `city_id` adalah ID database, bukan kode administratif.

## Integrasi dan pengujian

1. Salin source patch ke project Laravel 13 praktikum.
2. Gabungkan `routes/api-additions.php` ke `routes/api.php`; jangan menimpa route Province.
3. Gabungkan CitySeeder dan DistrictSeeder ke DatabaseSeeder setelah ProvinceSeeder.
4. Tambahkan relasi `cities()` pada model Province dan proteksi penghapusan Province sesuai panduan.
5. Pastikan ProvinceResource tersedia untuk CityResource.
6. Jalankan pada project utama: `php artisan migrate`, `php artisan db:seed`, `php artisan route:list --path=api`, dan `php artisan test`.

Jangan menjalankan `migrate:fresh` pada database berisi data penting. Sintaks PHP patch diperiksa dengan `php -l`, tetapi integrasi, database, feature test Laravel, dan Postman belum dapat dinyatakan lulus tanpa dijalankan pada project utama.

## Keamanan

Jangan commit `.env`, token, password, kredensial, database lokal, atau folder `vendor/`. Pastikan `.gitignore` aktif.

**Author:** Muh. Wisnu Ali Akbar · **NIM:** 24010110098 · **Kelas:** B
