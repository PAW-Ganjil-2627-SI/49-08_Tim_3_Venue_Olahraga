@extends('layouts.app')

@section('title', 'Booking Saya')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Booking Saya</h3>
        <a href="{{ route('booking.create') }}" class="btn btn-primary">+ Booking Baru</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Tanggal</th><th>Jam</th><th>Lapangan</th><th>Total</th><th>Status</th><th>Pembayaran</th><th></th></tr>
                </thead>
                <tbody>
                @forelse ($bookings as $b)
                    <tr>
                        <td>{{ $b->tanggal->format('d/m/Y') }}</td>
                        <td>{{ $b->jamLabel() }}</td>
                        <td>{{ $b->court->nama ?? '-' }}</td>
                        <td>Rp {{ number_format($b->total_harga, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $b->statusBadge() }}">{{ ucfirst($b->status) }}</span></td>
                        <td>
                            @if ($b->payment)
                                <span class="badge {{ $b->payment->statusBadge() }}">{{ $b->payment->statusLabel() }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td><a href="{{ route('booking.show', $b) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-3">Belum ada booking.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $bookings->links() }}</div>
@endsection