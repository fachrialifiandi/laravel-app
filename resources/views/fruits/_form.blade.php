@csrf

<div class="mb-3">
    <label for="category_id" class="form-label">Kategori</label>
    <select name="category_id" id="category_id"
            class="form-select @error('category_id') is-invalid @enderror">
        <option value="">-- Pilih kategori --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $fruit->category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="name" class="form-label">Nama buah</label>
    <input type="text" name="name" id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $fruit->name ?? '') }}">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="price" class="form-label">Harga jual (Rp)</label>
        <input type="number" name="price" id="price" min="0" step="100"
               class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', isset($fruit) ? (int) $fruit->price : '') }}">
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="unit" class="form-label">Satuan</label>
        <select name="unit" id="unit" class="form-select @error('unit') is-invalid @enderror">
            <option value="">-- Pilih satuan --</option>
            @foreach ($units as $unit)
                <option value="{{ $unit }}" @selected(old('unit', $fruit->unit ?? '') === $unit)>
                    {{ $unit }}
                </option>
            @endforeach
        </select>
        @error('unit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

@isset($fruit)
    <div class="mb-3">
        <label class="form-label">Stok saat ini</label>
        <input type="text" class="form-control" value="{{ $fruit->stock }} {{ $fruit->unit }}" disabled>
        <div class="form-text">Stok berubah otomatis lewat pembelian dan penjualan, tidak diedit di sini.</div>
    </div>
@endisset

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('fruits.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
