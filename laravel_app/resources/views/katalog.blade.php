<!DOCTYPE html><html class="scroll-smooth" lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<link rel="icon" type="image/png" href="{{ asset('images/tab/Ilham%20Jaya%20Frozen%20Food.png') }}">
<title>Katalog Resmi Agen Sosis Ilham Jaya Frozen Food - Billaan Pamekasan</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- Tailwind CSS v3 with Plugins -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@200..700,0..1&amp;display=swap" rel="stylesheet">
<!-- Midtrans Snap Pop-up SDK -->
@php
  $snapJsUrl = ($settings['midtrans_is_production'] ?? '0') == '1' 
    ? 'https://app.midtrans.com/snap/snap.js' 
    : 'https://app.sandbox.midtrans.com/snap/snap.js';
  $midtransClientKey = $settings['midtrans_client_key'] ?? '';
@endphp
<script src="{{ $snapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
<style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .font-num {
      font-family: 'Inter', sans-serif;
    }
    .product-card {
      transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .product-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 30px -10px rgba(15, 23, 42, 0.08), 0 4px 6px -4px rgba(15, 23, 42, 0.04);
    }
    /* Auto-hide Scrollbar: Muncul saat di-scroll atau di-hover, hilang saat diam */
    .autohide-scrollbar {
      scrollbar-width: thin;
      scrollbar-color: transparent transparent;
      transition: scrollbar-color 0.4s ease;
    }
    .autohide-scrollbar:hover,
    .autohide-scrollbar.is-scrolling {
      scrollbar-color: #cbd5e1 transparent;
    }
    .autohide-scrollbar::-webkit-scrollbar {
      height: 6px;
      width: 6px;
    }
    .autohide-scrollbar::-webkit-scrollbar-track {
      background: transparent;
    }
    .autohide-scrollbar::-webkit-scrollbar-thumb {
      background-color: transparent;
      border-radius: 9999px;
      transition: background-color 0.4s ease;
    }
    .autohide-scrollbar:hover::-webkit-scrollbar-thumb,
    .autohide-scrollbar.is-scrolling::-webkit-scrollbar-thumb {
      background-color: #cbd5e1;
    }
    .autohide-scrollbar::-webkit-scrollbar-thumb:hover {
      background-color: #94a3b8;
    }

    .hide-scrollbar::-webkit-scrollbar {
      display: none;
    }
    .hide-scrollbar {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col justify-between selection:bg-indigo-600 selection:text-white">
<!-- BEGIN: Top Status Notification Bar -->
<aside class="bg-slate-900 text-slate-300 text-xs py-1.5 sm:py-2 px-3 sm:px-4 border-b border-slate-800 relative z-30">
<div class="max-w-7xl mx-auto flex items-center justify-between gap-2">
<div class="flex items-center gap-2 sm:gap-3 text-[10px] sm:text-xs min-w-0">
<span class="inline-flex items-center gap-1.5 bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 px-2 sm:px-2.5 py-0.5 rounded-full font-semibold whitespace-nowrap shrink-0">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
          {{ $settings['store_hours'] ?? 'Buka 07.30 - 21.00' }}
        </span>
<a href="mailto:{{ $settings['store_email'] ?? 'IlhamJaya@gmail.com' }}" title="{{ $settings['store_email'] ?? 'IlhamJaya@gmail.com' }}" class="inline-flex items-center gap-1.5 text-slate-300 hover:text-white transition-colors font-medium min-w-0">
  <span class="material-symbols-outlined text-[16px] sm:text-[15px] text-amber-400 shrink-0">mail</span>
  <span class="hidden sm:inline truncate">{{ $settings['store_email'] ?? 'IlhamJaya@gmail.com' }}</span>
</a>
</div>
<div class="flex items-center gap-2 sm:gap-3 text-[10px] sm:text-[11px] shrink-0">
  <span class="hidden lg:inline-flex items-center gap-1 text-slate-400 font-medium">
    <span class="material-symbols-outlined text-[13px] text-emerald-400">local_shipping</span>
    <span>Kurir COD ({{ $settings['courier_schedule'] ?? '10.00 & 16.30' }})</span>
  </span>

  <span class="hidden lg:inline text-slate-700">|</span>

  <!-- Social Media Icons (TikTok, YouTube, Facebook, Instagram) -->
  <div class="flex items-center gap-1.5 sm:gap-2">
    <!-- TikTok -->
    <a href="{{ $settings['tiktok_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="w-6 h-6 rounded-full bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center transition-colors" title="TikTok Ilham Jaya">
      <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
        <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.29 0 .58.04.86.12V9.42a6.34 6.34 0 0 0-.86-.06 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V9a8.16 8.16 0 0 0 4.77 1.52v-3.4c-.4-.01-.79-.16-1-.43z"/>
      </svg>
    </a>

    <!-- YouTube -->
    <a href="{{ $settings['youtube_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="w-6 h-6 rounded-full bg-slate-800 hover:bg-rose-600 text-slate-300 hover:text-white flex items-center justify-center transition-colors" title="YouTube Ilham Jaya">
      <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
      </svg>
    </a>

    <!-- Facebook -->
    <a href="{{ $settings['facebook_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="w-6 h-6 rounded-full bg-slate-800 hover:bg-blue-600 text-slate-300 hover:text-white flex items-center justify-center transition-colors" title="Facebook Ilham Jaya">
      <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
      </svg>
    </a>

    <!-- Instagram -->
    <a href="{{ $settings['instagram_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="w-6 h-6 rounded-full bg-slate-800 hover:bg-gradient-to-tr hover:from-amber-500 hover:via-rose-500 hover:to-purple-600 text-slate-300 hover:text-white flex items-center justify-center transition-colors" title="Instagram Ilham Jaya">
      <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
      </svg>
    </a>
  </div>
</div>
</div>
</aside>
<!-- END: Top Status Bar -->

<!-- Modern Centered Modal Alert for Notifications -->
@if(session('auth_success'))
<div id="authSuccessModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-300">
  <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-slate-100 transform scale-100 transition-all">
    <!-- Icon Circle -->
    <div class="w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 mx-auto flex items-center justify-center mb-4 shadow-sm shadow-emerald-500/10">
      <span class="material-symbols-outlined text-[34px]">check_circle</span>
    </div>
    
    <!-- Title & Subtitle -->
    <h3 class="text-base font-extrabold text-slate-900 tracking-tight">Berhasil!</h3>
    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
      {{ session('auth_success') }}
    </p>

    <!-- Action Button -->
    <div class="mt-6">
      <button type="button" onclick="closeAuthModalAlert('authSuccessModal')" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs font-bold shadow-md shadow-emerald-600/30 transition-all flex items-center justify-center gap-1.5 cursor-pointer">
        <span class="material-symbols-outlined text-[16px]">done</span>
        <span>Selesai</span>
      </button>
    </div>
  </div>
</div>
@endif

@if($errors->has('login_error'))
<div id="authErrorModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-300">
  <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-slate-100 transform scale-100 transition-all">
    <div class="w-16 h-16 rounded-2xl bg-rose-50 border border-rose-100 text-rose-600 mx-auto flex items-center justify-center mb-4 shadow-sm shadow-rose-500/10">
      <span class="material-symbols-outlined text-[34px]">error</span>
    </div>
    <h3 class="text-base font-extrabold text-slate-900 tracking-tight">Pemberitahuan</h3>
    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
      {{ $errors->first('login_error') }}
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
<!-- BEGIN: Main Header & Nav -->
<header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs">
<div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-2.5 sm:py-3.5 flex items-center justify-between gap-2 sm:gap-6">
<!-- Brand Logo matching Admin Dashboard DropX style -->
<div class="flex items-center gap-2 sm:gap-3 shrink-0">
<div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full overflow-hidden bg-white flex items-center justify-center shadow-sm shadow-indigo-500/20 ring-1 ring-slate-200">
  @if(!empty($settings['admin_logo']))
    <img src="{{ asset('storage/' . $settings['admin_logo']) }}" alt="Logo {{ $settings['store_header_name'] ?? 'Ilham Jaya' }}" class="w-full h-full object-contain">
  @else
    <img src="{{ asset('images/tab/Ilham%20Jaya%20Frozen%20Food.png') }}" alt="Logo {{ $settings['store_header_name'] ?? 'Ilham Jaya' }}" class="w-full h-full object-contain">
  @endif
        </div>
<div class="hidden sm:block">
<h1 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight leading-tight">{{ $settings['store_header_name'] ?? 'Ilham Jaya' }}</h1>
<p class="text-[10px] text-slate-500 font-medium tracking-wider uppercase">{{ $settings['store_header_tagline'] ?? 'FROZEN FOOD BILLAAN' }}</p>
</div>
</div>
<!-- Search Input matching dashboard header style -->
<div class="flex flex-1 max-w-lg mx-1 sm:mx-4">
<div class="relative w-full group">
<span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px] group-focus-within:text-indigo-600 pointer-events-none transition-colors">
search
</span>
<input id="katalogSearchInput" oninput="searchCatalogProducts(this.value)" class="w-full bg-slate-50 hover:bg-white border border-slate-200 rounded-xl py-2 pl-9 pr-8 text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition-all font-medium" placeholder="Cari sosis, nugget, kentang..." type="text">
<button type="button" id="clearSearchBtn" onclick="clearCatalogSearch()" class="hidden absolute inset-y-0 right-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
  <span class="material-symbols-outlined text-[16px]">cancel</span>
</button>
</div>
</div>
<!-- Action Buttons -->
<div class="flex items-center gap-7 sm:gap-9">


<!-- Cart Trigger Button: Keranjang Belanja -->
<button class="relative flex items-center justify-center gap-1.5 sm:gap-2 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white text-xs sm:text-sm font-bold px-2.5 sm:px-4 py-2 sm:py-2.5 rounded-full shadow-md shadow-indigo-600/30 hover:shadow-indigo-600/40 transition-all shrink-0 cursor-pointer" id="cartOpenBtn" onclick="toggleCart()" aria-label="Keranjang">
  <span class="material-symbols-outlined text-[18px] sm:text-[20px]" style="font-variation-settings: 'FILL' 1;">shopping_cart</span>
  <span class="hidden sm:inline tracking-wide">Keranjang</span>
  <span class="bg-amber-400 text-slate-900 text-[10px] sm:text-[11px] font-num font-extrabold px-1.5 py-0.5 rounded-full min-w-[20px] text-center shadow-xs hidden" id="headerCartCount">0</span>
  <span class="hidden" id="headerCartTotal">0</span>
</button>

