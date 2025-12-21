<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['nama_kategori' => 'Elektronik', 'kode_kategori' => 'ELEK'],
            ['nama_kategori' => 'Jaringan', 'kode_kategori' => 'NET'],
            ['nama_kategori' => 'Penyimpanan', 'kode_kategori' => 'STOR'],
            ['nama_kategori' => 'Komputer & Laptop', 'kode_kategori' => 'COMP'],
            ['nama_kategori' => 'Monitor & Display', 'kode_kategori' => 'MON'],
            ['nama_kategori' => 'Printer & Scanner', 'kode_kategori' => 'PRNT'],
            ['nama_kategori' => 'Alat Tulis Kantor', 'kode_kategori' => 'ATK'],
            ['nama_kategori' => 'Meja & Kursi', 'kode_kategori' => 'FURN'],
            ['nama_kategori' => 'Pakaian & Seragam', 'kode_kategori' => 'CLOT'],
            ['nama_kategori' => 'Perlengkapan Kesehatan', 'kode_kategori' => 'HLTH'],
            ['nama_kategori' => 'Peralatan Dapur', 'kode_kategori' => 'KITCH'],
            ['nama_kategori' => 'Makanan & Minuman', 'kode_kategori' => 'FOOD'],
            ['nama_kategori' => 'Kendaraan & Aksesoris', 'kode_kategori' => 'VEH'],
            ['nama_kategori' => 'Keamanan & Alarm', 'kode_kategori' => 'SAFE'],
            ['nama_kategori' => 'Lampu & Listrik', 'kode_kategori' => 'ELEC'],
            ['nama_kategori' => 'Bahan Bangunan', 'kode_kategori' => 'BLDG'],
            ['nama_kategori' => 'Kebersihan & Sanitasi', 'kode_kategori' => 'CLN'],
            ['nama_kategori' => 'Mainan & Hiburan', 'kode_kategori' => 'TOYS'],
            ['nama_kategori' => 'Perlengkapan Olahraga', 'kode_kategori' => 'SPORT'],
            ['nama_kategori' => 'Alat Musik', 'kode_kategori' => 'MUSIC'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
