<!-- Brand Logo Header (Dynamic & Editable) -->
<div class="h-16 flex items-center justify-between px-5 bg-white border-b border-slate-100">
  <div class="flex items-center gap-3 min-w-0">
    <div class="w-9 h-9 rounded-full overflow-hidden bg-gradient-to-tr from-amber-500 via-orange-500 to-indigo-600 flex items-center justify-center text-white font-bold text-base shadow-sm shrink-0 border border-slate-100">
      @if(!empty($globalSettings['admin_logo']))
        <img src="{{ asset('storage/' . $globalSettings['admin_logo']) }}" alt="Logo Admin" class="w-full h-full object-cover">
      @else
        <span class="material-symbols-outlined text-[20px]">storefront</span>
      @endif
    </div>
    <div class="flex flex-col min-w-0">
      <span class="font-bold text-sm text-slate-900 leading-tight truncate">{{ $globalSettings['admin_title'] ?? 'Ilham Jaya Admin' }}</span>
      <span class="text-[10px] text-slate-400 uppercase tracking-wider font-semibold truncate">{{ $globalSettings['admin_subtitle'] ?? 'Frozen Food Proppo' }}</span>
    </div>
  </div>
  <button onclick="toggleSidebar()" class="lg:hidden p-1.5 text-slate-400 hover:text-slate-700 rounded-lg hover:bg-slate-100 shrink-0">
    <span class="material-symbols-outlined text-[20px]">close</span>
  </button>
</div>

<!-- Navigation Links -->
<nav class="flex-1 overflow-y-auto px-3.5 py-4 space-y-5">
  <!-- Group 1: Utama & Ringkasan -->
  <div>
    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-1.5 font-mono">Utama &amp; Ringkasan</p>
    <div class="space-y-0.5 text-xs font-semibold">
      <a class="px-3 py-2 rounded-xl {{ request()->is('admin') ? 'bg-indigo-50 text-indigo-700 font-bold shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors flex items-center gap-2.5" href="/admin">
        <span class="material-symbols-outlined text-[19px]">dashboard</span>
        <span>Dashboard</span>
      </a>
    </div>
  </div>

  <!-- Group 2: Transaksi -->
  <div>
    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-1.5 font-mono">Transaksi</p>
    <div class="space-y-0.5 text-xs font-semibold">
      <a class="px-3 py-2 rounded-xl {{ request()->is('admin/pesanan*') ? 'bg-indigo-50 text-indigo-700 font-bold shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors flex items-center gap-2.5" href="/admin/pesanan">
        <span class="material-symbols-outlined text-[19px]">receipt_long</span>
        <span>Pesanan</span>
      </a>
    </div>
  </div>

  <!-- Group 3: Katalog Produk -->
  <div>
    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-1.5 font-mono">Katalog &amp; Produk</p>
    <div class="space-y-0.5 text-xs font-semibold">
      <a class="px-3 py-2 rounded-xl {{ request()->is('admin/kategori*') ? 'bg-indigo-50 text-indigo-700 font-bold shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors flex items-center gap-2.5" href="/admin/kategori">
        <span class="material-symbols-outlined text-[19px]">category</span>
        <span>Kelola Kategori</span>
      </a>
      <a class="px-3 py-2 rounded-xl {{ request()->is('admin/produk*') ? 'bg-indigo-50 text-indigo-700 font-bold shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors flex items-center gap-2.5" href="/admin/produk">
        <span class="material-symbols-outlined text-[19px]">inventory_2</span>
        <span>Kelola Produk</span>
      </a>
      <a class="px-3 py-2 rounded-xl {{ request()->is('admin/banners*') ? 'bg-indigo-50 text-indigo-700 font-bold shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors flex items-center gap-2.5" href="/admin/banners">
        <span class="material-symbols-outlined text-[19px]">view_carousel</span>
        <span>Banner Promo</span>
      </a>
    </div>
  </div>

  <!-- Group 4: Pengguna & Akun -->
  <div>
    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-1.5 font-mono">Pengguna &amp; Akun</p>
    <div class="space-y-0.5 text-xs font-semibold">
      <a class="px-3 py-2 rounded-xl {{ request()->is('admin/pelanggan*') ? 'bg-indigo-50 text-indigo-700 font-bold shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors flex items-center gap-2.5" href="/admin/pelanggan">
        <span class="material-symbols-outlined text-[19px]">group</span>
        <span>Akun Pelanggan</span>
      </a>
      <a class="px-3 py-2 rounded-xl {{ request()->is('admin/admins*') ? 'bg-indigo-50 text-indigo-700 font-bold shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors flex items-center gap-2.5" href="/admin/admins">
        <span class="material-symbols-outlined text-[19px]">shield_person</span>
        <span>Akun Admin</span>
      </a>
    </div>
  </div>

  <!-- Group 5: Pengaturan Sistem -->
  <div>
    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-1.5 font-mono">Pengaturan</p>
    <div class="space-y-0.5 text-xs font-semibold">
      <a class="px-3 py-2 rounded-xl {{ request()->is('admin/pengaturan*') ? 'bg-indigo-50 text-indigo-700 font-bold shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors flex items-center gap-2.5" href="/admin/pengaturan">
        <span class="material-symbols-outlined text-[19px]">settings</span>
        <span>Pengaturan Toko</span>
      </a>
      <a class="px-3 py-2 rounded-xl {{ request()->is('admin/profil*') ? 'bg-indigo-50 text-indigo-700 font-bold shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} transition-colors flex items-center gap-2.5" href="/admin/profil">
        <span class="material-symbols-outlined text-[19px]">manage_accounts</span>
        <span>Profil Saya</span>
      </a>
    </div>
  </div>
</nav>

<!-- Tombol Keluar di Bagian Bawah Sidebar (Lurus Sejajar Menu di Atas) -->
<div class="px-3.5 py-3 border-t border-slate-100 bg-white">
  <form action="{{ route('admin.logout') }}" method="POST">
    @csrf
    <button type="submit" class="w-full px-3 py-2 rounded-xl text-rose-600 hover:bg-rose-50 hover:text-rose-700 transition-colors flex items-center gap-2.5 font-semibold text-xs text-left cursor-pointer">
      <span class="material-symbols-outlined text-[19px]">logout</span>
      <span>Keluar</span>
    </button>
  </form>
</div>

{{-- Script Anti Back-Button Browser Cache (BFcache Handler) --}}
<script>
  window.addEventListener('pageshow', function(event) {
    // Jika halaman dimuat dari memori/cache back button browser
    if (event.persisted || (window.performance && window.performance.navigation && window.performance.navigation.type === 2)) {
      window.location.reload();
    }
  });
</script>
