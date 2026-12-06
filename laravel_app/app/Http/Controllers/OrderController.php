<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class OrderController extends Controller
{
    /**
     * Konfigurasi SDK Midtrans
     */
    protected function setupMidtrans()
    {
        $serverKey = Setting::get('midtrans_server_key', 'SB-Mid-server-DemoKeyIlhamJaya2026');
        $isProduction = (bool) Setting::get('midtrans_is_production', false);

        $hasSandboxKey = str_starts_with($serverKey, 'SB-Mid-server-');
        $hasProductionKey = str_starts_with($serverKey, 'Mid-server-');

        if ($isProduction && $hasSandboxKey) {
            throw new \RuntimeException('Konfigurasi tidak valid: Mode Production aktif tetapi Server Key masih Sandbox.');
        }
        if (!$isProduction && $hasProductionKey) {
            throw new \RuntimeException('Konfigurasi tidak valid: Mode Sandbox aktif tetapi Server Key masih Production.');
        }

        Config::$serverKey = $serverKey;
        Config::$isProduction = $isProduction;
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Checkout dan buat token Midtrans Snap
     */
    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.qty' => 'required|integer|min:1',
            'customer_name' => 'nullable|string|max:100',
            'customer_phone' => 'nullable|string|max:30',
            'customer_address' => 'required_if:delivery_method,courier|nullable|string|max:255',
            'delivery_method' => 'nullable|in:pickup,courier',
        ], [
            'customer_address.required_if' => 'Alamat lengkap pengiriman wajib diisi jika memilih Diantar Kurir.',
        ]);

        $total = 0;
        $itemDetails = [];
        foreach ($validated['items'] as $item) {
            $price = (int) $item['price'];
            $qty = (int) $item['qty'];
            $total += ($price * $qty);
            $itemDetails[] = [
                'id' => Str::slug($item['name']),
                'price' => $price,
                'quantity' => $qty,
                'name' => mb_substr($item['name'], 0, 50),
            ];
        }

        $deliveryMethod = !empty($validated['delivery_method']) ? $validated['delivery_method'] : 'pickup';
        $orderNumber = 'IJ-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        $customerName = !empty($validated['customer_name']) ? $validated['customer_name'] : (Auth::user()->name ?? 'Pelanggan');
        $customerPhone = !empty($validated['customer_phone']) ? $validated['customer_phone'] : (Auth::user()->phone ?? '081234567890');
        $customerAddress = !empty($validated['customer_address'])
            ? trim($validated['customer_address'])
            : ($deliveryMethod === 'pickup' ? 'Ambil di Toko (Billaan, Proppo)' : (Auth::user()->address ?? 'Pamekasan, Madura'));

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => Auth::id(),
            'customer_name' => $customerName,
            'customer_phone' => $customerPhone,
            'customer_address' => $customerAddress,
            'delivery_method' => $deliveryMethod,
            'total_amount' => $total,
            'items' => $validated['items'],
            'payment_status' => 'pending',
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => $orderNumber,
                'gross_amount' => (int) $total,
            ],
            'customer_details' => [
                'first_name' => $customerName,
                'phone' => $customerPhone,
                'address' => $customerAddress,
            ],
            'item_details' => $itemDetails,
        ];

        try {
            $this->setupMidtrans();
            $snapToken = Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);

            return response()->json([
                'success' => true,
                'order_number' => $orderNumber,
                'snap_token' => $snapToken,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'order_number' => $orderNumber,
                'message' => 'Midtrans gagal membuat transaksi: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Webhook / Notifikasi Midtrans Callback
     */
    public function notification(Request $request)
    {
        $this->setupMidtrans();

        try {
            $notif = new \Midtrans\Notification();
            $transaction = $notif->transaction_status;
            $type = $notif->payment_type;
            $orderId = $notif->order_id;
            $fraud = $notif->fraud_status;

            $order = Order::where('order_number', $orderId)->first();
            if (!$order) {
                return response()->json(['message' => 'Order not found'], 404);
            }

            if ($transaction == 'capture') {
                if ($type == 'credit_card') {
                    if ($fraud == 'challenge') {
                        $order->payment_status = 'challenge';
                    } else {
                        $order->payment_status = 'paid';
                        $order->order_status = 'pengemasan';
                        $order->paid_at = now();
                    }
                }
            } else if ($transaction == 'settlement') {
                $order->payment_status = 'paid';
                $order->order_status = 'pengemasan';
                $order->paid_at = now();
            } else if ($transaction == 'pending') {
                $order->payment_status = 'pending';
            } else if ($transaction == 'deny') {
                $order->payment_status = 'failed';
            } else if ($transaction == 'expire') {
                $order->payment_status = 'expired';
            } else if ($transaction == 'cancel') {
                $order->payment_status = 'failed';
            }

            $order->payment_method = $type;
            $order->save();

            return response()->json(['message' => 'Payment status updated']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Dapatkan Snap Token untuk pesanan yang belum dibayar
     */
    public function getPaymentToken($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        if ($order->payment_status === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan ini sudah lunas.',
            ], 400);
        }

        // Jika snap_token sudah ada dan valid, kembalikan
        if (!empty($order->snap_token) && !str_starts_with($order->snap_token, 'demo_token_')) {
            return response()->json([
                'success' => true,
                'order_number' => $order->order_number,
                'snap_token' => $order->snap_token,
                'is_demo' => false,
            ]);
        }

        // Buat snap token baru melalui Midtrans

        $itemDetails = [];
        if (is_array($order->items)) {
            foreach ($order->items as $item) {
                $itemPrice = (int) ($item['price'] ?? 0);
                if ($itemPrice <= 0 && !empty($item['is_shipping'])) {
                    continue;
                }
                $itemDetails[] = [
                    'id' => !empty($item['is_shipping']) ? 'ongkir' : Str::slug($item['name'] ?? 'item'),
                    'price' => $itemPrice,
                    'quantity' => (int) ($item['qty'] ?? 1),
                    'name' => mb_substr($item['name'] ?? 'Produk', 0, 50),
                ];
            }
        }

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name ?? 'Pelanggan',
                'phone' => $order->customer_phone ?? '081234567890',
                'address' => $order->customer_address ?? 'Pamekasan, Madura',
            ],
            'item_details' => $itemDetails,
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);

            return response()->json([
                'success' => true,
                'order_number' => $order->order_number,
                'snap_token' => $snapToken,
                'is_demo' => false,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'order_number' => $order->order_number,
                'message' => 'Midtrans gagal membuat transaksi: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Update status setelah pembayaran demo / callback
     */
    public function completePayment(Request $request, $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        $order->update([
            'payment_status' => 'paid',
            'order_status' => 'pengemasan',
            'payment_method' => $request->input('payment_type', 'qris_midtrans'),
            'paid_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dikonfirmasi!',
            'order' => $order,
        ]);
    }
}
