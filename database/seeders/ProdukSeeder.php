<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

public function run(): void
{
    Produk::create(['nama_produk' => 'lemper banyuwangi', 'harga' => 5000, 'stok' => 25, 'deskripsi' => 'lemper asli banyuwangi', 'umkm_id' => 1]);
    Produk::create(['nama_produk' => 'udeng modern', 'harga' => 120000, 'stok' => 18, 'deskripsi' => 'udeng dengan motif modern', 'umkm_id' => 2]);
    Produk::create(['nama_produk' => 'gelas bambu', 'harga' => 60000, 'stok' => 15, 'deskripsi' => 'gelas dari bahan bambu alami', 'umkm_id' => 3]);
}


}
