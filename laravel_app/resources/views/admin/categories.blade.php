<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<link rel="icon" type="image/png" href="{{ asset('images/tab/Ilham%20Jaya%20Frozen%20Food.png') }}">
<title>Pengaturan Kategori Produk - Ilham Jaya Admin</title>
<!-- Tailwind CSS v3 CDN -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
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
        <span class="text-indigo-600 font-semibold">Kategori</span>
      </nav>
      <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Kategori Produk
          </h1>
        </div>
        <div>
          <button onclick="openModalAdd()" class="flex items-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition-all shadow-sm shadow-indigo-600/20 active:scale-95">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Kategori</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Flash Notification Success -->
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl flex items-center justify-between text-xs sm:text-sm font-semibold shadow-xs animate-in fade-in">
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
    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl flex items-center justify-between text-xs sm:text-sm font-semibold shadow-xs animate-in fade-in">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-rose-600 text-[20px]">error</span>
        <span>{{ $errors->first() }}</span>
      </div>
      <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-800 p-1 rounded-lg">
        <span class="material-symbols-outlined text-[18px]">close</span>
      </button>
    </div>
    @endif

    <!-- Data Table of Categories Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
      <!-- Table Toolbar (Tampilkan Data & Cari) -->
      <div class="p-3.5 sm:p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
        <!-- Tampilkan Data Selector -->
        <form action="/admin/kategori" method="GET" id="perPageCategoryForm" class="flex items-center gap-2 text-xs text-slate-500">
          @if(request('search'))
            <input type="hidden" name="search" value="{{ request('search') }}">
          @endif
          <span>Tampilkan</span>
          <select name="per_page" onchange="document.getElementById('perPageCategoryForm').submit()" class="pl-2.5 pr-8 py-1 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all cursor-pointer">
            <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
            <option value="10" {{ (request('per_page', 10) == 10) ? 'selected' : '' }}>10</option>
            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
          </select>
          <span>data</span>
        </form>

        <!-- Compact Search Form -->
        <form action="/admin/kategori" method="GET" class="flex items-center gap-2">
          @if(request('per_page'))
            <input type="hidden" name="per_page" value="{{ request('per_page') }}">
          @endif
          <div class="relative w-full sm:w-64">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kategori..." class="w-full pl-9 pr-8 py-1.5 text-xs rounded-xl border border-slate-200 bg-slate-50/60 placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all">
            @if(request('search'))
            <a href="/admin/kategori{{ request('per_page') ? '?per_page=' . request('per_page') : '' }}" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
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
        <table class="w-full text-left text-xs text-slate-600">
          <thead class="bg-slate-50 text-slate-700 font-bold text-[11px] uppercase tracking-wider border-b border-slate-200 font-mono">
            <tr>
              <th class="py-3 px-4">Urutan</th>
              <th class="py-3 px-4">Ikon &amp; Nama Kategori</th>
              <th class="py-3 px-4">Slug / URL</th>
              <th class="py-3 px-4 text-center">Jumlah SKU</th>
              <th class="py-3 px-4 text-center">Status</th>
              <th class="py-3 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 font-medium">
            @forelse($categories as $index => $cat)
            <tr class="hover:bg-slate-50/70 transition-colors">
              <td class="py-3.5 px-4 font-mono font-bold text-slate-400">
                #{{ $cat->sort_order ?? ($index + 1) }}
              </td>
              <td class="py-3.5 px-4">
                <div class="flex items-center gap-2.5">
                  <div class="w-8 h-8 rounded-lg overflow-hidden bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 border border-indigo-100">
                    @if($cat->image_url)
                      <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');" class="w-full h-full object-cover">
                      <span class="material-symbols-outlined text-[18px] hidden">{{ $cat->icon ?? 'apps' }}</span>
                    @else
                      <span class="material-symbols-outlined text-[18px]">{{ $cat->icon ?? 'apps' }}</span>
                    @endif
                  </div>
                  <div>
                    <span class="font-bold text-slate-900 text-xs sm:text-sm block">{{ $cat->name }}</span>
                    <span class="text-[10px] text-slate-400">Warna tema: {{ $cat->color }}</span>
                  </div>
                </div>
              </td>
              <td class="py-3.5 px-4 font-mono text-indigo-600">
                {{ $cat->slug }}
              </td>
              <td class="py-3.5 px-4 text-center font-num font-bold text-slate-800">
                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 text-xs">
                  {{ $cat->count }} Produk
                </span>
              </td>
              <td class="py-3.5 px-4 text-center">
                @if($cat->is_active)
                <span class="inline-flex items-center gap-1 text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full font-semibold text-[11px]">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                </span>
                @else
                <span class="inline-flex items-center gap-1 text-slate-500 bg-slate-100 px-2.5 py-0.5 rounded-full font-semibold text-[11px]">
                  Nonaktif
                </span>
                @endif
              </td>
              <td class="py-3.5 px-4 text-right">
                <div class="flex items-center justify-end gap-1.5">
                  <!-- Edit Button -->
                  <button onclick="openModalEdit({{ json_encode($cat) }})" class="p-1.5 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Edit Kategori">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                  </button>
                  
                  @if($cat->slug !== 'all')
                  <!-- Delete Button -->
                  <button type="button" onclick="openModalDeleteCategory('{{ $cat->id }}', '{{ addslashes($cat->name) }}')" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Kategori">
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                  </button>
                  @endif
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="text-center py-8 text-slate-400 text-xs">
                Belum ada kategori produk. Silakan tambahkan kategori baru.
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($categories->hasPages())
      <div class="p-4 border-t border-slate-200">
        {{ $categories->withQueryString()->links() }}
      </div>
      @endif
    </div>

  </div>
  @include('admin.footer')
