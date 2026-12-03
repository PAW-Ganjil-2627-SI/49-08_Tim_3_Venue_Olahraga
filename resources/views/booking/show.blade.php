@extends('layouts.app')

@section('title', 'Detail Booking')

@section('content')
    <h3 class="mb-3">Detail Booking #{{ $booking->id }}</h3>

    <div class="row g-3">
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <table class="table mb-0">
                        <tr><th style="width:180px">Lapangan</th><td>{{ $booking->court->nama ?? '-' }}</td></tr>
                        <tr><th>Tanggal</th><td>{{ $booking->tanggal->format('d/m/Y') }}</td></tr>
                        <tr><th>Jam</th><td>{{ $booking->jamLabel() }} ({{ $booking->durasiJam() }} jam)</td></tr>
                        <tr><th>Status</th><td><span class="badge {{ $booking->statusBadge() }}">{{ ucfirst($booking->status) }}</span></td></tr>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm border-0 mt-3">
                <div class="card-header bg-white"><strong>Rincian Biaya</strong></div>
                <table class="table mb-0">
                    <tr>
                        <td>Sewa lapangan ({{ $booking->durasiJam() }} jam × Rp {{ number_format($booking->court->harga_per_jam ?? 0, 0, ',', '.') }})</td>
                        <td class="text-end">Rp {{ number_format($booking->durasiJam() * ($booking->court->harga_per_jam ?? 0), 0, ',', '.') }}</td>
                    </tr>
                    @foreach ($booking->alats as $a)
                        <tr>
                            <td>{{ $a->nama_alat }} ({{ $a->pivot->jumlah }} × Rp {{ number_format($a->pivot->harga_satuan, 0, ',', '.') }})</td>
                            <td class="text-end">Rp {{ number_format($a->pivot->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr class="fw-bold">
                        <td>Total</td>
                        <td class="text-end">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Pembayaran</h5>
                    @if ($booking->payment)
                        <p class="mb-2">
                            Status:
                            <span class="badge {{ $booking->payment->statusBadge() }}">{{ $booking->payment->statusLabel() }}</span>
                        </p>
                        @if ($booking->payment->bukti)
                            <p class="mb-2">
                                <a href="{{ asset('storage/' . $booking->payment->bukti) }}" target="_blank">Lihat bukti yang diunggah</a>
                            </p>
                        @endif
                    @endif

                    <div class="d-grid gap-2">
                        @if ($booking->status !== 'batal' && $booking->payment?->status !== 'lunas'
                            && (int) $booking->pelanggan_id === (int) auth()->id())
                            <a href="{{ route('pembayaran.create', $booking) }}" class="btn btn-success">
                                {{ $booking->payment?->status === 'menunggu_verifikasi' ? 'Upload Ulang Bukti' : 'Bayar / Upload Bukti' }}
                            </a>
                        @endif

                        @if ($booking->bisaDibatalkan())
                            <form method="POST" action="{{ route('booking.batal', $booking) }}"
                                  onsubmit="return confirm('Batalkan booking ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-danger w-100">Batalkan Booking</button>
                            </form>
                        @endif

                        <a href="{{ route('booking.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection