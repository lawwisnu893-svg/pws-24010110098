<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

// Menangani operasi REST API untuk data District (kecamatan).
class DistrictController extends Controller
{
    // GET /api/districts: daftar District dengan urutan kode dan pagination 10 data.
    public function index(): AnonymousResourceCollection
    {
        return DistrictResource::collection(
            District::query()->orderBy('code')->paginate(10)
        );
    }

    // GET /api/cities/{city}/districts: mengambil District milik City tertentu.
    public function byCity(City $city): AnonymousResourceCollection
    {
        return DistrictResource::collection(
            $city->districts()->orderBy('code')->paginate(10)
        );
    }

    // POST /api/districts: membuat District dari data yang sudah divalidasi.
    public function store(DistrictRequest $request): DistrictResource
    {
        $district = District::create($request->validated());

        // Memuat City induk agar ikut tersedia pada respons.
        return new DistrictResource($district->load('city'));
    }

    // GET /api/districts/{district}: menampilkan detail District dan City induknya.
    public function show(District $district): DistrictResource
    {
        return new DistrictResource($district->load('city'));
    }

    // PUT/PATCH /api/districts/{district}: memperbarui field yang lolos validasi.
    public function update(DistrictRequest $request, District $district): DistrictResource
    {
        $district->update($request->validated());

        // Mengambil data terbaru setelah update dan memuat relasi City.
        return new DistrictResource($district->fresh()->load('city'));
    }

    // DELETE /api/districts/{district}: menghapus secara lunak data kecamatan.
    public function destroy(District $district)
    {
        $district->delete(); // Mengisi deleted_at karena model menggunakan SoftDeletes.

        return response()->noContent(); // HTTP 204 menandakan penghapusan berhasil.
    }
}
