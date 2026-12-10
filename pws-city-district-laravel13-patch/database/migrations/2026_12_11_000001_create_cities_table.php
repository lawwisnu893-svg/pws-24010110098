<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membangun tabel cities yang terhubung ke tabel provinces.
return new class extends Migration
{
    // Dijalankan saat php artisan migrate.
    public function up(): void
    {
        Schema::create('cities', function (Blueprint $table) {
            $table->id(); // Primary key auto-increment untuk setiap City.
            // Foreign key ke provinces; restrict mencegah penghapusan induk secara fisik jika masih terkait.
            $table->foreignId('province_id')->constrained()->restrictOnDelete();
            $table->string('code', 10)->unique(); // Kode wilayah maksimal 10 karakter dan tidak boleh duplikat.
            $table->string('name', 100); // Nama kabupaten/kota maksimal 100 karakter.
            $table->timestamps(); // Membuat created_at dan updated_at.
            $table->softDeletes(); // Membuat deleted_at untuk mekanisme soft delete.
        });
    }

    // Dijalankan saat rollback untuk menghapus tabel cities.
    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
