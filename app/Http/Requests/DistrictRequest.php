<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class DistrictRequest extends FormRequest {
 public function authorize():bool{return true;}
 public function rules():array{
  $required=$this->isMethod('patch')?'sometimes':'required';$district=$this->route('district');$cityId=$this->input('city_id',$district?->city_id);
  return [
   'city_id'=>[$required,'integer',Rule::exists('cities','id')->whereNull('deleted_at')],
   'code'=>[$required,'string','max:10',Rule::unique('districts','code')->ignore($district)],
   'name'=>[$required,'string','max:100',Rule::unique('districts','name')->where(fn($q)=>$q->where('city_id',$cityId))->ignore($district)],
  ];
 }
}