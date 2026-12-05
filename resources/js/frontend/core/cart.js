(function () {
  const BT = window.BT, { store, notify } = BT;
  const get = () => store.get('cart', []);
  const cart = BT.cart = {
    get, count: () => get().reduce((n, l) => n + l.qty, 0),
    async add(id, qty = 1, quiet) {
      const p = await BT.api.product(id);
      if (!p || p.stock === 0) { notify.toast('Sorry, this item is out of stock', 'warning'); return false; }
      const l = get(), x = l.find(i => i.id === p.id), max = p.stock < 0 ? 2 : p.stock, next = (x?.qty || 0) + qty;
      if (next > max) { notify.toast(`Only ${max} available`, 'warning'); return false; }
      x ? (x.qty = next) : l.push({ id: p.id, qty }); store.set('cart', l); if (!quiet) notify.toast('Product added to cart'); return true;
    },
    async setQty(id, qty) { const p = await BT.api.product(id); const max = p.stock < 0 ? 2 : p.stock; const q = Math.max(1, Math.min(qty || 1, max)); store.set('cart', get().map(i => (i.id === +id ? { ...i, qty: q } : i))); notify.toast(qty > max ? `Only ${max} available` : 'Cart updated', qty > max ? 'warning' : 'success'); },
    remove(id) { store.set('cart', get().filter(i => i.id !== +id)); notify.toast('Product removed from cart', 'info'); },
    /* mode 'buy' prices only the Buy Now item (never coupons, never the cart). shipping is null until a district is chosen. */
    async totals({ mode, district } = {}) {
      const buy = mode === 'buy', one = store.get('buynow', null), l = buy ? (one ? [one] : []) : get();
      const ps = await BT.api.byIds(l.map(i => i.id)), c = await BT.api.catalog();
      const lines = l.map(i => ({ qty: i.qty, p: ps.find(p => p.id === i.id) })).filter(x => x.p);
      const subtotal = lines.reduce((s, x) => s + x.p.price * x.qty, 0), saved = lines.reduce((s, x) => s + Math.max(0, x.p.oldPrice - x.p.price) * x.qty, 0);
      const code = buy ? null : store.get('coupon', null), cp = c.coupons[code]; let discount = 0;
      if (cp && subtotal >= cp.min) discount = cp.type === 'flat' ? cp.value : Math.min(cp.max, Math.round(subtotal * cp.value / 100));
      const zone = lines.length ? BT.delivery.quote(district) : null, shipping = zone ? zone.charge : null;
      return { lines, subtotal, saved, code: discount ? code : null, pending: !buy && code && !discount ? code : null, discount, zone, shipping, total: subtotal - discount + (shipping || 0) };
    },
    async coupon(code) {
      code = code.trim().toUpperCase(); const c = (await BT.api.catalog()).coupons[code], t = await cart.totals();
      if (!c) throw new Error('That coupon code is not valid.');
      if (t.subtotal < c.min) throw new Error(`Spend at least ${BT.money(c.min)} to use ${code}.`);
      store.set('coupon', code);
    },
    summary(t, extra = '') {
      const row = (a, b, c = '') => `<div class="sum-row ${c}"><dt>${a}</dt><dd>${b}</dd></div>`;
      const zone = t.zone?.label || (typeof t.zone === 'string' ? t.zone : '');
      const ship = t.shipping == null ? `<span class="text-sm font-normal text-mute">${t.shipHint || 'Calculated at checkout'}</span>` : BT.money(t.shipping);
      return `<dl class="grid gap-3 text-sm">${row('Subtotal', BT.money(t.subtotal))}${t.saved ? row('Product savings <small class="block text-xs text-mute">already applied</small>', BT.money(t.saved), 'text-emerald-700') : ''}${t.discount ? row(`Discount${t.code ? ` <small class="block text-xs">coupon ${BT.esc(t.code)}</small>` : ''}`, '−' + BT.money(t.discount), 'text-emerald-700') : ''}${row(`Delivery charge${zone ? ` <small class="block text-xs text-mute" data-zone>${zone}</small>` : ''}`, `<span data-ship>${ship}</span>`)}<div class="sum-row border-t border-line pt-3 text-lg font-semibold text-ink"><dt>${t.shipping == null ? 'Total before delivery' : 'Grand total'}</dt><dd data-total class="!font-semibold">${BT.money(t.total)}</dd></div></dl>${extra}`;
    },
  };
  BT.actions.add = el => once(el, () => cart.add(el.dataset.id, +(BT.$('[data-pqty]')?.value && el.dataset.useqty ? BT.$('[data-pqty]').value : 1)));
  /* Buy Now is a separate single-item checkout; the cart is not read or changed. */
  BT.actions.buy = el => once(el, async () => {
    const p = await BT.api.product(el.dataset.id); if (!p || p.stock === 0) return notify.toast('Sorry, this item is out of stock', 'warning');
    const want = +(BT.$('[data-pqty]')?.value || 1) || 1, max = p.stock < 0 ? 2 : p.stock;
    store.set('buynow', { id: p.id, qty: Math.max(1, Math.min(want, max)) }); location.href = '/checkout?mode=buy';
  });
  async function once(el, fn) { if (el.dataset.busy) return; el.dataset.busy = 1; try { await fn(); } finally { setTimeout(() => delete el.dataset.busy, 350); } }
  BT.actions.cartRemove = el => cart.remove(el.dataset.id);
  BT.actions.cartStep = el => { const i = get().find(i => i.id === +el.dataset.id); if (i && i.qty + +el.dataset.step > 0) cart.setQty(i.id, i.qty + +el.dataset.step); };
  cart.line = x => `<div class="flex gap-3 border-b border-line py-4 first:pt-0"><a href="/product/${x.p.slug || x.p.id}" class="size-20 shrink-0 rounded-xl bg-sand"><img src="${x.p.images[0]}" alt="" width="80" height="80" class="p-1"></a><div class="min-w-0 flex-1"><a class="line-clamp-2 text-sm font-medium text-ink" href="/product/${x.p.slug || x.p.id}">${BT.esc(x.p.name)}</a><div class="mt-1 text-sm font-semibold text-ink">${BT.money(x.p.price * x.qty)}</div><div class="mt-2 flex items-center justify-between"><div class="inline-flex items-center rounded-full border border-line"><button class="icon-btn !size-8" data-action="cartStep" data-step="-1" data-id="${x.p.id}" aria-label="Decrease quantity">${BT.icon('minus', '!size-3.5')}</button><span class="w-8 text-center text-sm text-ink">${x.qty}</span><button class="icon-btn !size-8" data-action="cartStep" data-step="1" data-id="${x.p.id}" aria-label="Increase quantity">${BT.icon('plus', '!size-3.5')}</button></div><button class="icon-btn !size-8" data-action="cartRemove" data-id="${x.p.id}" aria-label="Remove">${BT.icon('trash', '!size-4')}</button></div></div></div>`;
  const step = (x) => `<div class="qty"><button type="button" data-action="cartStep" data-step="-1" data-id="${x.p.id}" aria-label="Decrease quantity" ${x.qty < 2 ? 'disabled' : ''}>${BT.icon('minus', '!size-3.5')}</button><output aria-label="Quantity">${x.qty}</output><button type="button" data-action="cartStep" data-step="1" data-id="${x.p.id}" aria-label="Increase quantity">${BT.icon('plus', '!size-3.5')}</button></div>`;
  cart.row = x => { const p = x.p, spec = Object.values(p.specs).slice(0, 3).join(' · '); return `<li class="cart-row" data-row="${p.id}"><a href="/product/${p.slug || p.id}" class="cart-img"><img src="${p.images[0]}" alt="" width="112" height="112"></a><div class="cart-name"><p class="text-xs font-medium uppercase tracking-wide text-brand-700">${BT.esc(p.brand)}</p><a class="mt-1 line-clamp-2 font-display text-[15px] font-semibold leading-snug text-ink hover:text-brand-700" href="/product/${p.slug || p.id}">${BT.esc(p.name)}</a><p class="mt-1 line-clamp-1 text-xs text-mute">${BT.esc(spec)}</p><button type="button" class="cart-remove" data-action="cartRemove" data-id="${p.id}">${BT.icon('trash', '!size-3.5')} Remove</button></div><div class="cart-unit"><span class="cart-k">Unit price</span><span class="money">${BT.money(p.price)}</span>${p.oldPrice ? `<s class="money block text-xs text-mute">${BT.money(p.oldPrice)}</s>` : ''}</div><div class="cart-qty">${step(x)}</div><div class="cart-total"><span class="cart-k">Total</span><span class="money text-base font-semibold text-ink">${BT.money(p.price * x.qty)}</span></div></li>`; };
  cart.empty = (t = 'Your cart is empty', s = 'Browse laptops, components and accessories, then add what you like.') => `<div class="px-6 py-14 text-center"><span class="mx-auto grid size-20 place-items-center rounded-3xl bg-brand-50 text-brand-700">${BT.icon('cart', '!size-9')}</span><p class="mt-5 font-display text-xl font-semibold text-ink">${t}</p><p class="mx-auto mt-2 max-w-sm text-sm">${s}</p><a class="btn btn-primary mt-6" href="/categories">Start shopping</a></div>`;
})();
