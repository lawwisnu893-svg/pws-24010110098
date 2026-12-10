# PWS Web Service — Laravel 13
**Nama:** Muh. Wisnu Ali Akbar  
**NIM:** 24010110098  
**Kelas:** B  
**Mata kuliah:** Pemrograman Web Service

Project ini dibangun sebagai fondasi mandiri Laravel 13 mengikuti alur Modul Pertemuan 10 (CRUD Province), lalu diperluas dengan City dan District.

## Teknologi
PHP >= 8.3, Laravel 13, Composer, MySQL/MariaDB (XAMPP), Postman.

## Perhitungan provinsi
Dua digit terakhir NIM = 98. Rumus tugas: (98 mod 38) + 1 = 23. Nomor 23 adalah Kalimantan Timur, kode wilayah 64.

## Instalasi otomatis (Windows PowerShell)

Setelah clone repository, buka PowerShell di folder project dan jalankan:

```powershell
Set-ExecutionPolicy -Scope Process Bypass
.\\setup.ps1
```

Script memeriksa PHP >= 8.3 dan ekstensi `pdo_sqlite`, memasang dependency, membuat application key, menjalankan migration + seeder, memeriksa route, menjalankan feature test, lalu menyalakan server jika seluruh pemeriksaan lulus. Script menggunakan SQLite agar tidak perlu membuat database MySQL secara manual. File database lokal tidak masuk Git.

## Instalasi manual
1. Buat database MySQL bernama `webservice-laravel`.
2. Jalankan:
```bash
composer install
copy .env.example .env
php artisan key:generate
```
Pada Linux/macOS, gunakan `cp .env.example .env`.
3. Atur koneksi DB pada `.env`, kemudian:
```bash
php artisan migrate
php artisan db:seed
php artisan route:list --path=api
php artisan serve
```
Jangan commit `.env` atau folder `vendor`.

## Data awal
Province Kalimantan Timur (KALTIM), empat City (Kabupaten Paser, Kota Balikpapan, Kota Samarinda, Kota Bontang), dan delapan District. Seeder memakai updateOrCreate agar idempotent.

## Endpoint
| Method | Endpoint | Kegunaan |
|---|---|---|
| GET/POST | /api/provinces | Daftar / tambah Province |
| GET/PUT/PATCH/DELETE | /api/provinces/{province} | Detail, ubah, hapus Province |
| GET | /api/provinces/{province}/cities | City berdasarkan Province |
| GET/POST | /api/cities | Daftar / tambah City |
| GET/PUT/PATCH/DELETE | /api/cities/{city} | Detail, ubah, hapus City |
| GET | /api/cities/{city}/districts | District berdasarkan City |
| GET/POST | /api/districts | Daftar / tambah District |
| GET/PUT/PATCH/DELETE | /api/districts/{district} | Detail, ubah, hapus District |

Semua list dipaginasi 10 data per halaman; City dan District diurutkan berdasarkan code. Gunakan header `Accept: application/json`.

## Contoh body
City: `{"province_id":1,"code":"64.99","name":"Kota Uji"}`  
District: `{"city_id":1,"code":"64.99.99","name":"Kecamatan Uji"}`

PUT wajib mengirim semua field; PATCH boleh sebagian. Nama City unik dalam Province yang sama, nama District unik dalam City yang sama. Foreign key harus menunjuk parent aktif.

## Status HTTP
200 berhasil membaca/memperbarui; 201 berhasil membuat; 204 berhasil menghapus; 404 data/endpoint tidak ditemukan; 409 parent masih memiliki child; 422 validasi gagal; 405 method tidak didukung.

Format 404: `{"message":"Data not found."}` untuk model tidak ada dan `{"message":"Endpoint not found."}` untuk URL tidak dikenal. Validasi Laravel mengembalikan `message` dan `errors`.

## Continuous Integration

GitHub Actions menjalankan `composer validate`, instalasi dependency, migration dan seeder, pemeriksaan API routes, serta feature tests. Lihat tab **Actions** untuk hasil eksekusi terbaru.

## Testing
```bash
php artisan test
```
Test disiapkan menggunakan SQLite in-memory. Status lulus/gagal hanya boleh dinyatakan setelah perintah dijalankan di lingkungan dengan dependensi terpasang.

## Catatan status

**VERIFIED — GitHub Actions CI:** Commit `45e8eab1580adb6717a5e6d872d614f72dec1980` berhasil menjalankan workflow **Laravel CI** (Run #6). Composer validation, instalasi dependency, migration, seeder, pemeriksaan API routes, dan automated feature tests selesai dengan status **SUCCESS**. Hasil pengujian: **5 feature tests passed, 49 assertions** pada lingkungan GitHub Actions (Ubuntu, PHP 8.3, SQLite in-memory).

Bukti:
- [GitHub Actions Run #6](https://github.com/lawwisnu893-svg/pws-24010110098/actions/runs/48615744052)
- [Commit CI terbaru](https://github.com/lawwisnu893-svg/pws-24010110098/commit/45e8eab1580adb6717a5e6d872d614f72dec1980)

**NOT VERIFIED — Komputer lokal:** Eksekusi instalasi, migration, seeder, route check, dan pengujian langsung di komputer lokal, serta pengujian manual melalui Postman, masih perlu dilakukan dan diverifikasi pada perangkat pengguna.
