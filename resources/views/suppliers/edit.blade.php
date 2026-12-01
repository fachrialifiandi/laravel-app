@extends('layouts.app')

@section('title', 'Edit supplier')

@section('content')
    <h4 class="mb-3">Edit supplier</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
                @method('PUT')
                @include('suppliers._form')
            </form>
        </div>
    </div>
@endsection
