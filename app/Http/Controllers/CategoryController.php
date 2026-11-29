<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        // withCount: hitung jumlah buah per kategori dalam 1 query
        $categories = Category::withCount('fruits')->latest()->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string|max:255',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Route model binding: {category} otomatis jadi objek Category
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            // ignore(): nama milik kategori ini sendiri tidak dianggap duplikat
            'name'        => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category)],
            'description' => 'nullable|string|max:255',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        // Kategori yang masih punya buah tidak boleh dihapus (FK restrictOnDelete)
        if ($category->fruits()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori masih dipakai oleh data buah, tidak bisa dihapus.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
