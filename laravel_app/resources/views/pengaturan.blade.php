<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0, interactive-widget=resizes-content" name="viewport">
  <link rel="icon" type="image/png" href="{{ asset('images/tab/Ilham%20Jaya%20Frozen%20Food.png') }}">
  <title>Pengaturan Akun Pelanggan - Agen Sosis Ilham Jaya</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@200..700,0..1&display=swap" rel="stylesheet">
  <!-- Midtrans Snap Pop-up SDK -->
  @php
    $snapJsUrl = ($settings['midtrans_is_production'] ?? '0') == '1' 
      ? 'https://app.midtrans.com/snap/snap.js' 
      : 'https://app.sandbox.midtrans.com/snap/snap.js';
    $midtransClientKey = $settings['midtrans_client_key'] ?? '';
  @endphp
  <script src="{{ $snapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    .font-num { font-family: 'Inter', sans-serif; }
    /* Custom Thin Scrollbar */
    .custom-scrollbar::-webkit-scrollbar {
      width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
      background: #f1f5f9;
      border-radius: 9999px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 9999px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }

    @media (max-width: 480px) {
      body {
        height: var(--app-height, 100dvh) !important;
      }

      main {
        padding-top: 0.25rem !important;
      }

      .profile-action-footer {
        position: sticky;
        bottom: 0;
        z-index: 20;
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 0.5rem !important;
        padding: 0.6rem 0.75rem calc(0.6rem + env(safe-area-inset-bottom, 0px)) !important;
      }

      .profile-action-footer .profile-footer-button {
        width: 100% !important;
        min-height: 44px !important;
        margin: 0 !important;
        justify-content: center !important;
        border-radius: 0.75rem !important;
        padding-left: 0.5rem !important;
        padding-right: 0.5rem !important;
        white-space: nowrap;
      }

      .order-card-item {
        padding: 0.75rem !important;
        border-radius: 1rem !important;
      }

      #pesananSubTabs {
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
      }

      #pesananSubTabs .no-scrollbar {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 0.35rem !important;
        overflow: visible !important;
      }

      #pesananSubTabs .subtab-pill {
        min-width: 0 !important;
        width: 100% !important;
        height: 38px !important;
        padding: 0.45rem 0.35rem !important;
        gap: 0.35rem !important;
        font-size: 0.68rem !important;
      }

      #pesananSubTabs .subtab-pill .material-symbols-outlined {
        font-size: 15px !important;
      }

      #pesananSubTabs .subtab-pill span:nth-child(2) {
        overflow: hidden;
        text-overflow: ellipsis;
      }

      .order-card-item h4 {
        max-width: 150px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }

      .order-card-item > div:first-child {
        gap: 0.5rem !important;
      }

      .order-card-item > div:first-child p {
        line-height: 1.35;
      }

      .order-card-item .w-12,
      .order-card-item .sm\:w-14 {
        width: 48px !important;
        height: 48px !important;
      }

      .order-card-item .p-2\.5 {
        padding: 0.6rem !important;
      }

      .order-card-item [class*="sm:flex-row"] {
        align-items: stretch !important;
      }

      header a[aria-label="Kembali ke katalog"] {
        max-width: 42%;
      }

      header a[aria-label="Kembali ke katalog"] h1 {
        max-width: 92px;
      }

      header #navTabBtnPesanan {
        position: relative !important;
        width: auto !important;
        min-width: 52px !important;
        height: 42px !important;
        padding: 0 6px 0 4px !important;
        gap: 1px !important;
        justify-content: center !important;
      }

      header #navTabBtnProfil {
        width: 42px !important;
        height: 42px !important;
        padding: 0 !important;
        gap: 0 !important;
        justify-content: center !important;
      }

      header #navTabBtnPesanan span:nth-child(2),
      header #navTabBtnProfil span:nth-child(2) {
        display: none !important;
      }

      header #navTabBtnPesanan span:nth-child(3) {
        position: static !important;
        min-width: 18px !important;
        height: 18px !important;
        padding: 0 4px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        border: 0 !important;
        border-radius: 9999px !important;
        font-size: 9px !important;
        line-height: 1 !important;
      }

      header #navTabBtnPesanan .material-symbols-outlined,
      header #navTabBtnProfil .material-symbols-outlined {
        display: block;
        font-size: 22px !important;
      }
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-900 h-screen flex flex-col antialiased selection:bg-indigo-600 selection:text-white overflow-hidden">

  <!-- Header Nav -->
  <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs shrink-0">
    <div class="max-w-4xl mx-auto px-3 sm:px-6 py-2 sm:py-2.5 flex items-center justify-between gap-2 sm:gap-3">
      <!-- Brand Logo & Nama Toko -->
      <a href="/katalog" class="flex items-center gap-2 shrink-0" aria-label="Kembali ke katalog">
        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full overflow-hidden bg-white flex items-center justify-center shadow-sm shadow-indigo-500/20 ring-1 ring-slate-200">
          @if(!empty($settings['admin_logo']))
            <img src="{{ asset('storage/' . $settings['admin_logo']) }}" alt="Logo {{ $settings['store_header_name'] ?? 'Ilham Jaya' }}" class="w-full h-full object-contain">
          @else
            <img src="{{ asset('images/tab/Ilham%20Jaya%20Frozen%20Food.png') }}" alt="Logo {{ $settings['store_header_name'] ?? 'Ilham Jaya' }}" class="w-full h-full object-contain">
          @endif
        </div>
        <div class="block min-w-0">
          <h1 class="text-xs sm:text-base font-bold text-slate-900 tracking-tight leading-tight truncate">{{ $settings['store_header_name'] ?? 'Ilham Jaya' }}</h1>
          <p class="hidden sm:block text-[10px] text-slate-500 font-medium tracking-wider uppercase">{{ $settings['store_header_tagline'] ?? 'FROZEN FOOD BILLAAN' }}</p>
        </div>
      </a>

      <div class="flex items-center justify-end gap-1 sm:gap-3">
      <!-- Pesanan Saya -->
      <div>
        <button type="button" onclick="switchSettingsTab('semua')" id="navTabBtnPesanan" title="Pesanan Saya" aria-label="Pesanan Saya"
          class="px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-1.5 cursor-pointer text-slate-600 hover:text-slate-900 hover:bg-slate-100">
          <span class="material-symbols-outlined text-[17px]">local_shipping</span>
          <span>Pesanan Saya</span>
          @if(isset($orders) && $orders->count() > 0)
          <span class="px-1.5 py-0.2 bg-indigo-100 text-indigo-700 text-[10px] rounded-full font-mono font-bold">{{ $orders->count() }}</span>
          @endif
        </button>
      </div>

      <!-- Kanan: Akun Saya -->
      <div>
        <button type="button" onclick="switchSettingsTab('profil')" id="navTabBtnProfil" title="Akun Saya" aria-label="Akun Saya"
          class="px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-1.5 cursor-pointer bg-indigo-50 text-indigo-700 shadow-xs">
          <span class="material-symbols-outlined text-[17px]">manage_accounts</span>
          <span>Akun Saya</span>
        </button>
      </div>
    </div>
    </div>
  </header>

  <!-- Main Container -->
  <main class="max-w-4xl mx-auto w-full px-3 sm:px-6 py-3 sm:py-4 flex-1 flex flex-col min-h-0 overflow-hidden">
    
    <!-- Modern Centered Modal Alert for Notifications -->
    @if(session('auth_success'))
    <div id="authSuccessModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-300">
      <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-slate-100 transform scale-100 transition-all">
        <div class="w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 mx-auto flex items-center justify-center mb-4 shadow-sm shadow-emerald-500/10">
          <span class="material-symbols-outlined text-[34px]">check_circle</span>
        </div>
        <h3 class="text-base font-extrabold text-slate-900 tracking-tight">Berhasil!</h3>
        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
          {{ session('auth_success') }}
        </p>
        <div class="mt-6">
          <button type="button" onclick="closeAuthModalAlert('authSuccessModal')" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs font-bold shadow-md shadow-emerald-600/30 transition-all flex items-center justify-center gap-1.5 cursor-pointer">
            <span class="material-symbols-outlined text-[16px]">done</span>
            <span>Selesai</span>
          </button>
        </div>
      </div>
    </div>
    @endif

    @if($errors->has('profile_error') || $errors->has('login_error') || $errors->any())
    <div id="authErrorModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-300">
      <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-slate-100 transform scale-100 transition-all">
        <div class="w-16 h-16 rounded-2xl bg-rose-50 border border-rose-100 text-rose-600 mx-auto flex items-center justify-center mb-4 shadow-sm shadow-rose-500/10">
          <span class="material-symbols-outlined text-[34px]">error</span>
        </div>
        <h3 class="text-base font-extrabold text-slate-900 tracking-tight">Pemberitahuan</h3>
        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
          {{ $errors->first('profile_error') ?? $errors->first('login_error') ?? $errors->first() }}
        </p>
        <div class="mt-6">
          <button type="button" onclick="closeAuthModalAlert('authErrorModal')" class="w-full py-2.5 px-4 rounded-xl bg-slate-800 hover:bg-slate-900 active:scale-95 text-white text-xs font-bold transition-all flex items-center justify-center gap-1.5 cursor-pointer">
            <span>Tutup</span>
          </button>
        </div>
      </div>
    </div>
    @endif

    <script>
      function closeAuthModalAlert(id) {
        const el = document.getElementById(id);
        if (el) {
          el.classList.add('opacity-0', 'pointer-events-none');
          setTimeout(() => el.remove(), 250);
        }
      }
    </script>

    @if(Auth::check())
    <!-- TAMPILAN PENGATURAN SAAT SUDAH LOGIN (CARD CONTAINER DENGAN INTERNAL SCROLL) -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden flex flex-col flex-1 min-h-0">


      @php
        $countBelumBayar = isset($orders) ? $orders->where('payment_status', 'pending')->count() : 0;
        $countKemas = isset($orders) ? $orders->filter(function($o) {
            $st = $o->order_status ?? 'menunggu_konfirmasi';
            return ($st === 'pengemasan' || $st === 'menunggu_konfirmasi') && $o->payment_status === 'paid';
        })->count() : 0;
        $countAntar = isset($orders) ? $orders->where('payment_status', 'paid')->where('order_status', 'pengantaran')->count() : 0;
        $countSelesai = isset($orders) ? $orders->where('payment_status', 'paid')->where('order_status', 'selesai')->count() : 0;
      @endphp

      <!-- Navigation Sub-Tabs Khusus Pesanan (Segmented Pills Modern) -->
      <div id="pesananSubTabs" class="hidden px-4 pt-3.5 pb-3 border-b border-slate-100 bg-white shrink-0">
        <!-- Judul Bagian Transaksi -->
        <div class="flex items-center justify-between mb-2.5 px-0.5">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px] text-indigo-600">receipt_long</span>
            <h2 class="text-sm font-bold text-slate-900 tracking-tight">Transaksi</h2>
          </div>
          <span class="text-[11px] text-slate-400 font-medium">Status Pesanan</span>
        </div>

        <div class="flex items-center gap-1.5 p-1 bg-slate-100/90 rounded-2xl overflow-x-auto no-scrollbar">
          <!-- Tab 1: Belum Bayar -->
          <button type="button" onclick="switchSettingsTab('belum_bayar')" id="tabBtnBelumBayar" class="subtab-pill flex-1 py-2 px-3 text-xs font-extrabold rounded-xl transition-all flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer bg-white text-indigo-600 shadow-sm">
            <span class="material-symbols-outlined text-[17px] text-amber-500">pending_actions</span>
            <span>Belum Bayar</span>
            @if($countBelumBayar > 0)
            <span class="px-1.5 py-0.2 bg-amber-100 text-amber-800 text-[10px] rounded-full font-mono font-bold">{{ $countBelumBayar }}</span>
            @endif
          </button>

          <!-- Tab 2: Pengemasan -->
          <button type="button" onclick="switchSettingsTab('pengemasan')" id="tabBtnPengemasan" class="subtab-pill flex-1 py-2 px-3 text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer text-slate-600 hover:text-slate-900">
            <span class="material-symbols-outlined text-[17px] text-amber-500">inventory_2</span>
            <span>Pengemasan</span>
            @if($countKemas > 0)
            <span class="px-1.5 py-0.2 bg-amber-100 text-amber-800 text-[10px] rounded-full font-mono font-bold">{{ $countKemas }}</span>
            @endif
          </button>

          <!-- Tab 3: Pengantaran -->
          <button type="button" onclick="switchSettingsTab('pengantaran')" id="tabBtnPengantaran" class="subtab-pill flex-1 py-2 px-3 text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer text-slate-600 hover:text-slate-900">
            <span class="material-symbols-outlined text-[17px] text-indigo-500">local_shipping</span>
            <span>Pengantaran</span>
            @if($countAntar > 0)
            <span class="px-1.5 py-0.2 bg-indigo-100 text-indigo-800 text-[10px] rounded-full font-mono font-bold">{{ $countAntar }}</span>
            @endif
          </button>

          <!-- Tab 4: Selesai -->
          <button type="button" onclick="switchSettingsTab('selesai')" id="tabBtnSelesai" class="subtab-pill flex-1 py-2 px-3 text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer text-slate-600 hover:text-slate-900">
            <span class="material-symbols-outlined text-[17px] text-emerald-500">task_alt</span>
            <span>Selesai</span>
            @if($countSelesai > 0)
            <span class="px-1.5 py-0.2 bg-emerald-100 text-emerald-800 text-[10px] rounded-full font-mono font-bold">{{ $countSelesai }}</span>
            @endif
          </button>
        </div>
      </div>

      <!-- TAB 1: FORM PENGATURAN PROFIL -->
      <div id="tabContentProfil" class="flex flex-col flex-1 min-h-0">
        <!-- Form Pengaturan Akun dengan Scroll Internal Mandiri -->
        <form action="/katalog/profil" method="POST" class="flex flex-col flex-1 min-h-0">
          @csrf

          <!-- Scrollable Form Body -->
          <div class="p-5 sm:p-7 space-y-6 overflow-y-auto flex-1 min-h-0 custom-scrollbar">
            <div>
              <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2 mb-4">
                <span class="material-symbols-outlined text-indigo-600 text-[20px]">badge</span>
                <span>Identitas Pelanggan &amp; Kemitraan</span>
              </h2>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap / Nama Usaha *</label>
                  <div class="relative">
                    <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px]">person</span>
                    <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required class="w-full rounded-xl border-slate-200 pl-9 pr-3 py-2.5 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
                  </div>
                </div>

                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor WhatsApp Aktif *</label>
                  <div class="relative">
                    <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px]">phone</span>
                    <input type="tel" name="phone" value="{{ old('phone', Auth::user()->phone) }}" required class="w-full rounded-xl border-slate-200 pl-9 pr-3 py-2.5 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
                  </div>
                </div>

                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email (Akun)</label>
                  <div class="relative">
                    <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px]">mail</span>
                    <input type="email" value="{{ Auth::user()->email }}" disabled class="w-full rounded-xl border-slate-200 pl-9 pr-3 py-2.5 text-xs text-slate-400 bg-slate-50 font-medium cursor-not-allowed">
                  </div>
                </div>

                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Pelanggan *</label>
                  <select name="customer_type" required class="w-full rounded-xl border-slate-200 py-2.5 px-3 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
                    <option value="eceran" {{ Auth::user()->customer_type == 'eceran' ? 'selected' : '' }}>Konsumen Pribadi</option>
                    <option value="warung_mitra" {{ Auth::user()->customer_type == 'warung_mitra' ? 'selected' : '' }}>Reseller / Warung</option>
                    <option value="cafe" {{ Auth::user()->customer_type == 'cafe' ? 'selected' : '' }}>Cafe / Restoran</option>
                    <option value="lainnya" {{ Auth::user()->customer_type == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                  </select>
                </div>

                <div class="sm:col-span-2">
                  <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Pengiriman / Domisili Lengkap</label>
                  <div class="relative">
                    <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px]">home_pin</span>
                    <input type="text" name="address" value="{{ old('address', Auth::user()->address) }}" placeholder="Contoh: Jl. Raya Billaan RT 02, Kec. Proppo, Kab. Pamekasan" class="w-full rounded-xl border-slate-200 pl-9 pr-3 py-2.5 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
                  </div>
                </div>
              </div>
            </div>

            <div class="border-t border-slate-100 pt-6">
              <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2 mb-2">
                <span class="material-symbols-outlined text-indigo-600 text-[20px]">lock_reset</span>
                <span>Ubah Kata Sandi (Keamanan)</span>
              </h2>
              <p class="text-[11px] text-slate-500 mb-4">Kosongkan bagian ini jika Anda tidak ingin mengubah password akun Anda saat ini.</p>

              <div class="space-y-4">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1.5">Password Saat Ini</label>
                  <div class="relative">
                    <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px]">lock</span>
                    <input type="password" name="current_password" placeholder="••••••••" class="w-full max-w-md rounded-xl border-slate-200 pl-9 pr-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
                  </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Password Baru (Min. 6 Karakter)</label>
                    <div class="relative">
                      <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px]">key</span>
                      <input type="password" name="new_password" placeholder="••••••" class="w-full rounded-xl border-slate-200 pl-9 pr-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
                    </div>
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                    <div class="relative">
                      <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px]">check</span>
                      <input type="password" name="new_password_confirmation" placeholder="••••••" class="w-full rounded-xl border-slate-200 pl-9 pr-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Sticky Bottom Action Footer -->
          <div class="profile-action-footer grid grid-cols-2 sm:flex p-3 sm:p-4 sm:px-7 border-t border-slate-200 bg-slate-50 items-center sm:justify-end gap-2 sm:gap-3 shrink-0 rounded-b-3xl">
            <a href="/katalog" class="profile-footer-button px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-200/60 text-xs font-bold transition-colors flex items-center justify-center">
              <span class="sm:hidden">Kembali</span>
              <span class="hidden sm:inline">Kembali ke Katalog</span>
            </a>
            <button type="submit" class="profile-footer-button px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white text-xs font-bold rounded-xl shadow-md shadow-indigo-600/30 transition-all flex items-center gap-1.5 cursor-pointer">
              <span class="material-symbols-outlined text-[18px]">save</span>
              <span class="sm:hidden">Simpan</span>
              <span class="hidden sm:inline">Simpan Perubahan</span>
            </button>
          </div>
        </form>
      </div>

      <!-- TAB 2: STATUS & RIWAYAT PESANAN (PENGEMASAN, PENGANTARAN, SELESAI) -->
      <div id="tabContentPesanan" class="hidden flex flex-col flex-1 min-h-0">
        <div class="p-4 sm:p-6 overflow-y-auto flex-1 min-h-0 custom-scrollbar space-y-4">
          @if(isset($orders) && $orders->count() > 0)
            @foreach($orders as $ord)
              @php
                $oStatus = $ord->order_status ?? 'menunggu_konfirmasi';
                // Jika masih menunggu_konfirmasi tapi payment_status paid, anggap pengemasan jika belum diset
                if ($oStatus === 'menunggu_konfirmasi' && $ord->payment_status === 'paid') {
                    $oStatus = 'pengemasan';
                }

                // Tentukan step aktif
                // 1: Pengemasan (atau menunggu konfirmasi)
                // 2: Pengantaran
                // 3: Selesai
                $stepIndex = 1;
                if ($oStatus === 'pengantaran') {
                    $stepIndex = 2;
                } elseif ($oStatus === 'selesai') {
                    $stepIndex = 3;
                }
              @endphp

              <div class="order-card-item bg-white border border-slate-200/90 rounded-2xl p-4 sm:p-5 shadow-xs hover:shadow-md transition-all space-y-3.5" data-order-number="{{ $ord->order_number }}" data-order-status="{{ $oStatus }}" data-payment-status="{{ $ord->payment_status }}">
                <!-- Header Pesanan Minimalis & Proporsional -->
                <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-100">
                  <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                      <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                    </div>
                    <div class="min-w-0">
                      <span class="font-mono font-bold text-xs sm:text-sm text-slate-900 block truncate">{{ $ord->order_number }}</span>
                      <p class="text-[10px] text-slate-400 font-medium">
                        {{ $ord->created_at ? $ord->created_at->format('d M Y, H:i') : '-' }} • Metode: <strong class="text-slate-600 font-semibold">{{ $ord->delivery_method === 'courier' ? 'Diantar Kurir' : 'Ambil di Toko' }}</strong>
                      </p>
                    </div>
                  </div>

                  <div class="text-right shrink-0">
                    <span class="text-[10px] text-slate-400 block font-medium">Total Pembayaran</span>
                    <span class="font-mono font-extrabold text-sm sm:text-base text-indigo-600">
                      Rp {{ number_format($ord->total_amount, 0, ',', '.') }}
                    </span>
                  </div>
                </div>

                <!-- Daftar Item Produk (Modern Clean Card) -->
                @if(is_array($ord->items))
                <div class="space-y-2.5">
                  @foreach($ord->items as $it)
                    @if(!empty($it['is_shipping']))
                      <div class="flex items-center justify-between gap-3 bg-indigo-50/50 px-3 py-2 rounded-xl border border-indigo-100/80 text-xs">
                        <div class="flex items-center gap-2 text-indigo-800 font-semibold min-w-0">
                          <span class="material-symbols-outlined text-[16px] text-indigo-600 shrink-0">local_shipping</span>
                          <span class="truncate">{{ $it['name'] ?? 'Ongkos Kirim' }}</span>
                        </div>
                        <span class="font-mono font-bold shrink-0 {{ ($it['price'] ?? 0) > 0 ? 'text-slate-900' : 'text-emerald-600' }}">
                          {{ ($it['price'] ?? 0) > 0 ? 'Rp ' . number_format($it['price'], 0, ',', '.') : 'Gratis' }}
                        </span>
                      </div>
                      @continue
                    @endif
                    @php
                      $prodName = $it['name'] ?? 'Produk';
                      $prodModel = isset($products) ? ($products[$prodName] ?? null) : null;
                      $imgUrl = $it['image_url'] ?? ($prodModel ? $prodModel->image_url : null);
                      $unitPrice = $it['price'] ?? ($prodModel ? ($prodModel->promo_price ?: $prodModel->regular_price) : 0);
                      $itemQty = $it['qty'] ?? 1;
                      $lineTotal = $unitPrice * $itemQty;
                      $weightOrUnit = $prodModel->weight ?? 'pack';
                    @endphp
                    <div class="flex items-center justify-between gap-3 bg-slate-50/70 hover:bg-slate-50 p-2.5 sm:p-3 rounded-2xl border border-slate-100 transition-all">
                      <!-- Left: Foto & Info Produk -->
                      <div class="flex items-center gap-3 min-w-0">
                        <!-- Thumbnail Gambar Produk Berkualitas -->
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl bg-white overflow-hidden shrink-0 border border-slate-200/70 shadow-2xs flex items-center justify-center">
                          @if($imgUrl)
                            <img src="{{ $imgUrl }}" alt="{{ $prodName }}" class="w-full h-full object-cover">
                          @else
                            <span class="material-symbols-outlined text-slate-400 text-2xl">fastfood</span>
                          @endif
                        </div>

                        <!-- Judul, Harga Satuan, Qty -->
                        <div class="min-w-0">
                          <h4 class="font-extrabold text-xs sm:text-sm text-slate-900 truncate leading-snug">{{ $prodName }}</h4>
                          <p class="text-[11px] text-slate-500 font-medium mt-0.5">
                            Rp {{ number_format($unitPrice, 0, ',', '.') }} <span class="text-slate-400">/ {{ $weightOrUnit }}</span>
                          </p>
                          <div class="mt-1">
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md border border-slate-200 bg-white text-[10px] font-bold text-slate-600">
                              <span>Jumlah:</span>
                              <span class="text-indigo-600 font-extrabold">{{ $itemQty }}</span>
                            </span>
                          </div>
                        </div>
                      </div>

                      <!-- Right: Subtotal -->
                      <div class="text-right shrink-0 pl-2">
                        <span class="font-mono font-extrabold text-xs sm:text-sm text-slate-900">
                          Rp {{ number_format($lineTotal, 0, ',', '.') }}
                        </span>
                      </div>
                    </div>
                  @endforeach
                </div>
                @endif

                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pt-2.5 border-t border-slate-100">
                  @if($ord->customer_address)
                  <div class="text-[11px] text-slate-500 flex items-start gap-1.5 min-w-0">
                    <span class="material-symbols-outlined text-[15px] text-slate-400 shrink-0 mt-0.5">location_on</span>
                    <span class="truncate"><strong class="text-slate-700">Tujuan:</strong> {{ $ord->customer_address }}</span>
                  </div>
                  @else
                  <div></div>
                  @endif

                  @if($ord->payment_status === 'pending')
                  <div class="w-full sm:w-auto flex items-center justify-end gap-2 shrink-0">
                    <button type="button" onclick="confirmDeleteOrder('{{ $ord->order_number }}')" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-rose-200 bg-white px-3 py-2 text-xs font-bold text-rose-600 transition hover:border-rose-300 hover:bg-rose-50 active:scale-[0.98]">
                      <span class="material-symbols-outlined text-[16px]">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button" onclick="payPendingOrder('{{ $ord->order_number }}')" id="payBtn-{{ $ord->order_number }}" class="w-full sm:w-auto px-4 py-2 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 active:scale-95 text-white text-xs font-bold rounded-xl shadow-md shadow-indigo-600/25 transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                      <span class="material-symbols-outlined text-[16px]">account_balance_wallet</span>
                      <span>Bayar Sekarang</span>
                    </button>
                  </div>
                  @elseif($oStatus === 'pengantaran')
                  <div class="w-full sm:w-auto flex items-center justify-end gap-2 shrink-0">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 text-xs font-bold border border-blue-200">
                      <span class="material-symbols-outlined text-[16px] animate-pulse">local_shipping</span>
                      <span>Sedang Diantar (Lunas)</span>
                    </span>
                  </div>
                  @elseif($oStatus === 'pengemasan')
                  <div class="w-full sm:w-auto flex items-center justify-end gap-2 shrink-0">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 text-amber-700 text-xs font-bold border border-amber-200">
                      <span class="material-symbols-outlined text-[16px]">inventory_2</span>
                      <span>Sedang Dikemas (Lunas)</span>
                    </span>
                  </div>
                  @elseif($oStatus === 'selesai')
                  <div class="w-full sm:w-auto flex items-center justify-end gap-2 shrink-0">
                    <button type="button" onclick="confirmDeleteOrder('{{ $ord->order_number }}')" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-rose-200 bg-white px-3 py-2 text-xs font-bold text-rose-600 transition hover:border-rose-300 hover:bg-rose-50 active:scale-[0.98]">
                      <span class="material-symbols-outlined text-[16px]">delete</span>
                      <span>Hapus</span>
                    </button>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200">
                      <span class="material-symbols-outlined text-[16px]">check_circle</span>
                      <span>Pesanan Selesai</span>
                    </span>
                  </div>
                  @endif
                </div>
              </div>
            @endforeach
          @else
            <!-- Tampilan jika belum ada pesanan sama sekali -->
            <div class="text-center py-12 px-4">
              <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-3xl">shopping_basket</span>
              </div>
              <h3 class="text-sm font-bold text-slate-800">Belum Ada Riwayat Pesanan</h3>
              <p class="text-xs text-slate-400 max-w-sm mx-auto mt-1">Anda belum melakukan pesanan di Ilham Jaya. Mulai belanja produk frozen food lezat sekarang!</p>
              <a href="/katalog" class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-md shadow-indigo-600/30 transition-all cursor-pointer">
                <span class="material-symbols-outlined text-[16px]">storefront</span>
                <span>Belanja ke Katalog</span>
              </a>
            </div>
          @endif
        </div>

        <!-- Sticky Bottom Footer for Tab Pesanan -->
        <div class="p-4 sm:px-7 border-t border-slate-200 bg-slate-50 flex items-center justify-between shrink-0 rounded-b-3xl">
          <p class="text-[11px] text-slate-500 hidden sm:block">Status diperbarui berkala sesuai persiapan di gudang & pengiriman armada Ilham Jaya.</p>
          <a href="/katalog" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-200/60 text-xs font-bold transition-colors">
            Kembali ke Katalog
          </a>
        </div>
      </div>
    </div>

    @else
    <!-- TAMPILAN HALAMAN SAAT BELUM LOGIN (HALAMAN PENUH BUKAN POPUP) -->
    <div class="max-w-md mx-auto bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden p-6 sm:p-8">
      <div class="text-center mb-6">
        <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center">
          <span class="material-symbols-outlined text-3xl">manage_accounts</span>
        </div>
        <h1 class="text-lg font-black text-slate-900">Pengaturan Akun</h1>
        <p class="text-xs text-slate-500 mt-1">Silakan masuk ke akun pelanggan / mitra Anda untuk membuka halaman pengaturan.</p>
      </div>

      <form action="/katalog/login" method="POST" class="space-y-4">
        @csrf
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Terdaftar *</label>
          <div class="relative">
            <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px]">mail</span>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full rounded-xl border-slate-200 pl-9 pr-3 py-2.5 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi (Password) *</label>
          <div class="relative">
            <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px]">lock</span>
            <input type="password" name="password" required placeholder="••••••••" class="w-full rounded-xl border-slate-200 pl-9 pr-3 py-2.5 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
          </div>
        </div>

        <div class="flex items-center justify-between text-xs">
          <label class="flex items-center gap-2 text-slate-600 cursor-pointer">
            <input type="checkbox" name="remember" class="rounded text-indigo-600 focus:ring-indigo-600">
            <span>Ingat Saya</span>
          </label>
          <a href="/katalog" class="text-indigo-600 hover:underline font-semibold">Kembali ke Katalog</a>
        </div>

        <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white font-bold rounded-xl shadow-md shadow-indigo-600/30 transition-all flex items-center justify-center gap-2 text-xs cursor-pointer mt-2">
          <span class="material-symbols-outlined text-[18px]">login</span>
          <span>Masuk ke Pengaturan</span>
        </button>
      </form>
    </div>
    @endif

  </main>

  <!-- Modal Pop-up Status & Konfirmasi Pembayaran -->
  <div id="paymentPopupModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm px-4 transition-opacity duration-200" onclick="if (event.target === this) closePaymentPopup(false)">
    <div id="paymentPopupCard" class="w-full max-w-md rounded-3xl bg-white p-6 sm:p-7 shadow-2xl border border-slate-100 text-center transform scale-95 opacity-0 transition-all duration-200">
      <div id="paymentPopupIconWrap" class="w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center bg-rose-50 text-rose-500">
        <span id="paymentPopupIcon" class="material-symbols-outlined text-[34px]">error</span>
      </div>

      <div id="paymentPopupOrderBadge" class="hidden inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-mono font-bold mb-3">
        <span class="material-symbols-outlined text-[14px] text-slate-400">receipt_long</span>
        <span id="paymentPopupOrderText"></span>
      </div>

      <h3 id="paymentPopupTitle" class="text-lg sm:text-xl font-extrabold text-slate-900 mb-2">Pembayaran Gagal</h3>
      <p id="paymentPopupMessage" class="text-sm text-slate-600 leading-relaxed whitespace-pre-line mb-6"></p>

      <div id="paymentPopupActions" class="flex flex-col-reverse sm:flex-row gap-2.5">
        <button type="button" id="paymentPopupCancelBtn" onclick="closePaymentPopup(false)"
          class="hidden flex-1 px-4 py-3 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-bold hover:bg-slate-50 active:scale-[0.98] transition-all">
          Batal
        </button>
        <button type="button" id="paymentPopupConfirmBtn" onclick="closePaymentPopup(true)"
          class="flex-1 px-4 py-3 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 active:scale-[0.98] transition-all shadow-sm">
          Mengerti
        </button>
      </div>
    </div>
  </div>

  <script>
    function switchSettingsTab(tabName) {
      const tabProfil = document.getElementById('tabContentProfil');
      const tabPesanan = document.getElementById('tabContentPesanan');

      const pesananSubTabs = document.getElementById('pesananSubTabs');

      // Daftar tombol status pesanan
      const tabButtons = {
        'belum_bayar': document.getElementById('tabBtnBelumBayar'),
        'pengemasan': document.getElementById('tabBtnPengemasan'),
        'pengantaran': document.getElementById('tabBtnPengantaran'),
        'selesai': document.getElementById('tabBtnSelesai')
      };

      // Reset semua status active tombol status (Segmented pill style)
      Object.keys(tabButtons).forEach(key => {
        const btn = tabButtons[key];
        if (btn) {
          btn.className = 'subtab-pill flex-1 py-2 px-3 text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer text-slate-600 hover:text-slate-900';
        }
      });

      // Normalisasi tab jika dari luar masuk 'pesanan' atau 'semua' arahkan ke 'belum_bayar'
      if (tabName === 'pesanan' || tabName === 'semua') {
        tabName = 'belum_bayar';
      }

      // Aktifkan tombol status yang dipilih jika bukan profil
      if (tabButtons[tabName]) {
        tabButtons[tabName].className = 'subtab-pill flex-1 py-2 px-3 text-xs font-extrabold rounded-xl transition-all flex items-center justify-center gap-1.5 whitespace-nowrap cursor-pointer bg-white text-indigo-600 shadow-sm';
      }

      // Update tab navbar atas
      const navProfil = document.getElementById('navTabBtnProfil');
      const navPesanan = document.getElementById('navTabBtnPesanan');
      if (navProfil && navPesanan) {
        if (tabName === 'profil') {
          navProfil.className = 'px-3 py-1.5 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-1.5 cursor-pointer bg-indigo-50 text-indigo-700 shadow-xs';
          navPesanan.className = 'px-3 py-1.5 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-1.5 cursor-pointer text-slate-600 hover:text-slate-900 hover:bg-slate-100';
        } else {
          navPesanan.className = 'px-3 py-1.5 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-1.5 cursor-pointer bg-indigo-50 text-indigo-700 shadow-xs';
          navProfil.className = 'px-3 py-1.5 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center gap-1.5 cursor-pointer text-slate-600 hover:text-slate-900 hover:bg-slate-100';
        }
      }

      if (tabName === 'profil') {
        if (tabProfil) tabProfil.classList.remove('hidden');
        if (tabPesanan) tabPesanan.classList.add('hidden');
        if (pesananSubTabs) pesananSubTabs.classList.add('hidden');
      } else {
        if (tabProfil) tabProfil.classList.add('hidden');
        if (tabPesanan) tabPesanan.classList.remove('hidden');
        if (pesananSubTabs) pesananSubTabs.classList.remove('hidden');

        // Filter daftar kartu pesanan berdasarkan status
        filterOrdersByStatus(tabName);
      }
    }

    function filterOrdersByStatus(status) {
      const items = document.querySelectorAll('.order-card-item');
      const emptyMsg = document.getElementById('filterEmptyMessage');
      let visibleCount = 0;

      items.forEach(card => {
        const itemOrderStatus = card.getAttribute('data-order-status');
        const itemPaymentStatus = card.getAttribute('data-payment-status');

        let isMatch = false;

        if (status === 'belum_bayar') {
          isMatch = (itemPaymentStatus === 'pending');
        } else if (status === 'pengemasan') {
          isMatch = (itemPaymentStatus === 'paid' && (itemOrderStatus === 'pengemasan' || itemOrderStatus === 'menunggu_konfirmasi'));
        } else if (status === 'pengantaran') {
          isMatch = (itemPaymentStatus === 'paid' && itemOrderStatus === 'pengantaran');
        } else if (status === 'selesai') {
          isMatch = (itemPaymentStatus === 'paid' && itemOrderStatus === 'selesai');
        }

        if (isMatch) {
          card.classList.remove('hidden');
          visibleCount++;
        } else {
          card.classList.add('hidden');
        }
      });

      if (emptyMsg) {
        if (visibleCount === 0 && items.length > 0) {
          emptyMsg.classList.remove('hidden');
        } else {
          emptyMsg.classList.add('hidden');
        }
      }
    }

    let paymentPopupCallbacks = { onConfirm: null, onCancel: null };

    /**
     * Menampilkan pop-up modern untuk status/error/konfirmasi pembayaran.
     */
    function showPaymentPopup({
      type = 'error',
      title = 'Informasi Pembayaran',
      message = '',
      orderNumber = '',
      confirmText = 'Mengerti',
      cancelText = '',
      onConfirm = null,
      onCancel = null
    }) {
      const modal = document.getElementById('paymentPopupModal');
      const card = document.getElementById('paymentPopupCard');
      const iconWrap = document.getElementById('paymentPopupIconWrap');
      const icon = document.getElementById('paymentPopupIcon');
      const orderBadge = document.getElementById('paymentPopupOrderBadge');
      const orderText = document.getElementById('paymentPopupOrderText');
      const titleEl = document.getElementById('paymentPopupTitle');
      const messageEl = document.getElementById('paymentPopupMessage');
      const cancelBtn = document.getElementById('paymentPopupCancelBtn');
      const confirmBtn = document.getElementById('paymentPopupConfirmBtn');

      const themes = {
        error: {
          wrap: 'w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center bg-rose-50 text-rose-500 ring-1 ring-rose-100',
          icon: 'cancel',
          btn: 'flex-1 px-4 py-3 rounded-xl bg-rose-600 text-white text-sm font-bold hover:bg-rose-700 active:scale-[0.98] transition-all shadow-sm shadow-rose-200'
        },
        warning: {
          wrap: 'w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center bg-amber-50 text-amber-500 ring-1 ring-amber-100',
          icon: 'warning',
          btn: 'flex-1 px-4 py-3 rounded-xl bg-amber-600 text-white text-sm font-bold hover:bg-amber-700 active:scale-[0.98] transition-all shadow-sm shadow-amber-200'
        },
        demo: {
          wrap: 'w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100',
          icon: 'payments',
          btn: 'flex-1 px-4 py-3 rounded-xl bg-indigo-600 text-white text-sm font-bold hover:bg-indigo-700 active:scale-[0.98] transition-all shadow-sm shadow-indigo-200'
        }
      };

      const theme = themes[type] || themes.error;
      iconWrap.className = theme.wrap;
      icon.textContent = theme.icon;
      confirmBtn.className = theme.btn;

      if (orderNumber) {
        orderText.textContent = orderNumber;
        orderBadge.classList.remove('hidden');
      } else {
        orderBadge.classList.add('hidden');
      }

      titleEl.textContent = title;
      messageEl.textContent = message;
      confirmBtn.textContent = confirmText;

      if (cancelText) {
        cancelBtn.textContent = cancelText;
        cancelBtn.classList.remove('hidden');
      } else {
        cancelBtn.classList.add('hidden');
      }

      paymentPopupCallbacks = { onConfirm, onCancel };

      modal.classList.remove('hidden');
      modal.classList.add('flex');
      requestAnimationFrame(() => {
        card.classList.remove('scale-95', 'opacity-0');
        card.classList.add('scale-100', 'opacity-100');
      });
    }

    function closePaymentPopup(confirmed = false) {
      const modal = document.getElementById('paymentPopupModal');
      const card = document.getElementById('paymentPopupCard');
      if (!modal || modal.classList.contains('hidden')) return;

      const { onConfirm, onCancel } = paymentPopupCallbacks;
      paymentPopupCallbacks = { onConfirm: null, onCancel: null };

      card.classList.remove('scale-100', 'opacity-100');
      card.classList.add('scale-95', 'opacity-0');

      setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        if (confirmed && typeof onConfirm === 'function') {
          onConfirm();
        } else if (!confirmed && typeof onCancel === 'function') {
          onCancel();
        }
      }, 160);
    }

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closePaymentPopup(false);
    });

    // Fungsi Pembayaran Langsung Pesanan Belum Bayar (Snap Midtrans)
    async function payPendingOrder(orderNumber) {
      const btn = document.getElementById('payBtn-' + orderNumber);
      let originalHtml = '';
      if (btn) {
        originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = `<span class="material-symbols-outlined text-[16px] animate-spin">progress_activity</span><span>Memproses...</span>`;
      }

      const restorePayButton = () => {
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = originalHtml;
        }
      };

      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

      try {
        const response = await fetch(`/katalog/payment/token/${orderNumber}`, {
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          }
        });
        const data = await response.json();

        if (!data.success) {
          showPaymentPopup({
            type: 'error',
            title: 'Gagal Memuat Pembayaran',
            message: data.message || 'Gagal memuat detail pembayaran.',
            orderNumber,
            confirmText: 'Tutup'
          });
          restorePayButton();
          return;
        }

        const snapToken = data.snap_token;

        // Simulasi Demo jika Midtrans belum diset
        if (data.is_demo || !snapToken || snapToken.startsWith('demo_token_')) {
          showPaymentPopup({
            type: 'demo',
            title: 'Mode Simulasi Pembayaran',
            message: 'Kunci Midtrans Server Key belum aktif di panel Admin.\nApakah Anda ingin menyelesaikan pembayaran simulasi ini secara otomatis?',
            orderNumber,
            cancelText: 'Batal',
            confirmText: 'Lanjutkan Pembayaran',
            onConfirm: async () => {
              try {
                await fetch(`/katalog/payment/complete/${orderNumber}`, {
                  method: 'POST',
                  headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                  },
                  body: JSON.stringify({ payment_type: 'demo_simulasi' })
                });
                window.location.href = '/katalog/pengaturan?tab=pengemasan';
              } catch (err) {
                console.error(err);
                restorePayButton();
                showPaymentPopup({
                  type: 'error',
                  title: 'Koneksi Bermasalah',
                  message: 'Terjadi kesalahan jaringan saat menyelesaikan simulasi pembayaran.',
                  orderNumber,
                  confirmText: 'Tutup'
                });
              }
            },
            onCancel: restorePayButton
          });
          return;
        }

        if (typeof window.snap === 'undefined') {
          showPaymentPopup({
            type: 'warning',
            title: 'Layanan Pembayaran Belum Siap',
            message: 'Snap Midtrans SDK belum siap atau terblokir ad-blocker. Silakan refresh halaman lalu coba lagi.',
            orderNumber,
            confirmText: 'Mengerti'
          });
          restorePayButton();
          return;
        }

        window.snap.pay(snapToken, {
          onSuccess: function(result) {
            fetch(`/katalog/payment/complete/${orderNumber}`, {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
              },
              body: JSON.stringify({ result: result })
            }).finally(() => {
              window.location.href = '/katalog/pengaturan?tab=pengemasan';
            });
          },
          onPending: function(result) {
            window.location.href = '/katalog/pengaturan?tab=belum_bayar';
          },
          onError: function(result) {
            showPaymentPopup({
              type: 'error',
              title: 'Pembayaran Gagal',
              message: 'Pembayaran gagal atau dibatalkan oleh sistem. Silakan periksa metode pembayaran Anda dan coba kembali.',
              orderNumber,
              confirmText: 'Tutup'
            });
            restorePayButton();
          },
          onClose: function() {
            restorePayButton();
          }
        });

      } catch (err) {
        console.error(err);
        showPaymentPopup({
          type: 'error',
          title: 'Koneksi Bermasalah',
          message: 'Terjadi kesalahan jaringan saat memproses pembayaran. Pastikan koneksi internet Anda stabil.',
          orderNumber,
          confirmText: 'Tutup'
        });
        restorePayButton();
      }
    }

    function confirmDeleteOrder(orderNumber) {
      showPaymentPopup({
        type: 'warning',
        title: 'Hapus Riwayat Pesanan?',
        message: `Pesanan ${orderNumber} akan dihapus dari riwayat akun Anda.`,
        orderNumber,
        confirmText: 'Ya, Hapus',
        cancelText: 'Batal',
        onConfirm: async () => {
          try {
            const response = await fetch(`/katalog/pesanan/${encodeURIComponent(orderNumber)}`, {
              method: 'DELETE',
              headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
              }
            });
            const data = await response.json();

            if (!response.ok || !data.success) {
              showPaymentPopup({
                type: 'error',
                title: 'Gagal Menghapus',
                message: data.message || 'Pesanan tidak dapat dihapus.',
                orderNumber,
                confirmText: 'Tutup'
              });
              return;
            }

            const card = document.querySelector(`[data-order-number="${CSS.escape(orderNumber)}"]`);

            if (card) {
              card.classList.add('opacity-0', 'scale-[0.98]', 'transition-all', 'duration-200');
              setTimeout(() => {
                card.remove();

                const activeButton = document.querySelector('.subtab-pill.bg-white.text-indigo-600');
                const activeTab = activeButton?.id === 'tabBtnPengemasan'
                  ? 'pengemasan'
                  : activeButton?.id === 'tabBtnPengantaran'
                    ? 'pengantaran'
                    : activeButton?.id === 'tabBtnSelesai'
                      ? 'selesai'
                      : 'belum_bayar';

                filterOrdersByStatus(activeTab);

                const url = new URL(window.location.href);
                url.searchParams.set('tab', activeTab);
                window.history.replaceState({}, '', url);
              }, 200);
            }
          } catch (error) {
            showPaymentPopup({
              type: 'error',
              title: 'Gagal Menghapus',
              message: 'Terjadi kendala saat menghapus pesanan.',
              orderNumber,
              confirmText: 'Tutup'
            });
          }
        }
      });
    }

    // Auto open tab pesanan jika URL ada parameter ?tab=...
    document.addEventListener('DOMContentLoaded', () => {
      const urlParams = new URLSearchParams(window.location.search);
      const tabParam = urlParams.get('tab');
      if (tabParam && ['semua', 'pesanan', 'belum_bayar', 'pengemasan', 'pengantaran', 'selesai', 'profil'].includes(tabParam)) {
        switchSettingsTab(tabParam === 'pesanan' || tabParam === 'semua' ? 'belum_bayar' : tabParam);
      }
    });

    function syncMobileViewportHeight() {
      if (!window.visualViewport) return;
      const viewportHeight = window.visualViewport.height;
      document.documentElement.style.setProperty('--app-height', `${viewportHeight}px`);
    }

    syncMobileViewportHeight();
    window.addEventListener('resize', syncMobileViewportHeight);
    if (window.visualViewport) {
      window.visualViewport.addEventListener('resize', syncMobileViewportHeight);
      window.visualViewport.addEventListener('scroll', syncMobileViewportHeight);
    }

    document.addEventListener('focusin', (event) => {
      if (window.innerWidth > 480 || !event.target.matches('input, textarea, select')) return;
      setTimeout(() => {
        event.target.scrollIntoView({ block: 'center', behavior: 'smooth' });
      }, 250);
    });
  </script>
</body>
</html>
