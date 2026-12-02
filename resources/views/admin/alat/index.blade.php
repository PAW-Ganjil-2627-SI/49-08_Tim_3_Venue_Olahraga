@extends('layouts.app')
@section('title', 'Daftar Alat')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Daftar Perlengkapan Sewa</h4>
    <a href="{{ route('admin.alat.create') }}" class="btn btn-primary">+ Tambah Alat</a>
</div>

<table class="table table-bordered table-striped bg-white">
    <thead class="table-dark">
        <tr>
            <th>No</th><th>Nama Alat</th><th>Kategori</th><th>Kondisi</th>
            <th>Stok</th><th>Tarif Sewa</th><th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($alats as $alat)
        <tr>
            <td>{{ $alats->firstItem() + $loop->index }}</td>
            <td>{{ $alat->nama_alat }}</td>
            <td>{{ $alat->kategori }}</td>
            <td>{{ $alat->kondisi }}</td>
            <td>{{ $alat->stok }}</td>
            <td>Rp {{ number_format($alat->tarif_sewa, 0, ',', '.') }}</td>
            <td>
                <a href="{{ route('admin.alat.show', $alat) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('admin.alat.edit', $alat) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('admin.alat.destroy', $alat) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $alats->links() }}
@endsection