<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<link rel="icon" type="image/png" href="{{ asset('images/tab/Ilham%20Jaya%20Frozen%20Food.png') }}">
<title>Pelanggan - Ilham Jaya Admin</title>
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
<body class="bg-[#f7f9fb] text-[#191c1e] font-sans antialiased min-h-screen flex flex-col">

<!-- Mobile Sidebar Backdrop Overlay -->
<div id="sidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-30 hidden lg:hidden transition-opacity"></div>

<!-- Left Sidebar Navigation -->
<aside id="mainSidebar" class="fixed top-0 bottom-0 left-0 w-64 bg-white flex flex-col z-40 shadow-[1px_0_0_0_#e0e3e5] -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
@include('admin.sidebar')
</aside>

<!-- Top Fixed Header -->
<header class="fixed top-0 right-0 left-0 lg:left-64 h-16 bg-white z-20 flex items-center justify-between px-4 sm:px-6 shadow-[0_1px_0_0_#e0e3e5]">
  <div class="flex items-center gap-3">
    <button onclick="toggleSidebar()" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-lg">
      <span class="material-symbols-outlined text-xl">menu</span>
    </button>
  </div>

  <div class="flex items-center gap-3">
    @include('admin.navbar-right')
  </div>
</header>

<!-- Main Container -->
<main class="pl-0 lg:pl-64 pt-16 min-h-screen bg-[#f7f9fb] flex flex-col justify-between">
  <div class="max-w-7xl mx-auto p-4 sm:p-6 w-full space-y-6">

    <!-- Header Page Title & Breadcrumb -->
    <div>
      <nav class="flex items-center gap-1.5 text-xs text-slate-500 mb-2">
        <a href="/admin" class="hover:text-indigo-600 transition-colors flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px]">home</span>
          <span>Dashboard</span>
        </a>
        <span class="material-symbols-outlined text-[14px] text-slate-400">chevron_right</span>
        <span class="text-indigo-600 font-semibold">Pelanggan</span>
      </nav>
      <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Data Pelanggan
          </h1>
        </div>
        <div>
          <button onclick="openModalAdd()" class="flex items-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition-all shadow-sm shadow-indigo-600/20 active:scale-95">
            <span class="material-symbols-outlined text-[18px]">person_add</span>
            <span>Tambah Pelanggan</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Customer Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
      <!-- Table Toolbar (Tampilkan Data & Cari) -->
      <div class="p-3.5 sm:p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
        <!-- Tampilkan Data Selector -->
        <form action="/admin/pelanggan" method="GET" id="perPageForm" class="flex items-center gap-2 text-xs text-slate-500">
          @if(request('search'))
            <input type="hidden" name="search" value="{{ request('search') }}">
          @endif
          <span>Tampilkan</span>
          <select name="per_page" onchange="document.getElementById('perPageForm').submit()" class="pl-2.5 pr-8 py-1 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all cursor-pointer">
            <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
            <option value="10" {{ (request('per_page', 10) == 10) ? 'selected' : '' }}>10</option>
            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
          </select>
          <span>data</span>
        </form>

        <!-- Compact Search Form -->
        <form action="/admin/pelanggan" method="GET" class="flex items-center gap-2">
          @if(request('per_page'))
            <input type="hidden" name="per_page" value="{{ request('per_page') }}">
          @endif
          <div class="relative w-full sm:w-64">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, WhatsApp..." class="w-full pl-9 pr-8 py-1.5 text-xs rounded-xl border border-slate-200 bg-slate-50/60 placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all">
            @if(request('search'))
            <a href="/admin/pelanggan{{ request('per_page') ? '?per_page=' . request('per_page') : '' }}" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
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
        <table class="w-full text-left text-xs">
          <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
            <tr>
              <th class="py-3.5 px-4">Nama Pelanggan</th>
              <th class="py-3.5 px-4">Jenis Pelanggan</th>
              <th class="py-3.5 px-4">Kontak WhatsApp</th>
              <th class="py-3.5 px-4">Alamat Pengiriman / Lokasi</th>
              <th class="py-3.5 px-4">Terdaftar</th>
              <th class="py-3.5 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
            @forelse($customers as $c)
            <tr class="hover:bg-slate-50/80 transition-colors">
              <td class="py-3.5 px-4">
                <div class="flex items-center gap-2.5">
                  <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-600 text-white font-bold text-xs flex items-center justify-center shrink-0 uppercase">
                    {{ substr($c->name, 0, 1) }}
                  </div>
                  <div>
                    <span class="font-bold text-slate-900 block">{{ $c->name }}</span>
                    <span class="text-[10px] text-slate-400">{{ $c->email }}</span>
                  </div>
                </div>
              </td>
              <td class="py-3.5 px-4">
                @if($c->customer_type == 'warung_mitra')
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                    <span>🏪</span> Reseller / Warung
                  </span>
                @elseif($c->customer_type == 'cafe')
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                    <span>☕</span> Cafe / Restoran
                  </span>
                @elseif($c->customer_type == 'eceran')
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                    <span>🛍️</span> Konsumen Pribadi
                  </span>
                @else
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-50 text-slate-700 border border-slate-200">
                    <span>🏷️</span> Lainnya
                  </span>
                @endif
              </td>
              <td class="py-3.5 px-4">
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $c->phone) }}?text=Halo%20{{ urlencode($c->name) }},%20dari%20Agen%20Frozen%20Food%20Ilham%20Jaya%20Billaan" target="_blank" class="inline-flex items-center gap-1 text-emerald-600 hover:text-emerald-700 font-bold font-mono">
                  <span class="material-symbols-outlined text-[15px]">chat</span>
                  <span>{{ $c->phone }}</span>
                </a>
              </td>
              <td class="py-3.5 px-4 text-slate-500 max-w-xs truncate">
                {{ $c->address ?: 'Billaan & Proppo Area' }}
              </td>
              <td class="py-3.5 px-4 text-slate-400 text-[11px] font-mono">
                {{ $c->created_at ? $c->created_at->format('d M Y') : 'Hari ini' }}
              </td>
              <td class="py-3.5 px-4 text-right">
                <div class="flex items-center justify-end gap-1.5">
                  <button onclick='openModalEdit(@json($c))' class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Edit Pelanggan">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                  </button>
                  <button type="button" 
                          data-id="{{ $c->id }}" 
                          data-name="{{ $c->name }}" 
                          onclick="openModalDelete(this.dataset.id, this.dataset.name)" 
                          class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer" 
                          title="Hapus Pelanggan">
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                  </button>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="py-12 text-center text-slate-400">
                <span class="material-symbols-outlined text-4xl block text-slate-300 mb-2">person_off</span>
                <p class="font-bold text-slate-600">Belum ada pelanggan ditemukan</p>
                <p class="text-xs text-slate-400 mt-1">Tambahkan data pelanggan warung &amp; mitra baru.</p>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($customers->hasPages())
      <div class="p-4 border-t border-slate-200">
        {{ $customers->withQueryString()->links() }}
      </div>
      @endif
    </div>

  </div>
  @include('admin.footer')
