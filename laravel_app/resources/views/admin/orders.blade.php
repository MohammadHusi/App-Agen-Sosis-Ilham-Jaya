<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="{{ asset('images/tab/Ilham%20Jaya%20Frozen%20Food.png') }}">
  <title>Pesanan - Ilham Jaya Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    .font-mono { font-family: 'JetBrains Mono', monospace; }
  </style>
</head>
<body class="bg-[#f7f9fb] text-slate-800 antialiased min-h-screen">

<!-- Backdrop Mobile -->
<div id="sidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity"></div>

<!-- Sidebar Admin -->
<aside id="mainSidebar" class="fixed top-0 bottom-0 left-0 w-64 bg-white border-r border-slate-200 z-50 flex flex-col transition-transform duration-300 -translate-x-full lg:translate-x-0">
@include('admin.sidebar')
</aside>

<!-- Top Fixed Bar -->
<header class="fixed top-0 right-0 left-0 lg:left-64 h-16 bg-white/95 backdrop-blur-md border-b border-slate-200/80 z-30 px-4 sm:px-8 flex items-center justify-between">
  <div class="flex items-center gap-3">
    <button onclick="toggleSidebar()" class="lg:hidden p-2 -ml-2 text-slate-600 hover:bg-slate-100 rounded-xl">
      <span class="material-symbols-outlined text-2xl">menu</span>
    </button>
  </div>

  <div class="flex items-center gap-3">
    @include('admin.navbar-right')
  </div>
</header>

