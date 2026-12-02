@extends('layouts.app')
@section('title', 'Detail Alat')

@section('content')
<h4>Detail Alat</h4>
<table class="table table-bordered bg-white">
    <tr><th width="200">Nama Alat</th><td>{{ $alat->nama_alat }}</td></tr>
    <tr><th>Kategori</th><td>{{ $alat->kategori }}</td></tr>
    <tr><th>Kondisi</th><td>{{ $alat->kondisi }}</td></tr>
    <tr><th>Stok</th><td>{{ $alat->stok }}</td></tr>
    <tr><th>Tarif Sewa</th><td>Rp {{ number_format($alat->tarif_sewa, 0, ',', '.') }}</td></tr>
    <tr><th>Keterangan</th><td>{{ $alat->keterangan ?? '-' }}</td></tr>
</table>
<a href="{{ route('admin.alat.index') }}" class="btn btn-secondary">Kembali</a>
@endsection