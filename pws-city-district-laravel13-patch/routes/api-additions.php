<?php

// Import controller yang menangani endpoint City dan District.
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\DistrictController;

// Endpoint khusus untuk mengambil City berdasarkan Province induknya.
Route::get('provinces/{province}/cities', [CityController::class, 'byProvince']);

// Membuat route CRUD standar: index, store, show, update, dan destroy untuk City.
Route::apiResource('cities', CityController::class);

// Endpoint khusus untuk mengambil District berdasarkan City induknya.
Route::get('cities/{city}/districts', [DistrictController::class, 'byCity']);

// Membuat route CRUD standar untuk District.
Route::apiResource('districts', DistrictController::class);
