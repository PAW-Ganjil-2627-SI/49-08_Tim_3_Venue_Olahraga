@extends('layouts.app')
@section('title', 'Tambah Alat')

@section('content')
<h4>Tambah Alat</h4>
<form action="{{ route('admin.alat.store') }}" method="POST" class="card card-body">
    @csrf
    @include('admin.alat._form')
</form>
@endsection