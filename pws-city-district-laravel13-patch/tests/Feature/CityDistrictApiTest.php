<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Feature test untuk memeriksa endpoint City dan District melalui request HTTP JSON.
class CityDistrictApiTest extends TestCase
{
    // Database tes di-refresh agar tiap test berjalan pada kondisi terisolasi.
    use RefreshDatabase;

    // Model induk yang digunakan berulang kali pada beberapa skenario test.
    private Province $province;
    private City $city;

    // Membuat data dasar sebelum setiap test dijalankan.
    protected function setUp(): void
    {
        parent::setUp();

        // Buat Province contoh sebagai induk.
        $this->province = Province::create([
            'code' => 'KALTIM',
            'name' => 'Kalimantan Timur',
        ]);

        // Buat City contoh yang terhubung dengan Province di atas.
        $this->city = City::create([
            'province_id' => $this->province->id,
            'code' => '64.71',
            'name' => 'Kota Balikpapan',
        ]);
    }

    // Memastikan daftar City memiliki pagination dan urutan kode yang benar.
    public function test_city_list_is_paginated_and_sorted_by_code(): void
    {
        City::create([
            'province_id' => $this->province->id,
            'code' => '64.72',
            'name' => 'Kota Samarinda',
        ]);

        // Periksa struktur pagination dan urutan record yang dikembalikan endpoint.
        $this->getJson('/api/cities')
            ->assertOk()
            ->assertJsonStructure(['data', 'links', 'meta'])
            ->assertJsonPath('data.0.code', '64.71')
            ->assertJsonPath('data.1.code', '64.72');
    }

    // Memastikan detail City menyertakan relasi Province.
    public function test_city_detail_contains_its_province(): void
    {
        $this->getJson("/api/cities/{$this->city->id}")
            ->assertOk()
            ->assertJsonPath('data.province.code', 'KALTIM')
            ->assertJsonPath('data.id', $this->city->id);
    }

    // Memastikan POST membuat City dan kode duplikat ditolak oleh validasi.
    public function test_city_create_validates_and_returns_201(): void
    {
        $this->postJson('/api/cities', [
            'province_id' => $this->province->id,
            'code' => '64.72',
            'name' => 'Kota Samarinda',
        ])->assertCreated()
          ->assertJsonPath('data.code', '64.72');

        // Kode yang sama dikirim kembali; API diharapkan menjawab 422.
        $this->postJson('/api/cities', [
            'province_id' => $this->province->id,
            'code' => '64.72',
            'name' => 'Duplikat',
        ])->assertUnprocessable()
          ->assertJsonValidationErrors(['code']);
    }

    // Membandingkan PUT yang wajib lengkap dengan PATCH yang boleh parsial.
    public function test_patch_can_update_only_one_field_but_put_requires_all_fields(): void
    {
        $this->putJson("/api/cities/{$this->city->id}", [
            'name' => 'Nama tidak lengkap',
        ])->assertUnprocessable()
          ->assertJsonValidationErrors(['province_id', 'code']);

        $this->patchJson("/api/cities/{$this->city->id}", [
            'name' => 'Balikpapan Baru',
        ])->assertOk()
          ->assertJsonPath('data.name', 'Balikpapan Baru')
          ->assertJsonPath('data.code', '64.71');
    }

    // Memastikan City tidak dapat dihapus selama masih memiliki District.
    public function test_city_cannot_be_deleted_while_it_has_districts(): void
    {
        District::create([
            'city_id' => $this->city->id,
            'code' => '64.71.01',
            'name' => 'Balikpapan Timur',
        ]);

        $this->deleteJson("/api/cities/{$this->city->id}")
            ->assertStatus(409);

        $this->assertNull($this->city->fresh()->deleted_at);
    }

    // Memastikan City tanpa District dapat di-soft-delete dan tidak ditemukan melalui API.
    public function test_city_can_be_soft_deleted_without_districts(): void
    {
        $this->deleteJson("/api/cities/{$this->city->id}")
            ->assertNoContent();

        $this->assertNotNull($this->city->fresh()->deleted_at);
        $this->getJson("/api/cities/{$this->city->id}")
            ->assertNotFound()
            ->assertJsonPath('message', 'Data not found.');
    }

    // Memastikan route bertingkat memfilter data berdasarkan induknya.
    public function test_nested_routes_filter_by_parent(): void
    {
        $this->getJson("/api/provinces/{$this->province->id}/cities")
            ->assertOk()
            ->assertJsonPath('data.0.id', $this->city->id);

        District::create([
            'city_id' => $this->city->id,
            'code' => '64.71.01',
            'name' => 'Balikpapan Timur',
        ]);

        $this->getJson("/api/cities/{$this->city->id}/districts")
            ->assertOk()
            ->assertJsonPath('data.0.code', '64.71.01');
    }

    // Memastikan detail District menyertakan City induknya.
    public function test_district_detail_contains_its_city(): void
    {
        $district = District::create([
            'city_id' => $this->city->id,
            'code' => '64.71.01',
            'name' => 'Balikpapan Timur',
        ]);

        $this->getJson("/api/districts/{$district->id}")
            ->assertOk()
            ->assertJsonPath('data.city.code', '64.71')
            ->assertJsonPath('data.id', $district->id);
    }

    // Menguji pembuatan, penggantian penuh, perubahan parsial, dan soft delete District.
    public function test_district_crud_and_soft_delete(): void
    {
        $response = $this->postJson('/api/districts', [
            'city_id' => $this->city->id,
            'code' => '64.71.01',
            'name' => 'Balikpapan Timur',
        ])->assertCreated();

        // Simpan ID dari response agar record yang sama dipakai untuk update dan delete.
        $id = $response->json('data.id');

        $this->putJson("/api/districts/{$id}", [
            'city_id' => $this->city->id,
            'code' => '64.71.01',
            'name' => 'Balikpapan Timur Baru',
        ])->assertOk()
          ->assertJsonPath('data.name', 'Balikpapan Timur Baru');

        $this->patchJson("/api/districts/{$id}", [
            'name' => 'Balikpapan Timur',
        ])->assertOk();

        $this->deleteJson("/api/districts/{$id}")
            ->assertNoContent();

        // Memastikan record tetap ada di database namun memiliki deleted_at.
        $this->assertSoftDeleted('districts', ['id' => $id]);
    }
}
