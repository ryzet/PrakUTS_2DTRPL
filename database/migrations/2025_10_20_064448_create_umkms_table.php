<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('umkms', function (Blueprint $table) {
        $table->bigIncrements('id');
        $table->string('nama_umkm');
        $table->string('pemilik');
        $table->string('kategori');
        $table->string('alamat'); 
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('umkms');
    }
};
