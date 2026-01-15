@extends('layout.app')

@section('content')
<h2>Kelola Kegiatan</h2>

<form method="POST" action="/admin/kegiatan">
    @csrf
    <input type="text" name="nama_kegiatan" placeholder="Nama Kegiatan"><br><br>
    <input type="text" name="jenis" placeholder="Jenis"><br><br>
    <input type="text" name="lokasi" placeholder="Lokasi"><br><br>
    <input type="date" name="tanggal"><br><br>
    <input type="number" name="kuota" placeholder="Kuota"><br><br>
    <button type="submit">Simpan</button>
</form>

<h3>Daftar Kegiatan</h3>
<table>
<tr>
    <th>Nama</th>
    <th>Tanggal</th>
    <th>Kuota</th>
    <th>Aksi</th>
</tr>

@foreach($kegiatan as $k)
<tr>
    <td>{{ $k->nama_kegiatan }}</td>
    <td>{{ $k->tanggal }}</td>
    <td>{{ $k->kuota }}</td>
    <td>
        <form method="POST" action="/admin/kegiatan/{{ $k->id_kegiatan }}">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
</table>
@endsection
