# REST API Wilayah — City & District

**Mata kuliah:** Pemrograman Web Service  
**Nama:** Muh. Wisnu Ali Akbar  
**NIM:** 24010110098  
**Kelas:** B  
**Stack target:** Laravel 13, PHP, MySQL, Eloquent ORM, Postman  
**Wilayah tugas:** Kalimantan Timur — kode Kemendagri 64

## Status dan ruang lingkup

Repository ini berisi **patch implementasi** untuk ditambahkan ke project Laravel 13 praktikum Pertemuan 9–10 yang sudah memiliki modul Province. Ini **bukan skeleton/full Laravel application**: file inti seperti `artisan`, `composer.json`, `.env.example`, `bootstrap/app.php`, dan implementasi Province asli tidak disertakan agar konfigurasi praktikum yang sudah ada tidak tertimpa.

Relasi domain yang dibangun:

`Province (1) → (N) City (1) → (N) District`

Tujuan desain: konsistensi data wilayah, validasi request terpusat, response JSON konsisten melalui API Resource, soft deletion, serta endpoint REST yang mudah diuji.

## Penentuan provinsi

Dua digit terakhir NIM = 98. Perhitungan sesuai formula tugas:

`(98 mod 38) + 1 = 23`

Nomor 23 pada daftar tugas adalah **Kalimantan Timur**, kode wilayah 64.

## Fitur

- CRUD City dan District.
- Endpoint relasi: City berdasarkan Province dan District berdasarkan City.
- Pagination 10 data per halaman dan pengurutan berdasarkan kode.
- Form Request untuk validasi create/update.
- `PUT` mewajibkan semua field; `PATCH` menerima field parsial.
- API Resource untuk membentuk response JSON.
- Eloquent relationship `belongsTo` / `hasMany`.
- SoftDeletes untuk City dan District.
- Proteksi penghapusan City yang masih memiliki District (HTTP 409).
- Seeder idempotent menggunakan `updateOrCreate`.
- Postman collection dan feature test sebagai baseline pengujian.

## Struktur patch

```text
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── CityController.php
│   │   └── DistrictController.php
│   ├── Requests/
│   │   ├── CityRequest.php
│   │   └── DistrictRequest.php
│   └── Resources/
│       ├── CityResource.php
│       └── DistrictResource.php
└── Models/
    ├── City.php
    └── District.php
database/
├── migrations/
│   ├── 2026_12_11_000001_create_cities_table.php
│   └── 2026_12_11_000002_create_districts_table.php
└── seeders/
    ├── CitySeeder.php
    ├── DistrictSeeder.php
    └── DatabaseSeeder-addition.php
routes/
└── api-additions.php
tests/
└── Feature/CityDistrictApiTest.php
postman/
└── PWS-City-District.postman_collection.json
PROVINCE-INTEGRATION.md
README-PATCH.md
```

## Skema data

### cities

| Kolom | Tipe/aturan | Keterangan |
|---|---|---|
| id | BIGINT, primary | ID internal |
| province_id | foreign key, restrict delete | Province induk |
| code | VARCHAR(10), unique | Kode wilayah |
| name | VARCHAR(100) | Nama kabupaten/kota |
| created_at, updated_at | timestamps | Audit waktu |
| deleted_at | nullable timestamp | Soft delete |

### districts

| Kolom | Tipe/aturan | Keterangan |
|---|---|---|
| id | BIGINT, primary | ID internal |
| city_id | foreign key, restrict delete | City induk |
| code | VARCHAR(10), unique | Kode wilayah |
| name | VARCHAR(100) | Nama kecamatan |
| created_at, updated_at | timestamps | Audit waktu |
| deleted_at | nullable timestamp | Soft delete |

Foreign key menggunakan `restrictOnDelete()` agar penghapusan fisik parent tidak menghapus data anak secara tidak sengaja. Controller menerapkan soft delete dan pemeriksaan relasi sebelum City dihapus.

## Data seeder

City:
- 64.01 — Kabupaten Paser
- 64.71 — Kota Balikpapan
- 64.72 — Kota Samarinda
- 64.74 — Kota Bontang

District (dua contoh per City):
- Paser: Batu Sopang (64.01.01), Tanjung Harapan (64.01.02)
- Balikpapan: Balikpapan Timur (64.71.01), Balikpapan Barat (64.71.02)
- Samarinda: Palaran (64.72.01), Samarinda Seberang (64.72.02)
- Bontang: Bontang Utara (64.74.01), Bontang Selatan (64.74.02)

Seeder City mencari Province dengan `code = KALTIM`. Pastikan ProvinceSeeder project utama menyimpan kode tersebut, atau sesuaikan lookup agar cocok dengan skema Province yang benar-benar digunakan.

## API contract

Semua endpoint menggunakan prefix `/api` dan header `Accept: application/json`.

### City

| Method | Endpoint | Kegunaan |
|---|---|---|
| GET | `/api/cities` | Daftar City (pagination) |
| GET | `/api/provinces/{province}/cities` | City milik Province |
| GET | `/api/cities/{city}` | Detail City + Province |
| POST | `/api/cities` | Membuat City |
| PUT | `/api/cities/{city}` | Mengganti seluruh field |
| PATCH | `/api/cities/{city}` | Memperbarui sebagian field |
| DELETE | `/api/cities/{city}` | Soft delete City |