<!-- Main Admin Content -->
<main class="pl-0 lg:pl-64 pt-16 min-h-screen bg-[#f7f9fb] flex flex-col justify-between">
  <div class="max-w-7xl mx-auto p-4 sm:p-6 w-full space-y-6 flex-1">

    <!-- Header Page Title & Breadcrumb -->
    <div>
      <nav class="flex items-center gap-1.5 text-xs text-slate-500 mb-2">
        <a href="/admin" class="hover:text-indigo-600 transition-colors flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px]">home</span>
          <span>Dashboard</span>
        </a>
        <span class="material-symbols-outlined text-[14px] text-slate-400">chevron_right</span>
        <span class="text-indigo-600 font-semibold">Pesanan</span>
      </nav>
      <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Pesanan
          </h1>
        </div>
      </div>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl flex items-center justify-between text-xs sm:text-sm font-semibold shadow-xs">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-emerald-600 text-[20px]">check_circle</span>
        <span>{{ session('success') }}</span>
      </div>
      <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 p-1 rounded-lg">
        <span class="material-symbols-outlined text-[18px]">close</span>
      </button>
    </div>
    @endif

    @if($errors->any())
    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl flex items-center justify-between text-xs sm:text-sm font-semibold shadow-xs">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-rose-600 text-[20px]">error</span>
        <span>{{ $errors->first() }}</span>
      </div>
      <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-800 p-1 rounded-lg">
        <span class="material-symbols-outlined text-[18px]">close</span>
      </button>
    </div>
    @endif

    <!-- Section Transaksi: Segmented Pills Modern (Identik dengan Pengaturan Pelanggan) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 sm:p-5 shadow-xs space-y-3">
      <!-- Judul Bagian Transaksi -->
      <div class="flex items-center justify-between px-0.5">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-[20px] text-indigo-600">receipt_long</span>
          <h2 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">Transaksi</h2>
        </div>
        <span class="text-[11px] text-slate-400 font-medium">Status Pesanan</span>
      </div>

      <!-- Segmented Pills Container -->
      <div class="flex items-center gap-1.5 p-1 bg-slate-100/90 rounded-2xl overflow-x-auto no-scrollbar">
        @php
          $currentTab = request('tab', '');
          $baseParams = request()->except('tab', 'page');
        @endphp

        <!-- Tab: Semua -->
        <a href="{{ route('admin.orders.index', array_merge($baseParams, [])) }}" class="flex-1 py-2 px-3 text-xs rounded-xl transition-all flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer {{ empty($currentTab) ? 'font-extrabold bg-white text-indigo-600 shadow-sm' : 'font-semibold text-slate-600 hover:text-slate-900' }}">
          <span class="material-symbols-outlined text-[17px]">dataset</span>
          <span>Semua</span>
          <span class="px-1.5 py-0.2 bg-slate-200/80 text-slate-700 text-[10px] rounded-full font-mono font-bold">{{ $orders->total() }}</span>
        </a>

        <!-- Tab 1: Belum Bayar -->
        <a href="{{ route('admin.orders.index', array_merge($baseParams, ['tab' => 'belum_bayar'])) }}" class="subtab-pill flex-1 py-2 px-3 text-xs rounded-xl transition-all flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer {{ $currentTab === 'belum_bayar' ? 'font-extrabold bg-white text-indigo-600 shadow-sm' : 'font-semibold text-slate-600 hover:text-slate-900' }}">
          <span class="material-symbols-outlined text-[17px] text-amber-500">pending_actions</span>
          <span>Belum Bayar</span>
          @if(($countBelumBayar ?? 0) > 0)
          <span class="px-1.5 py-0.2 bg-amber-100 text-amber-800 text-[10px] rounded-full font-mono font-bold">{{ $countBelumBayar }}</span>
          @endif
        </a>

        <!-- Tab 2: Pengemasan -->
        <a href="{{ route('admin.orders.index', array_merge($baseParams, ['tab' => 'pengemasan'])) }}" class="subtab-pill flex-1 py-2 px-3 text-xs rounded-xl transition-all flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer {{ $currentTab === 'pengemasan' ? 'font-extrabold bg-white text-indigo-600 shadow-sm' : 'font-semibold text-slate-600 hover:text-slate-900' }}">
          <span class="material-symbols-outlined text-[17px] text-orange-500">inventory_2</span>
          <span>Pengemasan</span>
          @if(($countKemas ?? 0) > 0)
          <span class="px-1.5 py-0.2 bg-amber-100 text-amber-800 text-[10px] rounded-full font-mono font-bold">{{ $countKemas }}</span>
          @endif
        </a>

        <!-- Tab 3: Pengantaran -->
        <a href="{{ route('admin.orders.index', array_merge($baseParams, ['tab' => 'pengantaran'])) }}" class="subtab-pill flex-1 py-2 px-3 text-xs rounded-xl transition-all flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer {{ $currentTab === 'pengantaran' ? 'font-extrabold bg-white text-indigo-600 shadow-sm' : 'font-semibold text-slate-600 hover:text-slate-900' }}">
          <span class="material-symbols-outlined text-[17px] text-blue-500">local_shipping</span>
          <span>Pengantaran</span>
          @if(($countAntar ?? 0) > 0)
          <span class="px-1.5 py-0.2 bg-blue-100 text-blue-800 text-[10px] rounded-full font-mono font-bold">{{ $countAntar }}</span>
          @endif
        </a>

        <!-- Tab 4: Selesai -->
        <a href="{{ route('admin.orders.index', array_merge($baseParams, ['tab' => 'selesai'])) }}" class="subtab-pill flex-1 py-2 px-3 text-xs rounded-xl transition-all flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer {{ $currentTab === 'selesai' ? 'font-extrabold bg-white text-indigo-600 shadow-sm' : 'font-semibold text-slate-600 hover:text-slate-900' }}">
          <span class="material-symbols-outlined text-[17px] text-emerald-500">check_circle</span>
          <span>Selesai</span>
          @if(($countSelesai ?? 0) > 0)
          <span class="px-1.5 py-0.2 bg-emerald-100 text-emerald-800 text-[10px] rounded-full font-mono font-bold">{{ $countSelesai }}</span>
          @endif
        </a>
      </div>
    </div>

    <!-- Orders Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
      <!-- Table Toolbar (Tampilkan Data & Filter/Cari) -->
      <div class="p-3.5 sm:p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
        <!-- Tampilkan Data Selector -->
        <form action="/admin/pesanan" method="GET" id="perPageOrdersForm" class="flex items-center gap-2 text-xs text-slate-500">
          @if(request('search'))
            <input type="hidden" name="search" value="{{ request('search') }}">
          @endif
          @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
          @endif
          @if(request('tab'))
            <input type="hidden" name="tab" value="{{ request('tab') }}">
          @endif
          <span>Tampilkan</span>
          <select name="per_page" onchange="document.getElementById('perPageOrdersForm').submit()" class="pl-2.5 pr-8 py-1 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all cursor-pointer">
            <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
            <option value="10" {{ (request('per_page', 10) == 10) ? 'selected' : '' }}>10</option>
            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
          </select>
          <span>data</span>
        </form>

        <!-- Search & Status Filter Form -->
        <form action="/admin/pesanan" method="GET" class="flex items-center gap-2 flex-wrap">
          @if(request('per_page'))
            <input type="hidden" name="per_page" value="{{ request('per_page') }}">
          @endif
          @if(request('tab'))
            <input type="hidden" name="tab" value="{{ request('tab') }}">
          @endif
          <select name="status" onchange="this.form.submit()" class="pl-2.5 pr-8 py-1.5 text-xs font-medium text-slate-700 bg-slate-50/60 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all cursor-pointer">
            <option value="">Semua Status</option>
            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>🟢 Lunas</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>🟡 Pending</option>
            <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>⚪ Expired</option>
            <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>🔴 Batal</option>
          </select>

          <div class="relative w-full sm:w-64">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Order, Nama, WA..." class="w-full pl-9 pr-8 py-1.5 text-xs rounded-xl border border-slate-200 bg-slate-50/60 placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all">
            @if(request('search'))
            <a href="/admin/pesanan{{ request('per_page') ? '?per_page=' . request('per_page') : '' }}{{ request('status') ? (request('per_page') ? '&' : '?') . 'status=' . request('status') : '' }}" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
              <span class="material-symbols-outlined text-[16px]">close</span>
            </a>
            @endif
          </div>
          <button type="submit" class="px-3.5 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl transition-all active:scale-95">
            Cari
          </button>
        </form>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[11px]">
              <th class="py-3 px-4">No. Order &amp; Waktu</th>
              <th class="py-3 px-4">Pelanggan</th>
              <th class="py-3 px-4">Pengiriman &amp; Alamat</th>
              <th class="py-3 px-4">Item Pesanan</th>
              <th class="py-3 px-4">Total</th>
              <th class="py-3 px-4">Metode Bayar</th>
              <th class="py-3 px-4">Status Bayar</th>
              <th class="py-3 px-4">Status Pengiriman</th>
              <th class="py-3 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($orders as $o)
            <tr class="hover:bg-slate-50/70 transition-colors">
              <td class="py-3.5 px-4 whitespace-nowrap">
                <div class="font-mono font-bold text-slate-900">{{ $o->order_number }}</div>
                <div class="text-[11px] text-slate-400">{{ $o->created_at->format('d M Y, H:i') }} WIB</div>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap">
                <div class="font-bold text-slate-800">{{ $o->customer_name }}</div>
                <div class="text-[11px] text-slate-500 flex items-center gap-1 font-mono mt-0.5">
                  <span class="material-symbols-outlined text-[13px] text-emerald-500">call</span>
                  <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $o->customer_phone) }}" target="_blank" class="hover:underline text-indigo-600">
                    {{ $o->customer_phone }}
                  </a>
                </div>
              </td>
              <td class="py-3.5 px-4 min-w-[210px] max-w-[300px] whitespace-normal">
                @if($o->delivery_method === 'courier')
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-[10px]">
                    🛵 Kurir COD
                  </span>
                  @if($o->customer_address)
                    <p class="text-[11px] text-slate-700 mt-1.5 leading-relaxed break-words">
                      {{ $o->customer_address }}
                    </p>
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($o->customer_address) }}" target="_blank" class="inline-flex items-center gap-1 text-[10px] font-bold text-indigo-600 hover:text-indigo-800 hover:underline mt-1">
                      <span class="material-symbols-outlined text-[13px]">location_on</span>
                      <span>Cek Lokasi di Maps</span>
                    </a>
                  @else
                    <p class="text-[11px] text-slate-400 italic mt-1">Alamat belum diisi</p>
                  @endif
                @else
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold text-[10px]">
                    🏪 Ambil di Toko
                  </span>
                @endif
              </td>
              <td class="py-3.5 px-4 max-w-xs">
                @if(!empty($o->items) && is_array($o->items))
                  <div class="space-y-0.5">
                    @foreach($o->items as $item)
                      @if(!empty($item['is_shipping']))
                        <div class="text-[11px] text-indigo-700 font-semibold truncate">
                          🚚 {{ $item['name'] ?? 'Ongkir' }}: {{ ($item['price'] ?? 0) > 0 ? 'Rp ' . number_format($item['price'], 0, ',', '.') : 'Gratis' }}
                        </div>
                      @else
                        <div class="text-[11px] text-slate-700 truncate">
                          <span class="font-bold">{{ $item['qty'] ?? 1 }}x</span> {{ $item['name'] ?? 'Produk' }}
                        </div>
                      @endif
                    @endforeach
                  </div>
                @else
                  <span class="text-slate-400 italic">-</span>
                @endif
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap">
                <div class="font-mono font-bold text-slate-900 text-sm">
                  Rp {{ number_format($o->total_amount, 0, ',', '.') }}
                </div>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 font-mono font-bold text-[11px] text-slate-700 uppercase">
                  <span class="material-symbols-outlined text-[14px]">credit_card</span>
                  {{ $o->payment_type ?? 'midtrans' }}
                </span>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap">
                @if($o->payment_status === 'paid')
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    LUNAS
                  </span>
                @elseif($o->payment_status === 'pending')
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                    PENDING
                  </span>
                @elseif($o->payment_status === 'expired')
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-300">
                    EXPIRED
                  </span>
                @else
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-300">
                    {{ strtoupper($o->payment_status) }}
                  </span>
                @endif
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap">
                <form action="/admin/pesanan/{{ $o->id }}/status" method="POST" class="m-0">
                  @csrf
                  @method('PUT')
                  @php
                    $isPaid = $o->payment_status === 'paid';
                    $currentOrderStatus = $o->order_status ?? 'menunggu_konfirmasi';
                  @endphp
                  <select name="order_status" data-prev="{{ $currentOrderStatus }}" onchange="handleOrderStatusChange(this, {{ $isPaid ? 'true' : 'false' }}, '{{ $o->order_number }}')" class="py-1 px-2.5 text-xs font-semibold rounded-lg border border-slate-200 cursor-pointer transition-all {{ $currentOrderStatus === 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : ($currentOrderStatus === 'pengantaran' ? 'bg-indigo-50 text-indigo-700 border-indigo-300' : ($currentOrderStatus === 'pengemasan' ? 'bg-amber-50 text-amber-700 border-amber-300' : 'bg-slate-50 text-slate-600 border-slate-200')) }}">
                    <option value="menunggu_konfirmasi" {{ $currentOrderStatus === 'menunggu_konfirmasi' ? 'selected' : '' }}>⏳ Menunggu</option>
                    <option value="pengemasan" {{ $currentOrderStatus === 'pengemasan' ? 'selected' : '' }}>📦 Pengemasan</option>
                    <option value="pengantaran" {{ $currentOrderStatus === 'pengantaran' ? 'selected' : '' }}>🚚 Pengantaran</option>
                    <option value="selesai" {{ $currentOrderStatus === 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                  </select>
                </form>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap text-right">
                <div class="flex items-center justify-end gap-1.5">
                  @if($o->payment_status !== 'paid')
                  <button type="button" onclick="openMarkPaidModal('{{ $o->id }}', '{{ $o->order_number }}')" title="Tandai Sudah Lunas" class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 border border-emerald-200 flex items-center justify-center cursor-pointer transition-colors">
                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                  </button>
                  @endif
                  @php
                    $waText = $o->delivery_method === 'courier' && $o->customer_address
                      ? "Halo {$o->customer_name}, pesanan Anda dengan No {$o->order_number} di Ilham Jaya sedang kami siapkan untuk dikirim ke: {$o->customer_address}."
                      : "Halo {$o->customer_name}, pesanan Anda dengan No {$o->order_number} di Ilham Jaya sedang kami siapkan.";
                  @endphp
                  <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $o->customer_phone) }}?text={{ rawurlencode($waText) }}" target="_blank" title="Kirim WA ke Pelanggan" class="p-1.5 rounded-lg bg-emerald-500 text-white hover:bg-emerald-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[16px]">chat</span>
                  </a>

                  <!-- Tombol Hapus Pesanan (Custom Modal Pop-up) -->
                  <button type="button" onclick="openDeleteOrderModal('{{ $o->id }}', '{{ $o->order_number }}')" title="Hapus Pesanan" class="p-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 hover:text-rose-700 border border-rose-200 flex items-center justify-center cursor-pointer transition-colors">
                    <span class="material-symbols-outlined text-[16px]">delete</span>
                  </button>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="9" class="py-12 text-center text-slate-400">
                <span class="material-symbols-outlined text-4xl block text-slate-300 mb-2">inbox</span>
                <p class="font-bold text-slate-600">Belum Ada Transaksi</p>
                <p class="text-xs text-slate-400 mt-1">Transaksi checkout dari katalog pelanggan akan tercatat otomatis di sini.</p>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($orders->hasPages())
      <div class="p-4 border-t border-slate-200">
        {{ $orders->withQueryString()->links() }}
      </div>
      @endif
    </div>

  </div>
  @include('admin.footer')
