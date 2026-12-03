@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <h3 class="mb-3">Pembayaran &amp; Pendapatan</h3>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center"><div class="card-body">
                <div class="text-muted small">Pendapatan Bulan Ini</div>
                <div class="fs-4 fw-bold">Rp {{ number_format($ringkasan['bulan_ini'], 0, ',', '.') }}</div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center"><div class="card-body">
                <div class="text-muted small">Total Pendapatan</div>
                <div class="fs-4 fw-bold">Rp {{ number_format($ringkasan['total'], 0, ',', '.') }}</div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center"><div class="card-body">
                <div class="text-muted small">Menunggu Verifikasi</div>
                <div class="fs-4 fw-bold">{{ $ringkasan['menunggu'] }}</div>
            </div></div>
        </div>
    </div>

    @if ($perBulan->isNotEmpty())
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white"><strong>Pendapatan per Bulan</strong></div>
            <table class="table mb-0">
                @foreach ($perBulan as $bulan => $jumlah)
                    <tr>
                        <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->format('m/Y') }}</td>
                        <td class="text-end">Rp {{ number_format($jumlah, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    @endif

    <form method="GET" action="{{ route('admin.pembayaran.index') }}" class="d-flex gap-2 mb-3">
        <select name="status" class="form-select" style="max-width: 260px">
            <option value="">Semua status</option>
            <option value="menunggu_verifikasi" @selected($status === 'menunggu_verifikasi')>Menunggu Verifikasi</option>
            <option value="belum_bayar" @selected($status === 'belum_bayar')>Belum Bayar</option>
            <option value="lunas" @selected($status === 'lunas')>Lunas</option>
        </select>
        <button type="submit" class="btn btn-dark">Filter</button>
    </form>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Booking</th><th>Pelanggan</th><th>Lapangan</th><th>Jumlah</th><th>Status</th><th>Bukti</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($payments as $p)
                    <tr>
                        <td>
                            #{{ $p->booking_id }}<br>
                            <small class="text-muted">{{ $p->booking?->tanggal?->format('d/m/Y') }} {{ $p->booking?->jamLabel() }}</small>
                        </td>
                        <td>{{ $p->booking->pelanggan->nama ?? '-' }}</td>
                        <td>{{ $p->booking->court->nama ?? '-' }}</td>
                        <td>Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $p->statusBadge() }}">{{ $p->statusLabel() }}</span></td>
                        <td>
                            @if ($p->bukti)
                                <a href="{{ asset('storage/' . $p->bukti) }}" target="_blank">Lihat</a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-nowrap">
                            @if ($p->status === 'menunggu_verifikasi')
                                <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $p) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-success">Verifikasi</button>
                                </form>
                                <form method="POST" action="{{ route('admin.pembayaran.tolak', $p) }}" class="d-inline"
                                      onsubmit="return confirm('Tolak bukti ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-danger">Tolak</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-3">Belum ada data pembayaran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $payments->links() }}</div>
@endsection