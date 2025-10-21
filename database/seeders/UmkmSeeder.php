<?php

namespace Database\Seeders;

use App\Models\Umkm;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UmkmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

public function run(): void
{
    Umkm::create(['nama_umkm' => 'kopi lestari', 'pemilik' => 'dimas saputra', 'kategori' => 'kuliner', 'alamat' => 'jl. mawar No. 12']);
    Umkm::create(['nama_umkm' => 'batik banyuwangi', 'pemilik' => 'achmad alfarizy', 'kategori' => 'fashion', 'alamat' => 'jl. melati No. 8']);
    Umkm::create(['nama_umkm' => 'anyaman bambu', 'pemilik' => 'naura ulfatin', 'kategori' => 'kerajinan', 'alamat' => 'Jl. anggrek No. 15']);
}


}
