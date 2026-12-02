@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2 class="mb-1">Selamat Datang, {{ $user->nama }}! 👋</h2>
    <p class="text-muted mb-4">
        Anda masuk sebagai
        <span class="badge {{ $user->isAdmin() ? 'bg-danger' : 'bg-secondary' }}">{{ ucfirst($user->role) }}</span>
    </p>

    @if($user->isAdmin())
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card shadow-sm border-0 text-center h-100"><div class="card-body">
                    <div class="text-muted small">Total Pelanggan</div>
                    <div class="fs-2 fw-bold">{{ $stats['total'] }}</div>
                </div></div>
            </div>
            @foreach(\App\Models\Pelanggan::LEVELS as $lv)
                <div class="col-6 col-md-3">
                    <div class="card shadow-sm border-0 text-center h-100"><div class="card-body">
                        <div class="text-muted small">Member {{ $lv }}</div>
                        <div class="fs-2 fw-bold">{{ $stats['level'][$lv] ?? 0 }}</div>
                    </div></div>
                </div>
            @endforeach
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Pelanggan Terbaru</strong>
                <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-sm btn-primary">Kelola Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Nama</th><th>Email</th><th>Level</th><th>Role</th></tr>
                    </thead>
                    <tbody>
                        @forelse($terbaru as $p)
                            <tr>
                                <td>{{ $p->nama }}</td>
                                <td>{{ $p->email }}</td>
                                <td><span class="badge {{ $p->levelBadgeClass() }}">{{ $p->level_member ?? '-' }}</span></td>
                                <td>{{ ucfirst($p->role) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h5 class="mb-3">Profil Anda</h5>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item d-flex justify-content-between">
                                <strong>Email</strong><span>{{ $user->email }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <strong>No. Telepon</strong><span>{{ $user->no_telepon ?: '-' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <strong>Level Member</strong>
                                <span class="badge {{ $user->levelBadgeClass() }}">{{ $user->level_member ?? 'Basic' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <strong>Alamat</strong><span>{{ $user->alamat ?: '-' }}</span>
                            </li>
                        </ul>

                        <div class="d-grid gap-2">
                            <a href="{{ route('profil.edit') }}" class="btn btn-primary">Edit Profil</a>
                            <button class="btn btn-success" type="button" disabled>Booking Lapangan (Segera Hadir)</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection