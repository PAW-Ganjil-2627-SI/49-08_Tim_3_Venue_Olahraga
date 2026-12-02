@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="mb-4">Tambah Pelanggan</h4>

                <form action="{{ route('admin.pelanggan.store') }}" method="POST">
                    @csrf
                    @include('admin.pelanggan._form', ['pelanggan' => null])

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection