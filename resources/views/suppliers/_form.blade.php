@csrf

<div class="mb-3">
    <label for="name" class="form-label">Nama supplier</label>
    <input type="text" name="name" id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $supplier->name ?? '') }}">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label">No. telepon</label>
    <input type="text" name="phone" id="phone"
           class="form-control @error('phone') is-invalid @enderror"
           value="{{ old('phone', $supplier->phone ?? '') }}">
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="address" class="form-label">Alamat</label>
    <textarea name="address" id="address" rows="3"
              class="form-control @error('address') is-invalid @enderror">{{ old('address', $supplier->address ?? '') }}</textarea>
    @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
