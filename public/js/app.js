document.addEventListener('DOMContentLoaded', function () {
  // Auth Modal
  const authModal     = document.getElementById('authModal');
  const loginTab      = document.getElementById('loginTab');
  const registerTab   = document.getElementById('registerTab');
  const loginForm     = document.getElementById('loginForm');
  const registerForm  = document.getElementById('registerForm');
  const closeAuth     = document.getElementById('closeAuth');
  const userAvatar    = document.getElementById('userAvatar');

  // Add Link Modal
  const addLinkModal  = document.getElementById('addLinkModal');
  const editLinkBtn  = document.getElementById('editLinkBtn');
  const addLinkBtn    = document.getElementById('addLinkBtn');
  const addFirstLink  = document.getElementById('addFirstLink');
  const closeModal    = document.getElementById('closeModal');
  const cancelAddLink = document.getElementById('cancelAddLink');
  const cancelEditLink = document.getElementById('cancelEditLink');

  // Import/Export Modal
  const importExportModal = document.getElementById('importExportModal');
  const importBtn      = document.getElementById('importBtn');
  const exportBtn      = document.getElementById('exportBtn');
  const closeImportExport = document.getElementById('closeImportExport');
  const importTab      = document.getElementById('importTab');
  const exportTab      = document.getElementById('exportTab');
  const importContent  = document.getElementById('importContent');
  const exportContent  = document.getElementById('exportContent');
  const csvFile        = document.getElementById('csvFile');
  const importPreview  = document.getElementById('importPreview');

  const linksGrid      = document.getElementById('linksGrid');

  // Helpers
  function lockScroll(lock = true) {
    document.body.style.overflow = lock ? 'hidden' : '';
  }
  function show(el) { el?.classList.add('active');  lockScroll(true); }
  function hide(el) { el?.classList.remove('active'); lockScroll(false); }

  // Auth modal
  userAvatar?.addEventListener('click', () => show(authModal));
  closeAuth?.addEventListener('click', () => hide(authModal));

  loginTab?.addEventListener('click', () => {
    loginTab.classList.add('active');     registerTab?.classList.remove('active');
    loginForm?.classList.remove('hidden'); registerForm?.classList.add('hidden');
  });

  registerTab?.addEventListener('click', () => {
    registerTab.classList.add('active');  loginTab?.classList.remove('active');
    registerForm?.classList.remove('hidden'); loginForm?.classList.add('hidden');
  });

  // Add Link modal
  function showAddLinkModal() { show(addLinkModal); }
  function showEditLinkModal() { show(editLinkBtn); }
  function closeAddLinkModal() { hide(addLinkModal); }
  function closeEditLinkModal() { hide(editLinkBtn); }

  addLinkBtn?.addEventListener('click', showAddLinkModal);
  editLinkBtn?.addEventListener('click', showEditLinkModal);
  addFirstLink?.addEventListener('click', showAddLinkModal);
  closeModal?.addEventListener('click', closeAddLinkModal);
  cancelAddLink?.addEventListener('click', closeAddLinkModal);
  cancelEditLink?.addEventListener('click', closeEditLinkModal);

  // Import/Export modal
  importBtn?.addEventListener('click', () => {
    show(importExportModal);
    importTab?.classList.add('active');   exportTab?.classList.remove('active');
    importContent?.classList.add('active'); exportContent?.classList.remove('active');
  });

  exportBtn?.addEventListener('click', () => {
    show(importExportModal);
    exportTab?.classList.add('active');   importTab?.classList.remove('active');
    exportContent?.classList.add('active'); importContent?.classList.remove('active');
  });

  closeImportExport?.addEventListener('click', () => hide(importExportModal));

  importTab?.addEventListener('click', () => {
    importTab.classList.add('active'); exportTab?.classList.remove('active');
    importContent?.classList.add('active'); exportContent?.classList.remove('active');
  });

  exportTab?.addEventListener('click', () => {
    exportTab.classList.add('active'); importTab?.classList.remove('active');
    exportContent?.classList.add('active'); importContent?.classList.remove('active');
  });

  // CSV file input might not exist on some pages
  csvFile?.addEventListener('change', function () {
    if (this.files && this.files.length > 0) {
      importPreview?.classList.remove('hidden');
    }
  });
});

// JavaScript for the search functionality

document.addEventListener('DOMContentLoaded', function () {
  const input = document.getElementById('searchInput');
  const container = document.getElementById('linksContainer');
  const baseUrl = input.dataset.searchUrl; // ← Blade-rendered URL

  function debounce(fn, delay = 300) {
    let t; return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };
  }

  async function performSearch(q) {
    const res = await fetch(`${baseUrl}?q=${encodeURIComponent(q)}`, {
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    });
    const html = await res.text();
    container.innerHTML = html;
  }

  input?.addEventListener('input', debounce(e => {
    performSearch(e.target.value);
  }, 300));
});

