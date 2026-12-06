<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerAdminController extends Controller
{
    /**
     * Tampilkan data daftar pelanggan warung, cafe, dan eceran
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'customer')->orderBy('created_at', 'desc');

        // Filter tipe pelanggan
        if ($request->has('type') && !empty($request->type)) {
            $query->where('customer_type', $request->type);
        }

        // Search nama, nomor telepon, alamat
        if ($request->has('search') && !empty($request->search)) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('address', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

        // Per page limit
        $perPage = in_array($request->per_page, [5, 10, 25, 50, 100]) ? (int)$request->per_page : 10;

        $customers = $query->paginate($perPage);

        // Statistik Cepat
        $totalCustomers = User::where('role', 'customer')->count();
        $totalMitraWarung = User::where('role', 'customer')->where('customer_type', 'warung_mitra')->count();
        $totalCafe = User::where('role', 'customer')->where('customer_type', 'cafe')->count();
        $totalEceran = User::where('role', 'customer')->where('customer_type', 'eceran')->count();

        return view('admin.customers', compact('customers', 'totalCustomers', 'totalMitraWarung', 'totalCafe', 'totalEceran'));
    }

    /**
     * Simpan data pelanggan baru manual dari admin
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30|unique:users,phone',
            'customer_type' => 'required|in:warung_mitra,cafe,eceran,lainnya',
            'address' => 'nullable|string|max:500',
            'email' => 'nullable|email|unique:users,email',
        ]);

        User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? ($validated['phone'] . '@ilhamjaya.id'),
            'customer_type' => $validated['customer_type'],
            'address' => $validated['address'] ?? null,
            'role' => 'customer',
            'password' => bcrypt('password123'),
        ]);

        return redirect()->back()->with('success', 'Pelanggan baru berhasil ditambahkan!');
    }

    /**
     * Update data pelanggan
     */
    public function update(Request $request, $id)
    {
        $customer = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30|unique:users,phone,' . $id,
            'customer_type' => 'required|in:warung_mitra,cafe,eceran,lainnya',
            'address' => 'nullable|string|max:500',
            'email' => 'nullable|email|unique:users,email,' . $id,
        ]);

        $customer->update($validated);

        return redirect()->back()->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    /**
     * Hapus data pelanggan
     */
    public function destroy($id)
    {
        $customer = User::findOrFail($id);
        $name = $customer->name;
        $customer->delete();

        return redirect()->back()->with('success', 'Data pelanggan "' . $name . '" berhasil dihapus!');
    }
}
