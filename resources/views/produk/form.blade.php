<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <h1 class="text-2xl font-bold mb-4">Form Tambah Produk</h1>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form action="/form-produk" method="POST" class="bg-white p-6 rounded shadow-md">
        @csrf
        <label class="block mb-2">Nama Produk</label>
        <input type="text" name="nama_produk" class="border rounded w-full mb-4 p-2">

        <label class="block mb-2">Harga</label>
        <input type="number" name="harga" class="border rounded w-full mb-4 p-2">

        <label class="block mb-2">Stok</label>
        <input type="number" name="stok" class="border rounded w-full mb-4 p-2">

        <label class="block mb-2">Deskripsi</label>
        <textarea name="deskripsi" class="border rounded w-full mb-4 p-2"></textarea>

        <label class="block mb-2">Pilih UMKM</label>
        <select name="umkm_id" class="border rounded w-full mb-4 p-2">
            @foreach($umkms as $u)
                <option value="{{ $u->id }}">{{ $u->nama_umkm }}</option>
            @endforeach
        </select>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</body>
</html>
