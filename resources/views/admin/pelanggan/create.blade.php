
@extends('layouts.app')

@section('title', 'Tambah Lapangan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h4 class="mb-0">Tambah Lapangan</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.lapangan.store') }}" method="POST">
            @csrf

            @include('admin.lapangan._form')

            <button type="submit" class="btn btn-primary">
                Simpan Lapangan
            </button>

            <a href="{{ route('admin.lapangan.index') }}"
               class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
