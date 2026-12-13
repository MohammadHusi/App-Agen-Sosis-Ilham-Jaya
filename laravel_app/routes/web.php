<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\HeroBannerController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\CustomerAdminController;
use App\Models\Category;
use App\Models\Product;
use App\Models\HeroBanner;
use App\Models\Setting;

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminUserController;

// Katalog Belanja Online Utama (Root URL 'localhost:8011')
$katalogHandler = function () {
    $categories = Category::where('is_active', true)->orderBy('sort_order', 'asc')->get();
    $products = Product::where('is_active', true)->orderBy('sort_order', 'asc')->get();
    $banners = HeroBanner::where('is_active', true)->orderBy('sort_order', 'asc')->get();
    $settings = Setting::all()->pluck('value', 'key')->toArray();

    return view('katalog', compact('categories', 'products', 'banners', 'settings'));
};

Route::get('/', $katalogHandler)->name('home');
Route::get('/katalog', function () {
    return redirect('/');
})->name('katalog');

// Autentikasi Khusus Admin
Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::get('/register', [AdminAuthController::class, 'showRegisterForm'])->name('admin.register');
Route::post('/register', [AdminAuthController::class, 'register'])->name('admin.register.submit');
Route::get('/admin/login', function () {
    return redirect()->route('admin.login');
});
Route::get('/admin/register', function () {
    return redirect()->route('admin.register');
});
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Otentikasi & Pengaturan Akun Konsumen / Pembeli
Route::get('/katalog/pengaturan', [CustomerAuthController::class, 'showSettings'])->name('customer.settings');
Route::post('/katalog/login', [CustomerAuthController::class, 'login'])->name('customer.login');
Route::post('/katalog/register', [CustomerAuthController::class, 'register'])->name('customer.register');
Route::match(['get', 'post'], '/katalog/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');
Route::post('/katalog/profil', [CustomerAuthController::class, 'updateProfile'])->name('customer.profile.update');
Route::delete('/katalog/pesanan/{orderNumber}', [CustomerAuthController::class, 'destroyOrder'])->name('customer.order.destroy');

// Transaksi Checkout & Payment Gateway (Midtrans Snap)
Route::post('/katalog/checkout', [OrderController::class, 'checkout'])->name('checkout.process');
Route::get('/katalog/payment/token/{orderNumber}', [OrderController::class, 'getPaymentToken'])->name('payment.token');
Route::post('/katalog/payment/complete/{orderNumber}', [OrderController::class, 'completePayment'])->name('payment.complete');
Route::post('/midtrans/callback', [OrderController::class, 'notification'])->name('midtrans.callback');

