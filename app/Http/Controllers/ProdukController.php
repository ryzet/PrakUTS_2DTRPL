<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Umkm;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::with('umkm')->get();
        return view('produk.index', compact('produks'));
    }

    public function create()
    {
        $umkms = Umkm::all();
        return view('produk.form', compact('umkms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
        ]);

        Produk::create($request->all());
        return redirect('/form-produk')->with('success', 'Data produk berhasil disimpan!');
    }
}
