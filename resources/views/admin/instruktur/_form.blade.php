@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $pesan)
            <div>{{ $pesan }}</div>
        @endforeach
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Nama Instruktur</label>
    <input type="text" name="nama_instruktur" class="form-control" value="{{ old('nama_instruktur', $instruktur->nama_instruktur ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Nomor Lisensi</label>
    <input type="text" name="nomor_lisensi" class="form-control" value="{{ old('nomor_lisensi', $instruktur->nomor_lisensi ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Keahlian Cabang Olahraga</label>
    <input type="text" name="cabang_olahraga" class="form-control" placeholder="Contoh: Badminton"
           value="{{ old('cabang_olahraga', $instruktur->cabang_olahraga ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Mitra Venue</label>
    <input type="text" name="mitra_venue" class="form-control" value="{{ old('mitra_venue', $instruktur->mitra_venue ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">No. HP</label>
    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $instruktur->no_hp ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Status</label>
    @php $statusSekarang = old('status', $instruktur->status ?? 'Aktif'); @endphp
    <select name="status" class="form-select">
        <option value="Aktif" @selected($statusSekarang === 'Aktif')>Aktif</option>
        <option value="Nonaktif" @selected($statusSekarang === 'Nonaktif')>Nonaktif</option>
    </select>
</div>