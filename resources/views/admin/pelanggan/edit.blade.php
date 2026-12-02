@extends('layouts.app')

@section('title', 'Edit Pelanggan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="mb-4">Edit Pelanggan</h4>

                <form action="{{ route('admin.pelanggan.update', $pelanggan) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('admin.pelanggan._form', ['pelanggan' => $pelanggan])

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection