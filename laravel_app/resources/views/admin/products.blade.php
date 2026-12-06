<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<link rel="icon" type="image/png" href="{{ asset('images/tab/Ilham%20Jaya%20Frozen%20Food.png') }}">
<title>Kelola Produk - Ilham Jaya Admin</title>
<!-- Tailwind CSS v3 CDN -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          sans: ['Plus Jakarta Sans', 'sans-serif'],
          num: ['Inter', 'sans-serif']
        }
      }
    }
  }
</script>
</head>
<body class="bg-[#f7f9fb] text-[#191c1e] font-sans antialiased">

<!-- Mobile Sidebar Backdrop Overlay -->
<div id="sidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-30 hidden lg:hidden transition-opacity"></div>

<!-- Left Sidebar Navigation -->
<aside id="mainSidebar" class="fixed top-0 bottom-0 left-0 w-64 bg-white flex flex-col z-40 shadow-[1px_0_0_0_#e0e3e5] -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
@include('admin.sidebar')
</aside>

<!-- Top Fixed Header -->
<header class="fixed top-0 right-0 left-0 lg:left-64 h-16 bg-white z-30 flex items-center justify-between px-4 sm:px-8 border-b border-slate-200/80 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
  <div class="flex items-center gap-3">
    <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition-colors" type="button" aria-label="Menu">
      <span class="material-symbols-outlined text-[24px]">menu</span>
    </button>
  </div>

  <div class="flex items-center gap-3">
    @include('admin.navbar-right')
  </div>
</header>

