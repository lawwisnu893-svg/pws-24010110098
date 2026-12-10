<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{Schema::create('cities',function(Blueprint $table){
  $table->id();$table->foreignId('province_id')->constrained()->restrictOnDelete();
  $table->string('code',10)->unique();$table->string('name',100);$table->timestamps();$table->softDeletes();
  $table->unique(['province_id','name']);$table->index(['province_id','code']);
 });}
 public function down():void{Schema::dropIfExists('cities');}
};