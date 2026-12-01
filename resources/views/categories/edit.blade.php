@extends('layouts.app')

@section('title', 'Edit kategori')

@section('content')
    <h4 class="mb-3">Edit kategori</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('categories.update', $category) }}" method="POST">
                @method('PUT')
                @include('categories._form')
            </form>
        </div>
    </div>
@endsection