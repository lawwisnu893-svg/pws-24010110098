<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membangun tabel districts yang menjadi anak dari tabel cities.
return new class extends Migration
{
    // Dijalankan saat php artisan migrate.
    public function up(): void
    {
        Schema::create('districts', function (Blueprint $table) {
            $table->id(); // Primary key untuk setiap District.
            // Foreign key ke cities; restrict menjaga City yang masih memiliki District.
            $table->foreignId('city_id')->constrained()->restrictOnDelete();
            $table->string('code', 10)->unique(); // Kode kecamatan harus unik, maksimal 10 karakter.
            $table->string('name', 100); // Nama kecamatan maksimal 100 karakter.
            $table->timestamps(); // Membuat created_at dan updated_at.
            $table->softDeletes(); // Membuat deleted_at untuk soft delete.
        });
    }

    // Dijalankan saat rollback untuk menghapus tabel districts.
    public function down(): void
    {
        Schema::dropIfExists('districts');
    }
};
