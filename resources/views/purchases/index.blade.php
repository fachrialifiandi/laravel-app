@extends('layouts.app')

@section('title', 'Data pembelian')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data pembelian (stok masuk)</h4>
        <a href="{{ route('purchases.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-lg"></i> Catat pembelian
        </a>
    </div>

    @error('stock')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle bg-white">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Tanggal</th>
                    <th>Buah</th>
                    <th>Supplier</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-end">Harga beli</th>
                    <th class="text-end">Total</th>
                    <th>Dicatat oleh</th>
                    <th style="width: 70px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($purchases as $purchase)
                    <tr>
                        <td>{{ $purchases->firstItem() + $loop->index }}</td>
                        <td>{{ \Carbon\Carbon::parse($purchase->purchased_at)->format('d/m/Y') }}</td>
                        <td>{{ $purchase->fruit->name }}</td>
                        <td>{{ $purchase->supplier->name }}</td>
                        <td class="text-center">{{ $purchase->quantity }} {{ $purchase->fruit->unit }}</td>
                        <td class="text-end">Rp {{ number_format($purchase->unit_cost, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($purchase->quantity * $purchase->unit_cost, 0, ',', '.') }}</td>
                        <td>{{ $purchase->user->name }}</td>
                        <td>
                            <form action="{{ route('purchases.destroy', $purchase) }}" method="POST"
                                  onsubmit="return confirm('Hapus pembelian ini? Stok buah akan dikurangi.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Belum ada data pembelian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $purchases->links() }}
@endsection