</main>

<!-- Modal Konfirmasi Tandai Lunas & Ubah Status (Custom Modern Pop-up) -->
<div id="confirmPaidModal" onclick="if (event.target === this) closeConfirmPaidModal()" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300">
  <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-slate-100 transform scale-95 transition-all duration-300" id="confirmPaidModalBox">
    <div class="w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 mx-auto flex items-center justify-center mb-4 shadow-sm shadow-emerald-500/10">
      <span class="material-symbols-outlined text-[34px]">payments</span>
    </div>

    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-mono font-bold mb-2">
      <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
      <span id="confirmPaidOrderNumText">IJ-XXXXX</span>
    </div>

    <h3 id="confirmPaidModalTitle" class="text-base font-extrabold text-slate-900 tracking-tight">Konfirmasi Pembayaran Lunas</h3>
    <p id="confirmPaidModalDesc" class="text-xs text-slate-500 mt-2 leading-relaxed"></p>

    <form id="confirmPaidForm" method="POST" action="" class="hidden">
      @csrf
      @method('PUT')
      <input type="hidden" name="payment_status" value="paid">
    </form>

    <div class="mt-6 flex items-center gap-2.5">
      <button type="button" onclick="closeConfirmPaidModal()" class="flex-1 py-2.5 px-4 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 text-xs font-bold transition-all cursor-pointer">
        Batal
      </button>
      <button type="button" onclick="submitConfirmPaidModal()" class="flex-1 py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs font-bold shadow-md shadow-emerald-600/30 transition-all flex items-center justify-center gap-1.5 cursor-pointer">
        <span class="material-symbols-outlined text-[16px]">check_circle</span>
        <span id="confirmPaidSubmitText">Ya, Tandai Lunas</span>
      </button>
    </div>
  </div>
