@extends('layouts.app')

@section('title', 'Catat pembelian')

@section('content')
    <h4 class="mb-3">Catat pembelian</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('purchases.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="fruit_id" class="form-label">Buah</label>
                        <select name="fruit_id" id="fruit_id"
                                class="form-select @error('fruit_id') is-invalid @enderror">
                            <option value="">-- Pilih buah --</option>
                            @foreach ($fruits as $fruit)
                                <option value="{{ $fruit->id }}" @selected(old('fruit_id') == $fruit->id)>
                                    {{ $fruit->name }} (stok: {{ $fruit->stock }} {{ $fruit->unit }})
                                </option>
                            @endforeach
                        </select>
                        @error('fruit_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="supplier_id" class="form-label">Supplier</label>
                        <select name="supplier_id" id="supplier_id"
                                class="form-select @error('supplier_id') is-invalid @enderror">
                            <option value="">-- Pilih supplier --</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('supplier_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="quantity" class="form-label">Jumlah</label>
                        <input type="number" name="quantity" id="quantity" min="1"
                               class="form-control @error('quantity') is-invalid @enderror"
                               value="{{ old('quantity') }}">
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="unit_cost" class="form-label">Harga beli per satuan (Rp)</label>
                        <input type="number" name="unit_cost" id="unit_cost" min="0" step="100"
                               class="form-control @error('unit_cost') is-invalid @enderror"
                               value="{{ old('unit_cost') }}">
                        @error('unit_cost')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="purchased_at" class="form-label">Tanggal pembelian</label>
                        <input type="date" name="purchased_at" id="purchased_at"
                               max="{{ now()->toDateString() }}"
                               class="form-control @error('purchased_at') is-invalid @enderror"
                               value="{{ old('purchased_at', now()->toDateString()) }}">
                        @error('purchased_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="{{ route('purchases.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
