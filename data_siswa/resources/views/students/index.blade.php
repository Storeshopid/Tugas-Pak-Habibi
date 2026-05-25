<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
</head>
<body>

<h2>Data Siswa</h2>
<a href="{{ route('students.create') }}">Tambah Siswa</a>

<table border="1" cellpadding="8">
<tr>
    <th>No</th>
    <th>NIS</th>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Jurusan</th>
    <th>Status</th>
</tr>
@foreach($students as $s)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $s->nis }}</td>
    <td>{{ $s->nama }}</td>
    <td>{{ $s->classroom->nama }}</td>
    <td>{{ $s->major->nama }}</td>
    <td>{{ $s->status }}</td>
</tr>
@endforeach
</table>

</body>
</html>