</main>

<!-- MODAL ADD CATEGORY -->
<div id="modalAdd" class="fixed inset-0 z-50 overflow-y-auto hidden">
  <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalAdd()"></div>
  <div class="flex min-h-full items-center justify-center p-4">
    <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden p-6 z-10">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <h4 class="text-base font-bold text-slate-900">Tambah Kategori Baru</h4>
        <button onclick="closeModalAdd()" class="text-slate-400 hover:text-slate-700">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <form action="/admin/kategori" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4 text-xs font-semibold">
        @csrf
        <div>
          <label class="block text-slate-700 mb-1">Nama Kategori *</label>
          <input type="text" name="name" required placeholder="Contoh: Sosis Bakar, Dimsum..." class="w-full rounded-xl border-slate-200 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 py-2 px-3">
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-slate-700 mb-1">Gambar Kategori</label>
            <div id="addImagePreview" class="hidden mb-2 flex items-center gap-2.5">
              <div class="w-14 h-14 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
                <img id="addImagePreviewImg" src="" alt="Preview" class="w-full h-full object-cover">
              </div>
              <button type="button" onclick="clearCategoryImage('addImageInput', 'addImagePreview', 'addImagePreviewImg')" class="text-[11px] text-rose-600 font-bold hover:underline">Hapus</button>
            </div>
            <input type="file" id="addImageInput" name="image" accept="image/jpeg,image/png,image/jpg,image/webp,image/gif" onchange="previewCategoryImage(this, 'addImagePreview', 'addImagePreviewImg')" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            <span class="text-[10px] text-slate-400 mt-1 block">JPG, PNG, WEBP, atau GIF, maksimal 2 MB</span>
          </div>
          <div>
            <label class="block text-slate-700 mb-1">Estimasi Produk (SKU)</label>
            <input type="number" name="count" value="0" min="0" class="w-full rounded-xl border-slate-200 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 py-2 px-3">
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-slate-700 mb-1">Warna Aksara / Accent</label>
            <select name="color" class="w-full rounded-xl border-slate-200 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 py-2 px-3">
              <option value="indigo">Indigo</option>
              <option value="amber">Amber (Kuning Keemasan)</option>
              <option value="orange">Orange (Oranye)</option>
              <option value="cyan">Cyan (Biru Muda)</option>
              <option value="purple">Purple (Ungu)</option>
              <option value="emerald">Emerald (Hijau)</option>
            </select>
          </div>
          <div>
            <label class="block text-slate-700 mb-1">Nomor Urutan</label>
            <input type="number" name="sort_order" value="{{ $categories->count() + 1 }}" class="w-full rounded-xl border-slate-200 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 py-2 px-3">
          </div>
        </div>

        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
          <button type="button" onclick="closeModalAdd()" class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100">Batal</button>
          <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold shadow-xs">Simpan Kategori</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL EDIT CATEGORY -->
