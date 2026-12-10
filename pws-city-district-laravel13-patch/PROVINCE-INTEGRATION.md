# Integrasi wajib pada Province yang sudah ada

Jangan mengganti project praktikum atau `bootstrap/app.php`. Tambahkan bagian berikut pada file yang sudah ada.

## 1. `app/Models/Province.php`

Tambahkan import jika belum ada:

```php
use Illuminate\Database\Eloquent\Relations\HasMany;
```

Tambahkan relasi di dalam class:

```php
public function cities(): HasMany
{
    return $this->hasMany(City::class);
}
```

## 2. `database/seeders/ProvinceSeeder.php`

Tambahkan provinsi tugas. Jika seeder sudah memakai `updateOrCreate`, pertahankan pola tersebut:

```php
Province::updateOrCreate(
    ['code' => 'KALTIM'],
    ['name' => 'Kalimantan Timur']
);
```

CitySeeder mengambil Province berdasarkan `code = KALTIM`, bukan ID yang ditebak.

## 3. `app/Http/Controllers/Api/ProvinceController.php`

Pada method `destroy`, sebelum `$province->delete()`, tambahkan:

```php
abort_if(
    $province->cities()->exists(),
    409,
    'Province still has cities.'
);
```

Contoh method lengkap:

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

## 4. `database/seeders/DatabaseSeeder.php`

Urutan pemanggilan harus induk ke anak:

```php
$this->call([
    ProvinceSeeder::class,
    CitySeeder::class,
    DistrictSeeder::class,
]);
```

## 5. Jangan mengubah `bootstrap/app.php`

Tugas secara eksplisit meminta format 404 yang sudah dibuat di Pertemuan 10:
- Model binding gagal: `{"message":"Data not found."}`
- URL tidak dikenal: `{"message":"Endpoint not found."}`

Pertahankan konfigurasi yang sudah berjalan dari praktikum.