<!-- Auth Buttons: Masuk & Daftar / Profil User -->
<div class="relative" id="userMenuContainer">
  <button type="button" onclick="toggleUserDropdown(event)" class="flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-full {{ Auth::check() ? 'bg-gradient-to-tr from-indigo-600 to-indigo-500 text-white font-bold text-xs shadow-sm shadow-indigo-600/30 ring-2 ring-indigo-200' : 'bg-blue-50 hover:bg-blue-100 text-blue-600' }} transition-all focus:outline-none cursor-pointer" title="Menu Akun">
    @if(Auth::check())
      <span>{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}</span>
    @else
      <span class="material-symbols-outlined text-[24px] sm:text-[26px]" style="font-variation-settings: 'FILL' 1;">account_circle</span>
    @endif
  </button>

  <!-- Dropdown Menu Premium & Rapi -->
  <div id="userDropdownMenu" class="hidden absolute right-0 mt-2.5 w-60 bg-white rounded-2xl shadow-2xl border border-slate-100/80 p-2 z-50 text-xs font-semibold animate-in fade-in zoom-in-95 duration-150">
    @if(Auth::check())
      <!-- User Info Header -->
      <div class="p-3 bg-gradient-to-br from-indigo-50/70 via-slate-50 to-amber-50/40 rounded-2xl mb-1.5 border border-indigo-100/50">
        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-indigo-600 to-indigo-500 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-sm shadow-indigo-500/20 uppercase tracking-tight">
            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
          </div>
          <div class="min-w-0 flex-1">
            <p class="font-extrabold text-slate-900 text-xs truncate leading-tight">{{ Auth::user()->name }}</p>
            <p class="text-[10px] text-slate-400 font-mono truncate mt-0.5">{{ Auth::user()->email }}</p>
          </div>
        </div>
        <div class="mt-2.5 pt-2 border-t border-indigo-100/40 flex items-center justify-between text-[10px]">
          <span class="text-slate-400 font-medium">Status Akun</span>
          <span class="px-2 py-0.5 rounded-full font-bold uppercase tracking-wider {{ Auth::user()->customer_type == 'warung_mitra' ? 'bg-amber-100/80 text-amber-800' : (Auth::user()->customer_type == 'cafe' ? 'bg-indigo-100/80 text-indigo-800' : (Auth::user()->customer_type == 'lainnya' ? 'bg-purple-100/80 text-purple-800' : 'bg-emerald-100/80 text-emerald-800')) }}">
            {{ Auth::user()->customer_type == 'warung_mitra' ? 'Reseller / Warung' : (Auth::user()->customer_type == 'cafe' ? 'Cafe / Restoran' : (Auth::user()->customer_type == 'lainnya' ? 'Lainnya' : 'Konsumen Pribadi')) }}
          </span>
        </div>
      </div>

      <!-- Menu Items -->
      <div class="space-y-0.5">
        <a href="/katalog/pengaturan" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-slate-700 hover:bg-slate-50 hover:text-indigo-600 transition-all cursor-pointer group">
          <div class="w-7 h-7 rounded-lg bg-slate-100 group-hover:bg-indigo-50 text-slate-500 group-hover:text-indigo-600 flex items-center justify-center transition-colors">
            <span class="material-symbols-outlined text-[17px]">person</span>
          </div>
          <div class="flex-1 text-left">
            <span class="block font-bold">Akun Saya</span>
            <span class="block text-[10px] font-normal text-slate-400">Profil & info pengiriman</span>
          </div>
          <span class="material-symbols-outlined text-slate-300 text-[16px] group-hover:translate-x-0.5 transition-transform">chevron_right</span>
        </a>



        <div class="my-1 border-t border-slate-100"></div>

        <form id="logoutForm" action="/katalog/logout" method="POST" class="m-0 hidden">
          @csrf
        </form>
        <button type="button" onclick="openLogoutModal()" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-rose-600 hover:bg-rose-50 transition-all cursor-pointer group text-left">
          <div class="w-7 h-7 rounded-lg bg-rose-50 group-hover:bg-rose-100 text-rose-500 flex items-center justify-center transition-colors">
            <span class="material-symbols-outlined text-[17px]">logout</span>
          </div>
          <span class="font-bold flex-1">Keluar</span>
        </button>
      </div>
    @else
      <!-- Guest Menu -->
      <div class="p-3 bg-slate-50 rounded-xl mb-1.5 border border-slate-100 text-center">
        <div class="w-8 h-8 mx-auto rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center mb-1.5">
          <span class="material-symbols-outlined text-lg">account_circle</span>
        </div>
        <p class="font-bold text-slate-800 text-xs">Selamat Datang!</p>
        <p class="text-[10px] text-slate-400 mt-0.5">Masuk atau daftar untuk belanja & diskon mitra.</p>
      </div>

      <div class="space-y-1">
        <button onclick="openAuthModal('login')" class="w-full flex items-center justify-center gap-1.5 py-2 px-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition-all cursor-pointer">
          <span class="material-symbols-outlined text-[16px]">login</span>
          <span>Masuk</span>
        </button>
        <button onclick="openAuthModal('register')" class="w-full flex items-center justify-center gap-1.5 py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl transition-all cursor-pointer">
          <span class="material-symbols-outlined text-[16px]">person_add</span>
          <span>Daftar Akun Baru</span>
        </button>
      </div>
    @endif
  </div>
</div>
</div>
</div>
</header>
<!-- END: Main Header & Nav -->
<!-- BEGIN: Hero Showcase Section (Tech / SaaS Style) -->
<section class="relative bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 text-white border-b border-slate-800 overflow-hidden py-6">
<div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-600/20 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute top-1/2 -right-32 w-96 h-96 bg-cyan-500/15 rounded-full blur-3xl pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-10 items-center">
<!-- Banner Carousel Container (On Mobile: ORDER 1 -> Top; On Desktop: lg:order-2 -> Right Side) -->
<div class="lg:col-span-5 relative order-1 lg:order-2">
<!-- Banner Carousel Container (Full-height Premium Glassmorphism Design) -->
<div class="relative rounded-[24px] sm:rounded-[28px] overflow-hidden shadow-2xl border border-slate-700/80 bg-[#070b14] h-72 xs:h-80 sm:h-[400px] w-full group ring-1 ring-white/10">

@foreach($banners as $index => $b)
<div class="hero-slide absolute inset-0 transition-opacity duration-700 ease-in-out {{ $index === 0 ? 'opacity-100 z-10' : 'opacity-0 pointer-events-none z-0' }}" data-slide="{{ $index }}">
  <img alt="{{ $b->title }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 brightness-[0.92]" src="{{ $b->image_url }}" loading="eager">
  <!-- Soft Ambient Overlay -->
  <div class="absolute inset-0 bg-gradient-to-t from-[#070b14] via-[#070b14]/20 to-black/30 pointer-events-none"></div>

  <!-- Top Left Pill Badge (Tagline / Keunggulan) -->
  @if($b->tagline)
  <div class="absolute top-3 sm:top-4 left-3 sm:left-4 bg-slate-900/90 backdrop-blur-md border border-cyan-500/40 rounded-full px-2.5 sm:px-3 py-0.5 sm:py-1 flex items-center gap-1.5 text-cyan-300 shadow-lg text-[10px] sm:text-[11px] font-semibold">
    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
    <span>{{ $b->tagline }}</span>
  </div>
  @endif

  <!-- Top Right Pill Badge (Favorite / Diskon) -->
  @if($b->badge_top_right)
  <div class="absolute top-3 sm:top-4 right-3 sm:right-4 bg-gradient-to-r from-amber-500 via-orange-500 to-amber-500 text-slate-950 rounded-full px-3 sm:px-3.5 py-0.5 sm:py-1 text-[10px] sm:text-xs font-extrabold shadow-lg tracking-tight">
    {{ $b->badge_top_right }}
  </div>
  @endif

  <!-- Bottom Floating Showcase Bar (Matches Reference Screenshot Exactly) -->
  <div class="absolute bottom-3 sm:bottom-4 inset-x-3 sm:inset-x-4 bg-slate-900/90 backdrop-blur-xl border border-slate-700/70 rounded-xl sm:rounded-2xl p-2.5 sm:p-3.5 flex items-center justify-between shadow-2xl">
    <div class="pr-2 sm:pr-3 truncate">
      <div class="text-xs sm:text-sm font-bold text-white flex items-center gap-1.5 sm:gap-2 truncate">
        @if($b->badge_type)
        <span class="bg-indigo-600 text-white text-[9px] sm:text-[10px] px-1.5 sm:px-2 py-0.5 rounded-md sm:rounded-lg font-bold shrink-0 tracking-wide shadow-xs">{{ $b->badge_type }}</span>
        @endif
        <span class="truncate font-headline-sm text-xs sm:text-sm text-white">{{ $b->title }}</span>
      </div>
    </div>
    <button onclick="addToCart('{{ addslashes($b->title) }}', {{ $b->price }}, '{{ addslashes($b->image_url) }}')" class="bg-indigo-600 hover:bg-indigo-500 active:scale-95 text-white text-[11px] sm:text-xs font-bold px-3 sm:px-4 py-2 sm:py-2.5 rounded-lg sm:rounded-xl transition-all flex items-center gap-1 sm:gap-1.5 shadow-md shadow-indigo-600/30 shrink-0">
      <span>Keranjang</span>
      <span class="material-symbols-outlined text-[14px] sm:text-[15px]">shopping_bag</span>
    </button>
  </div>
</div>
@endforeach

<!-- Navigation Arrows (Left & Right) -->
<button onclick="changeHeroSlide(-1)" class="absolute left-2 sm:left-3 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-slate-900/80 hover:bg-slate-900 text-white flex items-center justify-center transition-all z-20 backdrop-blur-md border border-slate-700/60 shadow-lg active:scale-90" aria-label="Slide Sebelumnya">
  <span class="material-symbols-outlined text-base sm:text-lg">chevron_left</span>
</button>
<button onclick="changeHeroSlide(1)" class="absolute right-2 sm:right-3 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-slate-900/80 hover:bg-slate-900 text-white flex items-center justify-center transition-all z-20 backdrop-blur-md border border-slate-700/60 shadow-lg active:scale-90" aria-label="Slide Selanjutnya">
  <span class="material-symbols-outlined text-base sm:text-lg">chevron_right</span>
</button>

</div>

<!-- Slider Navigation Dots (Placed cleanly right below the carousel banner) -->
<div class="flex items-center justify-center gap-2 mt-3" id="heroDotsContainer">
  @foreach($banners as $index => $b)
  <button onclick="goToHeroSlide({{ $index }})" class="hero-dot {{ $index === 0 ? 'w-6 bg-indigo-500' : 'w-2 bg-slate-700 hover:bg-slate-500' }} h-1.5 rounded-full transition-all"></button>
  @endforeach
</div>

</div>

<!-- Text Section (On Mobile: ORDER 2 -> Below Banner; On Desktop: lg:order-1 -> Left Side) -->
<div class="lg:col-span-7 space-y-5 sm:space-y-6 order-2 lg:order-1">
<h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-[1.15] text-white">
  {{ $settings['hero_title'] ?? 'Agen Sosis Ilham Jaya Frozen Food Madura' }}
</h1>
<p class="text-slate-300 text-xs sm:text-base leading-relaxed max-w-xl font-normal">
  {{ $settings['store_tagline'] ?? 'Penyedia tangan pertama sosis bakar sapi jumbo kualitas pabrik, bratwurst, nugget, dan olahan beku premium untuk mitra warung, cafe, dan pedagang keliling di Madura. Rantai beku -18°C terjamin optimal.' }}
</p>
@php
  $heroWaEnabled = ($settings['hero_wa_enabled'] ?? '1') == '1';
  $heroPromoEnabled = ($settings['hero_promo_enabled'] ?? '1') == '1';
  $heroWaNumber = !empty($settings['hero_wa_number']) ? $settings['hero_wa_number'] : ($settings['whatsapp_number'] ?? '6281234567890');
  $heroWaMessage = $settings['hero_wa_message'] ?? 'Halo Cak Ilham, saya mau order grosir frozen food';
@endphp
@if($heroWaEnabled || $heroPromoEnabled)
<div class="grid {{ ($heroWaEnabled && $heroPromoEnabled) ? 'grid-cols-2 max-w-xl' : 'grid-cols-1 max-w-sm' }} gap-2 sm:gap-3 pt-1">
@if($heroWaEnabled)
<a class="flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-500 active:scale-95 text-white font-bold text-xs sm:text-sm px-4 sm:px-6 py-3.5 rounded-xl shadow-lg shadow-emerald-950/40 transition-all text-center w-full" href="https://wa.me/{{ $heroWaNumber }}?text={{ rawurlencode($heroWaMessage) }}" target="_blank">
<span class="material-symbols-outlined text-lg sm:text-xl shrink-0">chat</span>
<span class="truncate sm:overflow-visible">{{ $settings['hero_wa_text'] ?? 'Pesan Grosir (WA)' }}</span>
</a>
@endif
@if($heroPromoEnabled)
<a class="flex items-center justify-center gap-2 bg-white/10 hover:bg-white/15 active:scale-95 text-white border border-slate-700 font-semibold text-xs sm:text-sm px-4 sm:px-6 py-3.5 rounded-xl transition-all backdrop-blur-sm text-center w-full cursor-pointer" 
   href="{{ $settings['hero_promo_link'] ?? '#katalog-produk' }}"
   @if(str_starts_with($settings['hero_promo_link'] ?? '#katalog-produk', '#'))
   onclick="const target = document.querySelector('{{ $settings['hero_promo_link'] ?? '#katalog-produk' }}'); if (target) { event.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }"
   @endif>
<span class="material-symbols-outlined text-base sm:text-lg text-amber-400 shrink-0">local_fire_department</span>
<span class="truncate sm:overflow-visible">{{ $settings['hero_promo_text'] ?? 'Cek Promo Hari Ini' }}</span>
</a>
@endif
</div>
@endif
<div class="pt-2 grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-x-3 sm:gap-x-5 gap-y-2 text-[11px] sm:text-xs text-slate-300 font-medium">
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-emerald-400 text-base shrink-0">check_circle</span> <span>100% Halal MUI</span></span>
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-cyan-400 text-base shrink-0">ac_unit</span> <span>Jaminan Dingin -18°C</span></span>
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-amber-400 text-base shrink-0">local_shipping</span> <span>Gratis Antar Billaan &amp; Proppo</span></span>
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-indigo-400 text-base shrink-0">verified</span> <span>Harga Tangan Pertama Pabrik</span></span>
</div>
</div>

