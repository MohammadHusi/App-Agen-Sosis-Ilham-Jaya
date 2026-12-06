<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<link rel="icon" type="image/png" href="{{ asset('images/tab/Ilham%20Jaya%20Frozen%20Food.png') }}">
<title>Banner Promo - Ilham Jaya Admin</title>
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
        <span class="text-indigo-600 font-semibold">Banner Promo</span>
      </nav>
      <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Banner Promo
          </h1>
        </div>
        <div>
          <button onclick="openBannerModal()" class="flex items-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition-all shadow-sm shadow-indigo-600/20 active:scale-95">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Slide Banner</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Flash notification dikelola modal global admin/footer.blade.php -->

    @if($errors->any())
    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl flex items-center justify-between text-xs sm:text-sm font-semibold shadow-xs">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-rose-600 text-[20px]">error</span>
        <span>{{ $errors->first() }}</span>
      </div>
      <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900">
        <span class="material-symbols-outlined text-[18px]">close</span>
      </button>
    </div>
    @endif

    <!-- Toolbar Card (Tampilkan Data & Cari) -->
    <div class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <!-- Tampilkan Data Selector -->
      <form action="/admin/banners" method="GET" id="perPageBannerForm" class="flex items-center gap-2 text-xs text-slate-500">
        @if(request('search'))
          <input type="hidden" name="search" value="{{ request('search') }}">
        @endif
        <span>Tampilkan</span>
        <select name="per_page" onchange="document.getElementById('perPageBannerForm').submit()" class="pl-2.5 pr-8 py-1 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all cursor-pointer">
          <option value="4" {{ request('per_page') == 4 ? 'selected' : '' }}>4</option>
          <option value="6" {{ (request('per_page', 6) == 6) ? 'selected' : '' }}>6</option>
          <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
          <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
        </select>
        <span>data</span>
      </form>

      <!-- Compact Search Form -->
      <form action="/admin/banners" method="GET" class="flex items-center gap-2">
        @if(request('per_page'))
          <input type="hidden" name="per_page" value="{{ request('per_page') }}">
        @endif
        <div class="relative w-full sm:w-64">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
          <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul banner..." class="w-full pl-9 pr-8 py-1.5 text-xs rounded-xl border border-slate-200 bg-slate-50/60 placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all">
          @if(request('search'))
          <a href="/admin/banners{{ request('per_page') ? '?per_page=' . request('per_page') : '' }}" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
            <span class="material-symbols-outlined text-[16px]">close</span>
          </a>
          @endif
        </div>
        <button type="submit" class="px-3.5 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl transition-all active:scale-95">
          Cari
        </button>
      </form>
    </div>

    <!-- Banner Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      @forelse($banners as $banner)
      <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col justify-between group hover:shadow-md transition-all">
        <!-- Banner Preview Container -->
        <div class="relative h-56 bg-slate-950 overflow-hidden">
          <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
          <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/30 to-transparent pointer-events-none"></div>

          <!-- Top Badges -->
          @if($banner->tagline)
          <div class="absolute top-3 left-3 bg-slate-900/90 backdrop-blur-md border border-cyan-500/30 rounded-xl px-2.5 py-1 flex items-center gap-1.5 text-cyan-300 text-[11px] font-semibold">
            <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
            <span>{{ $banner->tagline }}</span>
          </div>
          @endif

          @if($banner->badge_top_right)
          <div class="absolute top-3 right-3 bg-gradient-to-r from-amber-500 to-orange-500 text-slate-950 rounded-xl px-2.5 py-1 text-[11px] font-bold shadow-md">
            {{ $banner->badge_top_right }}
          </div>
          @endif

          <!-- Bottom Card Overlay Preview -->
          <div class="absolute bottom-3 inset-x-3 bg-slate-900/95 backdrop-blur-md border border-slate-700/80 rounded-xl p-2.5 flex items-center justify-between">
            <div class="truncate pr-2">
              <div class="text-xs font-bold text-white flex items-center gap-1.5 truncate">
                @if($banner->badge_type)
                <span class="bg-indigo-600 text-white text-[9px] px-1.5 py-0.5 rounded font-semibold shrink-0">{{ $banner->badge_type }}</span>
                @endif
                <span class="truncate">{{ $banner->title }}</span>
              </div>
            </div>
            <div class="text-right shrink-0">
              <span class="text-xs font-bold text-amber-400 font-num">Rp {{ number_format($banner->price, 0, ',', '.') }}</span>
            </div>
          </div>
        </div>

        <!-- Banner Controls -->
        <div class="p-4 bg-white flex items-center justify-between border-t border-slate-100">
          <div class="flex items-center gap-2">
            <span class="text-[11px] font-mono bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-bold">Urutan: #{{ $banner->sort_order }}</span>
            @if($banner->is_active)
            <span class="text-[10px] bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 rounded font-semibold">Aktif</span>
            @else
            <span class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-semibold">Non-Aktif</span>
            @endif
          </div>

          <div class="flex items-center gap-1.5">
            <button onclick='editBanner(@json($banner))' class="p-1.5 rounded-lg text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="Edit Banner">
              <span class="material-symbols-outlined text-[18px]">edit</span>
            </button>
            <button type="button" onclick="openModalDeleteBanner('{{ $banner->id }}', '{{ addslashes($banner->title) }}')" class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Hapus Banner">
              <span class="material-symbols-outlined text-[18px]">delete</span>
            </button>
          </div>
        </div>
      </div>
      @empty
      <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-12 text-center">
        <span class="material-symbols-outlined text-4xl text-slate-300">view_carousel</span>
        <h3 class="text-sm font-bold text-slate-700 mt-2">Belum ada slide banner</h3>
        <p class="text-xs text-slate-400 mt-1">Tambahkan banner hero untuk mempercantik katalog online toko Anda.</p>
        <button onclick="openBannerModal()" class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700">
          + Tambah Banner Slide
        </button>
      </div>
      @endforelse
    </div>

    @if($banners->hasPages())
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
      {{ $banners->withQueryString()->links() }}
    </div>
    @endif

  </div>
  @include('admin.footer')
