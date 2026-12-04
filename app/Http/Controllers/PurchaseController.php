<?php

namespace App\Http\Controllers;

use App\Models\Fruit;
use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    public function index()
    {
        $this->ensureAdmin();

        // Eager loading 3 relasi sekaligus agar tidak terjadi N+1
        $purchases = Purchase::with(['fruit', 'supplier', 'user'])
            ->latest('purchased_at')
            ->latest('id')
            ->paginate(10);

        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $this->ensureAdmin();

        return view('purchases.create', [
            'fruits'    => Fruit::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'fruit_id'     => 'required|exists:fruits,id',
            'supplier_id'  => 'required|exists:suppliers,id',
            'quantity'     => 'required|integer|min:1|max:100000',
            'unit_cost'    => 'required|numeric|min:0|max:99999999',
            'purchased_at' => 'required|date|before_or_equal:today',
        ]);

        // Transaksi: data pembelian dan penambahan stok harus berhasil bersamaan.
        // Kalau salah satu gagal, keduanya dibatalkan (rollback).
        DB::transaction(function () use ($validated) {
            Purchase::create($validated + ['user_id' => Auth::id()]);

            Fruit::findOrFail($validated['fruit_id'])
                ->increment('stock', $validated['quantity']);
        });

        return redirect()->route('purchases.index')
            ->with('success', 'Pembelian berhasil dicatat, stok bertambah.');
    }

    public function destroy(Purchase $purchase)
    {
        $this->ensureAdmin();

        DB::transaction(function () use ($purchase) {
            // lockForUpdate: kunci baris buah selama transaksi supaya
            // tidak bentrok dengan transaksi lain yang mengubah stok yang sama
            $fruit = Fruit::lockForUpdate()->findOrFail($purchase->fruit_id);

            // Membatalkan pembelian = mengurangi stok. Tolak kalau stok sudah
            // terpakai penjualan sehingga akan menjadi negatif.
            if ($fruit->stock < $purchase->quantity) {
                throw ValidationException::withMessages([
                    'stock' => "Pembelian tidak bisa dihapus: stok {$fruit->name} saat ini {$fruit->stock}, "
                        . "kurang dari jumlah pembelian ({$purchase->quantity}).",
                ]);
            }

            $fruit->decrement('stock', $purchase->quantity);
            $purchase->delete();
        });

        return redirect()->route('purchases.index')
            ->with('success', 'Pembelian dihapus, stok dikurangi.');
    }

    private function ensureAdmin(): void
    {
        if (Auth::user()?->role !== 'admin') {
            abort(403, 'Akses pembelian hanya untuk Admin.');
        }
    }
}