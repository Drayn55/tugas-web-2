/**
 * UI Interactions (Murni antarmuka, tanpa logika bisnis/database)
 */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Toggle Sidebar di layar HP
  const sidebar = document.getElementById('sidebar');
  const sidebarBackdrop = document.getElementById('sidebarBackdrop');

  function setSidebar(open) {
    if (!sidebar) return;
    sidebar.classList.toggle('open', open);
    if (sidebarBackdrop) sidebarBackdrop.classList.toggle('open', open);
  }

  document.querySelectorAll('[data-sidebar-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const isOpen = sidebar && sidebar.classList.contains('open');
      setSidebar(!isOpen);
    });
  });

  if (sidebarBackdrop) {
    sidebarBackdrop.addEventListener('click', () => setSidebar(false));
  }

  // 2. Buka / Tutup Drawer (Slide-over panel)
  function closeAllDrawers() {
    document.querySelectorAll('.drawer-backdrop.open').forEach((el) => {
      el.classList.remove('open');
    });
  }

  document.querySelectorAll('[data-drawer-open]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const selector = trigger.getAttribute('data-drawer-open');
      const target = document.querySelector(selector);
      if (!target) return;
      closeAllDrawers();
      target.classList.add('open');
      const firstInput = target.querySelector('input, select, textarea');
      if (firstInput) firstInput.focus();
    });
  });

  document.querySelectorAll('[data-drawer-close]').forEach((btn) => {
    btn.addEventListener('click', closeAllDrawers);
  });

  document.querySelectorAll('.drawer-backdrop').forEach((backdrop) => {
    backdrop.addEventListener('click', (e) => {
      if (e.target === backdrop) closeAllDrawers();
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeAllDrawers();
      setSidebar(false);
    }
  });

  // 3. Auto-hilang untuk Toast
  document.querySelectorAll('.toast[data-auto-dismiss]').forEach((toast) => {
    const delay = parseInt(toast.getAttribute('data-auto-dismiss'), 10) || 2500;
    setTimeout(() => toast.remove(), delay);
  });

  // 4. Konfirmasi aman untuk tombol / link hapus
  document.querySelectorAll('[data-confirm]').forEach((el) => {
    el.addEventListener('click', (e) => {
      const msg = el.getAttribute('data-confirm') || 'Yakin melanjutkan aksi ini?';
      if (!confirm(msg)) {
        e.preventDefault();
      }
    });
  });
});
