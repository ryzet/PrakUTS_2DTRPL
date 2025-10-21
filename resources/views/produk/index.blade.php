<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <h1 class="text-3xl font-bold mb-6">Daftar Produk</h1>
    <table class="table-auto w-full bg-white shadow-lg rounded-lg">
        <thead>
            <tr class="bg-gray-200">
                <th class="px-4 py-2">Nama Produk</th>
                <th class="px-4 py-2">Harga</th>
                <th class="px-4 py-2">Stok</th>
                <th class="px-4 py-2">UMKM</th>
                <th class="px-4 py-2">Pemilik</th>
                <th class="px-4 py-2">Alamat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produks as $p)
            <tr class="border-b">
                <td class="px-4 py-2">{{ $p->nama_produk }}</td>
                <td class="px-4 py-2">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                <td class="px-4 py-2">{{ $p->stok }}</td>
                <td class="px-4 py-2">{{ $p->umkm->nama_umkm }} ({{ $p->umkm->kategori }})</td>
                <td class="px-4 py-2">{{ $p->umkm->pemilik }}</td>
                <td class="px-4 py-2">{{ $p->umkm->alamat }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
