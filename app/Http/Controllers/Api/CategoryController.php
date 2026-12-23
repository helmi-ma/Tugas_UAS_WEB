<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Menampilkan semua kategori
    public function index()
    {
        $categories = Category::all();

        return response()->json([
            'message' => 'Daftar kategori berhasil diambil',
            'data' => $categories
        ], 200);
    }

    // Menambahkan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:5000'
        ]);

        $category = Category::create($validated);

        return response()->json([
            'message' => 'Kategori berhasil ditambahkan',
            'data' => $category
        ], 201);
    }

    // Menampilkan detail kategori
    public function show(Category $category)
    {
        return response()->json([
            'message' => 'Detail kategori berhasil diambil',
            'data' => $category
        ], 200);
    }

    // Mengubah kategori
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category)
            ],
            'description' => 'nullable|string|max:5000'
        ]);

        $category->update($validated);

        return response()->json([
            'message' => 'Kategori berhasil diperbarui',
            'data' => $category
        ], 200);
    }

    // Menghapus kategori
    public function destroy(Category $category)
    {
        return DB::transaction(function () use ($category) {
            $current = Category::whereKey($category->id)->lockForUpdate()->firstOrFail();
            if ($current->pets()->exists()) {
                return response()->json([
                    'message' => 'Kategori tidak dapat dihapus karena masih digunakan oleh hewan',
                ], 409);
            }

            $current->delete();
            return response()->json(['message' => 'Kategori berhasil dihapus']);
        }, 3);
    }
}
