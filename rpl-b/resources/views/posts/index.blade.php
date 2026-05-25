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
                <th>Judul</th>
                <th>Konten</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
            <tr>
                <th>{{$loop->iteration}}</th>
                <th>{{$post->title}}</th>
                <th>{{$post->content}}</th>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>