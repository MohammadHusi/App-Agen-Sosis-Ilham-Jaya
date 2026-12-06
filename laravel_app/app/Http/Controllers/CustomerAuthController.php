<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerAuthController extends Controller
{
    /**
     * Tampilkan Halaman Pengaturan Akun Konsumen & Riwayat Pesanan
     */
    public function showSettings()
    {
        $orders = collect();
        if (Auth::check()) {
            $user = Auth::user();
            $orders = \App\Models\Order::where('user_id', $user->id)
                ->orWhere('customer_phone', $user->phone)
                ->orderBy('created_at', 'desc')
                ->get();
        }
        $products = \App\Models\Product::all()->keyBy('name');
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
        return view('pengaturan', compact('orders', 'products', 'settings'));
    }

    /**
     * Proses Login Konsumen
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->back()->with('auth_success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
        }

        return redirect()->back()->withErrors([
            'login_error' => 'Email atau password yang Anda masukkan salah.',
        ])->withInput($request->only('email'))->with('open_auth_modal', 'login');
    }

    /**
     * Proses Register Konsumen Baru
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:users',
            'phone' => 'required|string|max:20',
            'customer_type' => 'required|string|in:eceran,warung_mitra,cafe,lainnya',
            'address' => 'nullable|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'customer_type' => $validated['customer_type'],
            'address' => $validated['address'] ?? null,
            'role' => 'customer',
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->back()->with('auth_success', 'Pendaftaran berhasil! Akun Anda aktif sebagai ' . ($user->customer_type == 'eceran' ? 'Konsumen Pribadi' : ($user->customer_type == 'warung_mitra' ? 'Reseller / Warung' : ($user->customer_type == 'cafe' ? 'Cafe / Restoran' : 'Pelanggan'))) . '.');
    }

    /**
     * Update Pengaturan Profil Akun Pelanggan
     */
    public function updateProfile(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/')->with('open_auth_modal', 'login');
        }

        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'customer_type' => 'required|string|in:eceran,warung_mitra,cafe,lainnya',
            'address' => 'nullable|string|max:255',
            'current_password' => 'nullable|required_with:new_password|string',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        if (!empty($validated['new_password'])) {
            if (!Hash::check($validated['current_password'], $user->password)) {
                return redirect()->back()
                    ->withErrors(['profile_error' => 'Password saat ini tidak sesuai.'])
                    ->with('open_profile_modal', true);
            }
            $user->password = Hash::make($validated['new_password']);
        }

        $user->name = $validated['name'];
        $user->phone = $validated['phone'];
        $user->customer_type = $validated['customer_type'];
        $user->address = $validated['address'] ?? null;
        $user->save();

        return redirect()->back()->with('auth_success', 'Pengaturan profil akun Anda berhasil disimpan!');
    }

    /**
     * Logout Konsumen
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('auth_success', 'Anda telah berhasil keluar.');
    }

    /**
     * Hapus Pesanan Pelanggan
     */
    public function destroyOrder($orderNumber)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Silakan masuk terlebih dahulu.'], 401);
        }

        $order = \App\Models\Order::where('order_number', $orderNumber)
            ->where(function ($query) {
                $query->where('user_id', Auth::id())
                    ->orWhere('customer_phone', Auth::user()->phone);
            })
            ->first();

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan.'], 404);
        }

        $order->delete();

        return response()->json(['success' => true, 'message' => 'Riwayat pesanan berhasil dihapus.']);
    }
}
