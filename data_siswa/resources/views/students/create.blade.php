<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
</head>
<body>

<h2>Tambah Siswa</h2>

<form action="{{ route('students.store') }}" method="POST">
@csrf

<input name="nis" placeholder="NIS"><br><br>
<input name="nama" placeholder="Nama"><br><br>

<select name="jenis_kelamin">
    <option value="L">L</option>
    <option value="P">P</option>
</select><br><br>

<input type="date" name="tanggal_lahir"><br><br>

<select name="major_id">
@foreach($majors as $m)
<option value="{{ $m->id }}">{{ $m->nama }}</option>
@endforeach
</select><br><br>

<select name="classroom_id">
@foreach($classrooms as $c)
<option value="{{ $c->id }}">{{ $c->nama }}</option>
@endforeach
</select><br><br>

<textarea name="alamat"></textarea><br><br>
<input name="no_hp" placeholder="No HP"><br><br>

<select name="status">
<option value="aktif">Aktif</option>
<option value="lulus">Lulus</option>
<option value="pindah">Pindah</option>
<option value="keluar">Keluar</option>
</select><br><br>

<button>Simpan</button>
</form>

</body>
</html>
