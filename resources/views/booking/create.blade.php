@extends('layouts.app')

@section('title', 'Booking Lapangan')

@section('content')
    <h3 class="mb-3">Booking Lapangan</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $pesan)
                <div>{{ $pesan }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('booking.store') }}">
        @csrf
        <div class="card shadow-sm border-0 mb-3"><div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Lapangan</label>
                    <select name="court_id" class="form-select" required>
                        @foreach ($courts as $c)
                            <option value="{{ $c->id }}" @selected(old('court_id', $pilih['court_id']) == $c->id)>
                                {{ $c->nama }} - Rp {{ number_format($c->harga_per_jam, 0, ',', '.') }}/jam
                                (buka {{ substr($c->jam_buka, 0, 5) }}-{{ substr($c->jam_tutup, 0, 5) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" min="{{ today()->toDateString() }}"
                           value="{{ old('tanggal', $pilih['tanggal']) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jam Mulai</label>
                    <select name="jam_mulai" class="form-select" required>
                        @for ($h = 0; $h < 24; $h++)
                            @php $jam = sprintf('%02d:00', $h); @endphp
                            <option value="{{ $jam }}" @selected(old('jam_mulai', $pilih['jam_mulai']) === $jam)>{{ $jam }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Durasi</label>
                    <select name="durasi" class="form-select" required>
                        @for ($d = 1; $d <= 5; $d++)
                            <option value="{{ $d }}" @selected(old('durasi', 1) == $d)>{{ $d }} jam</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="form-text mt-2">
                Belum tahu jam yang kosong? Lihat <a href="{{ route('jadwal.index') }}">halaman Jadwal</a>.
            </div>
        </div></div>

        @if ($alats->isNotEmpty())
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white"><strong>Sewa Alat (opsional)</strong></div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Alat</th><th>Kategori</th><th>Tarif / sewa</th><th>Stok</th><th style="width:140px">Jumlah</th></tr>
                        </thead>
                        <tbody>
                        @foreach ($alats as $a)
                            <tr>
                                <td>{{ $a->nama_alat }}</td>
                                <td>{{ $a->kategori }}</td>
                                <td>Rp {{ number_format($a->tarif_sewa, 0, ',', '.') }}</td>
                                <td>{{ $a->stok }}</td>
                                <td>
                                    <input type="number" name="alat[{{ $a->id }}]" min="0" max="{{ $a->stok }}"
                                           value="{{ old('alat.' . $a->id, 0) }}"
                                           class="form-control form-control-sm @error('alat.' . $a->id) is-invalid @enderror">
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <button type="submit" class="btn btn-success">Buat Booking</button>
        <a href="{{ route('booking.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection