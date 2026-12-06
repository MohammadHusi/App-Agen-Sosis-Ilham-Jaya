<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Tampilkan form pengaturan toko
     */
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('admin.settings', compact('settings'));
    }

    /**
     * Simpan perubahan pengaturan toko
     */
    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method', 'admin_logo']);

        // Checkbox handle: jika unchecked, set ke '0'
        if (!$request->has('hero_promo_enabled')) {
            $data['hero_promo_enabled'] = '0';
        }
        if (!$request->has('hero_wa_enabled')) {
            $data['hero_wa_enabled'] = '0';
        }
        if (!$request->has('checkout_pickup_enabled')) {
            $data['checkout_pickup_enabled'] = '0';
        }
        if (!$request->has('checkout_courier_enabled')) {
            $data['checkout_courier_enabled'] = '0';
        }

        // Upload custom logo admin jika ada
        if ($request->hasFile('admin_logo')) {
            $request->validate([
                'admin_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            ]);

            $oldLogo = Setting::get('admin_logo');
            if ($oldLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($oldLogo)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldLogo);
            }

            $path = $request->file('admin_logo')->store('branding', 'public');
            $data['admin_logo'] = $path;
        }

        unset($data['admin_logo_text']);

        Setting::where('key', 'admin_logo_text')->delete();

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->back()->with('success', 'Pengaturan toko dan identitas admin berhasil diperbarui!');
    }
}