</div>
</div>
</section>
<!-- END: Hero Showcase Section -->
<!-- BEGIN: Category Showcase Section (Matching Reference Design) -->
<section class="bg-gradient-to-b from-[#fcfbf9] to-slate-50 border-b border-slate-200/80 py-6" id="katalog-kategori">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Penjelasan / Header di Atasnya -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
      <div>
        <div class="flex items-center gap-2">
          <span class="w-2.5 h-2.5 rounded-full bg-indigo-600 animate-pulse shrink-0"></span>
          <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Kategori Pilihan Frozen Food</h2>
        </div>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Pilih kategori olahan beku favorit Anda di bawah ini untuk melihat daftar produk lengkap siap kirim.</p>
      </div>
      <div class="flex items-center justify-between sm:justify-end gap-2 w-full sm:w-auto">
        <span class="text-xs font-bold text-slate-600 bg-white border border-slate-200 shadow-2xs px-3.5 py-1.5 rounded-xl flex items-center gap-1.5">
          <span class="material-symbols-outlined text-sm text-indigo-600">tune</span>
          <span>{{ $categories->count() }} Kategori Menu</span>
        </span>

        <!-- Tombol Geser Kiri & Kanan (Desktop & Laptop) -->
        <div class="flex items-center gap-1">
          <button type="button" onclick="scrollCategoryCards(-260)" class="w-8 h-8 rounded-xl bg-white border border-slate-200 hover:bg-indigo-50 hover:text-indigo-600 text-slate-600 flex items-center justify-center transition-all shadow-2xs active:scale-95" title="Geser ke Kiri">
            <span class="material-symbols-outlined text-lg">chevron_left</span>
          </button>
          <button type="button" onclick="scrollCategoryCards(260)" class="w-8 h-8 rounded-xl bg-white border border-slate-200 hover:bg-indigo-50 hover:text-indigo-600 text-slate-600 flex items-center justify-center transition-all shadow-2xs active:scale-95" title="Geser ke Kanan">
            <span class="material-symbols-outlined text-lg">chevron_right</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Category Cards Carousel / Row (Matching Reference Screenshot: White Rounded Cards + Circular Food Image) -->
    <div class="relative">
      <div class="flex items-stretch gap-3.5 sm:gap-4 overflow-x-auto pb-3 pt-1 scroll-smooth select-none cursor-grab active:cursor-grabbing autohide-scrollbar" id="catalogCategoryCards">
        @foreach($categories as $cat)
        <button 
          type="button"
          onclick="filterCategory('{{ $cat->slug }}', this)" 
          data-category-slug="{{ $cat->slug }}"
          class="category-card shrink-0 w-36 xs:w-40 sm:w-44 bg-white rounded-3xl p-4 sm:p-5 flex flex-col items-center text-center transition-all duration-200 cursor-pointer group shadow-sm hover:shadow-md border-2 {{ $loop->first ? 'border-rose-500 ring-2 ring-rose-500/20 active-card' : 'border-transparent hover:border-slate-200' }}"
        >
          <!-- Circular Image Container with Soft Shadow -->
          <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full overflow-hidden bg-slate-100 mb-3.5 ring-4 ring-slate-50 group-hover:scale-105 transition-transform duration-300 shadow-inner flex items-center justify-center">
            @if($cat->image_url)
              <img src="{{ $cat->image_url }}" alt="" onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex')" class="w-full h-full object-cover object-center pointer-events-none">
              <div class="hidden w-full h-full bg-indigo-50 text-indigo-600 items-center justify-center font-bold">
                <span class="material-symbols-outlined text-2xl sm:text-3xl">{{ $cat->icon ?? 'fastfood' }}</span>
              </div>
            @else
              <div class="w-full h-full bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                <span class="material-symbols-outlined text-2xl sm:text-3xl">{{ $cat->icon ?? 'fastfood' }}</span>
              </div>
            @endif
          </div>

          <!-- Category Title -->
          <h4 class="text-xs sm:text-sm font-extrabold text-slate-900 group-hover:text-indigo-600 transition-colors line-clamp-1 leading-snug">
            {{ $cat->name }}
          </h4>

          <!-- Items Count -->
          <span class="text-[11px] sm:text-xs text-slate-400 font-medium mt-1 font-num">
            {{ $cat->count }} items
          </span>
        </button>
        @endforeach
      </div>
    </div>

  </div>
</section>
<!-- END: Category Showcase Section -->
<!-- BEGIN: Main Catalog Grid (Modern Clean Dashboard Card Style) -->
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex-1 w-full py-4" id="katalog-produk">
<!-- Section Control Header -->
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-200 pb-4">
<div>
<div class="flex items-center gap-2">
<span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
<h3 class="text-lg font-bold text-slate-900 tracking-tight">Katalog Frozen Food Siap Kirim Hari Ini</h3>
</div>
<p class="text-xs text-slate-500 mt-0.5">Distribusi harian untuk penjual sosis bakar, cafe, toko kelontong &amp; konsumsi keluarga.</p>
</div>
<div class="flex items-center gap-2 self-start sm:self-auto">
<span class="text-xs text-slate-600 bg-white border border-slate-200 shadow-2xs px-3 py-1.5 rounded-lg flex items-center gap-1.5">
<span class="material-symbols-outlined text-sm text-cyan-600">ac_unit</span>
        Suhu Freezer: <strong class="text-slate-900 font-num">-18.4°C Dingin Optimal</strong>
</span>
<span class="text-xs text-slate-600 bg-white border border-slate-200 px-3 py-1.5 rounded-lg font-medium">
        8 Varian Unggulan
      </span>
</div>
</div>
<!-- Dynamic Product Cards Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-5 gap-y-4" data-purpose="product-catalog-grid">
@forelse($products as $prod)
<article data-category="{{ $prod->category_slug }}" class="product-card bg-white rounded-2xl border border-slate-200/90 overflow-hidden flex flex-col justify-between relative group shadow-xs">
<div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
<img alt="{{ $prod->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ $prod->image_url }}">
<div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent pointer-events-none"></div>

<div class="absolute top-2.5 left-2.5 flex flex-col gap-1 z-10">
  @if($prod->highlight_badge)
  <span class="bg-indigo-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-md shadow-xs">
    {{ $prod->highlight_badge }}
  </span>
  @endif

  @if($prod->regular_price && $prod->regular_price > $prod->promo_price)
  @php
    $discountPercent = round((($prod->regular_price - $prod->promo_price) / $prod->regular_price) * 100);
  @endphp
  <span class="bg-rose-500 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-md shadow-xs flex items-center gap-1 w-fit animate-pulse">
    <span>🔥 Promo -{{ $discountPercent }}%</span>
  </span>
  @endif
</div>

@if($prod->stock_badge)
<span class="absolute top-2.5 right-2.5 {{ $prod->stock_status == 'low' ? 'bg-amber-50 text-amber-700 border-amber-300' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }} border text-[10px] font-semibold px-2 py-0.5 rounded-md z-10 shadow-xs">
  {{ $prod->stock_badge }}
</span>
@endif

<button class="heart-button absolute right-2.5 bottom-2.5 bg-white/95 hover:bg-white text-slate-400 hover:text-rose-500 p-1.5 rounded-lg transition-all shadow-sm z-10" onclick="toggleHeart(this)" title="Simpan favorit">
  <span class="material-symbols-outlined text-base">favorite</span>
</button>
</div>

<div class="p-4 flex-1 flex flex-col justify-between">
<div>
  <div class="flex items-center justify-between text-[11px] text-slate-400 font-semibold uppercase tracking-wider mb-1">
    <span>{{ $prod->category_name }}</span>
    <span class="text-slate-500 lowercase font-medium">{{ $prod->weight }}</span>
  </div>
  <h4 class="text-sm font-bold text-slate-900 line-clamp-1 group-hover:text-indigo-600 transition-colors">
    {{ $prod->name }}
  </h4>
  <div class="flex items-center gap-1.5 mt-1.5 text-xs">
    <span class="inline-flex items-center gap-1 text-[11px] font-semibold {{ $prod->stock_status == 'low' ? 'text-amber-600' : 'text-emerald-600' }}">
      <span class="material-symbols-outlined text-[13px] {{ $prod->stock_status == 'low' ? 'text-amber-500' : 'text-emerald-500' }}">inventory_2</span>
      <span>Stok: <strong class="font-bold text-slate-800">{{ $prod->stock_badge ?: 'Ready Stock' }}</strong></span>
    </span>
  </div>
</div>

<div class="mt-4 pt-3 border-t border-slate-100">
  @if($prod->regular_price && $prod->regular_price > $prod->promo_price)
  <div class="flex items-center flex-nowrap gap-1.5 text-[11px] text-slate-400 leading-none mb-1.5 font-mono">
    <span class="line-through whitespace-nowrap">Rp {{ number_format($prod->regular_price, 0, ',', '.') }}</span>
    <span class="text-[10px] font-bold text-rose-600 bg-rose-50 border border-rose-200 px-1.5 py-0.5 rounded leading-none whitespace-nowrap">Promo</span>
  </div>
  @endif
  <div class="flex items-end justify-between gap-2">
    <div class="min-w-0">
      <div class="text-base font-extrabold text-slate-900 font-num whitespace-nowrap">Rp {{ number_format($prod->promo_price, 0, ',', '.') }}</div>
      @if($prod->wholesale_note)
      <div class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 rounded inline-block mt-0.5">
        {{ $prod->wholesale_note }}
      </div>
      @endif
    </div>
    <button class="h-9 px-3.5 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white rounded-xl text-xs font-semibold flex items-center gap-1 transition-all shadow-xs shrink-0" onclick="addToCart('{{ addslashes($prod->name) }}', {{ $prod->promo_price }}, '{{ addslashes($prod->image_url) }}')">
      <span class="material-symbols-outlined text-base">add</span>
      <span>Keranjang</span>
    </button>
  </div>
</div>
</div>
</article>
@empty
<div class="col-span-full bg-white rounded-2xl border border-slate-200 p-12 text-center">
  <span class="material-symbols-outlined text-4xl text-slate-300">inventory_2</span>
  <h3 class="text-sm font-bold text-slate-700 mt-2">Produk sedang disiapkan</h3>
  <p class="text-xs text-slate-400 mt-1">Silakan cek kembali dalam beberapa saat.</p>
</div>
@endforelse
<!-- Search Not Found State -->
<div id="noSearchMatchResult" class="hidden col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center">
  <span class="material-symbols-outlined text-4xl text-slate-300">search_off</span>
  <h3 class="text-sm font-bold text-slate-700 mt-2">Produk tidak ditemukan</h3>
  <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci lain seperti "sosis", "nugget", "kentang", dll.</p>
</div>
</div>
<!-- Modern Feature Cards (Trust Badges Dashboard-Style) -->
<div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-5">
<div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs flex items-start gap-4">
<div class="w-11 h-11 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center shrink-0 border border-cyan-100">
<span class="material-symbols-outlined text-2xl">ac_unit</span>
</div>
<div>
<h4 class="text-sm font-bold text-slate-900">Jaminan Dingin Rantai Beku</h4>
<p class="text-xs text-slate-500 mt-1 leading-relaxed">Dikemas thermal bubble wrap + ice pack khusus. Menjaga kualitas produk tidak asam atau berlendir sampai di tangan mitra.</p>
</div>
</div>
<div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs flex items-start gap-4">
<div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100">
<span class="material-symbols-outlined text-2xl">local_shipping</span>
</div>
<div>
<h4 class="text-sm font-bold text-slate-900">COD &amp; Kurir Cepat Madura</h4>
<p class="text-xs text-slate-500 mt-1 leading-relaxed">Pengiriman cepat wilayah Proppo, Pamekasan Kota, Camplong &amp; Omben. Atau ambil langsung di gerai agen Billaan.</p>
</div>
</div>
<div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs flex items-start gap-4">
<div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 border border-indigo-100">
<span class="material-symbols-outlined text-2xl">verified</span>
</div>
<div>
<h4 class="text-sm font-bold text-slate-900">Harga Agen Tangan Pertama</h4>
<p class="text-xs text-slate-500 mt-1 leading-relaxed">Margin keuntungan reseller 25-35%. Dilengkapi panduan takaran oles saus bakar dan konsultasi warung gratis.</p>
</div>
</div>
</div>
</main>
<!-- END: Main Catalog Grid -->
<!-- BEGIN: Cart Modal Dialog (Centered) -->
<div aria-labelledby="slide-over-title" aria-modal="true" class="fixed inset-0 z-50 overflow-y-auto hidden" id="cartDrawer" role="dialog">
<div class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs transition-opacity" onclick="toggleCart()"></div>
<div class="min-h-full flex items-center justify-center p-3 sm:p-4">
<div class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[90vh] z-10 animate-in fade-in zoom-in-95 duration-200">
<!-- Header matching Tombol Pesan Theme (Indigo) -->
<div class="p-4 sm:p-5 border-b border-indigo-500/30 bg-indigo-600 text-white flex items-center justify-between shrink-0 shadow-sm">
<div class="flex items-center gap-3">
<button type="button" id="cartBackBtn" onclick="goToCartStep('items')" class="hidden text-indigo-100 hover:text-white hover:bg-white/15 p-1 rounded-xl transition-colors cursor-pointer mr-0.5" title="Kembali ke keranjang">
  <span class="material-symbols-outlined text-[22px]">arrow_back</span>
