@php $alat = $alat ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Nama Alat</label>
    <input type="text" name="nama_alat" class="form-control @error('nama_alat') is-invalid @enderror"
           value="{{ old('nama_alat', $alat->nama_alat ?? '') }}">
    @error('nama_alat') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
        @foreach (['Raket','Bola','Rompi','Lainnya'] as $k)
            <option value="{{ $k }}" @selected(old('kategori', $alat->kategori ?? '') == $k)>{{ $k }}</option>
        @endforeach
    </select>
    @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kondisi</label>
    <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror">
        @foreach (['Baik','Rusak Ringan','Rusak Berat'] as $k)
            <option value="{{ $k }}" @selected(old('kondisi', $alat->kondisi ?? '') == $k)>{{ $k }}</option>
        @endforeach
    </select>
    @error('kondisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror"
               value="{{ old('stok', $alat->stok ?? 0) }}">
        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Tarif Sewa (Rp)</label>
        <input type="number" name="tarif_sewa" class="form-control @error('tarif_sewa') is-invalid @enderror"
               value="{{ old('tarif_sewa', $alat->tarif_sewa ?? '') }}">
        @error('tarif_sewa') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Keterangan</label>
    <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $alat->keterangan ?? '') }}</textarea>
</div>

<button type="submit" class="btn btn-success">Simpan</button>
<a href="{{ route('admin.alat.index') }}" class="btn btn-secondary">Batal</a>