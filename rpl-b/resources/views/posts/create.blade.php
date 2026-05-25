<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tambah Data Post</title>
</head>
<body>
    <h1>Halaman Tambah Data Post</h1>

    <form action="{{route('posts.store') }}" method="POST">
        @csrf
        <label for="judul"></label>
        <input type="text" id="judul" name="title">
        <label for="konten"></label>
        <input type="text" id="konten" name="content">
        <button type="sumbit">simpan</button>
    </form>
</body>
</html>