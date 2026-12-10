<?php
namespace Tests\Feature;
use App\Models\City;
use App\Models\District;
use App\Models\Province;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class ApiCrudTest extends TestCase {
 use RefreshDatabase;
 protected function setUp():void{parent::setUp();$this->seed();}
 public function test_province_index_and_show():void{
  $this->getJson('/api/provinces')->assertOk()->assertJsonPath('data.0.code','KALTIM');
  $this->getJson('/api/provinces/1')->assertOk();
 }
 public function test_city_create_put_patch_delete_and_validation():void{
  $province=Province::firstOrFail();
  $this->postJson('/api/cities',['province_id'=>$province->id,'code'=>'64.99','name'=>'Kota Uji'])->assertCreated();
  $city=City::where('code','64.99')->firstOrFail();
  $this->putJson("/api/cities/{$city->id}",['province_id'=>$province->id,'code'=>'64.99','name'=>'Kota Uji PUT'])->assertOk();
  $this->patchJson("/api/cities/{$city->id}",['name'=>'Kota Uji PATCH'])->assertOk();
  $this->deleteJson("/api/cities/{$city->id}")->assertNoContent();
  $this->getJson("/api/cities/{$city->id}")->assertNotFound();
 }
 public function test_city_with_district_is_protected():void{
  $city=City::where('code','64.71')->firstOrFail();
  $this->deleteJson("/api/cities/{$city->id}")->assertStatus(409)->assertJsonPath('message','City still has districts.');
 }
 public function test_district_create_patch_delete():void{
  $city=City::where('code','64.71')->firstOrFail();
  $this->postJson('/api/districts',['city_id'=>$city->id,'code'=>'64.71.99','name'=>'Kecamatan Uji'])->assertCreated();
  $district=District::where('code','64.71.99')->firstOrFail();
  $this->patchJson("/api/districts/{$district->id}",['name'=>'Kecamatan Uji Baru'])->assertOk();
  $this->deleteJson("/api/districts/{$district->id}")->assertNoContent();
 }
 public function test_validation_and_api_404_messages():void{
  $this->postJson('/api/cities',['name'=>'Invalid'])->assertUnprocessable();
  $this->getJson('/api/cities/999999')->assertNotFound()->assertJsonPath('message','Data not found.');
  $this->getJson('/api/not-a-route')->assertNotFound()->assertJsonPath('message','Endpoint not found.');
 }
}