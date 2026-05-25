<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tambah Data Post</title>
</head>
<body>
    <h1>Halaman Tambah Data Post</h1>

    <form action="{{route('pelanggan.store') }}" method="POST">
        @csrf
        <label for="nama">Nama Pelanggan</label>
        <input type="text" id="nama" name="nama_pelanggan">
        <label for="Alamat">Alamat</label>
        <input type="text" id="Alamat" name="alamat">
        <button type="sumbit">simpan</button>
    </form>
</body>
</html>