</main>

<!-- Modal Add/Edit Banner -->
<div id="bannerModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl relative my-8">
    <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
      <div>
        <h3 id="bannerModalTitle" class="text-base font-bold text-slate-900">Tambah Banner Slide Promo</h3>
        <p class="text-xs text-slate-500">Sesuaikan tampilan headline banner di katalog</p>
      </div>
      <button onclick="closeBannerModal()" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-xl hover:bg-slate-100">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    <form id="bannerForm" method="POST" action="/admin/banners" enctype="multipart/form-data" class="space-y-4">
      @csrf
      <input type="hidden" name="_method" id="bannerMethod" value="POST">

      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Judul Produk / Banner *</label>
        <input type="text" name="title" id="bannerTitle" required placeholder="Contoh: Sosis Bakar Jumbo Sapi 1kg" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Tagline Kiri Atas (Highlight)</label>
          <input type="text" name="tagline" id="bannerTagline" placeholder="100% Halal &amp; Higienis" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Badge Promo Kanan Atas</label>
          <input type="text" name="badge_top_right" id="bannerTopRight" placeholder="Diskon Grosir s/d 35%" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Badge Tipe Produk</label>
          <input type="text" name="badge_type" id="bannerBadgeType" placeholder="Best Seller / Premium" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Harga Beli Cepat (Rp) *</label>
          <input type="number" name="price" id="bannerPrice" required placeholder="48000" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-bold text-indigo-700">
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Gambar Banner *</label>

        <!-- Tab selector: Upload File vs Input URL -->
        <div class="flex gap-2 mb-2 text-xs">
          <button type="button" id="bannerTabUploadBtn" onclick="switchBannerImageSource('upload')" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white font-bold transition-all">
            Upload File dari Komputer / HP
          </button>
          <button type="button" id="bannerTabUrlBtn" onclick="switchBannerImageSource('url')" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold transition-all">
            Gunakan URL Web
          </button>
        </div>

        <!-- Section 1: Upload File Langsung -->
        <div id="bannerImageUploadSection" class="border-2 border-dashed border-slate-200 hover:border-indigo-400 rounded-2xl p-4 text-center transition-all bg-slate-50/50">
          <input type="file" name="image_file" id="bannerImageFile" accept="image/jpeg,image/png,image/jpg,image/webp,image/gif" class="hidden" onchange="previewBannerImage(this)">
          <label for="bannerImageFile" class="cursor-pointer flex flex-col items-center justify-center gap-1.5">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shadow-2xs">
              <span class="material-symbols-outlined text-[24px]">cloud_upload</span>
            </div>
            <span class="text-xs font-bold text-slate-700">Pilih Foto Banner dari Galeri / File</span>
            <span class="text-[10px] text-slate-400">Format: JPG, PNG, WEBP, GIF (Maksimal 3MB)</span>
          </label>
        </div>

        <!-- Section 2: Input URL Eksternal (Opsional) -->
        <div id="bannerImageUrlSection" class="hidden">
          <input type="text" name="image_url" id="bannerImageUrl" placeholder="https://... atau /images/banners/sosis-bakar.jpg" oninput="previewBannerUrl(this.value)" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
          <p class="text-[10px] text-slate-400 mt-1">Masukkan URL gambar atau path lokal jika tidak ingin mengunggah file baru.</p>
        </div>

        <!-- Preview Gambar Banner (Tampil untuk Upload maupun URL) -->
        <div id="bannerImagePreviewContainer" class="hidden mt-3 p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center gap-3">
          <img id="bannerImagePreview" src="" alt="Preview" class="w-20 h-14 object-cover rounded-lg border border-slate-200 shadow-2xs shrink-0">
          <div class="text-left min-w-0">
            <span id="bannerImageFileName" class="text-xs font-bold text-slate-800 block truncate max-w-[260px]"></span>
            <button type="button" id="bannerClearImageBtn" onclick="clearBannerSelectedImage()" class="text-[11px] text-rose-600 font-bold hover:underline mt-0.5">Hapus Pilihan</button>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Slide (Sort Order)</label>
          <input type="number" name="sort_order" id="bannerSortOrder" value="1" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
        </div>
        <div class="flex items-center gap-2 pt-6">
          <input type="checkbox" name="is_active" id="bannerActive" value="1" checked class="w-4 h-4 text-indigo-600 rounded">
          <label for="bannerActive" class="text-xs font-bold text-slate-700">Tampilkan Slide</label>
        </div>
      </div>

      <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
        <button type="button" onclick="closeBannerModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
          Batal
        </button>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm">
          Simpan Slide Banner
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

  function switchBannerImageSource(source) {
    const uploadSection = document.getElementById('bannerImageUploadSection');
    const urlSection = document.getElementById('bannerImageUrlSection');
    const tabUploadBtn = document.getElementById('bannerTabUploadBtn');
    const tabUrlBtn = document.getElementById('bannerTabUrlBtn');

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

  function previewBannerImage(input) {
    if (input.files && input.files[0]) {
      const file = input.files[0];
      const reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById('bannerImagePreview').src = e.target.result;
        document.getElementById('bannerImageFileName').innerText = file.name;
        document.getElementById('bannerImagePreviewContainer').classList.remove('hidden');
        document.getElementById('bannerClearImageBtn').classList.remove('hidden');
      };
      reader.readAsDataURL(file);
    }
  }

  function previewBannerUrl(url) {
    const container = document.getElementById('bannerImagePreviewContainer');
    const img = document.getElementById('bannerImagePreview');
    const nameEl = document.getElementById('bannerImageFileName');
    const input = document.getElementById('bannerImageFile');
    if (input && input.files && input.files.length > 0) return;

    if (url && url.trim() !== '') {
      img.src = url.trim();
      nameEl.innerText = 'Gambar dari URL / Saat Ini';
      document.getElementById('bannerClearImageBtn').classList.add('hidden');
      container.classList.remove('hidden');
    } else {
      container.classList.add('hidden');
      img.src = '';
    }
  }

  function clearBannerSelectedImage() {
    const input = document.getElementById('bannerImageFile');
    if (input) input.value = '';
    const existingUrl = document.getElementById('bannerImageUrl').value;
    if (existingUrl && existingUrl.trim() !== '') {
      previewBannerUrl(existingUrl);
    } else {
      document.getElementById('bannerImagePreviewContainer').classList.add('hidden');
      document.getElementById('bannerImagePreview').src = '';
    }
  }

  function openBannerModal() {
    document.getElementById('bannerForm').action = '/admin/banners';
    document.getElementById('bannerMethod').value = 'POST';
    document.getElementById('bannerModalTitle').innerText = 'Tambah Banner Slide Baru';
    document.getElementById('bannerTitle').value = '';
    document.getElementById('bannerTagline').value = '100% Halal & Segar';
    document.getElementById('bannerTopRight').value = 'Diskon Grosir s/d 35%';
    document.getElementById('bannerBadgeType').value = 'Best Seller';
    document.getElementById('bannerPrice').value = '48000';
    document.getElementById('bannerImageUrl').value = '';
    clearBannerSelectedImage();
    switchBannerImageSource('upload');
    document.getElementById('bannerSortOrder').value = '1';
    document.getElementById('bannerActive').checked = true;
    document.getElementById('bannerModal').classList.remove('hidden');
  }

  function editBanner(b) {
    document.getElementById('bannerForm').action = '/admin/banners/' + b.id;
    document.getElementById('bannerMethod').value = 'PUT';
    document.getElementById('bannerModalTitle').innerText = 'Edit Banner: ' + b.title;
    document.getElementById('bannerTitle').value = b.title;
    document.getElementById('bannerTagline').value = b.tagline || '';
    document.getElementById('bannerTopRight').value = b.badge_top_right || '';
    document.getElementById('bannerBadgeType').value = b.badge_type || '';
    document.getElementById('bannerPrice').value = b.price;
    const input = document.getElementById('bannerImageFile');
    if (input) input.value = '';
    document.getElementById('bannerImageUrl').value = b.image_url || '';
    previewBannerUrl(b.image_url || '');
    switchBannerImageSource('upload');
    document.getElementById('bannerSortOrder').value = b.sort_order || 1;
    document.getElementById('bannerActive').checked = Boolean(b.is_active);
    document.getElementById('bannerModal').classList.remove('hidden');
  }

  function closeBannerModal() {
    document.getElementById('bannerModal').classList.add('hidden');
  }

  function openModalDeleteBanner(id, title) {
    document.getElementById('deleteBannerForm').action = '/admin/banners/' + id;
    document.getElementById('deleteBannerTitle').textContent = '"' + title + '"';
    document.getElementById('modalDeleteBanner').classList.remove('hidden');
  }
  function closeModalDeleteBanner() {
    document.getElementById('modalDeleteBanner').classList.add('hidden');
  }
</script>

<!-- Modal Konfirmasi Hapus Banner -->
<div id="modalDeleteBanner" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl relative my-8 text-center animate-in fade-in zoom-in-95 duration-150">
    <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4 border border-rose-100 shadow-xs">
      <span class="material-symbols-outlined text-3xl">delete_forever</span>
    </div>
    
    <h3 class="text-lg font-extrabold text-slate-900">Hapus Slide Banner?</h3>
    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
      Apakah Anda yakin ingin menghapus banner promo <span id="deleteBannerTitle" class="font-bold text-slate-800"></span>? Slide ini akan dihapus dari hero section katalog.
    </p>

    <div class="flex items-center justify-center gap-2.5 mt-6">
      <button type="button" onclick="closeModalDeleteBanner()" class="w-full py-2.5 px-4 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all">
        Batal
      </button>
      <form id="deleteBannerForm" method="POST" class="w-full">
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
