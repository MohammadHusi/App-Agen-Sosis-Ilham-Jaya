<?php

use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Hash;

$customers = [
    [
        'name' => 'Cak Mad (Toko Berkah)',
        'email' => 'cakmad@tokoberkah.com',
        'phone' => '081234567891',
        'customer_type' => 'warung_mitra',
        'address' => 'Jl. Raya Billaan No. 14, Proppo',
        'role' => 'customer',
        'password' => Hash::make('password123'),
    ],
    [
        'name' => 'Warung Sosis Gerobak Billaan',
        'email' => 'gerobak.billaan@gmail.com',
        'phone' => '087812345678',
        'customer_type' => 'warung_mitra',
        'address' => 'Pertigaan Pasar Billaan, Kec. Proppo',
        'role' => 'customer',
        'password' => Hash::make('password123'),
    ],
    [
        'name' => 'Cafe Kopi & Sosis Senja Pamekasan',
        'email' => 'senja.pmk@cafe.id',
        'phone' => '082198765432',
        'customer_type' => 'cafe',
        'address' => 'Jl. Trunojoyo No. 88, Pamekasan Kota',
        'role' => 'customer',
        'password' => Hash::make('password123'),
    ],
    [
        'name' => 'Ibu Siti Khodijah',
        'email' => 'siti.khodijah@gmail.com',
        'phone' => '085233445566',
        'customer_type' => 'eceran',
        'address' => 'Dusun Karang Anyar, Desa Billaan',
        'role' => 'customer',
        'password' => Hash::make('password123'),
    ],
    [
        'name' => 'Cak Rasyid (Sosis Bakar Keliling)',
        'email' => 'cak.rasyid@gmail.com',
        'phone' => '081987654321',
        'customer_type' => 'warung_mitra',
        'address' => 'Kecamatan Camplong & Proppo Area',
        'role' => 'customer',
        'password' => Hash::make('password123'),
    ],
];

foreach ($customers as $c) {
    User::updateOrCreate(
        ['phone' => $c['phone']],
        $c
    );
}

if (Order::count() === 0) {
    Order::create([
        'order_number' => 'IJ-ORD-20261122-001',
        'customer_name' => 'Cak Mad (Toko Berkah)',
        'customer_phone' => '081234567891',
        'customer_address' => 'Jl. Raya Billaan No. 14, Proppo',
        'delivery_method' => 'courier',
        'items' => [
            ['name' => 'Sosis Bakar Jumbo Sapi 1kg', 'price' => 48000, 'qty' => 5],
            ['name' => 'Bratwurst Keju Leleh 500g', 'price' => 39500, 'qty' => 3]
        ],
        'total_amount' => 358500,
        'payment_status' => 'paid',
        'payment_method' => 'qris',
        'paid_at' => now(),
    ]);

    Order::create([
        'order_number' => 'IJ-ORD-20261122-002',
        'customer_name' => 'Cafe Kopi & Sosis Senja Pamekasan',
        'customer_phone' => '082198765432',
        'customer_address' => 'Jl. Trunojoyo No. 88, Pamekasan Kota',
        'delivery_method' => 'courier',
        'items' => [
            ['name' => 'French Fries Shoestring 2.5kg', 'price' => 52000, 'qty' => 4],
            ['name' => 'Crispy Chicken Nugget 500g', 'price' => 26000, 'qty' => 6]
        ],
        'total_amount' => 364000,
        'payment_status' => 'paid',
        'payment_method' => 'bca_va',
        'paid_at' => now(),
    ]);

    Order::create([
        'order_number' => 'IJ-ORD-20261122-003',
        'customer_name' => 'Ibu Siti Khodijah',
        'customer_phone' => '085233445566',
        'customer_address' => 'Dusun Karang Anyar, Desa Billaan',
        'delivery_method' => 'pickup',
        'items' => [
            ['name' => 'Sosis Bakar Jumbo Sapi 1kg', 'price' => 48000, 'qty' => 1]
        ],
        'total_amount' => 48000,
        'payment_status' => 'pending',
        'payment_method' => 'qris',
    ]);
}

echo "Seed Pelanggan & Pesanan Berhasil!";
