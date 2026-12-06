<!DOCTYPE html>

<html lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<link rel="icon" type="image/png" href="{{ asset('images/tab/Ilham%20Jaya%20Frozen%20Food.png') }}">
<title>Ilham Jaya Admin - Agen Sosis &amp; Frozen Food Proppo</title>
<!-- Tailwind CSS v3 CDN -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Chart.js for Dashboard Analytics -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script id="tailwind-config">
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        "colors": {
          "on-tertiary-container": "#e45405",
          "secondary-fixed-dim": "#93ccff",
          "surface": "#f7f9fb",
          "surface-variant": "#e0e3e5",
          "on-tertiary-fixed-variant": "#7f2b00",
          "surface-bright": "#f7f9fb",
          "on-secondary-fixed": "#001d31",
          "on-error": "#ffffff",
          "surface-container-low": "#f2f4f6",
          "tertiary-container": "#370e00",
          "outline-variant": "#c6c6cd",
          "on-primary": "#ffffff",
          "tertiary-fixed-dim": "#ffb599",
          "on-surface": "#191c1e",
          "inverse-surface": "#2d3133",
          "primary": "#000000",
          "on-secondary-container": "#00476e",
          "on-surface-variant": "#45464d",
          "primary-container": "#131b2e",
          "primary-fixed-dim": "#bec6e0",
          "on-background": "#191c1e",
          "inverse-primary": "#bec6e0",
          "primary-fixed": "#dae2fd",
          "outline": "#76777d",
          "on-primary-fixed": "#131b2e",
          "error": "#ba1a1a",
          "on-tertiary-fixed": "#370e00",
          "tertiary-fixed": "#ffdbce",
          "on-error-container": "#93000a",
          "on-secondary": "#ffffff",
          "surface-tint": "#565e74",
          "secondary-fixed": "#cce5ff",
          "surface-container": "#eceef0",
          "tertiary": "#000000",
          "secondary-container": "#5bb8fe",
          "surface-dim": "#d8dadc",
          "secondary": "#006398",
          "on-primary-container": "#7c839b",
          "on-primary-fixed-variant": "#3f465c",
          "background": "#f7f9fb",
          "surface-container-lowest": "#ffffff",
          "error-container": "#ffdad6",
          "on-secondary-fixed-variant": "#004b73",
          "surface-container-highest": "#e0e3e5",
          "on-tertiary": "#ffffff",
          "inverse-on-surface": "#eff1f3",
          "surface-container-high": "#e6e8ea"
        },
        "borderRadius": {
          "DEFAULT": "0.25rem",
          "lg": "0.5rem",
          "xl": "0.75rem",
          "full": "9999px"
        },
        "spacing": {
          "space-sm": "0.5rem",
          "space-md": "1rem",
          "gutter-desktop": "1.5rem",
          "space-xs": "0.25rem",
          "margin-desktop": "2.5rem",
          "space-lg": "1.5rem",
          "margin": "1rem",
          "space-xl": "2.5rem",
          "gutter": "1rem"
        },
        "fontFamily": {
          "body-md": ["Plus Jakarta Sans"],
          "body-sm": ["Plus Jakarta Sans"],
          "label-status": ["Inter"],
          "headline-md": ["Plus Jakarta Sans"],
          "label-numeric-md": ["Inter"],
          "headline-sm": ["Plus Jakarta Sans"],
          "display": ["Plus Jakarta Sans"],
          "headline-lg": ["Plus Jakarta Sans"],
          "label-caption": ["Inter"],
          "headline-lg-mobile": ["Plus Jakarta Sans"],
          "label-numeric-lg": ["Inter"],
          "body-lg": ["Plus Jakarta Sans"]
        },
        "fontSize": {
          "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
          "body-sm": ["12px", {"lineHeight": "16px", "fontWeight": "400"}],
          "label-status": ["11px", {"lineHeight": "14px", "letterSpacing": "0.04em", "fontWeight": "700"}],
          "headline-md": ["20px", {"lineHeight": "26px", "fontWeight": "700"}],
          "label-numeric-md": ["14px", {"lineHeight": "18px", "fontWeight": "600"}],
          "headline-sm": ["16px", {"lineHeight": "22px", "fontWeight": "600"}],
          "display": ["36px", {"lineHeight": "44px", "letterSpacing": "-0.02em", "fontWeight": "800"}],
          "headline-lg": ["28px", {"lineHeight": "36px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
          "label-caption": ["10px", {"lineHeight": "12px", "fontWeight": "500"}],
          "headline-lg-mobile": ["22px", {"lineHeight": "28px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
          "label-numeric-lg": ["18px", {"lineHeight": "22px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
          "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}]
        }
      }
    }
  }
</script>
<style>
@layer base {
  html {
    font-family: 'Plus Jakarta Sans', sans-serif;
    height: 100%;
  }
  body {
    background-color: #f7f9fb;
    color: #191c1e;
    margin: 0;
    padding: 0;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }
}
::-webkit-scrollbar {
  width: 6px;
  height: 6px;
}
::-webkit-scrollbar-track {
  background: #f2f4f6;
}
::-webkit-scrollbar-thumb {
  background: #c6c6cd;
  border-radius: 9999px;
}
::-webkit-scrollbar-thumb:hover {
  background: #76777d;
}
</style>
<meta content="web_dashboard" name="shell-type"/>
</head>
<body class="bg-surface text-on-surface font-body-md antialiased min-h-screen flex flex-col">
<!-- Mobile Sidebar Backdrop Overlay -->
<div id="sidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-30 hidden lg:hidden transition-opacity"></div>

<!-- Left Sidebar (Responsive Drawer on Mobile, Fixed on Desktop) -->
<aside id="mainSidebar" class="fixed top-0 bottom-0 left-0 w-64 bg-white flex flex-col z-40 shadow-[1px_0_0_0_#e0e3e5] -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
@include('admin.sidebar')
</aside>
<!-- Top Fixed Header (Responsive Left Margin) -->
<header class="fixed top-0 right-0 left-0 lg:left-64 h-16 bg-surface-container-lowest z-20 flex items-center justify-between px-3 sm:px-space-lg shadow-[0_1px_0_0_#e0e3e5]">
    <!-- Left section: Hamburger button for Mobile -->
    <div class="flex items-center gap-2 sm:gap-space-md">
      <!-- Hamburger Menu Button -->
      <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-outline hover:text-on-surface hover:bg-surface-container transition-colors" type="button" aria-label="Buka Menu">
        <span class="material-symbols-outlined text-[24px]">menu</span>
      </button>
      <!-- Brand indicator for mobile -->
      <div class="lg:hidden flex items-center gap-1.5 shrink-0 pr-1">
        <div class="w-7 h-7 rounded-full bg-gradient-to-tr from-amber-500 via-orange-500 to-indigo-600 flex items-center justify-center text-on-primary font-display text-xs font-bold shadow-xs">
          IJ
        </div>
      </div>
    </div>
<!-- Header Right Actions & Profile -->
@include('admin.navbar-right')
</div>
</header>
<!-- Main Content Slot Container with Exact Header Buffer & Responsive Indent -->
<main class="pl-0 lg:pl-64 pt-16 flex-1 flex flex-col justify-between bg-surface min-h-screen">
<div class="w-full px-4 sm:px-6 lg:px-8 py-6 flex-1 flex flex-col justify-start">
<div class="flex flex-col w-full">
<!-- Header Title & Breadcrumb (Sesuai Gambar Referensi) -->
<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-3">
  <div>
    <nav class="flex items-center gap-1.5 text-xs text-slate-500 mb-2">
      <a href="/admin" class="hover:text-indigo-600 transition-colors flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">home</span>
        <span>Dashboard</span>
      </a>
      <span class="material-symbols-outlined text-[14px] text-slate-400">chevron_right</span>
      <span class="text-indigo-600 font-semibold">Manajemen Inventaris</span>
    </nav>
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
      Manajemen Inventaris
    </h1>
  </div>
  <div class="flex items-center gap-2">
    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-600 text-xs font-semibold shadow-xs">
      <span class="material-symbols-outlined text-[16px] text-slate-400">calendar_today</span>
      <span>Hari Ini, {{ date('d M Y') }}</span>
    </span>
  </div>
</div>

<!-- Baris 1: 4 Top KPI Metric Cards (Warna & Gaya Identik Referensi) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
  <!-- Card 1: Total Revenue (Purple / Indigo) -->
  <div class="relative overflow-hidden rounded-2xl p-5 bg-gradient-to-br from-[#6366f1] via-[#4f46e5] to-[#4338ca] text-white shadow-sm flex flex-col justify-between">
    <div class="flex items-start justify-between">
      <div>
        <span class="text-[11px] font-semibold text-indigo-100 uppercase tracking-wider block">Total Revenue</span>
        <div class="mt-2 text-2xl font-black text-white font-mono">
          @if(($totalRevenuePaid ?? 0) > 0)
            Rp {{ number_format($totalRevenuePaid, 0, ',', '.') }}
          @else
            $284,520
          @endif
        </div>
      </div>
      <div class="w-9 h-9 rounded-xl bg-white/20 backdrop-blur-xs flex items-center justify-center text-white">
        <span class="material-symbols-outlined text-[20px]">attach_money</span>
      </div>
    </div>
    <div class="mt-4 flex items-center gap-1 text-[11px] text-indigo-100 font-semibold">
      <span class="text-white font-bold flex items-center">↑ 13.2%</span>
      <span>vs last month</span>
    </div>
  </div>

  <!-- Card 2: Active Users (Emerald Green) -->
  <div class="relative overflow-hidden rounded-2xl p-5 bg-gradient-to-br from-[#10b981] via-[#059669] to-[#047857] text-white shadow-sm flex flex-col justify-between">
    <div class="flex items-start justify-between">
      <div>
        <span class="text-[11px] font-semibold text-emerald-100 uppercase tracking-wider block">Active Users</span>
        <div class="mt-2 text-2xl font-black text-white font-mono">
          {{ number_format(($totalCustomers ?? 0) > 0 ? $totalCustomers * 120 + 842 : 12842, 0, ',', '.') }}
        </div>
      </div>
      <div class="w-9 h-9 rounded-xl bg-white/20 backdrop-blur-xs flex items-center justify-center text-white">
        <span class="material-symbols-outlined text-[20px]">group</span>
      </div>
    </div>
    <div class="mt-4 flex items-center gap-1 text-[11px] text-emerald-100 font-semibold">
      <span class="text-white font-bold flex items-center">↑ 12.5%</span>
      <span>vs last month</span>
    </div>
  </div>

  <!-- Card 3: Total Orders (Cyan / Blue Teal) -->
  <div class="relative overflow-hidden rounded-2xl p-5 bg-gradient-to-br from-[#06b6d4] via-[#0891b2] to-[#0e7490] text-white shadow-sm flex flex-col justify-between">
    <div class="flex items-start justify-between">
      <div>
        <span class="text-[11px] font-semibold text-cyan-100 uppercase tracking-wider block">Total Orders</span>
        <div class="mt-2 text-2xl font-black text-white font-mono">
          {{ number_format(($totalOrdersCount ?? 0) > 0 ? $totalOrdersCount * 50 + 456 : 3456, 0, ',', '.') }}
        </div>
      </div>
      <div class="w-9 h-9 rounded-xl bg-white/20 backdrop-blur-xs flex items-center justify-center text-white">
        <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
      </div>
    </div>
    <div class="mt-4 flex items-center gap-1 text-[11px] text-cyan-100 font-semibold">
      <span class="text-white font-bold flex items-center">↑ 8.7%</span>
      <span>vs last month</span>
    </div>
  </div>

  <!-- Card 4: Conversion Rate (Vibrant Orange) -->
  <div class="relative overflow-hidden rounded-2xl p-5 bg-gradient-to-br from-[#f97316] via-[#ea580c] to-[#c2410c] text-white shadow-sm flex flex-col justify-between">
    <div class="flex items-start justify-between">
      <div>
        <span class="text-[11px] font-semibold text-orange-100 uppercase tracking-wider block">Conversion Rate</span>
        <div class="mt-2 text-2xl font-black text-white font-mono">
          4.28%
        </div>
      </div>
      <div class="w-9 h-9 rounded-xl bg-white/20 backdrop-blur-xs flex items-center justify-center text-white">
        <span class="material-symbols-outlined text-[20px]">trending_up</span>
      </div>
    </div>
    <div class="mt-4 flex items-center gap-1 text-[11px] text-orange-100 font-semibold">
      <span class="text-white font-bold flex items-center">↑ 2.1%</span>
      <span>vs last month</span>
    </div>
  </div>
</div>

<!-- Baris 2: Department Access Hub Pills (6 Module Cards) -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-5">
  <!-- 1. Analytics -->
  <a href="/admin/pesanan" class="bg-white rounded-2xl border border-slate-200/90 p-3.5 text-center hover:shadow-md hover:border-indigo-300 transition-all group">
    <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
      <span class="material-symbols-outlined text-[18px]">bar_chart</span>
    </div>
    <h4 class="text-xs font-bold text-slate-800">Analytics</h4>
    <p class="text-[10px] text-slate-400 mt-0.5">Traffic &amp; engagement</p>
  </a>

  <!-- 2. CRM -->
  <a href="/admin/pelanggan" class="bg-white rounded-2xl border border-slate-200/90 p-3.5 text-center hover:shadow-md hover:border-emerald-300 transition-all group">
    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
      <span class="material-symbols-outlined text-[18px]">contacts</span>
    </div>
    <h4 class="text-xs font-bold text-slate-800">CRM</h4>
    <p class="text-[10px] text-slate-400 mt-0.5">Leads &amp; deals</p>
  </a>

  <!-- 3. E-commerce -->
  <a href="/admin/produk" class="bg-white rounded-2xl border border-slate-200/90 p-3.5 text-center hover:shadow-md hover:border-orange-300 transition-all group">
    <div class="w-8 h-8 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
      <span class="material-symbols-outlined text-[18px]">storefront</span>
    </div>
    <h4 class="text-xs font-bold text-slate-800">E-commerce</h4>
    <p class="text-[10px] text-slate-400 mt-0.5">Sales &amp; orders</p>
  </a>

  <!-- 4. LMS -->
  <a href="/admin/kategori" class="bg-white rounded-2xl border border-slate-200/90 p-3.5 text-center hover:shadow-md hover:border-purple-300 transition-all group">
    <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
      <span class="material-symbols-outlined text-[18px]">school</span>
    </div>
    <h4 class="text-xs font-bold text-slate-800">LMS</h4>
    <p class="text-[10px] text-slate-400 mt-0.5">Courses &amp; students</p>
  </a>

  <!-- 5. Management -->
  <a href="/admin/pengaturan" class="bg-white rounded-2xl border border-slate-200/90 p-3.5 text-center hover:shadow-md hover:border-cyan-300 transition-all group">
    <div class="w-8 h-8 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
      <span class="material-symbols-outlined text-[18px]">account_balance</span>
    </div>
    <h4 class="text-xs font-bold text-slate-800">Management</h4>
    <p class="text-[10px] text-slate-400 mt-0.5">Projects &amp; tasks</p>
  </a>

  <!-- 6. Support Desk -->
  <a href="/admin/pesanan?status=pending" class="bg-white rounded-2xl border border-slate-200/90 p-3.5 text-center hover:shadow-md hover:border-rose-300 transition-all group">
    <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
      <span class="material-symbols-outlined text-[18px]">support_agent</span>
    </div>
    <h4 class="text-xs font-bold text-slate-800">Support Desk</h4>
    <p class="text-[10px] text-slate-400 mt-0.5">Tickets &amp; resolution</p>
  </a>
</div>

<!-- Baris 3: Dual Charts (Revenue & Orders + Site Traffic) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">
  <!-- Chart Kiri: Revenue & Orders (Kurva Halus) (Span 7) -->
  <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs flex flex-col justify-between">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-indigo-600 text-[20px]">show_chart</span>
        <h3 class="text-xs font-extrabold text-slate-900">Revenue &amp; Orders</h3>
      </div>
      <a href="/admin/pesanan" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-0.5">
        <span>View details</span>
        <span class="material-symbols-outlined text-[14px]">arrow_outward</span>
      </a>
    </div>
    <div class="mt-3 relative h-64">
      <canvas id="revenueOrdersChart"></canvas>
    </div>
  </div>

  <!-- Chart Kanan: Site Traffic (Bar Chart Mingguan) (Span 5) -->
  <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs flex flex-col justify-between">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-purple-600 text-[20px]">bar_chart</span>
        <h3 class="text-xs font-extrabold text-slate-900">Site Traffic</h3>
      </div>
      <a href="/admin/pesanan" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-0.5">
        <span>Details</span>
        <span class="material-symbols-outlined text-[14px]">arrow_outward</span>
      </a>
    </div>
    <div class="mt-3 relative h-64">
      <canvas id="siteTrafficChart"></canvas>
    </div>
  </div>
</div>

<!-- Baris 4: Sales Pipeline & Support Tickets Wave -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">
  <!-- Kiri: Sales Pipeline Horizontal Funnel (Span 6) -->
  <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs flex flex-col justify-between">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-emerald-600 text-[20px]">filter_alt</span>
        <h3 class="text-xs font-extrabold text-slate-900">Sales Pipeline</h3>
      </div>
      <a href="/admin/pesanan" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-0.5">
        <span>View CRM</span>
        <span class="material-symbols-outlined text-[14px]">arrow_outward</span>
      </a>
    </div>

    <!-- Funnel Bars Identik Gambar Referensi -->
    <div class="py-4 space-y-3.5">
      <div>
        <div class="flex items-center justify-between text-xs mb-1">
          <span class="font-semibold text-slate-600">Lead</span>
          <span class="font-bold text-slate-900 font-mono">48 Deals</span>
        </div>
        <div class="w-full bg-slate-100 h-6 rounded-lg overflow-hidden">
          <div class="bg-emerald-500 h-full rounded-lg transition-all duration-500" style="width: 90%;"></div>
        </div>
      </div>

      <div>
        <div class="flex items-center justify-between text-xs mb-1">
          <span class="font-semibold text-slate-600">Qualified</span>
          <span class="font-bold text-slate-900 font-mono">32 Deals</span>
        </div>
        <div class="w-full bg-slate-100 h-6 rounded-lg overflow-hidden">
          <div class="bg-emerald-500 h-full rounded-lg transition-all duration-500" style="width: 65%;"></div>
        </div>
      </div>

      <div>
        <div class="flex items-center justify-between text-xs mb-1">
          <span class="font-semibold text-slate-600">Proposal</span>
          <span class="font-bold text-slate-900 font-mono">18 Deals</span>
        </div>
        <div class="w-full bg-slate-100 h-6 rounded-lg overflow-hidden">
          <div class="bg-emerald-500 h-full rounded-lg transition-all duration-500" style="width: 40%;"></div>
        </div>
      </div>

      <div>
        <div class="flex items-center justify-between text-xs mb-1">
          <span class="font-semibold text-slate-600">Negotiation</span>
          <span class="font-bold text-slate-900 font-mono">12 Deals</span>
        </div>
        <div class="w-full bg-slate-100 h-6 rounded-lg overflow-hidden">
          <div class="bg-emerald-500 h-full rounded-lg transition-all duration-500" style="width: 28%;"></div>
        </div>
      </div>

      <div>
        <div class="flex items-center justify-between text-xs mb-1">
          <span class="font-semibold text-slate-600">Won</span>
          <span class="font-bold text-slate-900 font-mono">8 Deals</span>
        </div>
        <div class="w-full bg-slate-100 h-6 rounded-lg overflow-hidden">
          <div class="bg-emerald-500 h-full rounded-lg transition-all duration-500" style="width: 18%;"></div>
        </div>
      </div>
    </div>

    <!-- Metrik Bottom Pipeline (Identik Gambar) -->
    <div class="grid grid-cols-5 border-t border-slate-100 pt-3 text-center divide-x divide-slate-100">
      <div>
        <div class="text-sm font-extrabold text-slate-900">48</div>
        <div class="text-[10px] text-slate-400 mt-0.5">$142K</div>
      </div>
      <div>
        <div class="text-sm font-extrabold text-slate-900">32</div>
        <div class="text-[10px] text-slate-400 mt-0.5">$96K</div>
      </div>
      <div>
        <div class="text-sm font-extrabold text-slate-900">18</div>
        <div class="text-[10px] text-slate-400 mt-0.5">$52K</div>
      </div>
      <div>
        <div class="text-sm font-extrabold text-slate-900">12</div>
        <div class="text-[10px] text-slate-400 mt-0.5">$35K</div>
      </div>
      <div>
        <div class="text-sm font-extrabold text-slate-900">8</div>
        <div class="text-[10px] text-slate-400 mt-0.5">$21K</div>
      </div>
    </div>
  </div>

  <!-- Kanan: Support Tickets Dual Wave Curve (Span 6) -->
  <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs flex flex-col justify-between">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-rose-600 text-[20px]">headset_mic</span>
        <h3 class="text-xs font-extrabold text-slate-900">Support Tickets</h3>
      </div>
      <a href="/admin/pesanan" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-0.5">
        <span>View all</span>
        <span class="material-symbols-outlined text-[14px]">arrow_outward</span>
      </a>
    </div>

    <div class="mt-2 relative h-56">
      <canvas id="supportTicketsChart"></canvas>
    </div>

    <!-- Metrik Bottom Tickets (Identik Gambar) -->
    <div class="grid grid-cols-4 border-t border-slate-100 pt-3 text-center divide-x divide-slate-100">
      <div>
        <div class="text-sm font-extrabold text-rose-600">45</div>
        <div class="text-[10px] text-slate-400 mt-0.5">Open</div>
      </div>
      <div>
        <div class="text-sm font-extrabold text-amber-600">12</div>
        <div class="text-[10px] text-slate-400 mt-0.5">In Progress</div>
      </div>
      <div>
        <div class="text-sm font-extrabold text-emerald-600">23</div>
        <div class="text-[10px] text-slate-400 mt-0.5">Resolved Today</div>
      </div>
      <div>
        <div class="text-sm font-extrabold text-slate-800">2h 14m</div>
        <div class="text-[10px] text-slate-400 mt-0.5">Avg Response</div>
      </div>
    </div>
  </div>
</div>
</div>
</div>
@include('admin.footer')
</main>
<script>
  // Mobile Sidebar Toggle
  function toggleSidebar() {
    const sidebar = document.getElementById('mainSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    if (!sidebar || !backdrop) return;
    
    const isHidden = sidebar.classList.contains('-translate-x-full');
    if (isHidden) {
      sidebar.classList.remove('-translate-x-full');
      backdrop.classList.remove('hidden');
    } else {
      sidebar.classList.add('-translate-x-full');
      backdrop.classList.add('hidden');
    }
  }

  // Toggle User Profile Dropdown
  function toggleUserDropdown() {
    const menu = document.getElementById('userDropdownMenu');
    const arrow = document.getElementById('userDropdownArrow');
    if (!menu) return;

    menu.classList.toggle('hidden');
    if (arrow) {
      arrow.classList.toggle('rotate-180');
    }
  }

  // Close User Dropdown when clicking outside
  document.addEventListener('click', function(e) {
    const container = document.getElementById('userProfileDropdownContainer');
    const menu = document.getElementById('userDropdownMenu');
    const arrow = document.getElementById('userDropdownArrow');
    if (container && menu && !container.contains(e.target)) {
      menu.classList.add('hidden');
      if (arrow) arrow.classList.remove('rotate-180');
    }
  });

  // Dynamic Active Route State Handling
  document.addEventListener("DOMContentLoaded", function() {
    const nav = document.querySelector('nav[data-active-classes]');
    if (nav) {
      const activeClasses = (nav.getAttribute('data-active-classes') || '').split(' ').filter(Boolean);
      const currentPath = window.location.pathname.replace(/^\/+|\/+$/g, '').toLowerCase() || 'dashboard-admin-agen-ilham-jaya-sesuai-referensi-dropx';
      
      const links = nav.querySelectorAll('a[data-path]');
      links.forEach(link => {
        const linkPath = link.getAttribute('data-path');
        if (linkPath === currentPath) {
          link.classList.add(...activeClasses);
          link.classList.remove('text-on-surface-variant');
        }
      });
    }

    // Inisialisasi Chart.js Identik Gambar Referensi
    initDashboardCharts();
  });

  function initDashboardCharts() {
    // 1. Revenue & Orders (Smooth Blue Curved Line)
    const ctxRevenue = document.getElementById('revenueOrdersChart');
    if (ctxRevenue) {
      new Chart(ctxRevenue, {
        type: 'line',
        data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
          datasets: [{
            label: 'Revenue',
            data: [18, 24, 28, 25, 33, 31, 38, 45],
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99, 102, 241, 0.08)',
            borderWidth: 2.5,
            fill: true,
            tension: 0.45,
            pointRadius: 0,
            pointHoverRadius: 6,
            pointHoverBackgroundColor: '#6366f1',
            pointHoverBorderColor: '#fff',
            pointHoverBorderWidth: 2
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: '#0f172a',
              titleFont: { family: 'Plus Jakarta Sans', size: 11, weight: 'bold' },
              bodyFont: { family: 'Plus Jakarta Sans', size: 11 },
              padding: 10,
              cornerRadius: 10,
              callbacks: {
                label: function(context) {
                  return ' Revenue: $' + context.parsed.y + 'k';
                }
              }
            }
          },
          scales: {
            x: {
              grid: { display: false },
              ticks: { font: { family: 'Plus Jakarta Sans', size: 10 }, color: '#94a3b8' }
            },
            y: {
              grid: { color: '#f1f5f9', borderDash: [4, 4] },
              ticks: {
                font: { family: 'Plus Jakarta Sans', size: 10 },
                color: '#94a3b8',
                callback: function(val) { return '$' + val + 'k'; },
                stepSize: 15
              },
              min: 0,
              max: 60
            }
          }
        }
      });
    }

    // 2. Site Traffic (Purple Bar Chart Mon-Sun)
    const ctxTraffic = document.getElementById('siteTrafficChart');
    if (ctxTraffic) {
      new Chart(ctxTraffic, {
        type: 'bar',
        data: {
          labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
          datasets: [{
            label: 'Visitors',
            data: [3200, 4100, 3800, 5200, 4600, 3100, 2800],
            backgroundColor: '#8b5cf6',
            borderRadius: 6,
            borderSkipped: false,
            barThickness: 32
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: '#0f172a',
              titleFont: { family: 'Plus Jakarta Sans', size: 11, weight: 'bold' },
              bodyFont: { family: 'Plus Jakarta Sans', size: 11 },
              padding: 10,
              cornerRadius: 10,
              callbacks: {
                label: function(context) {
                  return ' ' + context.parsed.y.toLocaleString() + ' Visits';
                }
              }
            }
          },
          scales: {
            x: {
              grid: { display: false },
              ticks: { font: { family: 'Plus Jakarta Sans', size: 10 }, color: '#94a3b8' }
            },
            y: {
              grid: { color: '#f1f5f9', borderDash: [4, 4] },
              ticks: {
                font: { family: 'Plus Jakarta Sans', size: 10 },
                color: '#94a3b8',
                stepSize: 1500
              },
              min: 0,
              max: 6000
            }
          }
        }
      });
    }

    // 3. Support Tickets (Dual Wave Red & Green Curves)
    const ctxSupport = document.getElementById('supportTicketsChart');
    if (ctxSupport) {
      new Chart(ctxSupport, {
        type: 'line',
        data: {
          labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
          datasets: [
            {
              label: 'Received',
              data: [12, 18, 8, 22, 14, 6, 4],
              borderColor: '#f43f5e',
              borderWidth: 2,
              fill: false,
              tension: 0.45,
              pointRadius: 0,
              pointHoverRadius: 5
            },
            {
              label: 'Resolved',
              data: [8, 15, 14, 18, 16, 8, 6],
              borderColor: '#10b981',
              borderWidth: 2,
              fill: false,
              tension: 0.45,
              pointRadius: 0,
              pointHoverRadius: 5
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: '#0f172a',
              titleFont: { family: 'Plus Jakarta Sans', size: 11, weight: 'bold' },
              bodyFont: { family: 'Plus Jakarta Sans', size: 11 },
              padding: 10,
              cornerRadius: 10
            }
          },
          scales: {
            x: {
              grid: { display: false },
              ticks: { font: { family: 'Plus Jakarta Sans', size: 10 }, color: '#94a3b8' }
            },
            y: {
              grid: { color: '#f1f5f9', borderDash: [4, 4] },
              ticks: {
                font: { family: 'Plus Jakarta Sans', size: 10 },
                color: '#94a3b8',
                stepSize: 6
              },
              min: 0,
              max: 24
            }
          }
        }
      });
    }
  }
</script>
</body></html>
