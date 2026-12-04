<?php

namespace App\Http\Controllers;

use App\Models\Fruit;
use App\Models\Sale;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['fruit', 'user'])
            ->latest('sold_at')
            ->latest('id')
            ->paginate(10);

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        return view('sales.create', [
            'fruits' => Fruit::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fruit_id'   => 'required|exists:fruits,id',
            'quantity'   => 'required|integer|min:1|max:100000',
            'unit_price' => 'required|numeric|min:0|max:99999999',
            'sold_at'    => 'required|date|before_or_equal:today',
        ]);

        DB::transaction(function () use ($validated) {
            // Kunci baris buah, baca stok terbaru, lalu validasi
            $fruit = Fruit::lockForUpdate()->findOrFail($validated['fruit_id']);

            if ($fruit->stock < $validated['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$fruit->name} tidak cukup (sisa {$fruit->stock} {$fruit->unit}).",
                ]);
            }

            Sale::create($validated + ['user_id' => Auth::id()]);
            $fruit->decrement('stock', $validated['quantity']);
        });

        return redirect()->route('sales.index')
            ->with('success', 'Penjualan berhasil dicatat, stok berkurang.');
    }

    public function destroy(Sale $sale)
    {
        DB::transaction(function () use ($sale) {
            // Membatalkan penjualan = mengembalikan stok
            Fruit::lockForUpdate()->findOrFail($sale->fruit_id)
                ->increment('stock', $sale->quantity);

            $sale->delete();
        });

        return redirect()->route('sales.index')
            ->with('success', 'Penjualan dihapus, stok dikembalikan.');
    }
}
