@extends('layouts.app')

@section('title', 'Detail Pelanggan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">{{ $pelanggan->nama }}</h4>
                    <span class="badge {{ $pelanggan->levelBadgeClass() }} fs-6">{{ $pelanggan->level_member ?? '-' }}</span>
                </div>

                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item d-flex justify-content-between"><strong>Email</strong><span>{{ $pelanggan->email }}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><strong>No. Telepon</strong><span>{{ $pelanggan->no_telepon ?: '-' }}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><strong>Alamat</strong><span>{{ $pelanggan->alamat ?: '-' }}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><strong>Role</strong><span>{{ ucfirst($pelanggan->role) }}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><strong>Terdaftar</strong><span>{{ $pelanggan->created_at?->format('d M Y H:i') ?? '-' }}</span></li>
                </ul>

                <div class="d-flex gap-2">
                    <a href="{{ route('admin.pelanggan.edit', $pelanggan) }}" class="btn btn-primary">Edit</a>
                    <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection