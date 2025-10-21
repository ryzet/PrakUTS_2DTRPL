<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class penjualan extends Model
{
    protected $fillable = ['produk_id', 'pembeli', 'tanggal', 'jumlah'];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