### District

| Method | Endpoint | Kegunaan |
|---|---|---|
| GET | `/api/districts` | Daftar District (pagination) |
| GET | `/api/cities/{city}/districts` | District milik City |
| GET | `/api/districts/{district}` | Detail District + City |
| POST | `/api/districts` | Membuat District |
| PUT | `/api/districts/{district}` | Mengganti seluruh field |
| PATCH | `/api/districts/{district}` | Memperbarui sebagian field |
| DELETE | `/api/districts/{district}` | Soft delete District |

## Contoh request

### Membuat City

```http
POST /api/cities
Accept: application/json
Content-Type: application/json
```

```json
{
  "province_id": 1,
  "code": "64.71",
  "name": "Kota Balikpapan"
}
```

### Membuat District

```json
{
  "city_id": 1,
  "code": "64.71.01",
  "name": "Balikpapan Timur"
}
```

**Penting:** angka `province_id` dan `city_id` adalah primary key database, bukan kode administratif. Ambil ID aktual dari response API setelah seeding.

## Validasi dan status HTTP

| Kondisi | Status yang diharapkan |
|---|---:|
| Berhasil mengambil data | 200 |
| Berhasil membuat data | 201 |
| Berhasil menghapus (soft delete) | 204 |
| Data/model tidak ditemukan | 404 |
| Validasi gagal / kode duplikat | 422 |
| City masih memiliki District saat dihapus | 409 |
| Province masih memiliki City saat dihapus | 409, setelah integrasi Province |

Validasi City: `province_id` harus menunjuk Province aktif; `code` wajib, unik, maksimal 10 karakter; `name` wajib, maksimal 100 karakter. Validasi District menerapkan aturan serupa terhadap `city_id`.

## Integrasi ke project praktikum

1. Pastikan project Laravel 13 praktikum Pertemuan 9–10 tersedia dan endpoint Province sudah berjalan.
2. Salin file patch ke lokasi yang sama di project.
3. Gabungkan isi `routes/api-additions.php` ke `routes/api.php`; jangan menimpa route Province.
4. Tambahkan `CitySeeder` dan `DistrictSeeder` ke `DatabaseSeeder` setelah `ProvinceSeeder`.
5. Tambahkan relasi `cities()` ke model Province.
6. Pastikan ProvinceSeeder membuat Kalimantan Timur dengan `code = KALTIM`, atau sesuaikan query CitySeeder.
7. Tambahkan proteksi penghapusan Province seperti panduan `PROVINCE-INTEGRATION.md`.
8. Pertahankan konfigurasi JSON 404 dari Pertemuan 10 di `bootstrap/app.php`.

## Menjalankan dan memeriksa

Dari direktori project Laravel utama:

```bash
composer install
php artisan optimize:clear
php artisan migrate
php artisan db:seed
php artisan route:list --path=api
php artisan test
php artisan serve
```

Jangan menjalankan `migrate:fresh` pada database berisi data penting. Perintah tersebut menghapus seluruh tabel sebelum migrasi ulang.

### Checklist verifikasi

- [ ] `GET /api/cities` mengembalikan struktur pagination `data`, `links`, `meta`.
- [ ] Nested City hanya menampilkan data milik Province pada URL.
- [ ] Detail City memuat Province.
- [ ] Duplicate code menghasilkan 422.
- [ ] PUT tanpa field wajib menghasilkan 422.
- [ ] PATCH satu field berhasil.
- [ ] City dengan District tidak dapat dihapus (409).
- [ ] City tanpa District dapat di-soft-delete (204).
- [ ] Detail data terhapus menghasilkan 404 sesuai konfigurasi praktikum.
- [ ] Seluruh skenario District diuji.
- [ ] Endpoint Province tetap berfungsi setelah integrasi.

## Pengujian Postman

Import `postman/PWS-City-District.postman_collection.json` ke Postman. Periksa variable `base_url`, `province_id`, `city_id`, dan `district_id`; ganti ID contoh dengan ID database aktual. Jalankan request secara berurutan: list → detail → create → update → delete. Hindari menjalankan request delete sebelum skenario relasi selesai diuji.

## Batas verifikasi saat ini

Paket patch telah melalui pemeriksaan sintaks PHP pada file PHP yang disiapkan sebelumnya. Namun project Laravel utama tidak tersedia dalam paket ini, sehingga integrasi terhadap model Province asli, route, database, dan hasil `php artisan test` **belum dapat dinyatakan lulus**. Jalankan checklist di atas pada project praktikum sebenarnya sebelum mengumpulkan.

## Keamanan dan kebersihan repository

Jangan commit `.env`, token, password, file database lokal, `vendor/`, atau kredensial. Gunakan `.env.example` tanpa secret jika kelak menambahkan project lengkap. Periksa perubahan dengan `git status` sebelum commit.

## Commit bertahap yang disarankan

```bash
git add database/migrations app/Models
git commit -m "feat: add city and district schema and models"

git add database/seeders
git commit -m "feat: add Kaltim city and district seeders"

git add app/Http routes
git commit -m "feat: implement city and district REST endpoints"

git add tests postman README.md README-PATCH.md PROVINCE-INTEGRATION.md
git commit -m "test: add API tests and comprehensive documentation"
```

---
**Author:** Muh. Wisnu Ali Akbar · **NIM:** 24010110098 · **Class:** B
