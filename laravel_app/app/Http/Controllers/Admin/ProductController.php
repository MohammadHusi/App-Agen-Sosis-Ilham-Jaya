<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Tampilkan data katalog produk di admin
     */
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('category') && $request->category != 'all' && !empty($request->category)) {
            $query->where('category_slug', $request->category);
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category_name', 'like', "%{$search}%");
            });
        }

        $perPage = in_array($request->per_page, [5, 10, 25, 50, 100]) ? (int)$request->per_page : 10;
        $products = $query->orderBy('sort_order', 'asc')->paginate($perPage);
        $categories = Category::where('slug', '!=', 'all')->where('is_active', true)->orderBy('sort_order', 'asc')->get();

        return view('admin.products', compact('products', 'categories'));
    }

    /**
     * Simpan produk baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_slug' => 'required|string|max:100',
            'category_name' => 'nullable|string|max:100',
            'weight' => 'nullable|string|max:50',
            'regular_price' => 'nullable|numeric|min:0',
            'promo_price' => 'required|numeric|min:0',
            'wholesale_note' => 'nullable|string|max:150',
            'temp_badge' => 'nullable|string|max:50',
            'highlight_badge' => 'nullable|string|max:50',
            'stock_badge' => 'nullable|string|max:50',
            'stock_status' => 'nullable|string|max:30',
            'rating' => 'nullable|numeric|between:1,5',
            'review_count' => 'nullable|integer|min:0',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'sort_order' => 'nullable|integer',
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        // Handle upload file gambar produk jika ada
        $finalImageUrl = !empty($validated['image_url']) ? $validated['image_url'] : 'https://images.unsplash.com/photo-1544025162-d76694265947?w=600&q=80';
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/products'), $fileName);
            $finalImageUrl = '/images/products/' . $fileName;
        }

        // Cari category_name jika belum terisi
        if (empty($validated['category_name'])) {
            $cat = Category::where('slug', $validated['category_slug'])->first();
            $validated['category_name'] = $cat ? $cat->name : ucfirst($validated['category_slug']);
        }

        $isPromo = $request->boolean('is_promo');
        $regularPrice = 0;
        if ($isPromo && !empty($validated['regular_price'])) {
            $regularPrice = $validated['regular_price'];
        }

        Product::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'category_slug' => $validated['category_slug'],
            'category_name' => $validated['category_name'],
            'weight' => !empty($validated['weight']) ? $validated['weight'] : '1000 gram',
            'regular_price' => $regularPrice,
            'promo_price' => $validated['promo_price'],
            'wholesale_note' => $validated['wholesale_note'] ?? null,
            'temp_badge' => $validated['temp_badge'] ?? '-18°C Frost',
            'highlight_badge' => $validated['highlight_badge'] ?? null,
            'stock_badge' => !empty($validated['stock_badge']) ? $validated['stock_badge'] : 'Ready Stock',
            'stock_status' => $validated['stock_status'] ?? 'ready',
            'rating' => $validated['rating'] ?? 4.9,
            'review_count' => $validated['review_count'] ?? 100,
            'image_url' => $finalImageUrl,
            'sort_order' => $validated['sort_order'] ?? (Product::max('sort_order') + 1),
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'Produk beku berhasil ditambahkan ke katalog!');
    }

    /**
     * Update data produk
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_slug' => 'required|string|max:100',
            'category_name' => 'nullable|string|max:100',
            'weight' => 'nullable|string|max:50',
            'is_promo' => 'nullable|boolean',
            'regular_price' => 'nullable|numeric|min:0',
            'promo_price' => 'required|numeric|min:0',
            'wholesale_note' => 'nullable|string|max:150',
            'temp_badge' => 'nullable|string|max:50',
            'highlight_badge' => 'nullable|string|max:50',
            'stock_badge' => 'nullable|string|max:50',
            'stock_status' => 'nullable|string|max:30',
            'rating' => 'nullable|numeric|between:1,5',
            'review_count' => 'nullable|integer|min:0',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        if (empty($validated['category_name'])) {
            $cat = Category::where('slug', $validated['category_slug'])->first();
            $validated['category_name'] = $cat ? $cat->name : ucfirst($validated['category_slug']);
        }

        $finalImageUrl = !empty($validated['image_url']) ? $validated['image_url'] : $product->image_url;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/products'), $fileName);
            $finalImageUrl = '/images/products/' . $fileName;
        }

        $isPromo = $request->boolean('is_promo');
        $regularPrice = 0;
        if ($isPromo && !empty($validated['regular_price'])) {
            $regularPrice = $validated['regular_price'];
        }

        $product->update([
            'name' => $validated['name'],
            'category_slug' => $validated['category_slug'],
            'category_name' => $validated['category_name'],
            'weight' => !empty($validated['weight']) ? $validated['weight'] : $product->weight,
            'regular_price' => $regularPrice,
            'promo_price' => $validated['promo_price'],
            'wholesale_note' => $validated['wholesale_note'] ?? $product->wholesale_note,
            'temp_badge' => $validated['temp_badge'] ?? $product->temp_badge,
            'highlight_badge' => $validated['highlight_badge'] ?? $product->highlight_badge,
            'stock_badge' => !empty($validated['stock_badge']) ? $validated['stock_badge'] : $product->stock_badge,
            'stock_status' => $validated['stock_status'] ?? $product->stock_status,
            'rating' => $validated['rating'] ?? $product->rating,
            'review_count' => $validated['review_count'] ?? $product->review_count,
            'image_url' => $finalImageUrl,
            'sort_order' => $validated['sort_order'] ?? $product->sort_order,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->back()->with('success', 'Data produk beku berhasil diperbarui!');
    }

    /**
     * Hapus produk
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('success', 'Produk beku berhasil dihapus dari katalog!');
    }
}
