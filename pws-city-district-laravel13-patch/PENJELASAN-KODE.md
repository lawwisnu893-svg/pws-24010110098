# PENJELASAN KODE — REST API CITY & DISTRICT

Dokumen ini menjelaskan tujuan setiap file, alur request, method penting, serta cara menguji API. Komentar berbahasa Indonesia juga ditambahkan langsung ke source PHP.

## 1. Alur aplikasi

Struktur data: **Province → City → District**. Klien mengirim request HTTP; route memilih controller; Form Request memvalidasi input; controller menjalankan logika melalui Eloquent Model; API Resource membentuk JSON response.

## 2. Penjelasan file

| File | Fungsi |
|---|---|
| `routes/api-additions.php` | Menghubungkan URL ke controller. Route relasi `byProvince` dan `byCity` mengambil data anak berdasarkan induk. `Route::apiResource` membentuk route CRUD. Gabungkan ke `routes/api.php`, jangan menimpa file route. |
| `app/Models/City.php` | Model tabel `cities`. `#[Fillable]` membatasi mass assignment; `SoftDeletes` mengaktifkan soft delete; `province()` adalah `belongsTo`; `districts()` adalah `hasMany`. |
| `app/Models/District.php` | Model tabel `districts`. `city()` menghubungkan District ke satu City; `SoftDeletes` mempertahankan record setelah soft delete. |
| `app/Http/Requests/CityRequest.php` | Validasi input City: foreign key Province aktif, tipe data, panjang field, dan kode unik. PUT mewajibkan semua field; PATCH mengizinkan field parsial. |
| `app/Http/Requests/DistrictRequest.php` | Validasi input District dengan pola yang sama, tetapi foreign key mengarah ke tabel `cities`. |
| `app/Http/Resources/CityResource.php` | Format JSON City. `toArray()` menentukan field response; `whenLoaded('province')` menyertakan Province jika relasi telah dimuat. |
| `app/Http/Resources/DistrictResource.php` | Format JSON District, termasuk `city_id` dan relasi City jika sudah dimuat. |
| `app/Http/Controllers/Api/CityController.php` | Logika endpoint City: `index` daftar; `byProvince` filter induk; `store` buat; `show` detail; `update` ubah; `destroy` memeriksa relasi District sebelum soft delete. |
| `app/Http/Controllers/Api/DistrictController.php` | Logika endpoint District: daftar, filter berdasarkan City, buat, detail, ubah, dan soft delete. |
| `database/migrations/*create_cities_table.php` | Membuat tabel City: primary key, foreign key Province, kode unik, nama, timestamps, dan deleted_at. |
| `database/migrations/*create_districts_table.php` | Membuat tabel District dengan foreign key City. `restrictOnDelete()` mencegah penghapusan fisik induk saat masih punya anak. |
| `database/seeders/CitySeeder.php` | Mencari Province berkode `KALTIM`, lalu `updateOrCreate()` empat kabupaten/kota agar seeder aman dijalankan ulang. |
| `database/seeders/DistrictSeeder.php` | Mencari City berdasarkan `city_code`, lalu membuat delapan contoh kecamatan dengan `updateOrCreate()`. |
| `database/seeders/DatabaseSeeder-addition.php` | Potongan untuk digabungkan ke `DatabaseSeeder::run()`; urutan wajib Province, City, lalu District. |
| `tests/Feature/CityDistrictApiTest.php` | Feature test. `RefreshDatabase` mengisolasi database test; `setUp()` membuat data induk; method `test_...` memeriksa skenario API. |
| `postman/PWS-City-District.postman_collection.json` | Koleksi request Postman. Tujuan tiap request dijelaskan melalui properti description karena JSON tidak mendukung komentar `//`. |
| `PROVINCE-INTEGRATION.md` | Panduan relasi `cities()`, seeder KALTIM, proteksi penghapusan Province, dan urutan seeder. |

## 3. Arti method Controller

- `index()`: mengambil daftar data, mengurutkan berdasarkan `code`, dan memaginasi 10 data.
- `byProvince()` / `byCity()`: query melalui relasi induk agar hanya data anak yang terkait yang diambil.
- `store()`: menyimpan data baru menggunakan `$request->validated()`.
- `show()`: menampilkan satu record melalui route model binding Laravel.
- `update()`: memperbarui record dari input tervalidasi; `fresh()` mengambil data terbaru.
- `destroy()`: menjalankan soft delete. City diperiksa lebih dulu agar tidak dihapus saat masih punya District.

## 4. Status HTTP

| Status | Arti |
|---|---|
| 200 | GET, PUT, atau PATCH berhasil. |
| 201 | Data berhasil dibuat. |
| 204 | Penghapusan berhasil tanpa body. |
| 404 | Data atau endpoint tidak ditemukan; format mengikuti konfigurasi project praktikum. |
| 409 | Konflik relasi, misalnya City masih memiliki District. |
| 422 | Input gagal validasi, misalnya kode duplikat atau field wajib kosong. |

## 5. Integrasi wajib

1. Patch ini untuk project Laravel 13 yang sudah memiliki modul Province; bukan aplikasi Laravel lengkap.
2. Pastikan model Province memiliki relasi `cities()`.
3. Pastikan ProvinceSeeder membuat `code = KALTIM`, atau sesuaikan lookup CitySeeder dengan kode aktual.
4. Gabungkan route dan potongan DatabaseSeeder ke file project yang sudah ada.
5. Pastikan `ProvinceResource` tersedia untuk digunakan CityResource.
6. Jalankan migration, seeder, dan test pada database development/test yang benar.
7. Jangan menjalankan `migrate:fresh` pada database berisi data penting.

## 6. Alur contoh POST City

1. Klien mengirim `POST /api/cities` dengan `province_id`, `code`, dan `name`.
2. Route meneruskan request ke `CityController::store()`.
3. Laravel menjalankan aturan pada `CityRequest`.
4. Jika valid, `$request->validated()` menghasilkan field yang diizinkan.
5. `City::create()` menyimpan record.
6. `load('province')` memuat Province induk.
7. `CityResource` membentuk JSON response.

**Catatan:** komentar menjelaskan maksud kode, bukan bukti integrasi lulus. Sintaks PHP dapat diperiksa dengan `php -l`; feature test, database, dan Postman harus dijalankan pada project utama.
