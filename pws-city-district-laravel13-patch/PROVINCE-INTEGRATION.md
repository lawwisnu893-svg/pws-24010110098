# Integrasi City & District ke modul Province

Tugas meminta City dan District ditambahkan ke project Laravel 13 praktikum yang sudah selesai sampai Pertemuan 10. Karena project inti Province tidak disertakan dalam patch, lakukan perubahan berikut pada file project utama tanpa mengganti seluruh file yang sudah ada.

## 1. Tambahkan relasi pada `app/Models/Province.php`

Tambahkan import:

```php
use Illuminate\Database\Eloquent\Relations\HasMany;
```

Tambahkan method berikut di dalam class `Province`:

```php
// Satu Province mempunyai banyak City.
public function cities(): HasMany
{
    return $this->hasMany(City::class);
}
```

Pastikan `use App\Models\City;` tidak diperlukan jika Province dan City berada pada namespace `App\Models` yang sama.

## 2. Tambahkan Kalimantan Timur pada ProvinceSeeder

Buka `database/seeders/ProvinceSeeder.php`. Pertahankan data provinsi yang sudah ada, lalu tambahkan data berikut dengan pola seeder praktikum:

```php
Province::updateOrCreate(
    ['code' => 'KALTIM'],
    ['name' => 'Kalimantan Timur']
);
```

Pastikan import `App\Models\Province;` tersedia. CitySeeder mencari Province berdasarkan kode `KALTIM`, bukan ID database yang ditebak.

## 3. Cegah Province dihapus ketika masih memiliki City

Pada `app/Http/Controllers/Api/ProvinceController.php`, ubah method `destroy` menjadi:

```php
public function destroy(Province $province)
{
    abort_if(
        $province->cities()->exists(),
        409,
        'Province still has cities.'
    );

    $province->delete();

    return response()->noContent();
}
```

Pastikan class controller sudah menggunakan model `Province` seperti pada modul praktikum.

## 4. Daftarkan route tambahan

Buka `routes/api.php`. Pertahankan route Province yang sudah ada, lalu tambahkan isi `routes/api-additions.php` dari patch ini. File tambahan tersebut mendaftarkan route bertingkat dan CRUD City/District.

## 5. Atur urutan seeder

Di dalam method `run()` pada `database/seeders/DatabaseSeeder.php`, panggil seeder dalam urutan induk ke anak:

```php
$this->call([
    ProvinceSeeder::class,
    CitySeeder::class,
    DistrictSeeder::class,
]);
```

Tambahkan import jika struktur file DatabaseSeeder memerlukannya. Jangan membuat dua pemanggilan seeder yang saling menduplikasi.

## 6. Pertahankan konfigurasi 404 Pertemuan 10

Jangan mengganti atau menghapus pengaturan di `bootstrap/app.php`. Tugas mengharuskan:
- ID/model tidak ditemukan: `{"message":"Data not found."}`
- URL tidak dikenal: `{"message":"Endpoint not found."}`

## 7. Jalankan pemeriksaan

Dari direktori project utama:

```bash
php artisan route:list --path=api
php artisan migrate
php artisan db:seed
php artisan test
```

Jangan gunakan `migrate:fresh` pada database yang berisi data penting karena perintah itu menghapus seluruh tabel dan membuatnya kembali.

**Catatan:** patch tidak menyertakan file Province asli. Salin perubahan di atas ke file Province yang sudah ada; jangan mengganti project praktikum dengan patch ini.
