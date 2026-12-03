@extends('layouts.app')

@section('title', 'Data penjualan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data penjualan (stok keluar)</h4>
        <a href="{{ route('sales.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-lg"></i> Catat penjualan
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle bg-white">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Tanggal</th>
                    <th>Buah</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-end">Harga satuan</th>
                    <th class="text-end">Total</th>
                    <th>Dicatat oleh</th>
                    <th style="width: 70px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                    <tr>
                        <td>{{ $sales->firstItem() + $loop->index }}</td>
                        <td>{{ \Carbon\Carbon::parse($sale->sold_at)->format('d/m/Y') }}</td>
                        <td>{{ $sale->fruit->name }}</td>
                        <td class="text-center">{{ $sale->quantity }} {{ $sale->fruit->unit }}</td>
                        <td class="text-end">Rp {{ number_format($sale->unit_price, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($sale->quantity * $sale->unit_price, 0, ',', '.') }}</td>
                        <td>{{ $sale->user->name }}</td>
                        <td>
                            <form action="{{ route('sales.destroy', $sale) }}" method="POST"
                                  onsubmit="return confirm('Hapus penjualan ini? Stok buah akan dikembalikan.')">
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
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $sales->links() }}
@endsection
