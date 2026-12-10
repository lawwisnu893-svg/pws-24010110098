<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

// Menangani seluruh operasi REST API untuk data City (kabupaten/kota).
class CityController extends Controller
{
    // GET /api/cities: daftar City, diurutkan berdasarkan code dan dipaginasi 10 data.
    public function index(): AnonymousResourceCollection
    {
        return CityResource::collection(
            City::query()->orderBy('code')->paginate(10)
        );
    }

    // GET /api/provinces/{province}/cities: daftar City yang dimiliki Province tertentu.
    public function byProvince(Province $province): AnonymousResourceCollection
    {
        return CityResource::collection(
            $province->cities()->orderBy('code')->paginate(10)
        );
    }

    // POST /api/cities: menyimpan City baru dari field yang telah lolos validasi.
    public function store(CityRequest $request): CityResource
    {
        $city = City::create($request->validated());

        // Memuat relasi Province agar informasi induk dapat dimasukkan ke JSON response.
        return new CityResource($city->load('province'));
    }

    // GET /api/cities/{city}: menampilkan satu City beserta Province induknya.
    public function show(City $city): CityResource
    {
        return new CityResource($city->load('province'));
    }

    // PUT/PATCH /api/cities/{city}: memperbarui data menggunakan input yang tervalidasi.
    public function update(CityRequest $request, City $city): CityResource
    {
        $city->update($request->validated());

        // fresh() mengambil ulang data terbaru dari database sebelum membentuk response.
        return new CityResource($city->fresh()->load('province'));
    }

    // DELETE /api/cities/{city}: City tidak boleh dihapus jika masih memiliki District.
    public function destroy(City $city)
    {
        abort_if(
            $city->districts()->exists(), // Periksa keberadaan data anak yang masih terkait.
            409, // HTTP 409 Conflict menandakan penghapusan bertentangan dengan relasi data.
            'City still has districts.'
        );

        $city->delete(); // SoftDeletes mengisi deleted_at, bukan menghapus record permanen.

        return response()->noContent(); // HTTP 204: berhasil tanpa response body.
    }
}