</button>
<div class="w-10 h-10 rounded-2xl bg-white/20 backdrop-blur-xs flex items-center justify-center text-white shadow-inner border border-white/20">
<span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">shopping_bag</span>
</div>
<div>
<h3 class="text-sm sm:text-base font-bold text-white tracking-tight leading-tight" id="cartDrawerTitle">Keranjang Belanja Frozen</h3>
<p class="text-[10px] sm:text-[11px] text-indigo-100 font-medium tracking-wider uppercase" id="cartDrawerSubtitle">FROZEN FOOD BILLAAN</p>
</div>
</div>
<button class="text-indigo-200 hover:text-white hover:bg-white/15 p-1.5 rounded-xl transition-colors cursor-pointer" onclick="toggleCart()">
<span class="material-symbols-outlined text-[22px]">close</span>
</button>
</div>

<!-- ================= STEP 1: DAFTAR KERANJANG ================= -->
<div id="cartStepItems" class="flex flex-col flex-1 overflow-hidden">
  <!-- Items Container -->
  <div class="flex-1 overflow-y-auto p-4 sm:p-5 space-y-3 divide-y divide-slate-100 autohide-scrollbar" id="cartItemList">
    <div class="py-12 px-4 text-center">
      <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
        <span class="material-symbols-outlined text-3xl">shopping_cart</span>
      </div>
      <h4 class="text-sm font-bold text-slate-700">Keranjang Belanja Masih Kosong</h4>
      <p class="text-xs text-slate-400 mt-1 max-w-xs mx-auto">Klik tombol <strong>+ Keranjang</strong> pada produk di katalog untuk menambahkan pesanan Anda.</p>
    </div>
  </div>

  <!-- Footer Step 1: Total & Tombol Checkout -->
  <div class="p-4 sm:p-5 border-t border-slate-200 bg-slate-50 space-y-3 shrink-0" id="cartStep1Footer">
    <div class="flex justify-between items-center">
      <span class="text-xs font-semibold text-slate-600">Estimasi Total Belanja:</span>
      <span class="text-base sm:text-lg font-extrabold text-slate-900 font-num" id="drawerTotal">Rp 0</span>
    </div>

    <button type="button" onclick="goToCartStep('checkout')" id="proceedCheckoutBtn" class="w-full flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white font-bold py-3 px-4 rounded-xl text-center shadow-md shadow-indigo-600/20 transition-all text-xs sm:text-sm cursor-pointer disabled:opacity-50 disabled:pointer-events-none">
      <span>Lanjut ke Checkout</span>
      <span class="material-symbols-outlined text-lg">arrow_forward</span>
    </button>
  </div>
</div>

