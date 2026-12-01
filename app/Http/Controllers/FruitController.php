<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Fruit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FruitController extends Controller
{
    // Satuan yang diizinkan (dipakai untuk dropdown dan validasi)
    private const UNITS = ['kg', 'sisir', 'buah', 'ikat', 'pack'];

    public function index(Request $request)
    {
        // with('category'): eager loading, mencegah query kategori berulang (N+1)
        $fruits = Fruit::with('category')
            ->when($request->q, fn ($query, $q) => $query->where('name', 'like', "%{$q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString(); // supaya kata kunci tidak hilang saat pindah halaman

        return view('fruits.index', compact('fruits'));
    }

    public function create()
    {
        return view('fruits.create', [
            'categories' => Category::orderBy('name')->get(),
            'units'      => self::UNITS,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:100|unique:fruits,name',
            'price'       => 'required|numeric|min:0|max:99999999',
            'unit'        => ['required', Rule::in(self::UNITS)],
        ]);

        // Stok tidak diisi manual: dimulai dari 0 (default migration),
        // lalu berubah lewat pembelian dan penjualan.
        Fruit::create($validated);

        return redirect()->route('fruits.index')
            ->with('success', 'Buah berhasil ditambahkan.');
    }

    public function edit(Fruit $fruit)
    {
        return view('fruits.edit', [
            'fruit'      => $fruit,
            'categories' => Category::orderBy('name')->get(),
            'units'      => self::UNITS,
        ]);
    }

    public function update(Request $request, Fruit $fruit)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => ['required', 'string', 'max:100', Rule::unique('fruits', 'name')->ignore($fruit)],
            'price'       => 'required|numeric|min:0|max:99999999',
            'unit'        => ['required', Rule::in(self::UNITS)],
        ]);

        $fruit->update($validated);

        return redirect()->route('fruits.index')
            ->with('success', 'Buah berhasil diperbarui.');
    }

    public function destroy(Fruit $fruit)
    {
        // Buah yang sudah punya riwayat transaksi tidak boleh dihapus
        if ($fruit->purchases()->exists() || $fruit->sales()->exists()) {
            return redirect()->route('fruits.index')
                ->with('error', 'Buah sudah punya riwayat pembelian/penjualan, tidak bisa dihapus.');
        }

        $fruit->delete();

        return redirect()->route('fruits.index')
            ->with('success', 'Buah berhasil dihapus.');
    }
}
