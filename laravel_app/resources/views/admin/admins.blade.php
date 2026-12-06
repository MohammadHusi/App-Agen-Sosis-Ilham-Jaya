<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<link rel="icon" type="image/png" href="{{ asset('images/tab/Ilham%20Jaya%20Frozen%20Food.png') }}">
<title>Akun Admin - Ilham Jaya Admin</title>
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
        <span class="text-slate-500">Pengguna &amp; Akun</span>
        <span class="material-symbols-outlined text-[14px] text-slate-400">chevron_right</span>
        <span class="text-indigo-600 font-semibold">Akun Admin</span>
      </nav>
      <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
            <span>Daftar Akun Administrator</span>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
              {{ $totalAdmins }} Admin
            </span>
          </h1>
        </div>
        <div>
          <button onclick="openModalAdd()" class="flex items-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition-all shadow-sm shadow-indigo-600/20 active:scale-95 cursor-pointer">
            <span class="material-symbols-outlined text-[18px]">person_add</span>
            <span>Tambah Administrator</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Notifications Alert -->
    @if(session('success'))
      <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-start gap-2.5 shadow-xs">
        <span class="material-symbols-outlined text-emerald-600 text-[18px] shrink-0 mt-0.5">check_circle</span>
        <div class="font-semibold">{{ session('success') }}</div>
      </div>
    @endif

    @if($errors->any())
      <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-start gap-2.5 shadow-xs">
        <span class="material-symbols-outlined text-rose-600 text-[18px] shrink-0 mt-0.5">error</span>
        <div class="font-medium space-y-0.5">
          @foreach($errors->all() as $err)
            <div>{{ $err }}</div>
          @endforeach
        </div>
      </div>
    @endif

    <!-- Admin Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
      <!-- Table Toolbar -->
      <div class="p-3.5 sm:p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
        <!-- Tampilkan Data Selector -->
        <form action="/admin/admins" method="GET" id="perPageForm" class="flex items-center gap-2 text-xs text-slate-500">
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
          <span>admin</span>
        </form>

        <!-- Compact Search Form -->
        <form action="/admin/admins" method="GET" class="flex items-center gap-2">
          @if(request('per_page'))
            <input type="hidden" name="per_page" value="{{ request('per_page') }}">
          @endif
          <div class="relative w-full sm:w-64">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, hp..." class="w-full pl-9 pr-8 py-1.5 text-xs rounded-xl border border-slate-200 bg-slate-50/60 placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all">
            @if(request('search'))
            <a href="/admin/admins{{ request('per_page') ? '?per_page=' . request('per_page') : '' }}" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
              <span class="material-symbols-outlined text-[16px]">close</span>
            </a>
            @endif
          </div>
          <button type="submit" class="px-3.5 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl transition-all active:scale-95 cursor-pointer">
            Cari
          </button>
        </form>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
            <tr>
              <th class="py-3.5 px-4">Nama Administrator</th>
              <th class="py-3.5 px-4">Role Akses</th>
              <th class="py-3.5 px-4">Kontak Telepon</th>
              <th class="py-3.5 px-4">Status Akun</th>
              <th class="py-3.5 px-4">Terdaftar</th>
              <th class="py-3.5 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
            @forelse($admins as $adm)
            <tr class="hover:bg-slate-50/80 transition-colors {{ auth()->id() == $adm->id ? 'bg-indigo-50/20' : '' }}">
              <td class="py-3.5 px-4">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full overflow-hidden bg-gradient-to-tr from-indigo-600 to-violet-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-xs border border-indigo-100">
                    @if($adm->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($adm->avatar))
                      <img src="{{ asset('storage/' . $adm->avatar) }}" alt="{{ $adm->name }}" class="w-full h-full object-cover">
                    @else
                      <span class="uppercase">{{ substr($adm->name, 0, 2) }}</span>
                    @endif
                  </div>
                  <div>
                    <div class="flex items-center gap-1.5">
                      <span class="font-bold text-slate-900">{{ $adm->name }}</span>
                      @if(auth()->id() == $adm->id)
                        <span class="px-1.5 py-0.2 rounded-md bg-emerald-100 text-emerald-800 text-[9px] font-bold">Anda</span>
                      @endif
                    </div>
                    <span class="text-[11px] text-slate-400 font-mono">{{ $adm->email }}</span>
                  </div>
                </div>
              </td>
              <td class="py-3.5 px-4">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                  <span class="material-symbols-outlined text-[14px]">shield</span>
                  <span>Super Administrator</span>
                </span>
              </td>
              <td class="py-3.5 px-4">
                @if($adm->phone)
                  <span class="font-mono text-slate-700 font-semibold">{{ $adm->phone }}</span>
                @else
                  <span class="text-slate-400 italic text-[11px]">- Belum ada HP -</span>
                @endif
              </td>
              <td class="py-3.5 px-4">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                  <span>Aktif</span>
                </span>
              </td>
              <td class="py-3.5 px-4 text-slate-400 text-[11px] font-mono">
                {{ $adm->created_at ? $adm->created_at->format('d M Y') : '-' }}
              </td>
              <td class="py-3.5 px-4 text-right">
                <div class="flex items-center justify-end gap-1.5">
                  <button onclick='openModalEdit(@json($adm))' class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors cursor-pointer" title="Edit Administrator">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                  </button>
                  @if(auth()->id() != $adm->id)
                  <button type="button" 
                          data-id="{{ $adm->id }}" 
                          data-name="{{ $adm->name }}" 
                          onclick="openModalDelete(this.dataset.id, this.dataset.name)" 
                          class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer" 
                          title="Hapus Administrator">
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                  </button>
                  @else
                  <span class="p-1.5 text-slate-300 cursor-not-allowed" title="Akun aktif tidak dapat dihapus">
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                  </span>
                  @endif
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="py-12 text-center text-slate-400">
                <span class="material-symbols-outlined text-4xl block text-slate-300 mb-2">person_off</span>
                <p class="font-bold text-slate-600">Belum ada administrator ditemukan</p>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($admins->hasPages())
      <div class="p-4 border-t border-slate-200">
        {{ $admins->withQueryString()->links() }}
      </div>
      @endif
    </div>

  </div>
  @include('admin.footer')