</div>

<!-- Modal Konfirmasi Hapus Pesanan (Custom Modern Pop-up) -->
<div id="deleteOrderModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300">
  <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-slate-100 transform scale-95 transition-all duration-300" id="deleteOrderModalBox">
    <!-- Icon Circle -->
    <div class="w-16 h-16 rounded-2xl bg-rose-50 border border-rose-100 text-rose-500 mx-auto flex items-center justify-center mb-4 shadow-sm shadow-rose-500/10">
      <span class="material-symbols-outlined text-[34px]">delete_forever</span>
    </div>

    <!-- Title & Subtitle -->
    <h3 class="text-base font-extrabold text-slate-900 tracking-tight">Hapus Pesanan</h3>
    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
      Apakah Anda yakin ingin menghapus pesanan <strong id="deleteOrderNumberText" class="font-mono text-slate-800 font-bold"></strong>? Tindakan ini tidak dapat dibatalkan.
    </p>

    <!-- Hidden Form -->
    <form id="deleteOrderForm" method="POST" action="" class="hidden">
      @csrf
      @method('DELETE')
    </form>

    <!-- Action Buttons -->
    <div class="mt-6 flex items-center gap-2.5">
      <button type="button" onclick="closeDeleteOrderModal()" class="flex-1 py-2.5 px-4 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 text-xs font-bold transition-all cursor-pointer">
        Batal
      </button>
      <button type="button" onclick="document.getElementById('deleteOrderForm').submit()" class="flex-1 py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 active:scale-95 text-white text-xs font-bold shadow-md shadow-rose-600/30 transition-all flex items-center justify-center gap-1.5 cursor-pointer">
        <span class="material-symbols-outlined text-[16px]">delete</span>
        <span>Ya, Hapus</span>
      </button>
    </div>
  </div>
