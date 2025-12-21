<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'nama_produk' => 'Laptop Lenovo ThinkPad',
                'kode_produk' => 'PRD-001',
                'kategori' => 'ELEC',
                'deskripsi' => 'Laptop bisnis Lenovo ThinkPad series',
                'satuan' => 'unit',
                'status' => 'active',
            ],
            [
                'nama_produk' => 'Mouse Logitech Wireless',
                'kode_produk' => 'PRD-002',
                'kategori' => 'ELEC',
                'deskripsi' => 'Mouse wireless Logitech',
                'satuan' => 'unit',
                'status' => 'active',
            ],
            [
                'nama_produk' => 'Kabel LAN Cat6',
                'kode_produk' => 'PRD-003',
                'kategori' => 'NET',
                'deskripsi' => 'Kabel LAN Cat6 10 meter',
                'satuan' => 'pcs',
                'status' => 'active',
            ],
            [
                'nama_produk' => 'Flashdisk Sandisk 32GB',
                'kode_produk' => 'PRD-004',
                'kategori' => 'STOR',
                'deskripsi' => 'Flashdisk USB 3.0 32GB',
                'satuan' => 'pcs',
                'status' => 'inactive',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
