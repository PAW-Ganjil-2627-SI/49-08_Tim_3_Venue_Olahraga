<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Lapangan</label>
        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
               value="{{ old('nama', $court->nama) }}" required>
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Jenis Olahraga</label>
        <input type="text" name="jenis_olahraga" placeholder="Futsal, Badminton, Basket..."
               class="form-control @error('jenis_olahraga') is-invalid @enderror"
               value="{{ old('jenis_olahraga', $court->jenis_olahraga) }}" required>
        @error('jenis_olahraga') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Jenis Rumput / Lantai</label>
        <select name="jenis_permukaan" class="form-select">
            <option value="">-</option>
            @foreach (\App\Models\Court::PERMUKAAN as $o)
                <option value="{{ $o }}" @selected(old('jenis_permukaan', $court->jenis_permukaan) == $o)>{{ $o }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Panjang (m)</label>
        <input type="number" step="0.01" min="0" name="panjang" class="form-control" value="{{ old('panjang', $court->panjang) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Lebar (m)</label>
        <input type="number" step="0.01" min="0" name="lebar" class="form-control" value="{{ old('lebar', $court->lebar) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Harga per Jam (Rp)</label>
        <input type="number" min="0" name="harga_per_jam" class="form-control @error('harga_per_jam') is-invalid @enderror"
               value="{{ old('harga_per_jam', $court->harga_per_jam) }}" required>
        @error('harga_per_jam') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Jam Buka</label>
        <input type="time" name="jam_buka" class="form-control @error('jam_buka') is-invalid @enderror"
               value="{{ old('jam_buka', substr($court->jam_buka ?? '08:00', 0, 5)) }}" required>
        @error('jam_buka') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Jam Tutup</label>
        <input type="time" name="jam_tutup" class="form-control @error('jam_tutup') is-invalid @enderror"
               value="{{ old('jam_tutup', substr($court->jam_tutup ?? '22:00', 0, 5)) }}" required>
        @error('jam_tutup') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Status Booking</label>
        <select name="status" class="form-select">
            @foreach (\App\Models\Court::STATUS as $o)
                <option value="{{ $o }}" @selected(old('status', $court->status ?? 'aktif') == $o)>{{ ucfirst($o) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Status Fisik</label>
        <select name="status_fisik" class="form-select">
            @foreach (\App\Models\Court::STATUS_FISIK as $o)
                <option value="{{ $o }}" @selected(old('status_fisik', $court->status_fisik ?? 'Baik') == $o)>{{ $o }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Deskripsi / Keterangan</label>
        <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $court->deskripsi) }}</textarea>
    </div>
</div>

<div class="mt-3">
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('admin.lapangan.index') }}" class="btn btn-secondary">Batal</a>
</div>