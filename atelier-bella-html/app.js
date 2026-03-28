const API = 'https://atelier-bella-backend-production.up.railway.app/api';
const STORAGE = 'https://atelier-bella-backend-production.up.railway.app/storage/';

function getFileUrl(path) {
  if (!path) return '';

  let result = '';
  // Ako backend pošalje pun URL ali sa localhost-om (čest problem u Laravelu), zamenimo ga
  if (path.startsWith('http')) {
    if (path.includes('localhost') || path.includes('127.0.0.1')) {
      const parts = path.split('/storage/');
      if (parts.length > 1) {
        result = STORAGE + parts[1];
      } else {
        result = path.replace(/https?:\/\/[^\/]+/, 'https://atelier-bella-backend-production.up.railway.app');
      }
    } else {
      result = path;
    }
  } else {
    // Očisti putanju od viškova
    let cleanPath = path.replace(/^\//, '').replace(/^public\//, '').replace(/^storage\//, '');
    result = STORAGE + cleanPath;
  }

  return result;
}

// ══════════════════════════════════
// AUTH HELPER
// ══════════════════════════════════
const Auth = {
  getKorisnik: () => { const k = localStorage.getItem('korisnik'); return k ? JSON.parse(k) : null; },
  setKorisnik: (k) => localStorage.setItem('korisnik', JSON.stringify(k)),
  logout: () => { localStorage.removeItem('korisnik'); window.location.href = 'index.html'; },
  isLoggedIn: () => !!Auth.getKorisnik(),
  getUloga: () => Auth.getKorisnik()?.uloga ?? '',
  isKrojac: () => Auth.getUloga() === 'krojač',
  isSef: () => Auth.getUloga() === 'šef',
  requireLogin: () => { if (!Auth.isLoggedIn()) { window.location.href = 'index.html'; return false; } return true; }
};

// Uklanja dijakritike za HTTP headere (š→s, č→c, ž→z itd.)
function safeHeader(s) {
  return (s || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '');
}

// ══════════════════════════════════
// API HELPER
// ══════════════════════════════════
async function apiCall(method, path, body = null, isFormData = false) {
  const k = Auth.getKorisnik();
  const headers = { 'Accept': 'application/json' };
  if (!isFormData) headers['Content-Type'] = 'application/json';
  if (k) {
    headers['X-Uloga'] = safeHeader(k.uloga);
    headers['X-Korisnik-ID'] = String(k.id || k.korisnikid || '');
  }
  const opts = { method, headers };
  if (body) opts.body = isFormData ? body : JSON.stringify(body);
  const res = await fetch(API + path, opts);
  if (!res.ok) {
    const e = await res.json().catch(() => ({}));
    throw new Error(e.poruka || e.message || `Greška ${res.status}`);
  }
  return res.json().catch(() => null);
}
const api = {
  get: (p) => apiCall('GET', p),
  post: (p, b) => apiCall('POST', p, b),
  put: (p, b) => apiCall('PUT', p, b),
  del: (p) => apiCall('DELETE', p),
  postForm: (p, b) => apiCall('POST', p, b, true),
};

// ══════════════════════════════════
// LAYOUT RENDER
// ══════════════════════════════════
function renderLayout(aktivna) {
  const k = Auth.getKorisnik();
  if (!k) return;
  const sve = [
    { href: 'dashboard.html', icon: '🏠', label: 'Kontrolna tabla' },
    { href: 'clients.html', icon: '👤', label: 'Klijenti' },
    { href: 'orders.html', icon: '📋', label: 'Narudžbine' },
    { href: 'schedule.html', icon: '📅', label: 'Raspored' },
    { href: 'payments.html', icon: '💳', label: 'Plaćanja' },
    { href: 'materials.html', icon: '🧵', label: 'Materijali' },
    ...(!Auth.isSef() ? [{ href: 'messages.html', icon: '✉️', label: 'Poruke' }] : []),
    ...(Auth.isSef() ? [
      { href: 'suppliers.html', icon: '🏭', label: 'Dobavljači' },
      { href: 'employees.html', icon: '👥', label: 'Zaposleni' },
      { href: 'analitika.html', icon: '📊', label: 'Analitika' },
      { href: 'backup.html', icon: '💾', label: 'Backup' },
    ] : []),
  ];
  const navbarEl = document.getElementById('navbar');
  if (navbarEl) navbarEl.innerHTML = `
    <div class="flex justify-between items-center px-4 sm:px-6 py-3 bg-white shadow-md border-b border-stone-200">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 bg-amber-800 rounded-lg flex items-center justify-center"><span class="text-white text-lg">✂️</span></div>
        <span class="text-xl font-bold text-stone-800 tracking-tight">Atelier <span class="text-amber-700">Bella</span></span>
      </div>
      <div class="flex items-center gap-3">
        <div class="hidden sm:flex items-center gap-2 bg-stone-50 border border-stone-200 rounded-xl px-3 py-1.5">
          <div class="w-7 h-7 rounded-full bg-amber-100 flex items-center justify-center text-amber-800 font-bold text-xs uppercase">${(k.korisnickoime || k.korisnickoIme || k.ime || '?').charAt(0)}</div>
          <div class="flex flex-col leading-tight">
            <span class="text-sm text-stone-600 font-medium">${k.korisnickoime || k.korisnickoIme || k.ime}</span>
            <span class="text-xs text-stone-400">${k.uloga}</span>
          </div>
        </div>
        <button onclick="Auth.logout()" 
          class="group flex items-center gap-2 text-sm font-bold text-stone-500 hover:text-red-600 transition-all duration-300 px-3 py-2 rounded-xl hover:bg-red-50 border border-transparent hover:border-red-100">
          <span class="hidden sm:inline">Odjava</span>
          <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
          </svg>
        </button>
      </div>
    </div>`;
  const sidebarEl = document.getElementById('sidebar');
  if (sidebarEl) sidebarEl.innerHTML = `
    <div class="hidden sm:flex min-h-screen w-56 bg-white border-r border-stone-200 shadow-sm flex-col pt-6">
      <div class="flex flex-col gap-1 px-3">
        ${sve.map(item => `<a href="${item.href}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all ${item.href === aktivna ? 'bg-amber-50 text-amber-800 border border-amber-200 font-semibold' : 'text-stone-600 hover:bg-stone-50 hover:text-amber-700'}"><span>${item.icon}</span><span>${item.label}</span></a>`).join('')}
      </div>
    </div>`;
  const mobileEl = document.getElementById('mobile-nav');
  if (mobileEl) mobileEl.innerHTML = `
    <div class="sm:hidden fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-stone-200 shadow-lg">
      <div class="flex overflow-x-auto justify-around py-1">
        ${sve.map(item => `<a href="${item.href}" class="flex flex-col items-center px-2 py-1 text-xs font-medium ${item.href === aktivna ? 'text-amber-700' : 'text-stone-400'} min-w-0"><span class="text-xl">${item.icon}</span><span class="truncate">${item.label}</span></a>`).join('')}
      </div>
    </div>`;
}

// ══════════════════════════════════
// UTILITY FUNKCIJE
// ══════════════════════════════════
function statusKlasa(s) {
  const m = {
    'u obradi': 'bg-yellow-100 text-yellow-700 border-yellow-200',
    'u izradi': 'bg-blue-100 text-blue-700 border-blue-200',
    'završeno': 'bg-green-100 text-green-700 border-green-200',
    'završena': 'bg-green-100 text-green-700 border-green-200',
    'otkazano': 'bg-red-100 text-red-600 border-red-200',
    'u toku': 'bg-blue-100 text-blue-700 border-blue-200',
  };
  return m[s] || 'bg-stone-100 text-stone-600 border-stone-200';
}
function formatDate(d) {
  if (!d) return '—';
  return new Date(d).toLocaleDateString('bs-BA', { day: '2-digit', month: '2-digit', year: 'numeric' });
}
function formatDateTime(d) {
  if (!d) return '—';
  return new Date(d).toLocaleString('bs-BA', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });
}
function formatBroj(n) {
  return Number(n || 0).toLocaleString('bs-BA', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}
function toast(poruka, tip = 'success') {
  const el = document.createElement('div');
  el.className = `fixed bottom-20 sm:bottom-6 left-1/2 -translate-x-1/2 z-[999] px-5 py-3 rounded-xl shadow-lg text-sm font-medium ${tip === 'success' ? 'bg-green-600' : 'bg-red-600'} text-white`;
  el.textContent = poruka;
  document.body.appendChild(el);
  setTimeout(() => el.remove(), 3000);
}
function showSpinner(s = true, id = 'spinner') {
  const el = document.getElementById(id);
  if (el) el.classList.toggle('hidden', !s);
}
function showContent(s = true, id = 'content') {
  const el = document.getElementById(id);
  if (el) el.classList.toggle('hidden', !s);
}
function zatvoriModal(id) {
  const el = id ? document.getElementById(id) : document.querySelector('.fixed.inset-0:not(.hidden)');
  if (el) el.classList.add('hidden');
}
