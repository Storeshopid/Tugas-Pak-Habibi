<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Post</title>
</head>
<body>
    <h1>Ini adalahh Halaman Post</h1>
    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Barang</th>
                <th>Varian</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($barang as $Barang)
            <tr>
                <th>{{$loop->iteration}}</th>
                <th>{{$Barang->barang}}</th>
                <th>{{$Barang->varian}}</th>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>