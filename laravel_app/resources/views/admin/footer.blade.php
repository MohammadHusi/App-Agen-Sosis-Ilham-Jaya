<!-- BEGIN: Admin Global Footer -->
<footer class="mt-auto border-t border-slate-200/80 bg-white/70 backdrop-blur-md text-slate-500 py-4 px-4 sm:px-6 lg:px-8">
  <div class="w-full flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
    
    <!-- Left: Location info -->
    <div class="flex items-center text-center sm:text-left text-slate-500">
      <span class="flex items-center gap-1 text-[11px]">
        <span class="material-symbols-outlined text-[15px] text-indigo-500">location_on</span>
        Desa Billaan, Kec. Proppo, Pamekasan
      </span>
    </div>

    <!-- Right: Copyright -->
    <div class="text-[11px] text-slate-400 text-center sm:text-right">
      <p>© {{ date('Y') }} Ilham Jaya Admin Dashboard. Hak cipta dilindungi undang-undang.</p>
    </div>

  </div>
</footer>
<!-- END: Admin Global Footer -->

@if(session('login_success'))
<!-- Pop-Up Modal Sambutan Login (100% Presisi di Tengah Layar Window) -->
<div id="welcomeAdminModal" class="fixed inset-0 z-[99999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
  <div class="relative bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-slate-100 transform scale-100 transition-all duration-200 animate-in fade-in zoom-in-95">
    
    <!-- Icon Container Kotak Bulat Soft Pastel -->
    <div class="w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 mx-auto flex items-center justify-center mb-4 shadow-sm shadow-emerald-500/10">
      <span class="material-symbols-outlined text-[32px]">verified_user</span>
    </div>

    <!-- Title & Subtitle -->
    <h3 class="text-base font-extrabold text-slate-900 tracking-tight">
      Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}!
    </h3>
    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
      {{ session('login_success') }}
    </p>

    <!-- Action Button -->
    <div class="mt-6 pt-1 flex items-center gap-2.5">
      <button type="button" onclick="closeWelcomeModal()" class="w-full py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white text-xs font-bold shadow-md shadow-indigo-600/20 transition-all flex items-center justify-center gap-1.5 cursor-pointer">
        <span class="material-symbols-outlined text-[17px]">dashboard</span>
        <span>Masuk Dashboard</span>
      </button>
    </div>
  </div>
</div>

<script>
  function closeWelcomeModal() {
    const modal = document.getElementById('welcomeAdminModal');
    if (modal) {
      modal.classList.add('opacity-0');
      const box = modal.querySelector('div.bg-white');
      if (box) box.classList.add('scale-95');
      setTimeout(() => modal.remove(), 200);
    }
  }
</script>
@endif

@if(session('success') && !session('login_success'))
<!-- Pop-Up Modal Berhasil Global -->
<div id="generalActionModal" class="fixed inset-0 z-[99999] flex items-center justify-center bg-slate-950/45 p-4 backdrop-blur-sm opacity-0 transition-opacity duration-200" role="dialog" aria-modal="true" aria-labelledby="generalActionTitle" onclick="if (event.target === this) closeGeneralActionModal()">
  <div id="generalActionCard" class="relative w-full max-w-md translate-y-3 scale-95 rounded-[28px] bg-white p-7 text-center shadow-[0_24px_80px_rgba(15,23,42,0.28)] border border-white transition-all duration-200 sm:p-8">
    <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-[24px] border border-emerald-100 bg-emerald-50 text-emerald-500 shadow-sm shadow-emerald-100">
      <span class="material-symbols-outlined text-[44px]" style="font-variation-settings: 'wght' 500">check_circle</span>
    </div>

    <h3 id="generalActionTitle" class="text-lg font-extrabold tracking-tight text-slate-900 sm:text-xl">Berhasil!</h3>
    <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-slate-500">
      {{ session('success') }}
    </p>

    <button type="button" onclick="closeGeneralActionModal()" class="mt-7 flex w-full items-center justify-center gap-2 rounded-2xl bg-emerald-600 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/25 transition hover:bg-emerald-700 active:scale-[0.98]">
      <span class="material-symbols-outlined text-[20px]">check</span>
      <span>Selesai</span>
    </button>
  </div>
</div>

<script>
  function closeGeneralActionModal() {
    const modal = document.getElementById('generalActionModal');
    const card = document.getElementById('generalActionCard');
    if (!modal) return;
    modal.classList.add('opacity-0');
    if (card) card.classList.add('translate-y-3', 'scale-95');
    setTimeout(() => modal.remove(), 200);
  }

  window.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('generalActionModal');
    const card = document.getElementById('generalActionCard');
    if (modal && card) {
      requestAnimationFrame(() => {
        modal.classList.remove('opacity-0');
        card.classList.remove('translate-y-3', 'scale-95');
      });
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeGeneralActionModal();
  });
</script>
@endif
