<?php

namespace App\Services;

use App\Enum\Status;
use App\Models\Location;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LocationService
{
    public function getAllLocations(Request $request): LengthAwarePaginator
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $limit = $request->query('limit') ?? 10;
        $orderBy = $request->query('order_by');

        $query = Location::select([
            'id',
            'nama_lokasi',
            'kode_lokasi',
            'keterangan',
            'alamat',
            'status',
            'created_at'
        ])
            ->searchByNameCodeAndAlamat($search)
            ->filterByStatus($status)
            ->orderByParam($orderBy);

        return $query->paginate($limit);
    }

    public function getSelectLocation(Request $request)
    {
        $search = $request->query('search');
        $limit = $request->query('limit') ?? 10;

        $query = Location::select([
            'id',
            'nama_lokasi',
            'kode_lokasi',
        ])
            ->searchByNameAndCode($search)
            ->filterByStatus(Status::ACTIVE->value);

        return $query->simplePaginate($limit);
    }

    public function doStore($request): array
    {
        $location = Location::create($request);

        return [
            'id' => $location['id'],
            'nama_lokasi' => $location['nama_lokasi'],
            'kode_lokasi' => $location['kode_lokasi'],
            'keterangan' => $location['keterangan'],
            'alamat' => $location['alamat'],
            'status' => $location['status'],
        ];
    }

    public function doUpdate($request, string $id): array
    {
        try {
            $location = Location::select(['id', 'kode_lokasi'])->findOrFail($id);
            $location->update($request);

            return [
                'id' => $location['id'],
                'nama_lokasi' => $location['nama_lokasi'],
                'kode_lokasi' => $location['kode_lokasi'],
                'keterangan' => $location['keterangan'],
                'alamat' => $location['alamat'],
                'status' => $location['status'],
            ];
        } catch (ModelNotFoundException $e) {
            Log::warning('Location not found', ['id' => $id]);
            abort(404, 'Location not found');
        }
    }

    public function getOneById(string $id): Location
    {
        try {
            return Location::select([
                'id',
                'nama_lokasi',
                'kode_lokasi',
                'keterangan',
                'alamat',
                'status'
            ])->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            Log::warning('Location not found', ['id' => $id]);
            abort(404, 'Location not found');
        }
    }

    public function deleteProduct($id)
    {
        try {
            $location = Location::select(['id', 'kode_lokasi'])->findOrFail($id);
            $location->delete();
            return $location['kode_lokasi'];
        } catch (ModelNotFoundException $e) {
            Log::warning('Location not found', ['id' => $id]);
            abort(404, 'Location not found');
        }
    }
}
