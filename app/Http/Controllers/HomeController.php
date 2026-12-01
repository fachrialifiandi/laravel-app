<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Fruit;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalCategories = Category::count();
        $totalFruits = Fruit::count();
        $totalSuppliers = Supplier::count();

        // Sesuaikan 'stock' jika kolom stok di tabel fruits bernama lain (misalnya 'stok')
        $totalStock = Fruit::sum('stock');

        // Ringkasan jumlah transaksi & nominal dari quantity * unit_cost / unit_price
        $totalPurchases = Purchase::count();
        $totalSales = Sale::count();
        $totalPurchaseAmount = Purchase::sum(DB::raw('quantity * unit_cost'));
        $totalSaleAmount = Sale::sum(DB::raw('quantity * unit_price'));

        // Buah dengan stok menipis (<= 10)
        $lowStockFruits = Fruit::with('category')
            ->where('stock', '<=', 10)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        // 5 pembelian terbaru
        $recentPurchases = Purchase::with(['supplier', 'fruit'])
            ->latest()
            ->take(5)
            ->get();

        // 5 penjualan terbaru
        $recentSales = Sale::with('fruit')
            ->latest()
            ->take(5)
            ->get();

        return view('home', compact(
            'totalCategories',
            'totalFruits',
            'totalSuppliers',
            'totalStock',
            'totalPurchases',
            'totalSales',
            'totalPurchaseAmount',
            'totalSaleAmount',
            'lowStockFruits',
            'recentPurchases',
            'recentSales'
        ));
    }
}