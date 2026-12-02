@extends('layouts.app')

@section('title', 'Tambah Lapangan')

@section('content')
    <h3 class="mb-3">Tambah Lapangan</h3>
    <div class="card shadow-sm border-0"><div class="card-body">
        <form action="{{ route('admin.lapangan.store') }}" method="POST">
            @csrf
            @include('admin.lapangan._form')
        </form>
    </div></div>
@endsection
