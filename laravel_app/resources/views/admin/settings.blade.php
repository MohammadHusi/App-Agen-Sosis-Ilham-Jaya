<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Pengaturan Toko - Ilham Jaya Admin</title>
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

<!-- Left Sidebar (Consistent Admin Navigation) -->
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
        <span class="text-indigo-600 font-semibold">Pengaturan</span>
      </nav>
      <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Pengaturan Toko
          </h1>
        </div>
      </div>
    </div>

    <!-- Form Settings -->
    <form action="/admin/pengaturan" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf

      <!-- Card: Branding Sidebar Admin (Logo, Judul & Subjudul) -->
      <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
          <span class="material-symbols-outlined text-indigo-600 text-xl">badge</span>
          <h2 class="text-sm font-bold text-slate-900">Branding &amp; Header Sidebar Admin</h2>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-5 p-4 rounded-xl bg-slate-50 border border-slate-200/80">
          <!-- Logo Preview -->
          <div class="w-14 h-14 rounded-full overflow-hidden bg-gradient-to-tr from-amber-500 via-orange-500 to-indigo-600 flex items-center justify-center text-white font-bold text-xl shadow-sm shrink-0 border border-slate-200">
            @if(!empty($settings['admin_logo']))
              <img id="adminLogoPreview" src="{{ asset('storage/' . $settings['admin_logo']) }}" alt="Logo Admin" class="w-full h-full object-cover">
            @else
              <span class="material-symbols-outlined text-[24px]">image</span>
              <img id="adminLogoPreview" src="" alt="Logo Admin" class="w-full h-full object-cover hidden">
            @endif
          </div>

          <div class="flex-1 space-y-1.5 text-center sm:text-left">
            <label class="block text-xs font-bold text-slate-700">Logo Ikon Sidebar Admin</label>
            <div class="flex flex-wrap items-center gap-2 justify-center sm:justify-start">
              <label class="cursor-pointer inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-xs font-bold text-slate-700 transition-all shadow-2xs">
                <span class="material-symbols-outlined text-[16px] text-indigo-600">upload</span>
                <span>Unggah Gambar Logo</span>
                <input type="file" name="admin_logo" id="adminLogoFileInput" accept="image/*" class="hidden" onchange="previewAdminLogo(this)">
              </label>
              <span id="adminLogoFileLabel" class="text-[11px] text-slate-400 font-mono">PNG / JPG / WEBP / SVG (Maks. 2MB)</span>
            </div>
            <p class="text-[11px] text-slate-400">Unggah gambar logo yang akan digunakan pada sidebar admin.</p>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Header Sidebar Admin</label>
            <input type="text" name="admin_title" value="{{ $settings['admin_title'] ?? 'Ilham Jaya Admin' }}" placeholder="Contoh: Ilham Jaya Admin" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-semibold">
            <p class="text-[11px] text-slate-400 mt-1">Teks baris atas di sidebar.</p>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Sub-judul / Tagline Sidebar</label>
            <input type="text" name="admin_subtitle" value="{{ $settings['admin_subtitle'] ?? 'Frozen Food Proppo' }}" placeholder="Contoh: Frozen Food Proppo" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-semibold">
            <p class="text-[11px] text-slate-400 mt-1">Teks kecil baris bawah di sidebar.</p>
          </div>
        </div>
      </div>

      <!-- Card 1: Informasi Toko & Branding -->
      <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
          <span class="material-symbols-outlined text-indigo-600 text-xl">store</span>
          <h2 class="text-sm font-bold text-slate-900">Identitas Toko &amp; Hero Headline</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Toko / Agen</label>
            <input type="text" name="store_name" value="{{ $settings['store_name'] ?? 'Ilham Jaya Frozen Food' }}" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Singkat Toko</label>
            <input type="text" name="store_location" value="{{ $settings['store_location'] ?? 'Agen Sosis Ilham Jaya Frozen Food, Desa Billaan, Kec. Proppo, Kab. Pamekasan' }}" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Hero Title (Judul Banner Utama)</label>
          <input type="text" name="hero_title" value="{{ $settings['hero_title'] ?? 'Agen Sosis Ilham Jaya Frozen Food Madura' }}" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi / Tagline Toko</label>
          <textarea name="store_tagline" rows="3" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">{{ $settings['store_tagline'] ?? '' }}</textarea>
        </div>
      </div>

      <!-- Card: Tombol WhatsApp Hero Header -->
      <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-emerald-600 text-xl">chat</span>
            <div>
              <h2 class="text-sm font-bold text-slate-900">Pengaturan Tombol WhatsApp (Hero Banner)</h2>
              <p class="text-[11px] text-slate-500">Sesuaikan visibilitas, teks tombol, nomor tujuan, dan pesan chat otomatis tombol WA di header katalog.</p>
            </div>
          </div>
          <label class="relative inline-flex items-center cursor-pointer select-none">
            <input type="checkbox" id="heroWaToggle" name="hero_wa_enabled" value="1" {{ ($settings['hero_wa_enabled'] ?? '1') == '1' ? 'checked' : '' }} class="sr-only peer" onchange="toggleHeroBtnInputs('waInputsWrapper', 'heroWaStatusText', 'text-emerald-600', this.checked)">
            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
            <span id="heroWaStatusText" class="ml-2.5 text-xs font-bold {{ ($settings['hero_wa_enabled'] ?? '1') == '1' ? 'text-emerald-600' : 'text-slate-400' }}">
              {{ ($settings['hero_wa_enabled'] ?? '1') == '1' ? 'Aktif' : 'Nonaktif' }}
            </span>
          </label>
        </div>

        <div id="waInputsWrapper" class="grid grid-cols-1 md:grid-cols-3 gap-4 transition-all duration-300 {{ ($settings['hero_wa_enabled'] ?? '1') == '1' ? 'opacity-100' : 'opacity-40 pointer-events-none' }}">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Teks Tombol WhatsApp</label>
            <input type="text" name="hero_wa_text" value="{{ $settings['hero_wa_text'] ?? 'Pesan Grosir (WA)' }}" placeholder="Contoh: Pesan Grosir (WA)" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-medium">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WA Khusus (Opsional)</label>
            <input type="text" name="hero_wa_number" value="{{ $settings['hero_wa_number'] ?? '' }}" placeholder="Kosongkan = ikut WA Utama" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
            <p class="text-[11px] text-slate-400 mt-1">Format <code class="bg-slate-100 px-1 py-0.5 rounded font-bold">628xxx</code>. Kosongkan untuk memakai Nomor WA Utama.</p>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Isi Pesan Otomatis Chat WA</label>
            <input type="text" name="hero_wa_message" value="{{ $settings['hero_wa_message'] ?? 'Halo Cak Ilham, saya mau order grosir frozen food' }}" placeholder="Halo Cak Ilham, saya mau order..." class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
          </div>
        </div>
      </div>

      <!-- Card: Tombol Promo Hero Header -->
      <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-amber-500 text-xl">local_fire_department</span>
            <div>
              <h2 class="text-sm font-bold text-slate-900">Pengaturan Tombol Promo (Hero Banner)</h2>
              <p class="text-[11px] text-slate-500">Sesuaikan visibilitas, teks label, icon, dan tautan link tombol promo di header katalog.</p>
            </div>
          </div>
          <label class="relative inline-flex items-center cursor-pointer select-none">
            <input type="checkbox" id="heroPromoToggle" name="hero_promo_enabled" value="1" {{ ($settings['hero_promo_enabled'] ?? '1') == '1' ? 'checked' : '' }} class="sr-only peer" onchange="toggleHeroBtnInputs('promoInputsWrapper', 'heroPromoStatusText', 'text-amber-600', this.checked)">
            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500"></div>
            <span id="heroPromoStatusText" class="ml-2.5 text-xs font-bold {{ ($settings['hero_promo_enabled'] ?? '1') == '1' ? 'text-amber-600' : 'text-slate-400' }}">
              {{ ($settings['hero_promo_enabled'] ?? '1') == '1' ? 'Aktif' : 'Nonaktif' }}
            </span>
          </label>
        </div>

        <div id="promoInputsWrapper" class="grid grid-cols-1 md:grid-cols-2 gap-4 transition-all duration-300 {{ ($settings['hero_promo_enabled'] ?? '1') == '1' ? 'opacity-100' : 'opacity-40 pointer-events-none' }}">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Teks Tombol Promo</label>
            <input type="text" name="hero_promo_text" value="{{ $settings['hero_promo_text'] ?? 'Cek Promo Hari Ini' }}" placeholder="Contoh: Cek Promo Hari Ini" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-medium">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Tautan / Link Tujuan (URL atau Anchor)</label>
            <input type="text" name="hero_promo_link" value="{{ $settings['hero_promo_link'] ?? '#katalog-produk' }}" placeholder="Contoh: #katalog-produk atau /promo" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
            <p class="text-[11px] text-slate-400 mt-1">Gunakan <code class="bg-slate-100 px-1 py-0.5 rounded text-indigo-600 font-bold">#katalog-produk</code> untuk scroll ke katalog, atau masukkan URL promo eksternal.</p>
          </div>
        </div>
      </div>

      <!-- Card 2: Top Status Bar & Jam Operasional Toko -->
      <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
          <span class="material-symbols-outlined text-indigo-600 text-xl">schedule</span>
          <h2 class="text-sm font-bold text-slate-900">Top Status Bar, Jam Operasional &amp; Pengiriman</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Status Jam Buka (Pill Hijau)</label>
            <input type="text" name="store_hours" value="{{ $settings['store_hours'] ?? 'Buka 07.30 - 21.00' }}" placeholder="Contoh: Buka 07.30 - 21.00" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-semibold text-emerald-700">
            <p class="text-[11px] text-slate-400 mt-1">Muncul di status bar atas katalog.</p>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Email Toko (Top Bar)</label>
            <input type="email" name="store_email" value="{{ $settings['store_email'] ?? 'IlhamJaya@gmail.com' }}" placeholder="Contoh: IlhamJaya@gmail.com" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-semibold text-slate-800">
            <p class="text-[11px] text-slate-400 mt-1">Alamat email di baris atas katalog.</p>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Jadwal Kurir COD</label>
            <input type="text" name="courier_schedule" value="{{ $settings['courier_schedule'] ?? '10.00 & 16.30 WIB' }}" placeholder="Contoh: 10.00 & 16.30 WIB" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-semibold text-slate-800">
            <p class="text-[11px] text-slate-400 mt-1">Jadwal kirim kurir COD.</p>
          </div>
        </div>
      </div>

      <!-- Card: Tautan Media Sosial (TikTok, YouTube, Facebook, Instagram) -->
      <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
          <span class="material-symbols-outlined text-rose-500 text-xl">share</span>
          <div>
            <h2 class="text-sm font-bold text-slate-900">Tautan Media Sosial Toko (Top Bar)</h2>
            <p class="text-[11px] text-slate-500">Ikon media sosial di sudut kanan atas status bar katalog belanja.</p>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Link Akun TikTok</label>
            <input type="url" name="tiktok_url" value="{{ $settings['tiktok_url'] ?? '' }}" placeholder="https://tiktok.com/@..." class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Link Channel YouTube</label>
            <input type="url" name="youtube_url" value="{{ $settings['youtube_url'] ?? '' }}" placeholder="https://youtube.com/@..." class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Link Halaman Facebook</label>
            <input type="url" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}" placeholder="https://facebook.com/..." class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Link Akun Instagram</label>
            <input type="url" name="instagram_url" value="{{ $settings['instagram_url'] ?? '' }}" placeholder="https://instagram.com/..." class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
          </div>
        </div>
      </div>

      <!-- Card 3: WhatsApp Checkout & Kontak Resmi -->
      <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
          <span class="material-symbols-outlined text-emerald-600 text-xl">chat</span>
          <h2 class="text-sm font-bold text-slate-900">Kontak WhatsApp Checkout &amp; Alamat Toko</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp API (Format: 628xxx)</label>
            <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '6281998188898' }}" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
            <p class="text-[11px] text-slate-400 mt-1">Digunakan untuk checkout langsung keranjang belanja via WhatsApp.</p>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp Tampilan (Display)</label>
            <input type="text" name="whatsapp_display" value="{{ $settings['whatsapp_display'] ?? '081998188898' }}" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap Toko Fisik (Footer)</label>
          <textarea name="store_address_detail" rows="2" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">{{ $settings['store_address_detail'] ?? '' }}</textarea>
        </div>
      </div>

      <!-- Card: Kustomisasi Isi Footer Katalog -->
      <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
          <span class="material-symbols-outlined text-indigo-600 text-xl">dock_to_bottom</span>
          <div>
            <h2 class="text-sm font-bold text-slate-900">Kustomisasi Isi Footer Katalog</h2>
            <p class="text-[11px] text-slate-500">Sesuaikan teks profil, info lokasi, kemitraan, copyright, dan tag di bagian bawah halaman katalog. (Jam buka, lokasi, jadwal kurir, alamat lengkap &amp; WhatsApp mengikuti pengaturan di atas.)</p>
          </div>
        </div>

        <!-- Kolom 1: Profil Toko di Footer -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Inisial Logo Footer</label>
            <input type="text" name="footer_logo_text" value="{{ $settings['footer_logo_text'] ?? 'IJ' }}" maxlength="4" placeholder="IJ" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none uppercase font-bold">
          </div>
          <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Brand di Footer</label>
            <input type="text" name="footer_brand_name" value="{{ $settings['footer_brand_name'] ?? 'Ilham Jaya Frozen' }}" placeholder="Ilham Jaya Frozen" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-semibold">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Badge Pill Rantai Beku</label>
            <input type="text" name="footer_badge_text" value="{{ $settings['footer_badge_text'] ?? 'Deep Freezer -18°C Billaan Terverifikasi' }}" placeholder="Deep Freezer -18°C Billaan Terverifikasi" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Profil Toko (Footer Kiri)</label>
          <textarea name="footer_description" rows="2" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">{{ $settings['footer_description'] ?? 'Pusat kulakan dan agen distributor sosis bakar jumbo, bratwurst, nugget, kentang goreng, dan aneka frozen food bersertifikasi halal dengan rantai beku -18°C terstandar.' }}</textarea>
        </div>

        <!-- Kolom 2 & 3: Judul & Info COD / Jam -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Kolom Lokasi</label>
            <input type="text" name="footer_location_title" value="{{ $settings['footer_location_title'] ?? 'Lokasi Toko Fisik' }}" placeholder="Lokasi Toko Fisik" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Teks Info COD / Ambil Toko</label>
            <input type="text" name="footer_cod_text" value="{{ $settings['footer_cod_text'] ?? 'Bisa COD & Ambil di Toko Langsung' }}" placeholder="Bisa COD & Ambil di Toko Langsung" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none text-emerald-700 font-semibold">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Kolom Jam Layanan</label>
            <input type="text" name="footer_hours_title" value="{{ $settings['footer_hours_title'] ?? 'Jam Buka & Jadwal Pengiriman' }}" placeholder="Jam Buka & Jadwal Pengiriman" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
          </div>
        </div>

        <!-- Kolom 4: Kemitraan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Kolom Kemitraan</label>
            <input type="text" name="footer_partnership_title" value="{{ $settings['footer_partnership_title'] ?? 'Gabung Kemitraan' }}" placeholder="Gabung Kemitraan" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
          </div>
          <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Kemitraan (Footer Kanan)</label>
            <input type="text" name="footer_partnership_desc" value="{{ $settings['footer_partnership_desc'] ?? 'Dapatkan harga reseller & panduan olesan saus untuk penjual sosis bakar keliling, cafe, dan gerobakan se-Kabupaten Pamekasan.' }}" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
          </div>
        </div>

        <!-- Baris Bawah: Copyright & Tag -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Teks Copyright (Baris Bawah Kiri)</label>
            <input type="text" name="footer_copyright" value="{{ $settings['footer_copyright'] ?? '© 2025 Ilham Jaya Frozen Food • Desa Billaan, Kec. Proppo, Pamekasan.' }}" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Tag Baris Bawah Kanan (Pisahkan dengan •)</label>
            <input type="text" name="footer_bottom_tags" value="{{ $settings['footer_bottom_tags'] ?? 'Cold-Chain Verified • DropX Logistics Integrated • UMKM Pamekasan' }}" placeholder="Cold-Chain Verified • DropX Logistics Integrated • UMKM Pamekasan" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
          </div>
        </div>
      </div>

      <!-- Card: Pengaturan Metode Pengambilan & Ongkos Kirim (Checkout) -->
      <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
        <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
          <span class="material-symbols-outlined text-emerald-600 text-xl">local_shipping</span>
          <div>
            <h2 class="text-sm font-bold text-slate-900">Pengaturan Metode Pengambilan &amp; Ongkos Kirim (Checkout)</h2>
            <p class="text-[11px] text-slate-500">Aktifkan/nonaktifkan pilihan Ambil Toko atau Kurir COD serta sesuaikan teks informasinya di halaman checkout.</p>
          </div>
        </div>

        <!-- Sub-bagian 1: Ambil Toko -->
        <div class="p-4 rounded-xl bg-indigo-50/40 border border-indigo-100 space-y-3">
          <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-indigo-600 text-[19px]">storefront</span>
              <span class="text-xs font-extrabold text-slate-900">Metode 1: Ambil di Toko</span>
            </div>
            <label class="relative inline-flex items-center cursor-pointer select-none">
              <input type="checkbox" name="checkout_pickup_enabled" value="1" {{ ($settings['checkout_pickup_enabled'] ?? '1') == '1' ? 'checked' : '' }} class="sr-only peer" onchange="toggleHeroBtnInputs('checkoutPickupWrapper', 'checkoutPickupStatusText', 'text-indigo-600', this.checked)">
              <div class="w-10 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-indigo-600"></div>
              <span id="checkoutPickupStatusText" class="ml-2 text-[11px] font-bold {{ ($settings['checkout_pickup_enabled'] ?? '1') == '1' ? 'text-indigo-600' : 'text-slate-400' }}">
                {{ ($settings['checkout_pickup_enabled'] ?? '1') == '1' ? 'Aktif' : 'Nonaktif' }}
              </span>
            </label>
          </div>

          <div id="checkoutPickupWrapper" class="space-y-3 transition-all duration-300 {{ ($settings['checkout_pickup_enabled'] ?? '1') == '1' ? 'opacity-100' : 'opacity-40 pointer-events-none' }}">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Teks Tombol Pilihan</label>
                <input type="text" name="pickup_option_label" value="{{ $settings['pickup_option_label'] ?? '🏪 Ambil Toko' }}" class="w-full text-xs rounded-xl border border-slate-200 bg-white py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-semibold">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Kotak Info (Biru)</label>
                <input type="text" name="pickup_info_title" value="{{ $settings['pickup_info_title'] ?? 'Ambil Langsung di Toko (Gratis Ongkir)' }}" class="w-full text-xs rounded-xl border border-slate-200 bg-white py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-semibold">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Label Ringkas di Baris Total</label>
                <input type="text" name="pickup_ongkir_badge" value="{{ $settings['pickup_ongkir_badge'] ?? 'Gratis • Ambil di Toko' }}" class="w-full text-xs rounded-xl border border-slate-200 bg-white py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-semibold text-indigo-700">
              </div>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Penjelasan Ambil di Toko</label>
              <textarea name="pickup_info_note" rows="2" class="w-full text-xs rounded-xl border border-slate-200 bg-white py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">{{ $settings['pickup_info_note'] ?? 'Pesanan Anda kami siapkan dan jaga tetap beku di freezer. Silakan datang langsung ke toko sesuai jam operasional.' }}</textarea>
              <p class="text-[11px] text-slate-400 mt-1">Alamat toko &amp; jam buka di kotak ini otomatis mengikuti pengaturan di atas.</p>
            </div>
          </div>
        </div>

        <!-- Sub-bagian 2: Kurir COD -->
        <div class="p-4 rounded-xl bg-emerald-50/40 border border-emerald-100 space-y-3">
          <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-emerald-600 text-[19px]">two_wheeler</span>
              <span class="text-xs font-extrabold text-slate-900">Metode 2: Kurir COD (Diantar)</span>
            </div>
            <label class="relative inline-flex items-center cursor-pointer select-none">
              <input type="checkbox" name="checkout_courier_enabled" value="1" {{ ($settings['checkout_courier_enabled'] ?? '1') == '1' ? 'checked' : '' }} class="sr-only peer" onchange="toggleHeroBtnInputs('checkoutCourierWrapper', 'checkoutCourierStatusText', 'text-emerald-600', this.checked)">
              <div class="w-10 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-600"></div>
              <span id="checkoutCourierStatusText" class="ml-2 text-[11px] font-bold {{ ($settings['checkout_courier_enabled'] ?? '1') == '1' ? 'text-emerald-600' : 'text-slate-400' }}">
                {{ ($settings['checkout_courier_enabled'] ?? '1') == '1' ? 'Aktif' : 'Nonaktif' }}
              </span>
            </label>
          </div>

          <div id="checkoutCourierWrapper" class="space-y-3 transition-all duration-300 {{ ($settings['checkout_courier_enabled'] ?? '1') == '1' ? 'opacity-100' : 'opacity-40 pointer-events-none' }}">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Teks Tombol Pilihan</label>
                <input type="text" name="courier_option_label" value="{{ $settings['courier_option_label'] ?? '🛵 Kurir COD' }}" class="w-full text-xs rounded-xl border border-slate-200 bg-white py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-semibold">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Info Ongkir (Kotak Hijau)</label>
                <input type="text" name="courier_ongkir_title" value="{{ $settings['courier_ongkir_title'] ?? 'Ongkos Kirim Ramah & Menyesuaikan Jarak' }}" class="w-full text-xs rounded-xl border border-slate-200 bg-white py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-semibold">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Label Ringkas di Baris Total</label>
                <input type="text" name="courier_ongkir_badge" value="{{ $settings['courier_ongkir_badge'] ?? 'Ramah • Bayar di Tempat / Info WA' }}" class="w-full text-xs rounded-xl border border-slate-200 bg-white py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-semibold text-emerald-700">
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Penjelasan Lengkap Kurir COD ke Pembeli</label>
              <textarea name="courier_ongkir_note" rows="2" class="w-full text-xs rounded-xl border border-slate-200 bg-white py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">{{ $settings['courier_ongkir_note'] ?? 'Biaya ongkir sangat terjangkau menyesuaikan jarak lokasi Anda. Tarif pastinya kami infokan dulu via WhatsApp sebelum kurir berangkat, dan dibayar di tempat saat pesanan tiba.' }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Label Input Alamat Pengiriman</label>
                <input type="text" name="courier_address_label" value="{{ $settings['courier_address_label'] ?? 'Alamat Lengkap Pengiriman *' }}" class="w-full text-xs rounded-xl border border-slate-200 bg-white py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-semibold">
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Placeholder / Contoh Pengisian Alamat</label>
                <input type="text" name="courier_address_placeholder" value="{{ $settings['courier_address_placeholder'] ?? 'Dusun / Jalan, RT/RW, Desa, Kecamatan, patokan...' }}" class="w-full text-xs rounded-xl border border-slate-200 bg-white py-2 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 4: Midtrans Payment Gateway (QRIS, VA, E-Wallet) -->
      <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-indigo-600 text-xl">payments</span>
            <div>
              <h2 class="text-sm font-bold text-slate-900">Payment Gateway Midtrans (QRIS, VA &amp; E-Wallet)</h2>
              <p class="text-[11px] text-slate-500">Mendukung otomatisasi pembayaran: QRIS (GoPay/ShopeePay/OVO/Dana), Bank Virtual Account (BCA/BRI/Mandiri/BNI).</p>
            </div>
          </div>
          <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold {{ ($settings['midtrans_is_production'] ?? '0') == '1' ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-800 border border-amber-300' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ ($settings['midtrans_is_production'] ?? '0') == '1' ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></span>
            {{ ($settings['midtrans_is_production'] ?? '0') == '1' ? 'PRODUCTION MODE' : 'SANDBOX / DEMO MODE' }}
          </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Environment Mode</label>
            <select name="midtrans_is_production" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none bg-slate-50 font-semibold">
              <option value="0" {{ ($settings['midtrans_is_production'] ?? '0') == '0' ? 'selected' : '' }}>🧪 Sandbox (Mode Testing Demo)</option>
              <option value="1" {{ ($settings['midtrans_is_production'] ?? '0') == '1' ? 'selected' : '' }}>🚀 Production (Live / Uang Asli)</option>
            </select>
            <p class="text-[11px] text-slate-400 mt-1">Gunakan Sandbox untuk uji coba tanpa potong uang asli.</p>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Midtrans Merchant ID</label>
            <input type="text" name="midtrans_merchant_id" value="{{ $settings['midtrans_merchant_id'] ?? '' }}" placeholder="Contoh: G123456789" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
            <p class="text-[11px] text-slate-400 mt-1">ID Merchant dari akun dashboard Midtrans.</p>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Midtrans Client Key</label>
            <input type="text" name="midtrans_client_key" value="{{ $settings['midtrans_client_key'] ?? '' }}" placeholder="SB-Mid-client-xxxx atau Mid-client-xxxx" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
            <p class="text-[11px] text-slate-400 mt-1">Digunakan untuk frontend Snap Pop-up.</p>
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Midtrans Server Key (Rahasia)</label>
          <input type="password" name="midtrans_server_key" value="{{ $settings['midtrans_server_key'] ?? '' }}" placeholder="SB-Mid-server-xxxx atau Mid-server-xxxx" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
          <p class="text-[11px] text-slate-400 mt-1">Kunci rahasia dari menu <code class="bg-slate-100 px-1 py-0.5 rounded text-indigo-600 font-bold">Settings &gt; Access Keys</code> di portal Midtrans.</p>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 text-[11px] text-slate-600 space-y-1">
          <div class="font-bold flex items-center gap-1.5 text-slate-800">
            <span class="material-symbols-outlined text-[16px] text-indigo-600">info</span>
            <span>URL Webhook / Notification Callback Toko:</span>
          </div>
          <p class="font-mono bg-white px-2.5 py-1.5 rounded-lg border border-slate-200 text-indigo-700 select-all font-semibold">
            {{ url('/midtrans/callback') }}
          </p>
          <p class="text-[10px] text-slate-500">Salin URL di atas ke menu <strong>Settings &gt; Configuration &gt; Payment Notification URL</strong> di dashboard Midtrans.</p>
        </div>
      </div>

      <div class="flex items-center justify-end gap-3 pt-2">
        <button type="button" onclick="cancelSettingsChanges()" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
          Batal
        </button>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm flex items-center gap-2">
          <span class="material-symbols-outlined text-[18px]">save</span>
          <span>Simpan Perubahan Pengaturan</span>
        </button>
      </div>

    </form>
  </div>
  @include('admin.footer')
</main>

<script>
  function toggleSidebar() {
    const sidebar = document.getElementById('mainSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    sidebar.classList.toggle('-translate-x-full');
    backdrop.classList.toggle('hidden');
  }

  // Preview Upload Gambar Logo Admin
  function previewAdminLogo(input) {
    if (input.files && input.files[0]) {
      const file = input.files[0];
      const label = document.getElementById('adminLogoFileLabel');
      if (label) {
        label.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
        label.classList.add('text-indigo-600', 'font-bold');
      }

      const reader = new FileReader();
      reader.onload = function(e) {
        const img = document.getElementById('adminLogoPreview');
        const text = document.getElementById('adminLogoTextPreview');
        if (img) {
          img.src = e.target.result;
          img.classList.remove('hidden');
        }
        if (text) {
          text.classList.add('hidden');
        }
      }
      reader.readAsDataURL(file);
    }
  }

  // Live Toggle Pengaturan Tombol Hero (WA & Promo)
  function toggleHeroBtnInputs(wrapperId, statusTextId, activeColorClass, isEnabled) {
    const wrapper = document.getElementById(wrapperId);
    const statusText = document.getElementById(statusTextId);
    if (wrapper) {
      wrapper.classList.toggle('opacity-100', isEnabled);
      wrapper.classList.toggle('opacity-40', !isEnabled);
      wrapper.classList.toggle('pointer-events-none', !isEnabled);
    }
    if (statusText) {
      statusText.textContent = isEnabled ? 'Aktif' : 'Nonaktif';
      statusText.classList.toggle('text-slate-400', !isEnabled);
      statusText.classList.toggle(activeColorClass, isEnabled);
    }
  }

  function cancelSettingsChanges() {
    const form = document.querySelector('form[action="/admin/pengaturan"]');

    if (form) {
      form.reset();
    }

    window.location.assign('/admin/pengaturan');
  }
</script>
</body>
</html>
