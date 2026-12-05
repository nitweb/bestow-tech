(function () {
  const BT = window.BT, { $, $$, esc, icon, money } = BT;
  const MAIN = ['Processor', 'RAM', 'Storage', 'Graphics', 'Display Size', 'Product Type'];
  const COVERED = ['Processor', 'RAM', 'Storage', 'Graphics', 'Display', 'Size'];
  const AVAIL = { in: 'In Stock', out: 'Out of Stock', pre: 'Pre-order' };
  (BT.pages ||= {}).listing = async () => {
    $('[data-ssr-pages]')?.remove();
    const root = $('[data-listing]'), grid = $('[data-grid]'), c = await BT.api.catalog(), u = BT.params();
    const mode = root.dataset.mode || '', brandPage = location.pathname.startsWith('/brand/');
    const cat = c.categories.find(k => k.slug === u.get('cat'));
    const f = { cat: cat?.slug || '', cats: u.getAll('c'), brand: u.getAll('brand'), q: u.get('q') || '', min: +u.get('min') || 0, max: +u.get('max') || 0, avail: u.getAll('avail'), sale: u.get('sale') === '1' || mode === 'sale', sort: u.get('sort') || (mode === 'new' ? 'new' : 'popular'), spec: {} };
    if (cat && u.get('sub')) f.cats = [`${cat.slug}/${u.get('sub')}`];
    if (u.get('stock') === '1') f.avail = ['in'];
    u.forEach((v, k) => { if (k.startsWith('s.')) (f.spec[k.slice(2)] ||= []).push(v); });
    const pageBrand = brandPage ? f.brand[0] : '';
    const subName = v => { const [a, b] = v.split('/'), k = c.categories.find(k => k.slug === a); return b ? k?.subs.find(s => s.slug === b)?.name || b : k?.name || a; };
    const base = { cat: f.cat, q: f.q, sale: mode === 'sale' };
    const scope = BT.api.filter(c.products, { ...base, brand: pageBrand ? [pageBrand] : [] });
    const pool = BT.api.filter(c.products, base);
    const prices = scope.map(p => p.price), lo = Math.floor(Math.min(...prices, 0) / 500) * 500, hi = Math.ceil(Math.max(...prices, 1000) / 500) * 500;
    const bins = Array.from({ length: 24 }, () => 0); prices.forEach(v => bins[Math.min(23, Math.floor((v - lo) / (hi - lo) * 24))]++);
    const specKeys = (() => {
      const has = k => new Set(scope.map(p => BT.facet(p, k)).filter(Boolean));
      const main = MAIN.filter(k => has(k).size > 1);
      const extra = f.cat ? [...new Set(scope.flatMap(p => Object.keys(p.specs)))].filter(k => !COVERED.includes(k) && has(k).size > 1 && scope.filter(p => p.specs[k]).length >= scope.length * .3).slice(0, 4) : [];
      return [...new Set([...main, ...extra, ...Object.keys(f.spec)])];
    })();
    const open = new Set(['price', 'cats', 'brand', 'avail', ...Object.keys(f.spec).map(k => 's.' + k)]);
    const tree = new Set([f.cat, ...f.cats.map(v => v.split('/')[0])]);
    let brandQ = '', allBrands = false, draft = null;
    const panel = $('[data-filters]');
    /* Counts for one group ignore that group's own selection, so choices stay combinable. */
    const without = patch => BT.api.filter(pool, { ...f, ...base, ...patch });
    const tally = (list, fn) => list.reduce((m, p) => { const v = fn(p); if (v) m.set(v, (m.get(v) || 0) + 1); return m; }, new Map());
    const option = (name, value, label, n, on, extra = '') => `<label class="fopt ${on ? 'is-on' : ''} ${!n && !on ? 'is-off' : ''}"><input type="checkbox" name="${esc(name)}" value="${esc(value)}" ${on ? 'checked' : ''}><span class="fbox">${icon('check')}</span>${extra}<span class="min-w-0 flex-1">${esc(label)}</span><span class="fnum">${n}</span></label>`;
    const card = (id, title, body, selected = 0) => `<section class="fcard ${open.has(id) ? 'is-open' : ''}" data-card="${esc(id)}"><button type="button" class="fhead" data-toggle="${esc(id)}" aria-expanded="${open.has(id)}"><span class="mr-auto">${esc(title)}</span>${selected ? `<span class="fsel">${selected}</span>` : ''}${icon('chevron', 'fchev')}</button><div class="fbody" ${open.has(id) ? '' : 'hidden'}>${body}</div></section>`;
    function priceCard() {
      const a = draft?.min ?? (f.min || lo), b = draft?.max ?? (f.max || hi);
      const top = Math.max(...bins, 1);
      return card('price', 'Price Range', `<div class="fhist" aria-hidden="true">${bins.map((n, i) => { const from = lo + (hi - lo) * i / 24, to = from + (hi - lo) / 24; return `<i style="height:${n ? 12 + n / top * 88 : 4}%" data-from="${from}" data-to="${to}" class="${to >= a && from <= b ? 'on' : ''}"></i>`; }).join('')}</div><div class="frange"><div class="frail"><b data-fill style="left:${(a - lo) / (hi - lo) * 100}%;right:${100 - (b - lo) / (hi - lo) * 100}%"></b></div><input type="range" data-range="min" min="${lo}" max="${hi}" step="500" value="${a}" aria-label="Minimum price slider"><input type="range" data-range="max" min="${lo}" max="${hi}" step="500" value="${b}" aria-label="Maximum price slider"></div><div class="mt-3 grid grid-cols-2 gap-2"><label class="fprice"><span>Min ৳</span><input type="number" inputmode="numeric" min="0" data-price="min" placeholder="${lo}" value="${draft?.min ?? (f.min || '')}"></label><label class="fprice"><span>Max ৳</span><input type="number" inputmode="numeric" min="0" data-price="max" placeholder="${hi}" value="${draft?.max ?? (f.max || '')}"></label></div><div class="mt-3 grid grid-cols-[1fr_auto] gap-2"><button type="submit" class="btn btn-primary btn-sm">Apply</button><button type="button" class="btn btn-line btn-sm" data-price-reset>Reset</button></div>`, f.min || f.max ? 1 : 0);
    }
    function catCard() {
      const list = without({ cats: [] }), byCat = tally(list, p => p.cat), bySub = tally(list, p => `${p.cat}/${p.sub}`);
      const subs = k => k.subs.map(s => option('cats', `${k.slug}/${s.slug}`, s.name, bySub.get(`${k.slug}/${s.slug}`) || 0, f.cats.includes(`${k.slug}/${s.slug}`))).join('');
      let body;
      if (cat) body = `<p class="mb-1 text-xs font-semibold uppercase tracking-wider text-brand-700">${esc(cat.name)}</p>${subs(cat)}<a class="link mt-2 inline-block text-xs" href="/categories">Browse all categories</a>`;
      else body = `<ul class="grid gap-0.5">${c.categories.filter(k => scope.some(p => p.cat === k.slug)).map(k => `<li><div class="flex items-center gap-1"><div class="min-w-0 flex-1">${option('cats', k.slug, k.name, byCat.get(k.slug) || 0, f.cats.includes(k.slug))}</div><button type="button" class="fexp" data-tree="${k.slug}" aria-expanded="${tree.has(k.slug)}" aria-label="Show ${esc(k.name)} subcategories">${icon('chevron', '!size-4')}</button></div><div class="ml-3 border-l border-line pl-2" ${tree.has(k.slug) ? '' : 'hidden'}>${subs(k)}</div></li>`).join('')}</ul>`;
      return card('cats', 'Categories', body, f.cats.length);
    }
    function brandCard() {
      const n = tally(without({ brand: [] }), p => p.brand);
      const all = [...new Set([...pool.map(p => p.brand), ...f.brand])].sort((a, b) => !!f.brand.includes(b) - !!f.brand.includes(a) || (n.get(b) || 0) - (n.get(a) || 0) || a.localeCompare(b));
      const mark = b => { const x = c.brands.find(x => x.name === b); return `<span class="fmark" aria-hidden="true">${x?.logo ? `<img src="${x.logo}" alt="">` : esc(b[0])}</span>`; };
      return card('brand', 'Brands', `<label class="fsearch">${icon('search', '!size-4')}<input type="search" data-brandq placeholder="Search brands" aria-label="Search brands" value="${esc(brandQ)}"></label><div class="fscroll" data-scroll="brand">${all.map((b, i) => `<div data-brandrow="${esc(b.toLowerCase())}" data-extra="${i >= 7}">${option('brand', b, b, n.get(b) || 0, f.brand.includes(b), mark(b))}</div>`).join('')}<p class="py-2 text-xs text-mute" data-nobrand hidden>No brand matches.</p></div>${all.length > 7 ? `<button type="button" class="link mt-2 text-xs" data-morebrands>${allBrands ? 'Show fewer' : `Show all ${all.length} brands`}</button>` : ''}`, f.brand.length);
    }
    function specCard(k) {
      const sel = f.spec[k] || [], n = tally(without({ spec: { ...f.spec, [k]: [] } }), p => BT.facet(p, k));
      const all = [...new Set([...scope.map(p => BT.facet(p, k)).filter(Boolean), ...sel])].sort((a, b) => String(a).localeCompare(String(b), undefined, { numeric: true }));
      const body = ['RAM', 'Display Size'].includes(k) ? `<div class="flex flex-wrap gap-2">${all.map(v => `<label class="fpill ${sel.includes(v) ? 'is-on' : ''} ${!n.get(v) && !sel.includes(v) ? 'is-off' : ''}"><input type="checkbox" name="s.${esc(k)}" value="${esc(v)}" ${sel.includes(v) ? 'checked' : ''}>${esc(v)}<small>${n.get(v) || 0}</small></label>`).join('')}</div>` : `<div class="fscroll" data-scroll="${esc(k)}">${all.map(v => option('s.' + k, v, v, n.get(v) || 0, sel.includes(v))).join('')}</div>`;
      return card('s.' + k, k, body, sel.length);
    }
    function availCard() {
      const n = tally(without({ avail: [] }), BT.availability);
      const keys = ['in', 'out', ...(pool.some(p => p.stock < 0) ? ['pre'] : [])];
      return card('avail', 'Availability', keys.map(k => option('avail', k, AVAIL[k], n.get(k) || 0, f.avail.includes(k), `<span class="size-2 rounded-full ${k === 'in' ? 'bg-emerald-500' : k === 'out' ? 'bg-accent-600' : 'bg-brand-500'}"></span>`)).join('') + (mode === 'sale' ? '' : `<label class="fswitch"><span class="mr-auto">On discount only</span><input type="checkbox" name="sale" ${f.sale ? 'checked' : ''}><i></i></label>`), f.avail.length + (f.sale && mode !== 'sale' ? 1 : 0));
    }
    function filterBrands() {
      const q = brandQ.trim().toLowerCase(); let shown = 0;
      $$('[data-brandrow]', panel).forEach(r => { const hide = q ? !r.dataset.brandrow.includes(q) : !allBrands && r.dataset.extra === 'true' && !r.querySelector(':checked'); r.hidden = hide; shown += !hide; });
      const none = $('[data-nobrand]', panel); if (none) none.hidden = !!shown;
    }
    function render() {
      const a = document.activeElement, key = a && panel.contains(a) ? [a.name, a.value, a.dataset.toggle, a.dataset.tree] : null;
      const scrolls = Object.fromEntries($$('[data-scroll]', panel).map(e => [e.dataset.scroll, e.scrollTop]));
      panel.innerHTML = priceCard() + catCard() + brandCard() + specKeys.map(specCard).join('') + availCard();
      $$('[data-scroll]', panel).forEach(e => (e.scrollTop = scrolls[e.dataset.scroll] || 0)); filterBrands();
      if (key) $$('input,button', panel).find(e => (key[2] && e.dataset.toggle === key[2]) || (key[3] && e.dataset.tree === key[3]) || (key[0] && e.type === 'checkbox' && e.name === key[0] && e.value === key[1]))?.focus({ preventScroll: true });
    }
    const sortEl = $('[data-sort]'); sortEl.value = f.sort;
    let page = 0, busy = false, more = true, run = 0; const seen = new Set();
    const status = $('[data-status]'), btn = $('[data-more]');
    async function next() {
      if (busy || !more) return; busy = true; const mine = run; btn.hidden = true; status.textContent = 'Loading products…';
      grid.insertAdjacentHTML('beforeend', BT.skeletons(page ? 4 : 8));
      try {
        const r = await BT.api.products({ ...f, page: page + 1 }); if (mine !== run) return;
        $$('[data-skel]', grid).forEach(s => s.remove()); page++;
        const fresh = r.items.filter(p => !seen.has(p.id)); fresh.forEach(p => seen.add(p.id));
        grid.insertAdjacentHTML('beforeend', fresh.map(BT.card).join(''));
        more = r.hasMore; $('[data-total]').textContent = `${r.total} product${r.total === 1 ? '' : 's'}`;
        status.textContent = !r.total ? '' : more ? `Showing ${seen.size} of ${r.total}` : `You've reached the end — all ${r.total} products shown.`;
        $('[data-empty]').hidden = !!r.total; btn.hidden = !more; btn.textContent = 'Load more';
      } catch (e) { if (mine !== run) return; $$('[data-skel]', grid).forEach(s => s.remove()); status.textContent = 'Could not load products.'; btn.hidden = false; btn.textContent = 'Retry'; busy = 'error'; return; }
      busy = false;
      if (more && $('[data-sentinel]').getBoundingClientRect().top < innerHeight + 300) next();
    }
    function reset() { run++; page = 0; busy = false; more = true; seen.clear(); grid.innerHTML = ''; $('[data-empty]').hidden = true; next(); }
    function sync() {
      const q = new URLSearchParams(); ['cat', 'q'].forEach(k => f[k] && q.set(k, f[k]));
      const one = cat && f.cats.length === 1 ? f.cats[0].split('/')[1] : '';
      one ? q.set('sub', one) : f.cats.forEach(v => q.append('c', v));
      f.brand.forEach(b => q.append('brand', b)); ['min', 'max'].forEach(k => f[k] && q.set(k, f[k])); f.avail.forEach(v => q.append('avail', v)); if (f.sale && mode !== 'sale') q.set('sale', 1); q.set('sort', f.sort); Object.entries(f.spec).forEach(([k, v]) => v.forEach(x => q.append('s.' + k, x)));
      const route = JSON.parse(document.body.dataset.route || '{}'); let path = location.pathname;
      if (cat) { q.delete('cat'); q.delete('sub'); path = `/category/${cat.slug}${one ? '/' + one : ''}`; }
      if (route.brand) { if (f.brand.length === 1 && f.brand[0] === route.brand) q.delete('brand'); if (!f.brand.includes(route.brand)) path = '/search'; }
      try { history.replaceState(null, '', path + (q.size ? '?' + q : '')); } catch {}
      const title = (one && subName(f.cats[0])) || cat?.name || (f.q ? `Results for “${f.q}”` : brandPage && f.brand.length === 1 ? f.brand[0] : '');
      const h = $('h1'); h.dataset.base ||= h.textContent; h.textContent = title || h.dataset.base; $('[data-crumb]').textContent = h.textContent; if (title) document.title = `${title} | Bestow Tech BD`;
      if (cat) $('[data-subs]').innerHTML = [`<a class="chip" aria-pressed="${!f.cats.length}" href="/category/${cat.slug}">All</a>`, ...cat.subs.map(s => `<a class="chip" aria-pressed="${f.cats.includes(`${cat.slug}/${s.slug}`)}" href="/category/${cat.slug}/${s.slug}">${s.name}</a>`)].join('');
      const tags = [...f.cats.map(v => ['cats', v, subName(v)]), ...f.brand.map(v => ['brand', v, v]), ...Object.entries(f.spec).flatMap(([k, l]) => l.map(v => ['s.' + k, v, `${k}: ${v}`])), ...(f.min || f.max ? [['price', '', `${f.min ? money(f.min) : money(lo)} – ${f.max ? money(f.max) : money(hi)}`]] : []), ...f.avail.map(v => ['avail', v, AVAIL[v]]), ...(f.sale && mode !== 'sale' ? [['sale', '', 'On discount']] : [])];
      $('[data-active]').innerHTML = tags.length ? '<span class="text-xs font-semibold text-ink">Active filters:</span>' + tags.map(([k, v, t]) => `<button type="button" class="fchip" data-action="unfilter" data-k="${esc(k)}" data-v="${esc(v)}" aria-label="Remove filter ${esc(t)}">${esc(t)}${icon('x', '!size-3')}</button>`).join('') + '<button type="button" class="link text-xs" data-action="clearFilters">Clear all</button>' : '';
      $('[data-fbadge]').textContent = tags.length; $('[data-fbadge]').hidden = !tags.length;
      $('[data-show]').textContent = `Show ${BT.api.filter(c.products, f).length} results`;
    }
    const reload = BT.debounce(() => { reset(); if (!(matchMedia('(max-width: 1023px)').matches && !$('[data-filterbox]').classList.contains('max-lg:hidden'))) BT.notify.toast('Filters updated', 'info'); }, 350);
    const changed = () => { render(); sync(); reload(); };
    const list = (name) => (name === 'cats' ? f.cats : name === 'brand' ? f.brand : name === 'avail' ? f.avail : (f.spec[name.slice(2)] ||= []));
    const put = (name, value, on) => {
      if (name === 'sale') f.sale = on;
      else { const l = list(name), i = l.indexOf(value); if (on && i < 0) l.push(value); if (!on && i >= 0) l.splice(i, 1); }
      /* a whole category and its subcategories are alternatives */
      if (name === 'cats' && on) f.cats = f.cats.filter(v => v === value || (!v.startsWith(value + '/') && !value.startsWith(v + '/')));
      for (const k in f.spec) if (!f.spec[k].length) delete f.spec[k];
    };
    panel.addEventListener('change', e => { const t = e.target; if (t.type === 'checkbox') { put(t.name, t.value, t.checked); changed(); } });
    panel.addEventListener('input', e => {
      const t = e.target;
      if (t.dataset.brandq !== undefined) { brandQ = t.value; filterBrands(); return; }
      const side = t.dataset.range || t.dataset.price; if (!side) return;
      const num = k => $(`[data-price=${k}]`, panel), rng = k => $(`[data-range=${k}]`, panel);
      if (t.dataset.range) { if (+rng('min').value > +rng('max').value) t.value = rng(side === 'min' ? 'max' : 'min').value; num(side).value = t.value; } else if (t.value) rng(side).value = t.value;
      draft = { min: num('min').value, max: num('max').value };
      const a = +rng('min').value, b = +rng('max').value, fill = $('[data-fill]', panel); fill.style.left = (a - lo) / (hi - lo) * 100 + '%'; fill.style.right = 100 - (b - lo) / (hi - lo) * 100 + '%';
      $$('.fhist i', panel).forEach(i => i.classList.toggle('on', +i.dataset.to >= a && +i.dataset.from <= b));
    });
    panel.addEventListener('submit', e => {
      e.preventDefault(); const v = k => +$(`[data-price=${k}]`, panel).value || 0; let a = v('min'), b = v('max');
      if (a && b && a > b) return BT.notify.toast('Minimum price is higher than maximum', 'warning');
      f.min = a > lo ? a : 0; f.max = b && b < hi ? b : 0; draft = null; changed();
    });
    panel.addEventListener('click', e => {
      const t = e.target.closest('button'); if (!t) return;
      if (t.dataset.toggle) { const id = t.dataset.toggle; open.has(id) ? open.delete(id) : open.add(id); render(); }
      else if (t.dataset.tree) { const id = t.dataset.tree; tree.has(id) ? tree.delete(id) : tree.add(id); render(); }
      else if (t.dataset.priceReset !== undefined) { f.min = f.max = 0; draft = null; changed(); }
      else if (t.dataset.morebrands !== undefined) { allBrands = !allBrands; render(); }
    });
    BT.actions.unfilter = el => { const { k, v } = el.dataset; if (k === 'price') { f.min = f.max = 0; draft = null; } else put(k, v, false); changed(); };
    BT.actions.clearFilters = () => { Object.assign(f, { cats: [], brand: pageBrand ? [pageBrand] : [], avail: [], min: 0, max: 0, sale: mode === 'sale', spec: {} }); draft = null; brandQ = ''; changed(); };
    sortEl.onchange = () => { f.sort = sortEl.value; sync(); reset(); BT.notify.toast('Sorting updated', 'info'); };
    const setView = v => { grid.classList.toggle('list-view', v === 'list'); $$('[data-action=view]').forEach(b => b.setAttribute('aria-pressed', b.dataset.view === v)); BT.store.set('view', v); };
    BT.actions.view = el => setView(el.dataset.view); setView(BT.store.get('view', 'grid'));
    const box = $('[data-filterbox]');
    BT.actions.filters = () => { const hidden = box.classList.toggle('max-lg:hidden'); document.body.style.overflow = hidden ? '' : 'hidden'; };
    btn.onclick = () => { if (busy === 'error') busy = false; next(); };
    new IntersectionObserver(es => es[0].isIntersecting && page && next(), { rootMargin: '300px' }).observe($('[data-sentinel]'));
    render(); sync(); next();
  };
})();
