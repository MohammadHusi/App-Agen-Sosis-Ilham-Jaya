<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <link rel="icon" type="image/png" href="{{ asset('images/tab/Ilham%20Jaya%20Frozen%20Food.png') }}">
  <title>Login Admin - Agen Sosis &amp; Frozen Food Ilham Jaya</title>
  <!-- Tailwind CSS v3 CDN -->
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
  <!-- Google Fonts: Plus Jakarta Sans & Inter -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
  <!-- Material Symbols Outlined -->
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #f7f9fb;
    }
    .font-num {
      font-family: 'Inter', sans-serif;
    }
  </style>
</head>
<body class="min-h-screen bg-[#f7f9fb] flex flex-col justify-center items-center p-4 sm:p-6 text-[#191c1e] antialiased">

  <!-- Main Login Section -->
  <main class="w-full max-w-md my-auto">

      <!-- Clean White Card Matching Dashboard Style -->
      <div class="bg-white rounded-2xl border border-[#e0e3e5] shadow-sm p-6 sm:p-8">

        <!-- Title Header -->
        <div class="text-center mb-6">
          <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center mx-auto mb-3 shadow-xs">
            <span class="material-symbols-outlined text-2xl">shield_person</span>
          </div>
          <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Login Portal Admin</h1>
          <p class="text-xs text-slate-500 mt-1">Sistem Manajemen Stok Freezer &amp; Grosir Sosis Proppo</p>
        </div>

        <!-- Alert Error -->
        @if($errors->any())
          <div class="mb-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-start gap-2.5">
            <span class="material-symbols-outlined text-rose-600 text-[18px] shrink-0 mt-0.5">error</span>
            <div class="font-medium space-y-0.5">
              @foreach($errors->all() as $err)
                <div>{{ $err }}</div>
              @endforeach
            </div>
          </div>
        @endif

        <!-- Alert Success -->
        @if(session('success'))
          <div class="mb-5 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-start gap-2.5">
            <span class="material-symbols-outlined text-emerald-600 text-[18px] shrink-0 mt-0.5">check_circle</span>
            <div class="font-medium">{{ session('success') }}</div>
          </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
          @csrf

          <!-- Email Input -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email Administrator</label>
            <div class="relative">
              <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px] pointer-events-none">mail</span>
              <input 
                type="email" 
                name="email" 
                value="{{ old('email', 'admin@ilhamjaya.com') }}" 
                required 
                autofocus
                placeholder="admin@ilhamjaya.com" 
                class="w-full pl-9 pr-3 py-2 bg-[#f2f4f6] hover:bg-[#eceef0] focus:bg-white text-xs text-slate-900 rounded-lg border border-transparent focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 font-medium transition-all"
              />
            </div>
          </div>

          <!-- Password Input -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
            <div class="relative">
              <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px] pointer-events-none">lock</span>
              <input 
                type="password" 
                id="adminPasswordInput"
                name="password" 
                required 
                placeholder="Masukkan password admin" 
                class="w-full pl-9 pr-10 py-2 bg-[#f2f4f6] hover:bg-[#eceef0] focus:bg-white text-xs text-slate-900 rounded-lg border border-transparent focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 font-medium transition-all"
              />
              <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 transition-colors">
                <span id="pwdIcon" class="material-symbols-outlined text-[18px]">visibility</span>
              </button>
            </div>
          </div>

          <!-- Remember Me -->
          <div class="flex items-center justify-between pt-0.5">
            <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-slate-600 select-none">
              <input type="checkbox" name="remember" class="w-4 h-4 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500">
              <span>Ingat saya di perangkat ini</span>
            </label>
          </div>

          <!-- Login Button (Matching Primary Indigo Theme) -->
          <div class="pt-2">
            <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-xs transition-colors flex items-center justify-center gap-2">
              <span class="material-symbols-outlined text-[18px]">login</span>
              <span>Masuk ke Dashboard Admin</span>
            </button>
          </div>

          <!-- Register Link -->
          <div class="text-center pt-3 border-t border-slate-100">
            <p class="text-xs text-slate-500">
              Belum memiliki akun admin?
              <a href="{{ route('admin.register') }}" class="font-semibold text-indigo-600 hover:text-indigo-800 transition-colors ml-1">
                Daftar Administrator
              </a>
            </p>
          </div>
        </form>

      </div>

    </div>
  </main>

  <script>
    function togglePasswordVisibility() {
      const input = document.getElementById('adminPasswordInput');
      const icon = document.getElementById('pwdIcon');
      if (input.type === 'password') {
        input.type = 'text';
        icon.innerText = 'visibility_off';
      } else {
        input.type = 'password';
        icon.innerText = 'visibility';
      }
    }
  </script>
</body>
</html>
