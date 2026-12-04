/* Data layer. Swap the mock adapter for Laravel endpoints here — no page code needs to change. */
(function () {
  const BT = (window.BT = window.BT || {});
  BT.config = { apiBase: '', pageSize: 12, latency: 280, preview: true }; // set apiBase:'/api' once Laravel is ready
  const store = BT.store = {
    get(k, d) { try { const v = JSON.parse(localStorage.getItem('bt_' + k)); return v ?? d; } catch { return d; } },
    set(k, v) { try { localStorage.setItem('bt_' + k, JSON.stringify(v)); } catch {} document.dispatchEvent(new CustomEvent('bt:change', { detail: k })); },
  };
  const wait = ms => new Promise(r => setTimeout(r, ms));
  const loadScript = src => new Promise((ok, no) => { const s = document.createElement('script'); s.src = src; s.onload = ok; s.onerror = no; document.head.append(s); });
  let catalog, locations;
  async function load() {
    if (location.protocol !== 'file:') {
      const r = await fetch('data/catalog.json'); if (!r.ok) throw new Error('Catalog unavailable'); return r.json();
    }
    await loadScript('assets/js/data/catalog.js'); return window.BT_CATALOG; // fetch() is blocked on file://
  }
  async function http(path, opts = {}) {
    const r = await fetch(BT.config.apiBase + path, { headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '' }, ...opts });
    const j = await r.json().catch(() => ({})); if (!r.ok) throw new Error(j.message || 'Request failed'); return j;
  }
  BT.availability = p => (p.stock > 0 ? 'in' : p.stock < 0 ? 'pre' : 'out');
  /* Normalised specification values used by the filters (Laravel: product attributes). */
  BT.facet = (p, k) => {
    const s = p.specs;
    if (k === 'Product Type') return p.sub.split('-').map(w => (['pc', 'ssd', 'hdd', 'ram', 'cpu', 'ups', 'ip'].includes(w) ? w.toUpperCase() : w[0].toUpperCase() + w.slice(1))).join(' ');
    if (k === 'Display Size') { const v = s.Size || s.Display; const m = v && String(v).match(/^([\d.]+)"/); return m ? m[1] + '"' : undefined; }
    if (k === 'Processor') return s.Processor?.replace(/\s+\d{4}[A-Z0-9]*$/, '');
    if (k === 'RAM') return p.sub === 'ram' ? s.Capacity : s.RAM?.replace(/\s*DDR\d/, '');
    if (k === 'Storage') return ['ssd', 'hdd'].includes(p.sub) ? s.Capacity : s.Storage;
    if (k === 'Graphics') return p.cat === 'laptop' || p.sub === 'processor' ? s.Graphics : p.sub === 'graphics-card' ? s.Memory + ' graphics card' : undefined;
    return s[k];
  };
  const api = BT.api = {
    catalog() { return (catalog ||= (BT.config.apiBase ? http('/catalog') : load()).catch(e => { catalog = null; throw e; })); },
    locations() {
      return (locations ||= (BT.config.apiBase ? http('/locations') : location.protocol !== 'file:' ? fetch('data/bd-locations.json').then(r => r.json()) : loadScript('assets/js/data/bd-locations.js').then(() => window.BT_LOCATIONS)).catch(e => { locations = null; throw e; }));
    },
    async product(key) { const c = await api.catalog(); return c.products.find(p => p.id === +key || p.slug === key); },
    async byIds(ids) { const c = await api.catalog(); return ids.map(i => c.products.find(p => p.id === +i)).filter(Boolean); },
    /* GET /products?cat&sub&brand[]&min&max&stock&sale&q&spec[Key][]&sort&page */
    async products(f = {}) {
      const c = await api.catalog(); await wait(BT.config.latency);
      const list = api.filter(c.products, f), size = f.size || BT.config.pageSize, page = f.page || 1;
      return { items: list.slice((page - 1) * size, page * size), total: list.length, hasMore: page * size < list.length };
    },
    filter(all, f) {
      const q = (f.q || '').toLowerCase().trim().split(/\s+/).filter(Boolean);
      const list = all.filter(p => (!f.cat || p.cat === f.cat) && (!f.sub || p.sub === f.sub) && (!f.cats?.length || f.cats.includes(p.cat) || f.cats.includes(`${p.cat}/${p.sub}`)) && (!f.avail?.length || f.avail.includes(BT.availability(p))) && (!f.brand?.length || f.brand.includes(p.brand)) &&
        (!f.min || p.price >= f.min) && (!f.max || p.price <= f.max) && (!f.stock || p.stock > 0) && (!f.sale || p.oldPrice) &&
        Object.entries(f.spec || {}).every(([k, v]) => !v.length || v.includes(BT.facet(p, k))) &&
        q.every(w => `${p.name} ${p.brand} ${p.sub} ${p.cat} ${Object.values(p.specs).join(' ')}`.toLowerCase().includes(w)));
      const sorts = { popular: (a, b) => b.sold - a.sold, new: (a, b) => b.added - a.added, low: (a, b) => a.price - b.price, high: (a, b) => b.price - a.price, rating: (a, b) => b.rating - a.rating, discount: (a, b) => off(b) - off(a) };
      const off = p => (p.oldPrice ? 1 - p.price / p.oldPrice : 0);
      return list.sort(sorts[f.sort] || sorts.popular);
    },
    /* POST forms. The mock keeps data in localStorage and never stores passwords. */
    async submit(action, data) {
      if (BT.config.apiBase) return http('/' + action, { method: 'POST', body: JSON.stringify(data) });
      await wait(700);
      if (!navigator.onLine) throw new Error('You appear to be offline. Please reconnect and try again.');
      const h = BT.mock?.[action];
      if (h) return h(data);
      const log = store.get('submissions', []); const { password, password_confirmation, current_password, ...safe } = data;
      log.push({ action, data: safe, at: Date.now() }); store.set('submissions', log.slice(-30)); return { ok: true };
    },
  };
  const users = () => store.get('users', []);
  const signIn = u => store.set('user', u);
  /* Frontend-review data. Not used once apiBase points at a real backend. */
  const demoUser = { name: 'Demo Customer', email: 'demo.customer@example.com', phone: '01700000000' };
  BT.demo = {
    user: demoUser,
    async seed() {
      if (BT.config.apiBase || store.get('seeded21', false)) return;
      const c = await api.catalog(), find = n => c.products.find(p => p.name.startsWith(n)), H = 36e5;
      const home = { district: 'Dhaka', area: 'Sher-e-Bangla Nagar (Agargaon)', address: 'House 00, Sample Road, Taltola' };
      const order = (no, hours, stage, names, payment, place = home, extra = {}) => {
        const items = names.map(find).map(p => ({ id: p.id, name: p.name, price: p.price, qty: 1, img: p.images[0] }));
        const subtotal = items.reduce((s, i) => s + i.price, 0), z = BT.delivery.quote(place.district);
        return { no, demo: true, at: Date.now() - hours * H, stage, items, subtotal, discount: 0, shipping: z.charge, zone: z.label, total: subtotal + z.charge, payment, customer: { ...demoUser, ...place }, ...extra };
      };
      if (!users().some(u => u.email === demoUser.email)) store.set('users', [...users(), demoUser]);
      const old = store.get('addresses', []).filter(a => !String(a.address).startsWith('House 00') && !String(a.address).startsWith('Level 0'));
      store.set('addresses', old.length ? old : [{ id: 1, label: 'Home', name: demoUser.name, phone: demoUser.phone, ...home }, { id: 2, label: 'Office', name: demoUser.name, phone: demoUser.phone, district: 'Gazipur', area: 'Tongi', address: 'Level 0, Sample Tower' }]);
      store.set('orders', [
        order('BTDEMO005', 2, 0, ['Logitech G102'], 'Cash on delivery'),
        order('BTDEMO004', 8, 1, ['Samsung 990 Pro'], 'bKash'),
        order('BTDEMO006', 20, 2, ['Microlab M-590'], 'Nagad', { district: 'Gazipur', area: 'Tongi', address: 'Level 0, Sample Tower' }),
        order('BTDEMO003', 30, 3, ['Logitech MX Master 3S', 'Dell P2425H'], 'Cash on delivery'),
        order('BTDEMO002', 240, 4, ['Samsung 990 Pro'], 'bKash', { district: 'Chattogram', area: 'Panchlaish', address: 'House 00, Sample Lane' }),
        order('BTDEMO001', 700, 0, ['Microlab M-590'], 'Card', home, { cancelled: true }),
        ...store.get('orders', []).filter(o => !o.demo || !String(o.no).startsWith('BTDEMO')),
      ]);
      const w = store.get('wishlists', {});
      if (!w[demoUser.email]) store.set('wishlists', { ...w, [demoUser.email]: ['Asus Zenbook', 'Sony WH-CH720N', 'MSI G274F'].map(n => find(n).id) });
      store.set('seeded21', true);
    },
    login() { if (!users().some(u => u.email === demoUser.email)) store.set('users', [...users(), demoUser]); signIn(demoUser); },
  };
  BT.mock = {
    register(d) { if (users().some(u => u.email === d.email)) throw new Error('An account with this email already exists. Try logging in.'); const u = { name: d.name, email: d.email, phone: d.phone }; store.set('users', [...users(), u]); signIn(u); return { user: u }; },
    login(d) { const u = users().find(u => u.email === d.email); if (!u) throw new Error('No account found for this email. Please register first.'); signIn(u); return { user: u }; },
    profile(d) {
      const old = store.get('user', null), u = { name: d.name, email: d.email, phone: d.phone };
      if (!old) { store.set('previewProfile', u); return { user: u }; } // preview edits never sign a guest in
      if (old.email !== u.email) { BT.avatar.move(old.email, u.email); const w = store.get('wishlists', {}); w[u.email] = w[old.email] || []; delete w[old.email]; store.set('wishlists', w); }
      signIn(u); store.set('users', users().map(x => (x.email === old.email ? u : x))); return { user: u };
    },
    address(d) { const l = store.get('addresses', []); const a = { ...d, id: +d.id || Date.now() }; const i = l.findIndex(x => x.id === a.id); i < 0 ? l.push(a) : (l[i] = a); store.set('addresses', l); return a; },
    review(d) { const l = store.get('myreviews', []); l.unshift({ product: +d.product, name: d.name, title: d.title, rating: +d.rating, text: d.text, at: Date.now() }); store.set('myreviews', l); return {}; },
    settings(d) { store.set('prefs', { email: !!d.email_offers, sms: !!d.sms_updates }); return {}; },
    async order(d) {
      const buy = d.mode === 'buy';
      const t = await BT.cart.totals({ mode: d.mode, district: d.district });
      if (!t.lines.length) throw new Error(buy ? 'This item is no longer selected. Please start again from the product page.' : 'Your cart is empty.');
      const places = await api.locations();
      if (!places[d.district]?.includes(d.area)) throw new Error('Please choose a valid district and area / thana.');
      const o = { no: 'BT' + Date.now().toString().slice(-8), at: Date.now(), stage: 0, items: t.lines.map(l => ({ id: l.p.id, name: l.p.name, price: l.p.price, qty: l.qty, img: l.p.images[0] })), subtotal: t.subtotal, discount: t.discount, coupon: t.code, shipping: t.shipping, zone: t.zone.label, total: t.total, customer: { name: d.name, phone: d.phone, email: d.email, district: d.district, area: d.area, address: d.address }, note: d.note || '', payment: d.payment, source: buy ? 'buy-now' : 'cart' };
      store.set('orders', [o, ...store.get('orders', [])]);
      if (buy) store.set('buynow', null); else { store.set('cart', []); store.set('coupon', null); }
      return o;
    },
  };
})();
