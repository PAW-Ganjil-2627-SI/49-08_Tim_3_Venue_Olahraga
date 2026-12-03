@extends('layouts.app')

@section('title', 'Kelola Booking')

@section('content')
    <h3 class="mb-3">Kelola Booking</h3>

    <form method="GET" action="{{ route('admin.booking.index') }}" class="row g-2 mb-3">
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (\App\Models\Booking::STATUS as $s)
                    <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control">
        </div>
        <div class="col-md-6 d-flex gap-2">
            <button type="submit" class="btn btn-dark">Filter</button>
            <a href="{{ route('admin.booking.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>Pelanggan</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Status</th><th>Bayar</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($bookings as $b)
                    <tr>
                        <td>{{ $b->id }}</td>
                        <td>{{ $b->pelanggan->nama ?? '-' }}</td>
                        <td>{{ $b->court->nama ?? '-' }}</td>
                        <td>{{ $b->tanggal->format('d/m/Y') }}</td>
                        <td>{{ $b->jamLabel() }}</td>
                        <td>Rp {{ number_format($b->total_harga, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $b->statusBadge() }}">{{ ucfirst($b->status) }}</span></td>
                        <td>
                            @if ($b->payment)
                                <span class="badge {{ $b->payment->statusBadge() }}">{{ $b->payment->statusLabel() }}</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('booking.show', $b) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            @if ($b->status === 'pending')
                                <form method="POST" action="{{ route('admin.booking.status', $b) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="confirmed">
                                    <button class="btn btn-sm btn-success">Konfirmasi</button>
                                </form>
                            @endif
                            @if ($b->status !== 'batal')
                                <form method="POST" action="{{ route('admin.booking.status', $b) }}" class="d-inline"
                                      onsubmit="return confirm('Batalkan booking ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="batal">
                                    <button class="btn btn-sm btn-outline-danger">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted py-3">Belum ada booking.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $bookings->links() }}</div>
@endsection