// Panel Dashboard & Pengaturan Admin Toko (Diproteksi Middleware 'admin')
Route::middleware('admin')->prefix('admin')->group(function () {
    // Dashboard Admin Utama
    Route::get('/', function () {
        $products = Product::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        $categories = Category::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        $customers = \App\Models\User::where('role', 'customer')->orderBy('created_at', 'desc')->take(6)->get();
        $totalCustomers = \App\Models\User::where('role', 'customer')->count();
        $recentOrders = \App\Models\Order::orderBy('created_at', 'desc')->take(6)->get();

        // 4 Metrik Riil Toko
        $totalProductsCount = Product::where('is_active', true)->count();
        $totalOrdersCount = \App\Models\Order::count();
        $totalRevenuePaid = \App\Models\Order::where('payment_status', 'paid')->sum('total_amount');
        $ordersPendingCount = \App\Models\Order::where('payment_status', 'pending')->count();
        $ordersPaidCount = \App\Models\Order::where('payment_status', 'paid')->count();

        $dailyLabels = [];
        $dailyOrders = [];
        $dailyRevenue = [];
        $dailyPaidOrders = [];
        $dailyPendingOrders = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->startOfDay();
            $dailyLabels[] = $date->format('d M');
            $dailyOrders[] = \App\Models\Order::whereDate('created_at', $date)->count();
            $dailyRevenue[] = round(\App\Models\Order::whereDate('created_at', $date)
                ->where('payment_status', 'paid')
                ->sum('total_amount') / 1000, 1);
            $dailyPaidOrders[] = \App\Models\Order::whereDate('created_at', $date)->where('payment_status', 'paid')->count();
            $dailyPendingOrders[] = \App\Models\Order::whereDate('created_at', $date)->where('payment_status', 'pending')->count();
        }

        $orderStatusCounts = [
            'pending' => $ordersPendingCount,
            'pengemasan' => \App\Models\Order::where('payment_status', 'paid')->where(function ($q) {
                $q->where('order_status', 'pengemasan')
                  ->orWhere('order_status', 'menunggu_konfirmasi')
                  ->orWhereNull('order_status');
            })->count(),
            'pengantaran' => \App\Models\Order::where('payment_status', 'paid')->where('order_status', 'pengantaran')->count(),
            'selesai' => \App\Models\Order::where('payment_status', 'paid')->where('order_status', 'selesai')->count(),
        ];

        $totalAdminCount = \App\Models\User::where('role', 'admin')->count();
        $totalBannerCount = \App\Models\HeroBanner::count();
        $conversionRate = $totalCustomers > 0 ? round(($ordersPaidCount / $totalCustomers) * 100, 2) : 0;

        return view('welcome', compact(
            'products', 'categories', 'customers', 'totalCustomers', 'recentOrders',
            'totalProductsCount', 'totalOrdersCount', 'totalRevenuePaid',
            'ordersPendingCount', 'ordersPaidCount', 'dailyLabels', 'dailyOrders',
            'dailyRevenue', 'dailyPaidOrders', 'dailyPendingOrders', 'orderStatusCounts',
            'totalAdminCount', 'totalBannerCount', 'conversionRate'
        ));
    })->name('admin.dashboard');

    // 1. Kategori
    Route::get('/kategori', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::put('/kategori/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/kategori/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    // 2. Produk Beku Katalog
    Route::get('/produk', [ProductController::class, 'index'])->name('admin.products.index');
    Route::post('/produk', [ProductController::class, 'store'])->name('admin.products.store');
    Route::put('/produk/{id}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/produk/{id}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

    // 3. Banner Slider Promo
    Route::get('/banners', [HeroBannerController::class, 'index'])->name('admin.banners.index');
    Route::post('/banners', [HeroBannerController::class, 'store'])->name('admin.banners.store');
    Route::put('/banners/{id}', [HeroBannerController::class, 'update'])->name('admin.banners.update');
    Route::delete('/banners/{id}', [HeroBannerController::class, 'destroy'])->name('admin.banners.destroy');

    // 4. Riwayat Transaksi & Order
    Route::get('/pesanan', [OrderAdminController::class, 'index'])->name('admin.orders.index');
    Route::get('/pesanan/notifications', [OrderAdminController::class, 'getNotifications'])->name('admin.orders.notifications');
    Route::put('/pesanan/{id}/status', [OrderAdminController::class, 'updateStatus'])->name('admin.orders.updateStatus');
    Route::delete('/pesanan/{id}', [OrderAdminController::class, 'destroy'])->name('admin.orders.destroy');

    // 5. Data Pelanggan & Mitra Pembeli
    Route::get('/pelanggan', [CustomerAdminController::class, 'index'])->name('admin.customers.index');
    Route::post('/pelanggan', [CustomerAdminController::class, 'store'])->name('admin.customers.store');
    Route::put('/pelanggan/{id}', [CustomerAdminController::class, 'update'])->name('admin.customers.update');
    Route::delete('/pelanggan/{id}', [CustomerAdminController::class, 'destroy'])->name('admin.customers.destroy');

    // 6. Pengaturan Toko, Cold Chain & Payment Gateway (Midtrans)
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('admin.settings.index');
    Route::post('/pengaturan', [SettingController::class, 'update'])->name('admin.settings.update');

    // 7. Pengaturan Akun & Profil Administrator
    Route::get('/profil', [AdminAuthController::class, 'profile'])->name('admin.profile');
    Route::put('/profil', [AdminAuthController::class, 'updateProfile'])->name('admin.profile.update');

    // 8. Kelola Daftar Akun Administrator
    Route::get('/admins', [AdminUserController::class, 'index'])->name('admin.admins.index');
    Route::post('/admins', [AdminUserController::class, 'store'])->name('admin.admins.store');
    Route::put('/admins/{id}', [AdminUserController::class, 'update'])->name('admin.admins.update');
    Route::delete('/admins/{id}', [AdminUserController::class, 'destroy'])->name('admin.admins.destroy');
});
