<?php

namespace App\Services;

use App\Models\ProductMutation;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use App\Models\ProductLocation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class ProductLocationService
{
    public function getAll(Request $request): LengthAwarePaginator
    {
        $lokasi = $request->query('lokasi');
        $produk = $request->query('produk');
        $limit = $request->query('limit');

        return ProductLocation::select(['id', 'product_id', 'location_id', 'stok'])
            ->with([
                'product' => function ($q) {
                    $q->select('products.id', 'nama_produk', 'kode_produk');
                },
                'location' => function ($q) {
                    $q->select('locations.id', 'nama_lokasi', 'kode_lokasi', 'keterangan', 'alamat');
                }
            ])
            ->filterByProduk($produk)
            ->filterByLokasi($lokasi)
            ->paginate($limit);
    }

    public function getAllByProductId(Request $request, string $productId): LengthAwarePaginator
    {
        $lokasi = $request->query('lokasi');
        $limit = $request->query('limit');

        return ProductLocation::select(['id', 'product_id', 'location_id', 'stok'])
            ->with([
                'location' => function ($q) {
                    $q->select('locations.id', 'nama_lokasi', 'kode_lokasi', 'keterangan', 'alamat');
                }
            ])
            ->where('product_id', $productId)
            ->filterByLokasi($lokasi)
            ->paginate($limit);
    }

    public function getAllByLocationId(Request $request, string $locationId): LengthAwarePaginator
    {
        $produk = $request->query('produk');
        $limit = $request->query('limit');

        return ProductLocation::select(['id', 'product_id', 'location_id', 'stok'])
            ->with([
                'product' => function ($q) {
                    $q->select('products.id', 'nama_produk', 'kode_produk');
                }
            ])
            ->where('location_id', $locationId)
            ->filterByProduk($produk)
            ->paginate($limit);
    }

    public function getAllSelect(Request $request)
    {
        $lokasi = $request->query('lokasi');
        $produk = $request->query('produk');
        $limit = $request->query('limit');

        return ProductLocation::select(['id', 'product_id', 'location_id'])
            ->with([
                'product' => function ($q) {
                    $q->select('products.id', 'nama_produk', 'kode_produk');
                },
                'location' => function ($q) {
                    $q->select('locations.id', 'nama_lokasi', 'kode_lokasi', 'keterangan', 'alamat');
                }
            ])
            ->filterByProduk($produk)
            ->filterByLokasi($lokasi)
            ->simplePaginate($limit);
    }

    public function doStore($request, $userId): void
    {
        $productLocation = ProductLocation::create($request);
        ProductMutation::create([
            'tanggal' => now(),
            'jenis_mutasi' => 'masuk',
            'jumlah' => $request['stok'],
            'keterangan' => 'stok awal',
            'user_id' => $userId,
            'product_location_id' => $productLocation['id'],
        ]);
    }

    public function deleteProductLocation($id)
    {
        try {
            $productLocation = ProductLocation::select(['id'])->findOrFail($id);
            $productLocation->delete();
        } catch (ModelNotFoundException $e) {
            Log::warning('Product location not found', ['id' => $id]);
            abort(404, 'Product location not found');
        }
    }
}
