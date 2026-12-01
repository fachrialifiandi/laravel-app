@extends('layouts.app')

@section('title', 'Edit buah')

@section('content')
    <h4 class="mb-3">Edit buah</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('fruits.update', $fruit) }}" method="POST">
                @method('PUT')
                @include('fruits._form')
            </form>
        </div>
    </div>
@endsection
