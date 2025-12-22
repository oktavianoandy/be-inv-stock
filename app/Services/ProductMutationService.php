<?php

namespace App\Services;

use App\Http\Requests\ProductMutation\ProductMutationRequest;
use App\Models\ProductLocation;
use App\Models\ProductMutation;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductMutationService
{
    public function getAllMutation(Request $request)
    {
        $search = $request->query('search');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $type = $request->query('tipe');
        $user = $request->query('user');
        $produk = $request->query('produk');
        $lokasi = $request->query('lokasi');

        $limit = $request->query('limit', 10);

        $mutations = ProductMutation::select(
            'product_mutations.id',
            'product_mutations.jenis_mutasi',
            'product_mutations.tanggal',
            'product_mutations.jumlah',
            'product_mutations.keterangan',
            'product_mutations.created_at',
            'product_mutations.product_location_id',
            'products.id as product_id',
            'products.nama_produk as product_name',
            'products.kode_produk as product_code',
            'locations.id as location_id',
            'locations.nama_lokasi as location_nama',
            'locations.kode_lokasi as location_code',
            'locations.alamat as location_address',
            'locations.keterangan as location_description',
            'product_mutations.user_id',
            'users.nama as user_nama',
            'users.email as user_email'
        )
            ->join('product_locations', 'product_locations.id', '=', 'product_mutations.product_location_id')
            ->join('products', 'products.id', '=', 'product_locations.product_id')
            ->join('locations', 'locations.id', '=', 'product_locations.location_id')
            ->join('users', 'users.id', '=', 'product_mutations.user_id')
            ->searchByKeterangan($search)
            ->filterByJenisMutasi($type)
            ->filterByUser($user)
            ->filterByProduct($produk)
            ->filterByLokasi($lokasi)
            ->filterByRangeTanggal($startDate, $endDate)
            ->orderBy('product_mutations.created_at', 'desc');

        return $mutations->paginate($limit)->through(function ($item) {
            return [
                'id' => $item->id,
                'jenis_mutasi' => $item->jenis_mutasi,
                'tanggal' => $item->tanggal,
                'jumlah' => $item->jumlah,
                'keterangan' => $item->keterangan,
                'created_at' => $item->created_at->format('Y-m-d H:i:s'),
                'user' => [
                    'id' => $item->user_id,
                    'nama' => $item->user_nama,
                    'email' => $item->user_email,
                ],
                'productLocation' => [
                    'id' => $item->product_location_id,
                    'product' => [
                        'id' => $item->product_id,
                        'nama_produk' => $item->product_name,
                        'kode_produk' => $item->product_code,
                    ],
                    'location' => [
                        'id' => $item->location_id,
                        'nama_lokasi' => $item->location_nama,
                        'kode_lokasi' => $item->location_code,
                        'alamat' => $item->location_address,
                        'keterangan' => $item->location_description,
                    ]
                ]
            ];
        });
    }

    public function doStore($request, $userId)
    {
        $jenisMutasi = $request['jenis_mutasi'];
        $jumlah = $request['jumlah'];

        $productLocationId = $request['product_location_id'];
        $productLocation = ProductLocation::select('id', 'stok')
            ->where('id', $productLocationId)
            ->first();

        if ($jenisMutasi === 'keluar' && $productLocation['stok'] < $jumlah) {
            abort(422, 'Unable to process the request due to insufficient product stock.');
        }

        ProductMutation::create([
            'tanggal' => $request['tanggal'],
            'jenis_mutasi' => $request['jenis_mutasi'],
            'jumlah' => $request['jumlah'],
            'keterangan' => $request['keterangan'],
            'user_id' => $userId,
            'product_location_id' => $request['product_location_id'],
        ]);

        if ($jenisMutasi === 'keluar') {
            $finalStok = $productLocation['stok'] - $jumlah;
            $productLocation->update(['stok' => $finalStok]);
        } else {
            $finalStok = $productLocation['stok'] + $jumlah;
            $productLocation->update(['stok' => $finalStok]);
        }
    }

    public function deleteMutation($request, $id)
    {
        try {
            $productMutation = ProductMutation::select(['id', 'user_id', 'jumlah', 'jenis_mutasi', 'product_location_id'])->findOrFail($id);
            if ($request->user()->id !== $productMutation['user_id']) {
                abort(403, 'Unable to delete other user product mutation data!');
            }

            $jenisMutasi = $productMutation['jenis_mutasi'];
            $jumlah = $productMutation['jumlah'];
            $productLocationId = $productMutation['product_location_id'];

            $productLocation = ProductLocation::select('id', 'stok')
                ->where('id', $productLocationId)
                ->first();

            if ($productLocation) {
                if ($jenisMutasi === 'keluar') {
                    $finalStok = $productLocation['stok'] - $jumlah;
                    $productLocation->update(['stok' => $finalStok]);
                } else {
                    $finalStok = $productLocation['stok'] + $jumlah;
                    $productLocation->update(['stok' => $finalStok]);
                }
            }

            $productMutation->delete();
        } catch (ModelNotFoundException $e) {
            Log::warning('Product mutation not found', ['id' => $id]);
            abort(404, 'Product mutation not found');
        }
    }
}
