<?php

namespace App\Services;

use App\Enum\Status;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductService
{

    public function getAllProducts(Request $request): LengthAwarePaginator
    {
        $search = $request->query('search');
        $kategori = $request->query('kategori');
        $status = $request->query('status');
        $limit = $request->query('limit') ?? 10;
        $orderBy = $request->query('order_by');

        $query = Product::select([
            'id',
            'nama_produk',
            'kode_produk',
            'kategori',
            'deskripsi',
            'satuan',
            'status',
            'created_at'
        ])
            ->searchByNameAndCode($search)
            ->filterByKategori($kategori)
            ->filterByStatus($status)
            ->orderByParam($orderBy);

        return $query->paginate($limit);
    }

    public function getSelectProducts(Request $request)
    {
        $search = $request->query('search');
        $limit = $request->query('limit') ?? 10;

        $query = Product::select([
            'id',
            'nama_produk',
            'kode_produk',
        ])
            ->searchByNameAndCode($search)
            ->filterByStatus(Status::ACTIVE->value);

        return $query->simplePaginate($limit);
    }

    public function doStore($request): array
    {
        $product = Product::create($request);

        return [
            'id' => $product['id'],
            'nama_produk' => $product['nama_produk'],
            'kode_produk' => $product['kode_produk'],
            'kategori' => $product['kategori'],
            'deskripsi' => $product['deskripsi'],
            'satuan' => $product['satuan'],
            'status' => $product['status'],
        ];
    }

    public function doUpdate($request, string $id): array
    {
        try {
            $product = Product::select(['id', 'kode_produk'])->findOrFail($id);
            $product->update($request);

            return [
                'id' => $product['id'],
                'nama_produk' => $product['nama_produk'],
                'kode_produk' => $product['kode_produk'],
                'kategori' => $product['kategori'],
                'deskripsi' => $product['deskripsi'],
                'satuan' => $product['satuan'],
                'status' => $product['status'],
            ];
        } catch (ModelNotFoundException $e) {
            Log::warning('Product not found', ['id' => $id]);
            abort(404, 'Product not found');
        }
    }

    public function getOneById(string $id): Product
    {
        try {
            return Product::select([
                'id',
                'nama_produk',
                'kode_produk',
                'kategori',
                'deskripsi',
                'satuan',
                'status'
            ])->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            Log::warning('Product not found', ['id' => $id]);
            abort(404, 'Product not found');
        }
    }

    public function deleteProduct($id)
    {
        try {
            $product = Product::select(['id', 'kode_produk'])->findOrFail($id);
            $product->delete();
            return $product['kode_produk'];
        } catch (ModelNotFoundException $e) {
            Log::warning('Product not found', ['id' => $id]);
            abort(404, 'Product not found');
        }
    }
}
