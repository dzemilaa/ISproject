// ─────────────────────────────────────────────
//  app.js — Atelier Bella zajednički helper
// ─────────────────────────────────────────────

const API = 'http://localhost:8000/api';

// ── Auth helpers ─────────────────────────────
const Auth = {
  getKorisnik: () => {
    const k = localStorage.getItem('korisnik');
    return k ? JSON.parse(k) : null;
  },
  setKorisnik: (k) => localStorage.setItem('korisnik', JSON.stringify(k)),
  logout: () => {
    localStorage.removeItem('korisnik');
    window.location.href = 'index.html';
  },
  isLoggedIn: () => !!Auth.getKorisnik(),
  getUloga: () => Auth.getKorisnik()?.uloga ?? '',
  isKrojac: () => Auth.getUloga() === 'krojač',
  isSef: () => Auth.getUloga() === 'šef',
  requireLogin: () => {
    if (!Auth.isLoggedIn()) {
      window.location.href = 'index.html';
      return false;
    }
    return true;
  }
};

// ── API helper ───────────────────────────────
async function apiCall(method, path, body = null) {
  const opts = {
    method,
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
  };
  if (body) opts.body = JSON.stringify(body);
  const res = await fetch(API + path, opts);
  if (!res.ok) {
    const err = await res.json().catch(() => ({}));
    throw new Error(err.poruka || `Greška ${res.status}`);
  }
  return res.json().catch(() => null);
}

const api = {
  get: (p) => apiCall('GET', p),
  post: (p, body) => apiCall('POST', p, body),
  put: (p, body) => apiCall('PUT', p, body),
  delete: (p) => apiCall('DELETE', p),
};

// ── Renderaj navbar i sidebar ─────────────────
function renderLayout(aktivna) {
  const k = Auth.getKorisnik();
  if (!k) return;

  const navItems = [
    { href: 'dashboard.html', icon: '🏠', label: 'Kontrolna tabla' },
    { href: 'clients.html', icon: '👤', label: 'Klijenti' },
    { href: 'orders.html', icon: '📋', label: 'Narudžbine' },
    { href: 'schedule.html', icon: '📅', label: 'Raspored i zadaci' },
    { href: 'payments.html', icon: '💳', label: 'Plaćanja' },
    { href: 'materials.html', icon: '🧵', label: 'Materijali' },
    { href: 'suppliers.html', icon: '🏭', label: 'Dobavljači' },
    ...(Auth.isSef() ? [] : [{ href: 'messages.html', icon: '✉️', label: 'Poruke' }]),
    ...(Auth.isKrojac() ? [] : [{ href: 'employees.html', icon: '👥', label: 'Zaposleni' }]),
  ];

  // Navbar
  const navbarEl = document.getElementById('navbar');
  if (navbarEl) {
    navbarEl.innerHTML = `
      <div class="flex justify-between items-center px-4 sm:px-6 py-3 bg-white shadow-md border-b border-stone-200">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 bg-amber-800 rounded-lg flex items-center justify-center">
            <span class="text-white text-lg">✂️</span>
          </div>
          <span class="text-xl font-bold text-stone-800 tracking-tight">Atelier <span class="text-amber-700">Bella</span></span>
        </div>
        <div class="flex items-center gap-3">
          <div class="hidden sm:flex items-center gap-2 bg-stone-50 border border-stone-200 rounded-xl px-3 py-1.5">
            <div class="w-7 h-7 rounded-full bg-amber-100 flex items-center justify-center text-amber-800 font-bold text-xs uppercase">
              ${(k.korisnickoIme || k.ime || '?').charAt(0)}
            </div>
            <div class="flex flex-col leading-tight">
              <span class="text-sm text-stone-600 font-medium">${k.korisnickoIme || k.ime}</span>
              <span class="text-xs text-stone-400">${k.uloga}</span>
            </div>
          </div>
          <button onclick="Auth.logout()" class="text-sm text-stone-500 hover:text-red-500 transition px-3 py-2 rounded-xl hover:bg-red-50 flex items-center gap-1">
            <span class="hidden sm:inline">Odjava</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
          </button>
        </div>
      </div>`;
  }

  // Desktop sidebar
  const sidebarEl = document.getElementById('sidebar');
  if (sidebarEl) {
    sidebarEl.innerHTML = `
      <div class="hidden sm:flex min-h-screen w-56 bg-white border-r border-stone-200 shadow-sm flex-col pt-6">
        <div class="flex flex-col gap-1 px-3">
          ${navItems.map(item => `
            <a href="${item.href}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 ${item.href === aktivna ? 'bg-amber-50 text-amber-800 border border-amber-200 font-semibold' : 'text-stone-600 hover:bg-stone-50 hover:text-amber-700'}">
              <span class="text-lg">${item.icon}</span>
              <span>${item.label}</span>
            </a>`).join('')}
        </div>
      </div>`;
  }

  // Mobile bottom nav
  const mobileNavEl = document.getElementById('mobile-nav');
  if (mobileNavEl) {
    mobileNavEl.innerHTML = `
      <div class="sm:hidden fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-stone-200 shadow-lg">
        <div class="flex justify-around items-center py-2 overflow-x-auto">
          ${navItems.map(item => `
            <a href="${item.href}" class="flex flex-col items-center gap-0.5 px-2 py-1 text-xs font-medium ${item.href === aktivna ? 'text-amber-700' : 'text-stone-400'} min-w-0">
              <span class="text-xl">${item.icon}</span>
              <span class="truncate">${item.label}</span>
            </a>`).join('')}
        </div>
      </div>`;
  }
}

// ── Status badge helper ───────────────────────
function statusKlasa(status) {
  switch (status) {
    case 'u obradi': return 'bg-yellow-100 text-yellow-700 border-yellow-200';
    case 'u izradi': return 'bg-blue-100 text-blue-700 border-blue-200';
    case 'završeno':
    case 'završena': return 'bg-green-100 text-green-700 border-green-200';
    case 'otkazano': return 'bg-red-100 text-red-600 border-red-200';
    case 'u toku': return 'bg-blue-100 text-blue-700 border-blue-200';
    default: return 'bg-stone-100 text-stone-600 border-stone-200';
  }
}

// ── Formatiranje datuma ───────────────────────
function formatDate(dateStr) {
  if (!dateStr) return '—';
  const d = new Date(dateStr);
  return d.toLocaleDateString('bs-BA', { day: '2-digit', month: '2-digit', year: 'numeric' });
}

function formatDateTime(dateStr) {
  if (!dateStr) return '—';
  const d = new Date(dateStr);
  return d.toLocaleString('bs-BA', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });
}

// ── Formatiranje broja ───────────────────────
function formatBroj(n) {
  return Number(n).toLocaleString('bs-BA', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

// ── Toast notifikacija ───────────────────────
function toast(poruka, tip = 'success') {
  const el = document.createElement('div');
  el.className = `fixed bottom-20 sm:bottom-6 left-1/2 -translate-x-1/2 z-[999] px-5 py-3 rounded-xl shadow-lg text-sm font-medium transition-all duration-300 ${tip === 'success' ? 'bg-green-600 text-white' : 'bg-red-600 text-white'
    }`;
  el.textContent = poruka;
  document.body.appendChild(el);
  setTimeout(() => el.remove(), 3000);
}

// ── Spinner ───────────────────────────────────
function spinner(show, elId = 'spinner') {
  const el = document.getElementById(elId);
  if (el) el.classList.toggle('hidden', !show);
}
