# RESTful Web Service — Laravel 13

Dokumentasi teknis proyek **RESTful Web Service** untuk pengelolaan data hierarkis Province, City, dan District. Proyek ini dikembangkan sebagai pemenuhan tugas mata kuliah Pemrograman Web Service dengan mengacu pada alur praktikum Laravel CRUD.

## 1. Informasi Proyek

| Atribut | Keterangan |
|---|---|
| Nama mahasiswa | Muh. Wisnu Ali Akbar |
| NIM | 24010110098 |
| Kelas | B |
| Mata kuliah | Pemrograman Web Service |
| Framework | Laravel 13 |
| Jenis aplikasi | RESTful API |

## 2. Deskripsi dan Ruang Lingkup

Aplikasi menyediakan layanan REST API untuk mengelola data wilayah administratif dengan struktur relasional:

- **Province** memiliki banyak **City**.
- **City** merupakan bagian dari satu **Province** dan memiliki banyak **District**.
- **District** merupakan bagian dari satu **City**.

Implementasi mencakup operasi CRUD, validasi data, relasi antarmodel, serialisasi respons melalui API Resource, pagination, seeder data awal, serta automated feature tests.

## 3. Teknologi dan Persyaratan Sistem

| Komponen | Persyaratan |
|---|---|
| PHP | 8.3 atau lebih baru |
| Framework | Laravel 13 |
| Dependency manager | Composer |
| Database | MySQL/MariaDB atau SQLite sesuai konfigurasi |
| API client | Postman atau aplikasi sejenis |
| Runtime lokal | PHP CLI dan ekstensi PHP yang dibutuhkan Laravel |

Pastikan PHP, Composer, dan ekstensi database yang sesuai telah terpasang sebelum menjalankan aplikasi. Untuk metode instalasi otomatis Windows, script memerlukan ekstensi `pdo_sqlite`.

## 4. Dasar Penentuan Data Province

Penentuan province mengikuti formula tugas berdasarkan dua digit terakhir NIM:

`(98 mod 38) + 1 = 23`

Nomor urut 23 merujuk pada **Kalimantan Timur**, dengan kode wilayah **64**. Data tersebut digunakan sebagai province awal pada proses seeding.

## 5. Instalasi dan Konfigurasi

### 5.1. Mengambil Source Code

Clone repository dan masuk ke direktori proyek:

```bash
git clone https://github.com/lawwisnu893-svg/pws-24010110098.git
cd pws-24010110098
```

### 5.2. Instalasi Otomatis pada Windows

Buka PowerShell pada direktori proyek, kemudian jalankan:

```powershell
Set-ExecutionPolicy -Scope Process Bypass
.\setup.ps1
```

Script `setup.ps1` dirancang untuk memeriksa versi PHP dan ekstensi `pdo_sqlite`, memasang dependency Composer, membuat application key, menjalankan migration dan seeder, memeriksa API routes, serta menjalankan feature tests. Apabila seluruh pemeriksaan yang ditentukan berhasil, script akan melanjutkan dengan menjalankan development server.

Metode ini menggunakan SQLite sehingga pengguna tidak perlu membuat database MySQL secara manual. File database lokal tidak disertakan dalam repository.

### 5.3. Instalasi Manual

Buat database MySQL/MariaDB dengan nama `webservice-laravel`, kemudian jalankan perintah berikut dari direktori proyek:

```bash
composer install
```

Buat file environment:

```powershell
copy .env.example .env
```

Untuk Linux atau macOS:

```bash
cp .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

Sesuaikan konfigurasi koneksi database pada file `.env`, kemudian jalankan:

```bash
php artisan migrate
php artisan db:seed
php artisan route:list --path=api
php artisan serve
```

Secara default, development server Laravel dapat diakses melalui `http://127.0.0.1:8000`, selama alamat dan port tersebut tersedia.

> **Keamanan konfigurasi:** Jangan mengunggah file `.env`, kredensial database, application key, maupun direktori `vendor` ke repository.

## 6. Struktur Data Awal

Seeder menyediakan data awal berikut:

- 1 Province: Kalimantan Timur (KALTIM).
- 4 City: Kabupaten Paser, Kota Balikpapan, Kota Samarinda, dan Kota Bontang.
- 8 District yang terhubung dengan data City terkait.

Seeder menggunakan pendekatan `updateOrCreate` agar proses seeding dapat dijalankan kembali tanpa membuat duplikasi untuk kombinasi data yang dikelola oleh seeder.

## 7. Relasi dan Aturan Data

Relasi utama antardata adalah sebagai berikut:

| Model | Relasi | Model terkait |
|---|---|---|
| Province | One-to-Many | City |
| City | Belongs-To | Province |
| City | One-to-Many | District |
| District | Belongs-To | City |

Aturan integritas data yang diterapkan meliputi validasi referensi parent, keunikan nama City dalam Province yang sama, serta keunikan nama District dalam City yang sama. Penghapusan parent yang masih memiliki child dilindungi agar integritas relasi tetap terjaga.

## 8. Dokumentasi Endpoint API

Seluruh endpoint menggunakan prefix `/api`.

