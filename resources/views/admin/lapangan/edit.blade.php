@extends('layouts.app')

@section('title', 'Edit Lapangan')

@section('content')
    <h3 class="mb-3">Edit Lapangan</h3>
    <div class="card shadow-sm border-0"><div class="card-body">
        <form action="{{ route('admin.lapangan.update', $court) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.lapangan._form')
        </form>
    </div></div>
@endsection
