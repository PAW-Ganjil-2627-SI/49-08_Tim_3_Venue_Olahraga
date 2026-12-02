@extends('layouts.app')

@section('title', 'Kelola Pelanggan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Kelola Pelanggan &amp; Member</h3>
        <a href="{{ route('admin.pelanggan.create') }}" class="btn btn-primary">+ Tambah Pelanggan</a>
    </div>

    <form method="GET" action="{{ route('admin.pelanggan.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama, email, atau no. telepon">
        </div>
        <div class="col-md-3">
            <select name="level" class="form-select">
                <option value="">Semua level</option>
                @foreach(\App\Models\Pelanggan::LEVELS as $lv)
                    <option value="{{ $lv }}" @selected($level === $lv)>{{ $lv }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-dark">Cari</button>
            <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Level</th>
                        <th>Role</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelangganList as $p)
                        <tr>
                            <td>{{ $pelangganList->firstItem() + $loop->index }}</td>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->email }}</td>
                            <td>{{ $p->no_telepon ?: '-' }}</td>
                            <td><span class="badge {{ $p->levelBadgeClass() }}">{{ $p->level_member ?? '-' }}</span></td>
                            <td><span class="badge {{ $p->isAdmin() ? 'bg-danger' : 'bg-secondary' }}">{{ ucfirst($p->role) }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.pelanggan.show', $p) }}" class="btn btn-sm btn-outline-info">Detail</a>
                                <a href="{{ route('admin.pelanggan.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                @if($p->id !== auth()->id())
                                    <form action="{{ route('admin.pelanggan.destroy', $p) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus pelanggan {{ e($p->nama) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Data pelanggan tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $pelangganList->links() }}
    </div>
@endsection
