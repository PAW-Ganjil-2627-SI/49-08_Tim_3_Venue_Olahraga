@extends('layouts.app')

@section('title', 'Daftar Lapangan')

@section('content')
    <h3 class="mb-3">Daftar Lapangan</h3>

    <div class="row g-3">
        @forelse ($courts as $c)
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-1">{{ $c->nama }}</h5>
                        <div class="text-muted small mb-2">{{ $c->jenis_olahraga }} · {{ $c->jenis_permukaan ?? '-' }}</div>
                        <div class="fw-bold mb-1">Rp {{ number_format($c->harga_per_jam, 0, ',', '.') }} / jam</div>
                        <div class="small">Buka {{ substr($c->jam_buka, 0, 5) }} - {{ substr($c->jam_tutup, 0, 5) }}</div>
                        @if ($c->deskripsi)
                            <p class="small text-muted mt-2 mb-0">{{ $c->deskripsi }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada lapangan yang tersedia.</p>
        @endforelse
    </div>
@endsection