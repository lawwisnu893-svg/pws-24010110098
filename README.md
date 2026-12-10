# REST API Wilayah — City & District

**Mata kuliah:** Pemrograman Web Service  
**Nama:** Muh. Wisnu Ali Akbar  
**NIM:** 24010110098  
**Kelas:** B  
**Framework:** Laravel 13  
**Provinsi tugas:** Kalimantan Timur (kode wilayah Kemendagri 64)

## Tujuan

Membangun REST API untuk dua tabel yang saling berelasi pada project praktikum Laravel yang sudah memiliki modul Province:

**Province → City → District**

Tugas 1 membuat tabel `cities`, CitySeeder, dan CRUD `/api/cities`. Tugas 2 membuat tabel `districts`, DistrictSeeder, dan CRUD `/api/districts`.

## Perhitungan provinsi

Dua digit terakhir NIM adalah 98. Perhitungan nomor provinsi: `(98 mod 38) + 1 = 22 + 1 = 23`. Nomor 23 pada daftar tugas adalah Kalimantan Timur, dengan kode wilayah 64.

## Source code

Folder [pws-city-district-laravel13-patch](pws-city-district-laravel13-patch/) berisi source code City dan District:
- Model `City` dan `District` menggunakan `#[Fillable]`, `SoftDeletes`, dan relasi Eloquent.
- Migration untuk tabel `cities` dan `districts`.
- `CitySeeder` berisi minimal empat kabupaten/kota Kalimantan Timur.
- `DistrictSeeder` berisi minimal delapan kecamatan, dua untuk setiap City.
- Form Request untuk validasi POST, PUT, dan PATCH.
- API Resource untuk format JSON dan relasi induk.
- Controller untuk CRUD, pagination, urutan kode, dan route bertingkat.
- Feature test dan Postman collection.

## Endpoint

Semua endpoint menggunakan prefix `/api` dan header `Accept: application/json`.

| Method | Endpoint | Kegunaan |
|---|---|---|
| GET | `/api/cities` | Daftar City, pagination 10, urut kode |
| GET | `/api/provinces/{province}/cities` | Daftar City per Province |
| GET | `/api/cities/{city}` | Detail City beserta Province |
| POST | `/api/cities` | Membuat City |
| PUT/PATCH | `/api/cities/{city}` | Memperbarui City |
| DELETE | `/api/cities/{city}` | Soft delete; 409 jika masih punya District |
| GET | `/api/districts` | Daftar District, pagination 10, urut kode |
| GET | `/api/cities/{city}/districts` | Daftar District per City |
| GET | `/api/districts/{district}` | Detail District beserta City |
| POST | `/api/districts` | Membuat District |
| PUT/PATCH | `/api/districts/{district}` | Memperbarui District |
| DELETE | `/api/districts/{district}` | Soft delete |

## Cara mengintegrasikan

Ini adalah patch, bukan project Laravel lengkap. Tugas meminta memakai project praktikum yang sama; jangan membuat project baru. Gabungkan file patch ke project Laravel 13 yang sudah ada. Khususnya:
1. Tambahkan relasi `cities()` pada model Province.
2. Tambahkan Province Kalimantan Timur berkode `KALTIM` pada ProvinceSeeder.
3. Ubah `ProvinceController::destroy()` agar mengembalikan 409 jika Province masih punya City.
4. Gabungkan route dari `routes/api-additions.php` ke `routes/api.php`.
5. Panggil ProvinceSeeder, CitySeeder, dan DistrictSeeder secara berurutan pada DatabaseSeeder.
6. Pertahankan konfigurasi JSON 404 dari Pertemuan 10.

Lihat [PENJELASAN-KODE.md](pws-city-district-laravel13-patch/PENJELASAN-KODE.md) dan [PROVINCE-INTEGRATION.md](pws-city-district-laravel13-patch/PROVINCE-INTEGRATION.md).

## Pengujian

Pada project utama, jalankan `php artisan route:list --path=api`, `php artisan migrate`, `php artisan db:seed`, dan `php artisan test`. Uji request di Postman sesuai koleksi yang disediakan.

Jangan jalankan `migrate:fresh` pada database yang berisi data penting. Sintaks source patch telah diperiksa sebelumnya; integrasi database dan pengujian Laravel harus diverifikasi pada project utama.

**Author:** Muh. Wisnu Ali Akbar — **NIM:** 24010110098 — **Kelas:** B
