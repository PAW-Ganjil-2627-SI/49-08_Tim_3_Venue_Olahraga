@extends('layouts.app')

@section('title', 'Edit Instruktur')

@section('content')
    <h3 class="mb-3">Edit Instruktur</h3>
    <div class="card shadow-sm border-0" style="max-width: 640px"><div class="card-body">
        <form method="post" action="{{ route('admin.instruktur.update', $instruktur) }}">
            @csrf
            @method('PUT')
            @include('admin.instruktur._form')
            <button class="btn btn-success" type="submit">Perbarui</button>
            <a class="btn btn-secondary" href="{{ route('admin.instruktur.index') }}">Batal</a>
        </form>
    </div></div>
@endsection