<?php

namespace Database\Seeders;

use App\Models\Penjualan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

public function run(): void
{
    Penjualan::create(['produk_id' => 1, 'pembeli' => 'faris', 'tanggal' => '2025-01-01', 'jumlah' => 2]);
    Penjualan::create(['produk_id' => 2, 'pembeli' => 'jepon', 'tanggal' => '2025-09-04', 'jumlah' => 1]);
    Penjualan::create(['produk_id' => 3, 'pembeli' => 'salam', 'tanggal' => '2025-11-02', 'jumlah' => 3]);
}


}
