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

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <a href="{{ route('admin.lapangan.index') }}" class="text-decoration-none text-reset">
                    <div class="card shadow-sm border-0 text-center h-100"><div class="card-body">
                        <div class="text-muted small">Lapangan Aktif</div>
                        <div class="fs-2 fw-bold">{{ $stats['lapangan_aktif'] }}</div>
                    </div></div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('admin.booking.index', ['tanggal' => today()->toDateString()]) }}" class="text-decoration-none text-reset">
                    <div class="card shadow-sm border-0 text-center h-100"><div class="card-body">
                        <div class="text-muted small">Booking Hari Ini</div>
                        <div class="fs-2 fw-bold">{{ $stats['booking_hari_ini'] }}</div>
                    </div></div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('admin.pembayaran.index', ['status' => 'menunggu_verifikasi']) }}" class="text-decoration-none text-reset">
                    <div class="card shadow-sm border-0 text-center h-100"><div class="card-body">
                        <div class="text-muted small">Menunggu Verifikasi</div>
                        <div class="fs-2 fw-bold">{{ $stats['menunggu_verifikasi'] }}</div>
                    </div></div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('admin.pembayaran.index') }}" class="text-decoration-none text-reset">
                    <div class="card shadow-sm border-0 text-center h-100"><div class="card-body">
                        <div class="text-muted small">Pendapatan Bulan Ini</div>
                        <div class="fs-5 fw-bold">Rp {{ number_format($stats['pendapatan_bulan_ini'], 0, ',', '.') }}</div>
                    </div></div>
                </a>
            </div>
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
                            <a href="{{ route('booking.create') }}" class="btn btn-success">Booking Lapangan</a>
                            <a href="{{ route('jadwal.index') }}" class="btn btn-outline-success">Lihat Jadwal Kosong</a>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mt-3">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <strong>Booking Terakhir Saya</strong>
                        <a href="{{ route('booking.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                    <ul class="list-group list-group-flush">
                        @forelse ($bookingSaya as $b)
                            <a href="{{ route('booking.show', $b) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <span>
                                    {{ $b->court->nama ?? '-' }}<br>
                                    <small class="text-muted">{{ $b->tanggal->format('d/m/Y') }} · {{ $b->jamLabel() }}</small>
                                </span>
                                <span>
                                    <span class="badge {{ $b->statusBadge() }}">{{ ucfirst($b->status) }}</span>
                                    @if ($b->payment)
                                        <span class="badge {{ $b->payment->statusBadge() }}">{{ $b->payment->statusLabel() }}</span>
                                    @endif
                                </span>
                            </a>
                        @empty
                            <li class="list-group-item text-muted">Belum ada booking.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    @endif
@endsection