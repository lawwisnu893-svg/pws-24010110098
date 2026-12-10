<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_province_crud_and_relationship_protection(): void
    {
        $this->getJson('/api/provinces')
            ->assertOk()
            ->assertJsonPath('data.0.code', 'KALTIM');

        $province = Province::create(['code' => 'TEST', 'name' => 'Provinsi Uji']);

        $this->getJson("/api/provinces/{$province->id}")->assertOk();
        $this->putJson("/api/provinces/{$province->id}", [
            'code' => 'TEST',
            'name' => 'Provinsi Uji PUT',
        ])->assertOk()->assertJsonPath('data.name', 'Provinsi Uji PUT');

        $this->patchJson("/api/provinces/{$province->id}", [
            'name' => 'Provinsi Uji PATCH',
        ])->assertOk()->assertJsonPath('data.name', 'Provinsi Uji PATCH');

        $this->deleteJson("/api/provinces/{$province->id}")->assertNoContent();

        $existingProvince = Province::firstOrFail();
        $this->deleteJson("/api/provinces/{$existingProvince->id}")
            ->assertStatus(409)
            ->assertJsonPath('message', 'Province still has cities.');
    }

    public function test_city_crud_listing_relationship_and_delete_protection(): void
    {
        $province = Province::firstOrFail();

        $this->getJson('/api/cities')->assertOk();
        $this->getJson("/api/provinces/{$province->id}/cities")->assertOk();

        $this->postJson('/api/cities', [
            'province_id' => $province->id,
            'code' => '64.99',
            'name' => 'Kota Uji',
        ])->assertCreated();

        $city = City::where('code', '64.99')->firstOrFail();

        $this->getJson("/api/cities/{$city->id}")->assertOk();

        $this->putJson("/api/cities/{$city->id}", [
            'province_id' => $province->id,
            'code' => '64.99',
            'name' => 'Kota Uji PUT',
        ])->assertOk()->assertJsonPath('data.name', 'Kota Uji PUT');

        $this->patchJson("/api/cities/{$city->id}", [
            'name' => 'Kota Uji PATCH',
        ])->assertOk()->assertJsonPath('data.name', 'Kota Uji PATCH');

        $this->deleteJson("/api/cities/{$city->id}")->assertNoContent();
        $this->getJson("/api/cities/{$city->id}")->assertNotFound();

        $cityWithDistricts = City::where('code', '64.71')->firstOrFail();
        $this->deleteJson("/api/cities/{$cityWithDistricts->id}")
            ->assertStatus(409)
            ->assertJsonPath('message', 'City still has districts.');
    }

    public function test_district_crud_listing_and_relationship(): void
    {
        $city = City::where('code', '64.71')->firstOrFail();

        $this->getJson('/api/districts')->assertOk();
        $this->getJson("/api/cities/{$city->id}/districts")->assertOk();

        $this->postJson('/api/districts', [
            'city_id' => $city->id,
            'code' => '64.71.99',
            'name' => 'Kecamatan Uji',
        ])->assertCreated();

        $district = District::where('code', '64.71.99')->firstOrFail();
        $this->getJson("/api/districts/{$district->id}")->assertOk();

        $this->putJson("/api/districts/{$district->id}", [
            'city_id' => $city->id,
            'code' => '64.71.99',
            'name' => 'Kecamatan Uji PUT',
        ])->assertOk()->assertJsonPath('data.name', 'Kecamatan Uji PUT');

        $this->patchJson("/api/districts/{$district->id}", [
            'name' => 'Kecamatan Uji PATCH',
        ])->assertOk()->assertJsonPath('data.name', 'Kecamatan Uji PATCH');

        $this->deleteJson("/api/districts/{$district->id}")->assertNoContent();
        $this->getJson("/api/districts/{$district->id}")->assertNotFound();
    }

    public function test_validation_rejects_missing_and_invalid_parent_data(): void
    {
        $this->postJson('/api/cities', ['name' => 'Data Tidak Lengkap'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['province_id', 'code']);

        $this->postJson('/api/cities', [
            'province_id' => 999999,
            'code' => '64.98',
            'name' => 'Kota Parent Invalid',
        ])->assertUnprocessable()->assertJsonValidationErrors(['province_id']);

        $this->postJson('/api/districts', [
            'city_id' => 999999,
            'code' => '64.98.99',
            'name' => 'Kecamatan Parent Invalid',
        ])->assertUnprocessable()->assertJsonValidationErrors(['city_id']);
    }

    public function test_api_not_found_responses_are_json(): void
    {
        $this->getJson('/api/cities/999999')
            ->assertNotFound()
            ->assertJsonPath('message', 'Data not found.');

        $this->getJson('/api/not-a-route')
            ->assertNotFound()
            ->assertJsonPath('message', 'Endpoint not found.');
    }
}
