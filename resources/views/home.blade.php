@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Header & Tombol Pintas --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="mb-0 fw-bold">Dashboard Kelola Buah</h4>
            <small class="text-muted">Ringkasan data kategori, buah, supplier, pembelian, dan penjualan.</small>
        </div>
    </div>

    {{-- Baris 1: Ringkasan Master Data --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Kategori</div>
                    <h3 class="fw-bold mt-1 mb-0">{{ $totalCategories ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Jenis Buah</div>
                    <h3 class="fw-bold mt-1 mb-0">{{ $totalFruits ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Stok Buah</div>
                    <h3 class="fw-bold mt-1 mb-0">{{ $totalStock ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Supplier</div>
                    <h3 class="fw-bold mt-1 mb-0">{{ $totalSuppliers ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris 2: Ringkasan Transaksi (Purchase & Sale) --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Pembelian ({{ $totalPurchases ?? 0 }} transaksi)</div>
                        <h4 class="fw-bold mt-1 mb-0">
                            Rp {{ number_format($totalPurchaseAmount ?? 0, 0, ',', '.') }}
                        </h4>
                    </div>
                    <span class="badge bg-success-subtle text-success fs-6">Purchase</span>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Penjualan ({{ $totalSales ?? 0 }} transaksi)</div>
                        <h4 class="fw-bold mt-1 mb-0">
                            Rp {{ number_format($totalSaleAmount ?? 0, 0, ',', '.') }}
                        </h4>
                    </div>
                    <span class="badge bg-primary-subtle text-primary fs-6">Sale</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris 3: Stok Menipis & Transaksi Terbaru --}}
    <div class="row g-4">
        {{-- Stok Menipis --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold">
                    Stok Menipis (&le; 10)
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Buah</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lowStockFruits ?? [] as $fruit)
                                    <tr>
                                        <td>{{ $fruit->name ?? $fruit->nama_buah ?? '-' }}</td>
                                        <td>{{ $fruit->category->name ?? $fruit->category->nama_kategori ?? '-' }}</td>
                                        <td><span class="badge bg-danger">{{ $fruit->stock ?? 0 }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">
                                            Stok buah aman.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pembelian Terbaru --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold">
                    Pembelian Terbaru
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Buah</th>
                                    <th>Supplier</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentPurchases ?? [] as $purchase)
                                    <tr>
                                        <td>{{ $purchase->fruit->name ?? '-' }}</td>
                                        <td>{{ $purchase->supplier->name ?? '-' }}</td>
                                        <td>{{ $purchase->quantity ?? $purchase->qty ?? 0 }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">
                                            Belum ada data pembelian.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Penjualan Terbaru --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold">
                    Penjualan Terbaru
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Buah</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentSales ?? [] as $sale)
                                <tr>
                                    <td>{{ $sale->fruit->name ?? '-' }}</td>
                                    <td>{{ $sale->quantity ?? $sale->qty ?? 0 }}</td>
                                    <td>Rp {{ number_format(($sale->quantity ?? 0) * ($sale->unit_price ?? 0), 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        Belum ada data penjualan.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection