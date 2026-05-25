<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jurusan</title>
</head>
<body>

<h2>Tambah Jurusan</h2>

<form action="{{ route('majors.store') }}" method="POST">
    @csrf
    <p>
        <input type="text" name="kode" plac
