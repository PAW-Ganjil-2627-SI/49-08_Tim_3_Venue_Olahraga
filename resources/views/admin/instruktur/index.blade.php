@extends('layouts.app')

@section('title', 'Kelola Instruktur')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Kelola Instruktur &amp; Coach</h3>
        <a class="btn btn-primary" href="{{ route('admin.instruktur.create') }}">+ Tambah Instruktur</a>
    </div>

    <form method="get" action="{{ route('admin.instruktur.index') }}" class="d-flex gap-2 mb-3">
        <input type="text" name="q" class="form-control" placeholder="Cari nama / lisensi / cabang..." value="{{ $cari }}">
        <button class="btn btn-dark" type="submit">Cari</button>
    </form>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th><th>Nama Instruktur</th><th>No. Lisensi</th><th>Cabang Olahraga</th>
                        <th>Mitra Venue</th><th>No. HP</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($daftar as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $row->nama_instruktur }}</td>
                        <td>{{ $row->nomor_lisensi }}</td>
                        <td>{{ $row->cabang_olahraga }}</td>
                        <td>{{ $row->mitra_venue }}</td>
                        <td>{{ $row->no_hp }}</td>
                        <td><span class="badge {{ $row->status === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">{{ $row->status }}</span></td>
                        <td class="text-nowrap">
                            <a class="btn btn-warning btn-sm" href="{{ route('admin.instruktur.edit', $row) }}">Edit</a>
                            <form action="{{ route('admin.instruktur.destroy', $row) }}" method="post" class="d-inline"
                                  onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-3">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection