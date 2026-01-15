@extends('layout.app')

@section('content')
<h2>Dashboard Mahasiswa</h2>

<table>
<tr>
    <th>Nama Kegiatan</th>
    <th>Tanggal</th>
    <th>Lokasi</th>
    <th>Aksi</th>
</tr>

@foreach($kegiatan as $k)
<tr>
    <td>{{ $k->nama_kegiatan }}</td>
    <td>{{ $k->tanggal }}</td>
    <td>{{ $k->lokasi }}</td>
    <td>
        <form method="POST" action="/daftar/{{ $k->id_kegiatan }}">
            @csrf
            <button type="submit">Daftar</button>
        </form>
    </td>
</tr>
@endforeach
</table>
@endsection
