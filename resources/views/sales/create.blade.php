@extends('layouts.app')

@section('title', 'Catat penjualan')

@section('content')
    <h4 class="mb-3">Catat penjualan</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('sales.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="fruit_id" class="form-label">Buah</label>
                    {{-- data-price menyimpan harga jual buah, dipakai JS di bawah --}}
                    <select name="fruit_id" id="fruit_id"
                            class="form-select @error('fruit_id') is-invalid @enderror">
                        <option value="">-- Pilih buah --</option>
                        @foreach ($fruits as $fruit)
                            <option value="{{ $fruit->id }}" data-price="{{ (int) $fruit->price }}"
                                @selected(old('fruit_id') == $fruit->id)
                                @disabled($fruit->stock < 1)>
                                {{ $fruit->name }} (stok: {{ $fruit->stock }} {{ $fruit->unit }})
                            </option>
                        @endforeach
                    </select>
                    @error('fruit_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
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
                        <label for="unit_price" class="form-label">Harga jual per satuan (Rp)</label>
                        <input type="number" name="unit_price" id="unit_price" min="0" step="100"
                               class="form-control @error('unit_price') is-invalid @enderror"
                               value="{{ old('unit_price') }}">
                        @error('unit_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="sold_at" class="form-label">Tanggal penjualan</label>
                        <input type="date" name="sold_at" id="sold_at"
                               max="{{ now()->toDateString() }}"
                               class="form-control @error('sold_at') is-invalid @enderror"
                               value="{{ old('sold_at', now()->toDateString()) }}">
                        @error('sold_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Isi otomatis harga jual saat buah dipilih (tetap bisa diubah manual)
        document.getElementById('fruit_id').addEventListener('change', function () {
            const price = this.selectedOptions[0].dataset.price;
            if (price) {
                document.getElementById('unit_price').value = price;
            }
        });
    </script>
@endsection
