
<div class="mb-3">
    <label class="form-label">Nama Lapangan</label>
    <input type="text" name="nama"
        class="form-control"
        value="{{ old('nama', $court->nama ?? '') }}"
        required>
    @error('nama')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Jenis Olahraga</label>
    <select name="jenis_olahraga" class="form-select" required>
        <option value="">Pilih olahraga</option>
        @foreach(['Futsal', 'Badminton', 'Basket', 'Tenis', 'Voli'] as $jenis)
            <option value="{{ $jenis }}"
                @selected(old('jenis_olahraga', $court->jenis_olahraga ?? '') == $jenis)>
                {{ $jenis }}
            </option>
        @endforeach
    </select>
    @error('jenis_olahraga')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Harga per Jam (Rp)</label>
    <input type="number" name="harga_per_jam"
        class="form-control"
        value="{{ old('harga_per_jam', $court->harga_per_jam ?? '') }}"
        min="1" required>
    @error('harga_per_jam')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Jam Buka</label>
        <input type="time" name="jam_buka" class="form-control"
            value="{{ old('jam_buka', isset($court) ? substr($court->jam_buka, 0, 5) : '08:00') }}"
            required>
        @error('jam_buka')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Jam Tutup</label>
        <input type="time" name="jam_tutup" class="form-control"
            value="{{ old('jam_tutup', isset($court) ? substr($court->jam_tutup, 0, 5) : '22:00') }}"
            required>
        @error('jam_tutup')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $court->deskripsi ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        @foreach(\App\Models\Court::STATUS as $status)
            <option value="{{ $status }}"
                @selected(old('status', $court->status ?? 'aktif') == $status)>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>
</div>
