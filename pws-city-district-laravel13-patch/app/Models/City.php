<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Menentukan kolom yang boleh diisi melalui City::create() dan update().
#[Fillable(['province_id', 'code', 'name'])]
class City extends Model
{
    // Mengaktifkan soft delete: data ditandai pada deleted_at, bukan dihapus permanen.
    use SoftDeletes;

    // Relasi many-to-one: satu City dimiliki oleh satu Province.
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    // Relasi one-to-many: satu City dapat memiliki banyak District.
    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }
}