<!-- Main Admin Content with proper top clearance -->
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
        <span class="text-indigo-600 font-semibold">Produk</span>
      </nav>
      <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Katalog &amp; Stok Produk
          </h1>
        </div>
        <div>
          <button onclick="openProductModal()" class="flex items-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition-all shadow-sm shadow-indigo-600/20 active:scale-95">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Produk</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Flash Notification Success -->
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between text-xs sm:text-sm font-semibold shadow-xs">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-emerald-600 text-[20px]">check_circle</span>
        <span>{{ session('success') }}</span>
      </div>
      <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">
        <span class="material-symbols-outlined text-[18px]">close</span>
      </button>
    </div>
    @endif

    <!-- Validation Errors -->
    @if($errors->any())
    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold shadow-xs">
      <div class="flex items-center gap-2 mb-1">
        <span class="material-symbols-outlined text-rose-600 text-[20px]">error</span>
        <span>Terjadi kesalahan input:</span>
      </div>
      <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-700 font-normal">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <!-- Filter & Table/Grid Toolbar Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <!-- Tampilkan Data Selector -->
      <form action="/admin/produk" method="GET" id="perPageProductForm" class="flex items-center gap-2 text-xs text-slate-500">
        @if(request('search'))
          <input type="hidden" name="search" value="{{ request('search') }}">
        @endif
        @if(request('category'))
          <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        <span>Tampilkan</span>
        <select name="per_page" onchange="document.getElementById('perPageProductForm').submit()" class="pl-2.5 pr-8 py-1 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all cursor-pointer">
          <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
          <option value="10" {{ (request('per_page', 10) == 10) ? 'selected' : '' }}>10</option>
          <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
          <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
        </select>
        <span>data</span>
      </form>

      <!-- Category Filter & Search Form -->
      <form action="/admin/produk" method="GET" class="flex items-center gap-2 flex-wrap">
        @if(request('per_page'))
          <input type="hidden" name="per_page" value="{{ request('per_page') }}">
        @endif
        <select name="category" onchange="this.form.submit()" class="pl-2.5 pr-8 py-1.5 text-xs font-medium text-slate-700 bg-slate-50/60 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all cursor-pointer">
          <option value="all">Semua Kategori</option>
          @foreach($categories as $cat)
          <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>

        <div class="relative w-full sm:w-64">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
          <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." class="w-full pl-9 pr-8 py-1.5 text-xs rounded-xl border border-slate-200 bg-slate-50/60 placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all">
          @if(request('search'))
          <a href="/admin/produk{{ request('per_page') ? '?per_page=' . request('per_page') : '' }}{{ request('category') ? (request('per_page') ? '&' : '?') . 'category=' . request('category') : '' }}" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
            <span class="material-symbols-outlined text-[16px]">close</span>
          </a>
          @endif
        </div>
        <button type="submit" class="px-3.5 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl transition-all active:scale-95">
          Cari
        </button>
      </form>
    </div>

    <!-- Products Grid Card / Table -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
      @forelse($products as $prod)
      <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col justify-between group hover:shadow-md transition-all">
        <!-- Top Image & Badges -->
        <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
          <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
          <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent pointer-events-none"></div>

          <!-- Badge Top Left -->
          <div class="absolute top-2.5 left-2.5 flex flex-col gap-1 z-10">
            @if($prod->highlight_badge)
            <span class="bg-amber-500 text-slate-950 text-[10px] font-bold px-2 py-0.5 rounded-md shadow-xs">
              {{ $prod->highlight_badge }}
            </span>
            @endif
          </div>

          <!-- Stock Badge Top Right -->
          <span class="absolute top-2.5 right-2.5 {{ $prod->stock_status == 'low' ? 'bg-amber-50 text-amber-700 border-amber-300' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }} border text-[10px] font-semibold px-2 py-0.5 rounded-md z-10 shadow-xs">
            {{ $prod->stock_badge }}
          </span>

          <!-- Active Switch Badge -->
          <div class="absolute bottom-2.5 left-2.5 z-10">
            @if($prod->is_active)
            <span class="bg-emerald-600 text-white text-[9px] font-bold px-1.5 py-0.5 rounded">Aktif di Katalog</span>
            @else
            <span class="bg-slate-600 text-white text-[9px] font-bold px-1.5 py-0.5 rounded">Disembunyikan</span>
            @endif
          </div>
        </div>

        <!-- Content Details -->
        <div class="p-4 flex-1 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between text-[11px] text-slate-400 font-semibold uppercase tracking-wider mb-1">
              <span>{{ $prod->category_name }}</span>
              <span class="text-slate-500 lowercase font-medium">{{ $prod->weight }}</span>
            </div>
            <h3 class="text-sm font-bold text-slate-900 line-clamp-1 group-hover:text-indigo-600 transition-colors">
              {{ $prod->name }}
            </h3>
            <div class="flex items-center gap-1.5 mt-1.5 text-xs">
              <span class="inline-flex items-center gap-1 text-[11px] font-semibold {{ $prod->stock_status == 'low' ? 'text-amber-600' : 'text-emerald-600' }}">
                <span class="material-symbols-outlined text-[13px] {{ $prod->stock_status == 'low' ? 'text-amber-500' : 'text-emerald-500' }}">inventory_2</span>
                <span>Stok: <strong class="font-bold text-slate-800">{{ $prod->stock_badge ?: 'Ready Stock' }}</strong></span>
              </span>
            </div>
          </div>

          <div class="mt-4 pt-3 border-t border-slate-100">
            @if($prod->regular_price && $prod->regular_price > $prod->promo_price)
            <div class="flex items-center gap-1.5 text-[11px] text-slate-400 leading-none mb-1 font-mono">
              <span class="line-through">Rp {{ number_format($prod->regular_price, 0, ',', '.') }}</span>
              <span class="text-[10px] font-bold text-rose-600 bg-rose-50 border border-rose-200 px-1 py-0.5 rounded leading-none">Promo</span>
            </div>
            @endif
            <div class="flex items-baseline gap-2">
              <span class="text-base font-extrabold text-slate-900 font-num">Rp {{ number_format($prod->promo_price, 0, ',', '.') }}</span>
            </div>
            @if($prod->wholesale_note)
            <p class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 rounded inline-block mt-1">
              {{ $prod->wholesale_note }}
            </p>
            @endif

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-1.5 mt-3 pt-2 border-t border-slate-100">
              <button onclick='editProduct(@json($prod))' class="p-1.5 rounded-lg text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="Edit Produk">
                <span class="material-symbols-outlined text-[18px]">edit</span>
              </button>
              <button type="button" onclick="openModalDeleteProduct('{{ $prod->id }}', '{{ addslashes($prod->name) }}')" class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Hapus Produk">
                <span class="material-symbols-outlined text-[18px]">delete</span>
              </button>
            </div>
          </div>
        </div>
      </div>
      @empty
      <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-12 text-center">
        <span class="material-symbols-outlined text-4xl text-slate-300">inventory_2</span>
        <h3 class="text-sm font-bold text-slate-700 mt-2">Belum ada produk</h3>
        <p class="text-xs text-slate-400 mt-1">Tambahkan produk baru untuk menampilkannya di katalog online.</p>
        <button onclick="openProductModal()" class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700">
          + Tambah Produk Sekarang
        </button>
      </div>
      @endforelse
    </div>

    @if($products->hasPages())
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
      {{ $products->withQueryString()->links() }}
    </div>
    @endif

  </div>
  @include('admin.footer')
