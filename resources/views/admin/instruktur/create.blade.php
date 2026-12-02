@extends('layouts.app')

@section('title', 'Tambah Instruktur')

@section('content')
    <h3 class="mb-3">Tambah Instruktur</h3>
    <div class="card shadow-sm border-0" style="max-width: 640px"><div class="card-body">
        <form method="post" action="{{ route('admin.instruktur.store') }}">
            @csrf
            @include('admin.instruktur._form')
            <button class="btn btn-success" type="submit">Simpan</button>
            <a class="btn btn-secondary" href="{{ route('admin.instruktur.index') }}">Batal</a>
        </form>
    </div></div>
@endsection