</main>

<!-- Modal Add Customer -->
<div id="modalAdd" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative my-8">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
      <h3 class="text-base font-bold text-slate-900">Tambah Pelanggan Baru</h3>
      <button onclick="closeModalAdd()" class="text-slate-400 hover:text-slate-700">✕</button>
    </div>
    <form action="/admin/pelanggan" method="POST" class="space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Pelanggan / Warung *</label>
        <input type="text" name="name" required placeholder="Contoh: Cak Mad (Toko Berkah)" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-medium">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Pelanggan *</label>
        <select name="customer_type" required class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-semibold text-slate-700 bg-white">
          <option value="eceran">🛍️ Konsumen Pribadi (Eceran)</option>
          <option value="warung_mitra" selected>🏪 Reseller / Warung Mitra</option>
          <option value="cafe">☕ Cafe / Restoran</option>
          <option value="lainnya">🏷️ Lainnya</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp / HP *</label>
        <input type="text" name="phone" required placeholder="081234567890" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap / Wilayah Pengiriman</label>
        <textarea name="address" rows="2" placeholder="Jl. Raya Billaan, Kec. Proppo..." class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none"></textarea>
      </div>
      <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
        <button type="button" onclick="closeModalAdd()" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
        <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-xs">Simpan Pelanggan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit Customer -->
