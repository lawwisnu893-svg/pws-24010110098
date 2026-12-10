<?php
namespace Database\Seeders;
use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;
class DistrictSeeder extends Seeder {
 public function run():void{
  $rows=[
   '64.01'=>[['64.01.01','Tanah Grogot'],['64.01.02','Kuaro']],
   '64.71'=>[['64.71.01','Balikpapan Selatan'],['64.71.02','Balikpapan Timur']],
   '64.72'=>[['64.72.01','Samarinda Ilir'],['64.72.02','Samarinda Ulu']],
   '64.74'=>[['64.74.01','Bontang Selatan'],['64.74.02','Bontang Utara']],
  ];
  foreach($rows as $cityCode=>$districts){$city=City::where('code',$cityCode)->firstOrFail();foreach($districts as [$code,$name]){District::updateOrCreate(['code'=>$code],['city_id'=>$city->id,'name'=>$name]);}}
 }
}