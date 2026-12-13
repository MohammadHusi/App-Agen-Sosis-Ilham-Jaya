<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Tampilkan halaman kelola kategori produk di dashboard admin
     */
    public function index(Request $request)
    {
        $allCategory = Category::firstOrCreate(
            ['slug' => 'all'],
            [
                'name' => 'Semua Produk',
                'icon' => 'apps',
                'image_url' => null,
                'color' => 'amber',
                'count' => 0,
                'sort_order' => 0,
                'is_active' => true,
            ]
        );

        $allCategory->update(['count' => Product::count()]);

        $query = Category::orderBy('sort_order', 'asc');

        if ($request->has('search') && !empty($request->search)) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('slug', 'like', "%{$s}%");
            });
        }

        $perPage = in_array($request->per_page, [5, 10, 25, 50, 100]) ? (int)$request->per_page : 10;
        $categories = $query->paginate($perPage);

        return view('admin.categories', compact('categories'));
    }

    /**
     * Simpan kategori baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'color' => 'nullable|string|max:30',
            'count' => 'nullable|integer|min:0',
            'sort_order' => 'nullable|integer',
        ]);

        $slug = Str::slug($validated['name']);
        // Ensure slug unique
        $originalSlug = $slug;
        $counter = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        // Proses upload gambar jika ada
        $imageUrl = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
            $imageUrl = '/storage/' . $imagePath;
        }

        Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'icon' => $validated['icon'] ?? 'apps',
            'image_url' => $imageUrl,
            'color' => $validated['color'] ?? 'indigo',
            'count' => $validated['count'] ?? 0,
            'sort_order' => $validated['sort_order'] ?? (Category::max('sort_order') + 1),
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    /**
     * Update kategori
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'color' => 'nullable|string|max:30',
            'count' => 'nullable|integer|min:0',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($category->image_url && str_starts_with($category->image_url, '/storage/')) {
                Storage::disk('public')->delete(ltrim(str_replace('/storage/', '', $category->image_url), '/'));
            }
            $path = $request->file('image')->store('categories', 'public');
            $category->image_url = '/storage/' . $path;
        }

        $category->update([
            'name' => $validated['name'],
            'icon' => $validated['icon'] ?? $category->icon,
            'image_url' => $category->image_url,
            'color' => $validated['color'] ?? $category->color,
            'count' => $validated['count'] ?? $category->count,
            'sort_order' => $validated['sort_order'] ?? $category->sort_order,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Hapus kategori
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->slug === 'all') {
            return redirect()->back()->with('error', 'Kategori Semua Produk tidak dapat dihapus.');
        }

        // Hapus gambar dari storage jika ada
        if ($category->image_url && str_starts_with($category->image_url, '/storage/')) {
            Storage::disk('public')->delete(ltrim(str_replace('/storage/', '', $category->image_url), '/'));
        }

        $category->delete();

        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }
}
