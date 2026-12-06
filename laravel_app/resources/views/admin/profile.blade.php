<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Saya - Ilham Jaya Admin</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    .font-num { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-[#f7f9fb] text-[#191c1e] antialiased min-h-screen flex flex-col">

<div id="sidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 z-30 hidden bg-slate-900/60 backdrop-blur-xs transition-opacity lg:hidden"></div>

<aside id="mainSidebar" class="fixed bottom-0 left-0 top-0 z-40 flex w-64 -translate-x-full flex-col bg-white shadow-[1px_0_0_0_#e0e3e5] transition-transform duration-300 ease-in-out lg:translate-x-0">
  @include('admin.sidebar')
</aside>

<header class="fixed left-0 right-0 top-0 z-20 flex h-16 items-center justify-between bg-white px-4 shadow-[0_1px_0_0_#e0e3e5] sm:px-6 lg:left-64">
  <button onclick="toggleSidebar()" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
    <span class="material-symbols-outlined text-xl">menu</span>
  </button>
  <div class="ml-auto flex items-center gap-3">
    @include('admin.navbar-right')
  </div>
</header>

<main class="flex min-h-screen flex-col justify-between bg-[#f7f9fb] pl-0 pt-16 lg:pl-64">
  <div class="mx-auto w-full max-w-7xl space-y-5 p-4 sm:p-6">
    <div>
      <nav class="mb-2 flex items-center gap-1.5 text-xs text-slate-500">
        <a href="/admin" class="flex items-center gap-1 transition-colors hover:text-indigo-600">
          <span class="material-symbols-outlined text-[16px]">home</span>
          <span>Dashboard</span>
        </a>
        <span class="material-symbols-outlined text-[14px] text-slate-400">chevron_right</span>
        <span>Pengguna &amp; Akun</span>
        <span class="material-symbols-outlined text-[14px] text-slate-400">chevron_right</span>
        <span class="font-semibold text-indigo-600">Profil Saya</span>
      </nav>
      <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Profil Saya</h1>
      <p class="mt-1 text-xs text-slate-500">Kelola informasi akun administrator Anda.</p>
    </div>

    @if($errors->any())
    <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
      @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
      @endforeach
    </div>
    @endif

    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-[280px_minmax(0,1fr)]">
      <section class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-[0_8px_30px_rgba(15,23,42,0.04)]">
        <div class="flex flex-col items-center text-center">
          @if($admin->avatar)
            <div class="rounded-[28px] border border-slate-100 bg-slate-50 p-1.5 shadow-sm">
              <img src="{{ asset('storage/' . $admin->avatar) }}" alt="Foto {{ $admin->name }}" class="h-28 w-28 rounded-[22px] object-cover">
            </div>
          @else
            <div class="flex h-28 w-28 items-center justify-center rounded-[28px] border border-indigo-100 bg-gradient-to-br from-indigo-50 to-white text-3xl font-extrabold text-indigo-600 shadow-sm ring-4 ring-white">
              {{ strtoupper(substr($admin->name, 0, 2)) }}
            </div>
          @endif
          <h2 class="mt-5 text-lg font-extrabold tracking-tight text-slate-900">{{ $admin->name }}</h2>
          <span class="mt-2 inline-flex items-center gap-1.5 rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1 text-[11px] font-bold text-indigo-700">
            <span class="material-symbols-outlined text-[15px]">verified_user</span>
            Administrator
          </span>
          <p class="mt-4 max-w-full break-all border-t border-slate-100 pt-4 text-xs font-semibold text-slate-500">{{ $admin->email }}</p>
        </div>
      </section>

      <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-[0_8px_30px_rgba(15,23,42,0.04)]">
        <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
          <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
              <span class="material-symbols-outlined text-[21px]">manage_accounts</span>
            </div>
            <div>
              <h2 class="text-sm font-extrabold text-slate-900">Informasi Akun</h2>
              <p class="mt-0.5 text-[11px] text-slate-400">Perbarui data administrator Anda</p>
            </div>
          </div>
        </div>

        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="p-5 sm:p-6">
          @csrf
          @method('PUT')

          <div class="space-y-5">
            <div class="grid grid-cols-1 gap-x-5 gap-y-4 md:grid-cols-2">
              <div>
                <label class="mb-1.5 block text-[11px] font-bold text-slate-700">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $admin->name) }}" required class="h-11 w-full rounded-xl border-slate-200 bg-slate-50/50 px-3.5 text-sm text-slate-800 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500/15">
              </div>
              <div>
                <label class="mb-1.5 block text-[11px] font-bold text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email', $admin->email) }}" required class="h-11 w-full rounded-xl border-slate-200 bg-slate-50/50 px-3.5 text-sm text-slate-800 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500/15">
              </div>
              <div>
                <label class="mb-1.5 block text-[11px] font-bold text-slate-700">Nomor WhatsApp / Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $admin->phone) }}" class="h-11 w-full rounded-xl border-slate-200 bg-slate-50/50 px-3.5 text-sm text-slate-800 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500/15">
              </div>
              <div>
                <label class="mb-1.5 block text-[11px] font-bold text-slate-700">Alamat</label>
                <input type="text" name="address" value="{{ old('address', $admin->address) }}" class="h-11 w-full rounded-xl border-slate-200 bg-slate-50/50 px-3.5 text-sm text-slate-800 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500/15">
              </div>
              <div>
                <label class="mb-1.5 block text-[11px] font-bold text-slate-700">Kata Sandi Baru</label>
                <input type="password" name="password" autocomplete="new-password" placeholder="Kosongkan jika tidak diganti" class="h-11 w-full rounded-xl border-slate-200 bg-slate-50/50 px-3.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500/15">
              </div>
              <div>
                <label class="mb-1.5 block text-[11px] font-bold text-slate-700">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi kata sandi baru" class="h-11 w-full rounded-xl border-slate-200 bg-slate-50/50 px-3.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500/15">
              </div>
            </div>

            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 p-4">
              <label class="mb-2 block text-[11px] font-bold text-slate-700">Foto Profil</label>
              <input type="file" name="avatar" accept="image/png,image/jpeg,image/webp" class="block w-full rounded-xl border border-slate-200 bg-white text-xs text-slate-500 file:mr-3 file:border-0 file:bg-indigo-50 file:px-4 file:py-2.5 file:text-xs file:font-bold file:text-indigo-700">
              <p class="mt-2 text-[10px] text-slate-400">JPG, PNG, atau WebP · Maksimal 2 MB</p>
            </div>

            <div class="flex items-center justify-end border-t border-slate-100 pt-5">
              <button type="submit" class="flex h-11 items-center gap-2 rounded-xl bg-indigo-600 px-5 text-xs font-bold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700 active:scale-[0.98]">
                <span class="material-symbols-outlined text-[18px]">save</span>
                <span>Simpan Profil</span>
              </button>
            </div>
          </div>
        </form>
      </section>
    </div>
  </div>

  @include('admin.footer')
</main>

<script>
  function toggleSidebar() {
    const sidebar = document.getElementById('mainSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    if (!sidebar || !backdrop) return;
    sidebar.classList.toggle('-translate-x-full');
    backdrop.classList.toggle('hidden');
  }
</script>
</body>
</html>