</div>

<script>
  let pendingStatusSelect = null;
  let pendingPaidActionForm = null;

  function openConfirmPaidModal({ orderNumber, title, descHtml, submitText, targetForm }) {
    const modal = document.getElementById('confirmPaidModal');
    const box = document.getElementById('confirmPaidModalBox');
    const numEl = document.getElementById('confirmPaidOrderNumText');
    const titleEl = document.getElementById('confirmPaidModalTitle');
    const descEl = document.getElementById('confirmPaidModalDesc');
    const btnTextEl = document.getElementById('confirmPaidSubmitText');

    pendingPaidActionForm = targetForm;
    if (numEl) numEl.textContent = orderNumber;
    if (titleEl) titleEl.textContent = title;
    if (descEl) descEl.innerHTML = descHtml;
    if (btnTextEl) btnTextEl.textContent = submitText;

    if (modal && box) {
      modal.classList.remove('hidden');
      setTimeout(() => {
        modal.classList.remove('opacity-0');
        box.classList.remove('scale-95');
        box.classList.add('scale-100');
      }, 10);
    }
  }

  function closeConfirmPaidModal() {
    if (pendingStatusSelect) {
      pendingStatusSelect.value = pendingStatusSelect.getAttribute('data-prev') || 'menunggu_konfirmasi';
      pendingStatusSelect = null;
    }
    pendingPaidActionForm = null;

    const modal = document.getElementById('confirmPaidModal');
    const box = document.getElementById('confirmPaidModalBox');
    if (modal && box) {
      modal.classList.add('opacity-0');
      box.classList.remove('scale-100');
      box.classList.add('scale-95');
      setTimeout(() => {
        modal.classList.add('hidden');
      }, 250);
    }
  }

  function submitConfirmPaidModal() {
    if (!pendingPaidActionForm) return;

    if (pendingStatusSelect) {
      let paidInput = pendingPaidActionForm.querySelector('input[name="payment_status"]');
      if (!paidInput) {
        paidInput = document.createElement('input');
        paidInput.type = 'hidden';
        paidInput.name = 'payment_status';
        pendingPaidActionForm.appendChild(paidInput);
      }
      paidInput.value = 'paid';
      pendingStatusSelect = null;
    }

    const formToSubmit = pendingPaidActionForm;
    pendingPaidActionForm = null;
    formToSubmit.submit();
  }

  function openMarkPaidModal(orderId, orderNumber) {
    const form = document.getElementById('confirmPaidForm');
    if (form) form.action = '/admin/pesanan/' + orderId + '/status';
    pendingStatusSelect = null;

    openConfirmPaidModal({
      orderNumber,
      title: 'Tandai Sudah Lunas?',
      descHtml: `Pembayaran pesanan <strong class="font-mono text-slate-800">${orderNumber}</strong> akan diubah menjadi <strong class="text-emerald-700">LUNAS</strong>.`,
      submitText: 'Ya, Tandai Lunas',
      targetForm: form
    });
  }

  function handleOrderStatusChange(selectEl, isPaid, orderNumber) {
    const form = selectEl.form;
    const nextVal = selectEl.value;

    if (!isPaid && ['pengemasan', 'pengantaran', 'selesai'].includes(nextVal)) {
      const label = selectEl.options[selectEl.selectedIndex]?.text || nextVal;
      pendingStatusSelect = selectEl;

      openConfirmPaidModal({
        orderNumber,
        title: 'Tandai Lunas & Ubah Status?',
        descHtml: `Status pembayaran pesanan ini masih <strong class="text-amber-700">PENDING</strong>. Tandai sebagai <strong class="text-emerald-700">LUNAS</strong> sekaligus ubah ke <strong class="text-indigo-700">${label}</strong>?`,
        submitText: 'Ya, Lanjutkan',
        targetForm: form
      });
      return;
    }

    form.submit();
  }

  function toggleSidebar() {
    const sidebar = document.getElementById('mainSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    sidebar.classList.toggle('-translate-x-full');
    backdrop.classList.toggle('hidden');
  }

  function openDeleteOrderModal(orderId, orderNumber) {
    const modal = document.getElementById('deleteOrderModal');
    const box = document.getElementById('deleteOrderModalBox');
    const form = document.getElementById('deleteOrderForm');
    const textEl = document.getElementById('deleteOrderNumberText');

    if (form) form.action = '/admin/pesanan/' + orderId;
    if (textEl) textEl.textContent = orderNumber;

    if (modal && box) {
      modal.classList.remove('hidden');
      setTimeout(() => {
        modal.classList.remove('opacity-0');
        box.classList.remove('scale-95');
        box.classList.add('scale-100');
      }, 10);
    }
  }

  function closeDeleteOrderModal() {
    const modal = document.getElementById('deleteOrderModal');
    const box = document.getElementById('deleteOrderModalBox');
    if (modal && box) {
      modal.classList.add('opacity-0');
      box.classList.remove('scale-100');
      box.classList.add('scale-95');
      setTimeout(() => {
        modal.classList.add('hidden');
      }, 250);
    }
  }
</script>
</body>
</html>
