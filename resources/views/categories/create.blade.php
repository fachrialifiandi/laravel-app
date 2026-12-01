@extends('layouts.app')

@section('title', 'Tambah kategori')

@section('content')
    <h4 class="mb-3">Tambah kategori</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('categories.store') }}" method="POST">
                @include('categories._form')
            </form>
        </div>
    </div>
@endsection
