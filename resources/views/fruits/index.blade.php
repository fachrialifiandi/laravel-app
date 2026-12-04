@extends('layouts.app')

@section('title', 'Data buah')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data buah</h4>
        @can('admin')
            <a href="{{ route('fruits.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah buah
            </a>
        @endcan
    </div>

    <form action="{{ route('fruits.index') }}" method="GET" class="input-group mb-3">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
               placeholder="Cari nama buah...">
        <button class="btn btn-outline-secondary" type="submit">
            <i class="bi bi-search"></i> Cari
        </button>
        @if (request('q'))
            <a href="{{ route('fruits.index') }}" class="btn btn-outline-danger">Reset</a>
        @endif
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle bg-white">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Stok</th>
                    @can('admin')
                        <th style="width: 130px;">Aksi</th>
                    @endcan
                </tr>
            </thead>
            <tbody>
                @forelse ($fruits as $fruit)
                    <tr>
                        <td>{{ $fruits->firstItem() + $loop->index }}</td>
                        <td>{{ $fruit->name }}</td>
                        <td>{{ $fruit->category->name }}</td>
                        <td class="text-end">Rp {{ number_format($fruit->price, 0, ',', '.') }} / {{ $fruit->unit }}</td>
                        <td class="text-center">
                            {{ $fruit->stock }} {{ $fruit->unit }}
                            @if ($fruit->stock <= 5)
                                <span class="badge text-bg-danger">Menipis</span>
                            @endif
                        </td>
                        @can('admin')
                            <td>
                                <a href="{{ route('fruits.edit', $fruit) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('fruits.destroy', $fruit) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus buah ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        @endcan
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->can('admin') ? 6 : 5 }}" class="text-center text-muted py-4">Belum ada data buah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $fruits->links() }}
@endsection