<!-- ================= STEP 2: CHECKOUT & PEMBAYARAN ================= -->
<div id="cartStepCheckout" class="hidden flex flex-col flex-1 overflow-hidden">
  <div class="flex-1 overflow-y-auto p-4 sm:p-5 space-y-4 autohide-scrollbar">
    <!-- Ringkasan Singkat Pesanan -->
    <div class="bg-indigo-50/70 border border-indigo-100 rounded-2xl p-3.5 space-y-2">
      <div class="flex items-center justify-between text-xs font-bold text-indigo-900">
        <span class="flex items-center gap-1.5">
          <span class="material-symbols-outlined text-[18px] text-indigo-600">receipt_long</span>
          Ringkasan Pesanan (<span id="checkoutItemCount">0</span> item)
        </span>
        <button type="button" onclick="goToCartStep('items')" class="text-indigo-600 hover:text-indigo-800 text-[11px] underline">Ubah</button>
      </div>
      <div id="checkoutMiniSummary" class="text-xs text-slate-600 space-y-1 border-t border-indigo-100/80 pt-2 font-medium"></div>
    </div>

    <!-- Delivery Mode -->
    @php
      $pickupEnabled = ($settings['checkout_pickup_enabled'] ?? '1') == '1';
      $courierEnabled = ($settings['checkout_courier_enabled'] ?? '1') == '1';
      if (!$pickupEnabled && !$courierEnabled) {
          $pickupEnabled = true;
      }
      $defaultDelivery = $pickupEnabled ? 'pickup' : 'kurir';
    @endphp
    <div>
      <label class="block text-xs font-bold text-slate-700 mb-1.5">Metode Pengambilan / Kirim:</label>
      <div class="grid {{ ($pickupEnabled && $courierEnabled) ? 'grid-cols-2' : 'grid-cols-1' }} gap-2 text-xs">
        @if($pickupEnabled)
        <label class="flex items-center gap-2 p-2.5 bg-white rounded-xl border border-slate-200 cursor-pointer font-medium text-slate-700 has-[:checked]:border-indigo-600 has-[:checked]:ring-1 has-[:checked]:ring-indigo-600">
          <input {{ $defaultDelivery === 'pickup' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-600" name="delivery" type="radio" value="pickup" onchange="updateCheckoutTotals()">
          <span>{{ $settings['pickup_option_label'] ?? '🏪 Ambil Toko' }}</span>
        </label>
        @endif
        @if($courierEnabled)
        <label class="flex items-center gap-2 p-2.5 bg-white rounded-xl border border-slate-200 cursor-pointer font-medium text-slate-700 has-[:checked]:border-indigo-600 has-[:checked]:ring-1 has-[:checked]:ring-indigo-600">
          <input {{ $defaultDelivery === 'kurir' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-600" name="delivery" type="radio" value="kurir" onchange="updateCheckoutTotals()">
          <span>{{ $settings['courier_option_label'] ?? '🛵 Kurir COD' }}</span>
        </label>
        @endif
      </div>
    </div>

    <!-- Pickup Store Info (Shown when Ambil Toko is selected) -->
    <div id="pickupInfoFields" class="{{ $defaultDelivery === 'pickup' ? '' : 'hidden' }} space-y-2.5 bg-slate-50 border border-slate-200/80 rounded-2xl p-3.5">
      <div class="bg-indigo-50/90 border border-indigo-200/80 rounded-xl p-3 flex items-start gap-2.5">
        <span class="material-symbols-outlined text-[18px] text-indigo-600 shrink-0 mt-0.5">storefront</span>
        <div class="text-[11px] leading-relaxed">
          <p class="font-bold text-indigo-900">{{ $settings['pickup_info_title'] ?? 'Ambil Langsung di Toko (Gratis Ongkir)' }}</p>
          <p class="text-indigo-800/90 mt-0.5">{{ $settings['pickup_info_note'] ?? 'Pesanan Anda kami siapkan dan jaga tetap beku di freezer. Silakan datang langsung ke toko sesuai jam operasional.' }}</p>
        </div>
      </div>

      <div class="bg-white border border-slate-200/80 rounded-xl p-3 space-y-1.5 text-[11px] text-slate-600">
        <div class="flex items-start gap-2">
          <span class="material-symbols-outlined text-[15px] text-indigo-600 shrink-0 mt-0.5">location_on</span>
          <span class="leading-relaxed">{{ $settings['store_address_detail'] ?? 'Jl. Raya Billaan (Dekat Pertigaan Pasar Billaan), Desa Billaan, Kecamatan Proppo, Kabupaten Pamekasan, Madura - Jawa Timur 69363' }}</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">schedule</span>
          <span class="font-semibold text-slate-800">{{ $settings['store_hours'] ?? 'Buka 07.30 - 21.00' }}</span>
        </div>
      </div>
    </div>

    <!-- Courier Ongkir Info & Address (Shown only when Kurir COD is selected) -->
    <div id="courierDeliveryFields" class="{{ $defaultDelivery === 'kurir' ? '' : 'hidden' }} space-y-3 bg-slate-50 border border-slate-200/80 rounded-2xl p-3.5">
      <div class="bg-emerald-50/90 border border-emerald-200/80 rounded-xl p-3 flex items-start gap-2.5">
        <span class="material-symbols-outlined text-[18px] text-emerald-600 shrink-0 mt-0.5">local_shipping</span>
        <div class="text-[11px] leading-relaxed">
          <p class="font-bold text-emerald-900">{{ $settings['courier_ongkir_title'] ?? 'Ongkos Kirim Ramah & Menyesuaikan Jarak' }}</p>
          <p class="text-emerald-800/90 mt-0.5">{{ $settings['courier_ongkir_note'] ?? 'Biaya ongkir sangat terjangkau menyesuaikan jarak lokasi Anda. Tarif pastinya kami infokan dulu via WhatsApp sebelum kurir berangkat, dan dibayar di tempat saat pesanan tiba.' }}</p>
        </div>
      </div>

      <div>
        <label for="checkoutCustomerAddress" class="block text-xs font-bold text-slate-700 mb-1">{{ $settings['courier_address_label'] ?? 'Alamat Lengkap Pengiriman *' }}</label>
        <textarea id="checkoutCustomerAddress" rows="2" oninput="document.getElementById('checkoutAddressError').classList.add('hidden')" placeholder="{{ $settings['courier_address_placeholder'] ?? 'Dusun / Jalan, RT/RW, Desa, Kecamatan, patokan...' }}" class="w-full text-xs rounded-xl border-slate-200 bg-white py-2 px-3 text-slate-800 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600">{{ Auth::check() ? (Auth::user()->address ?? '') : '' }}</textarea>
        <p id="checkoutAddressError" class="hidden text-[11px] text-rose-600 font-semibold mt-1">Alamat pengiriman wajib diisi jika diantar kurir.</p>
      </div>
    </div>

  </div>

  <!-- Footer Step 2: Total & Pilihan Tombol Bayar -->
  <div class="p-4 sm:p-5 border-t border-slate-200 bg-slate-50 space-y-3.5 shrink-0">
    <!-- Shipping Info & Total Calculation -->
    <div class="space-y-1.5">
      <div id="checkoutPickupSummaryRow" class="{{ $defaultDelivery === 'pickup' ? '' : 'hidden' }} flex justify-between items-center text-xs text-slate-600">
        <span>Ongkos Kirim:</span>
        <span class="font-bold text-indigo-700 bg-indigo-50 border border-indigo-200 px-2 py-0.5 rounded-lg text-[11px]">{{ $settings['pickup_ongkir_badge'] ?? 'Gratis • Ambil di Toko' }}</span>
      </div>
      <div id="checkoutShippingSummaryRow" class="{{ $defaultDelivery === 'kurir' ? '' : 'hidden' }} flex justify-between items-center text-xs text-slate-600">
        <span>Ongkos Kirim:</span>
        <span class="font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-lg text-[11px]">{{ $settings['courier_ongkir_badge'] ?? 'Ramah • Bayar di Tempat / Info WA' }}</span>
      </div>
      <div class="flex justify-between items-center">
        <span class="text-xs font-semibold text-slate-600">Total Pembayaran:</span>
        <span class="text-base sm:text-lg font-extrabold text-slate-900 font-num" id="checkoutDrawerTotal">Rp 0</span>
      </div>
    </div>

    <!-- Checkout Button: Midtrans (QRIS/VA) -->
    <div>
      <!-- Midtrans Snap Online Payment Button -->
      <button type="button" onclick="payWithMidtrans()" id="midtransPayBtn" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-500 hover:to-indigo-600 active:scale-95 text-white font-bold py-3 px-4 rounded-xl text-center shadow-md shadow-indigo-600/20 transition-all text-sm cursor-pointer">
        <span class="material-symbols-outlined text-lg">payments</span>
        <span>Bayar Sekarang</span>
      </button>
    </div>

    <p class="text-[10px] text-slate-400 text-center flex items-center justify-center gap-1">
      <span class="material-symbols-outlined text-[13px] text-indigo-600">verified_user</span>
      <span>Pembayaran aman &amp; terverifikasi otomatis dengan notifikasi real-time.</span>
    </p>
  </div>
</div>
</div>
</div>
<!-- END: Cart Modal Dialog (Centered) -->

</div>

<!-- BEGIN: Premium Status / Notification Modal (Custom Popup) -->
<div id="statusModal" class="fixed inset-0 z-50 overflow-y-auto hidden" role="dialog" aria-modal="true">
  <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs transition-opacity" onclick="closeStatusModal()"></div>
  <div class="min-h-full flex items-center justify-center p-4">
    <div class="relative w-full max-w-sm bg-white rounded-3xl shadow-2xl border border-slate-100 p-6 sm:p-7 text-center z-10 animate-in fade-in zoom-in-95 duration-200">
      
      <!-- Close button on top-right -->
      <button onclick="closeStatusModal()" type="button" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 hover:bg-slate-100 p-1.5 rounded-full transition-colors cursor-pointer" title="Tutup">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>

      <!-- Icon Container with Glowing Background Ring -->
      <div id="statusModalIconBg" class="w-20 h-20 mx-auto mb-4 rounded-3xl flex items-center justify-center shadow-lg transition-all bg-amber-50 text-amber-500 border border-amber-200 shadow-amber-500/20">
        <span id="statusModalIcon" class="material-symbols-outlined text-4xl">hourglass_top</span>
      </div>

      <!-- Badge (Order Number or Status Tag) -->
      <div id="statusModalTag" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-mono font-bold mb-2 bg-amber-100 text-amber-800">
        <span class="material-symbols-outlined text-xs">tag</span>
        <span id="statusModalOrderNum">IJ-XXXXX</span>
      </div>

      <!-- Title & Description -->
      <h3 id="statusModalTitle" class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight leading-snug">
        Menunggu Pembayaran
      </h3>
      <p id="statusModalDesc" class="text-xs text-slate-500 mt-2 leading-relaxed max-w-xs mx-auto">
        Silakan selesaikan pembayaran sesuai instruksi QRIS / Virtual Account yang Anda pilih.
      </p>

      <!-- Action Button -->
      <div class="mt-6 flex flex-col gap-2">
        <button type="button" id="statusModalBtn" onclick="closeStatusModal()" class="w-full py-3 px-4 rounded-xl font-bold text-xs sm:text-sm text-white shadow-md active:scale-95 transition-all cursor-pointer bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 shadow-indigo-600/30">
          Saya Mengerti
        </button>
      </div>

    </div>
  </div>
</div>
<!-- END: Premium Status / Notification Modal -->

<!-- BEGIN: Modern Dark Slate Footer (Dashboard Style) -->
<footer class="bg-slate-900 text-slate-400 text-xs mt-12 sm:mt-16 border-t border-slate-800">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 lg:py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
<!-- Toko Profile -->
<div class="space-y-3 border-b border-slate-800/70 pb-6 sm:border-b-0 sm:pb-0">
<div class="flex items-center gap-2.5 text-white font-bold text-base">
<div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-600 via-indigo-500 to-amber-500 flex items-center justify-center text-white font-bold text-sm shrink-0">
            {{ $settings['footer_logo_text'] ?? 'IJ' }}
          </div>
<span>{{ $settings['footer_brand_name'] ?? 'Ilham Jaya Frozen' }}</span>
</div>
<p class="text-slate-400 leading-relaxed text-[11px]">
          {{ $settings['footer_description'] ?? 'Pusat kulakan dan agen distributor sosis bakar jumbo, bratwurst, nugget, kentang goreng, dan aneka frozen food bersertifikasi halal dengan rantai beku -18°C terstandar.' }}
        </p>
<span class="inline-flex items-center gap-1.5 bg-slate-800 text-cyan-400 border border-slate-700 px-3 py-1 rounded-full text-[10px] font-semibold">
<span class="material-symbols-outlined text-[12px] shrink-0">ac_unit</span>
          <span>{{ $settings['footer_badge_text'] ?? 'Deep Freezer -18°C Billaan Terverifikasi' }}</span>
        </span>
</div>
<!-- Alamat & Lokasi Fisik -->
<div class="space-y-2.5 border-b border-slate-800/70 pb-6 sm:border-b-0 sm:pb-0">
<h4 class="text-white text-xs font-bold uppercase tracking-wider">{{ $settings['footer_location_title'] ?? 'Lokasi Toko Fisik' }}</h4>
<p class="text-slate-400 leading-relaxed text-[11px]">
  {{ $settings['store_address_detail'] ?? 'Jl. Raya Billaan (Dekat Pertigaan Pasar Billaan), Desa Billaan, Kecamatan Proppo, Kabupaten Pamekasan, Madura - Jawa Timur 69363' }}
</p>
<div class="pt-0.5">
<span class="text-emerald-400 font-semibold text-[11px] inline-flex items-center gap-1.5">
<span class="material-symbols-outlined text-[15px] text-indigo-600 shrink-0">storefront</span>
<span>{{ $settings['footer_cod_text'] ?? 'Bisa COD & Ambil di Toko Langsung' }}</span>
</span>
</div>
</div>
<!-- Jam Layanan -->
<div class="space-y-2.5 border-b border-slate-800/70 pb-6 sm:border-b-0 sm:pb-0">
<h4 class="text-white text-xs font-bold uppercase tracking-wider">{{ $settings['footer_hours_title'] ?? 'Jam Buka & Jadwal Pengiriman' }}</h4>
<ul class="text-slate-400 space-y-2.5 text-[11px]">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-[15px] text-emerald-400 shrink-0 mt-0.5">store</span>
<div class="min-w-0">
<span class="block text-[10px] text-slate-400">Jam Operasional</span>
<span class="text-white font-semibold">{{ $settings['store_hours'] ?? '07.30 - 21.00 WIB' }}</span>
</div>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-[15px] text-amber-400 shrink-0 mt-0.5">location_on</span>
<div class="min-w-0">
<span class="block text-[10px] text-slate-400">Lokasi</span>
<span class="text-white font-semibold leading-relaxed">{{ $settings['store_location'] ?? 'Desa Billaan, Kec. Proppo' }}</span>
</div>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-[15px] text-indigo-400 shrink-0 mt-0.5">schedule</span>
<div class="min-w-0">
<span class="block text-[10px] text-slate-400">Jadwal Kurir</span>
<span class="text-indigo-300 font-semibold">{{ $settings['courier_schedule'] ?? '10.00 & 16.30 WIB' }}</span>
</div>
</li>
</ul>
</div>
<!-- Kontak & Info Kemitraan Warung -->
<div class="space-y-2.5">
<h4 class="text-white text-xs font-bold uppercase tracking-wider">{{ $settings['footer_partnership_title'] ?? 'Gabung Kemitraan' }}</h4>
<p class="text-slate-400 text-[11px] leading-relaxed">
          {{ $settings['footer_partnership_desc'] ?? 'Dapatkan harga reseller & panduan olesan saus untuk penjual sosis bakar keliling, cafe, dan gerobakan se-Kabupaten Pamekasan.' }}
        </p>
<div class="flex items-start gap-2 pt-0.5">
<span class="material-symbols-outlined text-[16px] text-emerald-400 shrink-0 mt-0.5">chat</span>
<div class="min-w-0">
<span class="block text-[10px] text-slate-400 font-medium leading-tight">WhatsApp Resmi</span>
<span class="block text-emerald-400 font-num font-bold text-xs tracking-wide truncate mt-0.5">{{ $settings['whatsapp_display'] ?? '0812-3456-7890' }}</span>
</div>
</div>
</div>
</div>
<!-- Bottom Copyright -->
<div class="border-t border-slate-800/80 py-4 text-center sm:text-left text-slate-500 text-[10px] sm:text-[11px]">
<div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2.5 sm:gap-4">
<p class="leading-relaxed">{{ $settings['footer_copyright'] ?? '© 2025 Ilham Jaya Frozen Food • Desa Billaan, Kec. Proppo, Pamekasan.' }}</p>
@php
  $footerTags = array_filter(array_map('trim', explode('•', $settings['footer_bottom_tags'] ?? 'Cold-Chain Verified • DropX Logistics Integrated • UMKM Pamekasan')));
@endphp
<div class="flex flex-wrap sm:flex-nowrap items-center justify-center gap-x-1.5 gap-y-1 sm:gap-3 text-[9px] sm:text-[11px] text-slate-400">
@foreach($footerTags as $tag)
  @if(!$loop->first)<span class="text-slate-600">•</span>@endif
  <span class="whitespace-nowrap">{{ $tag }}</span>
@endforeach
</div>
</div>
</div>
</footer>
<!-- END: Modern Dark Slate Footer -->
<!-- BEGIN: Interactive Shopping Cart Logic -->
<script>
    const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
    const CART_STORAGE_KEY = 'ilham_jaya_cart_' + (isLoggedIn ? '{{ Auth::id() }}' : 'guest');

    function loadCart() {
      // Jika pengguna belum login (guest), jangan muat keranjang lama / jangan tampilkan badge
      if (!isLoggedIn) {
        try {
          localStorage.removeItem('ilham_jaya_cart');
          localStorage.removeItem('ilham_jaya_cart_guest');
        } catch (e) {}
        return [];
      }

      try {
        let saved = localStorage.getItem(CART_STORAGE_KEY);
        if (!saved) {
          saved = localStorage.getItem('ilham_jaya_cart');
        }
        return saved ? JSON.parse(saved) : [];
      } catch (e) {
        return [];
      }
    }

    function saveCart() {
      try {
        localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
        localStorage.setItem('ilham_jaya_cart', JSON.stringify(cart));
      } catch (e) {
        console.error('Gagal menyimpan keranjang:', e);
      }
    }

   



    let pendingCartItem = null;
    let cart = loadCart();

    function goToCartStep(step) {
      const stepItems = document.getElementById('cartStepItems');
      const stepCheckout = document.getElementById('cartStepCheckout');
      const backBtn = document.getElementById('cartBackBtn');
      const drawerTitle = document.getElementById('cartDrawerTitle');
      const drawerSubtitle = document.getElementById('cartDrawerSubtitle');

      if (step === 'checkout') {
        if (cart.length === 0) {
          alert('Keranjang belanja Anda masih kosong! Silakan pilih produk terlebih dahulu.');
          return;
        }

        // Render mini summary for checkout step
        const miniContainer = document.getElementById('checkoutMiniSummary');
        const itemCountEl = document.getElementById('checkoutItemCount');
        const checkoutTotalEl = document.getElementById('checkoutDrawerTotal');

        let totalQty = 0;
        let totalPrice = 0;
        let miniHtml = '';

        cart.forEach(item => {
          totalQty += item.qty;
          const sub = item.price * item.qty;
          totalPrice += sub;
          miniHtml += `
            <div class="flex justify-between items-center text-xs py-0.5">
              <span class="text-slate-700 font-medium truncate max-w-[210px] sm:max-w-[260px]">${item.name} <span class="text-slate-400 font-normal">× ${item.qty}</span></span>
              <span class="text-slate-900 font-bold font-num shrink-0">Rp ${sub.toLocaleString('id-ID')}</span>
            </div>
          `;
        });

        if (miniContainer) miniContainer.innerHTML = miniHtml;
        if (itemCountEl) itemCountEl.innerText = totalQty;
        if (checkoutTotalEl) checkoutTotalEl.innerText = `Rp ${totalPrice.toLocaleString('id-ID')}`;
        updateCheckoutTotals();

        if (stepItems) stepItems.classList.add('hidden');
        if (stepCheckout) stepCheckout.classList.remove('hidden');
        if (backBtn) backBtn.classList.remove('hidden');
        if (drawerTitle) drawerTitle.innerText = 'Checkout Pesanan';
        if (drawerSubtitle) drawerSubtitle.innerText = 'LENGKAPI DATA PENGIRIMAN';
      } else {
        if (stepItems) stepItems.classList.remove('hidden');
        if (stepCheckout) stepCheckout.classList.add('hidden');
        if (backBtn) backBtn.classList.add('hidden');
        if (drawerTitle) drawerTitle.innerText = 'Keranjang Belanja Frozen';
        if (drawerSubtitle) drawerSubtitle.innerText = 'FROZEN FOOD BILLAAN';
      }
    }

    function toggleCart() {
      if (!isLoggedIn) {
        if (typeof openAuthModal === 'function') {
          openAuthModal('register', '<span class="material-symbols-outlined text-amber-500 text-[18px] shrink-0 mt-0.5">info</span><span class="leading-relaxed">Silakan <strong>daftar akun</strong> terlebih dahulu untuk melihat dan membuat pesanan.</span>');
        }
        return;
      }
      const drawer = document.getElementById('cartDrawer');
      const isOpening = drawer.classList.contains('hidden');
      drawer.classList.toggle('hidden');
      if (isOpening) {
        goToCartStep('items');
      }
    }

    function addToCart(productName, price, imageUrl = '') {
      if (!isLoggedIn) {
        pendingCartItem = { name: productName, price: Number(price), image: imageUrl };
        if (typeof openAuthModal === 'function') {
          openAuthModal('register');
        }
        return;
      }

      const existing = cart.find(item => item.name === productName);
      if (existing) {
        existing.qty += 1;
      } else {
        cart.push({ name: productName, price: Number(price), qty: 1, image: imageUrl });
      }
      saveCart();
      renderCart();

      // Animasi feedback visual halus pada tombol Pesan di navbar
      const cartBtn = document.getElementById('cartOpenBtn');
      if (cartBtn) {
        cartBtn.classList.add('scale-110', 'ring-4', 'ring-amber-400/50');
        setTimeout(() => {
          cartBtn.classList.remove('scale-110', 'ring-4', 'ring-amber-400/50');
        }, 300);
      }
    }

    function updateCartQty(index, delta) {
      if (!cart[index]) return;
      cart[index].qty += delta;
      if (cart[index].qty <= 0) {
        cart.splice(index, 1);
      }
      saveCart();
      renderCart();
      if (cart.length === 0) {
        goToCartStep('items');
      }
    }

    function removeCartItem(index) {
      if (!cart[index]) return;
      cart.splice(index, 1);
      saveCart();
      renderCart();
      if (cart.length === 0) {
        goToCartStep('items');
      }
    }

    function renderCart() {
      const listContainer = document.getElementById('cartItemList');
      const headerTotal = document.getElementById('headerCartTotal');
      const headerCount = document.getElementById('headerCartCount');
      const drawerTotal = document.getElementById('drawerTotal');
      const waBtn = document.getElementById('whatsappCheckoutBtn');
      const proceedBtn = document.getElementById('proceedCheckoutBtn');

      let totalCount = 0;
      let totalPrice = 0;
      let html = '';
      let waMessage = 'Halo Agen Sosis Ilham Jaya Billaan, saya mau order:%0A';

      if (cart.length === 0) {
        html = `
          <div class="py-12 px-4 text-center">
            <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
              <span class="material-symbols-outlined text-3xl">shopping_cart</span>
            </div>
            <h4 class="text-sm font-bold text-slate-700">Keranjang Belanja Masih Kosong</h4>
            <p class="text-xs text-slate-400 mt-1 max-w-xs mx-auto">Klik tombol <strong>+ Keranjang</strong> pada produk di katalog untuk menambahkan pesanan Anda.</p>
          </div>
        `;
        if (drawerTotal) drawerTotal.innerText = 'Rp 0';
        if (headerCount) {
          headerCount.innerText = '0';
          headerCount.classList.add('hidden');
        }
        if (headerTotal) headerTotal.innerText = '0';
        listContainer.innerHTML = html;
        if (proceedBtn) {
          proceedBtn.disabled = true;
          proceedBtn.classList.add('opacity-50', 'pointer-events-none');
        }
        if (waBtn) {
          waBtn.classList.add('opacity-50', 'pointer-events-none');
        }
        return;
      }

      if (proceedBtn) {
        proceedBtn.disabled = false;
        proceedBtn.classList.remove('opacity-50', 'pointer-events-none');
      }
      if (waBtn) {
        waBtn.classList.remove('opacity-50', 'pointer-events-none');
      }

      cart.forEach((item, index) => {
        totalCount += item.qty;
        const itemSubtotal = item.price * item.qty;
        totalPrice += itemSubtotal;
        
        const fallbackImg = item.image ? `<img src="${item.image}" alt="${item.name}" class="w-12 h-12 object-cover rounded-xl shrink-0 border border-slate-200">` : `<div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 border border-indigo-100"><span class="material-symbols-outlined text-lg">fastfood</span></div>`;

        html += `
          <div class="flex items-center gap-3 py-3 first:pt-0">
            ${fallbackImg}
            <div class="flex-1 min-w-0">
              <h5 class="text-xs font-bold text-slate-900 truncate">${item.name}</h5>
              <div class="text-[11px] text-slate-500 font-num mt-0.5 font-semibold">Rp ${item.price.toLocaleString('id-ID')} / pack</div>
              
              <div class="flex items-center gap-2 mt-2">
                <div class="inline-flex items-center border border-slate-200 rounded-lg bg-slate-50 p-0.5">
                  <button type="button" onclick="updateCartQty(${index}, -1)" class="w-6 h-6 flex items-center justify-center rounded-md text-slate-600 hover:bg-white hover:text-slate-900 active:scale-95 transition-all text-xs font-bold" title="Kurang">-</button>
                  <span class="w-7 text-center text-xs font-bold text-slate-800 font-num">${item.qty}</span>
                  <button type="button" onclick="updateCartQty(${index}, 1)" class="w-6 h-6 flex items-center justify-center rounded-md text-slate-600 hover:bg-white hover:text-slate-900 active:scale-95 transition-all text-xs font-bold" title="Tambah">+</button>
                </div>
                <button type="button" onclick="removeCartItem(${index})" class="p-1 text-slate-400 hover:text-rose-500 rounded-md transition-colors" title="Hapus produk">
                  <span class="material-symbols-outlined text-[16px]">delete</span>
                </button>
              </div>
            </div>
            <div class="text-right self-start pt-1">
              <span class="text-xs font-extrabold text-slate-900 font-num">Rp ${itemSubtotal.toLocaleString('id-ID')}</span>
            </div>
          </div>
        `;
        waMessage += `- ${item.name} (${item.qty}x) = Rp ${itemSubtotal.toLocaleString('id-ID')}%0A`;
      });

      waMessage += `%0ATotal Estimasi: Rp ${totalPrice.toLocaleString('id-ID')}`;

      listContainer.innerHTML = html;
      if (headerCount) {
        headerCount.innerText = totalCount;
        headerCount.classList.remove('hidden');
      }
      if (headerTotal) headerTotal.innerText = totalPrice.toLocaleString('id-ID');
      if (drawerTotal) drawerTotal.innerText = `Rp ${totalPrice.toLocaleString('id-ID')}`;
      const waNumber = '{{ $settings['whatsapp_number'] ?? '6281234567890' }}';
      if (waBtn) waBtn.href = `https://wa.me/${waNumber}?text=${waMessage}`;
    }

    // Inisialisasi tampilan keranjang & badge saat halaman dimuat / direfresh
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', renderCart);
    } else {
      renderCart();
    }

    // Status Modal Controller (Modern & Aesthetic Notification Popup)
    let statusModalCloseCallback = null;

    function showStatusModal({ type = 'info', title = '', message = '', orderNumber = '', btnText = 'Saya Mengerti', onClose = null }) {
      const modal = document.getElementById('statusModal');
      const iconBg = document.getElementById('statusModalIconBg');
      const icon = document.getElementById('statusModalIcon');
      const tag = document.getElementById('statusModalTag');
      const orderNumEl = document.getElementById('statusModalOrderNum');
      const titleEl = document.getElementById('statusModalTitle');
      const descEl = document.getElementById('statusModalDesc');
      const btn = document.getElementById('statusModalBtn');

      if (!modal) return;

      statusModalCloseCallback = onClose;

      if (titleEl) titleEl.innerText = title;
      if (descEl) descEl.innerHTML = message;
      if (btn) btn.innerText = btnText;

      if (orderNumber && tag && orderNumEl) {
        orderNumEl.innerText = orderNumber;
        tag.classList.remove('hidden');
      } else if (tag) {
        tag.classList.add('hidden');
      }

      // Reset base classes
      iconBg.className = 'w-20 h-20 mx-auto mb-4 rounded-3xl flex items-center justify-center shadow-lg transition-all ';
      btn.className = 'w-full py-3 px-4 rounded-xl font-bold text-xs sm:text-sm text-white shadow-md active:scale-95 transition-all cursor-pointer ';

      if (type === 'pending') {
        iconBg.className += 'bg-amber-50 text-amber-500 border border-amber-200 shadow-amber-500/20 animate-pulse';
        icon.innerText = 'hourglass_top';
        if (tag) tag.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-mono font-bold mb-2 bg-amber-100 text-amber-800';
        btn.className += 'bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 shadow-amber-500/30';
      } else if (type === 'success') {
        iconBg.className += 'bg-emerald-50 text-emerald-600 border border-emerald-200 shadow-emerald-500/20';
        icon.innerText = 'check_circle';
        if (tag) tag.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-mono font-bold mb-2 bg-emerald-100 text-emerald-800';
        btn.className += 'bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 shadow-emerald-600/30';
      } else if (type === 'error') {
        iconBg.className += 'bg-rose-50 text-rose-600 border border-rose-200 shadow-rose-500/20';
        icon.innerText = 'error';
        if (tag) tag.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-mono font-bold mb-2 bg-rose-100 text-rose-800';
        btn.className += 'bg-slate-800 hover:bg-slate-900 shadow-slate-800/30';
      } else {
        iconBg.className += 'bg-indigo-50 text-indigo-600 border border-indigo-200 shadow-indigo-500/20';
        icon.innerText = 'info';
        if (tag) tag.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-mono font-bold mb-2 bg-indigo-100 text-indigo-800';
        btn.className += 'bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 shadow-indigo-600/30';
      }

      modal.classList.remove('hidden');
    }

    function closeStatusModal() {
      const modal = document.getElementById('statusModal');
      if (modal) modal.classList.add('hidden');
      if (typeof statusModalCloseCallback === 'function') {
        statusModalCloseCallback();
        statusModalCloseCallback = null;
      }
    }

    function getCartSubtotal() {
      return cart.reduce((sum, item) => sum + (Number(item.price) * Number(item.qty)), 0);
    }

    function updateCheckoutTotals() {
      const subtotal = getCartSubtotal();
      const deliveryRadio = document.querySelector('input[name="delivery"]:checked');
      const delivery = deliveryRadio ? deliveryRadio.value : 'pickup';
      const pickupFields = document.getElementById('pickupInfoFields');
      const courierFields = document.getElementById('courierDeliveryFields');
      const pickupRow = document.getElementById('checkoutPickupSummaryRow');
      const shippingRow = document.getElementById('checkoutShippingSummaryRow');
      const checkoutTotalEl = document.getElementById('checkoutDrawerTotal');
      const addressErr = document.getElementById('checkoutAddressError');

      if (delivery === 'kurir') {
        if (pickupFields) pickupFields.classList.add('hidden');
        if (pickupRow) pickupRow.classList.add('hidden');
        if (courierFields) courierFields.classList.remove('hidden');
        if (shippingRow) shippingRow.classList.remove('hidden');
      } else {
        if (pickupFields) pickupFields.classList.remove('hidden');
        if (pickupRow) pickupRow.classList.remove('hidden');
        if (courierFields) courierFields.classList.add('hidden');
        if (shippingRow) shippingRow.classList.add('hidden');
        if (addressErr) addressErr.classList.add('hidden');
      }

      if (checkoutTotalEl) {
        checkoutTotalEl.innerText = `Rp ${subtotal.toLocaleString('id-ID')}`;
      }
    }

    async function payWithMidtrans() {
      if (cart.length === 0) {
        showStatusModal({
          type: 'info',
          title: 'Keranjang Kosong',
          message: 'Silakan pilih produk frozen food terlebih dahulu sebelum melanjutkan pembayaran.',
          btnText: 'Pilih Produk'
        });
        return;
      }

      const deliveryRadio = document.querySelector('input[name="delivery"]:checked');
      const delivery = deliveryRadio ? deliveryRadio.value : 'pickup';
      const addressEl = document.getElementById('checkoutCustomerAddress');
      const addressErrEl = document.getElementById('checkoutAddressError');
      const customerAddress = addressEl ? addressEl.value.trim() : '';

      if (delivery === 'kurir' && customerAddress === '') {
        if (addressErrEl) addressErrEl.classList.remove('hidden');
        if (addressEl) addressEl.focus();
        return;
      }

      const name = @json(Auth::check() ? Auth::user()->name : 'Pelanggan');
      const phone = @json(Auth::check() ? (Auth::user()->phone ?? '081234567890') : '081234567890');

      const payBtn = document.getElementById('midtransPayBtn');
      const originalText = payBtn.innerHTML;
      payBtn.disabled = true;
      payBtn.innerHTML = `
        <span class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
        <span>Sedang proses...</span>
      `;

      try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const response = await fetch('/katalog/checkout', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
          },
          body: JSON.stringify({
            customer_name: name,
            customer_phone: phone,
            customer_address: delivery === 'kurir' ? customerAddress : '',
            delivery_method: delivery === 'kurir' ? 'courier' : 'pickup',
            items: cart
          })
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
          throw new Error(data.message || 'Gagal membuat pesanan');
        }

        const snapToken = data.snap_token;
        const orderNumber = data.order_number;

        // Jika API Key Midtrans belum disetel resmi (Mode Demo) atau token demo, lakukan simulasi otomatis
        if (!snapToken || snapToken.startsWith('demo_token_')) {
          throw new Error('Midtrans tidak memberikan Snap Token. Periksa konfigurasi Server Key dan mode pembayaran.');
        }

        if (!snapToken) {
          showStatusModal({
            type: 'error',
            title: 'Koneksi Midtrans Gagal',
            message: 'Token pembayaran Midtrans tidak ditemukan. Silakan refresh halaman.',
            btnText: 'Refresh Halaman',
            onClose: () => window.location.reload()
          });
          payBtn.disabled = false;
          payBtn.innerHTML = originalText;
          return;
        }

        if (typeof window.snap === 'undefined') {
          showStatusModal({
            type: 'error',
            title: 'Midtrans SDK Belum Siap',
            message: 'Snap Midtrans SDK belum siap atau terblokir ad-blocker. Silakan refresh halaman.',
            btnText: 'Muat Ulang',
            onClose: () => window.location.reload()
          });
          payBtn.disabled = false;
          payBtn.innerHTML = originalText;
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
              cart = [];
              saveCart();
              renderCart();
              const drawer = document.getElementById('cartDrawer');
              if (drawer && !drawer.classList.contains('hidden')) {
                toggleCart();
              }
            });
          },
          onPending: function(result) {
            cart = [];
            saveCart();
            renderCart();
            const drawer = document.getElementById('cartDrawer');
            if (drawer && !drawer.classList.contains('hidden')) {
              toggleCart();
            }
            showStatusModal({
              type: 'pending',
              title: 'Menunggu Pembayaran',
              message: 'Pesanan Anda telah dibuat. Silakan selesaikan pembayaran sesuai petunjuk <strong>QRIS</strong> atau nomor <strong>Virtual Account</strong> yang Anda pilih.',
              orderNumber: orderNumber,
              btnText: 'Saya Mengerti'
            });
          },
          onError: function(result) {
            showStatusModal({
              type: 'error',
              title: 'Pembayaran Dibatalkan / Gagal',
              message: 'Transaksi pembayaran tidak dapat diselesaikan. Silakan coba kembali atau gunakan pemesanan via WhatsApp.',
              orderNumber: orderNumber,
              btnText: 'Tutup'
            });
          },
          onClose: function() {
            // Popup ditutup oleh pengguna
          }
        });

      } catch (err) {
        showStatusModal({
          type: 'error',
          title: 'Gagal Memproses',
          message: 'Terjadi kendala saat memproses pesanan: ' + err.message,
          btnText: 'Tutup'
        });
      } finally {
        payBtn.disabled = false;
        payBtn.innerHTML = originalText;
      }
    }

    function toggleHeart(btn) {
      if (btn.classList.contains('text-rose-500')) {
        btn.classList.remove('text-rose-500');
        btn.classList.add('text-slate-400');
      } else {
        btn.classList.remove('text-slate-400');
        btn.classList.add('text-rose-500');
      }
    }

    // Hero Carousel Slider Logic
    let currentHeroSlide = 0;
    const totalHeroSlides = {{ $banners->count() > 0 ? $banners->count() : 1 }};
    let heroSlideInterval;

    function showHeroSlide(index) {
      const slides = document.querySelectorAll('.hero-slide');
      const dots = document.querySelectorAll('.hero-dot');
      if (!slides.length) return;

      if (index >= totalHeroSlides) currentHeroSlide = 0;
      else if (index < 0) currentHeroSlide = totalHeroSlides - 1;
      else currentHeroSlide = index;

      slides.forEach((slide, i) => {
        if (i === currentHeroSlide) {
          slide.classList.remove('opacity-0', 'pointer-events-none', 'z-0');
          slide.classList.add('opacity-100', 'z-10');
        } else {
          slide.classList.remove('opacity-100', 'z-10');
          slide.classList.add('opacity-0', 'pointer-events-none', 'z-0');
        }
      });

      dots.forEach((dot, i) => {
        if (i === currentHeroSlide) {
          dot.classList.remove('w-2', 'bg-slate-700');
          dot.classList.add('w-6', 'bg-indigo-500');
        } else {
          dot.classList.remove('w-6', 'bg-indigo-500');
          dot.classList.add('w-2', 'bg-slate-700');
        }
      });
    }

    function changeHeroSlide(direction) {
      resetHeroInterval();
      showHeroSlide(currentHeroSlide + direction);
    }

    function goToHeroSlide(index) {
      resetHeroInterval();
      showHeroSlide(index);
    }

    function resetHeroInterval() {
      clearInterval(heroSlideInterval);
      heroSlideInterval = setInterval(() => {
        showHeroSlide(currentHeroSlide + 1);
      }, 4000);
    }

    // Category Horizontal Scroll Handler (Buttons & Mouse Drag)
    function scrollCategoryCards(offset) {
      const container = document.getElementById('catalogCategoryCards');
      if (container) {
        container.scrollBy({ left: offset, behavior: 'smooth' });
      }
    }

    // Drag-to-scroll support for Desktop / Laptop
    document.addEventListener('DOMContentLoaded', () => {
      const slider = document.getElementById('catalogCategoryCards');
      if (!slider) return;

      let isDown = false;
      let startX;
      let scrollLeft;

      slider.addEventListener('mousedown', (e) => {
        isDown = true;
        slider.classList.add('cursor-grabbing');
        startX = e.pageX - slider.offsetLeft;
        scrollLeft = slider.scrollLeft;
      });

      slider.addEventListener('mouseleave', () => {
        isDown = false;
        slider.classList.remove('cursor-grabbing');
      });

      slider.addEventListener('mouseup', () => {
        isDown = false;
        slider.classList.remove('cursor-grabbing');
      });

      slider.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - slider.offsetLeft;
        const walk = (x - startX) * 1.5; // Scroll speed multiplier
        slider.scrollLeft = scrollLeft - walk;
      });

      // Tampilkan scrollbar saat di-scroll, dan otomatis sembunyikan saat berhenti scroll
      let scrollTimer = null;
      slider.addEventListener('scroll', () => {
        slider.classList.add('is-scrolling');
        if (scrollTimer) clearTimeout(scrollTimer);
        scrollTimer = setTimeout(() => {
          slider.classList.remove('is-scrolling');
        }, 900);
      });
    });

    // Current Active Filter State
    let currentCategoryFilter = 'all';

    // Category Filter Logic (Interactive Click Handler for Category Cards)
    function filterCategory(slug, clickedBtn) {
      currentCategoryFilter = slug || 'all';

      // 1. Update UI card active states (Red/Indigo border highlight)
      const allCards = document.querySelectorAll('.category-card');
      allCards.forEach(c => {
        c.classList.remove('border-rose-500', 'border-indigo-600', 'ring-2', 'ring-rose-500/20', 'ring-indigo-600/20', 'shadow-md', 'active-card');
        c.classList.add('border-transparent', 'hover:border-slate-200');
      });

      if (clickedBtn) {
        clickedBtn.classList.remove('border-transparent', 'hover:border-slate-200');
        clickedBtn.classList.add('border-rose-500', 'ring-2', 'ring-rose-500/20', 'shadow-md', 'active-card');
      }

      applyProductFilter();
    }

    // Live Product Search Logic
    function searchCatalogProducts(query) {
      const clearBtn = document.getElementById('clearSearchBtn');
      if (clearBtn) {
        if (query && query.trim().length > 0) {
          clearBtn.classList.remove('hidden');
        } else {
          clearBtn.classList.add('hidden');
        }
      }
      applyProductFilter();
    }

    function clearCatalogSearch() {
      const input = document.getElementById('katalogSearchInput');
      if (input) {
        input.value = '';
        input.focus();
      }
      const clearBtn = document.getElementById('clearSearchBtn');
      if (clearBtn) clearBtn.classList.add('hidden');
      applyProductFilter();
    }

    // Combined Filter: Category + Search Keyword
    function applyProductFilter() {
      const searchInput = document.getElementById('katalogSearchInput');
      const query = (searchInput ? searchInput.value : '').toLowerCase().trim();
      const cards = document.querySelectorAll('[data-purpose="product-catalog-grid"] article');
      const noResultContainer = document.getElementById('noSearchMatchResult');
      let visibleCount = 0;

      cards.forEach(card => {
        const productCategory = card.getAttribute('data-category') || '';
        const productName = (card.querySelector('h4') ? card.querySelector('h4').textContent : '').toLowerCase();
        
        const matchesCategory = (currentCategoryFilter === 'all' || currentCategoryFilter === '' || productCategory === currentCategoryFilter);
        const matchesSearch = (!query || productName.includes(query) || productCategory.includes(query));

        if (matchesCategory && matchesSearch) {
          card.style.display = 'flex';
          visibleCount++;
        } else {
          card.style.display = 'none';
        }
      });

      if (noResultContainer) {
        if (visibleCount === 0 && cards.length > 0) {
          noResultContainer.classList.remove('hidden');
        } else {
          noResultContainer.classList.add('hidden');
        }
      }
    }

    // Start auto slide on load
    document.addEventListener('DOMContentLoaded', () => {
      resetHeroInterval();

      @if(session('open_auth_modal') == 'login' || $errors->has('login_error'))
        openAuthModal('login');
      @elseif(session('open_profile_modal') || $errors->has('profile_error'))
        openProfileModal();
      @elseif($errors->any())
        openAuthModal('register');
      @endif
    });

    // User & Guest Header Dropdown Handlers
    function toggleUserDropdown(event) {
      if (event) event.stopPropagation();
      const menu = document.getElementById('userDropdownMenu');
      if (menu) menu.classList.toggle('hidden');
    }

    function toggleGuestDropdown(event) {
      if (event) event.stopPropagation();
      const menu = document.getElementById('guestDropdownMenu');
      if (menu) menu.classList.toggle('hidden');
    }

    window.addEventListener('click', function(e) {
      const userContainer = document.getElementById('userMenuContainer');
      const userMenu = document.getElementById('userDropdownMenu');
      if (userMenu && userContainer && !userContainer.contains(e.target)) {
        userMenu.classList.add('hidden');
      }

      const guestContainer = document.getElementById('guestMenuContainer');
      const guestMenu = document.getElementById('guestDropdownMenu');
      if (guestMenu && guestContainer && !guestContainer.contains(e.target)) {
        guestMenu.classList.add('hidden');
      }
    });

    // Profile Settings Modal Handlers
    function openProfileModal() {
      const modal = document.getElementById('profileModal');
      if (modal) modal.classList.remove('hidden');
    }

    function closeProfileModal() {
      const modal = document.getElementById('profileModal');
      if (modal) modal.classList.add('hidden');
    }

    // Auth Modal Handlers (Terpisah: Login Modal & Register Modal)
    function openLoginModal() {
      closeRegisterModal();
      const modal = document.getElementById('loginModal');
      if (modal) modal.classList.remove('hidden');
    }

    function closeLoginModal() {
      const modal = document.getElementById('loginModal');
      if (modal) modal.classList.add('hidden');
    }

    function toggleCustomerLoginPassword() {
      const input = document.getElementById('customerLoginPassword');
      const icon = document.getElementById('customerLoginPasswordIcon');
      const button = icon?.closest('button');
      const isVisible = input.type === 'password';

      input.type = isVisible ? 'text' : 'password';
      icon.textContent = isVisible ? 'visibility_off' : 'visibility';
      button.setAttribute('aria-label', isVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
      button.setAttribute('aria-pressed', String(isVisible));
    }

    function toggleRegistrationPasswordVisibility(inputId, iconId, button) {
      const input = document.getElementById(inputId);
      const icon = document.getElementById(iconId);
      const isVisible = input.type === 'password';

      input.type = isVisible ? 'text' : 'password';
      icon.textContent = isVisible ? 'visibility_off' : 'visibility';
      button.setAttribute('aria-label', `${isVisible ? 'Sembunyikan' : 'Tampilkan'} ${button.getAttribute('aria-label').replace(/^(Tampilkan|Sembunyikan) /, '')}`);
      button.setAttribute('aria-pressed', String(isVisible));
    }

    function openRegisterModal(reason = '') {
      closeLoginModal();
      const modal = document.getElementById('registerModal');
      if (!modal) return;

      const promptBanner = document.getElementById('authRegisterPromptBanner');
      if (promptBanner) {
        if (reason) {
          promptBanner.innerHTML = reason;
          promptBanner.classList.remove('hidden');
        } else if (pendingCartItem) {
          promptBanner.innerHTML = `<span class="material-symbols-outlined text-amber-500 text-[18px] shrink-0 mt-0.5">info</span><span class="leading-relaxed">Silakan <strong>daftar akun</strong> terlebih dahulu untuk memesan produk <strong>"${pendingCartItem.name}"</strong>.</span>`;
          promptBanner.classList.remove('hidden');
        } else {
          promptBanner.classList.add('hidden');
        }
      }

      modal.classList.remove('hidden');
    }

    function closeRegisterModal() {
      const modal = document.getElementById('registerModal');
      if (modal) modal.classList.add('hidden');
    }

    // Kompatibilitas fungsi openAuthModal lama
    function openAuthModal(mode, reason = '') {
      if (mode === 'login') {
        openLoginModal();
      } else {
        openRegisterModal(reason);
      }
    }

    function closeAuthModal() {
      closeLoginModal();
      closeRegisterModal();
    }
  </script>
<!-- END: Interactive Shopping Cart Logic -->

<!-- BEGIN: Modal 1 - Masuk (Login) Saja -->
<div id="loginModal" class="fixed inset-0 z-50 overflow-y-auto hidden">
  <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs transition-opacity" onclick="closeLoginModal()"></div>
  <div class="flex min-h-full items-center justify-center p-4">
    <div class="relative w-full max-w-sm bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden p-6 sm:p-7 z-10">

      <!-- Header Modal Login -->
      <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-full bg-gradient-to-tr from-indigo-600 via-indigo-500 to-amber-500 flex items-center justify-center text-white font-black text-sm shadow-md shadow-indigo-600/25 shrink-0 ring-2 ring-indigo-100">
            IJ
          </div>
          <div>
            <h4 class="text-base sm:text-lg font-black text-slate-900 leading-tight">Masuk ke Akun</h4>
            <p class="text-xs text-slate-400 mt-0.5">Ilham Jaya Frozen Food</p>
          </div>
        </div>
        <button onclick="closeLoginModal()" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-xl hover:bg-slate-100 transition-colors">
          <span class="material-symbols-outlined text-[22px]">close</span>
        </button>
      </div>

      <!-- FORM LOGIN -->
      <div class="mt-4">
        @if($errors->has('login_error'))
        <div class="mb-3.5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium flex items-center gap-2">
          <span class="material-symbols-outlined text-[18px] text-rose-600 shrink-0">error</span>
          <span>{{ $errors->first('login_error') }}</span>
        </div>
        @elseif(session('open_auth_modal') == 'login' && $errors->any())
        <div class="mb-3.5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium flex items-center gap-2">
          <span class="material-symbols-outlined text-[18px] text-rose-600 shrink-0">error</span>
          <span>{{ $errors->first() }}</span>
        </div>
        @endif

        <form action="/katalog/login" method="POST" class="space-y-3.5 text-xs font-semibold">
          @csrf
          <div>
            <label class="block text-slate-700 mb-1">Email Terdaftar *</label>
            <div class="relative">
              <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px]">mail</span>
              <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full rounded-xl border-slate-200 pl-9 pr-3 py-2.5 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
            </div>
          </div>

          <div>
            <label class="block text-slate-700 mb-1">Kata Sandi (Password) *</label>
            <div class="relative">
              <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px]">lock</span>
              <input type="password" id="customerLoginPassword" name="password" required placeholder="••••••••" class="w-full rounded-xl border-slate-200 pl-9 pr-10 py-2.5 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
              <button type="button" onclick="toggleCustomerLoginPassword()" aria-label="Tampilkan kata sandi" aria-pressed="false" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 transition-colors">
                <span id="customerLoginPasswordIcon" class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
              </button>
            </div>
          </div>

          <div class="flex items-center justify-between text-[11px] pt-1">
            <label class="inline-flex items-center gap-1.5 cursor-pointer text-slate-600">
              <input type="checkbox" name="remember" class="rounded text-indigo-600 focus:ring-indigo-600">
              <span>Ingat Saya</span>
            </label>
            <a href="https://wa.me/6281234567890?text=Halo%20Cak%20Ilham,%20saya%20lupa%20password%20akun%20katalog" target="_blank" class="text-indigo-600 hover:underline">Lupa Password?</a>
          </div>

          <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white font-bold rounded-xl shadow-xs transition-all flex items-center justify-center gap-1.5 mt-2 cursor-pointer">
            <span class="material-symbols-outlined text-[18px]">login</span>
            <span>Masuk Sekarang</span>
          </button>
        </form>

        <div class="mt-4 pt-3 border-t border-slate-100 text-center text-[11px] text-slate-500">
          Belum punya akun? 
          <button type="button" onclick="openRegisterModal()" class="text-indigo-600 font-bold hover:underline cursor-pointer block mt-0.5 mx-auto">Daftar Akun Baru (Gratis)</button>
        </div>
      </div>

    </div>
  </div>