</main>

<!-- Modal Add/Edit Product -->
<div id="productModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-3 sm:p-4">
  <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl relative my-auto flex flex-col max-h-[90vh] overflow-hidden border border-slate-200">
    
    <!-- Header Modal (Sticky Top) -->
    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4 bg-white shrink-0">
      <div>
        <h3 id="modalTitle" class="text-base font-bold text-slate-900 leading-tight">Tambah Produk Baru</h3>
        <p class="text-xs text-slate-500 mt-0.5">Isi data produk untuk katalog toko</p>
      </div>
      <button type="button" onclick="closeProductModal()" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-xl hover:bg-slate-100 transition-colors">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    <!-- Form Content (Scrollable Body) -->
    <form id="productForm" method="POST" action="/admin/produk" enctype="multipart/form-data" class="flex flex-col flex-1 overflow-hidden">
      @csrf
      <input type="hidden" name="_method" id="formMethod" value="POST">

      <div class="overflow-y-auto px-6 py-4 space-y-4 flex-1">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Nama Produk *</label>
          <input type="text" name="name" id="prodName" required placeholder="Contoh: Sosis Bakar Jumbo Sapi 1kg" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
        </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Produk *</label>
          <select name="category_slug" id="prodCategory" required class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
            @foreach($categories as $cat)
              <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Berat / Kemasan</label>
          <input type="text" name="weight" id="prodWeight" placeholder="1000 gram / Isi 20 Pcs" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
        </div>
      </div>

      <!-- Price & Promo Section -->
      <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-3.5">
        <!-- Input Harga Normal Utama -->
        <div>
          <label class="block text-xs font-bold text-slate-800 mb-1">
            Harga Normal (Rp) *
          </label>
          <input type="number" id="prodBasePrice" required placeholder="50000" min="0" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-bold text-slate-800 bg-white" oninput="syncPricesFromBase()">
          <span class="text-[10px] text-slate-400 mt-0.5 block">Harga patokan reguler sebelum diskon</span>
        </div>

        <!-- Toggle Status Promo -->
        <div class="flex items-center justify-between pt-2 border-t border-slate-200/70">
          <div>
            <span class="block text-xs font-bold text-slate-800">Status Promo / Diskon</span>
            <span class="text-[11px] text-slate-500">Aktifkan jika produk ini ingin dijual dengan harga promo coret.</span>
          </div>
          <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" name="is_promo" id="prodIsPromo" value="1" class="sr-only peer" onchange="togglePromoField(this.checked)">
            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-500"></div>
          </label>
        </div>

        <!-- Hidden input actual values to submit -->
        <input type="hidden" name="promo_price" id="prodPromoPrice">
        <input type="hidden" name="regular_price" id="prodRegularPrice">

        <!-- Panel Setting Promo Manual (Ditampilkan saat toggle Promo ON) -->
        <div id="promoDetailsWrapper" class="hidden p-3.5 bg-rose-50/70 border border-rose-200 rounded-xl space-y-3 transition-all">
          <div class="flex items-center justify-between text-xs font-bold text-rose-700">
            <span class="flex items-center gap-1.5">
              <span class="material-symbols-outlined text-sm">local_fire_department</span>
              <span>Atur Harga Promo Manual</span>
            </span>
            <span id="promoBadgeHint" class="text-[10px] bg-rose-100 text-rose-700 font-extrabold px-2 py-0.5 rounded-full">Promo: Rp 0</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-bold text-rose-800 mb-1">
                Harga Promo Jual (Rp) *
              </label>
              <input type="number" id="inputManualPromoPrice" placeholder="45000" min="0" class="w-full text-xs rounded-xl border border-rose-200 py-2.5 px-3 focus:ring-2 focus:ring-rose-500 focus:outline-none font-bold text-rose-700 bg-white" oninput="calculateDiscountFromPromoPrice()">
              <span class="text-[10px] text-rose-600 mt-0.5 block">Harga riil yang dibayar pembeli</span>
            </div>
            <div>
              <label class="block text-xs font-bold text-rose-800 mb-1">
                Atau Diskon Persen (%)
              </label>
              <div class="relative">
                <input type="number" id="inputPromoPercent" placeholder="10" min="1" max="99" class="w-full text-xs rounded-xl border border-rose-200 py-2.5 pl-3 pr-8 focus:ring-2 focus:ring-rose-500 focus:outline-none font-semibold text-rose-700 bg-white" oninput="calculatePromoPriceFromPercent()">
                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-rose-500">%</span>
              </div>
              <span class="text-[10px] text-rose-500 mt-0.5 block">Otomatis sinkron dengan harga promo</span>
            </div>
          </div>
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Grosir Warung</label>
        <input type="text" name="wholesale_note" id="prodWholesale" placeholder="Contoh: Grosir @Rp 42.000 (min 5)" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Badge Highlight</label>
          <input type="text" name="highlight_badge" id="prodHighlight" placeholder="Best Seller / Keju Gurih" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Badge Stok</label>
          <input type="text" name="stock_badge" id="prodStockBadge" placeholder="Ready 42 Pack / Stok Melimpah" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Foto / Gambar Produk</label>
        
        <!-- Tab selector: Upload File vs Input URL -->
        <div class="flex gap-2 mb-2 text-xs">
          <button type="button" id="tabUploadBtn" onclick="switchImageSource('upload')" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white font-bold transition-all">
            Upload File dari Komputer / HP
          </button>
          <button type="button" id="tabUrlBtn" onclick="switchImageSource('url')" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold transition-all">
            Gunakan URL Web
          </button>
        </div>

        <!-- Section 1: Upload File Langsung -->
        <div id="imageUploadSection" class="border-2 border-dashed border-slate-200 hover:border-indigo-400 rounded-2xl p-4 text-center transition-all bg-slate-50/50">
          <input type="file" name="image_file" id="prodImageFile" accept="image/*" class="hidden" onchange="previewSelectedImage(this)">
          <label for="prodImageFile" class="cursor-pointer flex flex-col items-center justify-center gap-1.5">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shadow-2xs">
              <span class="material-symbols-outlined text-[24px]">cloud_upload</span>
            </div>
            <span class="text-xs font-bold text-slate-700">Pilih Foto dari Galeri / File</span>
            <span class="text-[10px] text-slate-400">Format: JPG, PNG, WEBP (Maksimal 3MB)</span>
          </label>
          <div id="imagePreviewContainer" class="hidden mt-3 pt-3 border-t border-slate-200 flex items-center justify-center gap-3">
            <img id="imagePreview" src="" alt="Preview" class="w-16 h-16 object-cover rounded-xl border border-slate-200 shadow-2xs">
            <div class="text-left">
              <span id="imageFileName" class="text-xs font-bold text-slate-800 block truncate max-w-[200px]"></span>
              <button type="button" onclick="clearSelectedImage()" class="text-[11px] text-rose-600 font-bold hover:underline mt-0.5">Hapus Pilihan</button>
            </div>
          </div>
        </div>

        <!-- Section 2: Input URL Eksternal (Opsional) -->
        <div id="imageUrlSection" class="hidden">
          <input type="text" name="image_url" id="prodImageUrl" placeholder="https://images.unsplash.com/..." class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
          <p class="text-[10px] text-slate-400 mt-1">Masukkan URL langsung gambar online jika tidak ingin mengunggah file.</p>
        </div>
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampil (Sort Order)</label>
          <input type="number" name="sort_order" id="prodSortOrder" value="1" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
        </div>
        <div class="flex items-center gap-2 pt-6">
          <input type="checkbox" name="is_active" id="prodActive" value="1" checked class="w-4 h-4 text-indigo-600 rounded">
          <label for="prodActive" class="text-xs font-bold text-slate-700">Tampilkan di Katalog</label>
        </div>
      </div>
      </div>

      <!-- Footer Modal (Sticky Bottom) -->
      <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/80 flex items-center justify-end gap-2 shrink-0">
        <button type="button" onclick="closeProductModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
          Batal
        </button>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white text-xs font-bold shadow-sm shadow-indigo-600/20 transition-all flex items-center gap-1.5">
          <span class="material-symbols-outlined text-[16px]">save</span>
          <span>Simpan Produk</span>
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  function toggleSidebar() {
    const sidebar = document.getElementById('mainSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    sidebar.classList.toggle('-translate-x-full');
    backdrop.classList.toggle('hidden');
  }

  function switchImageSource(source) {
    const uploadSection = document.getElementById('imageUploadSection');
    const urlSection = document.getElementById('imageUrlSection');
    const tabUploadBtn = document.getElementById('tabUploadBtn');
    const tabUrlBtn = document.getElementById('tabUrlBtn');

    if (source === 'upload') {
      uploadSection.classList.remove('hidden');
      urlSection.classList.add('hidden');
      tabUploadBtn.classList.replace('bg-slate-100', 'bg-indigo-600');
      tabUploadBtn.classList.replace('text-slate-600', 'text-white');
      tabUrlBtn.classList.replace('bg-indigo-600', 'bg-slate-100');
      tabUrlBtn.classList.replace('text-white', 'text-slate-600');
    } else {
      uploadSection.classList.add('hidden');
      urlSection.classList.remove('hidden');
      tabUrlBtn.classList.replace('bg-slate-100', 'bg-indigo-600');
      tabUrlBtn.classList.replace('text-slate-600', 'text-white');
      tabUploadBtn.classList.replace('bg-indigo-600', 'bg-slate-100');
      tabUploadBtn.classList.replace('text-white', 'text-slate-600');
    }
  }

  function previewSelectedImage(input) {
    if (input.files && input.files[0]) {
      const file = input.files[0];
      const reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById('imagePreview').src = e.target.result;
        document.getElementById('imageFileName').innerText = file.name;
        document.getElementById('imagePreviewContainer').classList.remove('hidden');
      };
      reader.readAsDataURL(file);
    }
  }

  function clearSelectedImage() {
    const input = document.getElementById('prodImageFile');
    if (input) input.value = '';
    const previewContainer = document.getElementById('imagePreviewContainer');
    if (previewContainer) previewContainer.classList.add('hidden');
  }

  function togglePromoField(isPromo) {
    const isPromoCheckbox = document.getElementById('prodIsPromo');
    if (isPromoCheckbox) isPromoCheckbox.checked = isPromo;

    const promoWrapper = document.getElementById('promoDetailsWrapper');
    const inputManualPromo = document.getElementById('inputManualPromoPrice');

    if (isPromo) {
      if (promoWrapper) promoWrapper.classList.remove('hidden');
      if (inputManualPromo) inputManualPromo.setAttribute('required', 'required');
      // Jika harga promo manual masih kosong dan harga normal terisi, beri nilai default sama dengan normal
      const baseVal = parseFloat(document.getElementById('prodBasePrice').value) || 0;
      if (inputManualPromo && !inputManualPromo.value && baseVal > 0) {
        inputManualPromo.value = baseVal;
      }
      calculateDiscountFromPromoPrice();
    } else {
      if (promoWrapper) promoWrapper.classList.add('hidden');
      if (inputManualPromo) {
        inputManualPromo.removeAttribute('required');
        inputManualPromo.value = '';
      }
      const percentInput = document.getElementById('inputPromoPercent');
      if (percentInput) percentInput.value = '';
      syncPricesFromBase();
    }
  }

  function syncPricesFromBase() {
    const basePrice = parseFloat(document.getElementById('prodBasePrice').value) || 0;
    const isPromo = document.getElementById('prodIsPromo').checked;

    if (!isPromo) {
      // Jika TIDAK promo: promo_price = basePrice, regular_price = 0
      document.getElementById('prodPromoPrice').value = basePrice;
      document.getElementById('prodRegularPrice').value = 0;
    } else {
      // Jika promo: regular_price = basePrice, promo_price = inputManualPromoPrice
      document.getElementById('prodRegularPrice').value = basePrice;
      calculateDiscountFromPromoPrice();
    }
  }

  function calculateDiscountFromPromoPrice() {
    const basePrice = parseFloat(document.getElementById('prodBasePrice').value) || 0;
    const manualPromo = parseFloat(document.getElementById('inputManualPromoPrice').value) || 0;
    const percentInput = document.getElementById('inputPromoPercent');
    const hintBadge = document.getElementById('promoBadgeHint');

    // Update hidden field promo_price
    document.getElementById('prodPromoPrice').value = manualPromo;
    document.getElementById('prodRegularPrice').value = basePrice;

    if (basePrice > 0 && manualPromo > 0 && basePrice > manualPromo) {
      const discount = Math.round(((basePrice - manualPromo) / basePrice) * 100);
      const savings = basePrice - manualPromo;
      if (percentInput) percentInput.value = discount;
      if (hintBadge) {
        hintBadge.innerText = 'Promo: Rp ' + savings.toLocaleString('id-ID') + ' (-' + discount + '%)';
        hintBadge.className = 'text-[10px] bg-rose-100 text-rose-700 font-extrabold px-2 py-0.5 rounded-full';
      }
    } else {
      if (percentInput) percentInput.value = '';
      if (hintBadge) {
        if (manualPromo >= basePrice && basePrice > 0) {
          hintBadge.innerText = 'Harga promo harus lebih kecil dari harga normal';
          hintBadge.className = 'text-[10px] bg-amber-100 text-amber-700 font-bold px-2 py-0.5 rounded-full';
        } else {
          hintBadge.innerText = 'Promo: Rp 0';
          hintBadge.className = 'text-[10px] bg-rose-100 text-rose-700 font-extrabold px-2 py-0.5 rounded-full';
        }
      }
    }
  }

  function calculatePromoPriceFromPercent() {
    const basePrice = parseFloat(document.getElementById('prodBasePrice').value) || 0;
    const percentVal = parseFloat(document.getElementById('inputPromoPercent').value) || 0;
    const manualPromoInput = document.getElementById('inputManualPromoPrice');
    const hintBadge = document.getElementById('promoBadgeHint');

    if (basePrice > 0 && percentVal > 0 && percentVal < 100) {
      const promoPrice = Math.round(basePrice * (1 - (percentVal / 100)));
      const savings = basePrice - promoPrice;
      if (manualPromoInput) manualPromoInput.value = promoPrice;
      document.getElementById('prodPromoPrice').value = promoPrice;
      document.getElementById('prodRegularPrice').value = basePrice;
      if (hintBadge) {
        hintBadge.innerText = 'Promo: Rp ' + savings.toLocaleString('id-ID') + ' (-' + percentVal + '%)';
        hintBadge.className = 'text-[10px] bg-rose-100 text-rose-700 font-extrabold px-2 py-0.5 rounded-full';
      }
    } else if (percentVal <= 0) {
      if (manualPromoInput) manualPromoInput.value = basePrice;
      document.getElementById('prodPromoPrice').value = basePrice;
      document.getElementById('prodRegularPrice').value = basePrice;
      if (hintBadge) {
        hintBadge.innerText = 'Promo: Rp 0';
        hintBadge.className = 'text-[10px] bg-rose-100 text-rose-700 font-extrabold px-2 py-0.5 rounded-full';
      }
    }
  }

  function openProductModal() {
    document.getElementById('productForm').action = '/admin/produk';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('modalTitle').innerText = 'Tambah Produk Baru';
    document.getElementById('prodName').value = '';
    document.getElementById('prodWeight').value = '1000 gram';
    
    // Reset harga
    document.getElementById('prodBasePrice').value = '';
    document.getElementById('prodPromoPrice').value = '';
    document.getElementById('prodRegularPrice').value = '';
    document.getElementById('inputManualPromoPrice').value = '';
    document.getElementById('inputPromoPercent').value = '';
    togglePromoField(false);

    document.getElementById('prodWholesale').value = '';
    document.getElementById('prodHighlight').value = '';
    document.getElementById('prodStockBadge').value = 'Ready Stock';
    document.getElementById('prodImageUrl').value = '';
    clearSelectedImage();
    switchImageSource('upload');
    document.getElementById('prodSortOrder').value = '1';
    document.getElementById('prodActive').checked = true;
    document.getElementById('productModal').classList.remove('hidden');
  }

  function editProduct(prod) {
    document.getElementById('productForm').action = '/admin/produk/' + prod.id;
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('modalTitle').innerText = 'Edit Produk: ' + prod.name;
    document.getElementById('prodName').value = prod.name;
    document.getElementById('prodCategory').value = prod.category_slug;
    document.getElementById('prodWeight').value = prod.weight || '';

    // Cek apakah produk ini berstatus promo (regular_price terisi & lebih besar dari promo_price)
    const hasPromo = Boolean(prod.regular_price && Number(prod.regular_price) > Number(prod.promo_price));
    
    if (hasPromo) {
      document.getElementById('prodBasePrice').value = prod.regular_price;
      document.getElementById('inputManualPromoPrice').value = prod.promo_price;
      document.getElementById('prodPromoPrice').value = prod.promo_price;
      document.getElementById('prodRegularPrice').value = prod.regular_price;
      togglePromoField(true);
      calculateDiscountFromPromoPrice();
    } else {
      document.getElementById('prodBasePrice').value = prod.promo_price || '';
      document.getElementById('prodPromoPrice').value = prod.promo_price || '';
      document.getElementById('prodRegularPrice').value = '';
      document.getElementById('inputManualPromoPrice').value = '';
      document.getElementById('inputPromoPercent').value = '';
      togglePromoField(false);
    }

    document.getElementById('prodWholesale').value = prod.wholesale_note || '';
    document.getElementById('prodHighlight').value = prod.highlight_badge || '';
    document.getElementById('prodStockBadge').value = prod.stock_badge || '';
    document.getElementById('prodImageUrl').value = prod.image_url || '';
    clearSelectedImage();
    if (prod.image_url) {
      document.getElementById('imagePreview').src = prod.image_url;
      document.getElementById('imageFileName').innerText = 'Foto Aktif Saat Ini';
      document.getElementById('imagePreviewContainer').classList.remove('hidden');
    }
    switchImageSource('upload');
    document.getElementById('prodSortOrder').value = prod.sort_order || 1;
    document.getElementById('prodActive').checked = Boolean(prod.is_active);
    document.getElementById('productModal').classList.remove('hidden');
  }

  function closeProductModal() {
    document.getElementById('productModal').classList.add('hidden');
  }

  function openModalDeleteProduct(id, name) {
    document.getElementById('deleteProductForm').action = '/admin/produk/' + id;
    document.getElementById('deleteProductName').textContent = '"' + name + '"';
    document.getElementById('modalDeleteProduct').classList.remove('hidden');
  }
  function closeModalDeleteProduct() {
    document.getElementById('modalDeleteProduct').classList.add('hidden');
  }
</script>

<!-- Modal Konfirmasi Hapus Produk -->
<div id="modalDeleteProduct" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl relative my-8 text-center animate-in fade-in zoom-in-95 duration-150">
    <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4 border border-rose-100 shadow-xs">
      <span class="material-symbols-outlined text-3xl">delete_forever</span>
    </div>
    
    <h3 class="text-lg font-extrabold text-slate-900">Hapus Produk?</h3>
    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
      Apakah Anda yakin ingin menghapus produk <span id="deleteProductName" class="font-bold text-slate-800"></span>? Produk ini tidak akan tampil lagi di katalog pembeli.
    </p>

    <div class="flex items-center justify-center gap-2.5 mt-6">
      <button type="button" onclick="closeModalDeleteProduct()" class="w-full py-2.5 px-4 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all">
        Batal
      </button>
      <form id="deleteProductForm" method="POST" class="w-full">
        @csrf
        @method('DELETE')
        <button type="submit" class="w-full py-2.5 px-4 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl shadow-xs transition-all active:scale-95">
          Ya, Hapus
        </button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
