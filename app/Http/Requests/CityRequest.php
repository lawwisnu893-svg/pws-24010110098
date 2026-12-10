<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class CityRequest extends FormRequest {
 public function authorize():bool{return true;}
 public function rules():array{
  $required=$this->isMethod('patch')?'sometimes':'required';$city=$this->route('city');$provinceId=$this->input('province_id',$city?->province_id);
  return [
   'province_id'=>[$required,'integer',Rule::exists('provinces','id')->whereNull('deleted_at')],
   'code'=>[$required,'string','max:10',Rule::unique('cities','code')->ignore($city)],
   'name'=>[$required,'string','max:100',Rule::unique('cities','name')->where(fn($q)=>$q->where('province_id',$provinceId))->ignore($city)],
  ];
 }
}