<div id="modalEdit" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative my-8">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
      <h3 class="text-base font-bold text-slate-900">Edit Data Pelanggan</h3>
      <button onclick="closeModalEdit()" class="text-slate-400 hover:text-slate-700">✕</button>
    </div>
    <form id="editCustomerForm" method="POST" class="space-y-4">
      @csrf
      @method('PUT')
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Pelanggan / Warung *</label>
        <input type="text" name="name" id="editName" required class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-medium">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Pelanggan *</label>
        <select name="customer_type" id="editCustomerType" required class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-semibold text-slate-700 bg-white">
          <option value="eceran">🛍️ Konsumen Pribadi (Eceran)</option>
          <option value="warung_mitra">🏪 Reseller / Warung Mitra</option>
          <option value="cafe">☕ Cafe / Restoran</option>
          <option value="lainnya">🏷️ Lainnya</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp / HP *</label>
        <input type="text" name="phone" id="editPhone" required class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap / Wilayah Pengiriman</label>
        <textarea name="address" id="editAddress" rows="2" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none"></textarea>
      </div>
      <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
        <button type="button" onclick="closeModalEdit()" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
        <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-xs">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Konfirmasi Hapus Pelanggan -->
<div id="modalDelete" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl relative my-8 text-center animate-in fade-in zoom-in-95 duration-150">
    <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4 border border-rose-100 shadow-xs">
      <span class="material-symbols-outlined text-3xl">delete_forever</span>
    </div>
    
    <h3 class="text-lg font-extrabold text-slate-900">Hapus Data Pelanggan?</h3>
    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
      Apakah Anda yakin ingin menghapus data pelanggan <span id="deleteCustomerName" class="font-bold text-slate-800"></span>? Tindakan ini tidak dapat dibatalkan.
    </p>

    <div class="flex items-center justify-center gap-2.5 mt-6">
      <button type="button" onclick="closeModalDelete()" class="w-full py-2.5 px-4 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all">
        Batal
      </button>
      <form id="deleteCustomerForm" method="POST" class="w-full">
        @csrf
        @method('DELETE')
        <button type="submit" class="w-full py-2.5 px-4 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl shadow-xs transition-all active:scale-95">
          Ya, Hapus
        </button>
      </form>
    </div>
  </div>
</div>

@if(session('success'))
<!-- Pop-up Modal Sukses (Auto Dismiss tanpa tombol) -->
<div id="modalSuccess" onclick="closeModalSuccess()" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-50 flex items-center justify-center p-4 cursor-pointer transition-opacity duration-300">
  <div class="bg-white rounded-3xl max-w-xs w-full p-6 shadow-2xl text-center transform transition-all duration-300 animate-in fade-in zoom-in-95">
    <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3 border-2 border-emerald-100 shadow-xs">
      <span class="material-symbols-outlined text-3xl">check_circle</span>
    </div>
    
    <h3 class="text-base font-extrabold text-slate-900">Berhasil!</h3>
    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
      {{ session('success') }}
    </p>
  </div>
</div>
@endif

<script>
  function toggleSidebar() {
    const sidebar = document.getElementById('mainSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    sidebar.classList.toggle('-translate-x-full');
    backdrop.classList.toggle('hidden');
  }

  function openModalAdd() {
    document.getElementById('modalAdd').classList.remove('hidden');
  }
  function closeModalAdd() {
    document.getElementById('modalAdd').classList.add('hidden');
  }

  function openModalEdit(c) {
    document.getElementById('editCustomerForm').action = '/admin/pelanggan/' + c.id;
    document.getElementById('editName').value = c.name;
    document.getElementById('editCustomerType').value = c.customer_type || 'eceran';
    document.getElementById('editPhone').value = c.phone || '';
    document.getElementById('editAddress').value = c.address || '';
    document.getElementById('modalEdit').classList.remove('hidden');
  }
  function closeModalEdit() {
    document.getElementById('modalEdit').classList.add('hidden');
  }

  function openModalDelete(id, name) {
    document.getElementById('deleteCustomerForm').action = '/admin/pelanggan/' + id;
    document.getElementById('deleteCustomerName').textContent = '"' + name + '"';
    document.getElementById('modalDelete').classList.remove('hidden');
  }
  function closeModalDelete() {
    document.getElementById('modalDelete').classList.add('hidden');
  }

  function closeModalSuccess() {
    const el = document.getElementById('modalSuccess');
    if (el) {
      el.classList.add('opacity-0');
      setTimeout(() => el.remove(), 250);
    }
  }

  // Auto-dismiss popup sukses setelah 2.2 detik
  document.addEventListener('DOMContentLoaded', function() {
    const successModal = document.getElementById('modalSuccess');
    if (successModal) {
      setTimeout(() => {
        closeModalSuccess();
      }, 2200);
    }
  });
</script>
</body>
</html>
