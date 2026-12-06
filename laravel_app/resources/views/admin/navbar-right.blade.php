<!-- Header Right Actions & Profile Component -->
<div class="flex items-center gap-1.5 sm:gap-3">

  <!-- Tombol Akses Cepat Katalog Toko -->
  <a href="/" target="_blank" class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-950 text-white hover:bg-slate-800 text-xs font-semibold transition-all shadow-xs">
    <span class="material-symbols-outlined text-[17px]">storefront</span>
    <span class="material-symbols-outlined text-[13px]">open_in_new</span>
  </a>

  <!-- Notifications Component with Real-Time Dropdown -->
  <div class="relative" id="adminNotificationContainer">
    <button type="button" onclick="toggleNotificationDropdown()" class="relative p-2 rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors cursor-pointer" title="Notifikasi Pesanan">
      <span class="material-symbols-outlined text-[20px]">notifications</span>
      <!-- Dot / Badge Indicator (Aktif jika ada pesanan baru) -->
      <span id="notifBadgeDot" class="hidden absolute top-1.5 right-1.5 flex h-2.5 w-2.5">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-600"></span>
      </span>
    </button>

    <!-- Dropdown Notifikasi Pesanan Baru -->
    <div id="notificationDropdownMenu" class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-200 py-3 z-50 animate-in fade-in slide-in-from-top-2 duration-150">
      <!-- Header Notifikasi -->
      <div class="px-4 pb-2.5 border-b border-slate-100 flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-indigo-600 text-[19px]">notifications_active</span>
          <h4 class="text-xs font-extrabold text-slate-900">Notifikasi Pesanan</h4>
        </div>
        <span id="notifCountText" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700">0 Baru</span>
      </div>

      <!-- List Item Pesanan Baru -->
      <div id="notifOrderList" class="max-h-72 overflow-y-auto divide-y divide-slate-50 py-1 text-xs">
        <!-- Render dinamis via JS -->
        <div class="py-6 px-4 text-center text-slate-400 text-xs">
          <span class="material-symbols-outlined text-2xl text-slate-300 block mb-1">mark_email_read</span>
          Belum ada notifikasi pesanan baru
        </div>
      </div>

      <!-- Footer Notifikasi -->
      <div class="pt-2 px-3 border-t border-slate-100 mt-1">
        <a href="/admin/pesanan" class="w-full py-2 px-3 bg-slate-50 hover:bg-indigo-50 hover:text-indigo-600 text-slate-600 font-bold rounded-xl text-[11px] transition-colors flex items-center justify-center gap-1.5">
          <span>Lihat Semua Pesanan</span>
          <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
        </a>
      </div>
    </div>
  </div>

  <!-- User Profile Dropdown Pill with Logout -->
  <div class="relative pl-1 sm:pl-1.5" id="userProfileDropdownContainer">
    <button type="button" onclick="toggleUserDropdown()" class="flex items-center gap-2 p-1 rounded-xl hover:bg-slate-100 transition-colors cursor-pointer group">
      <div class="w-8 h-8 rounded-full overflow-hidden bg-indigo-600 text-white flex items-center justify-center text-xs font-bold shadow-xs">
        @if(Auth::check() && Auth::user()->avatar)
          <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
        @else
          {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
        @endif
      </div>
      <div class="hidden md:flex flex-col text-left">
        <span class="text-xs text-slate-900 leading-tight font-bold group-hover:text-indigo-600 transition-colors">{{ Str::limit(Auth::user()->name ?? 'Administrator', 16) }}</span>
        <span class="text-[10px] text-slate-500 font-medium">Admin Toko</span>
      </div>
      <span class="material-symbols-outlined text-[18px] text-slate-400 group-hover:text-slate-700 transition-transform duration-200" id="userDropdownArrow">expand_more</span>
    </button>

    <!-- Dropdown Menu -->
    <div id="userDropdownMenu" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-200 py-2 z-50 animate-in fade-in slide-in-from-top-2 duration-150">
      <div class="px-4 py-2.5 border-b border-slate-100">
        <p class="text-xs font-bold text-slate-800">{{ Auth::user()->name ?? 'Administrator' }}</p>
        <p class="text-[11px] text-slate-400 font-mono truncate">{{ Auth::user()->email ?? 'admin@ilhamjaya.com' }}</p>
        <span class="inline-block mt-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
          Administrator
        </span>
      </div>

      <div class="p-1 space-y-0.5">
        <a href="/admin/profil" class="flex items-center gap-2 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-indigo-600 hover:bg-indigo-50/60 rounded-xl transition-colors">
          <span class="material-symbols-outlined text-[18px] text-indigo-600">manage_accounts</span>
          Akun Admin
        </a>
        <a href="/admin/pengaturan" class="flex items-center gap-2 px-3 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-50 rounded-xl transition-colors">
          <span class="material-symbols-outlined text-[18px] text-slate-400">settings</span>
          Pengaturan Toko
        </a>
      </div>

      <div class="border-t border-slate-100 pt-1 mt-1 p-1">
        <form action="{{ route('admin.logout') }}" method="POST">
          @csrf
          <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 rounded-xl transition-colors text-left cursor-pointer">
            <span class="material-symbols-outlined text-[18px] text-rose-600">logout</span>
            Keluar (Logout)
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  function toggleUserDropdown() {
    const menu = document.getElementById('userDropdownMenu');
    const arrow = document.getElementById('userDropdownArrow');
    if (!menu) return;
    menu.classList.toggle('hidden');
    if (arrow) arrow.classList.toggle('rotate-180');
    // Tutup menu notifikasi jika terbuka
    const notifMenu = document.getElementById('notificationDropdownMenu');
    if (notifMenu) notifMenu.classList.add('hidden');
  }

  function toggleNotificationDropdown() {
    const notifMenu = document.getElementById('notificationDropdownMenu');
    if (!notifMenu) return;
    notifMenu.classList.toggle('hidden');
    // Tutup user menu jika terbuka
    const userMenu = document.getElementById('userDropdownMenu');
    const userArrow = document.getElementById('userDropdownArrow');
    if (userMenu) userMenu.classList.add('hidden');
    if (userArrow) userArrow.classList.remove('rotate-180');

    // Jika dibuka, refresh notifikasi
    if (!notifMenu.classList.contains('hidden')) {
      fetchOrderNotifications();
    }
  }

  // Tutup dropdown saat klik di luar
  document.addEventListener('click', function(e) {
    const userContainer = document.getElementById('userProfileDropdownContainer');
    const userMenu = document.getElementById('userDropdownMenu');
    const userArrow = document.getElementById('userDropdownArrow');
    if (userContainer && userMenu && !userContainer.contains(e.target)) {
      userMenu.classList.add('hidden');
      if (userArrow) userArrow.classList.remove('rotate-180');
    }

    const notifContainer = document.getElementById('adminNotificationContainer');
    const notifMenu = document.getElementById('notificationDropdownMenu');
    if (notifContainer && notifMenu && !notifContainer.contains(e.target)) {
      notifMenu.classList.add('hidden');
    }
  });

  // Real-Time Notification Polling
  let lastUnreadOrderCount = null;

  async function fetchOrderNotifications() {
    try {
      const response = await fetch('/admin/pesanan/notifications', {
        headers: { 'Accept': 'application/json' }
      });
      if (!response.ok) return;
      const data = await response.json();

      const dot = document.getElementById('notifBadgeDot');
      const countText = document.getElementById('notifCountText');
      const listContainer = document.getElementById('notifOrderList');

      // Tampilkan titik merah berdenyut jika unread > 0
      if (data.unread_count > 0) {
        if (dot) dot.classList.remove('hidden');
        if (countText) countText.textContent = `${data.unread_count} Baru`;
      } else {
        if (dot) dot.classList.add('hidden');
        if (countText) countText.textContent = `0 Baru`;
      }

      // Render daftar pesanan di dropdown
      if (listContainer && data.orders) {
        if (data.orders.length === 0) {
          listContainer.innerHTML = `
            <div class="py-6 px-4 text-center text-slate-400 text-xs">
              <span class="material-symbols-outlined text-2xl text-slate-300 block mb-1">mark_email_read</span>
              Belum ada pesanan baru
            </div>
          `;
        } else {
          listContainer.innerHTML = data.orders.map(order => {
            const isPending = order.payment_status === 'pending';
            const statusBadge = isPending 
              ? `<span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Pending</span>`
              : `<span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Lunas</span>`;

            return `
              <a href="/admin/pesanan?search=${order.order_number}" class="p-3 hover:bg-slate-50 flex items-start gap-3 transition-colors block">
                <div class="w-8 h-8 rounded-xl ${isPending ? 'bg-amber-100/70 text-amber-700' : 'bg-emerald-100/70 text-emerald-700'} flex items-center justify-center shrink-0 mt-0.5">
                  <span class="material-symbols-outlined text-[17px]">${isPending ? 'pending_actions' : 'receipt_long'}</span>
                </div>
                <div class="flex-1 min-w-0">
                  <div class="flex items-center justify-between gap-1 mb-0.5">
                    <span class="font-mono font-bold text-slate-900 text-xs truncate">${order.order_number}</span>
                    <span class="text-[10px] text-slate-400 shrink-0 font-medium">${order.created_at}</span>
                  </div>
                  <div class="flex items-center justify-between text-[11px]">
                    <span class="text-slate-600 truncate">${order.customer_name}</span>
                    <span class="font-extrabold text-indigo-600 font-mono">${order.total_amount}</span>
                  </div>
                  <div class="mt-1 flex items-center gap-1.5">
                    ${statusBadge}
                  </div>
                </div>
              </a>
            `;
          }).join('');
        }
      }

      lastUnreadOrderCount = data.unread_count;
    } catch (e) {
      console.warn('Gagal memuat notifikasi pesanan:', e);
    }
  }

  // Jalankan saat load dan polling setiap 12 detik
  document.addEventListener('DOMContentLoaded', () => {
    fetchOrderNotifications();
    setInterval(fetchOrderNotifications, 12000);
  });
</script>
