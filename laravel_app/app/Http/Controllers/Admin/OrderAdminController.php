<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    /**
     * Tampilkan data pesanan dan riwayat transaksi payment gateway
     */
    public function index(Request $request)
    {
        $query = Order::query()->orderBy('created_at', 'desc');

        // Filter tab transaksi / status pengiriman
        if ($request->has('tab') && !empty($request->tab)) {
            $tab = $request->tab;
            if ($tab === 'belum_bayar') {
                $query->where('payment_status', 'pending');
            } elseif ($tab === 'pengemasan') {
                $query->where('payment_status', 'paid')
                      ->where(function($q) {
                          $q->where('order_status', 'pengemasan')
                            ->orWhere('order_status', 'menunggu_konfirmasi')
                            ->orWhereNull('order_status');
                      });
            } elseif ($tab === 'pengantaran') {
                $query->where('payment_status', 'paid')
                      ->where('order_status', 'pengantaran');
            } elseif ($tab === 'selesai') {
                $query->where('payment_status', 'paid')
                      ->where('order_status', 'selesai');
            }
        }

        if ($request->has('status') && !empty($request->status)) {
            $query->where('payment_status', $request->status);
        }

        if ($request->has('search') && !empty($request->search)) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('order_number', 'like', "%{$s}%")
                  ->orWhere('customer_name', 'like', "%{$s}%")
                  ->orWhere('customer_phone', 'like', "%{$s}%")
                  ->orWhere('customer_address', 'like', "%{$s}%");
            });
        }

        // Per page limit
        $perPage = in_array($request->per_page, [5, 10, 25, 50, 100]) ? (int)$request->per_page : 10;

        $orders = $query->paginate($perPage);
        $totalPaid = Order::where('payment_status', 'paid')->sum('total_amount');
        $countPaid = Order::where('payment_status', 'paid')->count();
        $countPending = Order::where('payment_status', 'pending')->count();

        // Hitungan per status untuk tabs Transaksi
        $countBelumBayar = Order::where('payment_status', 'pending')->count();
        $countKemas = Order::where('payment_status', 'paid')
            ->where(function($q) {
                $q->where('order_status', 'pengemasan')
                  ->orWhere('order_status', 'menunggu_konfirmasi')
                  ->orWhereNull('order_status');
            })->count();
        $countAntar = Order::where('payment_status', 'paid')->where('order_status', 'pengantaran')->count();
        $countSelesai = Order::where('payment_status', 'paid')->where('order_status', 'selesai')->count();

        return view('admin.orders', compact(
            'orders', 'totalPaid', 'countPaid', 'countPending',
            'countBelumBayar', 'countKemas', 'countAntar', 'countSelesai'
        ));
    }

    /**
     * Update manual status pembayaran & pemrosesan barang (pengemasan, pengantaran, selesai) dari admin
     */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($request->has('payment_status')) {
            $order->payment_status = $request->input('payment_status');
            if ($order->payment_status === 'paid') {
                if (!$order->paid_at) {
                    $order->paid_at = now();
                }
                if (!$order->order_status || $order->order_status === 'menunggu_konfirmasi') {
                    $order->order_status = 'pengemasan';
                }
            }
        }

        if ($request->has('order_status')) {
            $newOrderStatus = $request->input('order_status');
            if (in_array($newOrderStatus, ['pengemasan', 'pengantaran', 'selesai'], true) && $order->payment_status !== 'paid') {
                return redirect()->back()->withErrors([
                    'order_status' => "Pesanan {$order->order_number} belum lunas! Tandai pembayaran sebagai Lunas terlebih dahulu sebelum mengubah status ke " . ucfirst($newOrderStatus) . '.',
                ]);
            }
            $order->order_status = $newOrderStatus;
        }

        $order->save();

        return redirect()->back()->with('success', "Status pesanan {$order->order_number} berhasil diperbarui!");
    }

    /**
     * Polling notifikasi pesanan baru secara real-time
     */
    public function getNotifications(Request $request)
    {
        // Pesanan baru dalam 24 jam terakhir atau yang statusnya pending/pengemasan
        $recentOrders = Order::orderBy('created_at', 'desc')->take(5)->get();

        $unreadCount = Order::where('created_at', '>=', now()->subHours(24))
            ->whereIn('order_status', ['menunggu_konfirmasi', 'pengemasan', null])
            ->count();

        $data = $recentOrders->map(function ($order) {
            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name ?? 'Pelanggan',
                'total_amount' => 'Rp ' . number_format($order->total_amount, 0, ',', '.'),
                'payment_status' => $order->payment_status,
                'order_status' => $order->order_status ?? 'menunggu_konfirmasi',
                'created_at' => $order->created_at ? $order->created_at->diffForHumans() : '-',
            ];
        });

        return response()->json([
            'unread_count' => $unreadCount,
            'orders' => $data,
        ]);
    }

    /**
     * Hapus data pesanan dari database
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $orderNumber = $order->order_number;
        $order->delete();

        return redirect()->back()->with('success', "Pesanan {$orderNumber} berhasil dihapus!");
    }
}
