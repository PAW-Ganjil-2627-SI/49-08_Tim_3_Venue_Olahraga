
@extends('layouts.app')

@section('title', 'Edit Lapangan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h4 class="mb-0">Edit Lapangan</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.lapangan.update', $court) }}"
              method="POST">
            @csrf
            @method('PUT')

            @include('admin.lapangan._form')

            <button type="submit" class="btn btn-primary">
                Update Lapangan
            </button>

            <a href="{{ route('admin.lapangan.index') }}"
               class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
