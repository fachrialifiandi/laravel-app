@extends('layouts.app')

@section('title', 'Tambah buah')

@section('content')
    <h4 class="mb-3">Tambah buah</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('fruits.store') }}" method="POST">
                @include('fruits._form')
            </form>
        </div>
    </div>
@endsection