| Method | Endpoint | Deskripsi |
|---|---|---|
| GET | `/api/provinces` | Mengambil daftar Province |
| POST | `/api/provinces` | Membuat Province |
| GET | `/api/provinces/{province}` | Mengambil detail Province |
| PUT | `/api/provinces/{province}` | Memperbarui seluruh field Province |
| PATCH | `/api/provinces/{province}` | Memperbarui sebagian field Province |
| DELETE | `/api/provinces/{province}` | Menghapus Province |
| GET | `/api/provinces/{province}/cities` | Mengambil City berdasarkan Province |
| GET | `/api/cities` | Mengambil daftar City |
| POST | `/api/cities` | Membuat City |
| GET | `/api/cities/{city}` | Mengambil detail City |
| PUT | `/api/cities/{city}` | Memperbarui seluruh field City |
| PATCH | `/api/cities/{city}` | Memperbarui sebagian field City |
| DELETE | `/api/cities/{city}` | Menghapus City |
| GET | `/api/cities/{city}/districts` | Mengambil District berdasarkan City |
| GET | `/api/districts` | Mengambil daftar District |
| POST | `/api/districts` | Membuat District |
| GET | `/api/districts/{district}` | Mengambil detail District |
| PUT | `/api/districts/{district}` | Memperbarui seluruh field District |
| PATCH | `/api/districts/{district}` | Memperbarui sebagian field District |
| DELETE | `/api/districts/{district}` | Menghapus District |

### 8.1. Ketentuan Request

Gunakan header berikut pada request API:

```http
Accept: application/json
Content-Type: application/json
```

Endpoint daftar menerapkan pagination sebanyak **10 data per halaman**. Data City dan District diurutkan berdasarkan `code`.

### 8.2. Contoh Request Body

Membuat City:

```json
{
  "province_id": 1,
  "code": "64.99",
  "name": "Kota Uji"
}
```

Membuat District:

```json
{
  "city_id": 1,
  "code": "64.99.99",
  "name": "Kecamatan Uji"
}
```

Nilai ID pada contoh harus disesuaikan dengan ID parent yang benar-benar tersedia pada database. Untuk operasi **PUT**, seluruh field wajib yang ditentukan oleh validasi harus dikirim. Untuk **PATCH**, pengguna dapat mengirim field yang akan diperbarui saja.

## 9. Penanganan Respons HTTP

| Status | Makna |
|---|---|
| 200 OK | Permintaan berhasil diproses, termasuk operasi baca atau pembaruan |
| 201 Created | Data berhasil dibuat |
| 204 No Content | Data berhasil dihapus |
| 404 Not Found | Data atau endpoint tidak ditemukan |
| 405 Method Not Allowed | HTTP method tidak didukung oleh endpoint |
| 409 Conflict | Operasi ditolak karena konflik relasi, misalnya parent masih memiliki child |
| 422 Unprocessable Entity | Request tidak memenuhi aturan validasi |

Respons 404 dibedakan berdasarkan konteks:

- Model tidak ditemukan: `{"message":"Data not found."}`
- Endpoint tidak dikenal: `{"message":"Endpoint not found."}`

Respons validasi mengikuti struktur Laravel yang memuat properti `message` dan `errors`.

## 10. Pengujian

Jalankan automated tests dengan perintah:

```bash
php artisan test
```

Konfigurasi pengujian menggunakan SQLite in-memory. Hasil pengujian pada suatu lingkungan hanya dapat dinyatakan berhasil setelah perintah tersebut benar-benar dijalankan dan menghasilkan status lulus.

## 11. Continuous Integration

Repository dilengkapi workflow **Laravel CI** pada GitHub Actions. Workflow mencakup validasi Composer, instalasi dependency, pembuatan application key, migration dan seeder, pemeriksaan API routes, serta automated feature tests.

### Hasil CI yang Tercatat

<badge color="success">SUCCESS — Run #6</badge>

Workflow pada commit `45e8eab1580adb6717a5e6d872d614f72dec1980` telah selesai dengan hasil:

- **Status workflow:** Completed — Success.
- **Pengujian:** 5 feature tests passed.
- **Assertions:** 49.
- **Lingkungan:** Ubuntu, PHP 8.3, Laravel 13.46.0, dan SQLite in-memory.

Bukti eksekusi:

- [GitHub Actions — Laravel CI Run #6](https://github.com/lawwisnu893-svg/pws-24010110098/actions/runs/48615744052)
- [Commit yang diuji](https://github.com/lawwisnu893-svg/pws-24010110098/commit/45e8eab1580adb6717a5e6d872d614f72dec1980)

Hasil tersebut merupakan bukti pengujian pada lingkungan CI GitHub Actions dan tidak otomatis membuktikan bahwa aplikasi telah dijalankan pada setiap komputer pengguna.

## 12. Status Verifikasi

### 12.1. Verifikasi Otomatis

**Terverifikasi:** workflow GitHub Actions Run #6 berhasil menyelesaikan rangkaian pemeriksaan yang tercantum pada bagian Continuous Integration, termasuk automated feature tests dengan hasil 5 test lulus dan 49 assertions.

### 12.2. Verifikasi pada Komputer Lokal

**Belum diverifikasi secara langsung:** eksekusi instalasi, migration, seeder, pemeriksaan route, dan automated tests pada komputer lokal pengguna, serta pengujian endpoint secara manual menggunakan Postman.

Dokumentasi dan script instalasi telah disediakan untuk mendukung proses tersebut. Status verifikasi lokal perlu diperbarui setelah seluruh langkah benar-benar dijalankan pada perangkat pengguna dan hasilnya diperiksa.

## 13. Referensi Repository

- **Repository:** https://github.com/lawwisnu893-svg/pws-24010110098
- **Dokumentasi:** https://github.com/lawwisnu893-svg/pws-24010110098/blob/main/README.md
- **CI Workflow:** https://github.com/lawwisnu893-svg/pws-24010110098/actions

---

**Dokumentasi ini menjelaskan ruang lingkup implementasi, prosedur instalasi, kontrak endpoint, mekanisme pengujian, serta batas verifikasi proyek secara transparan.**