<div id="modalEdit" class="fixed inset-0 z-50 overflow-y-auto hidden">
  <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalEdit()"></div>
  <div class="flex min-h-full items-center justify-center p-4">
    <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden p-6 z-10">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <h4 class="text-base font-bold text-slate-900">Edit Kategori Produk</h4>
        <button onclick="closeModalEdit()" class="text-slate-400 hover:text-slate-700">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <form id="editForm" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4 text-xs font-semibold">
        @csrf
        @method('PUT')
        <div>
          <label class="block text-slate-700 mb-1">Nama Kategori *</label>
          <input type="text" id="editName" name="name" required class="w-full rounded-xl border-slate-200 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 py-2 px-3">
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-slate-700 mb-1">Ganti Gambar Kategori</label>
            <div id="editImagePreview" class="hidden mb-2 w-14 h-14 rounded-xl overflow-hidden bg-slate-100 border border-slate-200"><img id="editImagePreviewImg" src="" alt="Preview" class="w-full h-full object-cover"></div>
            <input type="file" id="editImageInput" name="image" accept="image/jpeg,image/png,image/jpg,image/webp,image/gif" onchange="previewCategoryImage(this, 'editImagePreview', 'editImagePreviewImg')" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            <span class="text-[10px] text-slate-400 mt-1 block">JPG, PNG, WEBP, atau GIF, maksimal 2 MB</span>
          </div>
          <div>
            <label class="block text-slate-700 mb-1">Estimasi Produk (SKU)</label>
            <input type="number" id="editCount" name="count" min="0" class="w-full rounded-xl border-slate-200 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 py-2 px-3">
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-slate-700 mb-1">Warna Aksara</label>
            <select id="editColor" name="color" class="w-full rounded-xl border-slate-200 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 py-2 px-3">
              <option value="indigo">Indigo</option>
              <option value="amber">Amber</option>
              <option value="orange">Orange</option>
              <option value="cyan">Cyan</option>
              <option value="purple">Purple</option>
              <option value="emerald">Emerald</option>
            </select>
          </div>
          <div>
            <label class="block text-slate-700 mb-1">Nomor Urutan</label>
            <input type="number" id="editOrder" name="sort_order" class="w-full rounded-xl border-slate-200 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 py-2 px-3">
          </div>
        </div>

        <div class="pt-2">
          <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="checkbox" id="editActive" name="is_active" value="1" class="rounded text-indigo-600 focus:ring-indigo-600">
            <span class="text-xs text-slate-700">Aktifkan Kategori (Tampil di Katalog Pembeli)</span>
          </label>
        </div>

        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
          <button type="button" onclick="closeModalEdit()" class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100">Batal</button>
          <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold shadow-xs">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  function toggleSidebar() {
    const sidebar = document.getElementById('mainSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    if (!sidebar || !backdrop) return;
    sidebar.classList.toggle('-translate-x-full');
    backdrop.classList.toggle('hidden');
  }

  function previewCategoryImage(input, previewId, imgId) {
    const preview = document.getElementById(previewId);
    const previewImg = document.getElementById(imgId);
    if (!preview || !previewImg) return;

    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        previewImg.src = e.target.result;
        preview.classList.remove('hidden');
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

  function clearCategoryImage(inputId, previewId, imgId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    const previewImg = document.getElementById(imgId);
    if (input) input.value = '';
    if (preview) preview.classList.add('hidden');
    if (previewImg) previewImg.src = '';
  }

  function openModalAdd() {
    document.getElementById('modalAdd').classList.remove('hidden');
  }
  function closeModalAdd() {
    clearCategoryImage('addImageInput', 'addImagePreview', 'addImagePreviewImg');
    document.getElementById('modalAdd').classList.add('hidden');
  }

  function openModalEdit(cat) {
    document.getElementById('editForm').action = '/admin/kategori/' + cat.id;
    document.getElementById('editName').value = cat.name;
    document.getElementById('editCount').value = cat.count || 0;
    document.getElementById('editColor').value = cat.color || 'indigo';
    document.getElementById('editOrder').value = cat.sort_order || 1;
    document.getElementById('editActive').checked = cat.is_active == 1;

    const editInput = document.getElementById('editImageInput');
    if (editInput) editInput.value = '';

    const preview = document.getElementById('editImagePreview');
    const previewImg = document.getElementById('editImagePreviewImg');
    if (cat.image_url) {
      previewImg.src = cat.image_url;
      preview.classList.remove('hidden');
    } else {
      preview.classList.add('hidden');
      previewImg.src = '';
    }

    document.getElementById('modalEdit').classList.remove('hidden');
  }
  function closeModalEdit() {
    document.getElementById('modalEdit').classList.add('hidden');
  }

  function openModalDeleteCategory(id, name) {
    document.getElementById('deleteCategoryForm').action = '/admin/kategori/' + id;
    document.getElementById('deleteCategoryName').textContent = '"' + name + '"';
    document.getElementById('modalDeleteCategory').classList.remove('hidden');
  }
  function closeModalDeleteCategory() {
    document.getElementById('modalDeleteCategory').classList.add('hidden');
  }
</script>

<!-- Modal Konfirmasi Hapus Kategori -->
<div id="modalDeleteCategory" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl relative my-8 text-center animate-in fade-in zoom-in-95 duration-150">
    <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4 border border-rose-100 shadow-xs">
      <span class="material-symbols-outlined text-3xl">delete_forever</span>
    </div>
    
    <h3 class="text-lg font-extrabold text-slate-900">Hapus Kategori?</h3>
    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
      Apakah Anda yakin ingin menghapus kategori <span id="deleteCategoryName" class="font-bold text-slate-800"></span>? Kategori ini tidak akan tampil lagi di bar filter katalog.
    </p>

    <div class="flex items-center justify-center gap-2.5 mt-6">
      <button type="button" onclick="closeModalDeleteCategory()" class="w-full py-2.5 px-4 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all">
        Batal
      </button>
      <form id="deleteCategoryForm" method="POST" class="w-full">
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
