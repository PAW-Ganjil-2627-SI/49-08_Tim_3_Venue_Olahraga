@extends('layouts.app')

@section('title', 'Jadwal Lapangan')

@section('content')
    <h3 class="mb-3">Jadwal &amp; Jam Kosong</h3>

    <form method="GET" action="{{ route('jadwal.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <select name="court_id" class="form-select">
                @foreach ($courts as $c)
                    <option value="{{ $c->id }}" @selected($court && $court->id === $c->id)>
                        {{ $c->nama }} ({{ $c->jenis_olahraga }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-dark w-100">Lihat Jadwal</button>
        </div>
    </form>

    @if (! $court)
        <div class="alert alert-info">Belum ada lapangan aktif.</div>
    @else
        <div class="mb-3">
            <strong>{{ $court->nama }}</strong> ·
            Rp {{ number_format($court->harga_per_jam, 0, ',', '.') }}/jam ·
            {{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}
            <span class="ms-3 badge bg-success">Tersedia</span>
            <span class="badge bg-danger">Terisi</span>
            <span class="badge bg-secondary">Lewat</span>
        </div>

        <div class="row g-2">
            @forelse ($slots as $slot)
                <div class="col-6 col-md-3 col-lg-2">
                    @if ($slot['status'] === 'tersedia')
                        <a href="{{ route('booking.create', ['court_id' => $court->id, 'tanggal' => $tanggal, 'jam_mulai' => $slot['mulai']]) }}"
                           class="btn btn-success w-100">
                            {{ $slot['mulai'] }} - {{ $slot['selesai'] }}<br><small>Booking</small>
                        </a>
                    @else
                        <button class="btn w-100 {{ $slot['status'] === 'terisi' ? 'btn-danger' : 'btn-secondary' }}" disabled>
                            {{ $slot['mulai'] }} - {{ $slot['selesai'] }}<br><small>{{ ucfirst($slot['status']) }}</small>
                        </button>
                    @endif
                </div>
            @empty
                <p class="text-muted">Tidak ada jam operasional.</p>
            @endforelse
        </div>
    @endif
@endsection