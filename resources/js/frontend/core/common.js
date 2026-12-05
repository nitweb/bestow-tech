(function () {
  const BT = window.BT;
  const $ = BT.$ = (s, r = document) => r.querySelector(s);
  BT.$$ = (s, r = document) => [...r.querySelectorAll(s)];
  BT.esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  BT.money = n => '৳' + Math.round(n).toLocaleString('en-IN');
  BT.icon = (n, c = '') => `<svg class="icon ${c}" aria-hidden="true"><use href="#i-${n}"/></svg>`;
  /* Query string merged with the values Laravel took from the clean URL (<body data-route>). */
  BT.params = () => {
    const q = new URLSearchParams(location.search);
    Object.entries(JSON.parse(document.body.dataset.route || '{}')).forEach(([k, v]) => {
      if (k === 'brand') { const rest = q.getAll(k).filter(x => x !== v); q.delete(k); [v, ...rest].forEach(x => q.append(k, x)); }
      else if (!q.has(k)) q.set(k, v);
    });
    return q;
  };
  BT.slug = s => String(s).toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
  BT.debounce = (fn, ms = 250) => { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); }; };
  BT.date = t => new Date(t).toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
  /* Delegated actions: <button data-action="name" data-id="1"> */
  BT.actions = {};
  document.addEventListener('click', e => { const el = e.target.closest('[data-action]'); if (el && BT.actions[el.dataset.action]) BT.actions[el.dataset.action](el, e); });
  BT.stars = r => `<span class="inline-flex items-center gap-1 text-xs"><span class="relative inline-block leading-none tracking-wide text-line" aria-hidden="true">★★★★★<span class="absolute inset-y-0 left-0 overflow-hidden whitespace-nowrap text-brand-500" style="width:${r * 20}%">★★★★★</span></span><span class="sr-only">Rated </span><span class="font-medium text-ink">${r.toFixed(1)}</span></span>`;
  /* Brand tile: official logo when one exists in /assets/frontend/images/brands/, otherwise the name. */
  BT.brandTile = (b, note = '') => `<a class="btile" href="/brand/${BT.slug(b.name)}" aria-label="${BT.esc(b.name)}"><span class="btile-face">${b.logo ? `<img src="${b.logo}" alt="${BT.esc(b.name)} logo" loading="lazy" data-brandlogo="${BT.esc(b.name)}">` : `<strong>${BT.esc(b.name)}</strong>`}</span>${note ? `<small>${note}</small>` : ''}</a>`;
  document.addEventListener('error', e => { const i = e.target; if (i.dataset?.brandlogo) { const s = document.createElement('strong'); s.textContent = i.dataset.brandlogo; i.replaceWith(s); } }, true);
  BT.stockBadge = p => p.stock > 0 ? '<span class="badge badge-ok">In stock</span>' : p.stock < 0 ? '<span class="badge badge-warn">Pre-order</span>' : '<span class="badge badge-no">Out of stock</span>';
})();
