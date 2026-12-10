<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Mengizinkan hanya kolom ini diisi secara mass assignment.
#[Fillable(['city_id', 'code', 'name'])]
class District extends Model
{
    // Data yang dihapus tetap tersimpan dengan penanda deleted_at.
    use SoftDeletes;

    // Relasi many-to-one: setiap District berada di bawah satu City.
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
