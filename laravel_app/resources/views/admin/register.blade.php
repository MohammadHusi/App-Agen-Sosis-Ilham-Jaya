<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <link rel="icon" type="image/png" href="{{ asset('images/tab/Ilham%20Jaya%20Frozen%20Food.png') }}">
  <title>Registrasi Admin - Agen Sosis &amp; Frozen Food Ilham Jaya</title>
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

  <!-- Main Register Section -->
  <main class="w-full max-w-md my-auto">

      <!-- Clean White Card Matching Dashboard Style -->
      <div class="bg-white rounded-2xl border border-[#e0e3e5] shadow-sm p-6 sm:p-8">

        <!-- Title Header -->
        <div class="text-center mb-6">
          <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center mx-auto mb-3 shadow-xs">
            <span class="material-symbols-outlined text-2xl">person_add</span>
          </div>
          <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Daftar Akun Admin</h1>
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

        <form action="{{ route('admin.register.submit') }}" method="POST" class="space-y-4">
          @csrf

          <!-- Nama Lengkap -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
            <div class="relative">
              <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px] pointer-events-none">person</span>
              <input 
                type="text" 
                name="name" 
                value="{{ old('name') }}" 
                required 
                autofocus
                placeholder="cth. Ilham Wahyudi" 
                class="w-full pl-9 pr-3 py-2 bg-[#f2f4f6] hover:bg-[#eceef0] focus:bg-white text-xs text-slate-900 rounded-lg border border-transparent focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 font-medium transition-all"
              />
            </div>
          </div>

          <!-- Email Input -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email Administrator</label>
            <div class="relative">
              <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px] pointer-events-none">mail</span>
              <input 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                required 
                placeholder="nama@ilhamjaya.com" 
                class="w-full pl-9 pr-3 py-2 bg-[#f2f4f6] hover:bg-[#eceef0] focus:bg-white text-xs text-slate-900 rounded-lg border border-transparent focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 font-medium transition-all"
              />
            </div>
          </div>

          <!-- Phone Input -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor WhatsApp / HP (Opsional)</label>
            <div class="relative">
              <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px] pointer-events-none">call</span>
              <input 
                type="tel" 
                name="phone" 
                value="{{ old('phone') }}" 
                placeholder="cth. 081234567890" 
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
                id="regPasswordInput"
                name="password" 
                required 
                placeholder="Minimal 6 karakter" 
                class="w-full pl-9 pr-10 py-2 bg-[#f2f4f6] hover:bg-[#eceef0] focus:bg-white text-xs text-slate-900 rounded-lg border border-transparent focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 font-medium transition-all"
              />
              <button type="button" onclick="togglePasswordVisibility('regPasswordInput', 'pwdIcon1')" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 transition-colors">
                <span id="pwdIcon1" class="material-symbols-outlined text-[18px]">visibility</span>
              </button>
            </div>
          </div>

          <!-- Password Confirmation -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi</label>
            <div class="relative">
              <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-slate-400 text-[18px] pointer-events-none">lock_reset</span>
              <input 
                type="password" 
                id="regPasswordConfirmInput"
                name="password_confirmation" 
                required 
                placeholder="Ulangi kata sandi" 
                class="w-full pl-9 pr-10 py-2 bg-[#f2f4f6] hover:bg-[#eceef0] focus:bg-white text-xs text-slate-900 rounded-lg border border-transparent focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 font-medium transition-all"
              />
              <button type="button" onclick="togglePasswordVisibility('regPasswordConfirmInput', 'pwdIcon2')" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 transition-colors">
                <span id="pwdIcon2" class="material-symbols-outlined text-[18px]">visibility</span>
              </button>
            </div>
          </div>

          <!-- Submit Button -->
          <div class="pt-2">
            <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-xs transition-colors flex items-center justify-center gap-2">
              <span class="material-symbols-outlined text-[18px]">how_to_reg</span>
              <span>Daftarkan Akun Admin</span>
            </button>
          </div>

          <!-- Login Link -->
          <div class="text-center pt-3 border-t border-slate-100">
            <p class="text-xs text-slate-500">
              Sudah memiliki akun admin?
              <a href="{{ route('admin.login') }}" class="font-semibold text-indigo-600 hover:text-indigo-800 transition-colors ml-1">
                Masuk di Sini
              </a>
            </p>
          </div>
        </form>

      </div>
  </main>

  <script>
    function togglePasswordVisibility(inputId, iconId) {
      const input = document.getElementById(inputId);
      const icon = document.getElementById(iconId);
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
