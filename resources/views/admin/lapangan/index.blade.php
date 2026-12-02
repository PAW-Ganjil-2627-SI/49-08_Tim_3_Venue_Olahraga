@extends('layouts.app')

@section('title', 'Kelola Lapangan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Kelola Lapangan &amp; Area</h3>
        <a href="{{ route('admin.lapangan.create') }}" class="btn btn-primary">+ Tambah Lapangan</a>
    </div>

    <form method="GET" action="{{ route('admin.lapangan.index') }}" class="d-flex gap-2 mb-3">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama / jenis olahraga">
        <button type="submit" class="btn btn-dark">Cari</button>
    </form>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th><th>Olahraga</th><th>Permukaan</th><th>Ukuran</th>
                        <th>Harga/Jam</th><th>Jam Operasional</th><th>Status</th><th>Fisik</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($courts as $c)
                    <tr>
                        <td>{{ $c->nama }}</td>
                        <td>{{ $c->jenis_olahraga }}</td>
                        <td>{{ $c->jenis_permukaan ?? '-' }}</td>
                        <td>{{ $c->panjang && $c->lebar ? "{$c->panjang} x {$c->lebar} m" : '-' }}</td>
                        <td>Rp {{ number_format($c->harga_per_jam, 0, ',', '.') }}</td>
                        <td>{{ substr($c->jam_buka, 0, 5) }} - {{ substr($c->jam_tutup, 0, 5) }}</td>
                        <td><span class="badge {{ $c->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($c->status) }}</span></td>
                        <td>{{ $c->status_fisik }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.lapangan.edit', $c) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.lapangan.destroy', $c) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus lapangan ini? Booking terkait juga ikut terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted py-3">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $courts->links() }}</div>
@endsection