</div>
<!-- END: Modal 1 - Masuk (Login) Saja -->

<!-- BEGIN: Modal 2 - Daftar Akun Baru Saja -->
<div id="registerModal" class="fixed inset-0 z-50 overflow-y-auto hidden">
  <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs transition-opacity" onclick="closeRegisterModal()"></div>
  <div class="flex min-h-full items-center justify-center p-3 sm:p-4">
    <div class="relative w-full max-w-md max-h-[90vh] bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col z-10">

      <!-- Header Modal Register (Fixed di Atas) -->
      <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 shrink-0">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-full bg-gradient-to-tr from-amber-500 via-orange-500 to-indigo-600 flex items-center justify-center text-white font-black text-sm shadow-md shadow-indigo-600/25 shrink-0 ring-2 ring-indigo-100">
            IJ
          </div>
          <div>
            <h4 class="text-base sm:text-lg font-black text-slate-900 leading-tight">Daftar Akun Baru</h4>
            <p class="text-xs text-slate-400 mt-0.5">Ilham Jaya Frozen Food Billaan</p>
          </div>
        </div>
        <button onclick="closeRegisterModal()" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-xl hover:bg-slate-100 transition-colors">
          <span class="material-symbols-outlined text-[22px]">close</span>
        </button>
      </div>

      <!-- Scrollable Form Container (Bisa di-scroll jika tidak muat) -->
      <div class="p-6 overflow-y-auto flex-1 min-h-0 autohide-scrollbar">
        <!-- Banner Pemberitahuan jika dipicu dari klik tombol Beli / Pesan -->
        <div id="authRegisterPromptBanner" class="hidden mb-3.5 p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-medium flex items-start gap-2.5">
        </div>

        @if(!session('open_auth_modal') && $errors->any())
        <div class="mb-3.5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium space-y-1">
          <div class="flex items-center gap-2 font-bold">
            <span class="material-symbols-outlined text-[18px] text-rose-600 shrink-0">error</span>
            <span>Gagal Mendaftar:</span>
          </div>
          <ul class="list-disc pl-7 text-[11px] space-y-0.5">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
        @endif

        <form action="/katalog/register" method="POST" class="space-y-3 text-xs font-semibold">
          @csrf
          <div>
            <label class="block text-slate-700 mb-1">Nama Lengkap / Nama Toko *</label>
            <div class="relative">
              <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px]">person</span>
              <input type="text" name="name" required placeholder="Contoh: Cak Sulaiman / Warung Barokah" class="w-full rounded-xl border-slate-200 pl-9 pr-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            <div>
              <label class="block text-slate-700 mb-1">No. WhatsApp *</label>
              <div class="relative">
                <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px]">phone</span>
                <input type="tel" name="phone" required placeholder="08123456789" class="w-full rounded-xl border-slate-200 pl-9 pr-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
              </div>
            </div>
            <div>
              <label class="block text-slate-700 mb-1">Jenis Pelanggan *</label>
              <select name="customer_type" required class="w-full rounded-xl border-slate-200 py-2 px-3 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
                <option value="eceran">Konsumen Pribadi</option>
                <option value="warung_mitra">Reseller / Warung</option>
                <option value="cafe">Cafe / Restoran</option>
                <option value="lainnya">Lainnya</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-slate-700 mb-1">Email Aktif *</label>
            <div class="relative">
              <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px]">mail</span>
              <input type="email" name="email" required placeholder="nama@email.com" class="w-full rounded-xl border-slate-200 pl-9 pr-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
            </div>
          </div>

          <div>
            <label class="block text-slate-700 mb-1">Alamat Domisili / Lokasi Warung</label>
            <input type="text" name="address" placeholder="Alamat Lengkap" class="w-full rounded-xl border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
          </div>

          <div class="grid grid-cols-2 gap-2.5">
            <div>
              <label class="block text-slate-600 text-[11px] mb-1">Password (Min 6 Karakter)</label>
              <div class="relative">
                <input type="password" id="customerRegistrationPassword" name="password" placeholder="••••••" class="w-full rounded-xl border-slate-200 pl-3 pr-10 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
                <button type="button" onclick="toggleRegistrationPasswordVisibility('customerRegistrationPassword', 'customerRegistrationPasswordIcon', this)" aria-label="Tampilkan kata sandi" aria-pressed="false" class="absolute inset-y-0 right-2 flex items-center text-slate-400 hover:text-slate-600 transition-colors">
                  <span id="customerRegistrationPasswordIcon" class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                </button>
              </div>
            </div>
            <div>
              <label class="block text-slate-600 text-[11px] mb-1">Konfirmasi Password</label>
              <div class="relative">
                <input type="password" id="customerRegistrationPasswordConfirmation" name="password_confirmation" placeholder="••••••" class="w-full rounded-xl border-slate-200 pl-3 pr-10 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 font-medium">
                <button type="button" onclick="toggleRegistrationPasswordVisibility('customerRegistrationPasswordConfirmation', 'customerRegistrationPasswordConfirmationIcon', this)" aria-label="Tampilkan konfirmasi kata sandi" aria-pressed="false" class="absolute inset-y-0 right-2 flex items-center text-slate-400 hover:text-slate-600 transition-colors">
                  <span id="customerRegistrationPasswordConfirmationIcon" class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                </button>
              </div>
            </div>
          </div>

          <!-- Tombol Aksi -->
          <div class="pt-3 flex items-center justify-end gap-2.5">
            <button type="button" onclick="closeProfileModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 font-bold transition-colors">
              Batal
            </button>
            <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white font-bold rounded-xl shadow-xs transition-all flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[18px]">save</span>
              <span>Simpan Perubahan</span>
            </button>
          </div>
      </form>
      </div>

    </div>
  </div>
