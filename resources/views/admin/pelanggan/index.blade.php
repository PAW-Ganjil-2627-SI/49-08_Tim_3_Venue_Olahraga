
@extends('layouts.app')

@section('title', 'Kelola Lapangan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Kelola Lapangan</h3>
        <p class="text-muted mb-0">Kelola data venue olahraga.</p>
    </div>

    <a href="{{ route('admin.lapangan.create') }}"
       class="btn btn-primary">
        + Tambah Lapangan
    </a>
</div>

<form action="{{ route('admin.lapangan.index') }}"
      method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="q" class="form-control"
               value="{{ $q }}"
               placeholder="Cari nama atau jenis olahraga...">
        <button class="btn btn-dark">Cari</button>
        <a href="{{ route('admin.lapangan.index') }}"
           class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Lapangan</th>
                    <th>Olahraga</th>
                    <th>Harga/Jam</th>
                    <th>Jam Operasional</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($courts as $court)
                    <tr>
                        <td>{{ $courts->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $court->nama }}</td>
                        <td>{{ $court->jenis_olahraga }}</td>
                        <td>Rp {{ number_format($court->harga_per_jam, 0, ',', '.') }}</td>
                        <td>
                            {{ substr($court->jam_buka, 0, 5) }}
                            -
                            {{ substr($court->jam_tutup, 0, 5) }}
                        </td>
                        <td>
                            <span class="badge {{ $court->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($court->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.lapangan.edit', $court) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('admin.lapangan.destroy', $court) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus lapangan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            Belum ada data lapangan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $courts->links() }}
</div>

@endsection
