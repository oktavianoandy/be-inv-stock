<?php

namespace Database\Seeders;

use App\Models\ProductLocation;
use App\Models\ProductMutation;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class ProductMutationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productLocations = ProductLocation::query()
            ->select(['id', 'stok'])
            ->where('stok', '>', 0)
            ->get();


        $productMutations = [];
        foreach ($productLocations as $productLocation) {
            $productMutations[] = [
                'tanggal' => Carbon::now(),
                'jenis_mutasi' => 'masuk',
                'jumlah' => $productLocation['stok'],
                'keterangan' => 'Stok awal',
                'user_id' => 1,
                'product_location_id' => $productLocation['id'],
            ];
        }

        foreach ($productMutations as $productMutation) {
            ProductMutation::create($productMutation);
        }
    }
}
