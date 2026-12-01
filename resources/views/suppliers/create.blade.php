@extends('layouts.app')

@section('title', 'Tambah supplier')

@section('content')
    <h4 class="mb-3">Tambah supplier</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('suppliers.store') }}" method="POST">
                @include('suppliers._form')
            </form>
        </div>
    </div>
@endsection