</main>

<!-- Modal Add Admin -->
<div id="modalAdd" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative my-8 animate-in fade-in zoom-in-95 duration-150">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
      <div class="flex items-center gap-2">
        <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center material-symbols-outlined text-lg">person_add</span>
        <h3 class="text-base font-bold text-slate-900">Tambah Administrator Baru</h3>
      </div>
      <button onclick="closeModalAdd()" class="text-slate-400 hover:text-slate-700 cursor-pointer">✕</button>
    </div>
    <form action="/admin/admins" method="POST" class="space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Administrator *</label>
        <input type="text" name="name" required placeholder="cth. Ilham Wahyudi" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-medium">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Email Administrator *</label>
        <input type="email" name="email" required placeholder="admin@ilhamjaya.com" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp / HP (Opsional)</label>
        <input type="tel" name="phone" placeholder="cth. 081234567890" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi *</label>
        <input type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Kata Sandi *</label>
        <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
      </div>
      <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
        <button type="button" onclick="closeModalAdd()" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl cursor-pointer">Batal</button>
        <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-xs cursor-pointer">Daftarkan Admin</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit Admin -->
<div id="modalEdit" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative my-8 animate-in fade-in zoom-in-95 duration-150">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
      <div class="flex items-center gap-2">
        <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center material-symbols-outlined text-lg">edit</span>
        <h3 class="text-base font-bold text-slate-900">Edit Data Administrator</h3>
      </div>
      <button onclick="closeModalEdit()" class="text-slate-400 hover:text-slate-700 cursor-pointer">✕</button>
    </div>
    <form id="editAdminForm" method="POST" class="space-y-4">
      @csrf
      @method('PUT')
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Administrator *</label>
        <input type="text" name="name" id="editName" required class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-medium">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Email Administrator *</label>
        <input type="email" name="email" id="editEmail" required class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp / HP</label>
        <input type="tel" name="phone" id="editPhone" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none font-mono">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Baru (Kosongkan bila tidak diubah)</label>
        <input type="password" name="password" placeholder="Kosongkan jika tidak ingin ganti" class="w-full text-xs rounded-xl border border-slate-200 py-2.5 px-3 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
      </div>
      <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
        <button type="button" onclick="closeModalEdit()" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl cursor-pointer">Batal</button>
        <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-xs cursor-pointer">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Konfirmasi Hapus Admin -->
<div id="modalDelete" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4 overflow-y-auto">
  <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl relative my-8 text-center animate-in fade-in zoom-in-95 duration-150">
    <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4 border border-rose-100 shadow-xs">
      <span class="material-symbols-outlined text-3xl">delete_forever</span>
    </div>
    
    <h3 class="text-lg font-extrabold text-slate-900">Hapus Akun Admin?</h3>
    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
      Apakah Anda yakin ingin menghapus administrator <b id="deleteAdminName" class="text-slate-800"></b>? Akun ini tidak akan dapat mengakses panel admin lagi.
    </p>

    <form id="deleteAdminForm" method="POST" class="mt-6 flex items-center justify-center gap-2">
      @csrf
      @method('DELETE')
      <button type="button" onclick="closeModalDelete()" class="w-1/2 py-2.5 text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors cursor-pointer">
        Batal
      </button>
      <button type="submit" class="w-1/2 py-2.5 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl transition-colors shadow-xs cursor-pointer">
        Ya, Hapus
      </button>
    </form>
  </div>
</div>

<script>
  function toggleSidebar() {
    const sidebar = document.getElementById('mainSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    if (sidebar.classList.contains('-translate-x-full')) {
      sidebar.classList.remove('-translate-x-full');
      backdrop.classList.remove('hidden');
    } else {
      sidebar.classList.add('-translate-x-full');
      backdrop.classList.add('hidden');
    }
  }

  // Add Modal
  function openModalAdd() {
    document.getElementById('modalAdd').classList.remove('hidden');
  }
  function closeModalAdd() {
    document.getElementById('modalAdd').classList.add('hidden');
  }

  // Edit Modal
  function openModalEdit(admin) {
    document.getElementById('editAdminForm').action = '/admin/admins/' + admin.id;
    document.getElementById('editName').value = admin.name || '';
    document.getElementById('editEmail').value = admin.email || '';
    document.getElementById('editPhone').value = admin.phone || '';
    document.getElementById('modalEdit').classList.remove('hidden');
  }
  function closeModalEdit() {
    document.getElementById('modalEdit').classList.add('hidden');
  }

  // Delete Modal
  function openModalDelete(id, name) {
    document.getElementById('deleteAdminForm').action = '/admin/admins/' + id;
    document.getElementById('deleteAdminName').textContent = name;
    document.getElementById('modalDelete').classList.remove('hidden');
  }
  function closeModalDelete() {
    document.getElementById('modalDelete').classList.add('hidden');
  }
</script>

</body>
</html>
