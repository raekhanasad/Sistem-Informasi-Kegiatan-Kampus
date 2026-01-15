@extends('layout.app')

@section('content')
<h2>Laporan Kegiatan</h2>

<table>
<tr>
    <th>Nama Kegiatan</th>
    <th>Total Peserta</th>
    <th>Tanggal</th>
</tr>

@foreach($laporan as $l)
<tr>
    <td>{{ $l->kegiatan->nama_kegiatan }}</td>
    <td>{{ $l->total_peserta }}</td>
    <td>{{ $l->tanggal_laporan }}</td>
</tr>
@endforeach
</table>
@endsection