</div>
<!-- END: Modal Pengaturan Akun Pelanggan -->

<!-- BEGIN: Modern Logout Confirmation Modal -->
<div id="logoutConfirmModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300">
  <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl transform scale-95 transition-transform duration-300 border border-slate-100" id="logoutConfirmBox">
    <!-- Icon Circle -->
    <div class="w-16 h-16 rounded-2xl bg-rose-50 border border-rose-100 text-rose-500 mx-auto flex items-center justify-center mb-4 shadow-sm">
      <span class="material-symbols-outlined text-[32px]">logout</span>
    </div>
    
    <!-- Title & Subtitle -->
    <h3 class="text-base font-extrabold text-slate-900 tracking-tight">Konfirmasi Keluar</h3>
    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
      Apakah Anda yakin ingin keluar dari akun? Anda perlu masuk kembali untuk melihat riwayat pesanan & diskon khusus.
    </p>

    <!-- Buttons -->
    <div class="mt-6 flex items-center gap-3">
      <button type="button" onclick="closeLogoutModal()" class="flex-1 py-2.5 px-4 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 text-xs font-bold transition-all cursor-pointer">
        Batal
      </button>
      <button type="button" onclick="document.getElementById('logoutForm').submit()" class="flex-1 py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 active:scale-95 text-white text-xs font-bold shadow-md shadow-rose-600/30 transition-all flex items-center justify-center gap-1.5 cursor-pointer">
        <span class="material-symbols-outlined text-[16px]">check</span>
        <span>Ya, Keluar</span>
      </button>
    </div>
  </div>
</div>

<script>
  function openLogoutModal() {
    // Close user dropdown if open
    const dropdown = document.getElementById('userMenuDropdown');
    if (dropdown) dropdown.classList.add('hidden');
    
    const modal = document.getElementById('logoutConfirmModal');
    const box = document.getElementById('logoutConfirmBox');
    if (modal && box) {
      modal.classList.remove('hidden');
      setTimeout(() => {
        modal.classList.remove('opacity-0');
        box.classList.remove('scale-95');
        box.classList.add('scale-100');
      }, 10);
    }
  }

  function closeLogoutModal() {
    const modal = document.getElementById('logoutConfirmModal');
    const box = document.getElementById('logoutConfirmBox');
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
<!-- END: Modern Logout Confirmation Modal -->

</body></html>
