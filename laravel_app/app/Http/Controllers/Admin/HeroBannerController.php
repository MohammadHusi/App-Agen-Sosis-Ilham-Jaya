<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HeroBannerController extends Controller
{
    /**
     * Tampilkan daftar hero banner slider
     */
    public function index(Request $request)
    {
        $query = HeroBanner::orderBy('sort_order', 'asc');

        if ($request->has('search') && !empty($request->search)) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('tagline', 'like', "%{$s}%")
                  ->orWhere('badge_type', 'like', "%{$s}%");
            });
        }

        $perPage = in_array($request->per_page, [4, 6, 10, 20]) ? (int)$request->per_page : 6;
        $banners = $query->paginate($perPage);

        return view('admin.banners', compact('banners'));
    }

    /**
     * Simpan banner baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:100',
            'badge_top_right' => 'nullable|string|max:100',
            'badge_type' => 'nullable|string|max:50',
            'rating_text' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'image_url' => 'nullable|string|required_without:image_file',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:3072',
            'sort_order' => 'nullable|integer',
        ], [
            'image_url.required_without' => 'Silakan unggah gambar banner atau masukkan URL gambar.',
        ]);

        $finalImageUrl = $validated['image_url'] ?? '';
        if ($request->hasFile('image_file')) {
            $finalImageUrl = $this->uploadBannerImage($request->file('image_file'));
        }

        HeroBanner::create([
            'title' => $validated['title'],
            'tagline' => $validated['tagline'],
            'badge_top_right' => $validated['badge_top_right'],
            'badge_type' => $validated['badge_type'],
            'rating_text' => $validated['rating_text'] ?? '',
            'price' => $validated['price'],
            'image_url' => $finalImageUrl,
            'sort_order' => $validated['sort_order'] ?? (HeroBanner::max('sort_order') + 1),
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'Banner slider promo berhasil ditambahkan!');
    }

    /**
     * Update banner slider
     */
    public function update(Request $request, $id)
    {
        $banner = HeroBanner::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:100',
            'badge_top_right' => 'nullable|string|max:100',
            'badge_type' => 'nullable|string|max:50',
            'rating_text' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:3072',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $finalImageUrl = !empty($validated['image_url']) ? $validated['image_url'] : $banner->image_url;
        if ($request->hasFile('image_file')) {
            $finalImageUrl = $this->uploadBannerImage($request->file('image_file'));
        }

        $banner->update([
            'title' => $validated['title'],
            'tagline' => $validated['tagline'],
            'badge_top_right' => $validated['badge_top_right'],
            'badge_type' => $validated['badge_type'],
            'rating_text' => $validated['rating_text'] ?? ($banner->rating_text ?? ''),
            'price' => $validated['price'],
            'image_url' => $finalImageUrl,
            'sort_order' => $validated['sort_order'] ?? $banner->sort_order,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->back()->with('success', 'Banner slider berhasil diperbarui!');
    }

    /**
     * Simpan file gambar banner ke public/images/banners
     */
    protected function uploadBannerImage($file): string
    {
        $targetDir = public_path('images/banners');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move($targetDir, $fileName);

        return '/images/banners/' . $fileName;
    }

    /**
     * Hapus banner
     */
    public function destroy($id)
    {
        $banner = HeroBanner::findOrFail($id);
        $banner->delete();

        return redirect()->back()->with('success', 'Banner slider berhasil dihapus!');
    }
}
