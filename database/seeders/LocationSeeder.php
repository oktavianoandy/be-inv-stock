<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            [
                'nama_lokasi' => 'Gudang Utama',
                'kode_lokasi' => 'LOC-001',
                'keterangan' => 'Gudang penyimpanan utama',
                'status' => 'active',
            ],
            [
                'nama_lokasi' => 'Gudang Cabang A',
                'kode_lokasi' => 'LOC-002',
                'keterangan' => 'Gudang cabang wilayah A',
                'status' => 'active',
            ],
            [
                'nama_lokasi' => 'Gudang Cabang B',
                'kode_lokasi' => 'LOC-003',
                'keterangan' => 'Gudang cabang wilayah B',
                'status' => 'active',
            ],
            [
                'nama_lokasi' => 'Etalase Toko',
                'kode_lokasi' => 'LOC-004',
                'keterangan' => 'Lokasi display produk di toko',
                'status' => 'inactive',
            ],
        ];

        foreach ($locations as $location) {
            Location::create($location);
        }
    }
}
