<?php
namespace Database\Seeders;
use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;
class CitySeeder extends Seeder {
 public function run():void{
  $province=Province::where('code','KALTIM')->firstOrFail();
  foreach([
   ['64.01','Kabupaten Paser'],['64.71','Kota Balikpapan'],['64.72','Kota Samarinda'],['64.74','Kota Bontang'],
  ] as [$code,$name]){City::updateOrCreate(['code'=>$code],['province_id'=>$province->id,'name'=>$name]);}
 }
}