@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <h3 class="mb-3">Pembayaran Booking #{{ $booking->id }}</h3>

    <div class="card shadow-sm border-0" style="max-width: 640px">
        <div class="card-body">
            <p class="mb-1">{{ $booking->court->nama ?? '-' }} · {{ $booking->tanggal->format('d/m/Y') }} · {{ $booking->jamLabel() }}</p>
            <h4 class="mb-3">Total: Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</h4>

            <div class="alert alert-light border">
                Silakan transfer ke:<br>
                <strong>Bank BCA 1234567890 a.n. Venue Olahraga</strong><br>
                lalu unggah foto/scan bukti transfer di bawah.
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $pesan)
                        <div>{{ $pesan }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('pembayaran.store', $booking) }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Bukti Pembayaran (JPG/PNG/PDF, maks 2 MB)</label>
                    <input type="file" name="bukti" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                </div>
                <button type="submit" class="btn btn-success">Kirim Bukti</button>
                <a href="{{ route('booking.show', $booking) }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection