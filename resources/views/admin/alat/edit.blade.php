@extends('layouts.app')
@section('title', 'Edit Alat')

@section('content')
<h4>Edit Alat</h4>
<form action="{{ route('admin.alat.update', $alat) }}" method="POST" class="card card-body">
    @csrf @method('PUT')
    @include('admin.alat._form', ['alat' => $alat])
</form>
@endsection