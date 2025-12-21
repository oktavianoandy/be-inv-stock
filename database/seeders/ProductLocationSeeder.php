<?php

namespace Database\Seeders;

use App\Models\ProductLocation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productLocations = [
            [
                'product_id' => 1,
                'location_id' => 1,
                'stok' => 100,
            ],
            [
                'product_id' => 1,
                'location_id' => 2,
                'stok' => 50,
            ],
            [
                'product_id' => 2,
                'location_id' => 1,
                'stok' => 75,
            ],
            [
                'product_id' => 3,
                'location_id' => 3,
                'stok' => 200,
            ],
            [
                'product_id' => 4,
                'location_id' => 1,
                'stok' => 0,
            ],
        ];

        foreach ($productLocations as $productLocation) {
            ProductLocation::create($productLocation);
        }
    }
}
