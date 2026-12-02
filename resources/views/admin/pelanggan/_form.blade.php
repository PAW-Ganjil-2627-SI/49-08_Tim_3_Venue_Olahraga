@php
    $edit = ! is_null($pelanggan);
    $isSelf = $edit && auth()->id() === $pelanggan->id;
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $pelanggan->nama ?? '') }}"
               class="form-control @error('nama') is-invalid @enderror" required>
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $pelanggan->email ?? '') }}"
               class="form-control @error('email') is-invalid @enderror" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="password" class="form-label">Password @if($edit)<span class="text-muted">(kosongkan jika tidak diganti)</span>@endif</label>
        <input type="password" id="password" name="password"
               class="form-control @error('password') is-invalid @enderror" @if(! $edit) required @endif>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="no_telepon" class="form-label">No. Telepon</label>
        <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $pelanggan->no_telepon ?? '') }}"
               class="form-control @error('no_telepon') is-invalid @enderror">
        @error('no_telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="level_member" class="form-label">Level Member</label>
        <select id="level_member" name="level_member" class="form-select @error('level_member') is-invalid @enderror" required>
            @foreach(\App\Models\Pelanggan::LEVELS as $lv)
                <option value="{{ $lv }}" @selected(old('level_member', $pelanggan->level_member ?? 'Basic') === $lv)>{{ $lv }}</option>
            @endforeach
        </select>
        @error('level_member')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label for="alamat" class="form-label">Alamat</label>
    <textarea id="alamat" name="alamat" rows="2"
              class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
    @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label for="role" class="form-label">Role</label>
    @if($isSelf)
        <input type="hidden" name="role" value="{{ $pelanggan->role }}">
        <select id="role" class="form-select" disabled>
            <option>{{ ucfirst($pelanggan->role) }}</option>
        </select>
        <div class="form-text">Role akun yang sedang dipakai login tidak dapat diubah.</div>
    @else
        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
            @foreach(\App\Models\Pelanggan::ROLES as $r)
                <option value="{{ $r }}" @selected(old('role', $pelanggan->role ?? 'user') === $r)>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @endif
</div>