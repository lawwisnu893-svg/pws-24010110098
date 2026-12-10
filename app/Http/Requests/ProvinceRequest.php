<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class ProvinceRequest extends FormRequest {
 public function authorize():bool{return true;}
 public function rules():array{
  $required=$this->isMethod('patch')?'sometimes':'required';$province=$this->route('province');
  return ['code'=>[$required,'string','max:10',Rule::unique('provinces','code')->ignore($province)],'name'=>[$required,'string','max:50',Rule::unique('provinces','name')->ignore($province)]];
 }
}