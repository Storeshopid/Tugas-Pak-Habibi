<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tambah Data barang</title>
</head>
<body>
    <h1>Halaman Tambah Data Barang</h1>

    <form action="{{route('barang.store') }}" method="POST">
        @csrf
        <label for="nama">Nama barang</label>
        <input type="text" id="nama" name="barang">
        <label for="Alamat">varianat</label>
        <input type="text" id="Alamat" name="varian">
        <button type="sumbit">simpan</button>
    </form>
</body>
</html>