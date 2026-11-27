import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES, formatCurrency, formatCompact, formatDate, formatDateTime, formatTime, formatNumber } from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ordersPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const round = (n) => Math.round(n * 100) / 100;
const PO = window.PO || {};

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('currency', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCompact(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('datetime', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDateTime(iso, i18n.lang);
});
Alpine.magic('time', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatTime(iso, i18n.lang);
});
Alpine.magic('number', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatNumber(value, i18n.lang);
});
Alpine.magic('tArray', () => (key) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});

// ─── UI store — key: po-ui (theme, sidebar, toasts, cookies) ─────────────────
let toastId = 0;
const savedUi = load('po-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('po-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: po-auth (demo caixa@loja.com / demo123) ───────────────
Alpine.store('auth', {
  user: load('po-auth', { user: null }).user ?? null,

  init() {
    if (PO.user && !this.user) {
      this.user = PO.user;
    }
    Alpine.effect(() => {
      this.user;
      save('po-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── POS data store — key: po-pos ────────────────────────────────────────────
// Mirrors pos/react stores/pos.ts: products / categories / suppliers / sales +
// the in-progress sale (cart/discount) + lastSale, with identical actions.
let prodSeq = 1000;
let supSeq = 1000;
let saleSeq = 9000;

const savedPos = load('po-pos', {});
Alpine.store('pos', {
  products: savedPos.products ?? (PO.products || []),
  categories: PO.categories || [],
  suppliers: savedPos.suppliers ?? (PO.suppliers || []),
  sales: savedPos.sales ?? (PO.sales || []),
  cart: savedPos.cart ?? [],
  discount: savedPos.discount ?? 0,
  lastSale: null,

  init() {
    Alpine.effect(() => {
      this.products.length;
      this.suppliers.length;
      this.sales.length;
      this.cart.length;
      this.discount;
      save('po-pos', {
        products: this.products,
        suppliers: this.suppliers,
        sales: this.sales,
        cart: this.cart,
        discount: this.discount,
      });
    });
  },

  // ── cart actions ──
  addToSale(productId, qty = 1) {
    const product = this.products.find((p) => p.id === productId);
    if (!product) return;
    const existing = this.cart.find((l) => l.productId === productId);
    if (existing) {
      existing.qty = Math.min(product.stock, existing.qty + qty);
    } else {
      this.cart.push({
        productId,
        name: product.name,
        sku: product.sku,
        price: product.price,
        qty: Math.min(product.stock, qty) || 1,
        stock: product.stock,
        unit: product.unit,
      });
    }
  },
  removeFromSale(productId) {
    const i = this.cart.findIndex((l) => l.productId === productId);
    if (i !== -1) this.cart.splice(i, 1);
  },
  setQty(productId, qty) {
    const l = this.cart.find((x) => x.productId === productId);
    if (l) l.qty = Math.max(1, Math.min(l.stock, qty));
  },
  setDiscount(amount) {
    const max = this.cartSubtotal();
    this.discount = Math.max(0, Math.min(max, round(amount)));
  },
  clearSale() {
    this.cart = [];
    this.discount = 0;
  },
  cartSubtotal() {
    return round(this.cart.reduce((sum, l) => sum + l.price * l.qty, 0));
  },
  cartTotal() {
    return Math.max(0, round(this.cartSubtotal() - this.discount));
  },
  cartCount() {
    return this.cart.reduce((sum, l) => sum + l.qty, 0);
  },

  finalizeSale(payment, tendered, operator) {
    const subtotal = this.cartSubtotal();
    const discount = this.discount;
    const total = this.cartTotal();
    const items = this.cart.map((l) => ({
      productId: l.productId,
      name: l.name,
      sku: l.sku,
      price: l.price,
      qty: l.qty,
    }));
    saleSeq += 1;
    const change = payment === 'cash' ? Math.max(0, round(tendered - total)) : 0;
    const sale = {
      id: saleSeq,
      code: `V-${String(saleSeq).padStart(6, '0')}`,
      items,
      subtotal,
      discount,
      total,
      payment,
      tendered: payment === 'cash' ? tendered : total,
      change,
      operator,
      status: 'completed',
      createdAt: new Date().toISOString(),
    };
    // decrement stock for each sold product
    this.cart.forEach((line) => {
      const p = this.products.find((x) => x.id === line.productId);
      if (p) p.stock = Math.max(0, p.stock - line.qty);
    });
    this.sales.unshift(sale);
    this.cart = [];
    this.discount = 0;
    this.lastSale = sale;
    return sale;
  },

  // ── inventory / catalog actions ──
  adjustStock(productId, delta) {
    const p = this.products.find((x) => x.id === productId);
    if (p) p.stock = Math.max(0, p.stock + delta);
  },
  setStock(productId, value) {
    const p = this.products.find((x) => x.id === productId);
    if (p) p.stock = Math.max(0, Math.round(value));
  },
  addProduct(p) {
    const id = ++prodSeq;
    const _ri = ['1567958451986-2de427a4a0be','1556742049-0cfed4f6a45d','1556742044-3c52d6e88c62','1489987707025-afc232f7ea0f','1557804506-669a67965ba0','1556742393-d75f468bfcb0','1580913428735-bd3c269d6a82','1542838132-92c53300491e','1519085360753-af0119f7cbe7','1607082348824-0a96f2a4b9da','1518458028785-8fbcd101ebb9','1521207418485-99c705420785'];
    const product = { ...p, id, image: `https://images.unsplash.com/photo-${_ri[id % _ri.length]}?w=200&h=200&fit=crop&q=70&auto=format` };
    this.products.unshift(product);
    return product;
  },
  updateProduct(id, patch) {
    const p = this.products.find((x) => x.id === id);
    if (p) Object.assign(p, patch);
  },

  // ── suppliers ──
  addSupplier(s) {
    const id = ++supSeq;
    const supplier = { ...s, id };
    this.suppliers.unshift(supplier);
    return supplier;
  },
  updateSupplier(id, patch) {
    const s = this.suppliers.find((x) => x.id === id);
    if (s) Object.assign(s, patch);
  },

  categoryName(id) {
    return this.categories.find((c) => c.id === id)?.name ?? '—';
  },
});

// ─── Cash store — key: po-cash ───────────────────────────────────────────────
// Mirrors pos/react stores/cash.ts: open/close session, movements, sale impact.
let moveSeq = 1000;
let sessionSeq = 100;

const savedCash = load('po-cash', {});
Alpine.store('cash', {
  session: savedCash.session !== undefined ? savedCash.session : (PO.cashSession || null),
  history: savedCash.history ?? [],

  init() {
    Alpine.effect(() => {
      this.session;
      this.history.length;
      save('po-cash', { session: this.session, history: this.history });
    });
  },

  openSession(openingAmount, operator) {
    if (this.session?.status === 'open') return;
    this.session = {
      id: ++sessionSeq,
      openingAmount: round(openingAmount),
      openedAt: new Date().toISOString(),
      closedAt: null,
      operator,
      movements: [],
      status: 'open',
      closingAmount: null,
    };
  },
  closeSession(closingAmount) {
    if (!this.session || this.session.status !== 'open') return;
    const closed = {
      ...this.session,
      status: 'closed',
      closedAt: new Date().toISOString(),
      closingAmount: round(closingAmount),
    };
    this.history.unshift(closed);
    this.session = null;
  },
  addMovement(type, amount, note) {
    if (!this.session || this.session.status !== 'open') return;
    this.session.movements.push({
      id: ++moveSeq,
      type,
      amount: round(amount),
      note,
      createdAt: new Date().toISOString(),
    });
  },
  recordSale(amount) {
    if (!this.session || this.session.status !== 'open') return;
    this.session.movements.push({
      id: ++moveSeq,
      type: 'sale',
      amount: round(amount),
      note: '',
      createdAt: new Date().toISOString(),
    });
  },

  expectedCash() {
    if (!this.session) return 0;
    return round(
      this.session.openingAmount +
        this.session.movements.reduce((sum, m) => {
          if (m.type === 'sangria') return sum - m.amount;
          return sum + m.amount; // sale + suprimento add
        }, 0)
    );
  },
  totalSales() {
    if (!this.session) return 0;
    return round(this.session.movements.filter((m) => m.type === 'sale').reduce((s, m) => s + m.amount, 0));
  },
  get isOpen() {
    return this.session?.status === 'open';
  },
});

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
// Ported from pos/react src/data/query.ts + lib/format.ts.
function searchProducts(list, query) {
  const q = (query || '').trim().toLowerCase();
  if (!q) return list;
  return list.filter(
    (p) =>
      p.name.toLowerCase().includes(q) ||
      p.sku.toLowerCase().includes(q) ||
      p.barcode.includes(q)
  );
}

function findByCode(list, code) {
  const c = (code || '').trim().toLowerCase();
  if (!c) return undefined;
  return list.find((p) => p.barcode === c || p.sku.toLowerCase() === c);
}

function filterProducts(list, f) {
  let out = list;
  if (f.query) out = searchProducts(out, f.query);
  if (f.categoryId != null) out = out.filter((p) => p.categoryId === f.categoryId);
  if (f.lowStockOnly) out = out.filter((p) => p.stock <= p.minStock);
  return out;
}

const isLowStock = (p) => p.stock <= p.minStock;

function lowStock(list) {
  return [...list].filter(isLowStock).sort((a, b) => a.stock - a.minStock - (b.stock - b.minStock));
}

function filterSales(list, f) {
  let out = list;
  if (f.query) {
    const q = f.query.trim().toLowerCase();
    out = out.filter(
      (s) => s.code.toLowerCase().includes(q) || s.items.some((it) => it.name.toLowerCase().includes(q))
    );
  }
  if (f.payment) out = out.filter((s) => s.payment === f.payment);
  if (f.operator) out = out.filter((s) => s.operator === f.operator);
  if (f.days && f.days > 0) {
    const cutoff = Date.now() - f.days * 86400000;
    out = out.filter((s) => +new Date(s.createdAt) >= cutoff);
  }
  return out;
}

function paginate(list, page, pageSize) {
  const start = (page - 1) * pageSize;
  return list.slice(start, start + pageSize);
}

const isSameDay = (iso, ref = new Date()) => new Date(iso).toDateString() === ref.toDateString();

function computeMetrics(sales) {
  const today = sales.filter((s) => s.status === 'completed' && isSameDay(s.createdAt));
  const daySales = today.reduce((sum, s) => sum + s.total, 0);
  const itemsSold = today.reduce((sum, s) => sum + s.items.reduce((q, it) => q + it.qty, 0), 0);
  return {
    daySales,
    saleCount: today.length,
    avgTicket: today.length ? daySales / today.length : 0,
    itemsSold,
  };
}

function bestSellers(sales, limit = 5) {
  const map = new Map();
  for (const s of sales) {
    if (s.status !== 'completed') continue;
    for (const it of s.items) {
      const cur = map.get(it.productId) ?? { productId: it.productId, name: it.name, qty: 0, revenue: 0 };
      cur.qty += it.qty;
      cur.revenue += it.price * it.qty;
      map.set(it.productId, cur);
    }
  }
  return [...map.values()].sort((a, b) => b.qty - a.qty).slice(0, limit);
}

function salesSeries(sales, days = 14) {
  const points = [];
  const now = new Date();
  for (let i = days - 1; i >= 0; i--) {
    const d = new Date(now);
    d.setDate(d.getDate() - i);
    d.setHours(0, 0, 0, 0);
    const dayStr = d.toISOString().slice(0, 10);
    const onDay = sales.filter((s) => s.status === 'completed' && s.createdAt.slice(0, 10) === dayStr);
    points.push({
      date: dayStr,
      total: Math.round(onDay.reduce((sum, s) => sum + s.total, 0) * 100) / 100,
      count: onDay.length,
    });
  }
  return points;
}

function byPayment(sales) {
  const methods = ['cash', 'card', 'pix'];
  return methods.map((payment) => {
    const matched = sales.filter((s) => s.status === 'completed' && s.payment === payment);
    return {
      payment,
      total: Math.round(matched.reduce((sum, s) => sum + s.total, 0) * 100) / 100,
      count: matched.length,
    };
  });
}

function byCategory(sales, products, categories) {
  const prodCat = new Map(products.map((p) => [p.id, p.categoryId]));
  const totals = new Map();
  for (const s of sales) {
    if (s.status !== 'completed') continue;
    for (const it of s.items) {
      const catId = prodCat.get(it.productId);
      if (catId == null) continue;
      totals.set(catId, (totals.get(catId) ?? 0) + it.price * it.qty);
    }
  }
  return categories
    .map((c) => ({ category: c, total: Math.round((totals.get(c.id) ?? 0) * 100) / 100 }))
    .filter((r) => r.total > 0)
    .sort((a, b) => b.total - a.total);
}

window.poHelpers = {
  searchProducts,
  findByCode,
  filterProducts,
  isLowStock,
  lowStock,
  filterSales,
  paginate,
  computeMetrics,
  bestSellers,
  salesSeries,
  byPayment,
  byCategory,
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatNumber: (v) => formatNumber(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  formatDateTime: (iso) => formatDateTime(iso, i18n.lang),
  formatTime: (iso) => formatTime(iso, i18n.lang),
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
